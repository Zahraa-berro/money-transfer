<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class SocialAuthController extends Controller
{
    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $email = $googleUser->getEmail();
            $name = $googleUser->getName() ?: 'Google User';
            $googleId = $googleUser->getId();

            // 🌍 Detect user's country by IP
            $ip = request()->ip();
            $country = 'Unknown';
            try {
                $response = @json_decode(file_get_contents("http://ip-api.com/json/{$ip}"));
                if ($response && isset($response->country)) {
                    $country = $response->country;
                }
            } catch (\Throwable $ipErr) {
                Log::warning('Country detection failed: ' . $ipErr->getMessage());
            }

            // 🧩 Check if user exists
            $user = User::where('email', $email)->first();

            if (!$user) {
                // 🆕 New Google user
                $token = Str::random(64);
                $expiry = now()->addDay();

                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'google_id' => $googleId,
                    'password' => null, // ✅ no password yet
                    'country' => $country,
                    'phone' => 'N/A',
                    'role' => 'user',
                    'wallet_balance' => 0,
                    'verified' => false,
                    'validation_token' => $token,
                    'validation_token_expiry_date' => $expiry,
                ]);

                // ✉️ Send verification email
                try {
                    Mail::send('emails.verify', [
                        'name' => $user->name,
                        'token' => $token,
                    ], function ($message) use ($user) {
                        $message->to($user->email)
                                ->subject('Verify Your Email - Money Transfer App');
                    });
                    Log::info('📧 Verification email sent (Google sign-up) to ' . $user->email);
                } catch (Exception $mailErr) {
                    Log::error('❌ Google sign-up: email failed - ' . $mailErr->getMessage());
                }

                return redirect()->route('register.success', ['email' => $user->email]);
            }

            // ⚠️ Existing user not verified
            if (!$user->verified) {
                return redirect()->route('register.success', ['email' => $user->email]);
            }

            // ✅ Verified user → login
            Auth::login($user, true);
            Log::info('✅ Verified Google user logged in: ' . $user->email);

            // 🧩 Redirect if user has no password yet
            if (empty($user->password)) {
                return redirect()->route('password.set.form');
            }

            // 🧾 Redirect if profile incomplete
            if (!$user->dob || !$user->phone || !$user->country || !$user->gender) {
                return redirect()->route('complete.profile');
            }

            // ✅ All good
            return redirect()->route('home', ['name' => $user->name]);

        } catch (Exception $e) {
            Log::error('Google Login Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Google login failed. Please try again.');
        }
    }

    /**
     * Redirect to Apple OAuth
     */
    public function redirectToApple()
    {
        return Socialite::driver('apple')->redirect();
    }

    /**
     * Handle Apple callback
     */
    public function handleAppleCallback()
    {
        try {
            $appleUser = Socialite::driver('apple')->stateless()->user();

            $email = $appleUser->getEmail();
            $name = $appleUser->getName() ?? 'Apple User';

            // 🌍 Detect user's country by IP
            $ip = request()->ip();
            $country = 'Unknown';
            try {
                $response = @json_decode(file_get_contents("http://ip-api.com/json/{$ip}"));
                if ($response && isset($response->country)) {
                    $country = $response->country;
                }
            } catch (\Throwable $ipErr) {
                Log::warning('Country detection failed: ' . $ipErr->getMessage());
            }

            // 🧩 Check if user exists
            $user = User::where('email', $email)->first();

            if (!$user) {
                // 🆕 New Apple user
                $token = Str::random(64);
                $expiry = now()->addDay();

                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'apple_id' => $appleUser->getId(),
                    'password' => null, // ✅ no password yet
                    'country' => $country,
                    'phone' => 'N/A',
                    'role' => 'user',
                    'wallet_balance' => 0,
                    'verified' => false,
                    'validation_token' => $token,
                    'validation_token_expiry_date' => $expiry,
                ]);

                // ✉️ Send verification email
                try {
                    Mail::send('emails.verify', [
                        'name' => $user->name,
                        'token' => $token,
                    ], function ($message) use ($user) {
                        $message->to($user->email)
                                ->subject('Verify Your Email - Money Transfer App');
                    });
                    Log::info('📧 Verification email sent (Apple sign-up) to ' . $user->email);
                } catch (Exception $mailErr) {
                    Log::error('❌ Apple sign-up: email failed - ' . $mailErr->getMessage());
                }

                return redirect()->route('register.success', ['email' => $user->email]);
            }

            // ⚠️ Existing but unverified
            if (!$user->verified) {
                return redirect()->route('register.success', ['email' => $user->email]);
            }

            // ✅ Verified user → login
            Auth::login($user, true);
            Log::info('✅ Verified Apple user logged in: ' . $user->email);

            // 🧩 Redirect if user has no password yet
            if (empty($user->password)) {
                return redirect()->route('password.set.form');
            }

            // 🧾 Redirect if profile incomplete
            if (!$user->dob || !$user->phone || !$user->country || !$user->gender) {
                return redirect()->route('complete.profile');
            }

            // ✅ All good
            return redirect()->route('home', ['name' => $user->name]);

        } catch (Exception $e) {
            Log::error('Apple Login Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Apple login failed. Please try again.');
        }
    }
}
