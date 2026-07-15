<?php
// app/Models/FraudRule.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FraudRule extends Model
{
    use HasFactory;

    const RULE_TYPES = [
        'transaction_frequency' => 'transaction_frequency',
        'transaction_amount' => 'transaction_amount',
        'login_attempts' => 'login_attempts',
        'geographic_anomaly' => 'geographic_anomaly'
    ];

    const ACTIONS = [
        'block' => 'block',
        'flag' => 'flag',
        'require_verification' => 'require_verification'
    ];

    protected $fillable = [
        'name', 'rule_type', 'conditions', 'action',
        'active', 'priority', 'description'
    ];

    protected $casts = [
        'conditions' => 'array',
        'active' => 'boolean'
    ];

    public function evaluateTransaction(Transfer $transaction)
    {
        if (!$this->active) {
            return false;
        }

        switch ($this->rule_type) {
            case 'transaction_frequency':
                return $this->evaluateFrequencyRule($transaction);
            case 'transaction_amount':
                return $this->evaluateAmountRule($transaction);
            default:
                return false;
        }
    }

    private function evaluateFrequencyRule(Transfer $transaction)
    {
        $maxTransactions = $this->conditions['max_transactions_per_minute'] ?? 5;
        $timeWindow = ($this->conditions['time_window_minutes'] ?? 1) * 60;

        $recentCount = Transfer::getRecentTransactionsCount(
            $transaction->user_id
        );

        if ($recentCount >= $maxTransactions) {
            $transaction->flagAsFraud(
                "Transaction frequency rule violated: {$recentCount} transactions in 1 minute"
            );
            return true;
        }

        return false;
    }

    private function evaluateAmountRule(Transfer $transaction)
    {
        $maxAmount = $this->conditions['max_amount'] ?? 10000;

        if ($transaction->amount > $maxAmount) {
            $transaction->flagAsFraud(
                "Transaction amount rule violated: {$transaction->amount} exceeds {$maxAmount}"
            );
            return true;
        }

        return false;
    }
}