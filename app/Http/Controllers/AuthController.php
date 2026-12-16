<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Enums\UserRole;
use App\Mail\VendorRegistrationMail;
use App\Mail\WelcomeCustomerMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    // 1. Check if user exists
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->onlyInput('email');
    }

     $roleValue = is_object($user->role) ? $user->role->value : $user->role;

        // ONLY check status for VENDORS
        if ($roleValue === 'vendor') {
            if ($user->status === 'pending') {
                return back()->withErrors([
                    'email' => 'Your vendor account is pending admin approval. Please check your email for updates.'
                ])->onlyInput('email');
            }

            if ($user->status === 'rejected') {
                return back()->withErrors([
                    'email' => 'Your vendor application was rejected. Reason: ' . ($user->rejection_reason ?? 'Not specified')
                ])->onlyInput('email');
            }

            if ($user->status !== 'active') {
                return back()->withErrors([
                    'email' => 'Your vendor account is not active. Please contact support.'
                ])->onlyInput('email');
            }
        }

        // Attempt login
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

    return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->onlyInput('email');
}

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,vendor',
        ]);

        // Vendors start as 'pending', Customers start as 'active'
        $status = $request->role === 'vendor' ? 'pending' : 'active';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $status,
        ]);

        // Assign Spatie Role
        $user->assignRole($request->role);

        // 3. Send Welcome/Registration Emails
        if ($request->role === 'vendor') {
            Mail::to($user->email)->send(new VendorRegistrationMail($user));
        } else {
            Mail::to($user->email)->send(new WelcomeCustomerMail($user));
        }

        // 4. Redirect based on role
        if ($request->role === 'customer') {
            Auth::login($user);
            return redirect()->route('customer.home')
                ->with('success', 'Welcome! Your account has been created successfully.');
        }

        return redirect()->route('login')
            ->with('info', 'Your vendor registration is pending admin approval. You will receive an email once approved.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    private function redirectBasedOnRole($user)
{
     $roleValue = is_object($user->role) ? $user->role->value : $user->role;

        // Only double-check vendor status on login
        if ($roleValue === 'vendor' && $user->status !== 'active') {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Your vendor account is not yet approved.']);
        }

    return match($roleValue) {
        'vendor' => redirect()->route('vendor.dashboard'),
        'admin' => redirect()->route('admin.dashboard'),
        'customer' => redirect()->route('customer.home'),
        default => redirect()->route('customer.home'),
    };
}


    /**
     * Show Forgot Password Page
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle Forgot Password
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Show Reset Password Page
     */
    public function showResetPassword($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    /**
     * Handle Reset Password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
