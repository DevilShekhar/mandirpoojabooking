@extends('frontend.layouts.app')
@section('title', $onlinePuja->meta_title ?: $onlinePuja->title . ' | Online Puja')
@section('meta_description', $onlinePuja->meta_description)
@section('meta_keywords', $onlinePuja->meta_keywords)
@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
    $getImageUrl = function ($image) {
        if (empty($image)) {
            return null;
        }
        if (is_array($image)) {
            $image = $image['image'] ?? $image['path'] ?? $image['url'] ?? null;
        }
        if (!$image) {
            return null;
        }
        if (Str::startsWith($image, ['http://', 'https://'])) {
            return $image;
        }
        return asset('storage/' . ltrim($image, '/'));
    };
    $galleryImages = $onlinePuja->gallery_images ?? [];
    if (is_string($galleryImages)) {
        $galleryImages = json_decode($galleryImages, true) ?? [];
    }
    if (!is_array($galleryImages)) {
        $galleryImages = [];
    }
    $galleryImages = collect($galleryImages)
        ->map(fn($image) => $getImageUrl($image))
        ->filter()
        ->values();
    if ($galleryImages->isEmpty()) {
        $fallbackImage = $getImageUrl(
            $onlinePuja->banner_image ?: $onlinePuja->thumbnail_image
        );
        if ($fallbackImage) {
            $galleryImages->push($fallbackImage);
        }
    }
    $packages = $onlinePuja->packages
        ->where('status', 1)
        ->sortBy('sort_order')
        ->values();
    $totalSeats = (int) ($onlinePuja->total_seat ?? 0);
    $bookedSeats = (int) ($onlinePuja->booked_seat ?? 0);
    $hasSeatLimit = $totalSeats > 0;
    $availableSeats = $hasSeatLimit
        ? max(0, $totalSeats - $bookedSeats)
        : null;
    $firstPackage = $packages->first(function ($package) use ($hasSeatLimit, $availableSeats) {
        return !$hasSeatLimit || (int) $package->devotees_count <= $availableSeats;
    });
    $faqs = $onlinePuja->faqs->values();
    $pujaVideoUrl = trim((string) ($onlinePuja->video_url ?? ''));
    $hasPujaVideo = $pujaVideoUrl !== '' && filter_var($pujaVideoUrl, FILTER_VALIDATE_URL);
    $pujaDate = $onlinePuja->puja_datetime
        ? \Carbon\Carbon::parse($onlinePuja->puja_datetime)
        : null;
@endphp
<section class="puja-breadcrumb">
    <div class="container">
        <div class="puja-breadcrumb-inner">
            <a href="{{ url('/') }}">Home</a>
            <i class="fa fa-chevron-right"></i>
            <a href="{{ route('frontend.puja') }}">Online Puja</a>
            <i class="fa fa-chevron-right"></i>
            <span>{{ $onlinePuja->title }}</span>
        </div>
    </div>
