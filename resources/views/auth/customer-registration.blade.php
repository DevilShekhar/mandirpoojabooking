<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration | Puja Booking</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/frontend/assets/images/favicon.png') }}">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --purple: #4b003e;
            --dark-purple: #35002e;
            --deep-purple: #290023;
            --gold: #dcae53;
            --gold-light: #f5d58b;
            --cream: #fffaf2;
            --text: #3f243b;
        }
        * {
            box-sizing: border-box;
        }
        body {
            min-height: 100vh;
            margin: 0;
            padding: 18px;
            font-family: 'DM Sans', sans-serif;
            background-color: #fff7ed;
            /* Decorative cream background */
            background-image:
                radial-gradient(circle at 10% 15%, rgba(211, 173, 113, .12) 0 2px, transparent 3px),
                radial-gradient(circle at 90% 80%, rgba(211, 173, 113, .12) 0 2px, transparent 3px),
                radial-gradient(circle at 50% 50%, rgba(255, 255, 255, .9), transparent 70%);
            background-size: 35px 35px, 35px 35px, cover;
        }
        .registration-wrapper {
            min-height: calc(100vh - 36px);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .registration-card {
            width: 100%;
            max-width: 1150px;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(74, 0, 53, .13);
            border: 1px solid rgba(220, 174, 83, .2);
        }
        .registration-info {
            position: relative;
            height: 100%;
            padding: 85px 40px 30px;
            display: flex;
            flex-direction: column;
            color: #fff;
            background: url("{{ asset('assets/frontend/assets/images/registration-bg.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }
        .registration-info::before,
        .registration-info::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border: 2px solid rgba(220, 174, 83, .12);
            border-radius: 50%;
            pointer-events: none;
        }
        .registration-info::before {
            top: -100px;
            left: -80px;
            box-shadow:
                0 0 0 12px rgba(220, 174, 83, .04),
                0 0 0 25px rgba(220, 174, 83, .04);
        }
        .registration-info::after {
            top: -100px;
            right: -80px;
            box-shadow:
                0 0 0 12px rgba(220, 174, 83, .04),
                0 0 0 25px rgba(220, 174, 83, .04);
        }
        .info-content {
            position: relative;
            z-index: 2;
        }
        .top-bell {
            position: absolute;
            top: -44px;
            left: 50%;
            transform: translateX(-50%);
            color: var(--gold);
            font-size: 31px;
        }
        .registration-info h2 {
            font-size: 30px;
            font-weight: 700;
            line-height: 1.25;
            text-align: center;
            margin-bottom: 12px;
            margin-top: 10rem;
        }
        .registration-info .description {
            font-size: 16x;
            line-height: 1.75;
            color: rgba(255, 255, 255, .87);
            margin-bottom: 22px;
        }
        .benefit-list {
            list-style: none;
            padding: 0;
            margin: 20px 0 0;
        }
        .benefit-list li {
            display: flex;
            align-items: center;
            gap: 17px;
            margin-bottom: 13px;
            font-size: 15px;
            color: #fff;
        }
        .benefit-icon {
            width: 40px;
            height: 40px;
            min-width: 47px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--gold);
            border-radius: 12px;
            color: var(--gold-light);
            font-size: 16px;
            background: rgba(220, 174, 83, .08);
        }
        .registration-form {
            padding: 5px 45px 28px;
            background: #fffefa;
        }
        .form-heading {
            text-align: center;
            font-family: 'Playfair Display', serif;
            color: var(--purple);
            font-size: 35px;
            font-weight: 800;
            margin-bottom: 4px;
        }
        .form-subheading {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 19px;
        }
        .form-ornament {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            color: var(--gold);
            margin-bottom: 12px;
        }
        .form-ornament span {
            height: 1px;
            width: 60px;
            background: linear-gradient(to right, transparent, var(--gold));
        }
        .form-ornament span:last-child {
            background: linear-gradient(to left, transparent, var(--gold));
        }
        .form-ornament i {
            font-size: 20px;
        }
        .btn-google {
            width: 100%;
            min-height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border: 1px solid #b9a181;
            border-radius: 12px;
            background: #fef4ea;
            color: #3d1738;
            font-size: 15px;
            font-weight: 700;
            text-decoration: none;
            transition: .25s;
        }
        .btn-google:hover {
            background: #fff0dc;
            border-color: var(--gold);
            color: var(--purple);
            transform: translateY(-1px);
        }
        .btn-google img {
            width: 23px;
            height: 23px;
        }
        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 10px 0;
            color: #777;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }
        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #e9d9b8;
        }
        .form-label {
            font-size: 14px;
            font-weight: 700;
            color: #3f183a;
            margin-bottom: 5px;
        }
        .required-star {
            color: #c60036;
        }
        .input-icon-group {
            position: relative;
        }
        .input-icon-group > i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #866b66;
            font-size: 16px;
            z-index: 2;
        }
        .form-control,
        .form-select {
            min-height: 35px;
            border: 1px solid #ddd4d0;
            border-radius: 10px;
            background-color: #fff;
            font-size: 14px;
            color: #41313c;
            box-shadow: none !important;
        }
        .input-icon-group .form-control,
        .input-icon-group .form-select {
            padding-left: 44px;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(220, 174, 83, .12) !important;
        }
        .form-control::placeholder {
            color: #969096;
        }
        .input-group {
            flex-wrap: nowrap;
        }
        .input-group .form-control {
            border-radius: 10px 0 0 10px;
        }
        .password-toggle {
            min-width: 48px;
            border: 1px solid #ddd4d0;
            border-left: 0;
            background: #fff;
            color: #866b66;
            border-radius: 0 10px 10px 0;
            transition: .2s;
        }
        .password-toggle:hover {
            color: var(--purple);
            background: #fffaf2;
        }
        .password-field-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #866b66;
            z-index: 2;
        }
        .password-input {
            padding-left: 44px;
        }
        .btn-register {
            width: 100%;
            min-height: 49px;
            border: 2px solid #fba534;
            border-radius: 12px;
            background: linear-gradient(100deg, #610d4b, #6a134f);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            box-shadow: 0 5px 14px rgba(75, 0, 62, .14);
            transition: .25s;
        }
        .btn-register:hover {
            background: linear-gradient(100deg, #81005b, #4b003e);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(75, 0, 62, .22);
        }
        .btn-register i {
            color: var(--gold-light);
        }
        .form-footer {
            margin-top: 19px;
            text-align: center;
            font-size: 14px;
            color: #666;
        }
        .login-link {
            color: var(--purple);
            text-decoration: none;
            font-weight: 700;
        }
        .login-link:hover {
            color: #a00071;
            text-decoration: underline;
        }
        .home-link {
            color: #777;
            font-size: 13px;
            text-decoration: none;
            transition: .2s;
        }
        .home-link:hover {
            color: var(--purple);
        }
        .alert {
            font-size: 13px;
            border-radius: 10px;
        }
        .invalid-feedback {
            font-size: 12px;
        }
        @media (max-width: 991px) {
            .registration-card {
                max-width: 700px;
            }
            .registration-info {
                min-height: 430px;
                padding: 35px 30px;
            }
            .registration-info h2 {
                font-size: 30px;
            }
            .registration-form {
                padding: 35px;
            }
        }
        @media (max-width: 575px) {
            body {
                padding: 10px;
            }
            .registration-wrapper {
                min-height: calc(100vh - 20px);
            }
            .registration-card {
                border-radius: 15px;
            }
            .registration-info {
                min-height: 390px;
                padding: 30px 24px;
            }
            .top-bell {
                font-size: 24px;
                top: -34px;
            }
            .registration-info h2 {
                font-size: 27px;
            }
            .registration-info .description {
                font-size: 13px;
            }
            .benefit-list li {
                font-size: 13px;
                margin-bottom: 9px;
            }
            .benefit-icon {
                width: 38px;
                height: 38px;
                min-width: 38px;
                font-size: 16px;
            }
            .registration-form {
                padding: 28px 20px;
            }
            .form-heading {
                font-size: 29px;
            }
        }
    </style>
</head>
<body>
<div class="registration-wrapper">
    <div class="registration-card">
        <div class="row g-0">
            <div class="col-lg-5">
                <div class="registration-info">
                    <div class="info-content">
                        <h2>Join Our Spiritual Community</h2>
                        <p class="description">
                            Create your customer account to book pujas,
                            explore temples, and manage your bookings online.
                        </p>
                        <ul class="benefit-list">
                            <li>
                                <div class="benefit-icon">
                                    <i class="fa fa-spa"></i>
                                </div>
                                <span>Book pujas online</span>
                            </li>
                            <li>
                                <div class="benefit-icon">
                                    <i class="fa fa-calendar-days"></i>
                                </div>
                                <span>Manage your bookings</span>
                            </li>
                            <li>
                                <div class="benefit-icon">
                                    <i class="fa fa-bell"></i>
                                </div>
                                <span>Receive booking updates</span>
                            </li>
                            <li>
                                <div class="benefit-icon">
                                    <i class="fa fa-place-of-worship"></i>
                                </div>
                                <span>Stay connected with temples</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="registration-form">
                    <h1 class="form-heading">Create Account</h1>
                    <div class="form-ornament">
                        <span></span>
                        <i class="fa fa-spa"></i>
                        <span></span>
                    </div>
                    <p class="form-subheading">
                        Register using Google or enter your details below.
                    </p>
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close"  data-bs-dismiss="alert"  aria-label="Close"></button>
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <a href="{{ route('auth.google.redirect') }}" class="btn-google">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"  alt="Google">
                        Continue with Google
                    </a>
                    <div class="divider">
                        <span>OR REGISTER WITH EMAIL</span>
                    </div>
                    <form action="{{ route('customer.register.store') }}"  method="POST"  id="customerRegistrationForm">
                        @csrf
                        <div class="mb-2">
                            <label for="name" class="form-label">
                                Full Name <span class="required-star">*</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa fa-user"></i>
                                <input type="text"  id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Enter your full name"  value="{{ old('name') }}"   maxlength="255"    autocomplete="name"
                                       pattern="[\p{L}\s.'-]+" title="Name can contain letters, spaces, hyphens, apostrophes and periods only." required>
                            </div>
                            @error('name')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="email" class="form-label">
                                Email Address <span class="required-star">*</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa fa-envelope"></i>
                                <input type="email"  id="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"  placeholder="Enter your email address"
                                       value="{{ old('email') }}"  maxlength="255" autocomplete="email" required>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="phone" class="form-label">
                                Phone Number <span class="required-star">*</span>
                            </label>
                            <div class="input-icon-group">
                                <i class="fa fa-phone"></i>
                                <input type="tel" id="phone"  name="phone"  class="form-control @error('phone') is-invalid @enderror"  placeholder="Enter your phone number"
                                       value="{{ old('phone') }}" maxlength="20" autocomplete="tel"  inputmode="numeric"
                                       pattern="[0-9]+" title="Please enter digits only." required>
                            </div>
                            @error('phone')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <label for="gender" class="form-label">
                                    Gender
                                </label>
                                <div class="input-icon-group">
                                    <i class="fa fa-user"></i>
                                    <select name="gender"  id="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="Male"
                                            {{ old('gender') === 'Male' ? 'selected' : '' }}>
                                            Male
                                        </option>
                                        <option value="Female"
                                            {{ old('gender') === 'Female' ? 'selected' : '' }}>
                                            Female
                                        </option>
                                        <option value="Other"
                                            {{ old('gender') === 'Other' ? 'selected' : '' }}>
                                            Other
                                        </option>
                                    </select>
                                </div>
                                @error('gender')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-2">
                                <label for="birth_date" class="form-label">
                                    Date of Birth
                                </label>
                                <div class="input-icon-group">
                                    <i class="fa fa-calendar-days"></i>
                                    <input type="date" name="birth_date" id="birth_date"  class="form-control @error('birth_date') is-invalid @enderror"
                                           value="{{ old('birth_date') }}" max="{{ now()->subDay()->format('Y-m-d') }}">
                                </div>
                                @error('birth_date')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-2">
                            <label for="password" class="form-label">
                                Password <span class="required-star">*</span>
                            </label>
                            <div class="input-group">
                                <div class="position-relative flex-grow-1">
                                    <i class="fa fa-lock password-field-icon"></i>
                                    <input type="password" name="password" id="password"
                                           class="form-control password-input @error('password') is-invalid @enderror"
                                           placeholder="Create a password" autocomplete="new-password" required>
                                </div>
                                <button type="button"  class="password-toggle"  onclick="togglePassword('password', this)"  aria-label="Show password">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Confirm Password <span class="required-star">*</span>
                            </label>
                            <div class="input-group">
                                <div class="position-relative flex-grow-1">
                                    <i class="fa fa-lock password-field-icon"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                           class="form-control password-input"  placeholder="Confirm your password"
                                           autocomplete="new-password" required>
                                </div>
                                <button type="button" class="password-toggle"  onclick="togglePassword('password_confirmation', this)"   aria-label="Show confirm password">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </div>
                            <div id="passwordMismatch"  class="text-danger small mt-1"  style="display:none;">
                                Passwords do not match.
                            </div>
                        </div>
                        <!-- Submit -->
                        <button type="submit" class="btn btn-register">
                            <i class="fa fa-user-plus me-2"></i>
                            Create Customer Account
                        </button>
                    </form>
                    <!-- Login Link -->
                    <div class="form-footer">
                        Already have an account?
                        <a href="{{ route('login') }}" class="login-link">
                            Login Here
                        </a>
                    </div>
                    <!-- Home Link -->
                    <div class="text-center mt-3">
                        <a href="{{ url('/') }}" class="home-link">
                            <i class="fa fa-arrow-left me-1"></i>
                            Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const nameInput = document.getElementById('name');
    nameInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^\p{L}\s.'-]/gu, '');
    });
    const phoneInput = document.getElementById('phone');
    phoneInput.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
            button.setAttribute('aria-label', 'Hide password');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
            button.setAttribute('aria-label', 'Show password');
        }
    }
    const form = document.getElementById('customerRegistrationForm');
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');
    const mismatch = document.getElementById('passwordMismatch');
    function checkPasswords() {
        const different = confirmation.value !== '' &&  password.value !== confirmation.value;
        confirmation.setCustomValidity(
            different ? 'Passwords do not match.' : ''
        );
        mismatch.style.display = different ? 'block' : 'none';
        return !different;
    }
    password.addEventListener('input', checkPasswords);
    confirmation.addEventListener('input', checkPasswords);
    form.addEventListener('submit', function(event) {
        nameInput.value = nameInput.value.replace(/[^\p{L}\s.'-]/gu, '');
        phoneInput.value = phoneInput.value.replace(/[^0-9]/g, '');
        if (!nameInput.value.trim()) {
            event.preventDefault();
            nameInput.setCustomValidity('Please enter a valid name.');
            nameInput.reportValidity();
            return;
        }
        nameInput.setCustomValidity('');
        if (!phoneInput.value) {
            event.preventDefault();
            phoneInput.setCustomValidity('Please enter your phone number using digits only.');
            phoneInput.reportValidity();
            return;
        }
        phoneInput.setCustomValidity('');
        if (!checkPasswords()) {
            event.preventDefault();
            confirmation.reportValidity();
        }
    });
    nameInput.addEventListener('input', function() {
        this.setCustomValidity('');
    });
    phoneInput.addEventListener('input', function() {
        this.setCustomValidity('');
    });
</script>
  </body>
</html>