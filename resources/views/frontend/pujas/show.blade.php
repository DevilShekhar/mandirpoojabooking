@extends('frontend.layouts.app')
@section('content')
@php
$temple = $puja->temple;
$location = collect([
$temple?->city?->name,
$temple?->district?->name,
$temple?->state?->name,
])->filter()->unique()->implode(', ');
$image = $puja->banner_image ?: $puja->image;
$imageUrl = $image
? asset('storage/' . ltrim($image, '/'))
: null;
@endphp
<section class="puja-detail-section">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('frontend.puja') }}">Our Pujas</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    {{ $puja->name }}
                </li>
            </ol>
        </nav>
        <div class="row g-4 mb-5">
            <div class="col-lg-6">
                <div class="puja-detail-image-wrapper">
                    @if($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $puja->name }}" class="puja-detail-image">
                    @else
                    <div class="puja-detail-placeholder">
                        <i class="fa fa-om"></i>
                    </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-6">
                <div class="puja-overview">
                    @if($puja->pujaCategory)
                    <span class="detail-category">
                        {{ $puja->pujaCategory->name }}
                    </span>
                    @endif
                    <h1 class="detail-title mt-3">
                        {{ $puja->name }}
                    </h1>
                    @if($puja->puja_code)
                    <p class="detail-meta">
                        <i class="fa fa-tag"></i>
                        <strong>Puja Code:</strong>
                        {{ $puja->puja_code }}
                    </p>
                    @endif
                    @if($puja->deity)
                    <p class="detail-meta">
                        <i class="fa fa-om"></i>
                        <strong>Deity:</strong>
                        {{ $puja->deity->name }}
                    </p>
                    @endif
                    @if($temple)
                    <p class="detail-meta">
                        <i class="fa fa-university"></i>
                        <strong>Temple:</strong>
                        {{ $temple->name }}
                    </p>
                    @endif
                    @if($location)
                    <p class="detail-meta">
                        <i class="fa fa-map-marker"></i>
                        <strong>Location:</strong>
                        {{ $location }}
                    </p>
                    @endif
                    @if($puja->duration)
                    <p class="detail-meta">
                        <i class="fa fa-clock-o"></i>
                        <strong>Duration:</strong>
                        {{ $puja->duration }}
                    </p>
                    @endif
                    <div class="detail-modes mb-4">
                        @if($puja->is_online)
                        <span class="mode-badge">
                            <i class="fa fa-video-camera"></i>
                            Online Puja
                        </span>
                        @endif
                        @if($puja->is_offline)
                        <span class="mode-badge">
                            <i class="fa fa-home"></i>
                            Offline Puja
                        </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="row puja-trust-section">
            <div class="col-lg-3 col-md-6 col-6">
                <div class="puja-trust-item">
                    <i class="fa fa-user-check"></i>
                    <div>
                        <strong>Verified Pandit</strong>
                        <span>Experienced & Certified</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="puja-trust-item">
                    <i class="fa fa-award"></i>
                    <div>
                        <strong>Complete Rituals</strong>
                        <span>As per Vedic Tradition</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="puja-trust-item">
                    <i class="fa fa-box-open"></i>
                    <div>
                        <strong>Puja Samagri</strong>
                        <span>Included (Optional)</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-6">
                <div class="puja-trust-item">
                    <i class="fa fa-shopping-bag"></i>
                    <div>
                        <strong>Secure Booking</strong>
                        <span>Instant Confirmation</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="puja-detail-tabs-wrapper">
            <ul class="puja-detail-tabs nav" id="pujaDetailTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link active" id="about-puja-tab" data-toggle="tab" href="#about-puja" role="tab"
                        aria-controls="about-puja" aria-selected="true">
                       <i class="fa fa-file-text" aria-hidden="true"></i>
                        Overview
                    </a>
                </li>
                
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="benefits-tab" data-toggle="tab" href="#benefits" role="tab"
                        aria-controls="benefits" aria-selected="false">
                        <i class="fa fa-star" aria-hidden="true"></i>
                         Benefits
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="process-tab" data-toggle="tab" href="#process" role="tab"
                        aria-controls="process" aria-selected="false">
                        <i class="fa fa-praying-hands" aria-hidden="true"></i> Rituals & Process
                    </a>
                </li>
               
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="reviews-tab" data-toggle="tab" href="#reviews" role="tab"
                        aria-controls="reviews" aria-selected="false">
                         <i class="fa fa-star-half-alt" aria-hidden="true"></i> Reviews (4.8 <i class="fa fa-star-o" aria-hidden="true"></i>)
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link" id="faqs-tab" data-toggle="tab" href="#faqs" role="tab" aria-controls="faqs"
                        aria-selected="false">
                        <i class="fa fa-question-circle" aria-hidden="true"></i> FAQs
                    </a>
                </li>
            </ul>
        </div>
        <div class="tab-content puja-tab-content" id="pujaDetailTabsContent">
            <div class="tab-pane fade show active" id="about-puja" role="tabpanel" aria-labelledby="about-puja-tab">
                <div class="detail-tab-card">     
                    <div class="row">
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="detail-tab-heading">
                                <div>
                                    <h3>About {{ $puja->name }}</h3>
                                    <p>Know more about this sacred puja</p>
                                </div>
                            </div>
                            <div class="detail-tab-content h-100">
                                @if($puja->description)
                                    {!! $puja->description !!}
                                @else
                                    <div class="empty-tab-content">
                                        <i class="fa fa-info-circle"></i>
                                        <p>Details about this puja will be available soon.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 mb-3">
                            <div class="row g-2">

                                <div class="col-6 col-md-3">
                                    <div class="puja-highlight-card">
                                        <div class="puja-highlight-icon">
                                            <i class="fa fa-leaf"></i>
                                        </div>
                                        <p><strong>Best For</strong><br>Wealth &amp; Prosperity</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="puja-highlight-card">
                                        <div class="puja-highlight-icon">
                                            <i class="fa fa-users"></i>
                                        </div>
                                        <p><strong>Ideal For</strong><br>Home, Business,<br>New Beginnings</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="puja-highlight-card">
                                        <div class="puja-highlight-icon">
                                            <i class="fa fa-calendar"></i>
                                        </div>
                                        <p><strong>Recommended</strong><br>Friday, Purnima,<br>Diwali, Akshaya Tritiya</p>
                                    </div>
                                </div>

                                <div class="col-6 col-md-3">
                                    <div class="puja-highlight-card">
                                        <div class="puja-highlight-icon">
                                            <i class="fa fa-om"></i>
                                        </div>
                                        <p><strong>Type</strong><br>Vedic Ritual</p>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>          
            <div class="tab-pane fade" id="benefits" role="tabpanel" aria-labelledby="benefits-tab">
                <div class="detail-tab-card">
                    <div class="detail-tab-heading">
                        <div class="detail-tab-icon">
                            <i class="fa fa-gift" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3>Benefits of the Puja</h3>
                            <p>Spiritual significance and benefits</p>
                        </div>
                    </div>
                    @if($puja->benefits)
                    <div class="detail-tab-content">
                        {!! nl2br(e($puja->benefits)) !!}
                    </div>
                    @else
                    <div class="empty-tab-content">
                        <i class="fa fa-star-o"></i>
                        <p>Benefits information will be available soon.</p>
                    </div>
                    @endif
                </div>
            </div>
            <div class="tab-pane fade" id="process" role="tabpanel" aria-labelledby="process-tab">
                <div class="row">
                    @if($puja->ritual_details)
                    <div class="col-lg-12 mb-4">
                        <div class="process-card">
                            <div class="process-card-icon">
                                <i class="fa fa-spinner" aria-hidden="true"></i>
                            </div>
                            <h3>Puja Process</h3>
                            <div class="process-card-content">
                                {!! nl2br(e($puja->ritual_details)) !!}
                            </div>
                        </div>
                    </div>
                    @endif
                    @if($puja->samagri_details)
                    <div class="col-lg-6 mb-4">
                        <div class="process-card">
                            <div class="process-card-icon">
                                <i class="fa fa-shopping-basket"></i>
                            </div>
                            <h3>Puja Samagri</h3>
                            <div class="process-card-content">
                                {!! nl2br(e($puja->samagri_details)) !!}
                            </div>
                        </div>
                    </div>
                    @endif
                    @if(!$puja->ritual_details && !$puja->samagri_details)
                    <div class="col-12">
                        <div class="empty-tab-content">
                            <i class="fa fa-list-alt"></i>
                            <p>Puja process information will be available soon.</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">

                <div class="detail-tab-card">
                    <div class="detail-tab-heading">
                        <div class="detail-tab-icon">

                            <i class="fa fa-star-half-o" aria-hidden="true"></i>
                        </div>
                        <div>
                            <h3>Puja Reviews & Ratings</h3>
                            <p>See what devotees say about this puja</p>

                        </div>
                    </div>
                    <div class="text-right mb-4">

                        @auth
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addReviewModal">

                            <i class="fa fa-star"></i> Add Review

                        </button>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fa fa-sign-in"></i> Login to Add Review

                        </a>
                        @endauth
                    </div>
                    @if(session('success'))

                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">

                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                    @endif
                    @if($reviews->count() > 0)
                    <div class="review-list">
                        @foreach($reviews as $review)

                        <div class="review-item mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="mb-1">
                                        {{ $review->user->name ?? 'Devotee' }}

                                    </h5>
                                    <div class="review-stars">
                                        @for($i = 1; $i <= 5; $i++) @if($i <=$review->rating)

                                            <i class="fa fa-star"></i>
                                            @else

                                            <i class="fa fa-star-o"></i>
                                            @endif
                                            @endfor

                                    </div>
                                </div>
                                <small class="text-muted">

                                    {{ $review->created_at->format('d M Y') }}
                                </small>
                            </div>

                            <p class="mt-2 mb-0">
                                {{ $review->review }}
                            </p>
                        </div>
                        @endforeach

                    </div>
                    @else
                    <div class="review-empty">

                        <div class="review-empty-icon">
                            <i class="fa fa-comments-o"></i>
                        </div>
                        <h4>No Reviews Yet</h4>
                        <p>
                            Be the first devotee to share your experience

                            after participating in this puja.
                        </p>

                    </div>
                    @endif
                </div>
            </div>
            <div class="tab-pane fade" id="faqs" role="tabpanel" aria-labelledby="faqs-tab">

                <div class="detail-tab-card">

                    <div class="detail-tab-heading">

                        <div class="detail-tab-icon">

                            <i class="fa fa-question-circle-o"></i>

                        </div>

                        <div>

                            <h3>Frequently Asked Questions</h3>

                            <p>Common questions about this puja</p>

                        </div>

                    </div>

                    @if($puja->faqs && $puja->faqs->count())

                    <div class="puja-faq">

                        @foreach($puja->faqs as $index => $faq)

                        <div class="faq-item">

                            <button type="button" class="faq-question {{ $index === 0 ? '' : 'collapsed' }}"
                                data-toggle="collapse" data-target="#faq{{ $faq->id }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}" aria-controls="faq{{ $faq->id }}">

                                <span>{{ $faq->question }}</span>

                                <i class="fa fa-angle-down"></i>

                            </button>

                            <div id="faq{{ $faq->id }}" class="collapse {{ $index === 0 ? 'show' : '' }}">

                                <div class="faq-answer">

                                    {!! nl2br(e($faq->answer)) !!}

                                </div>

                            </div>

                        </div>

                        @endforeach

                    </div>

                    @else

                    <div class="empty-tab-content">

                        <i class="fa fa-question-circle-o"></i>

                        <p>Frequently asked questions will be available soon.</p>

                    </div>

                    @endif

                </div>

            </div>

        </div>
        <div class="mt-4">
                

                @php
                    $packages = $puja->packages;

                    $defaultPackage = $packages->firstWhere('is_featured', 1) ?? $packages->first();

                    $getPackagePricing = function ($package) {
                        $products = collect($package->frontend_products ?? []);
                        $productsTotal = (float) $products->sum(
                            fn ($product) => (float) ($product['line_total'] ?? 0)
                        );

                        $hasDiscount = $package->discount_price !== null
                            && (float) $package->price > 0
                            && (float) $package->discount_price < (float) $package->price;

                        $discountFactor = $hasDiscount
                            ? (float) $package->discount_price / (float) $package->price
                            : 1;

                        $basePrice = (float) ($package->pandit_price
                            ?? max(0, (float) $package->price - $productsTotal));

                        return [
                            'base' => $basePrice,
                            'factor' => $discountFactor,
                            'final' => round($basePrice * $discountFactor, 2),
                            'has_discount' => $hasDiscount,
                            'products' => $products,
                        ];
                    };

                    $defaultPricing = $defaultPackage ? $getPackagePricing($defaultPackage) : null;
                @endphp

                <div class="mt-4">
                    <section class="puja-package-section" id="pujaPackageSelection">
                        <div class="package-heading-row">
                            <div class="package-heading-icon"><i class="fa fa-inr" aria-hidden="true"></i></div>
                            <div class="package-heading-copy">
                                <h3>Select Your Puja Package</h3>
                                <p>Choose a package as per the number of devotees and your preference.</p>
                            </div>
                            <button type="button" class="package-guide-button" data-toggle="modal" data-target="#pujaPackageGuide">
                                <i class="fa fa-info-circle"></i> Puja Package Guide
                            </button>
                        </div>

                        @if($packages->count())
                            <div class="puja-package-grid" role="group" aria-label="Choose a puja package">
                                @foreach($packages as $package)
                                    @php
                                        $personCount = (int) ($package->person_count ?? 1);
                                        $personText = $personCount === 1 ? 'Person' : 'Persons';
                                        $pricing = $getPackagePricing($package);
                                        $isSelected = $defaultPackage && $defaultPackage->id == $package->id;
                                        $packageIcon = match($loop->index) {
                                            0 => 'fa-users',
                                            1 => 'fa-star',
                                            2 => 'fa-home',
                                            3 => 'fa-praying-hands',
                                            default => 'fa-om',
                                        };
                                    @endphp

                                    <button
                                        type="button"
                                        class="puja-package-card {{ $isSelected ? 'is-selected' : '' }} {{ (int) $package->is_featured === 1 ? 'is-featured' : '' }}"
                                        data-package-id="{{ $package->id }}"
                                        data-package-name="{{ $package->name }}"
                                        data-base-price="{{ $pricing['base'] }}"
                                        data-discount-factor="{{ $pricing['factor'] }}"
                                        aria-pressed="{{ $isSelected ? 'true' : 'false' }}">

                                        @if((int) $package->is_featured === 1)
                                            <span class="package-featured-badge">Most Popular</span>
                                        @endif

                                        <span class="package-card-icon"><i class="fa {{ $packageIcon }}"></i></span>
                                        <span class="package-card-name">{{ $package->name }}</span>
                                        <span class="package-card-persons">Up to {{ $personCount }} {{ $personText }}</span>

                                        <span class="package-card-price">
                                            ₹{{ number_format($pricing['final'], 0) }}
                                        </span>

                                        @if($pricing['has_discount'])
                                            <span class="package-card-discount">
                                                Save {{ round((1 - $pricing['factor']) * 100) }}%
                                            </span>
                                        @endif

                                        <span class="package-card-check"><i class="fa fa-check"></i></span>
                                    </button>
                                @endforeach
                            </div>

                            <div class="package-detail-panels">
                                @foreach($packages as $package)
                                    @php
                                        $pricing = $getPackagePricing($package);
                                        $isSelected = $defaultPackage && $defaultPackage->id == $package->id;
                                    @endphp

                                    <div class="package-detail-panel"
                                        data-panel-package-id="{{ $package->id }}"
                                        {{ $isSelected ? '' : 'hidden' }}>

                                        <div class="package-products-heading">
                                            <div>
                                                <h5><i class="fa fa-gift"></i> Included Puja Samagri <span>(Optional)</span></h5>
                                                <p>Items are selected by default. Uncheck any item you do not need.</p>
                                            </div>

                                            @if($pricing['products']->isNotEmpty())
                                                <label class="package-select-all">
                                                    <input type="checkbox" class="package-select-all-checkbox" checked>
                                                    <span>Select / Deselect All</span>
                                                </label>
                                            @endif
                                        </div>

                                        @if($pricing['products']->isNotEmpty())
                                            <div class="package-products-table-wrap">
                                                <table class="package-products-table">
                                                    <thead>
                                                        <tr>
                                                            <th class="product-check-col"></th>
                                                            <th>Product</th>
                                                            <th>Unit Price</th>
                                                            <th>Quantity</th>
                                                            <th class="text-right">Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($pricing['products'] as $product)
                                                            @php
                                                                $productId = $product['product_id'] ?? $product['id'] ?? '';
                                                                $quantity = max(1, (int) ($product['quantity'] ?? 1));
                                                                $unitPrice = (float) ($product['price'] ?? 0);
                                                                $lineTotal = (float) ($product['line_total'] ?? ($unitPrice * $quantity));
                                                                $productName = $product['name'] ?? 'Puja Samagri';
                                                            @endphp
                                                            <tr class="package-product-row">
                                                                <td class="product-check-col">
                                                                    <input type="checkbox"
                                                                        class="package-product-checkbox"
                                                                        checked
                                                                        data-product-id="{{ $productId }}"
                                                                        aria-label="Include {{ $productName }}">
                                                                </td>
                                                                <td>
                                                                    <strong>{{ $productName }}</strong>
                                                                    <small class="product-unit">/ {{ $product['unit'] ?? 'item(s)' }}</small>
                                                                </td>
                                                                <td>₹{{ number_format($unitPrice, 2) }}</td>
                                                                <td>
                                                                    <div class="quantity-control">
                                                                        <button type="button" class="quantity-minus" aria-label="Decrease quantity">−</button>
                                                                        <input type="number" min="1" step="1"
                                                                            class="package-product-quantity"
                                                                            value="{{ $quantity }}"
                                                                            data-unit-price="{{ $unitPrice }}"
                                                                            aria-label="Quantity for {{ $productName }}">
                                                                        <button type="button" class="quantity-plus" aria-label="Increase quantity">+</button>
                                                                    </div>
                                                                </td>
                                                                <td class="text-right product-line-total">₹{{ number_format($lineTotal, 2) }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        @else
                                            <div class="package-no-products">
                                                <i class="fa fa-info-circle"></i>
                                                No additional Puja Samagri is included in this package.
                                            </div>
                                        @endif

                                        <div class="package-estimated-total">
                                            <div>
                                                <strong>Estimated Total</strong>
                                                <span class="package-price-caption">Puja package + selected samagri</span>
                                            </div>
                                            <strong class="package-card-expanded-total">₹{{ number_format($pricing['final'], 2) }}</strong>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="package-bottom-wrapper">
                                <div class="package-trust-box">
                                    <div class="package-trust-item">
                                        <i class="fa fa-certificate"></i>
                                        <span>ISO 27001<br><small>Certified Company</small></span>
                                    </div>
                                    <div class="package-trust-item">
                                        <i class="fa fa-university"></i>
                                        <span>Official<br><small>Temple Partner</small></span>
                                    </div>
                                    <div class="package-trust-item">
                                        <i class="fa fa-headphones"></i>
                                        <span>Customer<br><small>Support 24×7</small></span>
                                    </div>
                                </div>

                                <div class="package-selected-box">
                                    <div class="selected-package-details">
                                        <strong id="selectedPackagePrice">
                                            ₹{{ $defaultPricing ? number_format($defaultPricing['final'], 2) : '0.00' }}
                                        </strong>
                                        <span id="selectedPackageName">{{ $defaultPackage->name ?? 'Select Package' }}</span>
                                    </div>
                                    <button type="button" id="proceedPackageBtn" class="package-proceed-button">
                                        Proceed to Book <i class="fa fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <input type="hidden" id="selected_package_id" name="package_id"
                                value="{{ $defaultPackage->id ?? '' }}">
                        @else
                            <div class="package-empty">
                                <i class="fa fa-inbox"></i>
                                <h4>No Packages Available</h4>
                                <p>Packages are currently not available for this puja. Please check again later.</p>
                            </div>
                        @endif
                    </section>
                </div>

                {{-- Optional guide modal. Remove this modal if your page already has a package guide. --}}
                <div class="modal fade" id="pujaPackageGuide" tabindex="-1" role="dialog" aria-labelledby="pujaPackageGuideLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="pujaPackageGuideLabel">Puja Package Guide</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            </div>
                            <div class="modal-body">
                                Select the package that matches the number of devotees. You can optionally include or remove Puja Samagri items before proceeding to booking.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="footer-static-top">
                <div class="container">

                    <div class="footer-shipping pt-60 pb-55 pb-xs-25">
                        <div class="row">

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-sm-55 pb-xs-55">
                                <div class="li-shipping-inner-box">
                                    <div class="shipping-icon">
                                        <img src="{{ asset('assets/frontend/assets/images/shipping-icon/1.png') }}"
                                             alt="Shipping Icon">
                                    </div>
                                    <div class="shipping-text">
                                        <h2>Free Delivery</h2>
                                        <p>(Prasad & Puja Kits)</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-sm-55 pb-xs-55">
                                <div class="li-shipping-inner-box">
                                    <div class="shipping-icon">
                                        <img src="{{ asset('assets/frontend/assets/images/shipping-icon/2.png') }}"
                                             alt="Shipping Icon">
                                    </div>
                                    <div class="shipping-text">
                                        <h2>Safe Payment</h2>
                                        <p>(Secure & Encrypted)</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-xs-30">
                                <div class="li-shipping-inner-box">
                                    <div class="shipping-icon">
                                        <img src="{{ asset('assets/frontend/assets/images/shipping-icon/3.png') }}"
                                             alt="Shipping Icon">
                                    </div>
                                    <div class="shipping-text">
                                        <h2>Shop with Confidence</h2>
                                        <p>(Buyer Protection)</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-sm-6 pb-xs-30">
                                <div class="li-shipping-inner-box">
                                    <div class="shipping-icon">
                                        <img src="{{ asset('assets/frontend/assets/images/shipping-icon/4.png') }}"
                                             alt="Shipping Icon">
                                    </div>
                                    <div class="shipping-text">
                                        <h2>24/7 Help Center</h2>
                                        <p>(Expert Assistance)</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
    </div>
</section>

@auth

<div class="modal fade" id="addReviewModal" tabindex="-1" role="dialog" aria-labelledby="addReviewModalLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="addReviewModalLabel">

                    <i class="fa fa-star"></i>

                    Add Your Review

                </h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <form action="{{ route('our-puja.review.store', $puja->id) }}" method="POST">

                @csrf

                <div class="modal-body">

                    <div class="form-group">

                        <label>

                            Rating <span class="text-danger">*</span>

                        </label>

                        <div class="review-rating-input">

                            @for($i = 5; $i >= 1; $i--)

                            <input type="radio" id="rating{{ $i }}" name="rating" value="{{ $i }}"
                                {{ old('rating') == $i ? 'checked' : '' }}>

                            <label for="rating{{ $i }}">

                                <i class="fa fa-star"></i>

                            </label>

                            @endfor

                        </div>

                    </div>

                    <div class="form-group">

                        <label for="review">

                            Your Review <span class="text-danger">*</span>

                        </label>

                        <textarea name="review" id="review" class="form-control" rows="5" maxlength="2000"
                            placeholder="Share your experience about this puja..."
                            required>{{ old('review') }}</textarea>

                        <small class="text-muted">

                            Maximum 2000 characters.

                        </small>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit" class="btn btn-primary">

                        <i class="fa fa-paper-plane"></i>

                        Submit Review

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endauth

@push('scripts')
<script>
$(function () {
    const $section = $('#pujaPackageSelection');
    if (!$section.length) return;

    const money = value => '₹' + Number(value || 0).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

    function selectedCard() {
        return $section.find('.puja-package-card.is-selected').first();
    }

    function updatePanel($panel) {
        if (!$panel.length) return;
        let selectedSamagriTotal = 0;
        $panel.find('.package-product-row').each(function () {
            const $row = $(this);
            const $checkbox = $row.find('.package-product-checkbox');
            const $quantity = $row.find('.package-product-quantity');
            const unitPrice = parseFloat($quantity.data('unit-price')) || 0;
            const quantity = Math.max(1, parseInt($quantity.val(), 10) || 1);
            const lineTotal = unitPrice * quantity;
            $quantity.val(quantity);
            $row.find('.product-line-total').text(money(lineTotal));
            $row.toggleClass('is-unselected', !$checkbox.is(':checked'));
            if ($checkbox.is(':checked')) selectedSamagriTotal += lineTotal;
        });
        const $card = $section.find('.puja-package-card[data-package-id="' + $panel.data('panel-package-id') + '"]');
        const basePrice = parseFloat($card.data('base-price')) || 0;
        const discountFactor = parseFloat($card.data('discount-factor')) || 1;
        const total = Math.max(0, (basePrice * discountFactor) + selectedSamagriTotal);
        $panel.find('.package-card-expanded-total').text(money(total));
        $panel.find('.package-price-caption').text(
            selectedSamagriTotal > 0 ? 'Puja package + selected samagri' : 'Puja package only'
        );
        const itemCount = $panel.find('.package-product-checkbox').length;
        const checkedCount = $panel.find('.package-product-checkbox:checked').length;
        $panel.find('.package-select-all-checkbox').prop('checked', itemCount > 0 && itemCount === checkedCount);
        if ($card.hasClass('is-selected')) {
            $('#selectedPackagePrice').text(money(total));
        }
    }
    function choosePackage($card) {
        if (!$card.length) return;
        $section.find('.puja-package-card')
            .removeClass('is-selected')
            .attr('aria-pressed', 'false');
        $card.addClass('is-selected').attr('aria-pressed', 'true');
        const packageId = String($card.data('package-id'));
        $section.find('.package-detail-panel').prop('hidden', true);
        const $panel = $section.find('.package-detail-panel[data-panel-package-id="' + packageId + '"]');
        $panel.prop('hidden', false);
        $('#selected_package_id').val(packageId);
        $('#selectedPackageName').text($card.data('package-name'));
        updatePanel($panel);
    }

    $section.on('click', '.puja-package-card', function () {
        choosePackage($(this));
    });
    $section.on('click', '.quantity-minus, .quantity-plus', function (event) {
        event.preventDefault();
        event.stopPropagation();
        const $input = $(this).siblings('.package-product-quantity');
        const current = Math.max(1, parseInt($input.val(), 10) || 1);
        $input.val($(this).hasClass('quantity-plus') ? current + 1 : Math.max(1, current - 1));
        updatePanel($(this).closest('.package-detail-panel'));
    });

    $section.on('input change', '.package-product-quantity', function () {
        updatePanel($(this).closest('.package-detail-panel'));
    });
    $section.on('change', '.package-product-checkbox', function () {
        updatePanel($(this).closest('.package-detail-panel'));
    });

    $section.on('change', '.package-select-all-checkbox', function () {
        const $panel = $(this).closest('.package-detail-panel');
        $panel.find('.package-product-checkbox').prop('checked', $(this).is(':checked'));
        updatePanel($panel);
    });

    $section.on('click', '#proceedPackageBtn', function () {
        const packageId = $('#selected_package_id').val();
        if (!packageId) {
            alert('Please select a package.');
            return;
        }
        const $panel = $section.find('.package-detail-panel:not([hidden])').first();
        const params = new URLSearchParams();
        params.set('package_id', packageId);

        $panel.find('.package-product-checkbox:checked').each(function () {
            const productId = $(this).data('product-id');
            if (productId !== undefined && productId !== '') {
                params.append('product_ids[]', productId);
            }
        });
        window.location.href = "{{ route('frontend.checkout') }}" + '?' + params.toString();
    });

    $section.find('.package-detail-panel').each(function () {
        updatePanel($(this));
    });

    const $initialCard = selectedCard();
    if ($initialCard.length) choosePackage($initialCard);
});
</script>
@endpush

@endsection

@push('styles')
<style>
/* Puja package selector — compact card layout inspired by the supplied reference */
section.puja-detail-section {
    background: #fef5f0;
}
</style>
@endpush