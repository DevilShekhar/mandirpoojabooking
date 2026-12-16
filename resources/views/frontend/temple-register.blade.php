<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Temple &amp; Temple Manager Registration | All Sanatan</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/frontend/assets/images/favicon.png') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
<style>
:root{--maroon:#650b2c;--dark:#39051c;--gold:#d9a52e;--gold-light:#f8df91;--cream:#fff9ef;--ink:#24131a}
*{box-sizing:border-box}body{margin:0;min-height:100vh;color:var(--ink);font-family:'DM Sans',Arial,sans-serif;background:#fff8ef}a{color:inherit}
.registration-shell{display:grid;grid-template-columns:minmax(285px,29%) minmax(0,1fr);min-height:100vh;overflow:hidden}
.brand-panel{position:relative;isolation:isolate;display:flex;flex-direction:column;justify-content:space-between;min-height:100vh;padding:35px 34px 28px;overflow:hidden;color:#fff8e9;text-align:center;background:radial-gradient(ellipse at 50% 72%,rgba(209,112,46,.38),transparent 38%),linear-gradient(160deg,#210313,#570b2b 48%,#31051b)}
.brand-panel:before{content:"";position:absolute;z-index:-1;inset:12px;border:1px solid rgba(231,190,98,.42);border-radius:170px 170px 18px 18px}
.brand-ornament{position:absolute;top:18px;left:22px;right:22px;color:rgba(241,204,119,.75);font-size:27px;letter-spacing:12px}
.brand-top,.brand-copy,.temple-art,.brand-features{position:relative;z-index:1}
.brand-symbol{display:inline-flex;width:76px;height:76px;align-items:center;justify-content:center;margin:14px auto 8px;color:var(--gold-light);font-size:48px;border-bottom:2px solid var(--gold)}
.brand-name{margin:0;font-size:clamp(25px,2.2vw,34px);font-weight:700;letter-spacing:1px}
.brand-tagline{margin-top:7px;color:#f3dca8;font-family:Georgia,serif;font-size:11px;letter-spacing:3px;text-transform:uppercase}
.brand-copy{margin:38px 0 24px}.brand-copy h2{margin-bottom:18px;color:#fff5dc;font-size:clamp(27px,2.6vw,39px);font-weight:700;line-height:1.22}.brand-copy h2 span{display:block;color:var(--gold-light);font-style:italic}
.brand-divider{display:flex;align-items:center;justify-content:center;gap:12px;margin:18px auto;color:var(--gold-light);font-size:22px}.brand-divider:before,.brand-divider:after{content:"";width:54px;height:1px;background:linear-gradient(90deg,transparent,var(--gold))}.brand-copy p{max-width:310px;margin:0 auto;color:#f7e8d8;font-family:Georgia,serif;font-size:16px;font-style:italic;line-height:1.55}
.temple-art{display:flex;min-height:190px;align-items:center;justify-content:center;margin:8px -10px 18px;color:rgba(255,220,143,.9);background:radial-gradient(ellipse at 50% 90%,rgba(255,176,66,.28),transparent 56%)}.temple-art i{font-size:clamp(105px,13vw,175px);filter:drop-shadow(0 8px 16px rgba(0,0,0,.3))}
.brand-features{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;margin-top:auto}.brand-feature{color:#fff7e8;font-size:11px;line-height:1.35}.brand-feature-icon{display:flex;width:52px;height:52px;align-items:center;justify-content:center;margin:0 auto 9px;border:1px solid var(--gold);border-radius:13px;color:var(--gold-light);font-size:23px;background:rgba(255,255,255,.045)}
.main-panel{min-width:0;padding:18px clamp(18px,2.2vw,38px) 26px;background:radial-gradient(circle at 100% 0%,rgba(227,190,117,.13),transparent 24%),var(--cream)}
.topbar{display:flex;align-items:center;justify-content:flex-end;gap:14px;min-height:42px;margin-bottom:5px;font-size:13px;font-weight:600}.login-link{display:inline-flex;align-items:center;gap:9px;padding:8px 22px;border:1px solid var(--maroon);border-radius:30px;color:var(--maroon);font-size:15px;font-weight:700;text-decoration:none;background:#fffaf3;box-shadow:0 3px 8px rgba(70,9,34,.08)}.login-link:hover{color:#fff;background:var(--maroon)}
.page-heading{margin:0 auto 17px;text-align:center}.heading-lotus{display:block;color:var(--gold);font-size:38px;line-height:1}.page-heading h1{margin:0;color:var(--maroon);font-size:clamp(25px,2.8vw,39px);font-weight:800;line-height:1.2}.page-heading p{margin:7px 0 0;font-size:14px}
.registration-steps{display:grid;grid-template-columns:1fr 25px 1fr 25px 1fr;align-items:center;gap:7px;max-width:920px;margin:20px auto 24px}.step-item{display:flex;min-height:58px;align-items:center;gap:10px;padding:8px 12px;border:1px solid #e9ddc9;border-radius:40px;background:#fffaf2;box-shadow: 0 3px 5px #ffc107;}.step-item.active{border-color:var(--gold);color:white;background:linear-gradient(100deg,#520720,#8c1239)}.step-number{display:flex;flex:0 0 39px;width:39px;height:39px;align-items:center;justify-content:center;border:2px solid var(--gold);border-radius:50%;color:var(--maroon);font-family:Georgia,serif;font-size:21px;font-weight:700;background:#fff3d2}.step-item.active .step-number{color:#fff;background:#74102e}.step-icon{color:var(--gold);font-size:23px}.step-text strong{display:block;font-size:13px}.step-text small{display:block;margin-top:3px;font-size:10px}.step-arrow{color:#a66b20;font-size:24px;text-align:center}
.content-layout{display:grid;grid-template-columns:minmax(0,1fr) minmax(220px,25%);align-items:start;gap:18px}.form-column{min-width:0}.form-section{margin-bottom:15px;overflow:hidden;border:1px solid #e8d8c5;border-radius:19px;background:rgba(255,255,255,.83);box-shadow:0 4px 13px rgba(68,29,17,.09)}.section-heading{display:flex;min-height:44px;align-items:center;gap:12px;padding:8px 20px;color:white;background:linear-gradient(100deg,#5a0825,#8b123b 72%,#5b0826)}.section-heading i{color:#f4d17c;font-size:23px}.section-heading h2{margin:0;font-size:20px;font-weight:700}.section-content{padding:14px 20px 17px}
.form-label{margin-bottom:5px;color:#171216;font-size:13px;font-weight:800}.required{color:#b31536}.input-wrap{position:relative}.input-wrap>i{position:absolute;top:50%;left:14px;z-index:2;transform:translateY(-50%);font-size:17px;pointer-events:none}.form-control,.form-select{min-height:43px;border:1px solid #cfc6c0;border-radius:9px;color:#241c20;font-size:13px;background:#fff}.input-wrap .form-control,.input-wrap .form-select{padding-left:43px}.form-control:focus,.form-select:focus{border-color:#a96b28;box-shadow:0 0 0 .2rem rgba(217,165,46,.14)}.form-control::placeholder{color:#887f7d;opacity:1}
.mobile-input{display:flex;width:100%;gap:0}.mobile-prefix{position:relative;display:flex;flex:0 0 112px;min-width:112px;align-items:center;border:1px solid #cfc6c0;border-right:0;border-radius:9px 0 0 9px;background:#fff}.mobile-prefix select{width:100%;height:43px;padding:0 25px 0 8px;border:0;outline:none;appearance:none;color:#241c20;font-size:12px;cursor:pointer;background:transparent}.mobile-prefix select:focus{outline:none;box-shadow:none}.mobile-prefix>i{position:absolute;right:8px;top:50%;transform:translateY(-50%);font-size:11px;pointer-events:none}.mobile-input .form-control{min-width:0;border-radius:0 9px 9px 0}
.password-control{padding-right:44px!important}.toggle-password{position:absolute;top:50%;right:13px;z-index:3;transform:translateY(-50%);padding:0;border:0;color:#51464a;background:transparent}.password-validation{display:none;margin-top:7px}.password-validation.show{display:block}.password-strength{display:flex;gap:4px;margin:7px 1px 5px}.password-strength span{height:7px;flex:1;border-radius:10px;background:#ded8d2}.password-strength span.filled{background:#16852f}.strength-label{margin:0 0 6px;font-size:12px}.strength-label strong{color:#16852f}.password-rules{margin:0;padding:8px 12px;border:1px solid #c9dfc1;border-radius:10px;background:#f1f8eb;list-style:none}.password-rules li{margin:2px 0;font-size:11px;line-height:1.35}.password-rules i{margin-right:7px;color:#16852f}.password-rules li.invalid i{color:#aaa}.invalid-feedback{font-size:11px}
.benefits-card{position:relative;overflow:hidden;padding:18px 16px 15px;border:3px solid #d5a331;border-radius:95px 95px 22px 22px;color:#fff8e8;background:radial-gradient(ellipse at 50% 100%,rgba(210,139,47,.27),transparent 40%),linear-gradient(160deg,#650b2d,#39051d 85%);box-shadow:0 5px 14px rgba(65,15,30,.16),inset 0 0 0 3px rgba(255,221,143,.1)}.benefits-lotus{display:block;margin:0 auto 4px;color:var(--gold-light);font-size:37px;text-align:center}.benefits-card h2{margin:0 0 18px;color:#fff2d3;font-size:25px;text-align:center}.benefit-item{display:flex;align-items:center;gap:12px;margin:14px 0}.benefit-icon{display:flex;flex:0 0 43px;width:50px;height:50px;align-items:center;justify-content:center;border:1px solid var(--gold);border-radius:50%;color:var(--gold-light);font-size:19px}.benefit-item p{margin:0;font-size:16px;font-weight:600;line-height:1.4}.benefit-temple{margin:15px -5px -2px;color:#eac36d;font-size:68px;text-align:center}
.approval-notice{display:flex;align-items:center;gap:12px;margin:5px 0 17px;padding:11px 17px;border:1px solid #e1bb65;border-radius:13px;color:#5d2513;background:linear-gradient(100deg,#fff0c8,#ffe5a1);font-size:13px}.approval-notice i{color:#b5791d;font-size:25px}.approval-notice strong{color:#68152b}
.form-footer{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:13px}.terms-check{display:flex;align-items:flex-start;gap:8px;max-width:55%;font-size:11px;line-height:1.5}.terms-check input{flex:0 0 17px;width:17px;height:17px;margin-top:1px;accent-color:var(--maroon)}.terms-check a{color:var(--maroon);font-weight:700;text-decoration:underline}.footer-actions{display:flex;flex-wrap:wrap;gap:10px}.btn-home,.btn-register{display:inline-flex;min-height:48px;align-items:center;justify-content:center;gap:10px;padding:10px 22px;border-radius:30px;font-size:14px;font-weight:800;text-decoration:none;transition:.2s}.btn-home{border:1px solid var(--maroon);color:var(--maroon);background:#fffaf3}.btn-home:hover{color:white;background:var(--maroon)}.btn-register{border:2px solid #d4a02b;color:white;background:linear-gradient(100deg,#650b2c,#970d3c);box-shadow:0 4px 10px rgba(81,7,37,.2)}.btn-register:hover{color:white;background:linear-gradient(100deg,#43051c,#76092d)}.btn-register:disabled{opacity:.7;cursor:wait}.alert{border-radius:10px;font-size:13px}
@media(max-width:1199px){.registration-shell{grid-template-columns:270px minmax(0,1fr)}.brand-panel{padding-right:23px;padding-left:23px}.content-layout{grid-template-columns:minmax(0,1fr) 220px;gap:13px}.section-content{padding-right:15px;padding-left:15px}}
@media(max-width:991px){.registration-shell{grid-template-columns:1fr}.brand-panel{min-height:auto;padding:25px}.brand-copy{margin:22px 0 12px}.brand-copy h2{font-size:30px}.temple-art{min-height:100px;margin:0 0 12px}.temple-art i{font-size:85px}.brand-features{max-width:550px;width:100%;margin:0 auto}.main-panel{padding:18px 22px 28px}}
@media(max-width:767px){.content-layout{grid-template-columns:1fr}.benefits-card{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:4px 12px;border-radius:24px;display:none}.benefits-lotus,.benefits-card h2,.benefit-temple{grid-column:1/-1}.benefits-card h2{margin-bottom:8px}.benefit-item{margin:6px 0}.benefit-temple{display:none}.registration-steps{grid-template-columns:1fr;gap:7px;max-width:440px}.step-arrow{display:none}.step-item{min-height:50px}.page-heading h1{font-size:27px}.form-footer{align-items:stretch}.terms-check{max-width:100%;width:100%}.footer-actions{width:100%}.footer-actions>*{flex:1}}
@media(max-width:575px){.brand-panel{padding:23px 17px 18px;display:none;}.brand-name{font-size:25px}.brand-copy h2{font-size:27px}.brand-copy p{font-size:14px}.brand-features{grid-template-columns:repeat(2,1fr);gap:13px}.brand-feature{font-size:12px}.main-panel{padding:12px}.topbar{font-size:11px}.login-link{padding:7px 13px;font-size:13px}.page-heading{margin-top:10px}.page-heading h1{font-size:24px}.page-heading p{font-size:12px}.section-heading{padding:9px 13px}.section-heading h2{font-size:17px}.section-content{padding:13px}.section-content>.row{--bs-gutter-x:12px;--bs-gutter-y:12px}.approval-notice{align-items:flex-start;padding:10px 12px;font-size:12px}.footer-actions{flex-direction:column}.footer-actions>*{width:100%}}
</style>
</head>
<body>
<div class="registration-shell">
    <aside class="brand-panel">
        <div class="brand-ornament">✦ ❋ ✦</div>
        <div class="brand-top">
            <div class="brand-symbol"><i class="bi bi-bank2"></i></div>
            <h1 class="brand-name">ALL SANATAN<sup style="font-size:10px">®</sup></h1>
            <div class="brand-tagline">Temple Puja Booking</div>
        </div>
        <div class="brand-copy">
            <h2>Join All Sanatan as a <span>Temple or Temple Manager</span></h2>
            <div class="brand-divider"><i class="bi bi-flower1"></i></div>
            <p>Digitize your temple services, reach more devotees across India and globally, and manage bookings with ease.</p>
        </div>
        <div class="temple-art" aria-hidden="true"><i class="bi bi-building-fill"></i></div>
        <div class="brand-features">
            <div class="brand-feature"><div class="brand-feature-icon"><i class="bi bi-calendar2-check"></i></div>Manage Pujas &amp;<br>Darshan</div>
            <div class="brand-feature"><div class="brand-feature-icon"><i class="bi bi-people-fill"></i></div>Reach More<br>Devotees</div>
            <div class="brand-feature"><div class="brand-feature-icon"><i class="bi bi-graph-up-arrow"></i></div>Increase Participation<br>&amp; Donations</div>
            <div class="brand-feature"><div class="brand-feature-icon"><i class="bi bi-shield-check"></i></div>Verified &amp; Trusted<br>Platform</div>
        </div>
    </aside>
    <main class="main-panel">
        <div class="topbar"><span>Already have an account?</span><a href="{{ url('/login') }}" class="login-link"><i class="bi bi-person"></i> Login</a></div>
        <header class="page-heading">
            <span class="heading-lotus"><i class="bi bi-flower1"></i></span>
            <h1>Temple & Temple Manager Registration</h1>
            <p>Register your temple, verify details and start managing bookings on All Sanatan.</p>
        </header>
        <div class="registration-steps" aria-label="Registration process">
            <div class="step-item active"><span class="step-number">1</span><i class="bi bi-pencil-square step-icon"></i><span class="step-text"><strong>Register</strong><small>Enter temple &amp; manager details</small></span></div>
            <div class="step-arrow"><i class="bi bi-chevron-double-right"></i></div>
            <div class="step-item"><span class="step-number">2</span><i class="bi bi-shield-check step-icon"></i><span class="step-text"><strong>Verification</strong><small>Admin review &amp; approval</small></span></div>
            <div class="step-arrow"><i class="bi bi-chevron-double-right"></i></div>
            <div class="step-item"><span class="step-number">3</span><i class="bi bi-rocket-takeoff step-icon"></i><span class="step-text"><strong>Go Live</strong><small>Start managing bookings</small></span></div>
        </div>
        @if(session('success'))<div class="alert alert-success" role="alert">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger" role="alert">{{ session('error') }}</div>@endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert"><strong>Please correct the following errors:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form id="templeRegistrationForm" action="{{ route('temple.register.store') }}" method="POST">
            @csrf
            <div class="content-layout">
                <div class="form-column">
                    <section class="form-section">
                        <div class="section-heading"><i class="bi bi-person-fill"></i><h2>1. Manager Details</h2></div>
                        <div class="section-content"><div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full Name <span class="required">*</span></label>
                                <div class="input-wrap"><i class="bi bi-person"></i><input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter full name" autocomplete="name" required></div>
                                @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email Address <span class="required">*</span></label>
                                <div class="input-wrap"><i class="bi bi-envelope"></i><input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Enter email address" autocomplete="email" required></div>
                                @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="mobile" class="form-label">Mobile Number <span class="required">*</span></label>
                                <div class="mobile-input">
                                    <div class="mobile-prefix">
                                        <select name="country_code" id="country_code" aria-label="Select country code">
                                            <option value="+91" @selected(old('country_code', '+91') === '+91')>🇮🇳 +91</option>
                                            <option value="+1" @selected(old('country_code') === '+1')>🇺🇸 +1</option>
                                            <option value="+44" @selected(old('country_code') === '+44')>🇬🇧 +44</option>
                                            <option value="+971" @selected(old('country_code') === '+971')>🇦🇪 +971</option>
                                            <option value="+61" @selected(old('country_code') === '+61')>🇦🇺 +61</option>
                                            <option value="+65" @selected(old('country_code') === '+65')>🇸🇬 +65</option>
                                            <option value="+977" @selected(old('country_code') === '+977')>🇳🇵 +977</option>
                                            <option value="+94" @selected(old('country_code') === '+94')>🇱🇰 +94</option>
                                            <option value="+880" @selected(old('country_code') === '+880')>🇧🇩 +880</option>
                                        </select><i class="bi bi-chevron-down"></i>
                                    </div>
                                    <input type="tel" name="mobile" id="mobile" class="form-control @error('mobile') is-invalid @enderror" value="{{ old('mobile') }}" placeholder="Enter mobile number" maxlength="15" autocomplete="tel" required>
                                </div>
                                @error('country_code')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                @error('mobile')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password <span class="required">*</span></label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" name="password" id="password" class="form-control password-control @error('password') is-invalid @enderror" minlength="8" autocomplete="new-password" placeholder="Enter password" required>
                                    <button type="button" class="toggle-password" data-target="password" aria-label="Show password"><i class="bi bi-eye-slash"></i></button>
                                </div>
                                @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                <div class="password-validation" id="passwordValidation">
                                    <p class="strength-label">Password Strength: <strong id="strengthText">Not entered</strong></p>
                                    <div class="password-strength" id="passwordStrength" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
                                    <ul class="password-rules">
                                        <li id="ruleLength" class="invalid"><i class="bi bi-check-circle-fill"></i> Minimum 8 characters</li>
                                        <li id="ruleUpper" class="invalid"><i class="bi bi-check-circle-fill"></i> At least 1 uppercase letter (A–Z)</li>
                                        <li id="ruleNumber" class="invalid"><i class="bi bi-check-circle-fill"></i> At least 1 number (0–9)</li>
                                        <li id="ruleSpecial" class="invalid"><i class="bi bi-check-circle-fill"></i> At least 1 special character (!@#$%^&amp;*)</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Confirm Password <span class="required">*</span></label>
                                <div class="input-wrap">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control password-control" minlength="8" autocomplete="new-password" placeholder="Re-enter password" required>
                                    <button type="button" class="toggle-password" data-target="password_confirmation" aria-label="Show confirm password"><i class="bi bi-eye-slash"></i></button>
                                </div>
                                <div class="invalid-feedback" id="passwordMatchError">Passwords do not match.</div>
                            </div>
                        </div></div>
                    </section>
                    <section class="form-section">
                        <div class="section-heading"><i class="bi bi-bank"></i><h2>2. Temple Details</h2></div>
                        <div class="section-content"><div class="row g-3">
                            <div class="col-md-6">
                                <label for="temple_name" class="form-label">Temple Name <span class="required">*</span></label>
                                <div class="input-wrap"><i class="bi bi-house-door"></i><input type="text" name="temple_name" id="temple_name" class="form-control @error('temple_name') is-invalid @enderror" value="{{ old('temple_name') }}" placeholder="Enter temple name" required></div>
                                @error('temple_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="location" class="form-label">Temple Address <span class="required">*</span></label>
                                <div class="input-wrap"><i class="bi bi-geo-alt"></i><input type="text" name="location" id="location" class="form-control @error('location') is-invalid @enderror" value="{{ old('location') }}" placeholder="Enter temple address" required></div>
                                @error('location')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="country_id" class="form-label">Country <span class="required">*</span></label>
                                <div class="input-wrap"><i class="bi bi-globe"></i><select name="country_id" id="country_id" class="form-select @error('country_id') is-invalid @enderror" required><option value="">Select Country</option>@foreach($countries as $country)<option value="{{ $country->id }}" @selected((string)old('country_id') === (string)$country->id)>{{ $country->name }}</option>@endforeach</select></div>
                                @error('country_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="state_id" class="form-label">State <span class="required">*</span></label>
                                <div class="input-wrap"><i class="bi bi-map"></i><select name="state_id" id="state_id" class="form-select @error('state_id') is-invalid @enderror" required><option value="">Select State</option></select></div>
                                @error('state_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="district_id" class="form-label">District <span class="required">*</span></label>
                                <div class="input-wrap"><i class="bi bi-geo"></i><select name="district_id" id="district_id" class="form-select @error('district_id') is-invalid @enderror" required><option value="">Select District</option></select></div>
                                @error('district_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="city_id" class="form-label">City <span class="required">*</span></label>
                                <div class="input-wrap"><i class="bi bi-buildings"></i><select name="city_id" id="city_id" class="form-select @error('city_id') is-invalid @enderror" required><option value="">Select City</option></select></div>
                                @error('city_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div></div>
                    </section>
                </div>
                <aside class="benefits-card">
                    <i class="bi bi-flower1 benefits-lotus"></i><h2>Why Join<br>All Sanatan?</h2>
                    <div class="benefit-item"><span class="benefit-icon"><i class="bi bi-calendar-event"></i></span><p>List &amp; Manage<br>Pujas and Darshan</p></div>
                    <div class="benefit-item"><span class="benefit-icon"><i class="bi bi-people"></i></span><p>Reach Devotees<br>Pan India &amp; Globally</p></div>
                    <div class="benefit-item"><span class="benefit-icon"><i class="bi bi-graph-up-arrow"></i></span><p>Increase Temple<br>Participation &amp; Donations</p></div>
                    <div class="benefit-item"><span class="benefit-icon"><i class="bi bi-gear"></i></span><p>Simple &amp; Centralized<br>Management</p></div>
                    <div class="benefit-item"><span class="benefit-icon"><i class="bi bi-shield-check"></i></span><p>Verified, Secure<br>&amp; Trusted Platform</p></div>
                    <div class="benefit-temple"><i class="bi bi-bank2"></i></div>
                </aside>
            </div>
            <div class="approval-notice"><i class="bi bi-info-circle"></i><div><strong>Pending Approval:</strong> Your registration will be reviewed by the administrator before your account is activated.</div></div>
            <div class="form-footer">
                <label class="terms-check" for="agree_terms"><input type="checkbox" id="agree_terms" name="agree_terms" value="1" required><span>I agree to the <a href="{{ url('/terms-and-conditions') }}" target="_blank">Terms &amp; Conditions</a>, <a href="{{ url('/privacy-policy') }}" target="_blank">Privacy Policy</a> and <a href="{{ url('/platform-guidelines') }}" target="_blank">Platform Guidelines</a>. <span class="required">*</span></span></label>
                <div class="footer-actions">
                    <a href="{{ url('/') }}" class="btn-home"><i class="bi bi-arrow-left"></i> Back to Home</a>
                    <button type="submit" class="btn-register" id="submitBtn"><i class="bi bi-send-fill"></i> Submit Registration</button>
                </div>
            </div>
        </form>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const country = document.getElementById('country_id');
    const state = document.getElementById('state_id');
    const district = document.getElementById('district_id');
    const city = document.getElementById('city_id');
    const oldCountry = @json(old('country_id'));
    const oldState = @json(old('state_id'));
    const oldDistrict = @json(old('district_id'));
    const oldCity = @json(old('city_id'));
    function resetSelect(select, label) {
        select.innerHTML = '';
        const option = document.createElement('option');
        option.value = '';
        option.textContent = label;
        select.appendChild(option);
    }
    async function loadOptions(url, select, label, selectedId = '') {
        resetSelect(select, label);
        select.disabled = true;
        try {
            const response = await fetch(url, {headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}});
            if (!response.ok) throw new Error('Failed to load location options.');
            const items = await response.json();
            items.forEach(function (item) {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                option.selected = String(item.id) === String(selectedId);
                select.appendChild(option);
            });
        } catch (error) {
            console.error(error);
        } finally {
            select.disabled = false;
        }
    }
    const statesUrl = id => @json(url('/temple-register/get-states')) + '/' + encodeURIComponent(id);
    const districtsUrl = id => @json(url('/temple-register/get-districts')) + '/' + encodeURIComponent(id);
    const citiesUrl = id => @json(url('/temple-register/get-cities')) + '/' + encodeURIComponent(id);
    country.addEventListener('change', async function () {
        resetSelect(state, 'Select State');
        resetSelect(district, 'Select District');
        resetSelect(city, 'Select City');
        if (this.value) await loadOptions(statesUrl(this.value), state, 'Select State');
    });
    state.addEventListener('change', async function () {
        resetSelect(district, 'Select District');
        resetSelect(city, 'Select City');
        if (this.value) await loadOptions(districtsUrl(this.value), district, 'Select District');
    });
    district.addEventListener('change', async function () {
        resetSelect(city, 'Select City');
        if (this.value) await loadOptions(citiesUrl(this.value), city, 'Select City');
    });
    async function restoreDropdowns() {
        if (oldCountry) await loadOptions(statesUrl(oldCountry), state, 'Select State', oldState);
        if (oldState) await loadOptions(districtsUrl(oldState), district, 'Select District', oldDistrict);
        if (oldDistrict) await loadOptions(citiesUrl(oldDistrict), city, 'Select City', oldCity);
    }
    restoreDropdowns();
    document.querySelectorAll('.toggle-password').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.classList.toggle('bi-eye', show);
            icon.classList.toggle('bi-eye-slash', !show);
            this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    const passwordValidation = document.getElementById('passwordValidation');
    const strengthText = document.getElementById('strengthText');
    const strengthBars = document.querySelectorAll('#passwordStrength span');
    const matchError = document.getElementById('passwordMatchError');
    const passwordRules = {
        ruleLength: value => value.length >= 8,
        ruleUpper: value => /[A-Z]/.test(value),
        ruleNumber: value => /[0-9]/.test(value),
        ruleSpecial: value => /[^A-Za-z0-9]/.test(value)
    };
    function updatePasswordStrength() {
        const value = password.value;
        let score = 0;
        Object.entries(passwordRules).forEach(function ([id, test]) {
            const passed = test(value);
            document.getElementById(id).classList.toggle('invalid', !passed);
            if (passed) score++;
        });
        strengthBars.forEach((bar, index) => bar.classList.toggle('filled', index < score));
        const labels = ['Not entered', 'Weak', 'Fair', 'Good', 'Strong'];
        strengthText.textContent = value.length ? labels[score] : 'Not entered';
    }
    password.addEventListener('focus', () => passwordValidation.classList.add('show'));
    password.addEventListener('input', function () {
        passwordValidation.classList.add('show');
        updatePasswordStrength();
        if (confirmPassword.value) checkPasswordMatch();
    });
    updatePasswordStrength();
    function checkPasswordMatch() {
        const hasValue = confirmPassword.value.length > 0;
        const matches = password.value === confirmPassword.value;
        confirmPassword.classList.toggle('is-invalid', hasValue && !matches);
        matchError.style.display = hasValue && !matches ? 'block' : 'none';
        return matches;
    }
    confirmPassword.addEventListener('input', checkPasswordMatch);
    document.getElementById('templeRegistrationForm').addEventListener('submit', function (event) {
        const button = document.getElementById('submitBtn');
        if (!this.checkValidity()) {
            event.preventDefault();
            this.reportValidity();
            return;
        }
        if (password.value !== confirmPassword.value) {
            event.preventDefault();
            confirmPassword.classList.add('is-invalid');
            matchError.style.display = 'block';
            confirmPassword.focus();
            return;
        }
        button.disabled = true;
        button.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Submitting...';
    });
});
</script>
</body>
</html>