</section>
<section class="puja-detail-hero">
    <div class="container">
        <div class="puja-hero-grid">
            <div class="puja-gallery-column">
                <div class="puja-gallery-card">
                    <div class="puja-gallery-main">
                        @if($galleryImages->isNotEmpty())
                            @foreach($galleryImages as $index => $image)
                                <div class="puja-gallery-slide {{ $index === 0 ? 'active' : '' }}"
                                     data-slide="{{ $index }}">
                                    <img src="{{ $image }}"
                                         alt="{{ $onlinePuja->title }} - Gallery {{ $index + 1 }}"
                                         loading="{{ $index === 0 ? 'eager' : 'lazy' }}">
                                </div>
                            @endforeach
                        @else
                            <div class="puja-gallery-empty">
                                <i class="fa fa-place-of-worship"></i>
                                <span>Puja Image</span>
                            </div>
                        @endif
                        @if($onlinePuja->is_featured)
                            <div class="puja-featured-label">
                                <i class="fa fa-star"></i>
                                Featured Puja
                            </div>
                        @endif
                        @if($hasPujaVideo)
                            <a href="{{ $pujaVideoUrl }}"
                               class="gallery-video-play"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Watch {{ $onlinePuja->title }} video"
                               title="Watch Puja Video">
                                <span class="gallery-video-play-icon"><i class="fa fa-play"></i></span>
                                <span class="gallery-video-play-text">Watch Puja Video</span>
                            </a>
                        @endif
                        @if($galleryImages->count() > 1)
                            <button type="button"
                                    class="gallery-arrow gallery-prev"
                                    aria-label="Previous image">
                                <i class="fa fa-chevron-left"></i>
                            </button>
                            <button type="button"
                                    class="gallery-arrow gallery-next"
                                    aria-label="Next image">
                                <i class="fa fa-chevron-right"></i>
                            </button>
                        @endif
                        <div class="gallery-counter">
                            <i class="far fa-images"></i>
                            <span id="galleryCurrent">1</span>
                            /
                            <span>{{ max(1, $galleryImages->count()) }}</span>
                        </div>
                    </div>
                    @if($galleryImages->count() > 1)
                        <div class="puja-gallery-thumbnails">
                            @foreach($galleryImages as $index => $image)
                                <button type="button"
                                        class="gallery-thumb {{ $index === 0 ? 'active' : '' }}"
                                        data-thumb="{{ $index }}"
                                        aria-label="View image {{ $index + 1 }}">
                                    <img src="{{ $image }}"
                                         alt="Gallery thumbnail {{ $index + 1 }}"
                                         loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="gallery-caption">
                    <span class="gallery-caption-line"></span>
                    <span>Divine moments, sacred rituals</span>
                </div>
            </div>
            <div class="puja-info-column">
                <div class="puja-info-top">
                    <div class="puja-category-label">
                        <i class="fa fa-laptop" aria-hidden="true"></i>

                        ONLINE PUJA
                    </div>
                    <h1>{{ $onlinePuja->title }}</h1>
                    <div class="puja-title-decoration">
                        <span></span>
                        <i class="fa fa-om"></i>
                        <span></span>
                    </div>
                    @if($onlinePuja->short_description)
                        <p class="puja-short-description">
                            {{ $onlinePuja->short_description }}
                        </p>
                    @endif
                </div>
                @php
                    $templeLocationText = collect([
                        $onlinePuja->temple_location,
                        $onlinePuja->temple_city,
                        $onlinePuja->temple_state,
                    ])->filter(fn ($value) => filled($value))->unique()->implode(', ');

                    if (blank($templeLocationText) && filled($onlinePuja->temple_address)) {
                        $templeLocationText = $onlinePuja->temple_address;
                    }
                @endphp

                <div class="puja-quick-details puja-details-reference-card">
                    <div class="puja-details-card-decoration" aria-hidden="true">
                        <i class="fa fa-bell"></i>
                    </div>

                    <div class="puja-details-card-heading">
                        <span class="puja-details-heading-icon">
                            <i class="fa fa-calendar-check-o"></i>
                        </span>
                        <div>
                            <span class="puja-details-eyebrow">PUJA INFORMATION</span>
                            <h2>Temple &amp; Puja Details</h2>
                        </div>
                    </div>

                    <div class="puja-details-list">
                        @if(filled($onlinePuja->temple_name))
                            <div class="quick-detail-item">
                                <span class="quick-detail-icon">
                                    <i class="fa fa-university" aria-hidden="true"></i>
                                </span>
                                <span class="quick-detail-label">Temple</span>
                                <span class="quick-detail-separator">:</span>
                                <strong>{{ $onlinePuja->temple_name }}</strong>
                            </div>
                        @endif

                        @if($pujaDate)
                            <div class="quick-detail-item">
                                <span class="quick-detail-icon">
                                    <i class="fa fa-calendar" aria-hidden="true"></i>
                                </span>
                                <span class="quick-detail-label">Puja Date</span>
                                <span class="quick-detail-separator">:</span>
                                <strong>{{ $pujaDate->format('d M Y') }}</strong>
                            </div>
                        @endif

                        @if(filled($onlinePuja->puja_day))
                            <div class="quick-detail-item">
                                <span class="quick-detail-icon">
                                    <i class="fa fa-sun-o" aria-hidden="true"></i>
                                </span>
                                <span class="quick-detail-label">Day</span>
                                <span class="quick-detail-separator">:</span>
                                <strong>{{ $onlinePuja->puja_day }}</strong>
                            </div>
                        @endif

                        @if(filled($onlinePuja->tithi))
                            <div class="quick-detail-item">
                                <span class="quick-detail-icon">
                                    <i class="fa fa-moon-o" aria-hidden="true"></i>
                                </span>
                                <span class="quick-detail-label">Tithi</span>
                                <span class="quick-detail-separator">:</span>
                                <strong>{{ $onlinePuja->tithi }}</strong>
                            </div>
                        @endif

                        @if(filled($onlinePuja->muhurat))
                            <div class="quick-detail-item">
                                <span class="quick-detail-icon">
                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                </span>
                                <span class="quick-detail-label">Muhurat</span>
                                <span class="quick-detail-separator">:</span>
                                <strong>{{ $onlinePuja->muhurat }}</strong>
                            </div>
                        @endif

                        @if(filled($templeLocationText))
                            <div class="quick-detail-item">
                                <span class="quick-detail-icon">
                                    <i class="fa fa-map-marker" aria-hidden="true"></i>
                                </span>
                                <span class="quick-detail-label">Location</span>
                                <span class="quick-detail-separator">:</span>
                                <strong>{{ $templeLocationText }}</strong>
                            </div>
                        @endif
                    </div>
                </div>
                
                
            </div>
            {{-- PUJA COUNTDOWN --}}
            @if($pujaDate && $pujaDate->isFuture())
                <div class="puja-countdown-section">
                    <div class="puja-countdown-main">
                        <div class="countdown-heading">
                            <span class="countdown-icon" aria-hidden="true">
                                <i class="fa fa-hourglass-half"></i>
                            </span>
                            <div class="countdown-heading-copy">
                                <h3>Puja Begins In</h3>
                                <p>Time remaining for this sacred ceremony</p>
                            </div>
                        </div>

                        <div class="puja-countdown-timer"
                             id="pujaCountdown"
                             data-date="{{ $pujaDate->toIso8601String() }}"
                             aria-live="off">
                            <div class="countdown-box">
                                <strong id="countdownDays">00</strong>
                                <span>Days</span>
                            </div>
                            <div class="countdown-separator" aria-hidden="true">:</div>
                            <div class="countdown-box">
                                <strong id="countdownHours">00</strong>
                                <span>Hours</span>
                            </div>
                            <div class="countdown-separator" aria-hidden="true">:</div>
                            <div class="countdown-box">
                                <strong id="countdownMinutes">00</strong>
                                <span>Minutes</span>
                            </div>
                            <div class="countdown-separator" aria-hidden="true">:</div>
                            <div class="countdown-box">
                                <strong id="countdownSeconds">00</strong>
                                <span>Seconds</span>
                            </div>
                        </div>
                    </div>

                    <div class="countdown-footer">
                        <span class="countdown-date-icon"><i class="fa fa-calendar"></i></span>
                        <span>{{ $pujaDate->format('d M Y, h:i A') }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
<section class="puja-trust-strip">
    <div class="container">
        <div class="trust-strip-grid">
            <div class="trust-item">
                <div class="trust-icon">
                    <i class="fa fa-asterisk" aria-hidden="true"></i>
                </div>
                <div>
                    <strong>Verified Pandits</strong>
                    <span>Experienced & Certified</span>
                </div>
            </div>
            <div class="trust-item">
                <div class="trust-icon">
                    <i class="fa fa-check-circle-o" aria-hidden="true"></i>
                </div>
                <div>
                    <strong>Complete Rituals</strong>
                    <span>As per Vedic Tradition</span>
                </div>
            </div>
            <div class="trust-item">
                <div class="trust-icon">
                    <i class="fa fa-video-camera" aria-hidden="true"></i>
                </div>
                <div>
                    <strong>Live / Online Participation</strong>
                    <span>Join from Anywhere</span>
                </div>
            </div>
            <div class="trust-item">
                <div class="trust-icon">
                    <i class="fa fa-heart"></i>
                </div>
                <div>
                    <strong>Secure Booking</strong>
                    <span>Instant Confirmation</span>
                </div>
            </div>
        </div>
    </div>
</section>
<div class="puja-section-navigation" id="pujaSectionNavigation">
    <div class="container">
        <div class="puja-section-nav-inner">
            @if($onlinePuja->puja_significance)
                <a href="#significance" class="puja-nav-link active">
                    Overview
                </a>
            @endif
            @if($onlinePuja->puja_benefits)
                <a href="#benefits" class="puja-nav-link">
                    Benefits
                </a>
            @endif
            @if($onlinePuja->puja_procedure)
                <a href="#procedure" class="puja-nav-link">
                    Procedure
                </a>
            @endif
            @if($onlinePuja->what_you_will_receive)
                <a href="#receive" class="puja-nav-link">
                    What You Receive
                </a>
            @endif
            @if($onlinePuja->temple_name)
                <a href="#temple" class="puja-nav-link">
                    Temple
                </a>
            @endif
            @if($faqs->isNotEmpty())
                <a href="#faqs" class="puja-nav-link">
                    FAQs
                </a>
            @endif
        </div>
    </div>
</div>
<section class="puja-reference-overview puja-tab-panel" id="significance">
    <div class="container">
        <div class="puja-reference-overview-card">
            <div class="puja-reference-overview-copy">
               
                <h2>About {{ $onlinePuja->title }}</h2>
                <p>
                    {{ $onlinePuja->short_description ?: Str::limit(strip_tags($onlinePuja->puja_significance ?? 'Participate in this sacred Vedic puja and receive divine blessings.'), 260) }}
                </p>
            </div>
            <div class="puja-reference-benefits">
               
                    <div class="puja-reference-benefit">
                        <span class="puja-reference-benefit-icon"><i class="fa fa-globe" aria-hidden="true"></i></span>
                        <strong>Shani Graha Shanti </strong>
                      
                    </div>
                    <div class="puja-reference-benefit">
                        <span class="puja-reference-benefit-icon"><i class="fa fa-heart"></i></span>
                        <strong>Peace & Protetction </strong>
                      
                    </div>
               
                    <div class="puja-reference-benefit">
                        <span class="puja-reference-benefit-icon"><i class="fa fa-signal" aria-hidden="true"></i></span>
                        <strong>Career & stability</strong>
                      
                    </div>
                
                <div class="puja-reference-benefit">
                    <span class="puja-reference-benefit-icon"><i class="fa fa-users"></i></span>
                    <strong>Family Wellbeing</strong>
                   
                </div>
            </div>
        </div>
        <div class="puja-reference-online-card">
            <!-- Left Side Image -->
            <div class="puja-reference-online-art">
                <img src="{{ asset('assets/frontend/assets/images/online-puja.png') }}"   alt="Online Puja Live Worship"  class="puja-reference-online-image">
            </div>
            <!-- Right Side Content -->
            <div class="puja-reference-online-copy">
                <h2>
                    <i class="fa fa-video-camera"></i>
                    What is Online Puja?
                </h2>
                <p>
                    Participate in traditional Hindu rituals from anywhere in the world.
                    Experienced priests perform the puja while you join through your
                    mobile, tablet or computer from home, office or any location.
                </p>
                <div class="puja-reference-online-points">
                    <span>
                        <i class="fa fa-video-camera"></i>
                        Live Puja
                    </span>
                    <span>
                        <i class="fa fa-user"></i>
                        Experienced Pandits
                    </span>
                    <span>
                        <i class="fa fa-globe"></i>
                        Join Worldwide
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="puja-content-section">
    <div class="container">
        <div class="puja-content-layout">
            <div class="puja-content-main">
                
                @if($onlinePuja->puja_benefits)
                    <section class="puja-content-block puja-tab-panel" id="benefits">
                        <div class="section-heading">
                            <span class="section-eyebrow">DIVINE POSSIBILITIES</span>
                            <h2>Benefits of This Puja</h2>
                            <p>Understand the traditional spiritual benefits of performing this puja.</p>
                        </div>
                        <div class="puja-rich-content">
                            {!! $onlinePuja->puja_benefits !!}
                        </div>
                    </section>
                @endif
                @if($onlinePuja->puja_procedure)
                    <section class="puja-content-block puja-tab-panel" id="procedure">
                        <div class="section-heading">
                            <span class="section-eyebrow">THE SACRED PROCESS</span>
                            <h2>Puja Procedure</h2>
                            <p>Learn how the ceremony is traditionally performed.</p>
                        </div>
                        <div class="puja-rich-content">
                            {!! $onlinePuja->puja_procedure !!}
                        </div>
                    </section>
                @endif
                @if($onlinePuja->what_you_will_receive)
                    <section class="puja-content-block puja-tab-panel" id="receive">
                        <div class="section-heading">
                            <span class="section-eyebrow">YOUR PARTICIPATION</span>
                            <h2>What You Will Receive</h2>
                            <p>Know what is included when you participate in this puja.</p>
                        </div>
                        <div class="puja-rich-content">
                            {!! $onlinePuja->what_you_will_receive !!}
                        </div>
                    </section>
                @endif
                @if($onlinePuja->temple_name)
                    <section class="puja-content-block puja-tab-panel" id="temple">
                        <div class="section-heading">
                            <span class="section-eyebrow">SACRED DESTINATION</span>
                            <h2>About the Temple</h2>
                        </div>
                        <div class="temple-information-card">
                            <div class="temple-information-icon">
                                <i class="fa fa-building-o" aria-hidden="true"></i>
                            </div>
                            <div class="temple-information-content">
                                <h3>{{ $onlinePuja->temple_name }}</h3>
                                @if($onlinePuja->temple_location || $onlinePuja->temple_city || $onlinePuja->temple_state)
                                    <p class="temple-location">
                                        <i class="fa fa-map-marker-alt"></i>
                                        {{ collect([
                                            $onlinePuja->temple_location,
                                            $onlinePuja->temple_city,
                                            $onlinePuja->temple_state
                                        ])->filter()->implode(', ') }}
                                    </p>
                                @endif
                                @if($onlinePuja->temple_description)
                                    <div class="puja-rich-content">
                                        {!! $onlinePuja->temple_description !!}
                                    </div>
                                @endif
                                @if($onlinePuja->temple_address)
                                    <p>{{ $onlinePuja->temple_address }}</p>
                                @endif
                            </div>
                        </div>
                    </section>
                @endif
                @if($faqs->count() > 0)
                    <section class="puja-content-block puja-tab-panel" id="faqs">
                        <h2>Frequently Asked Questions</h2>
                        @foreach($faqs as $index => $faq)
                            <div class="puja-faq-item {{ $index == 0 ? 'open' : '' }}">
                                <button type="button" class="puja-faq-question">
                                    <span>{{ $faq->question }}</span>
                                    <i class="fa fa-plus"></i>
                                </button>
                                <div class="puja-faq-answer">
                                    <div>{{ $faq->answer }}</div>
                                </div>
                            </div>
                        @endforeach
                    </section>
                @endif
            </div>
            
        </div>
    </div>
</section>
<section class="puja-reference-package-section" id="puja-package-selection">
    <div class="container">
        <div class="puja-reference-package-card">
            <div class="puja-reference-package-heading">
                <span class="puja-reference-package-icon">
                    <i class="fa fa-layer-group"></i>
                </span>

                <div class="puja-reference-package-title-wrap">
                    <h2>Select Your Puja Package</h2>
                    <p>Choose a package as per the number of participants and your preference.</p>
                </div>

                <button type="button"
                        class="puja-reference-guide"
                        id="openPackageModalGuide"
                        {{ $packages->isEmpty() || ($hasSeatLimit && $availableSeats <= 0) ? 'disabled' : '' }}>
                    <i class="fa fa-info-circle"></i>
                    Puja Package Guide
                </button>
            </div>

            @if($packages->isNotEmpty())
                <div class="puja-reference-package-options" id="referencePackageOptions">
                    @foreach($packages as $package)
                        @php
                            $referencePackageUnavailable = $hasSeatLimit &&
                                (int) $package->devotees_count > $availableSeats;

                            $referencePackageSelected = $firstPackage &&
                                (int) $firstPackage->id === (int) $package->id;
                        @endphp

                        <button type="button"
                                class="puja-reference-package-option {{ $referencePackageSelected ? 'is-selected' : '' }} {{ $referencePackageUnavailable ? 'is-unavailable' : '' }}"
                                data-reference-package="{{ $package->id }}"
                                data-price="{{ $package->price }}"
                                data-name="{{ $package->package_name }}"
                                data-devotees="{{ $package->devotees_count }}"
                                {{ $referencePackageUnavailable ? 'disabled' : '' }}
                                aria-pressed="{{ $referencePackageSelected ? 'true' : 'false' }}">

                            <span class="puja-reference-package-radio">
                                <i class="fa fa-check"></i>
                            </span>

                            <span class="puja-reference-package-option-icon">
                                <i class="fa fa-user{{ (int) $package->devotees_count > 1 ? 's' : '' }}"></i>
                            </span>

                            <span class="puja-reference-package-option-copy">
                                <strong>{{ $package->package_name }}</strong>

                                <small>
                                    {{ $package->devotees_count }}
                                    {{ (int) $package->devotees_count === 1 ? 'participant' : 'participants' }}
                                </small>

                                @if($package->is_recommended)
                                    <em><i class="fa fa-star"></i> Recommended</em>
                                @endif

                                @if($referencePackageUnavailable)
                                    <small class="package-unavailable-note">
                                        Not enough seats available
                                    </small>
                                @endif
                            </span>

                            <strong class="puja-reference-package-price">
                                ₹{{ number_format($package->price, 0) }}
                            </strong>
                        </button>
                    @endforeach
                </div>

                <div class="puja-reference-total-bar">
                    <div class="puja-reference-total-description">
                        <span class="puja-reference-total-icon">
                            <i class="fa fa-coins"></i>
                        </span>

                        <span>
                            <strong>Estimated Total</strong>

                            <small>
                                Selected Package:
                                <span id="referenceSelectedPackageName">{{ $firstPackage->package_name ?? 'Select a package' }}</span>

                                @if($firstPackage)
                                    ({{ $firstPackage->devotees_count }}
                                    {{ (int) $firstPackage->devotees_count === 1 ? 'participant' : 'participants' }})
                                @endif
                            </small>
                        </span>
                    </div>

                    <strong class="puja-reference-total-amount" id="referenceSelectedPackagePrice">
                        ₹{{ number_format($firstPackage->price ?? 0, 2) }}
                    </strong>

                    <button type="button"
                            class="puja-reference-book-btn"
                            id="openPackageModalReference"
                            {{ !$firstPackage ? 'disabled' : '' }}>
                        Proceed to Book
                        <i class="fa fa-arrow-right"></i>
                    </button>
                </div>

                <div class="puja-reference-booking-notes">
                    <span><i class="fa fa-lock"></i> Secure online participation</span>
                    <span class="note-separator">•</span>
                    <span><i class="fa fa-check-circle"></i> Booking confirmation after payment</span>
                    <span class="note-separator">•</span>
                    <span><i class="fa fa-video-camera"></i> Puja updates as applicable</span>
                </div>
            @else
                <div class="puja-reference-no-package">
                    <i class="fa fa-box-open"></i>
                    <strong>No Packages Available</strong>
                    <span>Participation packages are not available at the moment.</span>
                </div>
            @endif
        </div>

        <div class="puja-reference-service-strip">
            <div>
                <i class="fa fa-truck"></i>
                <span><strong>Delivery Support</strong><small>Where applicable</small></span>
            </div>

            <div>
                <i class="fa fa-shield"></i>
                <span><strong>Safe Payment</strong><small>Secure transaction</small></span>
            </div>

            <div>
                <i class="fa fa-shopping-bag"></i>
                <span><strong>Book with Confidence</strong><small>Secure participation</small></span>
            </div>

            <div>
                <i class="fa fa-headphones"></i>
                <span><strong>Help Center</strong><small>Expert assistance</small></span>
            </div>
        </div>
    </div>
</section>

{{-- Direct Cart Form --}}
<form id="directPujaCartForm"
      method="POST"
      action="{{ route('frontend.online-puja.select-package') }}"
      style="display: none;">

    @csrf

    <input type="hidden"
           name="puja_id"
           value="{{ $onlinePuja->id }}">

    <input type="hidden"
           name="package_id"
           id="directCartPackageId">
</form>

@if(isset($relatedPujas) && $relatedPujas->isNotEmpty())
<section class="related-pujas-section">
    <div class="container">
        <div class="related-section-heading">
            <div>
                <span class="section-eyebrow">EXPLORE MORE</span>
                <h2>Related Pujas</h2>
                <p>Discover more sacred ceremonies and spiritual experiences.</p>
            </div>
        </div>
        <div class="related-puja-grid">
            @foreach($relatedPujas as $relatedPuja)
                @php
                    $relatedImage = $getImageUrl(
                        $relatedPuja->thumbnail_image ?: $relatedPuja->banner_image
                    );
                    $relatedPackage = $relatedPuja->packages
                        ->where('status', 1)
                        ->sortBy('sort_order')
                        ->first();
                @endphp
                <a href="{{ route('frontend.online-puja.show', $relatedPuja->slug) }}"
                   class="related-puja-card">
                    <div class="related-puja-image">
                        @if($relatedImage)
                            <img src="{{ $relatedImage }}"
                                 alt="{{ $relatedPuja->title }}"
                                 loading="lazy">
                        @else
                            <div class="related-image-placeholder">
                                <i class="fa fa-place-of-worship"></i>
                            </div>
                        @endif
                        <span class="related-image-arrow">
                            <i class="fa fa-arrow-up"></i>
                        </span>
                    </div>
                    <div class="related-puja-body">
                        <span class="related-category">
                            {{ $relatedPuja->category->name ?? 'Sacred Puja' }}
                        </span>
                        <h3>{{ $relatedPuja->title }}</h3>
                        @if($relatedPuja->short_description)
                            <p>{{ Str::limit($relatedPuja->short_description, 90) }}</p>
                        @endif
                        <div class="related-puja-footer">
                            <span>
                                @if($relatedPackage)
                                    Starting ₹{{ number_format($relatedPackage->price, 0) }}
                                @else
                                    Explore Puja
                                @endif
                            </span>
                            <i class="fa fa-arrow-right"></i>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
<div class="package-modal-overlay" id="packageModal" aria-hidden="true">
    <div class="package-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="packageModalTitle">
        <div class="package-modal-header">
            <div>
                <span class="modal-eyebrow">PERSONALISE YOUR PARTICIPATION</span>
                <h2 id="packageModalTitle">Choose Your Package</h2>
                <p>Select the participation option that suits you best.</p>
            </div>
            <button type="button"
                    class="package-modal-close"
                    id="closePackageModal"
                    aria-label="Close package selection">
                <i class="fa fa-times"></i>
            </button>
        </div>
        <div class="package-modal-puja-info">
            <div class="modal-puja-icon">
                <i class="fa fa-bell" aria-hidden="true"></i>
            </div>
            <div>
                <span>Selected Puja</span>
                <strong>{{ $onlinePuja->title }}</strong>
            </div>
        </div>
        <div class="package-modal-body">
            <div class="package-selection-heading">
                <div>
                    <h3>Available Packages</h3>
                    <span>{{ $packages->count() }} participation options</span>
                </div>
                <span class="package-select-hint">
                    Select one package
                </span>
            </div>
            @if($packages->isNotEmpty())
                <div class="package-options-list" id="packageOptionsList">
                    @foreach($packages as $index => $package)
                        @php
                            $packageSeatUnavailable = $hasSeatLimit &&
                                (int) $package->devotees_count > $availableSeats;
                            $packageSelected = $firstPackage && $firstPackage->id === $package->id;
                        @endphp
                        <label class="package-option-card {{ $packageSelected ? 'recommended-package' : '' }} {{ $packageSeatUnavailable ? 'package-unavailable' : '' }}"
                               data-package-card="{{ $package->id }}">
                            <input type="radio"
                                   class="package-radio"
                                   name="selected_package"
                                   value="{{ $package->id }}"
                                   data-price="{{ $package->price }}"
                                   data-name="{{ $package->package_name }}"
                                   data-devotees="{{ $package->devotees_count }}"
                                   {{ $packageSelected ? 'checked' : '' }}
                                   {{ $packageSeatUnavailable ? 'disabled' : '' }}>
                            <span class="custom-radio-indicator">
                               <i class="fa fa-check"></i>
                            </span>
                            <span class="package-option-content">
                                <span class="package-option-top">
                                    <strong>{{ $package->package_name }}</strong>
                                    @if($package->is_recommended)
                                        <span class="recommended-badge">
                                            <i class="fa fa-star"></i>
                                            Recommended
                                        </span>
                                    @endif
                                </span>
                                @if($package->description)
                                    <span class="package-description">
                                        {{ $package->description }}
                                    </span>
                                @endif
                                <span class="package-meta">
                                    @if($packageSeatUnavailable)
                                        <span class="package-seat-unavailable">
                                            <i class="fa fa-exclamation-circle"></i>
                                            Not enough seats available
                                        </span>
                                    @elseif($package->devotees_count)
                                        <span>
                                            <i class="fa fa-users"></i>
                                            {{ $package->devotees_count }}
                                            {{ (int) $package->devotees_count === 1 ? 'Devotee' : 'Devotees' }}
                                        </span>
                                    @endif
                                    <span>
                                        <i class="fa fa-check-circle"></i>
                                        Puja Participation
                                    </span>
                                </span>
                            </span>
                            <span class="package-option-price">
                                <small>Amount</small>
                                <strong>₹{{ number_format($package->price, 0) }}</strong>
                            </span>
                        </label>
                    @endforeach
                </div>
                <div class="package-selection-error" id="packageSelectionError">
                    Please select a package to continue.
                </div>
                <div class="selected-package-summary" id="selectedPackageSummary">
                    <div class="selected-summary-info">
                        <span>Selected Package</span>
                        <strong id="selectedPackageName">
                            {{ $firstPackage->package_name ?? '' }}
                        </strong>
                    </div>
                    <div class="selected-summary-price">
                        <span>Total Amount</span>
                        <strong id="selectedPackagePrice">
                            ₹{{ number_format($firstPackage->price ?? 0, 0) }}
                        </strong>
                    </div>
                </div>
            @else
                <div class="no-packages-message">
                    <i class="fa fa-box-open"></i>
                    <h3>No Packages Available</h3>
                    <p>Participation packages are not available at the moment.</p>
                </div>
            @endif
        </div>
        <form id="onlinePujaPackageForm" method="POST" action="{{ route('frontend.online-puja.select-package') }}">
            @csrf
            <input type="hidden" name="puja_id" value="{{ $onlinePuja->id }}">
            <input type="hidden" name="package_id" id="selectedPackageId">
        </form>
        <div class="package-modal-footer">
            <button type="button"
                    class="modal-cancel-btn"
                    id="cancelPackageSelection">
                Cancel
            </button>
            <button type="button"
                    class="modal-continue-btn"
                    id="continuePackageSelection"
                    {{ $packages->isEmpty() ? 'disabled' : '' }}>
                <span>Continue</span>
                <i class="fa fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
:root {
    --puja-primary: #610233;
    --puja-primary-dark: #783514;
    --puja-gold: #d9a441;
    --puja-gold-light: #f5e7c5;
    --puja-cream: #fffaf2;
    --puja-background: #fbf8f3;
    --puja-text: #28251f;
    --puja-muted: #817b70;
    --puja-border: #eee6d9;
    --puja-green: #38835c;
    --puja-shadow: 0 18px 50px rgba(65, 42, 18, .07);

    /* Sticky navigation settings */
    --puja-header-height: 0px;
    --puja-sticky-gap: 12px;
    --puja-nav-height: 58px;
}

/* GENERAL */
.puja-reference-online-art img {
    width: 100%;
    height: 100%;
}
.puja-detail-hero,
.puja-content-section,
.related-pujas-section {
    font-family: inherit;
}

.puja-breadcrumb {
    background: #fbf8f3;
    border-bottom: 1px solid #eee8dc;
    padding: 15px 0;
}

.puja-breadcrumb-inner {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 11px;
    font-size: 13px;
    color: var(--puja-muted);
}

.puja-breadcrumb-inner a {
    color: #8a6b45;
    text-decoration: none;
    transition: .2s;
}

.puja-breadcrumb-inner a:hover {
    color: #610233;
}

.puja-breadcrumb-inner i {
    font-size: 9px;
    color: #c6b9a6;
}

.puja-breadcrumb-inner span {
    color: #610233;
    font-weight: 600;
}

/* HERO */

.puja-detail-hero {
    position: relative;
    padding: 48px 0 55px;
    background:
        radial-gradient(circle at 10% 10%, rgba(230, 191, 119, .13), transparent 27%),
        linear-gradient(120deg, #fffaf2 0%, #fff 58%, #fcf5e9 100%);
}

.puja-hero-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.08fr) minmax(0, .92fr);
    gap: 52px;
    align-items: center;
}

