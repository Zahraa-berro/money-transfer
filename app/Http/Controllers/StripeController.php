<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Transfer;
use Stripe\PaymentIntent;
use Stripe\Webhook;

class StripeController extends Controller
{

    public function createPaymentIntent(Request $req)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $user = auth()->user();
        $userCurrency = $user->currency ?? 'USD';

        $amountLocal = (float)$req->amount;   // LBP, EUR, etc.

        // Convert local currency → USD
        $converted = $this->convertAmount($userCurrency, 'USD', $amountLocal);

        if (!$converted) {
            return response()->json([
                'success' => false,
                'error' => 'Exchange rate not found.'
            ], 422);
        }

        $amountUSD = $converted['converted'];       // EX: 1,000,000 LBP → 11.00 USD
        $stripeAmount = round($amountUSD * 100);    // cents

        // Create PaymentIntent with *USD* amount
        $intent = PaymentIntent::create([
            'amount' => $stripeAmount,
            'currency' => 'usd',
            'metadata' => [
                'user_id' => $user->id,
                'type' => 'wallet_topup',
                'amount_local' => $amountLocal,
                'currency_local' => $userCurrency,
            ]
        ]);

        return response()->json([
            'success' => true,
            'clientSecret' => $intent->client_secret,
            'usd_amount' => $amountUSD
        ]);
    }


    public function transferToAgent($connectedAccountId, $amount)
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $transfer = Transfer::create([
            'amount' => $amount * 100,
            'currency' => 'usd',
            'destination' => $connectedAccountId, // acct_...
        ]);
        return $transfer;
    }

    public function webhook(Request $req)
    {
        $payload = $req->getContent();
        $sigHeader = $req->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret'); // test webhook secret

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\Exception $e) {
            return response('Invalid webhook', 400);
        }

        if ($event->type === 'payment_intent.succeeded') {
            $pi = $event->data->object;
            // update DB: mark transfer ready. Then create Transfer if desired.
        }

        return response('OK', 200);
    }
    public function createWalletIntent(Request $req)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $amount = ((float) $req->amount) * 100; // $ amount → cents

        $intent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'usd',
            'metadata' => [
                'user_id' => auth()->id(),
                'type' => 'wallet_topup'
            ],
        ]);

        return response()->json(['clientSecret' => $intent->client_secret]);
    }

    public function confirmWalletTopup(Request $req)
    {
        $user = auth()->user();

        // Amount charged in USD
        $amountUSD = (float) $req->amount;

        // Convert USD → user currency
        $userCurrency = $user->currency ?? 'USD';

        $converted = $this->convertAmount('USD', $userCurrency, $amountUSD);

        if (!$converted) {
            return response()->json([
                'success' => false,
                'error' => 'Exchange rate not found.'
            ], 422);
        }

        $amountInUserCurrency = $converted['converted']; // EX: 100 USD → 8,900,000 LBP

        // Update wallet
        $user->wallet_balance += $amountInUserCurrency;
        $user->save();

        // (Optional) Save history entry
        // WalletHistory::create([...]);

        return response()->json([
            'success' => true,
            'added_amount' => $amountInUserCurrency,
            'currency' => $userCurrency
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

        // direct conversion
        $rate = \App\Models\ExchangeRate::where('from_currency', $from)
            ->where('to_currency', $to)
            ->value('rate');

        // reverse conversion
        if (!$rate) {
            $reverse = \App\Models\ExchangeRate::where('from_currency', $to)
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
            'converted' => round($amount * $rate, 2)
        ];
    }




}
