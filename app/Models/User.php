<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    use Notifiable, HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'country',
        'phone',
        'gender',
        'dob',
        'currency',
        'google_id',
        'stripe_account_id',
        'wallet_balance',
        'verified',
        'validation_token',
        'validation_token_expiry_date',
        // Fraud detection fields
        'failed_login_attempts',
        'account_locked',
        'account_locked_until',
        'last_failed_login_attempt',
        'lock_offense_count',
        'last_lock_date',
        'requires_admin_unlock',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'validation_token',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'wallet_balance' => 'decimal:2',
        'validation_token_expiry_date' => 'datetime',
        'dob' => 'date',
        // Fraud detection casts
        'account_locked_until' => 'datetime',
        'last_failed_login_attempt' => 'datetime',
        'last_lock_date' => 'datetime',
        'requires_admin_unlock' => 'boolean',
        'account_locked' => 'boolean',
    ];

    /**
     * =============================================
     * FRAUD DETECTION & PROGRESSIVE LOCKING SYSTEM
     * =============================================
     */

    /**
     * Get security settings (singleton pattern)
     */
   public static function getSecuritySettings()
{
    return SecuritySetting::getSecuritySettings();
}

    /**
     * Increment failed login attempts and lock account if threshold reached
     */
    // In your User model
/**
 * Increment failed login attempts and lock account if threshold reached
 */
public function incrementFailedLoginAttempts()
{
    try {
        // Get security settings with fallback
        $securitySettings = $this->getSecuritySettingsWithFallback();
        
        $this->failed_login_attempts = $this->failed_login_attempts + 1;
        $this->last_failed_login_attempt = now();
        $this->save();

        \Log::info("Login attempt failed for user {$this->email}. Attempts: {$this->failed_login_attempts}/{$securitySettings->max_failed_login_attempts}");

        // Check if we should lock the account based on admin settings
        if ($this->failed_login_attempts >= $securitySettings->max_failed_login_attempts) {
            \Log::info("Account lock threshold reached for user {$this->email}. Locking account...");
            $this->lockAccount();
        }
        
    } catch (\Exception $e) {
        // Fallback: use basic logic without security settings
        \Log::error('Error in incrementFailedLoginAttempts: ' . $e->getMessage());
        
        $this->failed_login_attempts = $this->failed_login_attempts + 1;
        $this->last_failed_login_attempt = now();
        $this->save();

        // Basic lock after 3 attempts
        if ($this->failed_login_attempts >= 3) {
            $this->lockAccount();
        }
    }
}
/**
 * Get appropriate lock message with placeholders replaced
 */
public function getLockMessage()
{
    $securitySettings = SecuritySetting::getSecuritySettings();
    
    if ($this->requires_admin_unlock) {
        $message = $securitySettings->admin_lock_message;
    } else {
        $message = $securitySettings->auto_lock_message;
        $timeRemaining = $this->getLockDurationRemaining();
        
        // Replace placeholders
        $message = str_replace('{time}', $timeRemaining, $message);
    }
    
    return $message;
}
/**
 * Get security settings with proper fallback
 */
private function getSecuritySettingsWithFallback()
{
    try {
        $settings = SecuritySetting::getSecuritySettings();
        
        // Debug: log the settings we're getting
        \Log::info('Security settings retrieved:', [
            'max_failed_login_attempts' => $settings->max_failed_login_attempts ?? 'MISSING',
            'reset_offense_after_days' => $settings->reset_offense_after_days ?? 'MISSING',
            'initial_lock_duration' => $settings->initial_lock_duration ?? 'MISSING'
        ]);
        
        // Ensure the property exists
        if (!isset($settings->max_failed_login_attempts)) {
            throw new \Exception('Security settings missing max_failed_login_attempts property');
        }
        
        return $settings;
    } catch (\Exception $e) {
        \Log::warning('Using fallback security settings: ' . $e->getMessage());
        
        // Return basic fallback settings
        return (object) [
            'max_failed_login_attempts' => 3,
            'reset_offense_after_days' => 7,
            'initial_lock_duration' => 30,
            'second_offense_duration' => 60,
            'third_offense_duration' => 120,
            'max_auto_lock_duration' => 1440,
            'enable_progressive_locking' => true,
            'enable_auto_unlock' => true,
        ];
    }
}
    
   /**
 * Lock account with progressive duration based on offense count
 */
public function lockAccount()
{
    $securitySettings = self::getSecuritySettings();
    
    // Check if we should reset offense count (after reset period)
    $this->checkAndResetOffenseCount();

    // Calculate lock duration based on offense count
    $lockDuration = $this->calculateLockDuration();
    
    $lockData = [
        'account_locked' => true,
        'account_locked_until' => now()->addMinutes($lockDuration),
        'last_lock_date' => now(),
    ];

    // Check if this lock requires admin intervention
    if ($lockDuration >= $securitySettings->max_auto_lock_duration) {
        $lockData['requires_admin_unlock'] = true;
    }

    $this->update($lockData);

    // Increment offense count for progressive locking
    if ($securitySettings->enable_progressive_locking) {
        $this->increment('lock_offense_count');
    }

    // Log the fraud attempt
    FraudAttempt::create([
        'user_id' => $this->id,
        'attempt_type' => 'failed_login_attempts',
        'details' => "Account locked due to {$this->failed_login_attempts} failed login attempts. " .
                    "Lock duration: {$lockDuration} minutes. " .
                    "Offense count: {$this->lock_offense_count}",
        'blocked' => true
    ]);
}

/**
 * Calculate lock duration based on offense count
 */
public function calculateLockDuration()
{
    $securitySettings = self::getSecuritySettings();
    
    if (!$securitySettings->enable_progressive_locking) {
        return $securitySettings->initial_lock_duration;
    }

    $offenseCount = $this->lock_offense_count;

    switch ($offenseCount) {
        case 0:
            return $securitySettings->initial_lock_duration; // 30 minutes
        case 1:
            return $securitySettings->second_offense_duration; // 60 minutes
        case 2:
            return $securitySettings->third_offense_duration; // 120 minutes
        default:
            // For 3+ offenses, use exponential backoff or max duration
            $exponentialDuration = $securitySettings->third_offense_duration * pow(2, $offenseCount - 2);
            return min($exponentialDuration, $securitySettings->max_auto_lock_duration);
    }
}

/**
 * Check and reset offense count if reset period has passed
 */
public function checkAndResetOffenseCount()
{
    $securitySettings = self::getSecuritySettings();
    $resetDays = $securitySettings->reset_offense_after_days;

    if ($this->last_lock_date && 
        $this->last_lock_date->diffInDays(now()) >= $resetDays) {
        $this->update([
            'lock_offense_count' => 0,
            'last_lock_date' => null
        ]);
    }
}

/**
 * Check if account is currently locked
 */
