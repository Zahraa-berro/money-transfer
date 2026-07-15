<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Beneficiary;
use App\Models\ExchangeRate;
use App\Models\Transfer;
use App\Models\User;
use App\Models\TransferFee;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\MoneyReceivedNotification;
use App\Notifications\MoneyCollectedNotification;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class TransferController extends Controller
{
    // Constants for transfer limits
    const MIN_TRANSFER_AMOUNT = 10.00;
    const MAX_TRANSFER_AMOUNT = 2000.00;

    // -----------------------------------------------------
    // SHOW TRANSFER CREATION PAGE
    // -----------------------------------------------------
    public function create()
    {
        $user = auth()->user();
        $userId = $user->id;

        $beneficiaries = Beneficiary::with('account')
            ->where('user_id', $userId)
            ->get();

        $agents = Agent::with('location', 'user')->get();

        $userCurrency = $user->currency ?? 'USD';

        // --------------------------
        // Convert wallet balance
        // --------------------------
        $convertedBalance = $this->convertAmount('USD', $userCurrency, $user->wallet_balance);
        $convertedBalance = $user->wallet_balance;

        // --------------------------
        // Convert limits (with fallback)
        // --------------------------
        $min = $this->convertAmount('USD', $userCurrency, self::MIN_TRANSFER_AMOUNT);
        $max = $this->convertAmount('USD', $userCurrency, self::MAX_TRANSFER_AMOUNT);

        $minLimit = $min ? $min['converted'] : self::MIN_TRANSFER_AMOUNT;
        $maxLimit = $max ? $max['converted'] : self::MAX_TRANSFER_AMOUNT;

        return view('user.transfers', compact(
            'beneficiaries',
            'agents',
            'convertedBalance',
            'minLimit',
            'maxLimit',
            'userCurrency'
        ));
    }



    // -----------------------------------------------------
    // WALLET TRANSFER WITH ENHANCED VALIDATION
    // -----------------------------------------------------
    public function walletTransfer(Request $request)
    {
        $user = auth()->user();
        $userCurrency = $user->currency;

        // Convert 10 USD → user currency
        $minLimitLocal = $this->convertAmount('USD', $userCurrency, self::MIN_TRANSFER_AMOUNT)['converted'];

        // Convert 2000 USD → user currency
        $maxLimitLocal = $this->convertAmount('USD', $userCurrency, self::MAX_TRANSFER_AMOUNT)['converted'];

        $request->validate([
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'amount' => 'required|numeric|min:' . $minLimitLocal . '|max:' . $maxLimitLocal,
            'notes' => 'nullable|string|max:255',
            'rate' => 'required|numeric',
            'currency_from' => 'required|string|max:255',
            'currency_to' => 'required|string|max:255',
        ]);

        $sender = Auth::user();
        $beneficiary = Beneficiary::with('account')->findOrFail($request->beneficiary_id);

        if (!$beneficiary->isAccount || !$beneficiary->account) {
            return response()->json(['error' => 'Invalid wallet beneficiary.'], 422);
        }

        $receiver = $beneficiary->account;

        if ($sender->id === $receiver->id) {
            return response()->json(['error' => 'Cannot send money to your own account.'], 422);
        }

        // Fetch wallet fees
        $feeData = TransferFee::where('transfer_type', 'wallet')->first();
        if (!$feeData) {
            return response()->json(['error' => 'Fee configuration missing.'], 500);
        }

        $fixedFee = (float)$feeData->fixed_fee;
        $fixedFeeInSender = $this->convertAmount('USD', $request->currency_from, $fixedFee)['converted'];
        $percentageFee = (float)$feeData->percentage_fee;

        $percentageFeeAmount = ($request->amount * $percentageFee) / 100;
        $totalFee = $fixedFeeInSender + $percentageFeeAmount;
        $totalDebit = $request->amount + $totalFee;

        if ($sender->wallet_balance < $totalDebit) {
            return response()->json([
                'error' => 'Insufficient wallet balance. Available: $' . number_format($sender->wallet_balance, 2)
                        . ' Required: $' . number_format($totalDebit, 2)
            ], 422);
        }

        // Must be calculated backend-side (security)
        $exchangedAmount = $request->amount * $request->rate;

        $transfer = DB::transaction(function () use (
            $sender, $receiver, $beneficiary, $request, $totalDebit, $totalFee, $exchangedAmount
        ) {

            // Double-check balance inside transaction
            if ($sender->wallet_balance < $totalDebit) {
                throw new \Exception('Insufficient balance during processing.');
            }

            // Debit sender
            $sender->decrement('wallet_balance', $totalDebit);

            // Credit receiver
            $receiver->increment('wallet_balance', $exchangedAmount);

            // Create transfer
            $transfer = Transfer::create([
                'sender_id' => $sender->id,
                'beneficiary_id' => $beneficiary->id,
                'agent_id' => null,
                'amount' => $request->amount,
                'currency_from' => $request->currency_from,
                'currency_to' => $request->currency_to,
                'exchange_rate' => $request->rate,
                'fee' => $totalFee,
                'total_amount' => $totalDebit,
                'payout_method' => 'wallet',
                'status' => 'completed',
                'tracking_code' => strtoupper(uniqid('TRX')),
                'initiated_at' => now(),
                'completed_at' => now(),
            ]);

            // Send notifications
            $receiver->notify(new MoneyReceivedNotification($transfer));

            // Email
            Mail::raw("
                Hello {$receiver->name},

                You received a wallet-to-wallet transfer.

                Sender: {$sender->name}
                Amount: " . number_format($exchangedAmount, 2) . " {$request->currency_to}
                Tracking Code: {$transfer->tracking_code}

                Thank you for using our service.
            ", function ($message) use ($receiver) {
                $message->to($receiver->email)
                    ->subject('You received a wallet transfer');
            });

            return $transfer;
        });

        return response()->json([
            'success' => true,
            'message' => 'Wallet transfer completed successfully.',
            'redirect' => route('transfers.success', $transfer->id),
        ]);
    }

    

    // -----------------------------------------------------
    // CASH PICKUP TRANSFER WITH ENHANCED VALIDATION
    // -----------------------------------------------------
    public function cashPickupTransfer(Request $request)
    {

        $user = auth()->user();
        $userCurrency = $user->currency;

        $minLimitLocal = $this->convertAmount('USD', $userCurrency, self::MIN_TRANSFER_AMOUNT)['converted'];
        $maxLimitLocal = $this->convertAmount('USD', $userCurrency, self::MAX_TRANSFER_AMOUNT)['converted'];


        $request->validate([
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'amount' => 'required|numeric|min:'.$minLimitLocal.'|max:'.$maxLimitLocal,
            'payment_method' => 'required|in:card,wallet',
            'notes' => 'nullable|string|max:255',
        ]);

        $beneficiary = Beneficiary::findOrFail($request->beneficiary_id);

        // Validate beneficiary exists
        if (!$beneficiary) {
            return response()->json(['error' => 'Beneficiary not found.'], 422);
        }

        // Validate amount is positive
        if ($request->amount <= 0) {
            return response()->json(['error' => 'Transfer amount must be positive.'], 422);
        }

        // -------------------
        // CASE 1: WALLET PAYMENT
        // -------------------
        if ($request->payment_method === 'wallet') {
            $sender = $user;
            $senderCurrency = $sender->currency;
            $benefCurrency = $beneficiary->currency;

            // convert sender→benef
            $fx = $this->convertAmount($senderCurrency, $benefCurrency, $request->amount);

            if (!$fx) {
                return response()->json(['error' => 'Exchange rate not found.'], 422);
            }

            // AGENT FEES
            $feeData = TransferFee::where('transfer_type', 'agent')->first();
            if (!$feeData) {
                return response()->json(['error' => 'Fee configuration missing.'], 500);
            }

            $fixedFee = (float)$feeData->fixed_fee;

            // FIXED FEE CONVERSION with NULL CHECK
            $convertedFee = $this->convertAmount('USD', $senderCurrency, $fixedFee);
            if (!$convertedFee) {
                return response()->json(['error' => 'Exchange rate not found for fee conversion.'], 422);
            }

            $fixedFeeInSender = $convertedFee['converted'];
            $percentageFee = (float)$feeData->percentage_fee;
            $percentageFeeAmount = ($request->amount * $percentageFee) / 100;
            $totalFee = $fixedFeeInSender + $percentageFeeAmount;
            $totalDebit = $request->amount + $totalFee;

            // Enhanced balance check
            if ($sender->wallet_balance < $totalDebit) {
                return response()->json([
                    'error' => 'Insufficient wallet balance. Available: $' . number_format($sender->wallet_balance, 2) . ', Required: $' . number_format($totalDebit, 2)
                ], 422);
            }

            $transfer = DB::transaction(function () use (
                $user, $beneficiary, $request, $fx,
                $senderCurrency, $benefCurrency, $totalFee, $totalDebit
            ) {
                // Double-check balance before deducting
                if ($user->wallet_balance < $totalDebit) {
                    throw new \Exception('Insufficient balance during transaction processing.');
                }

                $user->decrement('wallet_balance', $totalDebit);

                return Transfer::create([
                    'sender_id'      => $user->id,
                    'beneficiary_id' => $beneficiary->id,
                    'amount'         => $request->amount,
                    'currency_from'  => $senderCurrency,
                    'currency_to'    => $benefCurrency,
                    'exchange_rate'  => $fx['rate'],
                    'fee'            => $totalFee,
                    'total_amount'   => $totalDebit,
                    'payout_method'  => 'agent',
                    'status'         => 'pending',
                    'tracking_code'  => strtoupper(uniqid('CPX')),
                    'initiated_at'   => now(),
                ]);
            });

            return response()->json([
                'success' => true,
                'receipt_url' => route('transfers.receipt', $transfer->id),
                'redirect' => route('transfers.success', $transfer->id),
            ]);
        };
    

        // CASE 2: payment via credit card
        if ($request->payment_method === 'card') {
            $senderCurrency = $user->currency;
            $benefCurrency  = $beneficiary->currency;

            $fx = $this->convertAmount($senderCurrency, $benefCurrency, $request->amount);

            if (!$fx) {
                return response()->json(['error' => 'Exchange rate not found.'], 422);
            }

            // AGENT FEES (same logic as wallet)
            $feeData = TransferFee::where('transfer_type', 'agent')->first();
            if (!$feeData) {
                return response()->json(['error' => 'Fee configuration missing.'], 500);
            }

            $fixedFee = (float)$feeData->fixed_fee;

            $convertedFee = $this->convertAmount('USD', $senderCurrency, $fixedFee);
            if (!$convertedFee) {
                return response()->json(['error' => 'Exchange rate not found for fee conversion.'], 422);
            }

            $fixedFeeInSender = $convertedFee['converted'];
            $percentageFee = (float)$feeData->percentage_fee;
            $percentageFeeAmount = ($request->amount * $percentageFee) / 100;
            $totalFee = $fixedFeeInSender + $percentageFeeAmount;
            $totalDebit = $request->amount + $totalFee;

            // Pass full data (including fees) to Stripe payment page
            $query = http_build_query([
                'beneficiary_id' => $beneficiary->id,
                'amount'         => $request->amount,
                'rate'           => $fx['rate'],
                'converted'      => $fx['converted'],
                'currency_from'  => $senderCurrency,
                'currency_to'    => $benefCurrency,
                'notes'          => $request->notes ?? '',
                'fixed_fee'      => $fixedFeeInSender,
                'percentage_fee' => $percentageFeeAmount,
                'total_fee'      => $totalFee,
                'total_debit'    => $totalDebit,
            ]);

            return response()->json([
                'redirect' => url('/pay?' . $query)
            ]);
        }
    }

    // -----------------------------------------------------
    // AFTER STRIPE PAYMENT → CREATE TRANSFER WITH VALIDATION
    // -----------------------------------------------------
    public function storeCashPickupAfterPayment(Request $request)
    {
        $request->validate([
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'amount' => 'required|numeric|min:'.self::MIN_TRANSFER_AMOUNT.'|max:'.self::MAX_TRANSFER_AMOUNT,
            'notes' => 'nullable|string|max:255',
            'fixed_fee'      => 'nullable|numeric',
            'percentage_fee' => 'nullable|numeric',
            'total_fee'      => 'nullable|numeric',
            'total_debit'    => 'nullable|numeric',
        ]);

        $user = Auth::user();
        $beneficiary = Beneficiary::findOrFail($request->beneficiary_id);

        // Validate beneficiary exists
        if (!$beneficiary) {
            return response()->json(['error' => 'Beneficiary not found.'], 422);
        }

        // Validate amount is positive
        if ($request->amount <= 0) {
            return response()->json(['error' => 'Transfer amount must be positive.'], 422);
        }

        $senderCurrency = $user->currency;
        $benefCurrency  = $beneficiary->currency;

        $fx = $this->convertAmount($senderCurrency, $benefCurrency, $request->amount);

        if (!$fx) {
            return response()->json(['error' => 'Exchange rate not found.'], 422);
        }

        $transfer = Transfer::create([
            'sender_id'      => $user->id,
            'beneficiary_id' => $beneficiary->id,
            'amount'         => $request->amount,
            'currency_from'  => $senderCurrency,
            'currency_to'    => $benefCurrency,
            'exchange_rate'  => $fx['rate'],
            'fee'            => $request->total_fee,
            'total_amount'   => $request->total_debit,
            'payout_method'  => 'agent',
            'status'         => 'pending',
            'tracking_code'  => strtoupper(uniqid('CPX')),
            'initiated_at'   => now(),
        ]);

        return response()->json([
            'success' => true,
            'receipt_url' => route('transfers.receipt', $transfer->id),
            'redirect' => route('transfers.success', $transfer->id),
        ]);
    }

    // -----------------------------------------------------
    // DOWNLOAD RECEIPT (PDF)
    // -----------------------------------------------------
    public function downloadReceipt($id)
    {
        $userId = Auth::id();
            // Allow sender OR receiver to access the receipt
        $transfer = Transfer::with(['beneficiary.account', 'agent'])
            ->where('id', $id)
            ->where(function ($q) use ($userId) {
                $q->where('sender_id', $userId)
                ->orWhereHas('beneficiary', function ($b) use ($userId) {
                    $b->where('account_id', $userId);
                });
            })
            ->firstOrFail();

        $breakdown = null;
        $fixedFeeInSender = null;
        $percentageFeeAmount = null;

        if ($transfer->fee > 0) {
            $feeType = $transfer->payout_method === 'wallet' ? 'wallet' : 'agent';
            $feeData = TransferFee::where('transfer_type', $feeType)->first();

            if ($feeData) {
                $percentage = (float)$feeData->percentage_fee;
                $fixedFeeUSD = (float)$feeData->fixed_fee;

                // Convert fixed fee to sender currency
                $converted = $this->convertAmount('USD', $transfer->currency_from, $fixedFeeUSD);
                $fixedFeeInSender = $converted ? $converted['converted'] : 0;

                // Calculate real percentage amount
                $percentageFeeAmount = ($transfer->amount * $percentage) / 100;

                // Build readable breakdown
                $breakdown = sprintf(
                    "%s%% × %s + %s",
                    number_format($percentage, 2),
                    number_format($transfer->amount, 2),
                    number_format($fixedFeeInSender, 2)
                );
            }
        }
        $data = [
            'title'               => 'Money Transfer Receipt',
            'transfer'            => $transfer,
            'sender'              => Auth::user(),
            'beneficiary'         => $transfer->beneficiary,
            'agent'               => $transfer->agent,
            'breakdown'           => $breakdown ?? null,
            'fixedFeeInSender'    => $fixedFeeInSender,
            'percentageFeeAmount' => $percentageFeeAmount,
        ];

        $pdf = PDF::loadView('user.payments.receipt', $data);

        return $pdf->download('Receipt_' . $transfer->tracking_code . '.pdf');
    }


    // -----------------------------------------------------
    // LIST USER TRANSFERS
    // -----------------------------------------------------
    public function index()
    {
        $transfers = Transfer::with('beneficiary')
            ->where('sender_id', Auth::id())
            ->latest()
            ->get();

        return view('user.transfers-history', compact('transfers'));
    }

    // -----------------------------------------------------
    // AGENT MARKS TRANSFER AS COLLECTED
    // -----------------------------------------------------
    public function agentMarkCollected($id)
    {
        $transfer = Transfer::findOrFail($id);

        $transfer->status = 'completed';
        $transfer->completed_at = now();
        $transfer->save();

        // Notify sender
        $sender = $transfer->sender;
        $sender->notify(new MoneyCollectedNotification($transfer));

        return back()->with('success', 'Transfer marked as collected.');
    }

    // -----------------------------------------------------
    // CALCULATE EXCHANGE RATE
    // -----------------------------------------------------
    public function calculateExchange(Request $request)
    {
        $validated = $request->validate([
            'from'   => 'required|string',
            'to'     => 'required|string',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $from   = strtoupper($validated['from']);
        $to     = strtoupper($validated['to']);
        $amount = $validated['amount'];

        if($from === $to){
            return response()->json([
                'success'   => true,
                'rate'      => 1,
                'converted' => $amount,
            ]);
        }

        // 1) Try direct pair: from -> to
        $rate = ExchangeRate::where('from_currency', $from)
            ->where('to_currency', $to)
            ->value('rate');

        // 2) If not found, try reverse pair: to -> from, and invert
        if (!$rate) {
            $reverse = ExchangeRate::where('from_currency', $to)
                ->where('to_currency', $from)
                ->value('rate');

            if ($reverse) {
                $rate = 1 / $reverse;
            }
        }

        if (!$rate) {
            return response()->json([
                'success' => false,
                'error'   => 'Exchange rate not found.'
            ], 404);
        }

        $converted = round($amount * $rate, 6);

        return response()->json([
            'success'   => true,
            'rate'      => $rate,
            'converted' => $converted,
        ]);
    }

    protected function convertAmount($from, $to, $amount)
    {
        if ($from === $to) {
            return [
                'rate' => 1,
                'converted' => $amount
            ];
        }

        // direct
        $rate = ExchangeRate::where('from_currency', $from)
                ->where('to_currency', $to)
                ->value('rate');

        // reverse
        if (!$rate) {
            $reverse = ExchangeRate::where('from_currency', $to)
                        ->where('to_currency', $from)
                        ->value('rate');

            if ($reverse) {
                $rate = 1 / $reverse;
            }
        }

        if (!$rate) {
            return null;
        }

        return [
            'rate' => $rate,
            'converted' => round($amount * $rate, 6)
        ];
    }

    public function calculateWalletFee(Request $request)
    {

        $user = auth()->user();
        $userCurrency = $user->currency;

        $minLimitLocal = $this->convertAmount('USD', $userCurrency, self::MIN_TRANSFER_AMOUNT)['converted'];
        $maxLimitLocal = $this->convertAmount('USD', $userCurrency, self::MAX_TRANSFER_AMOUNT)['converted'];

        $request->validate([
            'amount' => 'required|numeric|min:'. $minLimitLocal.'|max:'.$maxLimitLocal,
            'currency_from' => 'required|string',
        ]);

        $feeData = TransferFee::where('transfer_type', 'wallet')->first();

        if (!$feeData) {
            return response()->json(['success' => false, 'error' => 'Fee configuration missing.'], 500);
        }

        $amount = $request->amount;

        $fixedFee = (float)$feeData->fixed_fee;
        $fixedFeeInSender = (float)$this->convertAmount('USD', $request->currency_from, $fixedFee)['converted'];
        $percentage = (float)$feeData->percentage_fee;
        $percentageFeeAmount = ($amount * $percentage) / 100;
        $totalFee = $fixedFeeInSender + $percentageFeeAmount;
        $totalDebit = $amount + $totalFee;

        // NEW: breakdown string
        $breakdown = sprintf(
            "%s%% × %s + %s",
            number_format($percentage, 2),
            number_format($amount, 2),
            number_format($fixedFeeInSender, 2)
        );

        return response()->json([
            'success' => true,
            'fixed_fee' => number_format($fixedFeeInSender, 2),
            'percentage_fee' => number_format($percentageFeeAmount, 2),
            'total_fee' => number_format($totalFee, 2),
            'total_debit' => number_format($totalDebit, 2),
            'breakdown' => $breakdown
        ]);
    }

    public function calculateAgentFee(Request $request)
    {

        $user = auth()->user();
        $userCurrency = $user->currency;

        $minLimitLocal = $this->convertAmount('USD', $userCurrency, self::MIN_TRANSFER_AMOUNT)['converted'];
        $maxLimitLocal = $this->convertAmount('USD', $userCurrency, self::MAX_TRANSFER_AMOUNT)['converted'];

        $request->validate([
            'amount' => 'required|numeric|min:'. $minLimitLocal  .'|max:'. $maxLimitLocal,
            'currency_from' => 'required|string',
        ]);

        $feeData = TransferFee::where('transfer_type', 'agent')->first();

        if (!$feeData) {
            return response()->json(['success' => false, 'error' => 'Agent fee configuration missing.'], 500);
        }

        $amount = $request->amount;

        // Fixed fee always stored in USD — convert to sender currency
        $fixedFee = (float)$feeData->fixed_fee;
        $fixedFeeInSender = (float)$this->convertAmount('USD', $request->currency_from, $fixedFee)['converted'];

        // Percentage fee
        $percentage = (float)$feeData->percentage_fee;
        $percentageFeeAmount = ($amount * $percentage) / 100;

        // Total fee & total debit
        $totalFee = $fixedFeeInSender + $percentageFeeAmount;
        $totalDebit = $amount + $totalFee;

        // Breakdown (SAME STYLE YOU USE FOR WALLET)
        $breakdown = sprintf(
            "%s%% × %s + %s",
            number_format($percentage, 2),
            number_format($amount, 2),
            number_format($fixedFeeInSender, 2)
        );

        return response()->json([
            'success' => true,
            'fixed_fee' => number_format($fixedFeeInSender, 2),
            'percentage_fee' => number_format($percentageFeeAmount, 2),
            'total_fee' => number_format($totalFee, 2),
            'total_debit' => number_format($totalDebit, 2),
            'breakdown' => $breakdown
        ]);
    }

    public function success($id) { 
        $transfer = Transfer::where('id', $id) 
            ->where('sender_id', Auth::id()) 
            ->firstOrFail(); 
        return view('user.payments.success', compact('transfer')); 
    }

}
