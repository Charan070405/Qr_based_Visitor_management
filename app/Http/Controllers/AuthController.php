<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        $lockoutData = null;
        $email       = session('last_email');

        if ($email) {
            $lockoutKey = 'login_lockout_' . md5(strtolower(trim($email)));
            if (Cache::has($lockoutKey)) {
                $lockout      = Cache::get($lockoutKey);
                $remainingSec = $lockout['until'] - now()->timestamp;
                if ($remainingSec > 0) {
                    $lockoutData = $remainingSec;
                }
            }
        }

        return view('auth.login', compact('lockoutData'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'resident'
        ]);

        return redirect('/login')->with('success', 'Registered successfully');
    }

    public function login(Request $request)
    {
        // tracks how many lockouts happened

        $email      = strtolower(trim($request->email));
        $cacheKey   = 'login_attempts_' . md5($email);
        $lockoutKey = 'login_lockout_'  . md5($email);
        $levelKey   = 'login_level_'    . md5($email); 

        session(['last_email' => $email]);

        // Check if currently locked out 
        if (Cache::has($lockoutKey)) {
            $lockout      = Cache::get($lockoutKey);
            $remainingSec = $lockout['until'] - now()->timestamp;

            if ($remainingSec > 0) {
                $remaining = $this->formatTime($remainingSec);
                return back()->withErrors([
                    'email' => "Too many failed attempts. Please try again in {$remaining}."
                ])->withInput($request->only('email'));
            }

            // Lockout expired — remove it but keep level for next escalation
            Cache::forget($lockoutKey);
        }

        // Attempt login
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            // Full reset on successful login
            Cache::forget($cacheKey);
            Cache::forget($lockoutKey);
            Cache::forget($levelKey);
            session()->forget('last_email');

            return redirect('/dashboard');
        }

        // Failed — increment attempt counter
        $attempts    = Cache::get($cacheKey, 0) + 1;
        $maxAttempts = 3;
        Cache::put($cacheKey, $attempts, now()->addHours(24));

        if ($attempts >= $maxAttempts) {

            // Get current lockout level (0 = first time)
            $level = Cache::get($levelKey, 0);

            // Progressive lockout: 15 min, 1 hr, 2 hr, 4 hr, 8 hr ...
            // Level 0 → 15 min
            // Level 1 → 60 min
            // Level 2 → 120 min
            // Level 3 → 240 min ... doubles each time
            if ($level === 0) {
                $lockMinutes = 15;
            } else {
                $lockMinutes = 60 * pow(2, $level - 1); 
            }

            // Cap at 24 hours max
            $lockMinutes = min($lockMinutes, 1440);

            // Save lockout
            Cache::put($lockoutKey, [
                'until' => now()->addMinutes($lockMinutes)->timestamp,
                'level' => $level + 1,
            ], now()->addMinutes($lockMinutes));

            // Increment level — keep for 7 days so it persists across lockouts
            Cache::put($levelKey, $level + 1, now()->addDays(7));

            // Reset attempt counter for next round
            Cache::forget($cacheKey);

            $timeLabel = $this->formatMinutes($lockMinutes);

            return back()->withErrors([
                'email' => "Too many failed attempts. Your account is locked for {$timeLabel}."
            ])->withInput($request->only('email'));
        }

        // Still have attempts left
        $left    = $maxAttempts - $attempts;
        $warnMsg = $left === 1
            ? 'Invalid credentials. 1 attempt remaining before lockout.'
            : "Invalid credentials. {$left} attempts remaining.";

        return back()->withErrors(['email' => $warnMsg])
                     ->withInput($request->only('email'));
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }

    // Format seconds for lockout message
    private function formatTime(int $seconds): string
    {
        if ($seconds >= 3600) {
            $hrs  = floor($seconds / 3600);
            $mins = floor(($seconds % 3600) / 60);
            return $mins > 0 ? "{$hrs} hr {$mins} min" : "{$hrs} hr";
        }
        $mins = floor($seconds / 60);
        $secs = $seconds % 60;
        return $secs > 0 ? "{$mins} min {$secs} sec" : "{$mins} min";
    }

    // Format minutes for the lockout flash message
    private function formatMinutes(int $minutes): string
    {
        if ($minutes >= 1440) return '24 hours';
        if ($minutes >= 60) {
            $hrs  = floor($minutes / 60);
            $mins = $minutes % 60;
            return $mins > 0 ? "{$hrs} hr {$mins} min" : "{$hrs} hr";
        }
        return "{$minutes} minutes";
    }
}