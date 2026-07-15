<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Transfer extends Model
{
    use HasFactory;

    // Transfer amount limits
    const MIN_AMOUNT = 10.00;
    const MAX_AMOUNT = 2000.00;

    // Fraud detection constants
    const MAX_TRANSFERS_PER_MINUTE = 5;
    const LARGE_TRANSFER_AMOUNT = 1000.00; // Flag transfers above $1000

    protected $fillable = [
        'sender_id',
        'beneficiary_id',
        'agent_id',
        'amount',
        'currency_from',
        'currency_to',
        'exchange_rate',
        'fee',
        'total_amount',
        'payout_method',
        'status',
        'tracking_code',
        'initiated_at',
        'completed_at',
        // Fraud detection fields
        'flagged_as_fraud',
        'fraud_reason',
        'fraud_detected_at',
        'transaction_hash', // CHANGED: transfer_hash → transaction_hash
        'requires_review',
        'reviewed_by_admin_id',
        'reviewed_at',
        'admin_notes',
        // New fraud detection fields
        'risk_score',
        'fraud_detection_reasons',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'exchange_rate' => 'string',
        'fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'initiated_at' => 'datetime',
        'completed_at' => 'datetime',
        // Fraud detection casts
        'flagged_as_fraud' => 'boolean',
        'requires_review' => 'boolean',
        'fraud_detected_at' => 'datetime',
        'reviewed_at' => 'datetime',
        // New fraud detection casts
        'risk_score' => 'decimal:2',
        'fraud_detection_reasons' => 'array',
    ];

    /**
     * Generate unique hash for duplicate detection
     */
    public function generateTransactionHash() // CHANGED: generateTransferHash → generateTransactionHash
    {
        $this->transaction_hash = hash('sha256',  // CHANGED: transfer_hash → transaction_hash
            $this->sender_id . '-' . 
            $this->beneficiary_id . '-' . 
            $this->amount . '-' . 
            $this->currency_from . '-' . 
            microtime(true)
        );
    }

    /**
     * Run all fraud detection checks
     */

public function checkForFraud()
{
    \Log::info("=== FRAUD DETECTION STARTED for transfer #{$this->id} ===");

    // 🔥 NO DUPLICATE DETECTION - JUST RISK CLASSIFICATION
    
    \Log::info("Calling classifyTransaction()...");
    $classification = $this->classifyTransaction();
    
    \Log::info("Classification result:", $classification);
    
    // Set the risk assessment from classification
    $this->risk_score = $classification['risk_score'];
    $this->fraud_detection_reasons = $classification['reasons'];
    $this->requires_review = $classification['requires_review'];
    
    \Log::info("After classification - Risk: {$this->risk_score}, Review: " . ($this->requires_review ? 'YES' : 'NO'));

    // 🔥 CRITICAL: SAVE THE RISK DATA TO DATABASE
    $this->save();
    
    \Log::info("=== FRAUD DETECTION COMPLETED ===");
    \Log::info("Final - Risk: {$this->risk_score}, Review: " . ($this->requires_review ? 'YES' : 'NO') . ", Reasons: " . json_encode($this->fraud_detection_reasons));

    return true;
}

    /**
     * Get recent transfers count for frequency checking
     */
    public static function getRecentTransfersCount($userId, $timeRange = '1 minute')
    {
        return self::where('sender_id', $userId)
            ->where('created_at', '>=', now()->subMinute())
            ->count();
    }

    /**
     * Check for suspicious beneficiary patterns
     */
    public function isSuspiciousBeneficiaryPattern()
    {
        // Check if user has sent multiple transfers to same beneficiary recently
        $recentTransfersToSameBeneficiary = self::where('sender_id', $this->sender_id)
            ->where('beneficiary_id', $this->beneficiary_id)
            ->where('created_at', '>=', now()->subHours(24))
            ->count();

        // Consider it suspicious if more than 3 transfers to same beneficiary in 24 hours
        return $recentTransfersToSameBeneficiary >= 3;
    }

    /**
     * Flag transfer as fraud and block it
     */
    public function flagAsFraud($reason)
    {
        $this->update([
            'flagged_as_fraud' => true,
            'fraud_reason' => $reason,
            'fraud_detected_at' => now(),
            'requires_review' => true,
            'status' => 'rejected'
        ]);

        FraudAttempt::create([
            'user_id' => $this->sender_id,
            'attempt_type' => 'suspicious_transfer',
            'details' => "Transfer flagged as fraud: {$reason}. Amount: {$this->amount} {$this->currency_from}",
            'blocked' => true
        ]);

        // Optionally notify admin
        // AdminNotification::sendFraudAlert($this);
    }

    /**
     * Mark transfer as clean (approved by admin)
     */
    public function markAsClean($adminId = null, $notes = null)
    {
        $this->update([
            'flagged_as_fraud' => false,
            'requires_review' => false,
            'fraud_reason' => null,
            'reviewed_by_admin_id' => $adminId,
            'reviewed_at' => now(),
            'admin_notes' => $notes,
            'status' => 'pending' // Or whatever status it should have
        ]);

        // Log the approval
        FraudAttempt::create([
            'user_id' => $this->sender_id,
            'attempt_type' => 'transfer_approved',
            'details' => "Transfer #{$this->id} approved by admin. Notes: {$notes}",
            'blocked' => false,
            'resolved_at' => now()
        ]);
    }

    /**
     * Reject transfer (confirmed fraud by admin)
     */
    public function rejectTransfer($adminId = null, $notes = null)
    {
        $this->update([
            'flagged_as_fraud' => true,
            'requires_review' => false,
            'reviewed_by_admin_id' => $adminId,
            'reviewed_at' => now(),
            'admin_notes' => $notes,
            'status' => 'rejected'
        ]);

        FraudAttempt::create([
            'user_id' => $this->sender_id,
            'attempt_type' => 'transfer_rejected',
            'details' => "Transfer #{$this->id} rejected by admin. Reason: {$notes}",
            'blocked' => true,
            'resolved_at' => now()
        ]);
    }

    /**
     * Check if transfer requires admin review
     */
    public function requiresAdminReview()
    {
        return $this->requires_review || $this->flagged_as_fraud;
    }

    /**
     * Get transfers that need admin review
     */
    public static function needsReview()
    {
        return self::where('requires_review', true)
            ->orWhere('flagged_as_fraud', true)
            ->whereNull('reviewed_at');
    }

    /**
     * =============================================
     * EXISTING METHODS (Enhanced)
     * =============================================
     */

    /**
     * Validate transfer amount with fraud prevention
     */
    public static function isValidAmount($amount)
    {
        if ($amount >= self::LARGE_TRANSFER_AMOUNT) {
            // Large amounts are allowed but will be flagged for review
            return $amount >= self::MIN_AMOUNT && $amount <= self::MAX_AMOUNT;
        }
        
        return $amount >= self::MIN_AMOUNT && $amount <= self::MAX_AMOUNT;
    }

    /**
     * Scope for valid transfers (within amount limits)
     */
    public function scopeValidAmount($query)
    {
        return $query->whereBetween('amount', [self::MIN_AMOUNT, self::MAX_AMOUNT]);
    }

    /**
     * Scope for pending transfers
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for completed transfers
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for blocked/fraud transfers
     */
    public function scopeBlocked($query)
    {
        return $query->where('flagged_as_fraud', true)
                    ->orWhere('status', 'blocked');
    }

    /**
     * Scope for transfers requiring review
     */
    public function scopeNeedsReview($query)
    {
        return $query->where('requires_review', true)
                    ->whereNull('reviewed_at');
    }

    /**
     * Scope for large transfers
     */
    public function scopeLargeTransfers($query, $threshold = null)
    {
        $threshold = $threshold ?: self::LARGE_TRANSFER_AMOUNT;
        return $query->where('amount', '>=', $threshold);
    }

    /**
     * Scope for recent transfers (fraud detection)
     */
    public function scopeRecent($query, $minutes = 60)
    {
        return $query->where('created_at', '>=', now()->subMinutes($minutes));
    }

    /**
     * =============================================
     * RELATIONSHIPS
     * =============================================
     */

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function beneficiary()
    {
        return $this->belongsTo(Beneficiary::class, 'beneficiary_id')->withTrashed();
    }

    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by_admin_id');
    }

    public function fraudAttempts()
    {
        return $this->hasMany(FraudAttempt::class, 'user_id', 'sender_id');
    }

    /**
     * =============================================
     * EXISTING ATTRIBUTES & METHODS
     * =============================================
     */

    public function getConvertedAmountAttribute()
    {
        // If outgoing, show original amount
        if ($this->sender_id == auth()->id()) {
            return $this->amount;
        }

        // If incoming: convert using stored snapshot rate
        if ($this->beneficiary->account_id == auth()->id()) {

            // If exchange_rate missing (should not happen), fallback to amount
            if (!$this->exchange_rate || $this->exchange_rate == 1) {
                return $this->amount;
            }

            return round($this->amount * $this->exchange_rate, 2);
        }

        // Default fallback
        return $this->amount;
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to filter by payout method.
     */
    public function scopeByPayoutMethod($query, $method)
    {
        return $query->where('payout_method', $method);
    }

    /**
     * Get formatted amount with currency
     */
    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 2) . ' ' . $this->currency_from;
    }

    /**
     * Get formatted total amount with currency
     */
    public function getFormattedTotalAmountAttribute()
    {
        return number_format($this->total_amount, 2) . ' ' . $this->currency_from;
    }

    /**
     * Get formatted fee with currency
     */
    public function getFormattedFeeAttribute()
    {
        return number_format($this->fee, 2) . ' ' . $this->currency_from;
    }

    /**
     * Get beneficiary full name
     */

  public function getBeneficiaryFullNameAttribute()
{
    return $this->beneficiary->full_name ?? 'N/A';
}
public function getWalletReceiver()
{
    // beneficiary exists AND is wallet account
    if ($this->beneficiary && $this->beneficiary->isAccount == 1) {
        return \App\Models\User::find($this->beneficiary->account_id);
    }
    return null;
}