/* GALLERY */

.puja-gallery-card {
    background: #fff;
    padding: 10px;
    border-radius: 20px;
    border: 1px solid rgba(220, 194, 151, .45);
    box-shadow: var(--puja-shadow);
}

.puja-gallery-main {
    height: 470px;
    position: relative;
    overflow: hidden;
    border-radius: 14px;
    background: #FFF6E6;
}

.puja-gallery-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    visibility: hidden;
    transform: scale(1.035);
    transition: opacity .55s ease, transform .8s ease, visibility .55s;
}

.puja-gallery-slide.active {
    opacity: 1;
    visibility: visible;
    transform: scale(1);
    z-index: 1;
}

.puja-gallery-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.puja-gallery-empty {
    width: 100%;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 15px;
    color: #D3AE41;
    font-size: 16px;
}

.puja-gallery-empty i {
    font-size: 55px;
}

.puja-featured-label {
    position: absolute;
    top: 18px;
    left: 18px;
    z-index: 3;
    background: rgba(255, 250, 239, .96);
    color: #610233;
    padding: 9px 15px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .5px;
    text-transform: uppercase;
    box-shadow: 0 4px 15px rgba(0,0,0,.08);
}

.puja-featured-label i {
    color: #D3AE41;
    margin-right: 5px;
}

.gallery-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 4;
    width: 42px;
    height: 42px;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.5);
    background: rgba(255,255,255,.91);
    color: #610233;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: .25s;
}

.gallery-arrow:hover {
    background: #610233;
    color: #fff;
}

.gallery-prev {
    left: 16px;
}

.gallery-next {
    right: 16px;
}

.gallery-counter {
    position: absolute;
    z-index: 3;
    right: 17px;
    bottom: 17px;
    padding: 8px 13px;
    border-radius: 25px;
    background: rgba(30, 25, 19, .66);
    color: #fff;
    font-size: 12px;
    backdrop-filter: blur(6px);
}

.gallery-counter i {
    margin-right: 5px;
}

.puja-gallery-thumbnails {
    display: flex;
    gap: 10px;
    padding: 12px 2px 2px;
    overflow-x: auto;
    scrollbar-width: thin;
}

.gallery-thumb {
    flex: 0 0 76px;
    width: 76px;
    height: 63px;
    padding: 3px;
    border-radius: 9px;
    border: 2px solid transparent;
    background: #f4eee5;
    cursor: pointer;
    overflow: hidden;
    transition: .25s;
}

.gallery-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 5px;
}

.gallery-thumb.active {
    border-color: #610233;
    background: #fff;
}

.gallery-caption {
    margin-top: 19px;
    display: flex;
    align-items: center;
    gap: 11px;
    color: #a18d70;
    font-size: 12px;
    letter-spacing: 1.1px;
    text-transform: uppercase;
}

.gallery-caption-line {
    width: 33px;
    height: 1px;
    background: #D3AE41;
}

/* RIGHT SIDE INFORMATION */

.puja-info-column {
    padding: 5px 0;
}

.puja-category-label {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 8px 13px;
    background: #FFF6E6;
    color: #610233;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
}

.category-dot {
    width: 7px;
    height: 7px;
    background: #D3AE41;
    border-radius: 50%;
}

.puja-info-top h1 {
    
    font-size: 30px;
    line-height: 1.19;
    color: #610233;
    font-weight: 700;
    margin: 19px 0 14px;
}

.puja-title-decoration {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #D3AE41;
    margin-bottom: 17px;
}

.puja-title-decoration span {
    width: 33px;
    height: 1px;
    background: #d9b87e;
}

.puja-title-decoration i {
    font-size: 15px;
}

.puja-short-description {
    color: #71685e;
    font-size: 14px;
    line-height: 1.9;
    margin-bottom: 24px;
}

/* QUICK DETAILS */

.puja-quick-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 17px 13px;
    padding: 21px;
    border: 1px solid #eee5d7;
    border-radius: 14px;
    background: rgba(255,255,255,.76);
}

.quick-detail-item {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.quick-detail-icon {
    width: 39px;
    height: 39px;
    flex: 0 0 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #FFF6E6;
    color: #610233;
    font-size: 15px;
}

.quick-detail-item > div:last-child {
    min-width: 0;
}

.quick-detail-label {
    display: block;
    color: #999084;
    font-size: 10px;
    letter-spacing: .6px;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.quick-detail-item strong {
    display: block;
    color: #40382f;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.45;
    overflow-wrap: anywhere;
}

/* SEATS */

.puja-seat-status {
    margin-top: 18px;
}

.seat-status-top {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 9px;
    color: #726a5f;
    font-size: 12px;
}

.seat-status-top i {
    color: #610233;
    margin-right: 5px;
}

.seat-status-top strong {
    color: var(--puja-green);
    font-size: 12px;
}

.seat-status-bottom {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-top: 8px;
    color: var(--puja-muted);
    font-size: 11px;
}

.seat-progress {
    height: 6px;
    background: #eee8dd;
    border-radius: 20px;
    overflow: hidden;
}

.seat-progress span {
    display: block;
    height: 100%;
    background: linear-gradient(90deg, #d9a441, #610233);
    border-radius: 20px;
}

/* BOOKING */

.puja-booking-card {
    margin-top: 22px;
    padding: 21px;
    background: #fff;
    border: 1px solid #D3AE41;
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(107, 73, 31, .06);
}

.booking-price-area {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 18px;
}

.booking-price-label {
    display: block;
    font-size: 11px;
    color: #8e8376;
    margin-bottom: 4px;
}

.booking-price {
    color: #610233;
    font-size: 30px;
    font-weight: 800;
    line-height: 1;
}

.currency-symbol {
    font-size: 22px;
}

.secure-booking {
    display: flex;
    align-items: center;
    gap: 7px;
    color: var(--puja-green);
    font-size: 10px;
    font-weight: 700;
}

.participate-main-btn,
.sidebar-participate-btn {
    width: 100%;
    min-height: 52px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 0 20px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(110deg, #610233, #610233);
    color: #fff;
    font-size: 13px;
    font-weight: 800;
    letter-spacing: .3px;
    cursor: pointer;
    transition: .3s;
}

.participate-main-btn:hover,
.sidebar-participate-btn:hover {
    background: linear-gradient(110deg, #783514, #610233);
    box-shadow: 0 8px 20px rgba(120, 53, 20, .2);
    transform: translateY(-2px);
}

.participate-main-btn:disabled,
.sidebar-participate-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
    transform: none;
}

.booking-trust-note {
    margin-top: 13px;
    color: #8c8276;
    text-align: center;
    font-size: 10px;
}

.booking-trust-note i {
    color: var(--puja-green);
    margin-right: 4px;
}

/* TRUST STRIP */

.puja-trust-strip {
    background: #fff;
    border-top: 1px solid #f0e8dc;
    border-bottom: 1px solid #f0e8dc;
    padding: 23px 0;
}

.trust-strip-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

.trust-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.trust-icon {
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #FFF6E6;
    color: #610233;
    border-radius: 13px;
    font-size: 17px;
}

.trust-item strong {
    display: block;
    color: #3b332a;
    font-size: 15px;
    margin-bottom: 4px;
}

.trust-item span {
    display: block;
    color: #93897d;
    font-size: 10px;
}

/* STICKY SECTION NAVIGATION */

.puja-section-navigation {
    position: sticky;
    top: calc(var(--puja-header-height) + var(--puja-sticky-gap));
    z-index: 900;
    width: 100%;
    min-height: var(--puja-nav-height);
    background:#FFF6E6;
    border: 1px solid #D3AE41;
    border-radius: 0;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 5px 18px rgba(50, 35, 20, .06);
    transition: box-shadow .25s ease;
}

.puja-section-navigation.is-sticky {
    box-shadow: 0 7px 22px rgba(50, 35, 20, .10);
}

.puja-section-nav-inner {
    display: flex;
    align-items: center;
    gap: 30px;
    min-height: var(--puja-nav-height);
    overflow-x: auto;
    overflow-y: hidden;
    scrollbar-width: none;
    scroll-behavior: smooth;
    margin-top:30px;
}

.puja-section-nav-inner::-webkit-scrollbar {
    display: none;
}

.puja-nav-link {
    position: relative;
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    height: var(--puja-nav-height);
    padding: 0;
    white-space: nowrap;
    text-decoration: none !important;
    color: #746a5e;
    font-size: 12px;
    font-weight: 700;
    transition: color .25s ease;
}

.puja-nav-link:hover,
.puja-nav-link.active {
    color: #610233;
}

.puja-nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    width: 0;
    height: 3px;
    margin: auto;
    background: #610233;
    border-radius: 4px 4px 0 0;
    transition: width .25s ease;
}

.puja-nav-link.active::after {
    width: 100%;
}

/* CONTENT */

.puja-content-section {
    padding: 65px 0;
    background: #fff;
}

.puja-content-main {
    min-width: 0;
}

.puja-content-block {
    scroll-margin-top: calc(
        var(--puja-header-height) +
        var(--puja-sticky-gap) +
        var(--puja-nav-height) +
        25px
    );
    padding-bottom: 48px;
    margin-bottom: 48px;
    border-bottom: 1px solid #f0ebe4;
}

.puja-content-block:last-child {
    border-bottom: none;
    margin-bottom: 0;
}

.section-heading {
    margin-bottom: 25px;
}

.section-eyebrow {
    display: block;
    color: #D3AE41;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 1.7px;
    margin-bottom: 10px;
}

.section-heading h2,
.related-section-heading h2 {
    
    color: #610233;
    font-size: 30px;
    font-weight: 700;
    margin: 0 0 10px;
}

.section-heading p,
.related-section-heading p {
    color: #8b8277;
    font-size: 13px;
    margin: 0;
}

.puja-rich-content {
    color: #625a50;
    font-size: 14px;
    line-height: 1.95;
    overflow-wrap: anywhere;
}

.puja-rich-content h1,
.puja-rich-content h2,
.puja-rich-content h3,
.puja-rich-content h4 {
    color: #393027;
    margin: 20px 0 10px;
    font-weight: 700;
}

.puja-rich-content p {
    margin-bottom: 15px;
}

.puja-rich-content ul,
.puja-rich-content ol {
    padding-left: 22px;
    margin-bottom: 18px;
}

.puja-rich-content li {
    padding-left: 5px;
    margin-bottom: 9px;
}

.puja-rich-content li::marker {
    color: #D3AE41;
}

.puja-rich-content img {
    max-width: 100%;
    height: auto;
    border-radius: 10px;
}

/* SIDEBAR */

.puja-content-sidebar {
    position: sticky;
    top: 85px;
}

.sidebar-booking-card {
    padding: 25px;
    background: linear-gradient(145deg, #fffaf0, #f8edda);
    border: 1px solid #ebd9b8;
    border-radius: 16px;
    box-shadow: 0 12px 35px rgba(90, 60, 25, .07);
}

.sidebar-eyebrow {
    color: #610233;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.sidebar-card-top h3 {
    
    color: #392d21;
    font-size: 22px;
    line-height: 1.35;
    margin: 12px 0;
}

.sidebar-card-top p {
    color: #837568;
    font-size: 12px;
    line-height: 1.8;
}

.sidebar-price {
    border-top: 1px solid #ead9bd;
    border-bottom: 1px solid #ead9bd;
    padding: 15px 0;
    margin: 17px 0;
}

.sidebar-price span {
    display: block;
    color: #8c806e;
    font-size: 11px;
    margin-bottom: 4px;
}

.sidebar-price strong {
    color: #610233;
    font-size: 27px;
}

.sidebar-assurance {
    margin-top: 14px;
    color: #8d816f;
    font-size: 10px;
    text-align: center;
}

.sidebar-assurance i {
    color: var(--puja-green);
    margin-right: 5px;
}

.sidebar-highlights-card {
    margin-top: 20px;
    padding: 22px;
    background: #fff;
    border: 1px solid #eee8df;
    border-radius: 14px;
}

.sidebar-highlights-card h4 {
    color: #610233;
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 17px;
}

.sidebar-highlight {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 13px;
    color: #71695f;
    font-size: 11px;
}

.sidebar-highlight:last-child {
    margin-bottom: 0;
}

.sidebar-highlight i {
    color: var(--puja-green);
}

/* TEMPLE */

.temple-information-card {
    display: flex;
    align-items: flex-start;
    gap: 18px;
    padding: 24px;
    background: #fffaf2;
    border: 1px solid #eee3d1;
    border-radius: 15px;
}

.temple-information-icon {
    width: 55px;
    height: 55px;
    flex: 0 0 55px;
    border-radius: 14px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f5e7ce;
    color: #610233;
    font-size: 23px;
}

.temple-information-content h3 {
    
    color: #392e23;
    font-size: 20px;
    margin: 0 0 9px;
}

.temple-location {
    color: #610233;
    font-size: 12px;
}

.temple-location i {
    margin-right: 5px;
}
.puja-content-block h2{
    color:#610233;
}

/* FAQ */

.puja-faq-list {
    border-top: 1px solid #eee7dd;
}

.puja-faq-item {
    border-bottom: 1px solid #eee7dd;
}

.puja-faq-question {
    width: 100%;
    padding: 19px 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    background: none;
    border: none;
    color: #41372d;
    text-align: left;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
}

.puja-faq-question i {
    color: #610233;
    transition: transform .25s;
}

.puja-faq-item.open .puja-faq-question i {
    transform: rotate(45deg);
}

.puja-faq-answer {
    display: grid;
    grid-template-rows: 0fr;
    transition: grid-template-rows .3s ease;
}

.puja-faq-answer > div {
    overflow: hidden;
    color: #766d62;
    font-size: 13px;
    line-height: 1.8;
}

.puja-faq-item.open .puja-faq-answer {
    grid-template-rows: 1fr;
}

.puja-faq-item.open .puja-faq-answer > div {
    padding-bottom: 18px;
}

/* RELATED PUJAS */

.related-pujas-section {
    padding: 65px 0;
    background: #fbf8f2;
    border-top: 1px solid #eee8dd;
}

.related-section-heading {
    margin-bottom: 30px;
}

.related-puja-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 24px;
}

.related-puja-card {
    display: block;
    text-decoration: none !important;
    background: #fff;
    border: 1px solid #eee6d9;
    border-radius: 15px;
    overflow: hidden;
    transition: .3s;
}

.related-puja-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(74, 51, 25, .1);
}

.related-puja-image {
    height: 210px;
    position: relative;
    overflow: hidden;
    background: #f2e8d9;
}

.related-puja-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s;
}

.related-puja-card:hover .related-puja-image img {
    transform: scale(1.06);
}

.related-image-placeholder {
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #b68b51;
    font-size: 40px;
}

.related-image-arrow {
    position: absolute;
    right: 14px;
    bottom: 14px;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #fff;
    color: #610233;
    transform: rotate(45deg);
}

.related-puja-body {
    padding: 19px;
}

.related-category {
    color: #b17a3e;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.related-puja-body h3 {
    color: #392f25;
    
    font-size: 18px;
    line-height: 1.4;
    margin: 9px 0;
}

.related-puja-body p {
    color: #898075;
    font-size: 11px;
    line-height: 1.7;
    margin-bottom: 15px;
}

.related-puja-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 13px;
    border-top: 1px solid #f0eae0;
    color: #610233;
    font-size: 12px;
    font-weight: 800;
}

