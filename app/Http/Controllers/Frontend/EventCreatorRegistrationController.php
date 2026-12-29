<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Otp;
use App\Models\OtpVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Throwable;

class EventCreatorRegistrationController extends Controller
{
    public function create()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('frontend.event-creator-register');
    }

    public function store(Request $request)
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20', 'unique:users,phone'],
            'gender' => ['nullable', 'in:male,female,other'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $role = Role::where('name', 'Event Creator')
            ->where('guard_name', 'web')
            ->first();

        if (!$role) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'role' => 'Event Creator role was not found. Please contact administrator.',
                ]);
        }

        $otp = (string) random_int(100000, 999999);
        $registrationData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'gender' => $validated['gender'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'password' => Hash::make($validated['password']),
        ];
        try {
            DB::transaction(function () use ($validated, $registrationData, $otp) {
                Otp::where('email', $validated['email'])->delete();
                Otp::create([
                    'email' => $validated['email'],
                    'otp_hash' => Hash::make($otp),
                    'registration_data' => $registrationData,
                    'attempts' => 0,
                    'expires_at' => now()->addMinutes(5),
                    'last_sent_at' => now(),
                ]);
            });
            $this->sendRegistrationOtpEmail(
                $validated['name'],
                $validated['email'],
                $otp,
                false
            );
            return redirect()
                ->route('event-creator.register.verify', [
                    'email' => $validated['email'],
                ])
                ->with('success', 'OTP has been sent to your email address.');
        } catch (Throwable $e) {
            report($e);
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors([
                    'email' => 'Unable to send OTP. Please try again.',
                ]);
        }
    }
    public function verifyOtpForm(Request $request)
    {
        $email = $request->query('email');
        if (!$email) {
            return redirect()
                ->route('event-creator.register')
                ->withErrors([
                    'email' => 'Please register first.',
                ]);
        }
        $otp = Otp::where('email', $email)
            ->latest('id')
            ->first();
        if (!$otp) {
            return redirect()
                ->route('event-creator.register')
                ->withErrors([
                    'email' => 'OTP not found. Please register again.',
                ]);
        }
        $alreadyVerified = OtpVerification::where('otp_id', $otp->id)
            ->where('is_verified', true)
            ->exists();
        if ($alreadyVerified) {
            return redirect()
                ->route('login')
                ->with('success', 'Your email has already been verified. Please log in.');
        }
        if ($otp->expires_at->isPast()) {
            return redirect()
                ->route('event-creator.register')
                ->withErrors([
                    'email' => 'Your OTP has expired. Please register again.',
                ]);
        }
        return view('frontend.event-creator-verify-otp',compact('email'));
    }
    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
        ]);
        try {
            $result = DB::transaction(function () use ($validated, $request) {
                $otpRecord = Otp::where('email', $validated['email'])
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();
                if (!$otpRecord) {
                    return [
                        'error' => 'OTP not found. Please register again.',
                    ];
                }
                $alreadyVerified = OtpVerification::where('otp_id', $otpRecord->id)
                    ->where('is_verified', true)
                    ->exists();
                if ($alreadyVerified) {
                    return [
                        'error' => 'This email has already been verified.',
                    ];
                }
                if ($otpRecord->expires_at->isPast()) {
                    return [
                        'error' => 'OTP has expired. Please resend a new OTP.',
                    ];
                }
                if ($otpRecord->attempts >= 5) {
                    return [
                        'error' => 'Maximum OTP attempts exceeded. Please resend OTP.',
                    ];
                }
                if (!Hash::check($validated['otp'], $otpRecord->otp_hash)) {
                    $otpRecord->increment('attempts');
                    return [
                        'error' => 'Invalid OTP. Please enter the correct OTP.',
                    ];
                }
                $registrationData = $otpRecord->registration_data;
                if (!is_array($registrationData) || empty($registrationData)) {
                    return [
                        'error' => 'Registration details not found. Please register again.',
                    ];
                }
                if (User::where('email', $registrationData['email'])->exists()) {
                    return [
                        'error' => 'This email is already registered. Please log in.',
                    ];
                }
                if (User::where('phone', $registrationData['phone'])->exists()) {
                    return [
                        'error' => 'This phone number is already registered.',
                    ];
                }
                $role = Role::where('name', 'Event Creator')
                    ->where('guard_name', 'web')
                    ->first();
                if (!$role) {
                    return [
                        'error' => 'Event Creator role was not found. Please contact administrator.',
                    ];
                }
                $user = new User();
                $user->name = $registrationData['name'];
                $user->email = $registrationData['email'];
                $user->phone = $registrationData['phone'];
                $user->gender = $registrationData['gender'] ?? null;
                $user->birth_date = $registrationData['birth_date'] ?? null;
                $user->password = $registrationData['password'];
                $user->role_id = $role->id;
                $user->status = 1;
                $user->created_by = null;
                $user->updated_by = null;
                $user->save();

                $user->assignRole($role);
                OtpVerification::create([
                    'otp_id' => $otpRecord->id,
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'is_verified' => true,
                    'verified_at' => now(),
                    'ip_address' => $request->ip(),
                ]);
                return [
                    'success' => true,
                    'user' => $user,
                ];
            });
            if (isset($result['error'])) {
                return back()
                    ->withInput($request->only('email'))
                    ->withErrors([
                        'otp' => $result['error'],
                    ]);
            }
            Auth::login($result['user']);
            $request->session()->regenerate();
            return redirect()
                ->route('dashboard')
                ->with('success', 'Registration successful. Welcome to All Sanatan!');
        } catch (Throwable $e) {
            report($e);
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'otp' => 'OTP verification failed. Please try again.',
                ]);
        }
    }
    public function resendOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);
        try {
            $result = DB::transaction(function () use ($validated) {
                $record = Otp::where('email', $validated['email'])
                    ->latest('id')
                    ->lockForUpdate()
                    ->first();
                if (!$record) {
                    return [
                        'error' => 'OTP record not found. Please register again.',
                    ];
                }
                $alreadyVerified = OtpVerification::where('otp_id', $record->id)
                    ->where('is_verified', true)
                    ->exists();
                if ($alreadyVerified) {
                    return [
                        'error' => 'Your email is already verified.',
                    ];
                }
                if ($record->last_sent_at && $record->last_sent_at->diffInSeconds(now()) < 60) {
                    $remaining = 60 - $record->last_sent_at->diffInSeconds(now());
                    return [
                        'error' => "Please wait {$remaining} seconds before requesting another OTP.",
                    ];
                }
                $registrationData = $record->registration_data;
                if (!is_array($registrationData) || empty($registrationData)) {
                    return [
                        'error' => 'Registration details not found. Please register again.',
                    ];
                }
                $otp = (string) random_int(100000, 999999);
                $record->otp_hash = Hash::make($otp);
                $record->attempts = 0;
                $record->expires_at = now()->addMinutes(5);
                $record->last_sent_at = now();
                $record->save();
                return [
                    'success' => true,
                    'otp' => $otp,
                    'name' => $registrationData['name'] ?? 'Event Creator',
                    'email' => $validated['email'],
                ];
            });
            if (isset($result['error'])) {
                return back()->withErrors([
                    'email' => $result['error'],
                ]);
            }
            $this->sendRegistrationOtpEmail(
                $result['name'],
                $result['email'],
                $result['otp'],
                true
            );
            return redirect()
                ->route('event-creator.register.verify', [
                    'email' => $result['email'],
                ])
                ->with('success', 'A new OTP has been sent to your email.');
        } catch (Throwable $e) {
            report($e);
            return back()->withErrors([
                'email' => 'Unable to resend OTP. Please try again.',
            ]);
        }
    }
    private function sendRegistrationOtpEmail(string $name,string $email, string $otp, bool $isResend = false) {
        Mail::send('emails.registration-otp', [
            'name' => $name,
            'email' => $email,
            'otp' => $otp,
            'isResend' => $isResend,
        ], function ($message) use ($email, $isResend) {
            $message->to($email);
            $message->subject( $isResend ? 'Your New All Sanatan Verification OTP' : 'All Sanatan Event Creator Registration OTP');
        });
    }
}