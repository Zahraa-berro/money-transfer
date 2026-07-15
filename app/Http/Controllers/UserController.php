<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Transfer;
use App\Models\FraudAttempt;
use App\Models\SecuritySetting;

class UserController extends Controller
{
    // 🟢 Show registration form
    public function showRegisterForm()
    {
        return view('authentication.Register');
    }

    // 🟢 Handle registration
    public function register(Request $request)
    {
        Log::info('✅ Register method reached', $request->all());

        $request->validate([
            'fullname' => ['required', 'regex:/^[A-Za-zÀ-ÿ\s\-]{2,100}$/'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
            'gender' => ['required', 'in:male,female'],
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(10)->toDateString()],
            'phone' => ['required', 'regex:/^\+961[0-9]{7,8}$/', 'max:20'],
            'country' => ['required', 'regex:/^[A-Za-zÀ-ÿ\s\-]+$/', 'max:100'],
        ]);

        try {
            $token = Str::random(64);
            $expiryDate = Carbon::now()->addDay();

            $user = User::create([
                'name' => $request->fullname,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'gender' => $request->gender,
                'dob' => $request->dob,
                'phone' => $request->phone,
                'country' => $request->country,
                'role' => 'user',
                'verified' => false,
                'validation_token' => $token,
                'validation_token_expiry_date' => $expiryDate,
                // Initialize fraud detection fields
                'failed_login_attempts' => 0,
                'account_locked' => false,
                'account_locked_until' => null,
                'lock_offense_count' => 0,
                'requires_admin_unlock' => false,
            ]);

            // ✅ Send verification email
            try {
                Mail::send('emails.verify', [
                    'name' => $user->name,
                    'token' => $token,
                ], function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Verify Your Email - Money Transfer App');
                });

                Log::info("📧 Verification email sent to: " . $user->email);
            } catch (\Throwable $mailErr) {
                Log::error('❌ Verification email failed: ' . $mailErr->getMessage());
            }

            return redirect()->route('register.success', ['email' => $user->email]);
        } catch (\Exception $e) {
            Log::error('❌ Registration failed: ' . $e->getMessage());
            return back()->with('error', 'Registration failed. Please try again.');
        }
    }

    // 🟢 Show login form
    public function showLoginForm()
    {
        return view('authentication.Login');
    }

    // 🟢 Handle login with fraud detection and security settings messages
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user) {
        // Get security settings for messages
        $securitySettings = SecuritySetting::getSecuritySettings();
        $failedMessage = $securitySettings->failed_login_message ?? 'Invalid credentials. Please try again.';
        
        // Log attempt for non-existent user
        FraudAttempt::create([
            'user_id' => null,
            'attempt_type' => 'failed_login_nonexistent_user',
            'details' => "Failed login attempt for non-existent user: {$request->email}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'blocked' => false
        ]);

        return response()->json(['message' => $failedMessage], 404);
    }

    // Check if user is soft deleted
    if ($user->trashed()) {
        $securitySettings = SecuritySetting::getSecuritySettings();
        $deletedMessage = $securitySettings->account_deleted_message ?? 'This account has been deleted. Please contact support.';
        
        return response()->json(['message' => $deletedMessage], 403);
    }


