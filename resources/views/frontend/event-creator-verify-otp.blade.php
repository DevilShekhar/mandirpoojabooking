@extends('layouts.app')
@section('title', 'Verify Email - All Sanatan')
@section('content')
<style>
    :root {
        --sanatan-maroon: #681c32;
        --sanatan-maroon-dark: #421021;
        --sanatan-gold: #c69b45;
        --sanatan-cream: #fffaf2;
        --sanatan-text: #30252a;
        --sanatan-muted: #8c8084;
    }
    .otp-page {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 15px;
        background:
            radial-gradient(circle at 10% 15%, rgba(198,155,69,.13), transparent 28%),
            radial-gradient(circle at 90% 85%, rgba(104,28,50,.10), transparent 30%),
            #faf7f1;
        font-family: 'DM Sans', sans-serif;
    }
    .otp-wrapper {
        width: 100%;
        max-width: 470px;
    }
    .otp-brand {
        text-align: center;
        margin-bottom: 25px;
    }
    .otp-brand-icon {
        width: 66px;
        height: 66px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: var(--sanatan-maroon);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        box-shadow: 0 8px 22px rgba(104,28,50,.2);
    }
    .otp-brand h2 {
        color: var(--sanatan-maroon);
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        font-weight: 700;
        margin: 0;
    }
    .otp-brand p {
        color: var(--sanatan-muted);
        font-size: 13px;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        margin-top: 5px;
    }
    .otp-card {
        background: #fff;
        border-radius: 20px;
        padding: 38px 35px;
        border: 1px solid rgba(198,155,69,.25);
        box-shadow: 0 20px 60px rgba(54,25,34,.09);
    }
    .otp-icon {
        width: 75px;
        height: 75px;
        background: #fbf1e8;
        color: var(--sanatan-maroon);
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 22px;
        font-size: 31px;
    }
    .otp-heading {
        text-align: center;
        margin-bottom: 28px;
    }
    .otp-heading h3 {
        font-family: 'Playfair Display', serif;
        color: var(--sanatan-text);
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .otp-heading p {
        color: var(--sanatan-muted);
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 0;
    }
    .otp-email {
        color: var(--sanatan-maroon);
        font-weight: 700;
        word-break: break-word;
    }
    .otp-label {
        display: block;
        text-align: center;
        font-size: 12px;
        font-weight: 700;
        color: #66565c;
        letter-spacing: 1.2px;
        margin-bottom: 15px;
        text-transform: uppercase;
    }
    .otp-inputs {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 12px;
    }
    .otp-inputs input {
        width: 48px;
        height: 55px;
        border: 1.5px solid #e8dfe1;
        background: #fffdfb;
        border-radius: 11px;
        text-align: center;
        font-size: 23px;
        font-weight: 700;
        color: var(--sanatan-maroon);
        outline: none;
        transition: all .2s ease;
        caret-color: var(--sanatan-maroon);
    }
    .otp-inputs input:focus {
        border-color: var(--sanatan-gold);
        box-shadow: 0 0 0 4px rgba(198,155,69,.12);
        background: #fff;
    }
    .otp-inputs input.filled {
        border-color: var(--sanatan-maroon);
        background: #fff9f4;
    }
    .otp-hint {
        text-align: center;
        color: var(--sanatan-muted);
        font-size: 12px;
        margin-bottom: 24px;
    }
    .otp-timer {
        text-align: center;
        font-size: 13px;
        color: #75676b;
        margin-bottom: 22px;
    }
    .otp-timer strong {
        color: var(--sanatan-maroon);
        font-size: 15px;
    }
    .otp-btn {
        width: 100%;
        border: none;
        border-radius: 10px;
        padding: 14px 20px;
        color: #fff;
        background: var(--sanatan-maroon);
        font-size: 15px;
        font-weight: 700;
        letter-spacing: .4px;
        transition: .25s ease;
        cursor: pointer;
    }
    .otp-btn:hover {
        background: var(--sanatan-maroon-dark);
        box-shadow: 0 7px 18px rgba(104,28,50,.2);
        transform: translateY(-1px);
    }
    .otp-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
        transform: none;
    }
    .otp-resend {
        text-align: center;
        margin-top: 23px;
        color: var(--sanatan-muted);
        font-size: 13px;
    }
    .otp-resend button {
        border: none;
        background: none;
        color: var(--sanatan-maroon);
        font-weight: 700;
        cursor: pointer;
        padding: 0;
    }
    .otp-resend button:disabled {
        color: #aaa;
        cursor: not-allowed;
    }
    .otp-footer {
        text-align: center;
        margin-top: 23px;
        font-size: 12px;
        color: var(--sanatan-muted);
    }
    .otp-footer i {
        color: var(--sanatan-gold);
        margin-right: 5px;
    }
    .otp-alert {
        padding: 11px 14px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 20px;
    }
    .otp-alert-success {
        background: #edf8ef;
        color: #24723b;
        border: 1px solid #c9e8cf;
    }
    .otp-alert-error {
        background: #fff0f0;
        color: #a12e37;
        border: 1px solid #f1d0d0;
    }
    @media(max-width: 420px) {
        .otp-card {
            padding: 30px 17px;
        }
        .otp-inputs {
            gap: 6px;
        }
        .otp-inputs input {
            width: 42px;
            height: 50px;
            font-size: 20px;
        }
        .otp-brand h2 {
            font-size: 25px;
        }
    }
