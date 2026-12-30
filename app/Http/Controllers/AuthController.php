<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\VendorSubscription;
use App\Enums\UserRole;
use App\Mail\VendorRegistrationMail;
use App\Mail\WelcomeCustomerMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister(Request $request)
    {
        $plans = Schema::hasTable('subscription_plans')
            ? SubscriptionPlan::active()->ordered()->get()
            : collect();

        $defaultRole = ($request->routeIs('customer.vendor.register') || $request->get('role') === 'vendor')
            ? 'vendor'
            : 'customer';

        $preselectedPlanId = $request->get('plan');

        return view('auth.register', compact('plans', 'defaultRole', 'preselectedPlanId'));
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
        if ($request->filled('bank_ifsc_code')) {
            $request->merge(['bank_ifsc_code' => strtoupper(trim((string) $request->input('bank_ifsc_code')))]);
        }
        if ($request->filled('bank_account_number')) {
            $request->merge(['bank_account_number' => preg_replace('/\s+/', '', (string) $request->input('bank_account_number'))]);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,vendor',
            'selected_plan_id' => 'nullable|exists:subscription_plans,id',
            'bank_account_holder' => 'required_if:role,vendor|nullable|string|max:150',
            'bank_name' => 'required_if:role,vendor|nullable|string|max:150',
            'bank_account_number' => ['required_if:role,vendor', 'nullable', 'digits_between:9,18'],
            'bank_ifsc_code' => ['required_if:role,vendor', 'nullable', 'regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
            'bank_branch_name' => 'nullable|string|max:150',
            'upi_id' => 'nullable|string|max:120',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'bank_account_holder.required_if' => 'Account holder name is required for seller registration.',
            'bank_name.required_if' => 'Bank name is required for seller registration.',
            'bank_account_number.required_if' => 'Bank account number is required for seller registration.',
            'bank_account_number.digits_between' => 'Bank account number must be 9 to 18 digits.',
            'bank_ifsc_code.required_if' => 'IFSC code is required for seller registration.',
            'bank_ifsc_code.regex' => 'Enter a valid 11-character IFSC code (e.g., HDFC0001234).',
        ]);

        // Vendors start as 'pending', Customers start as 'active'
        $isVendor = $validated['role'] === 'vendor';
        $status = $isVendor ? 'pending' : 'active';

        $userData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => $status,
        ];

        if ($isVendor) {
            $userData['bank_account_holder'] = $validated['bank_account_holder'];
            $userData['bank_name'] = $validated['bank_name'];
            $userData['bank_account_number'] = $validated['bank_account_number'];
            $userData['bank_ifsc_code'] = $validated['bank_ifsc_code'];
            $userData['bank_branch_name'] = $validated['bank_branch_name'] ?? null;
            $userData['upi_id'] = $validated['upi_id'] ?? null;
            $userData['latitude'] = $validated['latitude'] ?? null;
            $userData['longitude'] = $validated['longitude'] ?? null;
        }

        $user = User::create($userData);

        // Assign Spatie Role
        $user->assignRole($request->role);

        // Record vendor's selected starting plan (activated upon admin approval)
        $selectedPlanName = null;
        if ($request->role === 'vendor' && Schema::hasTable('subscription_plans') && Schema::hasTable('vendor_subscriptions')) {
            $plan = $request->filled('selected_plan_id')
                ? SubscriptionPlan::active()->find($request->selected_plan_id)
                : SubscriptionPlan::active()->ordered()->first();

            if ($plan) {
                $selectedPlanName = $plan->name;
                VendorSubscription::create([
                    'vendor_id' => $user->id,
                    'plan_id' => $plan->id,
                    'status' => 'pending_approval',
                    'amount_paid' => 0,
                    'gst_amount' => 0,
                    'total_paid' => 0,
                ]);
            }
        }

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

        $planMsg = $selectedPlanName ? " Your selected plan ({$selectedPlanName}) will be activated once approved." : '';
        return redirect()->route('login')
            ->with('info', 'Your vendor registration is pending admin approval. You will receive an email once approved.' . $planMsg);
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
