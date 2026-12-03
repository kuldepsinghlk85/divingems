<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderQuery;
use App\Models\User;
use App\Notifications\ResetPasswordMail;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class CustomerAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('account.dashboard');
        }
        return view('auth.login');
    }

    /**
     * Login using Mobile Number OR Email Address
     */
    public function login(Request $request)
    {
        $loginInput = trim((string) ($request->input('login') ?: $request->input('email')));
        $request->merge(['login_identifier' => $loginInput]);

        $request->validate([
            'login_identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = $this->findUserByIdentifier($loginInput);

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            $this->linkGuestRecordsToUser($user);

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('account.dashboard'))
                ->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()
            ->withInput($request->only('login', 'email', 'remember'))
            ->with('error', 'Invalid mobile number / email or password.');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('account.dashboard');
        }
        return view('auth.register');
    }

    /**
     * Minimal First-Time Registration: Only Mobile Number & Password required!
     * Name, Email, Full Profile & Multiple Addresses can be completed inside Account.
     */
    public function register(Request $request)
    {
        $rawPhone = preg_replace('/[^0-9]/', '', (string) $request->input('phone'));
        $normalizedPhone = strlen($rawPhone) > 10 ? substr($rawPhone, -10) : $rawPhone;
        $request->merge(['normalized_phone' => $normalizedPhone]);

        $data = $request->validate([
            'normalized_phone' => ['required', 'digits:10', 'unique:users,phone'],
            'password' => 'required|string|min:6|confirmed',
            'name' => 'nullable|string|max:100',
            'email' => 'nullable|email|max:150|unique:users,email',
        ], [
            'normalized_phone.required' => 'Please enter your 10-digit mobile number.',
            'normalized_phone.digits' => 'Please enter a valid 10-digit mobile number.',
            'normalized_phone.unique' => 'This mobile number is already registered. Please sign in.',
        ]);

        $user = User::create([
            'name' => !empty($data['name']) ? trim($data['name']) : 'DIVINGEMS Patron',
            'phone' => $normalizedPhone,
            'email' => !empty($data['email']) ? strtolower(trim($data['email'])) : null,
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'is_admin' => false,
        ]);

        $this->linkGuestRecordsToUser($user);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('account.dashboard')
            ->with('success', 'Account created with mobile number! You can complete your profile & saved addresses below anytime.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been signed out safely.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Forgot Password: Works with Email OR Mobile Number
     */
    public function sendResetLink(Request $request)
    {
        $identifier = trim((string) ($request->input('identifier') ?: $request->input('email')));
        $request->merge(['identifier' => $identifier]);

        $request->validate([
            'identifier' => 'required|string',
        ]);

        $user = $this->findUserByIdentifier($identifier);

        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'No account found with that mobile number or email address.');
        }

        $tokenKey = $user->email ?: $user->phone;
        $rawToken = Str::random(64);

        if ($user->email) {
            $rawToken = Password::broker()->createToken($user);
            try {
                $user->notify(new ResetPasswordMail($rawToken, $user->email));
            } catch (\Throwable $e) {
                // fallback handled cleanly
            }
        } else {
            DB::table('password_reset_tokens')->where('email', $tokenKey)->delete();
            DB::table('password_reset_tokens')->insert([
                'email' => $tokenKey,
                'token' => Hash::make($rawToken),
                'created_at' => now(),
            ]);
        }

        $resetUrl = route('password.reset', [
            'token' => $rawToken,
            'email' => $tokenKey,
        ]);

        $redirect = back()->with('status', 'Password reset verification generated for ' . $tokenKey . '.');

        if (in_array(config('mail.default'), ['log', 'array'], true) || empty($user->email)) {
            $redirect->with('dev_reset_url', $resetUrl);
        }

        return $redirect;
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $identifier = trim($request->email);
        $user = $this->findUserByIdentifier($identifier);

        if (!$user) {
            return back()->withInput()->with('error', 'We could not find a matching user account.');
        }

        // Standard Laravel email broker if user has email, else verify mobile-keyed token
        if ($user->email && strtolower($identifier) === strtolower($user->email)) {
            $status = Password::broker()->reset(
                [
                    'email' => $user->email,
                    'password' => $request->password,
                    'password_confirmation' => $request->password_confirmation,
                    'token' => $request->token,
                ],
                function (User $u, string $password) {
                    $u->forceFill([
                        'password' => Hash::make($password),
                        'remember_token' => Str::random(60),
                    ])->save();
                    event(new PasswordReset($u));
                }
            );

            if ($status !== Password::PASSWORD_RESET) {
                return back()->withInput($request->only('email'))->with('error', __($status));
            }
        } else {
            $record = DB::table('password_reset_tokens')->where('email', $user->phone)->first();
            if (!$record || !Hash::check($request->token, $record->token) || now()->subMinutes(60)->gt($record->created_at)) {
                return back()->withInput($request->only('email'))->with('error', 'This password reset link is invalid or expired.');
            }
            $user->forceFill([
                'password' => Hash::make($request->password),
                'remember_token' => Str::random(60),
            ])->save();
            DB::table('password_reset_tokens')->where('email', $user->phone)->delete();
            event(new PasswordReset($user));
        }

        $targetRoute = $user->isAdmin() ? 'admin.login' : 'login';
        return redirect()->route($targetRoute)
            ->with('success', 'Your password has been reset successfully. Please sign in.');
    }

    protected function findUserByIdentifier(string $input): ?User
    {
        if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
            return User::where('email', strtolower($input))->first();
        }

        $digits = preg_replace('/[^0-9]/', '', $input);
        $last10 = strlen($digits) > 10 ? substr($digits, -10) : $digits;

        return User::where('phone', $input)
            ->when($last10 !== '', fn ($q) => $q->orWhere('phone', $last10)->orWhere('phone', 'like', "%{$last10}"))
            ->first();
    }

    protected function linkGuestRecordsToUser(User $user): void
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $user->phone);
        $last10 = strlen($digits) >= 10 ? substr($digits, -10) : null;

        Order::whereNull('user_id')
            ->where(function ($q) use ($user, $last10) {
                if ($user->email) {
                    $q->orWhere('customer_email', $user->email);
                }
                if ($last10) {
                    $q->orWhere('customer_phone', 'like', "%{$last10}");
                }
            })
            ->update(['user_id' => $user->id]);

        OrderQuery::whereNull('user_id')
            ->where(function ($q) use ($user, $last10) {
                if ($user->email) {
                    $q->orWhere('customer_email', $user->email);
                }
                if ($last10) {
                    $q->orWhere('customer_phone', 'like', "%{$last10}");
                }
            })
            ->update(['user_id' => $user->id]);
    }
}