if ($user->isAccountLocked()) {
    $this->incrementLoginAttempts($request);
    
    $message = $user->getLockMessage();

    // Log the locked account attempt
    FraudAttempt::create([
        'user_id' => $user->id,
        'attempt_type' => 'attempted_login_while_locked',
        'details' => "Login attempt while account is locked. Offense count: {$user->lock_offense_count}. " . $user->getLockDurationRemaining(),
        'ip_address' => $request->ip(),
        'user_agent' => $request->userAgent(),
        'blocked' => true
    ]);
    
    return response()->json(['message' => $message], 423);
}

    if ($user && !$user->password) {
        $securitySettings = SecuritySetting::getSecuritySettings();
        $googleLoginMessage = $securitySettings->google_login_message ?? 'This account was created with Google. Please sign in using Google.';
        
        return response()->json(['message' => $googleLoginMessage], 403);
    }

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $user = Auth::user();

        if (!$user->verified) {
            Auth::logout();
            $securitySettings = SecuritySetting::getSecuritySettings();
            $unverifiedMessage = $securitySettings->unverified_account_message ?? 'Please verify your email before logging in.';
            
            return response()->json(['message' => $unverifiedMessage], 403);
        }

        // ✅ Successful login - reset failed attempts
        $user->resetFailedLoginAttempts();
        
        // Log successful login after lock period (if applicable)
        if ($user->lock_offense_count > 0) {
            FraudAttempt::create([
                'user_id' => $user->id,
                'attempt_type' => 'successful_login_after_lock',
                'details' => "Successful login after previous lock. Previous offense count: {$user->lock_offense_count}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'blocked' => false
            ]);
        }

        $request->session()->regenerate();

        // ✅ Role-based redirection after authentication
        if ($user->role === 'admin') {
            return response()->json(['redirect' => route('admin.dashboard')]);
        }

        if ($user->role === 'agent') {
            return response()->json(['redirect' => route('agent.dashboard')]);
        }

        // ✅ Regular user flow
        if (empty($user->dob) || empty($user->phone) || empty($user->country) || empty($user->gender)) {
            return response()->json(['redirect' => route('complete.profile')]);
        }

        return response()->json(['redirect' => route('home')]);
    }

    // ✅ If login fails, increment failed attempts (triggers progressive locking)
    if ($user) {
        $user->incrementFailedLoginAttempts();
        
        // Get security settings for user feedback
        $securitySettings = SecuritySetting::getSecuritySettings();
        $attemptsLeft = $securitySettings->max_failed_login_attempts - $user->failed_login_attempts;
        
        // Determine which message to show based on attempts remaining
        if ($attemptsLeft <= 0) {
            // This should trigger account lock, but just in case
            $message = $securitySettings->account_locked_message ?? 'Too many failed attempts. Account locked.';
        } elseif ($attemptsLeft <= 2) {
            $warningMessage = $securitySettings->warning_attempts_message ?? "Invalid email or password. Warning: {$attemptsLeft} attempt(s) remaining before account lock.";
            $message = str_replace('{attempts}', $attemptsLeft, $warningMessage);
        } else {
            $failedMessage = $securitySettings->failed_login_message ?? 'Invalid email or password.';
            $message = $failedMessage;
        }
        
        // Log the failed attempt
        FraudAttempt::create([
            'user_id' => $user->id,
            'attempt_type' => 'failed_login',
            'details' => "Failed login attempt. Total attempts: {$user->failed_login_attempts}. Security settings threshold: {$securitySettings->max_failed_login_attempts}",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'blocked' => false
        ]);
        
        // Check if this failed attempt triggered a lock
        if ($user->isAccountLocked()) {
            $lockDuration = $user->calculateLockDuration();
            FraudAttempt::create([
                'user_id' => $user->id,
                'attempt_type' => 'account_locked',
                'details' => "Account locked due to excessive failed login attempts. Offense count: {$user->lock_offense_count}. Lock duration: {$lockDuration} minutes",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'blocked' => true
            ]);
        }
    } else {
        $securitySettings = SecuritySetting::getSecuritySettings();
        $message = $securitySettings->failed_login_message ?? 'Invalid email or password.';
    }

    return response()->json(['message' => $message], 401);
}

    // 🟢 Email verification
    public function verifyEmail(Request $request)
    {
        $token = $request->query('token');
        $user = User::where('validation_token', $token)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Invalid verification token.');
        }

        // Check if user is soft deleted
        if ($user->trashed()) {
            return redirect()->route('login')->with('error', 'This account has been deleted. Please contact support.');
        }

        if (Carbon::now()->greaterThan($user->validation_token_expiry_date)) {
            return redirect()->route('login')->with('error', 'Verification link has expired.');
        }

        $user->update([
            'verified' => true,
            'validation_token' => null,
            'validation_token_expiry_date' => null,
        ]);

        Log::info('✅ User verified successfully', ['email' => $user->email]);

        return view('authentication.verify-success');
    }

    // 🟢 Show Complete Profile Form
    public function showCompleteProfileForm()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        return view('authentication.complete-profile', compact('user'));
    }

    // 🟢 Save Complete Profile
    public function saveCompleteProfile(Request $request)
    {
        $request->validate([
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(10)->toDateString()],
            'country' => ['required', 'regex:/^[A-Za-zÀ-ÿ\s\-]+$/', 'max:100'],
            'phone' => ['required', 'regex:/^\+961[0-9]{7,8}$/', 'max:20'],
            'gender' => ['required', 'in:male,female,other'],
            'password' => ['nullable', 'min:6', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        $updateData = [
            'dob' => $request->dob,
            'country' => $request->country,
            'phone' => $request->phone,
            'gender' => $request->gender,
        ];

        if (!empty($request->password)) {
            $updateData['password'] = bcrypt($request->password);
        }

        $user->update($updateData);

        Log::info('🟢 User completed profile: ' . $user->email);

        return redirect()->route('home');
    }

    // 🟢 Logout with security logging
    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Log logout activity
        if ($user) {
            FraudAttempt::create([
                'user_id' => $user->id,
                'attempt_type' => 'user_logout',
                'details' => "User logged out successfully",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'blocked' => false
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }

    // 🟢 Settings page
    public function settings()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        // Get security status for display
        $securityStatus = $user->getSecurityStatus();

        return view('user.settings', compact('user', 'securityStatus'));
    }

    // 🟢 Update Basic Profile Info (Name & Phone)
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user = Auth::user();

        $user->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        return back()->with('success_profile', '✅ Profile updated successfully.');
    }

    // 🟢 Update Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            // Log failed password change attempt
            FraudAttempt::create([
                'user_id' => $user->id,
                'attempt_type' => 'failed_password_change',
                'details' => "Failed password change attempt - incorrect current password",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'blocked' => false
            ]);

            return back()->with('error_password', '❌ Current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Log successful password change
        FraudAttempt::create([
            'user_id' => $user->id,
            'attempt_type' => 'password_changed',
            'details' => "Password changed successfully",
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'blocked' => false
        ]);

        return back()->with('success_password', '✅ Password updated successfully.');
    }

    // 🟢 Update Notification Settings
    public function updateNotifications(Request $request)
    {
        $user = Auth::user();

        // Example if you want to store notification settings
        $user->update([
            'email_notifications' => $request->has('email_notifications'),
            'sms_notifications'   => $request->has('sms_notifications'),
        ]);

        return back()->with('success_notifications', '✅ Notification preferences updated successfully.');
    }

    // 🟢 Dashboard (User Home)
    public function dashboard()
    {
        $user = Auth::user();

        // Check if user account is locked (shouldn't happen if they're logged in, but good for safety)
        if ($user->isAccountLocked()) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Your account has been locked. Please contact support.');
        }

        $transfers = Transfer::with(['beneficiary', 'sender'])
            ->where('sender_id', $user->id)                        // sent by user
            ->orWhereHas('beneficiary', function ($q) use ($user) { // received by user
                $q->where('account_id', $user->id);
            })
           ->latest()
            ->take(5)
            ->get();

        $totaltransfers = Transfer::with(['beneficiary', 'sender'])
            ->where('sender_id', $user->id)                        // sent by user
            ->orWhereHas('beneficiary', function ($q) use ($user) { // received by user
                $q->where('account_id', $user->id);
            })
            ->get();

        $totalTransfers = $totaltransfers->sum(function ($t) use ($user) {

            $isOutgoing = $t->sender_id == $user->id;
            $isIncoming = $t->beneficiary->account_id == $user->id;

            if ($isOutgoing) {
                return $t->amount; // original
            }

            if ($isIncoming) {
                return $t->converted_amount; // accessor we created
            }

            return 0;
        });
        $pendingCount = $totaltransfers->where('status', 'pending')->count();
        $beneficiaryCount = Beneficiary::where('user_id', $user->id)->count();
        $walletBalance = $user->wallet_balance ?? 0;
        $currency = $user->currency ??"USD";

        return view('user.home', compact(
            'transfers',
            'totalTransfers',
            'pendingCount',
            'beneficiaryCount',
            'walletBalance',
            'currency',
        ));
    }

   
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(12);
        return view('user.usersList', compact('users'));
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('user.userView', compact('user'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent admin from deleting themselves
        if ($user->id === auth()->id()) {
            return redirect()->back()
                            ->with('error', 'You cannot delete your own account!');
        }

        $user->delete(); // This will set deleted_at timestamp (soft delete)

        return redirect()->route('admin.users.list')
                        ->with('success', 'User deleted successfully!');
    }

    public function showSetPasswordForm()
    {
        return view('authentication.set-password');
    }

    public function setPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();
        $user->password = bcrypt($request->password);
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Password set successfully.');
    }

    public function addToWallet(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $user = Auth::user();

        // Check if user account is locked before allowing wallet operations
        if ($user->isAccountLocked()) {
            return back()->with('error', 'Your account is locked. Please contact support to unlock your account.');
        }

        // ADD money to wallet
        $user->increment('wallet_balance', $request->amount);

        return back()->with('success', 'Wallet credited successfully!');
    }

    /**
     * Increment login attempts (for throttling)
     */
    protected function incrementLoginAttempts(Request $request)
    {
        $request->session()->put(
            'login_attempts',
            $request->session()->get('login_attempts', 0) + 1
        );
    }

    /**
     * Get security status for user
     */
    public function getSecurityStatus()
    {
        $user = Auth::user();
        
        if (!$user) {
            return null;
        }

        return $user->getSecurityStatus();
    }

    /**
     * Unlock user account (admin function)
     */
    public function unlockAccount($id)
    {
        $user = User::findOrFail($id);
        
        // Only admins can unlock accounts
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $user->unlockAccount(true); // true indicates admin unlock

        return redirect()->back()->with('success', "Account for {$user->email} has been unlocked successfully.");
    }

    /**
     * Reset user offense count (admin function)
     */
    public function resetOffenseCount($id)
    {
        $user = User::findOrFail($id);
        
        // Only admins can reset offense counts
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Unauthorized action.');
        }

        $user->update([
            'lock_offense_count' => 0,
            'last_lock_date' => null,
            'requires_admin_unlock' => false
        ]);

        return redirect()->back()->with('success', "Offense count for {$user->email} has been reset successfully.");
    }

    // =============================================
    // FRAUD DETECTION METHODS
    // =============================================





    public function fraudDashboard()
    {
        // Check if user is admin
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }

        $fraudAttempts = FraudAttempt::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $stats = [
            'total_blocked' => FraudAttempt::where('blocked', true)->count(),
            'recent_attempts' => FraudAttempt::where('created_at', '>=', now()->subDay())->count(),
            'resolved_today' => FraudAttempt::whereDate('resolved_at', today())->count(),
            'locked_accounts' => User::where('account_locked', true)->count(),
            'pending_review' => Transfer::where('requires_review', true)->count(),
        ];

        return view('admin.fraud-detection.index', compact('fraudAttempts', 'stats'));
    }

    /**
     * 🟢 Suspicious Transactions - Only shows transactions needing admin approval
     */
    public function suspiciousTransactions()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }

        // Get ONLY transactions that require admin review AND haven't been reviewed yet
        $transactions = Transfer::suspicious() // Using the scope we defined
            ->with(['sender', 'beneficiary'])
            ->paginate(15);

        // Statistics for the dashboard
        $stats = [
            'pending_review' => Transfer::suspicious()->count(),
            'total_reviewed' => Transfer::reviewed()->count(),
            'total_clean' => Transfer::clean()->count(),
            'high_risk' => Transfer::suspicious()->where('risk_score', '>=', 80)->count(),
        ];

        return view('admin.fraud-detection.suspicious-transactions', compact('transactions', 'stats'));
    }

    /**
     * 🟢 Locked Accounts
     */
    public function lockedAccounts()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }

        $lockedUsers = User::where('account_locked', true)
            ->where(function ($query) {
                $query->where('requires_admin_unlock', true) // Accounts that require admin unlock
                      ->orWhere(function ($subQuery) {
                          $subQuery->where('requires_admin_unlock', false)
                                   ->where(function ($innerQuery) {
                                       $innerQuery->whereNull('account_locked_until')
                                                 ->orWhere('account_locked_until', '>', now());
                                   });
                      });
            })
            ->withCount(['fraudAttempts' => function ($query) {
                $query->where('blocked', true);
            }])
            ->orderBy('account_locked_until', 'asc')
            ->paginate(15);

        return view('admin.fraud-detection.locked-accounts', compact('lockedUsers'));
    }

    /**
     * 🟢 Unlock Account (from locked accounts page)
     */
    public function unlockUserAccount(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }

        $user = User::findOrFail($id);
        $user->unlockAccount(true); // true indicates admin unlock

        return redirect()->route('admin.fraud-detection.locked-accounts')
            ->with('success', "Account for {$user->email} has been unlocked successfully.");
    }

    public function securitySettings()
    {
        // Use the same getSecuritySettings method that your login system uses
        $settings = SecuritySetting::getSecuritySettings();
        
        // Log for debugging
        \Log::info('Security settings for form:', (array) $settings);

        return view('admin.fraud-detection.security-settings', compact('settings'));
    }

    public function updateSecuritySettings(Request $request)
    {
        $validated = $request->validate([
            'max_failed_login_attempts' => 'required|integer|min:1|max:10',
            'reset_offense_after_days' => 'required|integer|min:1|max:30',
            'initial_lock_duration' => 'required|integer|min:1|max:1440',
            'second_offense_duration' => 'required|integer|min:1|max:1440',
            'third_offense_duration' => 'required|integer|min:1|max:1440',
            'max_auto_lock_duration' => 'required|integer|min:1|max:10080',
            'failed_login_message' => 'required|string|max:255',
            'warning_attempts_message' => 'required|string|max:255',
            'account_locked_message' => 'required|string|max:255',
            'auto_lock_message' => 'required|string|max:255',
            'admin_lock_message' => 'required|string|max:255',
            'unverified_account_message' => 'required|string|max:255',
            'google_login_message' => 'required|string|max:255',
            'account_deleted_message' => 'required|string|max:255',
            'enable_progressive_locking' => 'sometimes',
            'enable_auto_unlock' => 'sometimes',
        ]);

        // Handle checkbox values - store as simple strings
        $validated['enable_progressive_locking'] = $request->has('enable_progressive_locking') ? 'true' : 'false';
        $validated['enable_auto_unlock'] = $request->has('enable_auto_unlock') ? 'true' : 'false';

        foreach ($validated as $key => $value) {
            SecuritySetting::updateOrCreate(
                ['key' => $key],
                ['value' => (string) $value] // Store as simple string
            );
        }

        return redirect()->route('admin.security-settings')
            ->with('success', 'Security settings updated successfully.');
    }

    /**
     * 🟢 Resolve Fraud Attempt
     */
    public function resolveFraudAttempt($id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }

        $fraudAttempt = FraudAttempt::findOrFail($id);
        $fraudAttempt->update(['resolved_at' => now()]);

        return redirect()->route('admin.fraud-detection.index')
            ->with('success', 'Fraud attempt marked as resolved.');
    }

    /**
     * 🟢 Force Unlock All Accounts
     */
    public function forceUnlockAll()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }

        $lockedUsers = User::where('account_locked', true)->get();
        
        foreach ($lockedUsers as $user) {
            $user->unlockAccount(true);
        }

        return redirect()->route('admin.fraud-detection.locked-accounts')
            ->with('success', "All {$lockedUsers->count()} accounts have been unlocked.");
    }

    /**
     * 🟢 Review Transaction (Approve/Reject)
     */
    public function reviewTransaction(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Unauthorized access.');
        }

        $transaction = Transfer::findOrFail($id);
        $action = $request->input('action_type');

        if ($action === 'approve') {
            $transaction->update([
                'requires_review' => false,
                'flagged_as_fraud' => false,
                'reviewed_by_admin_id' => auth()->id(),
                'reviewed_at' => now(),
            ]);
            $message = 'Transaction approved successfully';
        } elseif ($action === 'reject') {
            $transaction->update([
                'flagged_as_fraud' => true,
                'requires_review' => false,
                'reviewed_by_admin_id' => auth()->id(),
                'reviewed_at' => now(),
                'status' => 'rejected'
            ]);
            $message = 'Transaction rejected and flagged as fraud';
        }

        return redirect()->route('admin.fraud-detection.suspicious-transactions')
            ->with('success', $message);
    }
}