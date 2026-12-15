<?php

namespace App\Http\Controllers;

use App\Models\ParentGuardian;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * UC001: Register Parent/Guardian Account (BR-M1-001 & BR-M1-002)
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d@$!%*#?&]{8,}$/',
            ],
            'mykad_passport_number' => ['nullable', 'string', 'max:20'],
            'nationality' => ['required', 'string', 'max:50'],
            'relationship' => ['required', 'string', 'max:50'],
            'mobile_no' => ['required', 'string', 'max:20'],
            'occupation' => ['nullable', 'string', 'max:100'],
            'salary_range' => ['nullable', 'string', 'max:50'],
            'correspondence_address' => ['nullable', 'string'],
            'postcode' => ['nullable', 'string', 'max:10'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
        ], [
            'email.unique' => 'This email is already registered.',
            'password.regex' => 'Password must contain at least 8 alphanumeric characters (including letters and numbers).',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'Parents/Guardian',
                'account_status' => 'Active',
                'failed_login_attempts' => 0,
            ]);

            ParentGuardian::create([
                'user_id' => $user->id,
                'full_name' => $validated['full_name'],
                'mykad_passport_number' => $validated['mykad_passport_number'] ?? null,
                'nationality' => $validated['nationality'],
                'relationship' => $validated['relationship'],
                'mobile_no' => $validated['mobile_no'],
                'occupation' => $validated['occupation'] ?? null,
                'salary_range' => $validated['salary_range'] ?? null,
                'correspondence_address' => $validated['correspondence_address'] ?? null,
                'postcode' => $validated['postcode'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
            ]);
        });

        return redirect()->route('login')
            ->with('success', 'Registration successful! Please log in with your credentials.');
    }

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * UC002: Login with Role-Based Access & 5-Attempt Lockout (BR-M1-003)
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (! $user) {
            return back()->withErrors([
                'email' => 'Invalid email or password. Please check your credentials and try again.',
            ])->onlyInput('email');
        }

        // Check if account is inactive
        if ($user->account_status !== 'Active') {
            return back()->withErrors([
                'email' => 'Your account is currently inactive. Please contact the NGO Administrator.',
            ])->onlyInput('email');
        }

        // Check temporary brute-force lockout (BR-M1-003)
        if ($user->locked_until && now()->lessThan($user->locked_until)) {
            $minutesLeft = (int) ceil(now()->diffInSeconds($user->locked_until) / 60);
            return back()->withErrors([
                'email' => "Account temporarily locked due to multiple failed attempts. Try again in {$minutesLeft} minute(s).",
            ])->onlyInput('email');
        }

        // Attempt authentication
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user->update([
                'failed_login_attempts' => 0,
                'locked_until' => null,
            ]);

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        // Increment failed attempts and lock at 5 failures
        $attempts = $user->failed_login_attempts + 1;
        $lockTime = $attempts >= 5 ? now()->addMinutes(15) : null;

        $user->update([
            'failed_login_attempts' => $attempts,
            'locked_until' => $lockTime,
        ]);

        if ($lockTime) {
            return back()->withErrors([
                'email' => 'Maximum failed login attempts (5) reached. Your account is locked for 15 minutes.',
            ])->onlyInput('email');
        }

        $remaining = 5 - $attempts;
        return back()->withErrors([
            'email' => "Invalid email or password. ({$remaining} attempt(s) remaining before temporary lockout.)",
        ])->onlyInput('email');
    }

    /**
     * UC003: Logout and Terminate Session
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been securely logged out.');
    }
}