public function getDisplayBeneficiaryAttribute()
{
    // Wallet → Wallet transfer
    if ($this->payout_method === 'wallet' 
        && $this->beneficiary 
        && $this->beneficiary->isAccount == 1) {

        $receiver = $this->getWalletReceiver();
        return $receiver->name ?? 'Unknown Wallet User';
    }

    // Normal transfer (bank/cash/agent)
    return $this->beneficiary->full_name ?? 'N/A';
}





    /**
     * =============================================
     * NEW FRAUD DETECTION ATTRIBUTES
     * =============================================
     */

    /**
     * Get fraud status badge
     */
    public function getFraudStatusBadgeAttribute()
    {
        if ($this->flagged_as_fraud) {
            return '<span class="badge bg-danger">Fraud</span>';
        } elseif ($this->requires_review) {
            return '<span class="badge bg-warning">Under Review</span>';
        } else {
            return '<span class="badge bg-success">Clean</span>';
        }
    }

    /**
     * Check if transfer is suspicious
     */
    public function getIsSuspiciousAttribute()
    {
        return $this->flagged_as_fraud || $this->requires_review;
    }

    /**
     * Get transfer risk level
     */
    public function getRiskLevelAttribute()
    {
        if ($this->flagged_as_fraud) {
            return 'high';
        } elseif ($this->requires_review) {
            return 'medium';
        } elseif ($this->amount >= self::LARGE_TRANSFER_AMOUNT) {
            return 'low';
        } else {
            return 'none';
        }
    }

    /**
     * Classify transaction for fraud detection
     */
    public function classifyTransaction()
    {
        $riskScore = 0;
        $reasons = [];
        $requiresReview = false;

        \Log::info("Classifying transaction #{$this->id}, Amount: {$this->amount}");

        // 1. Large Amount Check
        $largeAmountThreshold = 5000;
        if ($this->amount > $largeAmountThreshold) {
            $riskScore += 30;
            $reasons[] = "Large amount ($" . number_format($this->amount) . " exceeds $$largeAmountThreshold threshold)";
            \Log::info("Large amount detected: {$this->amount}");
        }

        // 2. Rapid Successive Transactions
        $recentTransactionsCount = self::where('sender_id', $this->sender_id)
            ->where('created_at', '>=', now()->subHours(24))
            ->count();
            
        $maxDailyTransactions = 3;
        if ($recentTransactionsCount > $maxDailyTransactions) {
            $riskScore += 25;
            $reasons[] = "Multiple transactions ($recentTransactionsCount) within 24 hours";
            \Log::info("Rapid transactions detected: {$recentTransactionsCount}");
        }

        // 3. Unusual Time
        $hour = $this->created_at ? $this->created_at->hour : now()->hour;
        if ($hour >= 23 || $hour <= 5) {
            $riskScore += 15;
            $reasons[] = "Unusual transaction time (" . $hour . ":00)";
            \Log::info("Unusual time detected: {$hour}:00");
        }

        // 4. High-Risk Countries
        $highRiskCountries = ['NG', 'VN', 'RU', 'UA', 'PK'];
        if ($this->beneficiary && in_array($this->beneficiary->country, $highRiskCountries)) {
            $riskScore += 20;
            $reasons[] = "High-risk country: " . $this->beneficiary->country;
            \Log::info("High-risk country detected: {$this->beneficiary->country}");
        }

        // Determine if review is required
        $requiresReview = $riskScore >= 50;

        \Log::info("Final classification - Risk: {$riskScore}, Review: " . ($requiresReview ? 'YES' : 'NO') . ", Reasons: " . json_encode($reasons));

        return [
            'risk_score' => $riskScore,
            'requires_review' => $requiresReview,
            'reasons' => $reasons,
            'risk_level' => $this->getRiskLevelFromScore($riskScore)
        ];
    }

    /**
     * Get risk level based on score
     */
    private function getRiskLevelFromScore($score)
    {
        if ($score >= 80) return 'high';
        if ($score >= 50) return 'medium';
        if ($score >= 20) return 'low';
        return 'normal';
    }

    /**
     * Auto-classify transactions on creation
     */
  protected static function boot()
{
    parent::boot();

    static::creating(function ($transfer) {
        // Generate transaction hash but don't use it for duplicate detection
        $transfer->generateTransactionHash();
    });

    static::created(function ($transfer) {
        \Log::info("=== Transfer #{$transfer->id} CREATED ===");
        \Log::info("Amount: {$transfer->amount}, Beneficiary: {$transfer->beneficiary_id}");
        
        // Run fraud detection (classification only)
        $transfer->checkForFraud();
        
        \Log::info("=== After fraud detection ===");
        \Log::info("Risk Score: " . ($transfer->risk_score ?? 'NULL'));
        \Log::info("Requires Review: " . ($transfer->requires_review ? 'YES' : 'NO'));
        \Log::info("Fraud Reasons: " . json_encode($transfer->fraud_detection_reasons ?? 'NULL'));
    });
}

    /**
     * Scope to get only suspicious transactions (for admin page)
     */
    public function scopeSuspicious($query)
    {
        return $query->where('requires_review', true)
                    ->whereNull('reviewed_at') // Only unreviewed ones
                    ->orderBy('risk_score', 'desc')
                    ->orderBy('created_at', 'desc');
    }

    /**
     * Scope to get reviewed transactions
     */
    public function scopeReviewed($query)
    {
        return $query->whereNotNull('reviewed_at');
    }

    /**
     * Scope to get clean transactions (not suspicious)
     */
    public function scopeClean($query)
    {
        return $query->where('requires_review', false)
                    ->whereNull('reviewed_at');
    }

    /**
     * Get risk badge color
     */
    public function getRiskBadgeAttribute()
    {
        return match($this->getRiskLevelFromScore($this->risk_score ?? 0)) {
            'high' => 'bg-red-600',
            'medium' => 'bg-orange-500',
            'low' => 'bg-yellow-500',
            default => 'bg-green-600'
        };
    }

    /**
     * Get risk level text
     */
    public function getRiskLevelTextAttribute()
    {
        return $this->getRiskLevelFromScore($this->risk_score ?? 0);
    }

}