<?php
// app/Http/Controllers/Admin/FraudDetectionController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FraudAttempt;
use App\Models\Transaction;
use App\Models\Transfer;
use App\Models\User;
use Illuminate\Http\Request;

class FraudDetectionController extends Controller
{
    public function index()
    {
        $fraudAttempts = FraudAttempt::unresolved()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total_blocked' => FraudAttempt::blocked()->unresolved()->count(),
            'recent_attempts' => FraudAttempt::recent(now()->subDay())->count(),
            'resolved_today' => FraudAttempt::resolved()
                ->whereDate('resolved_at', today())
                ->count()
        ];

        return view('admin.fraud-detection.index', compact('fraudAttempts', 'stats'));
    }

    public function show(FraudAttempt $fraudAttempt)
    {
        return view('admin.fraud-detection.show', compact('fraudAttempt'));
    }

    public function resolve(FraudAttempt $fraudAttempt)
    {
        $fraudAttempt->resolve();

        return redirect()->route('admin.fraud-detection.index')
            ->with('success', 'Fraud attempt resolved successfully');
    }

    public function suspiciousTransactions()
    {
        $transactions = Transfer::where('requires_review', true)
            ->orWhere('flagged_as_fraud', true)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.fraud-detection.suspicious-transactions', compact('transactions'));
    }

    public function reviewTransaction(Request $request, Transfer $transaction)
    {
        $action = $request->input('action_type');

        if ($action === 'approve') {
            $transaction->markAsClean();
            $message = 'Transaction approved successfully';
        } elseif ($action === 'reject') {
            $transaction->flagAsFraud('Manually rejected by admin');
            $message = 'Transaction rejected and flagged as fraud';
        }

        return redirect()->route('admin.fraud-detection.suspicious-transactions')
            ->with('success', $message);
    }

    public function lockedAccounts()
    {
        $lockedUsers = User::where('account_locked', true)
            ->where(function ($query) {
                $query->whereNull('account_locked_until')
                    ->orWhere('account_locked_until', '>', now());
            })
            ->paginate(20);

        return view('admin.fraud-detection.locked-accounts', compact('lockedUsers'));
    }

    public function unlockAccount(User $user)
    {
        $user->unlockAccount();

        return redirect()->route('admin.fraud-detection.locked-accounts')
            ->with('success', 'Account unlocked successfully');
    }
}