</style>
<div class="otp-page">
    <div class="otp-wrapper">
        <div class="otp-brand">
            <div class="otp-brand-icon">
                <i class="fas fa-om"></i>
            </div>
            <h2>All Sanatan</h2>
            <p>Event Creator Registration</p>
        </div>
        <div class="otp-card">
            <div class="otp-icon">
                <i class="fas fa-envelope-open-text"></i>
            </div>
            <div class="otp-heading">
                <h3>Verify Your Email</h3>
                <p>
                    We've sent a 6-digit verification code to
                    <br>
                    <span class="otp-email">{{ $email }}</span>
                </p>
            </div>
            @if(session('success'))
                <div class="otp-alert otp-alert-success">
                    <i class="fas fa-check-circle mr-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="otp-alert otp-alert-error">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="otp-alert otp-alert-error">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('event-creator.register.verify.submit') }}"  id="otpVerifyForm">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <label class="otp-label">Enter Verification Code</label>
                <div class="otp-inputs" id="otpInputs">
                    @for($i = 0; $i < 6; $i++)
                        <input type="text" inputmode="numeric" maxlength="1" autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"  aria-label="OTP digit {{ $i + 1 }}" class="otp-digit" required>
                    @endfor
                </div>
                <input type="hidden"  name="otp" id="otpValue"  value="{{ old('otp') }}">
                <div class="otp-hint">
                    Enter the verification code received in your email.
                </div>
                <div class="otp-timer">
                    <i class="far fa-clock mr-1"></i>
                    OTP expires in <strong id="otpCountdown">05:00</strong>
                </div>
                <button type="submit" class="otp-btn" id="verifyButton">
                    <i class="fas fa-shield-alt mr-2"></i>
                    Verify & Continue
                </button>
            </form>
            <div class="otp-resend">
                Didn't receive the code?
                <form method="POST"  action="{{ route('event-creator.register.resend') }}" id="resendOtpForm" style="display:inline;">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">
                    <button type="submit" id="resendButton" disabled>
                        Resend OTP (<span id="resendCountdown">60</span>s)
                    </button>
                </form>
            </div>
        </div>
        <div class="otp-footer">
            <i class="fas fa-lock"></i>
            Your information is protected with secure email verification.
            <br><br>
            &copy; {{ date('Y') }} All Sanatan. All Rights Reserved.
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputs = Array.from(document.querySelectorAll('.otp-digit'));
    const otpValue = document.getElementById('otpValue');
    const form = document.getElementById('otpVerifyForm');
    const verifyButton = document.getElementById('verifyButton');

    const oldOtp = @json(old('otp', ''));
    if (oldOtp) {
        String(oldOtp).split('').slice(0, 6).forEach((digit, index) => {
            if (inputs[index]) {
                inputs[index].value = digit;
            }
        });
    }
    function updateOtp() {
        otpValue.value = inputs.map(input => input.value).join('');
        inputs.forEach(input => {
            input.classList.toggle('filled', input.value !== '');
        });
    }
    updateOtp();
    inputs.forEach((input, index) => {
        input.addEventListener('input', function () {
            const value = this.value.replace(/\D/g, '');
            this.value = value.slice(-1);
            updateOtp();
            if (this.value && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        input.addEventListener('keydown', function (event) {
            if (event.key === 'Backspace' && !this.value && index > 0) {
                inputs[index - 1].focus();
            }
            if (event.key === 'ArrowLeft' && index > 0) {
                inputs[index - 1].focus();
            }
            if (event.key === 'ArrowRight' && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
        input.addEventListener('paste', function (event) {
            event.preventDefault();
            const pasted = event.clipboardData
                .getData('text')
                .replace(/\D/g, '')
                .slice(0, 6);
            pasted.split('').forEach((digit, i) => {
                inputs[i].value = digit;
            });
            updateOtp();
            const nextEmpty = inputs.findIndex(input => !input.value);
            if (nextEmpty === -1) {
                inputs[5].focus();
            } else {
                inputs[nextEmpty].focus();
            }
        });
    });
    form.addEventListener('submit', function (event) {
        updateOtp();
        if (otpValue.value.length !== 6) {
            event.preventDefault();
            alert('Please enter the complete 6-digit OTP.');
            const firstEmpty = inputs.find(input => !input.value);
            if (firstEmpty) {
                firstEmpty.focus();
            }
            return;
        }
        verifyButton.disabled = true;
        verifyButton.innerHTML =
            '<i class="fas fa-spinner fa-spin mr-2"></i> Verifying...';
    });
    let otpSeconds = 300;
    const otpCountdown = document.getElementById('otpCountdown');
    function updateOtpTimer() {
        const minutes = Math.floor(otpSeconds / 60);
        const seconds = otpSeconds % 60;
        otpCountdown.textContent =
            String(minutes).padStart(2, '0') + ':' +
            String(seconds).padStart(2, '0');
        if (otpSeconds > 0) {
            otpSeconds--;
        } else {
            clearInterval(otpTimer);
            otpCountdown.textContent = 'Expired';
        }
    }
    updateOtpTimer();
    const otpTimer = setInterval(updateOtpTimer, 1000);
    let resendSeconds = 60;
    const resendButton = document.getElementById('resendButton');
    const resendCountdown = document.getElementById('resendCountdown');
    function updateResendTimer() {
        if (resendSeconds > 0) {
            resendCountdown.textContent = resendSeconds;
            resendSeconds--;
        } else {
            clearInterval(resendTimer);
            resendButton.disabled = false;
            resendButton.textContent = 'Resend OTP';
        }
    }
    updateResendTimer();
    const resendTimer = setInterval(updateResendTimer, 1000);
    document.getElementById('resendOtpForm')
        .addEventListener('submit', function () {
            resendButton.disabled = true;
            resendButton.textContent = 'Sending...';
        });
    if (inputs.length) {
        const firstEmpty = inputs.find(input => !input.value);
        if (firstEmpty) {
            firstEmpty.focus();
        } else {
            inputs[5].focus();
        }
    }
});
</script>
@endsection