/* PACKAGE MODAL */

.package-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(31, 24, 17, .68);
    backdrop-filter: blur(6px);
    opacity: 0;
    visibility: hidden;
    transition: .3s;
}

.package-modal-overlay.show {
    opacity: 1;
    visibility: visible;
}

.package-modal-dialog {
    width: 100%;
    max-width: 680px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 30px 100px rgba(0,0,0,.25);
    transform: translateY(25px) scale(.98);
    transition: .3s;
}

.package-modal-overlay.show .package-modal-dialog {
    transform: translateY(0) scale(1);
}

.package-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 15px;
    padding: 26px 28px 20px;
    background: linear-gradient(110deg, #FFF6E6, #FFF6E6);
    border-bottom: 1px solid #D3AE41;
}

.modal-eyebrow {
    display: block;
    color: #D3AE41;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1.5px;
    margin-bottom: 8px;
}

.package-modal-header h2 {
    color: #610233;
    
    font-size: 25px;
    font-weight: 700;
    margin: 0 0 7px;
}

.package-modal-header p {
    color: #8a7e70;
    font-size: 12px;
    margin: 0;
}

.package-modal-close {
    width: 36px;
    height: 36px;
    flex: 0 0 36px;
    display: flex;
    justify-content: center;
    align-items: center;
    border: 1px solid #eadcc6;
    border-radius: 50%;
    background: #fff;
    color: #725c43;
    cursor: pointer;
    transition: .2s;
}

.package-modal-close:hover {
    background: #610233;
    color: #fff;
    border-color: #610233;
}

.package-modal-puja-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 28px;
    background: #fff;
    border-bottom: 1px solid #f1ece4;
}

.modal-puja-icon {
    width: 39px;
    height: 39px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 11px;
    background: #FFF6E6;
    color: #610233;
    font-size: 17px;
}

.package-modal-puja-info span {
    display: block;
    color: #9a8c7b;
    font-size: 10px;
    margin-bottom: 4px;
}

.package-modal-puja-info strong {
    display: block;
    color: #42372b;
    font-size: 13px;
}

.package-modal-body {
    padding: 22px 28px;
    overflow-y: auto;
}

.package-selection-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.package-selection-heading h3 {
    color: #382f26;
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 4px;
}

.package-selection-heading span {
    color: #938879;
    font-size: 10px;
}

.package-selection-heading .package-select-hint {
    padding: 7px 10px;
    background: #FFF6E6;
    border-radius: 20px;
    color: #610233;
    font-weight: 700;
}

.package-options-list {
    display: flex;
    flex-direction: column;
    gap: 11px;
}

.package-option-card {
    position: relative;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 16px;
    border: 1px solid #ece5da;
    border-radius: 12px;
    background: #fff;
    cursor: pointer;
    transition: .25s;
}

.package-option-card:hover {
    border-color: #d5b47d;
    background: #fffdf9;
}

.package-option-card.selected {
    border-color: #610233;
    background: #fffaf2;
    box-shadow: 0 5px 18px rgba(168, 78, 32, .07);
}

.package-option-card input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.custom-radio-indicator {
    width: 21px;
    height: 21px;
    flex: 0 0 21px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1.5px solid #d5c9b7;
    border-radius: 50%;
    color: transparent;
    font-size: 9px;
    transition: .2s;
}

.package-option-card.selected .custom-radio-indicator {
    background: #610233;
    border-color: #610233;
    color: #fff;
}

.package-option-content {
    display: block;
    flex: 1;
    min-width: 0;
}

.package-option-top {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
}

.package-option-top strong {
    color: #3c3228;
    font-size: 13px;
    font-weight: 800;
}

.recommended-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 7px;
    border-radius: 20px;
    background: #f8e9c9;
    color: #946523;
    font-size: 8px;
    font-weight: 800;
    text-transform: uppercase;
}

.package-description {
    display: block;
    color: #8c8174;
    font-size: 10px;
    line-height: 1.6;
    margin-top: 6px;
}

.package-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 9px;
}

.package-meta span {
    color: #8d806f;
    font-size: 9px;
}

.package-meta i {
    color: #D3AE41;
    margin-right: 4px;
}

.package-option-price {
    text-align: right;
    flex: 0 0 auto;
}

.package-option-price small {
    display: block;
    color: #a19587;
    font-size: 9px;
    margin-bottom: 4px;
}

.package-option-price strong {
    color: #610233;
    font-size: 17px;
    font-weight: 800;
}

.package-selection-error {
    display: none;
    color: #b63e32;
    font-size: 11px;
    margin-top: 12px;
}

.package-selection-error.show {
    display: block;
}

.selected-package-summary {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 15px 17px;
    margin-top: 18px;
    background: #f8f4ed;
    border: 1px solid #eee4d4;
    border-radius: 11px;
}

.selected-summary-info span,
.selected-summary-price span {
    display: block;
    color: #918577;
    font-size: 9px;
    margin-bottom: 5px;
}

.selected-summary-info strong {
    display: block;
    color: #44382d;
    font-size: 12px;
}

.selected-summary-price {
    text-align: right;
}

.selected-summary-price strong {
    display: block;
    color: #610233;
    font-size: 20px;
    font-weight: 800;
}

.no-packages-message {
    padding: 40px 15px;
    text-align: center;
    color: #958779;
}

.no-packages-message i {
    font-size: 35px;
    color: #c4a16b;
    margin-bottom: 12px;
}

.no-packages-message h3 {
    color: #463b30;
    font-size: 17px;
}

.no-packages-message p {
    font-size: 12px;
}

.package-modal-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
    padding: 17px 28px;
    background: #fff;
    border-top: 1px solid #eee8df;
}

.modal-cancel-btn {
    min-height: 45px;
    padding: 0 19px;
    border: 1px solid #e5ddd1;
    border-radius: 9px;
    background: #fff;
    color: #776c5e;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.modal-continue-btn {
    min-height: 45px;
    min-width: 155px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 12px;
    padding: 0 20px;
    border: none;
    border-radius: 9px;
    background: linear-gradient(110deg, #610233, #610233);
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.modal-continue-btn:hover {
    box-shadow: 0 7px 17px rgba(120, 53, 20, .2);
}

.modal-continue-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* RESPONSIVE */

@media (max-width: 1199px) {
    .puja-hero-grid {
        gap: 30px;
    }

    .puja-gallery-main {
        height: 420px;
    }

    .puja-content-layout {
        gap: 30px;
    }
}

@media (max-width: 991px) {
    .puja-hero-grid {
        grid-template-columns: 1fr;
        gap: 30px;
    }

    .puja-gallery-main {
        height: 430px;
    }

    .puja-info-column {
        max-width: 100%;
    }

    .trust-strip-grid {
        grid-template-columns: repeat(2, 1fr);
    }


    .puja-content-sidebar {
        position: static;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .sidebar-highlights-card {
        margin-top: 0;
    }
}

@media (max-width: 767px) {
    :root {
        --puja-sticky-gap: 7px;
        --puja-nav-height: 50px;
    }

    .puja-detail-hero {
        padding: 25px 0 35px;
    }

    .puja-gallery-main {
        height: 340px;
    }

    .puja-info-top h1 {
        font-size: 31px;
    }

    .puja-quick-details {
        padding: 15px;
        gap: 16px 10px;
    }

    .quick-detail-item {
        gap: 8px;
    }

    .quick-detail-icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        font-size: 13px;
    }

    .trust-strip-grid {
        gap: 18px 12px;
    }

    .trust-item {
        align-items: flex-start;
        gap: 8px;
    }

    .trust-icon {
        width: 35px;
        height: 35px;
        flex-basis: 35px;
        font-size: 14px;
    }

    .trust-item strong {
        font-size: 10px;
    }

    .trust-item span {
        font-size: 9px;
        line-height: 1.5;
    }

    .puja-section-nav-inner {
        gap: 23px;
    }

    .puja-nav-link {
        font-size: 11px;
    }

    .puja-content-section,
    .related-pujas-section {
        padding: 42px 0;
    }

    .section-heading h2,
    .related-section-heading h2 {
        font-size: 25px;
    }

    .puja-content-sidebar {
        grid-template-columns: 1fr;
    }

    .related-puja-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .related-puja-image {
        height: 150px;
    }

    .related-puja-body {
        padding: 14px;
    }

    .related-puja-body h3 {
        font-size: 15px;
    }

    .package-modal-overlay {
        padding: 10px;
    }

    .package-modal-dialog {
        max-height: 94vh;
        border-radius: 15px;
    }

    .package-modal-header {
        padding: 20px 18px 16px;
    }

    .package-modal-header h2 {
        font-size: 21px;
    }

    .package-modal-puja-info {
        padding: 13px 18px;
    }

    .package-modal-body {
        padding: 18px;
    }

    .package-modal-footer {
        padding: 13px 18px;
    }
}

@media (max-width: 480px) {
    .puja-gallery-main {
        height: 270px;
    }

    .gallery-thumb {
        flex-basis: 62px;
        width: 62px;
        height: 53px;
    }

    .puja-quick-details {
        grid-template-columns: 1fr 1fr;
    }

    .booking-price-area {
        align-items: flex-start;
    }

    .secure-booking {
        font-size: 9px;
    }

    .related-puja-grid {
        grid-template-columns: 1fr;
    }

    .related-puja-image {
        height: 195px;
    }

    .package-option-card {
        gap: 9px;
        padding: 12px 10px;
    }

    .package-option-top strong {
        font-size: 11px;
    }

    .package-option-price strong {
        font-size: 14px;
    }

    .package-meta {
        gap: 7px;
    }

    .package-meta span {
        font-size: 8px;
    }

    .package-selection-heading {
        align-items: flex-start;
    }

    .package-selection-heading .package-select-hint {
        font-size: 9px;
    }

    .modal-continue-btn {
        min-width: 130px;
    }
}

/* ACCESSIBILITY: REDUCE MOTION */

@media (prefers-reduced-motion: reduce) {
    .puja-section-nav-inner {
        scroll-behavior: auto;
    }

    .puja-nav-link,
    .puja-nav-link::after {
        transition: none;
    }
}
/* PUJA COUNTDOWN */

.puja-countdown-section {
    margin-top: 22px;
    padding: 20px;
    background: linear-gradient(135deg, #fff8eb, #fff1d9);
    border: 1px solid #ecd8b5;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(107, 73, 31, .06);
}

.countdown-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
}

.countdown-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #610233;
    color: #fff;
    border-radius: 12px;
    font-size: 17px;
}

.countdown-heading h3 {
    color: #56351f;
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 4px;
}

.countdown-heading p {
    color: #927c63;
    font-size: 11px;
    margin: 0;
}

.puja-countdown-timer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 7px;
}

.countdown-box {
    flex: 1;
    min-width: 0;
    padding: 13px 5px;
    text-align: center;
    background: #fff;
    border: 1px solid #ead9bd;
    border-radius: 10px;
}

.countdown-box strong {
    display: block;
    color: #610233;
    font-size: 27px;
    font-weight: 800;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
}

.countdown-box span {
    display: block;
    color: #897967;
    font-size: 10px;
    font-weight: 700;
    margin-top: 5px;
    text-transform: uppercase;
}

.countdown-separator {
    color: #610233;
    font-size: 20px;
    font-weight: 800;
}

.countdown-footer {
    margin-top: 15px;
    padding-top: 12px;
    border-top: 1px solid #ead9bd;
    text-align: center;
    color: #92734d;
    font-size: 11px;
}

.countdown-footer i {
    margin-right: 5px;
}

.countdown-completed {
    text-align: center;
    padding: 16px;
    color: #38835c;
    background: #edf8f0;
    border: 1px solid #cce8d3;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 800;
}

@media(max-width: 480px) {
    .puja-countdown-section {
        padding: 15px 12px;
    }

    .countdown-box {
        padding: 11px 3px;
    }

    .countdown-box strong {
        font-size: 21px;
    }

    .countdown-box span {
        font-size: 8px;
    }

    .countdown-separator {
        font-size: 15px;
    }
}


/* =========================================================
   ALL SANATAN ONLINE PUJA DETAIL - RESPONSIVE DESIGN LAYER
   Keeps the existing gallery, countdown, FAQ and booking logic.
   ========================================================= */
:root {
    --puja-primary: #610233;
    --puja-primary-dark: #470022;
    --puja-gold: #D3AE41;
    --puja-gold-light: #FFF0C9;
    --puja-cream: #FFF6E6;
    --puja-background: #fffaf2;
    --puja-text: #33232a;
    --puja-muted: #75656a;
    --puja-border: #eadfcf;
    --puja-shadow: 0 8px 24px rgba(76, 29, 48, .08);
}

