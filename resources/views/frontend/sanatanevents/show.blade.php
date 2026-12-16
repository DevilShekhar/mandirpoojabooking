@extends('frontend.layouts.app')
@section('title', $sanatan->name)
@section('content')
<section class="sanatan-detail-page">
    <div class="container">
        <div class="sanatan-breadcrumb">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('frontend.home') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('frontend.sanatanevents') }}">Sanatan Events</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $sanatan->name ?? 'Event Name' }}
                    </li>
                </ol>
            </nav>
        </div>
        <div class="sanatan-hero">
            @if($sanatan->banner_image)
                <img  src="{{ asset('storage/' . $sanatan->banner_image) }}"  alt="{{ $sanatan->name }}" class="sanatan-hero-bg">
            @endif
            <div class="sanatan-hero-overlay"></div>
            <div class="sanatan-hero-content">
                <span class="sanatan-hero-badge">
                    {{ $sanatan->program_type ?: 'Sanatan Event' }}
                </span>
                <h1>{{ $sanatan->name }}</h1>
                @if($sanatan->short_description)
                    <p>{{ $sanatan->short_description }}</p>
                @endif
                <div class="sanatan-hero-meta">
                    <div class="sanatan-meta-item">
                        <div class="sanatan-meta-icon">
                            <i class="fa fa-calendar"></i>
                        </div>
                        <div>
                            <span>Event Type</span>
                            <strong>{{ $sanatan->program_type ?: 'Sanatan Event' }}</strong>
                        </div>
                    </div>
                    @if($sanatan->duration)
                        <div class="sanatan-meta-item">
                            <div class="sanatan-meta-icon">
                                <i class="fa fa-clock-o"></i>
                            </div>
                            <div>
                                <span>Duration</span>
                                <strong>{{ $sanatan->duration }}</strong>
                            </div>
                        </div>
                    @endif
                    <div class="sanatan-meta-item">
                        <div class="sanatan-meta-icon">
                            <i class="fa fa-globe"></i>
                        </div>
                        <div>
                            <span>Languages</span>
                            <strong>
                                {{ count($sanatan->languages ?? []) }}
                                {{ count($sanatan->languages ?? []) === 1 ? 'Language' : 'Languages' }}
                            </strong>
                        </div>
                    </div>
                    <div class="sanatan-meta-item sanatan-meta-booking">
                        <div class="sanatan-meta-icon">
                            <i class="fa fa-users" aria-hidden="true"></i>
                        </div>
                        <div>
                            <span>Limited Seats</span>
                            <strong>Book Early</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sanatan-detail-grid">
            <div class="sanatan-main-content">
                <div class="sanatan-section-card sanatan-about-card">
                    <div class="sanatan-section-heading">
                        <div class="sanatan-heading-left">
                            <span class="sanatan-section-icon">
                                <i class="fa fa-spa"></i>
                            </span>
                            <h2>About This Event</h2>
                        </div>                      
                    </div>
                    <div class="sanatan-about-layout">
                        <div class="sanatan-about-content">
                            @if($sanatan->description)
                                {!! $sanatan->description !!}
                            @else
                                <p class="sanatan-empty">
                                    Event description is not available.
                                </p>
                            @endif
                        </div>
                        <div class="sanatan-event-highlights">
                            <div class="sanatan-highlight-item">
                                <div class="sanatan-highlight-icon">
                                    <i class="fa fa-sun-o"></i>
                                </div>
                                <strong>Special Puja</strong>
                            </div>
                            <div class="sanatan-highlight-item">
                                <div class="sanatan-highlight-icon">
                                    <i class="fa fa-fire"></i>
                                </div>
                                <strong>Aarti</strong>
                            </div>
                            <div class="sanatan-highlight-item">
                                <div class="sanatan-highlight-icon">
                                    <i class="fa fa-music"></i>
                                </div>
                                <strong>Cultural Programs</strong>
                            </div>
                        </div>
                    </div>
                </div>
                @if($sanatan->image)
                    <div class="sanatan-section-card">
                        <div class="sanatan-section-heading">
                            <div class="sanatan-heading-left">
                                <span class="sanatan-section-icon">
                                    <i class="fa fa-picture-o"></i>
                                </span>
                                <h2>Event Gallery</h2>
                            </div>
                            <span class="sanatan-section-label">
                                Event Image
                                <i class="fa fa-angle-right"></i>
                            </span>
                        </div>
                        <div class="sanatan-gallery">
                            <div class="sanatan-gallery-item">
                                <img src="{{ asset('storage/' . $sanatan->image) }}" alt="{{ $sanatan->name }}"  loading="lazy">
                                @if(!empty($sanatan->youtube_link))
                                    <a href="{{ $sanatan->youtube_link }}" target="_blank" rel="noopener noreferrer" class="sanatan-youtube-play" aria-label="Watch {{ $sanatan->name }} on YouTube">
                                        <i class="fa fa-play"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
                @if(!empty($sanatan->languages))
                    <div class="sanatan-section-card sanatan-language-card">
                        <div class="sanatan-section-heading">
                            <div class="sanatan-heading-left">
                                <span class="sanatan-section-icon">
                                    <i class="fa fa-language"></i>
                                </span>
                                <h2>Available Languages</h2>
                            </div>
                        </div>
                        <div class="sanatan-language-list">
                            @foreach($sanatan->languages as $language)
                                <span class="sanatan-language-badge">
                                    <i class="fa fa-globe"></i>
                                    {{ $language }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
                @if($relatedSanatans->count())
                    <div class="sanatan-related-section">
                        <div class="sanatan-section-heading sanatan-related-heading">
                            <div class="sanatan-heading-left">
                                <span class="sanatan-section-icon">
                                    <i class="fa fa-heart"></i>
                                </span>
                                <div>
                                    <h2>Related Sanatan Events</h2>                                
                                </div>
                            </div>
                            <a href="{{ route('frontend.sanatanevents') }}"  class="sanatan-view-all"> View All<i class="fa fa-angle-right"></i></a>
                        </div>
                        <div class="row">
                            @foreach($relatedSanatans as $relatedSanatan)
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="sanatan-related-card">
                                        <a href="{{ route('frontend.sanatanevents.show', $relatedSanatan->slug) }}" class="sanatan-related-image">
                                            @if($relatedSanatan->image)
                                                <img src="{{ asset('storage/' . $relatedSanatan->image) }}" alt="{{ $relatedSanatan->name }}" loading="lazy">
                                            @elseif($relatedSanatan->banner_image)
                                                <img src="{{ asset('storage/' . $relatedSanatan->banner_image) }}" alt="{{ $relatedSanatan->name }}" loading="lazy">
                                            @else
                                                <div class="sanatan-related-placeholder">
                                                    <i class="fa fa-om"></i>
                                                </div>
                                            @endif
                                            <span class="sanatan-related-badge">
                                                {{ $relatedSanatan->program_type ?: 'Sanatan Event' }}
                                            </span>
                                        </a>
                                        <div class="sanatan-related-body">
                                            <h3>
                                                <a href="{{ route('frontend.sanatanevents.show', $relatedSanatan->slug) }}">
                                                    {{ $relatedSanatan->name }}
                                                </a>
                                            </h3>
                                            <p>
                                                {{ $relatedSanatan->short_description ?: \Illuminate\Support\Str::limit(strip_tags($relatedSanatan->description ?? ''), 75) }}
                                            </p>
                                            <div class="sanatan-related-footer">
                                                <strong>
                                                    <i class="fa fa-inr"></i>
                                                    {{ number_format((float) $relatedSanatan->price, 2) }}
                                                </strong>
                                                <a href="{{ route('frontend.sanatanevents.show', $relatedSanatan->slug) }}">
                                                    View Details
                                                    <i class="fa fa-angle-right"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
            <aside class="sanatan-sidebar">
                <div class="sanatan-booking-card cards">
                    <div class="sanatan-ticket-price">
                        <div>
                            <span>Ticket Price</span>
                            <strong>
                                <i class="fa fa-inr"></i>
                                {{ number_format((float) $sanatan->price, 2) }}
                            </strong>
                        </div>
                        <div class="sanatan-price-icon">
                            <span style="font-size: 24px;">🪔</span>
                        </div>
                    </div>
                    <div class="sanatan-sidebar-heading">
                        <i class="fa fa-list-alt"></i>
                        Event Information
                    </div>
                    <div class="sanatan-sidebar-info">
                        <div class="sanatan-sidebar-item">
                            <div class="sanatan-sidebar-icon">
                                <i class="fa fa-calendar"></i>
                            </div>
                            <div>
                                <span>Event Type</span>
                                <strong>{{ $sanatan->program_type ?: 'Sanatan Event' }}</strong>
                            </div>
                        </div>
                        <div class="sanatan-sidebar-item">
                            <div class="sanatan-sidebar-icon">
                                <i class="fa fa-ticket"></i>
                            </div>
                            <div>
                                <span>Entry Type</span>
                                <strong>
                                    @if($sanatan->is_online && $sanatan->is_offline)
                                        Online & Offline Booking
                                    @elseif($sanatan->is_online)
                                        Online Booking
                                    @elseif($sanatan->is_offline)
                                        Offline Booking
                                    @else
                                        Not Available
                                    @endif
                                </strong>
                            </div>
                        </div>                   
                        @if($sanatan->duration)
                            <div class="sanatan-sidebar-item">
                                <div class="sanatan-sidebar-icon">
                                    <i class="fa fa-clock-o"></i>
                                </div>
                                <div>
                                    <span>Duration</span>
                                    <strong>{{ $sanatan->duration }}</strong>
                                </div>
                            </div>
                        @endif
                        @if((int) $sanatan->is_online === 1)
                            <div class="sanatan-sidebar-item">
                                <div class="sanatan-sidebar-icon">
                                    <i class="fa fa-laptop"></i>
                                </div>
                                <div>
                                    <span>Online Booking</span>
                                    <strong class="sanatan-status-available">
                                        <i class="fa fa-check-circle"></i>
                                        Available
                                    </strong>
                                </div>
                            </div>
                        @endif
                        @if((int) $sanatan->is_offline === 1)
                            <div class="sanatan-sidebar-item">
                                <div class="sanatan-sidebar-icon">
                                    <i class="fa fa-map-marker"></i>
                                </div>
                                <div>
                                    <span>Offline Booking</span>
                                    <strong class="sanatan-status-available">
                                        <i class="fa fa-check-circle"></i>
                                        Available
                                    </strong>
                                </div>
                            </div>
                        @endif
                        <div class="sanatan-sidebar-item">
                            <div class="sanatan-sidebar-icon">
                                <i class="fa fa-globe"></i>
                            </div>
                            <div>
                                <span>Available Languages</span>
                                <strong>
                                    {{ count($sanatan->languages ?? []) }}
                                    {{ count($sanatan->languages ?? []) === 1 ? 'Language' : 'Languages' }}
                                </strong>
                            </div>
                        </div>
                    </div>
                    @if($sanatan->is_online || $sanatan->is_offline)
                        <a href="{{ route('frontend.sanatanevents.buy', $sanatan->slug) }}" class="sanatan-book-now">
                            <i class="fa fa-ticket"></i>
                            Book Now
                        </a>
                    @else
                        <button type="button" class="sanatan-book-now disabled"  disabled>
                            <i class="fa fa-ban"></i>
                            Booking Unavailable
                        </button>
                    @endif                 
                </div>
                <div class="sanatan-partner-card">
                    <div class="sanatan-partner-heading">
                        <i class="fa fa-user"></i>
                        <span>Event Listed By</span>
                    </div>
                    <div class="sanatan-partner-profile">
                        <div class="sanatan-partner-logo">
                            <i class="fa fa-om"></i>
                        </div>
                        <div class="sanatan-partner-info">
                            <strong>
                                All Sanatan
                                <i class="fa fa-check-circle"></i>
                            </strong>
                            <span>
                                <i class="fa fa-shield"></i>
                                Verified Partner
                            </span>
                        </div>
                    </div>                
                </div>
                <div class="sanatan-discover-card">
                    <div class="sanatan-discover-icon">
                        <i class="fa fa-spa"></i>
                    </div>
                    <h3>Discover Spiritual Events</h3>
                    <p>
                        Explore upcoming pujas, festivals and events across india.
                    </p>
                    <a href="{{ route('frontend.sanatanevents') }}">
                        Browse Festival & Events
                        <i class="fa fa-angle-right"></i>
                    </a>
                </div>
            </aside>
        </div>
        <div class="sanatan-trust-bar">
            <div class="sanatan-trust-item">
                <div class="sanatan-trust-icon">
                    <i class="fa fa-shield"></i>
                </div>
                <div>
                    <strong>Secure Booking</strong>
                    <span>Safe & Trusted</span>
                </div>
            </div>
            <div class="sanatan-trust-item">
                <div class="sanatan-trust-icon">
                    <i class="fa fa-ticket"></i>
                </div>
                <div>
                    <strong>Instant Confirmation</strong>
                    <span>Get Your Booking Details</span>
                </div>
            </div>
            <div class="sanatan-trust-item">
                <div class="sanatan-trust-icon">
                    <i class="fa fa-headphones"></i>
                </div>
                <div>
                    <strong>24/7 Help Center</strong>
                    <span>We're Here to Help</span>
                </div>
            </div>
            <div class="sanatan-trust-item">
                <div class="sanatan-trust-icon">
                    <i class="fa fa-file-text-o"></i>
                </div>
                <div>
                    <strong>Digital Ticket</strong>
                    <span>On Email & WhatsApp</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection