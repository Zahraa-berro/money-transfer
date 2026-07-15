<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecuritySetting extends Model
{
    protected $table = 'security_settings';
    
    protected $fillable = [
        'key',
        'value',
        'description',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'value' => 'string'
    ];

   public static function getSecuritySettings()
{
    try {
        $settings = self::pluck('value', 'key')->all();
        
        \Log::info('Security settings from DB (raw):', $settings);

        $defaultSettings = [
            'max_failed_login_attempts' => '3',
            'reset_offense_after_days' => '7',
            'initial_lock_duration' => '30',
            'second_offense_duration' => '60',
            'third_offense_duration' => '120',
            'max_auto_lock_duration' => '1440',
            'enable_progressive_locking' => 'true',
            'enable_auto_unlock' => 'true',
            'failed_login_message' => 'Invalid credentials. Please try again.',
            'warning_attempts_message' => 'Invalid email or password. Warning: {attempts} attempt(s) remaining before account lock.',
            'account_locked_message' => 'Too many failed login attempts. Your account has been locked for security reasons.',
            'auto_lock_message' => 'Your account has been locked due to too many failed login attempts. {time} remaining.',
            'admin_lock_message' => 'Your account has been locked and requires administrator intervention. Please contact support.',
            'unverified_account_message' => 'Please verify your email before logging in.',
            'google_login_message' => 'This account was created with Google. Please sign in using Google.',
            'account_deleted_message' => 'This account has been deleted. Please contact support.',
        ];

        $mergedSettings = array_merge($defaultSettings, $settings);
        
        // Clean and convert values
        foreach ($mergedSettings as $key => &$value) {
            // Remove any extra quotes and trim whitespace
            $value = trim($value, ' "\'');
            
            // Convert numeric values
            if (in_array($key, [
                'max_failed_login_attempts',
                'reset_offense_after_days', 
                'initial_lock_duration',
                'second_offense_duration',
                'third_offense_duration',
                'max_auto_lock_duration'
            ])) {
                $value = (int) $value;
            }
            
            // Convert boolean values
            if (in_array($key, ['enable_progressive_locking', 'enable_auto_unlock'])) {
                $value = self::toBoolean($value);
            }
        }
        
        // Convert to object
        $settingsObject = (object) $mergedSettings;
        
        \Log::info('Security settings after cleaning:', (array) $settingsObject);

        return $settingsObject;
        
    } catch (\Exception $e) {
        \Log::error('Error in getSecuritySettings: ' . $e->getMessage());
        
        // Return basic fallback
        return (object) [
            'max_failed_login_attempts' => 3,
            'reset_offense_after_days' => 7,
            'initial_lock_duration' => 30,
            'second_offense_duration' => 60,
            'third_offense_duration' => 120,
            'max_auto_lock_duration' => 1440,
            'enable_progressive_locking' => true,
            'enable_auto_unlock' => true,
            'failed_login_message' => 'Invalid credentials. Please try again.',
            'warning_attempts_message' => 'Invalid email or password. Warning: {attempts} attempt(s) remaining before account lock.',
            'account_locked_message' => 'Too many failed login attempts. Your account has been locked for security reasons.',
            'auto_lock_message' => 'Your account has been locked due to too many failed login attempts. {time} remaining.',
            'admin_lock_message' => 'Your account has been locked and requires administrator intervention. Please contact support.',
            'unverified_account_message' => 'Please verify your email before logging in.',
            'google_login_message' => 'This account was created with Google. Please sign in using Google.',
            'account_deleted_message' => 'This account has been deleted. Please contact support.',
        ];
    }
}

/**
 * Convert various boolean representations to actual boolean
 */
private static function toBoolean($value): bool
{
    if (is_bool($value)) {
        return $value;
    }
    
    if (is_int($value)) {
        return $value !== 0;
    }
    
    if (is_string($value)) {
        $value = strtolower(trim($value, ' "\''));
        return in_array($value, ['true', '1', 'yes', 'on', 'enabled']);
    }
    
    return (bool) $value;
}
}