.puja-breadcrumb { background:#fffaf2; padding:11px 0; border-bottom:1px solid #eee3d5; }
.puja-breadcrumb-inner { gap:9px; font-size:12px; }
.puja-breadcrumb-inner a { color:#6d5360; }
.puja-breadcrumb-inner span { color:var(--puja-primary); font-weight:700; }
.puja-detail-hero { padding:22px 0 20px; background:linear-gradient(180deg,#fffaf2 0%,#fffdf9 100%); }
.puja-hero-grid { grid-template-columns:minmax(0,1fr) minmax(0,1.08fr); gap:26px; align-items:stretch; }
.puja-gallery-column { min-width:0; }
.puja-gallery-card { padding:7px; border-radius:17px; background:#fff; border:1px solid #e8d9c4; box-shadow:var(--puja-shadow); }
.puja-gallery-main { height:390px; border-radius:12px; background:#f4e8d7; }
.puja-gallery-slide img { object-fit:cover; }
.puja-gallery-thumbnails { padding:9px 2px 2px; gap:8px; }
.gallery-thumb { flex:0 0 76px; width:76px; height:59px; border-radius:8px; border:2px solid transparent; overflow:hidden; }
.gallery-thumb.active { border-color:var(--puja-gold); box-shadow:0 0 0 2px rgba(211,174,65,.16); }
.gallery-thumb img { width:100%; height:100%; object-fit:cover; }
.gallery-caption { margin:9px 3px 0; color:#806c58; font-size:11px; letter-spacing:.2px; }
.gallery-caption-line { background:var(--puja-gold); }
.gallery-video-play { position:absolute; z-index:5; left:50%; top:50%; transform:translate(-50%,-50%); display:flex; flex-direction:column; align-items:center; gap:9px; color:#fff; text-decoration:none!important; }
.gallery-video-play-icon { width:68px; height:68px; display:flex; align-items:center; justify-content:center; border-radius:50%; color:#fff; background:rgba(97,2,51,.88); border:3px solid rgba(255,255,255,.95); box-shadow:0 5px 24px rgba(0,0,0,.28); transition:transform .2s,background .2s; }
.gallery-video-play-icon i { margin-left:4px; font-size:23px; }
.gallery-video-play:hover { color:#fff; }
.gallery-video-play:hover .gallery-video-play-icon { transform:scale(1.08); background:var(--puja-gold); }
.gallery-video-play-text { padding:5px 12px; border-radius:20px; background:rgba(45,14,29,.78); font-size:11px; font-weight:700; letter-spacing:.2px; }
.puja-info-column { padding:23px 24px; border:1px solid #eadbc5; border-radius:17px; background:linear-gradient(145deg,#fffdf8,#fff5e5); box-shadow:var(--puja-shadow); }
.puja-category-label { display:inline-flex; align-items:center; gap:7px; padding:6px 12px; border-radius:20px; color:var(--puja-primary); background:#f8e9bd; font-size:10px; font-weight:800; letter-spacing:.45px; }
.puja-info-top h1 { margin:12px 0 5px; color:var(--puja-primary); font-family:Georgia,serif; font-size:clamp(25px,2.4vw,35px); line-height:1.17; font-weight:700; }
.puja-title-decoration { margin:8px 0 10px; color:var(--puja-gold); }
.puja-short-description { color:#5f5353; font-size:13px; line-height:1.65; margin:0 0 16px; }
.puja-quick-details { display:grid; grid-template-columns:1fr 1fr; gap:0 15px; padding:12px 0; border-top:1px solid #eadfcf; border-bottom:1px solid #eadfcf; }
.quick-detail-item { display:flex; align-items:flex-start; gap:9px; padding:8px 0; min-width:0; }
.quick-detail-icon { width:28px; height:28px; flex:0 0 28px; display:flex; align-items:center; justify-content:center; border-radius:8px; background:#f8edda; color:var(--puja-primary); }
.quick-detail-item > div:last-child { min-width:0; }
.quick-detail-label { display:block; margin-bottom:2px; color:#8a7776; font-size:10px; font-weight:600; }
.quick-detail-item strong { display:block; color:#38252e; font-size:12px; line-height:1.4; overflow-wrap:anywhere; }
.puja-seat-status { margin-top:14px; padding:12px 13px; border:1px solid #e9dfcf; border-radius:10px; background:#fff; }
.seat-status-top { display:flex; align-items:center; justify-content:space-between; gap:10px; color:#58444b; font-size:11px; }
.seat-status-top strong { color:#24734b; text-align:right; }
.seat-progress { height:7px; margin-top:9px; border-radius:20px; background:#eee7dd; overflow:hidden; }
.seat-progress span { display:block; height:100%; border-radius:20px; background:linear-gradient(90deg,#32834e,#70ad65); }
.seat-status-bottom { display:flex; justify-content:space-between; margin-top:6px; color:#8a7b78; font-size:10px; }
.puja-booking-card { margin-top:14px; padding:0; border:0; background:transparent; box-shadow:none; }
.participate-main-btn,.sidebar-participate-btn { min-height:46px; border:0; border-radius:9px; background:linear-gradient(135deg,#f0c65b,#d3a12e); color:#4a182a; font-size:14px; font-weight:800; box-shadow:0 4px 12px rgba(153,105,21,.18); transition:.2s; }
.participate-main-btn { width:100%; display:flex; align-items:center; justify-content:center; gap:12px; }
.participate-main-btn:hover,.sidebar-participate-btn:hover { background:var(--puja-primary); color:#fff; transform:translateY(-1px); }
.participate-main-btn:disabled,.sidebar-participate-btn:disabled { opacity:.55; cursor:not-allowed; transform:none; }
.booking-trust-note { margin-top:8px; text-align:center; color:#75676a; font-size:10px; }
.booking-trust-note i { color:#398458; margin-right:4px; }
.puja-trust-strip { padding:0 0 18px; background:#fffdf9; }
.trust-strip-grid { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); border:1px solid #eadfcf; border-radius:13px; background:#fff; box-shadow:0 4px 15px rgba(70,40,20,.04); }
.trust-item { display:flex; align-items:center; justify-content:center; gap:10px; padding:14px 10px; border-right:1px solid #e9dfd3; }
.trust-item:last-child { border-right:0; }
.trust-icon { color:#a47a25; font-size:23px; }
.trust-item strong { display:block; color:var(--puja-primary); font-size:15px; }
.trust-item span { display:block; color:#75676a; font-size:10px; margin-top:2px; }
.puja-section-navigation { z-index:40; background:rgba(255,250,242,.96); border-top:1px solid #eadfcf; border-bottom:1px solid #e7d9c8; box-shadow:0 4px 12px rgba(45,20,30,.05); }
.puja-section-nav-inner { display:flex; align-items:center; justify-content:space-around; gap:8px; overflow-x:auto; scrollbar-width:thin; }
.puja-nav-link { flex:0 0 auto; padding:14px 56px; color:#4c303b; font-size:12px; font-weight:700; border-radius:8px; white-space:nowrap; }
.puja-nav-link.active,.puja-nav-link:hover { color:#fff; background:var(--puja-primary); }
.puja-content-section { padding:25px 0 38px; background:#fffaf2; }
.puja-content-main { min-width:0; }
.puja-content-block { margin-bottom:18px; padding:22px; border:1px solid #eadfcf; border-radius:14px; background:#fff; box-shadow:0 4px 15px rgba(70,40,20,.035); scroll-margin-top:110px; }
.section-heading { margin-bottom:13px; }
.section-eyebrow { color:#a27a2c; font-size:10px; font-weight:800; letter-spacing:1px; }
.section-heading h2,.related-section-heading h2 { margin:5px 0 5px; color:var(--puja-primary); font-family:Georgia,serif; font-size:24px; font-weight:700; }
.section-heading p,.related-section-heading p { color:#75676a; font-size:12px; margin:0; }
.puja-rich-content { color:#50474a; font-size:13px; line-height:1.8; overflow-wrap:anywhere; }
.puja-rich-content h1,.puja-rich-content h2,.puja-rich-content h3,.puja-rich-content h4 { color:var(--puja-primary); margin:14px 0 8px; }
.puja-rich-content ul,.puja-rich-content ol { padding-left:22px; }
.puja-rich-content li { margin-bottom:5px; }
.puja-rich-content img { max-width:100%; height:auto; border-radius:9px; }
.temple-information-card { display:flex; gap:15px; padding:16px; border-radius:12px; background:#fff8eb; border:1px solid #eee0c7; }
.temple-information-icon { width:43px; height:43px; flex:0 0 43px; display:flex; align-items:center; justify-content:center; border-radius:11px; background:var(--puja-primary); color:#fff; font-size:18px; }
.temple-information-content h3 { margin:0 0 7px; color:var(--puja-primary); font-size:17px; }
.temple-information-content p { color:#64575a; font-size:12px; line-height:1.6; }
.puja-content-sidebar { display:grid; gap:14px; position:sticky; top:calc(var(--puja-header-height) + 85px); }
.sidebar-booking-card,.sidebar-highlights-card { padding:19px; border:1px solid #eadbc5; border-radius:14px; background:#fff; box-shadow:var(--puja-shadow); }
.sidebar-booking-card { background:linear-gradient(145deg,#fff9ed,#fff); }
.sidebar-eyebrow { color:#a17a2e; font-size:9px; font-weight:800; letter-spacing:1px; }
.sidebar-card-top h3 { color:var(--puja-primary); font-family:Georgia,serif; font-size:20px; line-height:1.25; margin:8px 0; }
.sidebar-card-top p { color:#76676b; font-size:11px; line-height:1.6; }
.sidebar-participate-btn { width:100%; margin-top:8px; padding:12px; }
.sidebar-assurance { margin-top:10px; color:#6f6264; text-align:center; font-size:10px; }
.sidebar-assurance i { color:#37865b; }
.sidebar-highlights-card h4 { color:var(--puja-primary); font-size:14px; margin:0 0 12px; }
.sidebar-highlight { display:flex; gap:8px; align-items:flex-start; margin:9px 0; color:#65575b; font-size:11px; }
.sidebar-highlight i { color:#39845a; margin-top:2px; }
.related-pujas-section { padding:35px 0 45px; background:#fffdf9; }
.related-section-heading { margin-bottom:17px; }
.related-puja-grid { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:17px; }
.related-puja-card { overflow:hidden; border:1px solid #eadfcf; border-radius:13px; background:#fff; box-shadow:0 5px 16px rgba(70,40,20,.05); text-decoration:none!important; transition:transform .2s,box-shadow .2s; }
.related-puja-card:hover { transform:translateY(-3px); box-shadow:0 10px 24px rgba(70,40,20,.1); }
.related-puja-image { height:175px; background:#f4eadb; }
.related-puja-image img { width:100%; height:100%; object-fit:cover; }
.related-puja-body { padding:14px; }
.related-category { color:#a17a2e; font-size:9px; font-weight:800; text-transform:uppercase; }
.related-puja-body h3 { color:var(--puja-primary); font-size:16px; margin:6px 0; }
.related-puja-body p { color:#75676a; font-size:11px; line-height:1.5; }
.related-puja-footer { color:var(--puja-primary); font-size:11px; font-weight:800; }
.package-modal-overlay { z-index:9999; background:rgba(30,12,22,.68); backdrop-filter:blur(4px); }
.package-modal-dialog { border:1px solid #e9d9bf; border-radius:17px; box-shadow:0 22px 70px rgba(0,0,0,.25); }
.package-modal-header { background:linear-gradient(135deg,#610233,#7c1748); }
.package-modal-header h2 { color:#fff; }
.package-modal-header p { color:rgba(255,255,255,.8); }
.package-option-card { border-color:#e9dfd1; border-radius:11px; }
.package-option-card.selected,.package-option-card.recommended-package { border-color:var(--puja-gold); background:#fff9e9; }
.package-option-price strong,.selected-summary-price strong { color:var(--puja-primary); }
.modal-continue-btn { background:linear-gradient(135deg,#f0c65b,#d3a12e); color:#4a182a; border-radius:8px; }
.modal-cancel-btn { border-radius:8px; }
.puja-faq-item { border:1px solid #eadfcf; border-radius:9px; overflow:hidden; margin-top:9px; }
.puja-faq-question { padding:13px 15px; color:var(--puja-primary); background:#fffaf2; }
.puja-faq-answer { background:#fff; }

@media (max-width: 991px) {
    .puja-hero-grid { grid-template-columns:1fr 1fr; gap:16px; }
    .puja-gallery-main { height:330px; }
    .puja-info-column { padding:18px; }
    .trust-item { justify-content:flex-start; }
    .trust-item strong { font-size:11px; }
    .trust-item span { font-size:9px; }
}
@media (max-width: 767px) {
    .puja-detail-hero { padding:14px 0 17px; }
    .puja-hero-grid { grid-template-columns:1fr; gap:14px; }
    .puja-gallery-main { height:clamp(230px,58vw,360px); }
    .puja-gallery-card { padding:6px; }
    .puja-info-column { padding:17px 15px; }
    .puja-info-top h1 { font-size:26px; }
    .puja-quick-details { gap:0 10px; }
    .trust-strip-grid { grid-template-columns:1fr 1fr; }
    .trust-item { padding:12px 10px; border-bottom:1px solid #e9dfd3; }
    .trust-item:nth-child(2) { border-right:0; }
    .trust-item:nth-child(3),.trust-item:nth-child(4) { border-bottom:0; }
    .puja-section-nav-inner { justify-content:flex-start; padding:0 4px; }
    .puja-nav-link { padding:12px 13px; font-size:11px; }
    .puja-content-section { padding:17px 0 28px; }
    .puja-content-sidebar { position:static; grid-template-columns:1fr 1fr; }
    .puja-content-block { padding:17px 14px; margin-bottom:13px; }
    .section-heading h2,.related-section-heading h2 { font-size:22px; }
    .related-puja-grid { grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
    .related-puja-image { height:145px; }
}
@media (max-width: 480px) {
    .puja-breadcrumb { padding:9px 0; }
    .puja-breadcrumb-inner { font-size:10px; gap:6px; }
    .puja-gallery-main { height:250px; }
    .gallery-thumb { flex-basis:59px; width:59px; height:49px; }
    .gallery-video-play-icon { width:56px; height:56px; }
    .gallery-video-play-icon i { font-size:19px; }
    .gallery-video-play-text { font-size:10px; }
    .puja-info-top h1 { font-size:23px; }
    .puja-quick-details { grid-template-columns:1fr 1fr; }
    .quick-detail-item strong { font-size:11px; }
    .seat-status-top { align-items:flex-start; flex-direction:column; }
    .seat-status-top strong { text-align:left; }
    .trust-item { gap:7px; padding:10px 7px; }
    .trust-icon { font-size:19px; }
    .trust-item strong { font-size:10px; }
    .trust-item span { font-size:8px; }
    .puja-content-sidebar { grid-template-columns:1fr; }
    .related-puja-grid { grid-template-columns:1fr; }
    .related-puja-image { height:190px; }
    .package-modal-overlay { padding:8px; }
    .package-modal-dialog { max-height:94vh; }
}


/* ==========================================================
   REFERENCE SCREEN DESIGN - ONLINE PUJA DETAIL
   Keeps the original gallery, countdown and FAQ behavior.
   ========================================================== */
.puja-reference-overview,
.puja-reference-package-section {
    padding: 12px 0 0;
    background: #fffaf2;
}
.puja-reference-overview-card,
.puja-reference-online-card,
.puja-reference-package-card {
    border: 1px solid #ead9b8;
    border-radius: 17px;
    background: linear-gradient(135deg, #fffdf8, #fff5e4);
    box-shadow: 0 5px 18px rgba(97, 2, 51, .07);
}
.puja-reference-overview-card {
    display: grid;
    grid-template-columns: minmax(0, 1.15fr) minmax(320px, .85fr);
    gap: 24px;
    align-items: center;
    padding: 20px 24px;
}
.puja-reference-kicker {
    display: inline-block;
    margin-bottom: 7px;
    color: #a58b68;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.15px;
}
.puja-reference-overview-copy h2,
.puja-reference-online-copy h2,
.puja-reference-package-heading h2 {
    margin: 0 0 8px;
    color: #610233;
    font-family: Georgia, 'Times New Roman', serif;
    font-size: clamp(21px, 2vw, 27px);
    font-weight: 700;
}
.puja-reference-overview-copy p,
.puja-reference-online-copy p,
.puja-reference-package-heading p {
    margin: 0;
    color: #594b43;
    font-size: 13px;
    line-height: 1.7;
}
.puja-reference-benefits {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
}
.puja-reference-benefit {
    min-height: 104px;
    padding: 12px 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    border: 1px solid #ead9bd;
    border-radius: 12px;
    background: rgba(255,255,255,.65);
}
.puja-reference-benefit-icon {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    margin-bottom: 7px;
    border-radius: 50%;
    color: #610233;
    background: #fff0d4;
    font-size: 19px;
}
.puja-reference-benefit strong {
    color: #610233;
    font-size: 11px;
    line-height: 1.3;
}
.puja-reference-benefit small {
    margin-top: 3px;
    color: #76685c;
    font-size: 9px;
}
.puja-reference-online-card {
    margin-top: 15px;
    padding: 18px 24px;
    display: grid;
    grid-template-columns: minmax(190px, .7fr) minmax(0, 1.3fr);
    align-items: center;
    gap: 24px;
    overflow: hidden;
    background: linear-gradient(110deg, #fff8e9, #fff2d9);
}
.puja-reference-online-art {
    min-height: 145px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
}
.puja-reference-device-screen {
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #fff4dc;
    background: linear-gradient(145deg, #610233, #a34c27);
    border: 5px solid #3f2630;
    border-radius: 8px;
}
.puja-reference-device-screen i { font-size: 32px; }
.puja-reference-device-screen span {
    padding: 3px 8px;
    border-radius: 20px;
    color: #fff;
    background: #c52d32;
    font-size: 9px;
    font-weight: 800;
}
.puja-reference-laptop { width: 190px; height: 112px; }
.puja-reference-laptop-base {
    height: 7px;
    margin: 0 -12px;
    border-radius: 0 0 12px 12px;
    background: #8c8174;
}
.puja-reference-mobile {
    position: absolute;
    right: 5%;
    bottom: 0;
    width: 55px;
    height: 91px;
    padding: 4px;
    border: 3px solid #4d3940;
    border-radius: 11px;
    background: #fff;
}
.puja-reference-mobile .puja-reference-device-screen { border-width: 2px; border-radius: 6px; }
.puja-reference-mobile .puja-reference-device-screen i { font-size: 23px; }
.puja-reference-diya {
    position: absolute;
    left: 5%;
    bottom: 2px;
    color: #b57a1d;
    font-size: 27px;
}
.puja-reference-online-copy h2 i {
    margin-right: 7px;
    font-size: 22px;
}
.puja-reference-online-points {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
    margin-top: 13px;
}
.puja-reference-online-points span {
    flex: 1 1 145px;
    min-height: 39px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 8px 10px;
    border: 1px solid #e4cda5;
    border-radius: 9px;
    color: #610233;
    background: rgba(255,255,255,.7);
    font-size: 11px;
    font-weight: 700;
}
.puja-reference-online-points i { color: #a58b68; font-size: 15px; }
.puja-reference-package-section { padding-top: 15px; }
.puja-reference-package-card { padding: 19px 22px; }
.puja-reference-package-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    margin-bottom: 17px;
}
.puja-reference-package-icon {
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    display: grid;
    place-items: center;
    color: #fff;
    background: #610233;
    border-radius: 50%;
    font-size: 19px;
}
.puja-reference-package-heading h2 { margin-bottom: 3px; font-size: 22px; }
.puja-reference-package-heading p { font-size: 11px; }
.puja-reference-guide {
    margin-left: auto;
    padding: 8px 12px;
    border: 1px solid #e6d3b3;
    border-radius: 20px;
    color: #610233;
    background: #fffaf1;
    font-size: 10px;
    font-weight: 700;
}
.puja-reference-package-options {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}
.puja-reference-package-option {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 15px;
    text-align: left;
    border: 1px solid #e6d8c4;
    border-radius: 12px;
    color: #610233;
    background: #fffdf9;
    cursor: pointer;
    transition: .2s ease;
}
.puja-reference-package-option:hover,
.puja-reference-package-option.is-recommended {
    border-color: #d3ae41;
    background: #fff5d9;
}
.puja-reference-package-option:disabled { opacity: .5; cursor: not-allowed; }
.puja-reference-package-radio {
    width: 17px;
    height: 17px;
    flex: 0 0 17px;
    border: 1.5px solid #c9bda9;
    border-radius: 50%;
    background: #fff;
}
.puja-reference-package-option.is-recommended .puja-reference-package-radio {
    border: 5px solid #610233;
}
.puja-reference-package-option-icon { font-size: 22px; }
.puja-reference-package-option-copy {
    min-width: 0;
    display: flex;
    flex: 1;
    flex-direction: column;
}
.puja-reference-package-option-copy strong { font-size: 13px; }
.puja-reference-package-option-copy small { margin-top: 3px; color: #796b5d; font-size: 10px; }
.puja-reference-package-option-copy em {
    width: fit-content;
    margin-top: 4px;
    padding: 2px 6px;
    border-radius: 8px;
    color: #77500b;
    background: #f7e6b9;
    font-size: 9px;
    font-style: normal;
    font-weight: 700;
}
.puja-reference-package-price { white-space: nowrap; font-size: 16px; }
.puja-reference-no-package { grid-column: 1 / -1; color: #796b5d; }
.puja-reference-package-bottom {
    margin-top: 17px;
    padding: 12px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    border: 1px solid #ead7a9;
    border-radius: 10px;
    background: #fff2ce;
}
.puja-reference-package-bottom > div {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
}
.puja-reference-package-bottom span {
    color: #5d4a38;
    font-size: 10px;
}
.puja-reference-package-bottom span i { margin-right: 5px; color: #8e6822; }
.puja-reference-book-btn {
    flex: 0 0 auto;
    padding: 10px 19px;
    border: 0;
    border-radius: 8px;
    color: #610233;
    background: linear-gradient(135deg, #e9c45c, #d3ae41);
    box-shadow: 0 3px 8px rgba(97,2,51,.13);
    font-size: 12px;
    font-weight: 800;
}
.puja-reference-book-btn:disabled,
.puja-reference-guide:disabled { opacity: .55; cursor: not-allowed; }
.puja-reference-service-strip {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    margin: 14px 0 20px;
    padding: 13px 0;
    border-top: 1px solid #e7d8c2;
    border-bottom: 1px solid #e7d8c2;
}
.puja-reference-service-strip > div {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 5px 10px;
    border-right: 1px solid #e0d2bf;
}
.puja-reference-service-strip > div:last-child { border-right: 0; }
.puja-reference-service-strip > div > i { color: #610233; font-size: 24px; }
.puja-reference-service-strip span { display: flex; flex-direction: column; }
.puja-reference-service-strip strong { color: #610233; font-size: 11px; }
.puja-reference-service-strip small { color: #76685c; font-size: 9px; }
.gallery-video-play {
    position: absolute;
    z-index: 5;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    color: #fff !important;
    text-decoration: none !important;
}
.gallery-video-play-icon {
    width: 58px;
    height: 58px;
    display: grid;
    place-items: center;
    border: 2px solid rgba(255,255,255,.9);
    border-radius: 50%;
    color: #fff;
    background: rgba(97,2,51,.78);
    box-shadow: 0 4px 18px rgba(0,0,0,.28);
    font-size: 21px;
    transition: .2s ease;
}
.gallery-video-play:hover .gallery-video-play-icon {
    transform: scale(1.08);
    background: #d3ae41;
    color: #610233;
}
.gallery-video-play-text {
    padding: 4px 9px;
    border-radius: 20px;
    background: rgba(40,15,25,.72);
    font-size: 9px;
    font-weight: 700;
}
@media (max-width: 767px) {
    .puja-reference-overview-card,
    .puja-reference-online-card { grid-template-columns: 1fr; padding: 17px; gap: 15px; }
    .puja-reference-benefits { grid-template-columns: repeat(3, minmax(0,1fr)); }
    .puja-reference-benefit { min-height: 90px; padding: 9px 5px; }
    .puja-reference-benefit-icon { width: 34px; height: 34px; font-size: 16px; }
    .puja-reference-benefit strong { font-size: 9px; }
    .puja-reference-benefit small { font-size: 8px; }
    .puja-reference-online-art { min-height: 125px; }
    .puja-reference-package-heading { flex-wrap: wrap; }
    .puja-reference-guide { margin-left: 56px; }
    .puja-reference-package-options { grid-template-columns: 1fr; }
    .puja-reference-package-card { padding: 15px; }
    .puja-reference-package-bottom { align-items: stretch; flex-direction: column; }
    .puja-reference-book-btn { width: 100%; }
    .puja-reference-service-strip { grid-template-columns: repeat(2,minmax(0,1fr)); row-gap: 12px; }
    .puja-reference-service-strip > div:nth-child(2) { border-right: 0; }
    .puja-reference-service-strip > div { justify-content: flex-start; }
}
@media (max-width: 420px) {
    .puja-reference-benefits { gap: 5px; }
    .puja-reference-benefit strong { font-size: 8px; }
    .puja-reference-online-points { display: grid; grid-template-columns: 1fr; }
    .puja-reference-package-heading h2 { font-size: 19px; }
    .puja-reference-package-option { gap: 8px; padding: 11px 9px; }
    .puja-reference-package-price { font-size: 14px; }
    .puja-reference-service-strip > div { gap: 7px; padding: 4px 6px; }
    .puja-reference-service-strip > div > i { font-size: 19px; }
    .puja-reference-service-strip strong { font-size: 9px; }
}


/* ==========================================================
   FINAL PACKAGE DESIGN - SCREENSHOT MATCH
   Dynamic package data; existing checkout modal is retained.
   ========================================================== */
.puja-reference-package-section {
    padding: 15px 0 0;
    background: #fffaf2;
}
.puja-reference-package-card {
    padding: 18px 16px 13px;
    border: 1px solid #ead9b8;
    border-radius: 17px;
    background: linear-gradient(135deg, #fffdf8, #fffaf1);
    box-shadow: 0 5px 18px rgba(97, 2, 51, .07);
}
.puja-reference-package-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 0 0 15px;
}
.puja-reference-package-icon {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    color: #fff;
    background: #610233;
    font-size: 18px;
}
.puja-reference-package-title-wrap { min-width: 0; }
.puja-reference-package-heading h2 {
    margin: 0 0 3px;
    color: #610233;
    font-family: Georgia, 'Times New Roman', serif;
    font-size: 21px;
    font-weight: 700;
}
.puja-reference-package-heading p {
    margin: 0;
    color: #51463e;
    font-size: 11px;
    line-height: 1.5;
}
.puja-reference-guide {
    margin-left: auto;
    padding: 7px 11px;
    flex: 0 0 auto;
    border: 1px solid #ead9bd;
    border-radius: 20px;
    color: #610233;
    background: #fffaf1;
    font-size: 10px;
    font-weight: 700;
}
.puja-reference-guide i { margin-right: 4px; color: #a58b68; }
.puja-reference-package-options {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    padding: 0 12px;
}
.puja-reference-package-option {
    width: 100%;
    min-width: 0;
    min-height: 73px;
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 13px;
    text-align: left;
    border: 1px solid #e6d8c4;
    border-radius: 11px;
    color: #610233;
    background: #fffdf9;
    cursor: pointer;
    transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
}
.puja-reference-package-option:hover {
    border-color: #d3ae41;
    background: #fff8e9;
}
.puja-reference-package-option.is-selected {
    border: 1.5px solid #c69b45;
    background: linear-gradient(110deg, #fff8e7, #ffefc5);
    box-shadow: inset 0 0 0 1px rgba(211,174,65,.12);
}
.puja-reference-package-option:disabled {
    opacity: .52;
    cursor: not-allowed;
}
.puja-reference-package-radio {
    width: 18px;
    height: 18px;
    flex: 0 0 18px;
    display: grid;
    place-items: center;
    border: 1.5px solid #c9bda9;
    border-radius: 50%;
    color: transparent;
    background: #fff;
    font-size: 9px;
}
.puja-reference-package-option.is-selected .puja-reference-package-radio {
    border-color: #610233;
    color: #fff;
    background: #610233;
}
.puja-reference-package-option-icon {
    flex: 0 0 27px;
    color: #610233;
    text-align: center;
    font-size: 22px;
}
.puja-reference-package-option-copy {
    min-width: 0;
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    align-items: flex-start;
}
.puja-reference-package-option-copy strong {
    color: #610233;
    font-size: 13px;
    font-weight: 800;
    line-height: 1.3;
}
.puja-reference-package-option-copy small {
    margin-top: 2px;
    color: #54483e;
    font-size: 10px;
    line-height: 1.35;
}
.puja-reference-package-option-copy em {
    margin-top: 3px;
    color: #8c651c;
    font-size: 9px;
    font-style: normal;
    font-weight: 700;
}
.puja-reference-package-option-copy em i { margin-right: 3px; }
.puja-reference-package-option-copy .package-unavailable-note { color: #b42318; }
.puja-reference-package-price {
    flex: 0 0 auto;
    color: #610233;
    font-size: 15px;
    font-weight: 800;
    white-space: nowrap;
}
.puja-reference-total-bar {
    min-height: 61px;
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto auto;
    align-items: center;
    gap: 20px;
    margin-top: 16px;
    padding: 9px 12px;
    border: 1px solid #e8d49e;
    border-radius: 10px;
    background: linear-gradient(90deg, #fff2ce, #fff8e7);
}
.puja-reference-total-description {
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.puja-reference-total-icon {
    width: 37px;
    height: 37px;
    flex: 0 0 37px;
    display: grid;
    place-items: center;
    color: #a5781e;
    font-size: 23px;
}
.puja-reference-total-description > span:last-child {
    min-width: 0;
    display: flex;
    flex-direction: column;
}
.puja-reference-total-description strong {
    color: #610233;
    font-size: 14px;
    line-height: 1.3;
}
.puja-reference-total-description small {
    overflow: hidden;
    color: #51463e;
    font-size: 10px;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.puja-reference-total-amount {
    min-width: 155px;
    padding: 0 18px;
    border-left: 1px solid #c9ad72;
    color: #610233;
    font-size: 21px;
    font-weight: 800;
    text-align: center;
    white-space: nowrap;
}
.puja-reference-book-btn {
    min-width: 175px;
    padding: 10px 16px;
    border: 1px solid #d1a33c;
    border-radius: 9px;
    color: #610233;
    background: linear-gradient(135deg, #f4d16e, #d3ae41);
    box-shadow: 0 3px 8px rgba(97,2,51,.13);
    font-size: 12px;
    font-weight: 800;
    white-space: nowrap;
}
.puja-reference-book-btn:hover:not(:disabled) {
    background: #610233;
    border-color: #610233;
    color: #fff;
}
.puja-reference-book-btn:disabled,
.puja-reference-guide:disabled {
    opacity: .55;
    cursor: not-allowed;
}
.puja-reference-booking-notes {
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 8px;
    padding: 9px 4px 0;
    color: #51463e;
    font-size: 9px;
}
.puja-reference-booking-notes i {
    margin-right: 3px;
    color: #610233;
}
.puja-reference-booking-notes .note-separator { color: #b7a58b; }
.puja-reference-no-package {
    min-height: 120px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 7px;
    color: #76685c;
    text-align: center;
}
.puja-reference-no-package > i { color: #a58b68; font-size: 27px; }
.puja-reference-no-package strong { color: #610233; font-size: 15px; }
.puja-reference-no-package span { font-size: 11px; }
.puja-reference-service-strip {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    margin: 14px 0 20px;
    padding: 13px 0;
    border-top: 1px solid #e7d8c2;
    border-bottom: 1px solid #e7d8c2;
}
.puja-reference-service-strip > div {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 5px 10px;
    border-right: 1px solid #e0d2bf;
}
.puja-reference-service-strip > div:last-child { border-right: 0; }
.puja-reference-service-strip > div > i { color: #610233; font-size: 24px; }
.puja-reference-service-strip span { display: flex; flex-direction: column; }
.puja-reference-service-strip strong { color: #610233; font-size: 11px; }
.puja-reference-service-strip small { color: #76685c; font-size: 9px; }

@media (max-width: 767px) {
    .puja-reference-package-card { padding: 15px 12px 12px; }
    .puja-reference-package-heading { align-items: flex-start; flex-wrap: wrap; }
    .puja-reference-package-heading h2 { font-size: 19px; }
    .puja-reference-package-heading p { font-size: 10px; }
    .puja-reference-guide { margin-left: 52px; }
    .puja-reference-package-options { grid-template-columns: 1fr; padding: 0; gap: 9px; }
    .puja-reference-package-option { min-height: 68px; }
    .puja-reference-total-bar {
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 9px;
        padding: 10px;
    }
    .puja-reference-total-amount {
        min-width: 0;
        padding: 0 0 0 10px;
        border-left: 1px solid #c9ad72;
        font-size: 17px;
    }
    .puja-reference-book-btn { grid-column: 1 / -1; width: 100%; }
    .puja-reference-booking-notes { justify-content: flex-start; line-height: 1.6; }
    .puja-reference-service-strip { grid-template-columns: repeat(2,minmax(0,1fr)); row-gap: 12px; }
    .puja-reference-service-strip > div { justify-content: flex-start; }
    .puja-reference-service-strip > div:nth-child(2) { border-right: 0; }
}
@media (max-width: 420px) {
    .puja-reference-package-heading { gap: 9px; }
    .puja-reference-package-icon { width: 35px; height: 35px; flex-basis: 35px; font-size: 16px; }
    .puja-reference-guide { margin-left: 44px; }
    .puja-reference-package-option { gap: 8px; padding: 9px; }
    .puja-reference-package-option-icon { flex-basis: 22px; font-size: 19px; }
    .puja-reference-package-option-copy strong { font-size: 12px; }
    .puja-reference-package-price { font-size: 13px; }
    .puja-reference-total-description strong { font-size: 12px; }
    .puja-reference-total-description small { max-width: 170px; font-size: 9px; }
    .puja-reference-service-strip > div { gap: 7px; padding: 4px 6px; }
    .puja-reference-service-strip > div > i { font-size: 19px; }
    .puja-reference-service-strip strong { font-size: 9px; }
}


/* ==========================================================
   PUJA DETAILS PANEL - SCREENSHOT MATCHED DESIGN
   ========================================================== */
.puja-info-column .puja-details-reference-card {
    position: relative;
    display: block;
    isolation: isolate;
    overflow: hidden;
    margin: 16px 0 0;
    padding: 17px 19px 15px;
    border: 1px solid #ead8b7;
    border-radius: 15px;
    background: linear-gradient(135deg, #fffdf8 0%, #fff6e7 100%);
    box-shadow: 0 5px 16px rgba(97, 2, 51, .055);
}
.puja-details-card-decoration {
    position: absolute;
    z-index: -1;
    top: 5px;
    right: 13px;
    color: rgba(211, 174, 65, .23);
    font-size: 54px;
    transform: rotate(8deg);
    pointer-events: none;
}
.puja-details-card-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eadfcf;
}
.puja-details-heading-icon {
    width: 34px;
    height: 34px;
    flex: 0 0 34px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    color: #fff;
    background: #610233;
    font-size: 15px;
}
.puja-details-eyebrow {
    display: block;
    margin-bottom: 2px;
    color: #a58b68;
    font-size: 8px;
    font-weight: 800;
    letter-spacing: 1.2px;
}
.puja-details-card-heading h2 {
    margin: 0;
    color: #610233;
    font-family: Georgia, 'Times New Roman', serif;
    font-size: 18px;
    line-height: 1.2;
    font-weight: 700;
}
.puja-info-column .puja-details-list {
    display: flex;
    flex-direction: column;
    gap: 0;
}
.puja-info-column .puja-details-list .quick-detail-item {
    display: grid;
    grid-template-columns: 25px minmax(72px, 94px) 10px minmax(0, 1fr);
    align-items: center;
    gap: 8px;
    min-width: 0;
    padding: 7px 0;
    border-bottom: 1px dashed #e9dcc8;
}
.puja-info-column .puja-details-list .quick-detail-item:last-child {
    border-bottom: 0;
    padding-bottom: 1px;
}
.puja-info-column .puja-details-list .quick-detail-icon {
    width: 25px;
    height: 25px;
    flex: none;
    display: grid;
    place-items: center;
    border-radius: 7px;
    color: #610233;
    background: #f8ecd5;
    font-size: 12px;
}
.puja-info-column .puja-details-list .quick-detail-label {
    display: block;
    margin: 0;
    color: #5b3546;
    font-size: 11px;
    line-height: 1.35;
    font-weight: 700;
}
.puja-info-column .puja-details-list .quick-detail-separator {
    color: #a58b68;
    font-size: 12px;
    font-weight: 700;
    text-align: center;
}
.puja-info-column .puja-details-list .quick-detail-item strong {
    display: block;
    min-width: 0;
    color: #292127;
    font-size: 11px;
    line-height: 1.45;
    font-weight: 600;
    overflow-wrap: anywhere;
}
@media (max-width: 575px) {
    .puja-info-column .puja-details-reference-card {
        margin-top: 13px;
        padding: 14px 13px 12px;
        border-radius: 12px;
    }
    .puja-details-card-decoration { right: 9px; font-size: 42px; }
    .puja-details-card-heading { margin-bottom: 8px; padding-bottom: 8px; }
    .puja-details-card-heading h2 { font-size: 16px; }
    .puja-info-column .puja-details-list .quick-detail-item {
        grid-template-columns: 24px minmax(65px, 82px) 8px minmax(0, 1fr);
        gap: 6px;
        padding: 7px 0;
    }
    .puja-info-column .puja-details-list .quick-detail-label,
    .puja-info-column .puja-details-list .quick-detail-item strong {
        font-size: 10px;
    }
}



/* =========================================================
   PUJA CONTENT TABS
   Panels are switched by the navigation; no page scrolling.
========================================================= */
.puja-tab-panel {
    display: none !important;
}

.puja-tab-panel.active {
    display: block !important;
    animation: pujaTabFadeIn .22s ease both;
}

@keyframes pujaTabFadeIn {
    from {
        opacity: 0;
        transform: translateY(5px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.puja-nav-link {
    cursor: pointer;
}

.puja-nav-link.active {
    color: #fff !important;
}

.puja-nav-link.active::after {
    width: 100% !important;
}

.puja-content-block.puja-tab-panel {
    padding-bottom: 0;
    margin-bottom: 0;
    border-bottom: 0;
}



/* =========================================================
   FINAL OVERRIDES: REFERENCE COUNTDOWN + CLICKABLE CONTENT TABS
========================================================= */
.puja-countdown-section {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
    width: 100%;
    margin-top: 22px;
    padding: 16px 22px;
    color: #fff6e6;
    background: linear-gradient(105deg, #76002f 0%, #610233 48%, #43001f 100%);
    border: 3px solid #d3ae41;
    border-radius: 23px;
    box-shadow: 0 7px 22px rgba(70, 0, 35, .18), inset 0 0 0 2px rgba(255, 226, 145, .12);
    position: relative;
    overflow: hidden;
}

.puja-countdown-section::before,
.puja-countdown-section::after {
    content: "";
    position: absolute;
    top: 50%;
    width: 23px;
    height: 56px;
    border: 1px solid rgba(211, 174, 65, .7);
    transform: translateY(-50%);
    opacity: .65;
    pointer-events: none;
}
.puja-countdown-section::before { left: -13px; border-radius: 0 22px 22px 0; }
.puja-countdown-section::after { right: -13px; border-radius: 22px 0 0 22px; }

.puja-countdown-main {
    display: flex;
    align-items: center;
    flex: 1 1 auto;
    min-width: 0;
    gap: clamp(18px, 3vw, 42px);
}

.countdown-heading {
    display: flex;
    align-items: center;
    flex: 0 1 38%;
    min-width: 220px;
    gap: 16px;
    margin: 0;
}

.countdown-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 72px;
    width: 72px;
    height: 72px;
    color: #f4ce55;
    background: transparent;
    border: 3px solid #d3ae41;
    border-radius: 22px;
    outline: 1px solid rgba(211,174,65,.6);
    outline-offset: 4px;
    font-size: 29px;
}

.countdown-heading h3 {
    margin: 0 0 7px;
    color: #fff4dc;
    font-family: Georgia, serif;
    font-size: clamp(19px, 1.8vw, 29px);
    font-weight: 800;
    line-height: 1.15;
}
.countdown-heading p {
    margin: 0;
    color: rgba(255, 246, 230, .88);
    font-size: 12px;
    line-height: 1.45;
}

.puja-countdown-timer {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 1 1 auto;
    min-width: 0;
    gap: clamp(5px, .8vw, 13px);
}

.countdown-box {
    display: flex;
    flex: 1 1 0;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-width: 66px;
    max-width: 90px;
    min-height: 70px;
    padding: 9px 7px;
    background: #fff4df;
    border: 1px solid #e6c77d;
    border-radius: 15px;
    box-shadow: 0 3px 8px rgba(35, 0, 16, .16);
}
.countdown-box strong {
    display: block;
    color: #610233;
    font-size: 22px;
    font-weight: 900;
    line-height: 1;
    font-variant-numeric: tabular-nums;
}
.countdown-box span {
    display: block;
    margin-top: 8px;
    color: #4d1a2d;
    font-size: 10px;
    font-weight: 900;
    text-transform: uppercase;
}
.countdown-separator {
    flex: 0 0 auto;
    color: #f0ce65;
    font-size: clamp(23px, 2.3vw, 38px);
    font-weight: 900;
}

.countdown-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 auto;
    gap: 12px;
    min-width: 170px;
    margin: 0;
    padding: 8px 0 8px 22px;
    border-top: 0;
    border-left: 2px solid rgba(211,174,65,.85);
    color: #fff4df;
    font-size: 15px;
    font-weight: 700;
    line-height: 1.5;
    text-align: left;
}
.countdown-date-icon {
    color: #f0ca4f;
    font-size: 32px;
}
.countdown-completed {
    width: 100%;
    color: #610233;
    background: #fff4df;
    border-color: #d3ae41;
}

/* Tab panels: only the selected content is visible. */
.puja-tab-panel { display: none !important; }
.puja-tab-panel.active {
    display: block !important;
    animation: pujaTabFadeIn .22s ease both;
}
.puja-nav-link { cursor: pointer; }
.puja-nav-link.active {
    color: #fff !important;
    background: #610233 !important;
}
.puja-nav-link.active::after { width: 100% !important; }

@media (max-width: 991px) {
    .puja-countdown-section { gap: 14px; padding: 15px; }
    .puja-countdown-main { gap: 14px; }
    .countdown-heading { min-width: 185px; gap: 12px; }
    .countdown-icon { flex-basis: 56px; width: 56px; height: 56px; font-size: 23px; }
    .countdown-footer { min-width: 135px; padding-left: 14px; font-size: 12px; }
    .countdown-date-icon { font-size: 26px; }
    .countdown-box { min-width: 52px; min-height: 75px; }
}

@media (max-width: 767px) {
    .puja-countdown-section {
        flex-direction: column;
        align-items: stretch;
        gap: 13px;
        padding: 16px 13px;
        border-radius: 17px;
    }
    .puja-countdown-main {
        flex-direction: column;
        align-items: stretch;
        gap: 15px;
    }
    .countdown-heading { flex: 0 0 auto; min-width: 0; }
    .countdown-icon { flex-basis: 52px; width: 52px; height: 52px; border-radius: 16px; font-size: 22px; }
    .countdown-heading h3 { font-size: 21px; }
    .countdown-heading p { font-size: 11px; }
    .puja-countdown-timer { width: 100%; gap: 5px; }
    .countdown-box { min-width: 0; min-height: 69px; padding: 9px 3px; border-radius: 10px; }
    .countdown-box strong { font-size: clamp(21px, 6vw, 30px); }
    .countdown-box span { margin-top: 6px; font-size: 8px; }
    .countdown-separator { font-size: 20px; }
    .countdown-footer {
        justify-content: flex-start;
        min-width: 0;
        padding: 11px 0 0;
        border-left: 0;
        border-top: 1px solid rgba(211,174,65,.65);
        font-size: 12px;
    }
    .countdown-date-icon { font-size: 23px; }
    .puja-nav-link { padding: 10px 13px; }
}

@media (max-width: 380px) {
    .puja-countdown-section { padding: 13px 9px; }
    .countdown-box strong { font-size: 20px; }
    .countdown-box span { font-size: 7px; }
    .countdown-separator { font-size: 16px; }
}

</style>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================================================
       1. PUJA COUNTDOWN
    ========================================================= */

    const countdownElement = document.getElementById('pujaCountdown');

    if (countdownElement) {

        const targetDate = new Date(
            countdownElement.dataset.date
        ).getTime();

        let countdownInterval = null;

        function updatePujaCountdown() {

            const now = Date.now();
            const distance = targetDate - now;

            if (distance <= 0) {

                if (countdownInterval) {
                    clearInterval(countdownInterval);
                }

                countdownElement.innerHTML = `
                    <div class="countdown-completed">
                        <i class="fa fa-check-circle"></i>
                        Puja Has Started!
                    </div>
                `;

                return;
            }

            const days = Math.floor(
                distance / (1000 * 60 * 60 * 24)
            );

            const hours = Math.floor(
                (distance % (1000 * 60 * 60 * 24)) /
                (1000 * 60 * 60)
            );

            const minutes = Math.floor(
                (distance % (1000 * 60 * 60)) /
                (1000 * 60)
            );

            const seconds = Math.floor(
                (distance % (1000 * 60)) / 1000
            );

            const daysElement = document.getElementById('countdownDays');
            const hoursElement = document.getElementById('countdownHours');
            const minutesElement = document.getElementById('countdownMinutes');
            const secondsElement = document.getElementById('countdownSeconds');

            if (daysElement) {
                daysElement.textContent = String(days).padStart(2, '0');
            }

            if (hoursElement) {
                hoursElement.textContent = String(hours).padStart(2, '0');
            }

            if (minutesElement) {
                minutesElement.textContent = String(minutes).padStart(2, '0');
            }

            if (secondsElement) {
                secondsElement.textContent = String(seconds).padStart(2, '0');
            }
        }

        updatePujaCountdown();

        if (targetDate > Date.now()) {
            countdownInterval = setInterval(
                updatePujaCountdown,
                1000
            );
        }
    }


    /* =========================================================
       2. HEADER OFFSET
    ========================================================= */

    const navigation = document.getElementById(
        'pujaSectionNavigation'
    );

    function updateHeaderOffset() {

        const headerSelectors = [
            '#header',
            '#site-header',
            '.site-header',
            '.main-header',
            '.header-area',
            '.main-navbar',
            '.navbar',
            'header'
        ];

        let header = null;

        for (const selector of headerSelectors) {

            const elements = document.querySelectorAll(selector);

            for (const element of elements) {

                if (
                    element === navigation ||
                    navigation?.contains(element)
                ) {
                    continue;
                }

                const style = window.getComputedStyle(element);

                if (
                    style.position === 'fixed' ||
                    style.position === 'sticky'
                ) {
                    header = element;
                    break;
                }
            }

            if (header) break;
        }

        let headerHeight = 0;

        if (header) {

            const rect = header.getBoundingClientRect();
            const style = window.getComputedStyle(header);

            if (
                rect.height > 0 &&
                rect.bottom > 0 &&
                (
                    style.position === 'fixed' ||
                    style.position === 'sticky'
                )
            ) {
                headerHeight = rect.bottom;
            }
        }

        document.documentElement.style.setProperty(
            '--puja-header-height',
            headerHeight + 'px'
        );
    }

    updateHeaderOffset();

    window.addEventListener(
        'resize',
        updateHeaderOffset
    );

    window.addEventListener(
        'scroll',
        updateHeaderOffset,
        { passive: true }
    );

    if ('ResizeObserver' in window) {

        const headerElement = document.querySelector(
            '#header, #site-header, .site-header, .main-header, .header-area, .main-navbar, .navbar, header'
        );

        if (headerElement) {

            const headerObserver = new ResizeObserver(function () {
                updateHeaderOffset();
            });

            headerObserver.observe(headerElement);
        }
    }


    /* =========================================================
       3. PUJA IMAGE GALLERY
    ========================================================= */

    const slides = document.querySelectorAll('.puja-gallery-slide');
    const thumbnails = document.querySelectorAll('.gallery-thumb');

    const previousButton = document.querySelector('.gallery-prev');
    const nextButton = document.querySelector('.gallery-next');

    const galleryCurrent = document.getElementById('galleryCurrent');
    const galleryMain = document.querySelector('.puja-gallery-main');

    let currentSlide = 0;
    let galleryTimer = null;

    function showGallerySlide(index) {

        if (!slides.length) return;

        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            slide.classList.toggle(
                'active',
                i === currentSlide
            );
        });

        thumbnails.forEach((thumb, i) => {
            thumb.classList.toggle(
                'active',
                i === currentSlide
            );
        });

        if (galleryCurrent) {
            galleryCurrent.textContent = currentSlide + 1;
        }
    }

    function startGalleryAutoplay() {

        if (slides.length <= 1) return;

        clearInterval(galleryTimer);

        galleryTimer = setInterval(function () {
            showGallerySlide(currentSlide + 1);
        }, 5000);
    }

    function stopGalleryAutoplay() {
        clearInterval(galleryTimer);
    }

    if (previousButton) {

        previousButton.addEventListener('click', function () {

            showGallerySlide(currentSlide - 1);
            startGalleryAutoplay();

        });
    }

    if (nextButton) {

        nextButton.addEventListener('click', function () {

            showGallerySlide(currentSlide + 1);
            startGalleryAutoplay();

        });
    }

    thumbnails.forEach((thumb, index) => {

        thumb.addEventListener('click', function () {

            showGallerySlide(index);
            startGalleryAutoplay();

        });
    });

    if (galleryMain) {

        galleryMain.addEventListener(
            'mouseenter',
            stopGalleryAutoplay
        );

        galleryMain.addEventListener(
            'mouseleave',
            startGalleryAutoplay
        );
    }

    startGalleryAutoplay();


    /* =========================================================
       4. PACKAGE ELEMENTS
    ========================================================= */

    const packageModal = document.getElementById('packageModal');

    const openModalButtons = [
        document.getElementById('openPackageModal'),
        document.getElementById('sidebarParticipateBtn')
    ];

    const closeModalButton = document.getElementById(
        'closePackageModal'
    );

    const cancelModalButton = document.getElementById(
        'cancelPackageSelection'
    );

    const referencePackageButtons = document.querySelectorAll(
        '.puja-reference-package-option[data-reference-package]'
    );

    const referenceSelectedName = document.getElementById(
        'referenceSelectedPackageName'
    );

    const referenceSelectedPrice = document.getElementById(
        'referenceSelectedPackagePrice'
    );

    const referenceProceedButton = document.getElementById(
        'openPackageModalReference'
    );

    const referenceGuideButton = document.getElementById(
        'openPackageModalGuide'
    );

    const packageCards = document.querySelectorAll(
        '.package-option-card'
    );

    const packageRadios = document.querySelectorAll(
        '.package-radio'
    );

    const selectedPackageName = document.getElementById(
        'selectedPackageName'
    );

    const selectedPackagePrice = document.getElementById(
        'selectedPackagePrice'
    );

    const selectionError = document.getElementById(
        'packageSelectionError'
    );

    const continueButton = document.getElementById(
        'continuePackageSelection'
    );


    /* =========================================================
       5. OPEN AND CLOSE PACKAGE POPUP
    ========================================================= */

    function openPackageModal() {

        if (!packageModal) return;

        packageModal.classList.add('show');

        packageModal.setAttribute(
            'aria-hidden',
            'false'
        );

        document.body.style.overflow = 'hidden';

        const selected = packageModal.querySelector(
            '.package-radio:checked'
        );

        if (selected) {
            selected.focus();
        }
    }

    function closePackageModal() {

        if (!packageModal) return;

        packageModal.classList.remove('show');

        packageModal.setAttribute(
            'aria-hidden',
            'true'
        );

        document.body.style.overflow = '';
    }

    /*
     * Popup is allowed only for these buttons:
     * - Main Participate button
     * - Sidebar Participate button
     * - Puja Package Guide button
     *
     * IMPORTANT:
     * Proceed to Book is intentionally NOT included here.
     */

    openModalButtons.forEach(button => {

        if (button && !button.disabled) {

            button.addEventListener(
                'click',
                openPackageModal
            );
        }
    });

    if (referenceGuideButton && !referenceGuideButton.disabled) {

        referenceGuideButton.addEventListener(
            'click',
            openPackageModal
        );
    }

    if (closeModalButton) {

        closeModalButton.addEventListener(
            'click',
            closePackageModal
        );
    }

    if (cancelModalButton) {

        cancelModalButton.addEventListener(
            'click',
            closePackageModal
        );
    }

    if (packageModal) {

        packageModal.addEventListener('click', function (event) {

            if (event.target === packageModal) {
                closePackageModal();
            }

        });
    }

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            packageModal?.classList.contains('show')
        ) {
            closePackageModal();
        }

    });


    /* =========================================================
       6. UPDATE REFERENCE PACKAGE SELECTION
    ========================================================= */

    function selectReferencePackage(button) {

        if (!button || button.disabled) return;

        const packageId = button.dataset.referencePackage;

        const matchingRadio = document.querySelector(
            '.package-radio[value="' + packageId + '"]'
        );

        if (matchingRadio && matchingRadio.disabled) {
            return;
        }

        if (matchingRadio) {

            matchingRadio.checked = true;

            matchingRadio.dispatchEvent(
                new Event('change', { bubbles: true })
            );
        }

        referencePackageButtons.forEach(item => {

            const selected = item === button;

            item.classList.toggle(
                'is-selected',
                selected
            );

            item.setAttribute(
                'aria-pressed',
                selected ? 'true' : 'false'
            );
        });

        const packageName = button.dataset.name || 'Selected Package';

        const packagePrice = Number(
            button.dataset.price || 0
        );

        const devotees = Number(
            button.dataset.devotees || 0
        );

        if (referenceSelectedName) {

            referenceSelectedName.textContent =
                packageName +
                (
                    devotees
                        ? ' (' + devotees + ' ' +
                          (devotees === 1 ? 'participant' : 'participants') + ')'
                        : ''
                );
        }

        if (referenceSelectedPrice) {

            referenceSelectedPrice.textContent =
                '₹' + packagePrice.toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
        }

        if (referenceProceedButton) {
            referenceProceedButton.disabled = false;
        }
    }

    referencePackageButtons.forEach(button => {

        button.addEventListener('click', function () {
            selectReferencePackage(this);
        });

    });


    /* =========================================================
       7. PACKAGE POPUP RADIO SELECTION
    ========================================================= */

    function updatePackageSelection() {

        packageCards.forEach(card => {

            const radio = card.querySelector('.package-radio');

            card.classList.toggle(
                'selected',
                radio && radio.checked
            );
        });

        const selectedPackage = document.querySelector(
            '.package-radio:checked'
        );

        if (selectedPackage) {

            const price = Number(
                selectedPackage.dataset.price || 0
            );

            const name = selectedPackage.dataset.name ||
                'Selected Package';

            if (selectedPackageName) {
                selectedPackageName.textContent = name;
            }

            if (selectedPackagePrice) {

                selectedPackagePrice.textContent =
                    '₹' + price.toLocaleString('en-IN');
            }

            if (selectionError) {
                selectionError.classList.remove('show');
            }

        } else {

            if (selectedPackageName) {
                selectedPackageName.textContent = 'No package selected';
            }

            if (selectedPackagePrice) {
                selectedPackagePrice.textContent = '₹0';
            }
        }
    }

    packageRadios.forEach(radio => {

        radio.addEventListener('change', function () {
            updatePackageSelection();
        });

    });

    packageCards.forEach(card => {

        card.addEventListener('click', function (event) {

            if (event.target.closest('input')) return;

            const radio = card.querySelector('.package-radio');

            if (!radio || radio.disabled) return;

            radio.checked = true;

            radio.dispatchEvent(
                new Event('change', { bubbles: true })
            );

        });

    });

    updatePackageSelection();


    /* =========================================================
       8. INITIAL REFERENCE PACKAGE
    ========================================================= */

    const initiallySelectedReferencePackage = document.querySelector(
        '.puja-reference-package-option.is-selected[data-reference-package]'
    );

    if (initiallySelectedReferencePackage) {

        selectReferencePackage(
            initiallySelectedReferencePackage
        );
    }


    /* =========================================================
       9. DIRECT PROCEED TO CART
    ========================================================= */

    const directCartForm = document.getElementById(
        'directPujaCartForm'
    );

    const directCartPackageId = document.getElementById(
        'directCartPackageId'
    );

    if (
        referenceProceedButton &&
        directCartForm &&
        directCartPackageId
    ) {

        /*
         * Capture the click before any other bubbling click handler.
         * Do not call openPackageModal() here.
         */

        referenceProceedButton.addEventListener(
            'click',
            function (event) {

                event.preventDefault();

                event.stopPropagation();

                event.stopImmediatePropagation();

                const selectedPackage = document.querySelector(
                    '.puja-reference-package-option.is-selected[data-reference-package]'
                );

                if (
                    !selectedPackage ||
                    selectedPackage.disabled
                ) {

                    alert('Please select an available puja package.');

                    return;
                }

                const packageId =
                    selectedPackage.dataset.referencePackage;

                if (!packageId) {

                    alert('Please select a valid puja package.');

                    return;
                }

                directCartPackageId.value = packageId;

                referenceProceedButton.disabled = true;

                referenceProceedButton.innerHTML =
                    'Please wait... <i class="fa fa-spinner fa-spin"></i>';

                directCartForm.submit();

            },
            true
        );
    }


    /* =========================================================
       10. CONTINUE BUTTON INSIDE PACKAGE POPUP
    ========================================================= */

    if (continueButton) {

        continueButton.addEventListener('click', function () {

            const selected = document.querySelector(
                '.package-radio:checked'
            );

            if (!selected || selected.disabled) {

                if (selectionError) {
                    selectionError.classList.add('show');
                }

                return;
            }

            const packageForm = document.getElementById(
                'onlinePujaPackageForm'
            );

            const packageIdInput = document.getElementById(
                'selectedPackageId'
            );

            if (!packageForm || !packageIdInput) {

                console.error(
                    'Package selection form not found.'
                );

                return;
            }

            packageIdInput.value = selected.value;

            continueButton.disabled = true;

            const continueText = continueButton.querySelector('span');

            if (continueText) {
                continueText.textContent = 'Please wait...';
            }

            packageForm.submit();

        });
    }


    /* =========================================================
       11. FAQ ACCORDION
    ========================================================= */

    document.querySelectorAll('.puja-faq-question').forEach(button => {

        button.addEventListener('click', function () {

            const currentItem = this.closest('.puja-faq-item');

            if (!currentItem) return;

            document.querySelectorAll('.puja-faq-item').forEach(item => {

                if (item !== currentItem) {
                    item.classList.remove('open');
                }

            });

            currentItem.classList.toggle('open');

        });

    });


    /* =========================================================
       12. TAB NAVIGATION
       Overview is selected by default. Clicking a tab only
       switches its panel and never scrolls the page.
    ========================================================= */

    const navLinks = Array.from(
        document.querySelectorAll('.puja-nav-link')
    );

    const tabPanels = Array.from(
        document.querySelectorAll('.puja-tab-panel')
    );

    function activatePujaTab(targetId, updateHash = true) {

        if (!targetId) return;

        const targetPanel = document.querySelector(targetId);

        if (!targetPanel || !targetPanel.classList.contains('puja-tab-panel')) {
            return;
        }

        navLinks.forEach(link => {

            const isActive = link.getAttribute('href') === targetId;

            link.classList.toggle('active', isActive);
            link.setAttribute('aria-selected', isActive ? 'true' : 'false');
            link.setAttribute('role', 'tab');
            link.setAttribute('tabindex', isActive ? '0' : '-1');

        });

        tabPanels.forEach(panel => {

            const isActive = panel === targetPanel;

            panel.classList.toggle('active', isActive);
            panel.setAttribute('aria-hidden', isActive ? 'false' : 'true');

        });

        if (updateHash) {
            history.replaceState(null, '', targetId);
        }
    }

    navLinks.forEach(link => {

        link.addEventListener('click', function (event) {

            event.preventDefault();

            activatePujaTab(this.getAttribute('href'));

        });

        link.addEventListener('keydown', function (event) {

            if (event.key !== 'Enter' && event.key !== ' ') {
                return;
            }

            event.preventDefault();

            activatePujaTab(this.getAttribute('href'));

        });

    });

    if (navLinks.length && tabPanels.length) {

        const overviewLink = navLinks.find(
            link => link.getAttribute('href') === '#significance'
        );

        const initialLink = overviewLink || navLinks[0];

        activatePujaTab(
            initialLink.getAttribute('href'),
            false
        );

    }

});
</script>
@endpush