public function isAccountLocked()
{
    $isLocked = $this->account_locked && 
               ($this->account_locked_until === null || $this->account_locked_until->isFuture());

    // Auto-unlock if the lock period has expired and auto-unlock is enabled
    if ($isLocked && $this->account_locked_until && $this->account_locked_until->isPast()) {
        $securitySettings = self::getSecuritySettings();
        
        if ($securitySettings->enable_auto_unlock && !$this->requires_admin_unlock) {
            $this->unlockAccount();
            return false;
        }
    }

    return $isLocked;
}
    /**
     * Unlock account (admin or automatic)
     */
    public function unlockAccount($byAdmin = false)
    {
        $unlockData = [
            'account_locked' => false,
            'account_locked_until' => null,
            'failed_login_attempts' => 0
        ];

        // If unlocked by admin, reset offense count and remove admin unlock requirement
        if ($byAdmin) {
            $unlockData['lock_offense_count'] = 0;
            $unlockData['requires_admin_unlock'] = false;
            $unlockData['last_lock_date'] = null;
        }

        $this->update($unlockData);

        // Log the unlock action
        FraudAttempt::create([
            'user_id' => $this->id,
            'attempt_type' => 'account_unlocked',
            'details' => $byAdmin ? 
                "Account manually unlocked by administrator" : 
                "Account automatically unlocked after lock period",
            'blocked' => false,
            'resolved_at' => now()
        ]);
    }

    /**
     * Reset failed login attempts
     */
    public function resetFailedLoginAttempts()
    {
        $this->update([
            'failed_login_attempts' => 0,
            'last_failed_login_attempt' => null
        ]);
    }

    /**
     * Get time until unlock in seconds
     */
    public function getTimeUntilUnlock()
    {
        if (!$this->isAccountLocked() || !$this->account_locked_until) {
            return 0;
        }

        return max(0, $this->account_locked_until->diffInSeconds(now()));
    }

    /**
     * Get human-readable lock duration remaining
     */
    public function getLockDurationRemaining()
    {
        if (!$this->isAccountLocked()) {
            return "Account not locked";
        }

        if ($this->requires_admin_unlock) {
            return "Requires administrator unlock";
        }

        if ($this->account_locked_until === null) {
            return "Indefinitely locked - contact admin";
        }

        $timeLeft = $this->getTimeUntilUnlock();
        if ($timeLeft > 0) {
            $minutes = ceil($timeLeft / 60);
            $hours = floor($minutes / 60);
            $remainingMinutes = $minutes % 60;

            if ($hours > 0) {
                return "{$hours}h {$remainingMinutes}m";
            } else {
                return "{$minutes} minute" . ($minutes == 1 ? '' : 's');
            }
        } else {
            return "Lock expired - should unlock automatically";
        }
    }

    /**
     * Get offense level description
     */
    public function getLockOffenseLevel()
    {
        if ($this->lock_offense_count === 0) {
            return "First offense";
        }

        $securitySettings = self::getSecuritySettings();
        $maxAutoLockOffense = 2; // After 2 offenses, we start requiring admin unlock

        if ($this->lock_offense_count <= $maxAutoLockOffense) {
            return "Offense #" . ($this->lock_offense_count + 1);
        } else {
            return "Multiple offenses - requires admin";
        }
    }

    /**
     * Check if user can perform transactions (not locked)
     */
    public function canPerformTransactions()
    {
        return !$this->isAccountLocked();
    }

    /**
     * =============================================
     * EXISTING METHODS (Enhanced with fraud checks)
     * =============================================
     */

    /**
     * Check if user has sufficient balance for transfer
     * Now includes account lock check
     */
    public function hasSufficientBalance($amount)
    {
        if ($this->isAccountLocked()) {
            return false;
        }
        
        return $this->wallet_balance >= $amount;
    }

    /**
     * Get available balance after deducting fees
     * Now includes account status check
     */
    public function getAvailableBalance()
    {
        if ($this->isAccountLocked()) {
            return 0;
        }
        
        return $this->wallet_balance;
    }

    /**
     * Validate transfer amount with fraud prevention
     */
    public function isValidTransferAmount($amount)
    {
        if ($this->isAccountLocked()) {
            return false;
        }
        
        return $amount >= 10.00 && $amount <= 2000.00;
    }

    /**
     * =============================================
     * EXISTING RELATIONSHIPS
     * =============================================
     */

    /**
     * Fraud attempts relationship
     */
    public function fraudAttempts()
    {
        return $this->hasMany(FraudAttempt::class);
    }


    public function transfers()
    {
        return $this->hasMany(Transfer::class);
    }

    public function sentTransfers()
    {
        return $this->hasMany(Transfer::class, 'sender_id');
    }

    public function agent()
    {
        return $this->hasOne(Agent::class);
    }

    public function beneficiaries()
    {
        return $this->hasMany(Beneficiary::class);
    }

    public function receivedTransfers()
    {
        return $this->hasManyThrough(Transfer::class, Beneficiary::class, 'user_id', 'beneficiary_id');
    }

    public function agentRequests()
    {
        return $this->hasMany(AgentRequest::class);
    }

    /**
     * User notification preferences (email, sms, app).
     */
    public function settings()
    {
        return $this->hasOne(\App\Models\Setting::class, 'user_id');
    }


    /**
     * =============================================
     * ADDITIONAL SECURITY METHODS
     * =============================================
     */

    /**
     * Get recent failed login attempts count
     */
    public function getRecentFailedAttempts($minutes = 60)
    {
        return FraudAttempt::where('user_id', $this->id)
            ->where('attempt_type', 'failed_login')
            ->where('created_at', '>=', now()->subMinutes($minutes))
            ->count();
    }

    /**
     * Check if user has suspicious activity
     */
    public function hasSuspiciousActivity()
    {
        return $this->isAccountLocked() || 
               $this->failed_login_attempts > 0 ||
               $this->fraudAttempts()->unresolved()->exists();
    }

    /**
     * Get security status for admin
     */
    public function getSecurityStatus()
    {
        if ($this->isAccountLocked()) {
            return [
                'status' => 'locked',
                'message' => $this->requires_admin_unlock ? 
                    'Account locked - requires admin unlock' : 
                    'Account locked - unlocks ' . $this->account_locked_until->diffForHumans(),
                'offense_level' => $this->getLockOffenseLevel()
            ];
        }

        if ($this->failed_login_attempts > 0) {
            $securitySettings = self::getSecuritySettings();
            $attemptsLeft = $securitySettings->max_failed_login_attempts - $this->failed_login_attempts;
            
            return [
                'status' => 'warning',
                'message' => "{$this->failed_login_attempts} failed login attempts. {$attemptsLeft} attempts remaining.",
                'offense_level' => 'No lock yet'
            ];
        }

        return [
            'status' => 'normal',
            'message' => 'No security issues detected',
            'offense_level' => 'No offenses'
        ];
    }
}
