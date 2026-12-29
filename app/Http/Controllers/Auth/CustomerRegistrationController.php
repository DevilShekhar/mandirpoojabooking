<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\Otp;
use App\Models\OtpVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class CustomerRegistrationController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.customer-registration');
    }

    public function store(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255',],
            'email' => ['required', 'string', 'email', 'max:255','unique:users,email',],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone',],
            'gender' => ['nullable', Rule::in(['Male', 'Female', 'Other']),],
            'birth_date' => ['nullable', 'date', 'before:today',],
            'password' => ['required', 'confirmed', Password::defaults(),],
        ]);

        $customerRole = Role::where('name', 'Customer')
            ->where('guard_name', 'web')
            ->first();

        if (!$customerRole) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'registration' => 'Customer role is not configured.',
                ]);
        }

        try {
            $otp = (string) random_int(100000, 999999);
            DB::transaction(function () use ($validated, $otp) {
                Otp::where('email', $validated['email'])->delete();
                Otp::create([
                    'email' => $validated['email'],
                    'otp_hash' => Hash::make($otp),
                    'registration_data' => [
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'phone' => $validated['phone'],
                        'gender' => $validated['gender'] ?? null,
                        'birth_date' => $validated['birth_date'] ?? null,
                        'password' => Hash::make($validated['password']),
                    ],
                    'attempts' => 0,
                    'expires_at' => now()->addMinutes(5),
                    'last_sent_at' => now(),
                ]);
            });
            $this->sendRegistrationOtpEmail(
                $validated['email'],
                $validated['name'],
                $otp
            );
            return redirect()
                ->route('customer.register.verify', [
                    'email' => $validated['email'],
                ])
                ->with(
                    'success',
                    'OTP has been sent to your registered email address.'
                );

        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput($request->except(
                    'password',
                    'password_confirmation'
                ))
                ->withErrors([
                    'registration' => 'Unable to send OTP. Please try again.',
                ]);
        }
    }
    private function sendRegistrationOtpEmail(string $email,string $name,string $otp,bool $isResend = false): void {
        Mail::send('emails.registration-otp',
            [
                'name' => $name,
                'email' => $email,
                'otp' => $otp,
                'isResend' => $isResend,
            ],
            function ($message) use ($email, $isResend) {
                $message->to($email)
                    ->subject(
                        $isResend
                            ? 'All Sanatan - New Email Verification OTP'
                            : 'All Sanatan - Email Verification OTP'
                    );
            }
        );
    }

    public function redirectToGoogle()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    public function handleGoogleCallback()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        try {
            $googleUser = Socialite::driver('google')->user();

            $emailVerified = filter_var(
                data_get($googleUser->user, 'verified_email', false),
                FILTER_VALIDATE_BOOLEAN
            );

            if (!$googleUser->getEmail() || !$emailVerified) {
                return redirect()
                    ->route('customer.register')
                    ->withErrors([
                        'google' => 'Google did not provide a verified email address. Please try another account.',
                    ]);
            }

            $customerRole = Role::where('name', 'Customer')
                ->where('guard_name', 'web')
                ->first();

            if (!$customerRole) {
                return redirect()
                    ->route('customer.register')
                    ->withErrors([
                        'google' => 'Customer role is not configured. Please contact the administrator.',
                    ]);
            }

            $user = DB::transaction(function () use ($googleUser, $customerRole) {
                $user = User::where('google_id', $googleUser->getId())
                    ->orWhere('email', $googleUser->getEmail())
                    ->lockForUpdate()
                    ->first();

                if ($user) {
                    $isCustomer = (int) $user->role_id === (int) $customerRole->id
                        || $user->hasRole('Customer');

                    if (!$isCustomer) {
                        throw new \RuntimeException(
                            'This Google account is associated with a non-customer account.'
                        );
                    }

                    if ($user->google_id && $user->google_id !== $googleUser->getId()) {
                        throw new \RuntimeException(
                            'This email is already linked to another Google account.'
                        );
                    }

                    if (!$user->google_id) {
                        $user->google_id = $googleUser->getId();
                        $user->save();
                    }

                    if (isset($user->status) && (int) $user->status !== 1) {
                        throw new \RuntimeException(
                            'Your account is inactive. Please contact the administrator.'
                        );
                    }

                    return $user;
                }

                $user = new User();
                $user->name = $googleUser->getName()
                    ?: $googleUser->getNickname()
                    ?: 'Customer';
                $user->email = $googleUser->getEmail();
                $user->google_id = $googleUser->getId();
                $user->phone = null;
                $user->password = Hash::make(Str::random(64));
                $user->status = 1;
                $user->role_id = $customerRole->id;
                $user->save();
                $user->assignRole($customerRole);

                return $user;
            });

            Auth::login($user);
            request()->session()->regenerate();

            return redirect()
                ->route('dashboard')
                ->with('success', 'You have successfully logged in with Google.');
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('customer.register')
                ->withErrors([
                    'google' => $e instanceof \RuntimeException
                        ? $e->getMessage()
                        : 'Google authentication failed. Please try again.',
                ]);
        }
    }
    public function verifyOtpForm(Request $request)
    {
        $email = $request->query('email');
        if (!$email || !Otp::where('email', $email)->exists()) {
            return redirect()
                ->route('customer.register')
                ->withErrors([
                    'email' => 'Please register first.',
                ]);
        }
        return view(
            'auth.customer-verify-otp',
            compact('email')
        );
    }
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'otp' => [
                'required',
                'digits:6',
            ],
        ]);
        try {
            $result = DB::transaction(function () use ($request) {
                $otpRecord = Otp::where('email', $request->email)
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();
                if (!$otpRecord) {
                    throw new \RuntimeException(
                        'OTP not found. Please register again.'
                    );
                }
                if ($otpRecord->verified_at) {
                    throw new \RuntimeException(
                        'This OTP has already been used.'
                    );
                }
                if (!$otpRecord->expires_at || $otpRecord->expires_at->isPast()) {
                    throw new \RuntimeException(
                        'OTP has expired. Please resend OTP.'
                    );
                }
                if ((int) $otpRecord->attempts >= 5) {
                    throw new \RuntimeException(
                        'Maximum OTP attempts exceeded. Please resend OTP.'
                    );
                }
                if (!Hash::check($request->otp, $otpRecord->otp_hash)) {
                    $otpRecord->increment('attempts');
                    return [
                        'error' => 'Invalid OTP. Please try again.',
                    ];
                }
                $data = $otpRecord->registration_data;
                if (!$data || !is_array($data)) {
                    throw new \RuntimeException(
                        'Registration information not found. Please register again.'
                    );
                }
                if (User::where('email', $data['email'])->exists()) {
                    throw new \RuntimeException(
                        'This email is already registered.'
                    );
                }
                if (User::where('phone', $data['phone'])->exists()) {
                    throw new \RuntimeException(
                        'This phone number is already registered.'
                    );
                }
                $customerRole = Role::where('name', 'Customer')
                    ->where('guard_name', 'web')
                    ->firstOrFail();
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'gender' => $data['gender'] ?? null,
                    'birth_date' => $data['birth_date'] ?? null,
                    'password' => $data['password'],
                    'status' => 1,
                    'role_id' => $customerRole->id,
                ]);
                $user->assignRole($customerRole);
                $otpRecord->update([
                    'verified_at' => now(),
                ]);
                OtpVerification::create([
                    'otp_id' => $otpRecord->id,
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'is_verified' => true,
                    'verified_at' => now(),
                    'ip_address' => $request->ip(),
                ]);
                return [
                    'user' => $user,
                ];
            });
            if (isset($result['error'])) {
                return back()
                    ->withErrors([
                        'otp' => $result['error'],
                    ])
                    ->withInput();
            }
            return redirect()
                ->route('login')
                ->with(
                    'success',
                    'Email verified successfully. Your Customer account has been created. Please log in.'
                );
        } catch (Throwable $e) {
            if (!($e instanceof \RuntimeException)) {
                report($e);
            }
            return back()
                ->withErrors([
                    'otp' => $e instanceof \RuntimeException
                        ? $e->getMessage()
                        : 'OTP verification failed. Please try again.',
                ])
                ->withInput();
        }
    }
    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
            ],
        ]);
        try {
            $otp = (string) random_int(100000, 999999);
            $result = DB::transaction(function () use ($request, $otp) {
                $record = Otp::where('email', $request->email)
                    ->lockForUpdate()
                    ->latest('id')
                    ->first();
                if (!$record || $record->verified_at) {
                    throw new \RuntimeException(
                        'Registration OTP not found. Please register again.'
                    );
                }
                if ($record->last_sent_at && $record->last_sent_at->copy()
                        ->addSeconds(60)->isFuture()
                ) {
                    throw new \RuntimeException(
                        'Please wait 60 seconds before requesting another OTP.'
                    );
                }
                $registrationData = $record->registration_data;
                if ( !$registrationData || !is_array($registrationData)) {
                    throw new \RuntimeException(
                        'Registration information not found. Please register again.'
                    );
                }
                $record->update([
                    'otp_hash' => Hash::make($otp),
                    'attempts' => 0,
                    'expires_at' => now()->addMinutes(5),
                    'last_sent_at' => now(),
                ]);
                return [
                    'name' => $registrationData['name'] ?? 'Customer',
                    'email' => $record->email,
                ];
            });
            $this->sendRegistrationOtpEmail($result['email'],$result['name'],$otp,true);
            return back()->with(
                'success',
                'A new OTP has been sent to your email.'
            );
        } catch (Throwable $e) {
            if (!($e instanceof \RuntimeException)) {
                report($e);
            }
            return back()
                ->withErrors([
                    'otp' => $e instanceof \RuntimeException
                        ? $e->getMessage()
                        : 'Unable to resend OTP. Please try again.',
                ]);
        }
    }
}