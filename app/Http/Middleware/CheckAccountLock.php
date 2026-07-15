<?php
// app/Http/Middleware/CheckAccountLock.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CheckAccountLock
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            if ($user()->isAccountLocked()) {
                Auth::logout();
                
                return redirect()->route('login')
                    ->withErrors(['email' => 'Your account has been locked due to too many failed login attempts. Please try again later.']);
            }
        }

        return $next($request);
    }
}