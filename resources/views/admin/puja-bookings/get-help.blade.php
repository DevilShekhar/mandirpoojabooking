
@extends('admin.layouts.app')

@section('title', 'Get Help')

@section('content')

@php
    $puja = $booking->puja ?? null;
    $temple = $booking->temple ?? null;
    $package = $booking->pujaPackage ?? null;

    $pujaName = $puja->name ?? $booking->puja_name ?? 'Puja Booking';
    $templeName = $temple->name ?? 'Not Available';
    $packageName = $booking->package_name ?? $package->name ?? 'Not Available';

    $bookingNumber = $booking->booking_number ?? $booking->id;
    $bookingStatus = strtolower($booking->booking_status ?? 'pending');
    $paymentStatus = strtolower($booking->payment_status ?? 'pending');

    $statusClass = [
        'confirmed' => 'success',
        'completed' => 'success',
        'cancelled' => 'danger',
        'pending' => 'warning',
        'processing' => 'info',
        'in_progress' => 'info',
    ][$bookingStatus] ?? 'secondary';

    $paymentClass = [
        'paid' => 'success',
        'completed' => 'success',
        'success' => 'success',
        'failed' => 'danger',
        'pending' => 'warning',
        'refunded' => 'info',
    ][$paymentStatus] ?? 'secondary';

    $scheduleDate = !empty($booking->schedule_date)
        ? \Carbon\Carbon::parse($booking->schedule_date)->format('d F Y')
        : 'Not Scheduled';

    $scheduleTime = !empty($booking->schedule_time)
        ? \Carbon\Carbon::parse($booking->schedule_time)->format('h:i A')
        : 'Not Scheduled';

    $totalAmount = (float) ($booking->total_amount ?? 0);

    $categories = [
        'booking_related' => [
            'title' => 'Booking related issue',
            'icon' => 'fas fa-calendar-check',
            'description' => 'Get help with your puja booking details.',
        ],
        'payment_related' => [
            'title' => 'Payment related issue',
            'icon' => 'far fa-credit-card',
            'description' => 'Report a payment failure or payment-related problem.',
        ],
        'puja_details' => [
            'title' => 'Puja details',
            'icon' => 'fas fa-praying-hands',
            'description' => 'Ask questions about puja details, temple or package information.',
        ],
        'pandit_related' => [
            'title' => 'Pandit related issue',
            'icon' => 'fas fa-user-tie',
            'description' => 'Get assistance regarding your assigned pandit.',
        ],
        'reschedule' => [
            'title' => 'Reschedule request',
            'icon' => 'fas fa-calendar-alt',
            'description' => 'Request a change to your puja schedule.',
        ],
        'cancellation' => [
            'title' => 'Cancellation request',
            'icon' => 'fas fa-calendar-times',
            'description' => 'Request cancellation of your puja booking.',
        ],
        'payment_refund' => [
            'title' => 'Payment / Refund',
            'icon' => 'fas fa-rupee-sign',
            'description' => 'Get help with payment or refund-related questions.',
        ],
        'other' => [
            'title' => 'Other assistance',
            'icon' => 'fas fa-headset',
            'description' => 'Tell us about any other issue.',
        ],
    ];

    $helpStatuses = [
        'open' => 'warning',
        'pending' => 'warning',
        'in_progress' => 'info',
        'resolved' => 'success',
        'closed' => 'secondary',
        'cancelled' => 'danger',
    ];

    $getStatusClass = function ($status) use ($helpStatuses) {
        return $helpStatuses[strtolower($status ?? 'open')] ?? 'secondary';
    };

    $getPriorityClass = function ($priority) {
        return [
            'low' => 'success',
            'medium' => 'info',
            'high' => 'warning',
            'urgent' => 'danger',
        ][strtolower($priority ?? 'medium')] ?? 'secondary';
    };

    $getAttachmentUrl = function ($path) {
        if (!$path) {
            return null;
        }

        return asset('storage/' . ltrim($path, '/'));
    };

    $hasExistingHelp = isset($existingHelp) && $existingHelp !== null;
@endphp

<style>
    .help-page { color: #343a40; }

    .help-page .card {
        border: 1px solid #e8e8e8;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,.035);
        overflow: hidden;
    }

    .booking-card { margin-bottom: 24px; }
    .booking-card .card-body { padding: 22px; }

    .booking-title {
        font-size: 19px;
        font-weight: 700;
        color: #292d32;
        margin-bottom: 7px;
    }

    .booking-number {
        font-size: 13px;
        color: #858585;
        margin-bottom: 15px;
    }

    .booking-info {
        font-size: 14px;
        margin-bottom: 9px;
        color: #42464b;
    }

    .booking-info i {
        width: 20px;
        color: #a58b68;
    }

    .booking-actions {
        display: flex;
        gap: 10px;
        border-top: 1px solid #eee;
        padding-top: 16px;
        margin-top: 17px;
    }

    .booking-action-btn {
        flex: 1;
        text-align: center;
        border: 1px solid #dedede;
        background: #fff;
        border-radius: 25px;
        padding: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #555;
        transition: .2s;
    }

    .booking-action-btn:hover {
        border-color: #6777ef;
        color: #6777ef;
        text-decoration: none;
    }

    .booking-help-text {
        font-size: 12px;
        color: #888;
        margin: 11px 0 0;
    }

    .help-section-title {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 16px;
        color: #30343a;
    }

    .category-select-card { margin-bottom: 20px; }
    .category-select-card .card-body { padding: 22px; }

    .category-label {
        font-size: 14px;
        font-weight: 600;
        color: #343a40;
        margin-bottom: 9px;
    }

    .category-select {
        height: 48px !important;
        border: 1px solid #dedede !important;
        border-radius: 8px !important;
        font-size: 14px;
        color: #495057;
        padding: 10px 14px;
        box-shadow: none !important;
        cursor: pointer;
    }

    .category-select:focus {
        border-color: #a58b68 !important;
        box-shadow: 0 0 0 3px rgba(165,139,104,.10) !important;
    }

    .category-help-text {
        font-size: 12px;
        color: #888;
        margin-top: 9px;
        margin-bottom: 0;
    }

    .selected-category-info {
        display: none;
        padding: 14px 16px;
        margin-top: 16px;
        background: #fcf9f4;
        border: 1px solid #eee4d6;
        border-radius: 8px;
    }

    .selected-category-info.show {
        display: flex;
        align-items: flex-start;
    }

    .selected-category-icon {
        font-size: 20px;
        color: #a58b68;
        margin-right: 13px;
        margin-top: 3px;
    }

    .selected-category-title {
        font-size: 14px;
        font-weight: 700;
        color: #343a40;
        margin-bottom: 4px;
    }

    .selected-category-description {
        font-size: 13px;
        color: #777;
        margin-bottom: 0;
    }

    .help-form-card {
        margin-top: 20px;
        display: none;
    }

    .help-form-card.show { display: block; }
    .help-form-card .card-body { padding: 22px; }

    .help-form-card .form-control {
        border-radius: 7px;
        min-height: 42px;
    }

    .help-form-card textarea.form-control { min-height: 120px; }

    .help-submit-btn {
        border-radius: 7px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .help-back-btn { border-radius: 7px; }

    .request-card { margin-top: 25px; }

    .request-item {
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .request-item:last-child { border-bottom: 0; }

    .request-ticket {
        font-size: 13px;
        font-weight: 700;
        color: #6777ef;
    }

    .request-subject {
        font-weight: 600;
        font-size: 14px;
        margin: 5px 0;
    }

    .request-meta {
        font-size: 12px;
        color: #888;
    }

    .existing-ticket-card {
        border-left: 4px solid #d39e00 !important;
        background: #fffdf5;
        margin-bottom: 22px;
    }

    .existing-ticket-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 50%;
        background: #fff1c2;
        color: #b8860b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .existing-ticket-number {
        font-size: 17px;
        font-weight: 700;
        color: #6777ef;
        margin-top: 8px;
    }

    .existing-ticket-status {
        display: inline-block;
        margin-top: 8px;
    }

    .already-submitted-card {
        text-align: center;
        padding: 28px 20px;
        margin-bottom: 22px;
    }

    .already-submitted-icon {
        font-size: 42px;
        color: #28a745;
        margin-bottom: 12px;
    }

    .help-page .form-control.is-invalid { border-color: #dc3545; }

    .attachment-box {
        border: 1px dashed #d5d5d5;
        border-radius: 9px;
        padding: 16px;
        background: #fafafa;
    }

    .attachment-box .custom-file { height: 44px; }

    .attachment-box .custom-file-label {
        height: 44px;
        line-height: 28px;
        border-radius: 7px;
    }

    .attachment-box .custom-file-label::after {
        height: 42px;
        line-height: 26px;
    }

    .attachment-preview-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px;
        border: 1px solid #eee;
        border-radius: 8px;
        background: #fff;
        margin-top: 12px;
    }

    .attachment-preview-item img {
        width: 65px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
    }

    .attachment-file-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f3ff;
        border-radius: 7px;
        color: #6777ef;
        font-size: 23px;
    }

    .attachment-name {
        font-size: 13px;
        font-weight: 600;
        word-break: break-all;
    }

    .attachment-meta {
        font-size: 11px;
        color: #888;
    }

    .previous-attachment {
        padding: 12px;
        border: 1px solid #eee;
        border-radius: 8px;
        background: #fafafa;
    }

    @media(max-width: 576px) {
        .booking-card .card-body,
        .category-select-card .card-body,
        .help-form-card .card-body {
            padding: 15px;
        }

        .booking-actions { gap: 7px; }

        .booking-action-btn {
            padding: 9px 5px;
            font-size: 12px;
        }

        .existing-ticket-card .card-body { padding: 15px; }
    }
</style>

<section class="section help-page">

    <div class="section-header">
        <h1><i class="fas fa-headset mr-2"></i> Get Help</h1>

        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item">
                <a href="{{ route('booking-puja-order.index') }}">My Puja Bookings</a>
            </div>
            <div class="breadcrumb-item active">Get Help</div>
        </div>
    </div>

    <div class="section-body">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Booking Summary --}}
        <div class="card booking-card">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div>
                        <h5 class="booking-title">{{ $pujaName }}</h5>
                        <div class="booking-number">
                            Booking Number: {{ $bookingNumber }}
                        </div>
                    </div>

                    <span class="badge badge-{{ $statusClass }} p-2">
                        {{ ucfirst(str_replace('_', ' ', $bookingStatus)) }}
                    </span>
                </div>

                <div class="booking-info">
                    <i class="fas fa-landmark"></i>
                    Temple: {{ $templeName }}
                </div>

                <div class="booking-info">
                    <i class="fas fa-box"></i>
                    Puja Package: {{ $packageName }}
                </div>

                <div class="booking-info">
                    <i class="fas fa-calendar-alt"></i>
                    Schedule Date: {{ $scheduleDate }}
                </div>

                <div class="booking-info">
                    <i class="far fa-clock"></i>
                    Schedule Time: {{ $scheduleTime }}
                </div>

                <div class="booking-info">
                    <i class="fas fa-users"></i>
                    Person Count: {{ $booking->person_count ?? 1 }}
                </div>

                <div class="booking-info">
                    <i class="fas fa-rupee-sign"></i>
                    Total Amount: ₹{{ number_format($totalAmount, 2) }}
                </div>

                
                <div class="booking-info">
                    <i class="fas fa-credit-card"></i>
                    Payment Status:
                    <span class="badge badge-{{ $paymentClass }}">
                        {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                    </span>
                </div>

                @if($booking->created_at)
                    <div class="booking-info">
                        <i class="far fa-calendar-check"></i>
                        Booked On: {{ $booking->created_at->format('d M Y, h:i A') }}
                    </div>
                @endif

                <div class="booking-actions">
                    <a href="{{ route('booking-puja-order.show', $booking->id) }}"
                       class="booking-action-btn">
                        <i class="fas fa-eye mr-1"></i> View Booking
                    </a>

                    @if(!$hasExistingHelp)
                        <a href="#help-categories" class="booking-action-btn">
                            <i class="fas fa-headset mr-1"></i> Get Help
                        </a>
                    @else
                        <a href="#existing-ticket" class="booking-action-btn">
                            <i class="fas fa-ticket-alt mr-1"></i> View Ticket
                        </a>
                    @endif
                </div>

                <p class="booking-help-text">
                    Manage your puja booking, request rescheduling or cancellation,
                    or report a problem.
                </p>

            </div>
        </div>

        {{-- Existing Help Request --}}
        @if($hasExistingHelp)

            <div class="card existing-ticket-card" id="existing-ticket">
                <div class="card-body">

                    <div class="d-flex align-items-start">

                        <div class="existing-ticket-icon mr-3">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>

                        <div class="flex-grow-1">

                            <h5 class="font-weight-bold mb-1">
                                Get Help Request Already Submitted
                            </h5>

                            <p class="text-muted mb-2">
                                You have already submitted a Get Help request
                                for this puja booking. Multiple requests are
                                not allowed for the same booking.
                            </p>

                            <div class="existing-ticket-number">
                                <i class="fas fa-ticket-alt mr-1"></i>
                                {{ $existingHelp->ticket_number }}
                            </div>

                            <div class="existing-ticket-status">
                                <span class="badge badge-{{ $getStatusClass($existingHelp->status) }} p-2">
                                    {{ ucwords(str_replace('_', ' ', $existingHelp->status ?? 'open')) }}
                                </span>
                            </div>

                            <div class="request-meta mt-2">
                                Submitted:
                                {{ $existingHelp->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </div>
                            <div class="request-meta mt-1">
                                Category:
                                {{ $categories[$existingHelp->help_category]['title'] ?? ucfirst(str_replace('_', ' ', $existingHelp->help_category ?? 'Other')) }}
                            </div>

                            <div class="request-subject mt-2">
                                {{ $existingHelp->subject ?? 'Help Request' }}
                            </div>

                            @if($existingHelp->description)
                                <p class="text-muted mb-2" style="white-space: pre-line;">
                                    {{ $existingHelp->description }}
                                </p>
                            @endif
                            @if($existingHelp->attachment)
                                @php
                                    $existingExtension = strtolower(pathinfo($existingHelp->attachment, PATHINFO_EXTENSION));
                                    $existingIsImage = in_array($existingExtension, ['jpg', 'jpeg', 'png']);
                                    $existingAttachmentUrl = $getAttachmentUrl($existingHelp->attachment);
                                @endphp

                                <div class="previous-attachment mt-3">

                                    <strong class="d-block mb-2">
                                        <i class="fas fa-paperclip text-primary mr-1"></i>
                                        Uploaded Attachment
                                    </strong>

                                    <div class="d-flex align-items-center flex-wrap">

                                        @if($existingIsImage)
                                            <a href="{{ $existingAttachmentUrl }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="mr-3 mb-2">
                                                <img src="{{ $existingAttachmentUrl }}"
                                                     alt="Attachment"
                                                     style="width:85px;height:70px;object-fit:cover;border-radius:7px;">
                                            </a>
                                        @else
                                            <i class="fas fa-file-alt fa-2x text-primary mr-3 mb-2"></i>
                                        @endif

                                        <div>
                                            <a href="{{ $existingAttachmentUrl }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="btn btn-sm btn-outline-primary mr-2 mb-2">
                                                <i class="fas fa-eye mr-1"></i> View Attachment
                                            </a>

                                            <a href="{{ $existingAttachmentUrl }}"
                                               download
                                               class="btn btn-sm btn-outline-success mb-2">
                                                <i class="fas fa-download mr-1"></i> Download
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            @endif

                            @if(!empty($existingHelp->admin_remark))
                                <div class="alert alert-light mt-3 mb-0">
                                    <strong>
                                        <i class="fas fa-headset mr-1"></i>
                                        Support Team Remark:
                                    </strong>
                                    <div class="mt-2" style="white-space: pre-line;">
                                        {{ $existingHelp->admin_remark }}
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            <div class="card already-submitted-card">
                <div class="card-body">
                    <div class="already-submitted-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>

                    <h5 class="font-weight-bold">
                        Your Request Has Already Been Submitted
                    </h5>

                    <p class="text-muted mb-0">
                        Your Get Help request is already registered.
                        Please refer to your existing ticket for further assistance.
                    </p>
                </div>
            </div>

        @else

            {{-- Help Category --}}
            <div id="help-categories">

                <h5 class="help-section-title">
                    <i class="fas fa-headset mr-2 text-primary"></i>
                    Get Help - Select Your Issue
                </h5>

                <div class="card category-select-card">
                    <div class="card-body">

                        <div class="form-group mb-0">

                            <label for="help_category_selector" class="category-label">
                                Select Help Category
                                <span class="text-danger">*</span>
                            </label>

                            <select id="help_category_selector"
                                    class="form-control category-select @error('help_category') is-invalid @enderror">

                                <option value="">-- Select Your Issue --</option>

                                @foreach($categories as $key => $category)
                                    <option value="{{ $key }}"
                                        {{ old('help_category') == $key ? 'selected' : '' }}>
                                        {{ $category['title'] }}
                                    </option>
                                @endforeach

                            </select>

                            <p class="category-help-text">
                                <i class="fas fa-info-circle mr-1"></i>
                                Please select the category that best describes your issue.
                            </p>

                            @error('help_category')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="selected-category-info" id="selected-category-info">

                            <div class="selected-category-icon">
                                <i id="selected-category-icon" class="fas fa-info-circle"></i>
                            </div>

                            <div>
                                <div class="selected-category-title" id="selected-category-title">
                                    Selected Issue
                                </div>

                                <p class="selected-category-description"
                                   id="selected-category-description">
                                    Please describe your issue.
                                </p>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            {{-- Issue Details Form --}}
            <div class="card help-form-card {{ old('help_category') ? 'show' : '' }}"
                 id="help-form-card">

                <div class="card-header">
                    <h4>
                        <i class="fas fa-comment-dots text-primary mr-2"></i>
                        Issue Details
                    </h4>
                </div>

                <div class="card-body">

                    <form action="{{ route('booking-puja-order.get-help.store', $booking->id) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          id="support-request-form">

                        @csrf

                        <input type="hidden"
                               name="help_category"
                               id="help_category"
                               value="{{ old('help_category') }}">

                        <div class="form-group">

                            <label for="subject">
                                Subject <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   id="subject"
                                   name="subject"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   value="{{ old('subject') }}"
                                   placeholder="Enter your issue subject"
                                   maxlength="255"
                                   required>

                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        <div class="form-group">

                            <label for="description">
                                Describe Your Issue <span class="text-danger">*</span>
                            </label>

                            <textarea id="description"
                                      name="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      rows="5"
                                      maxlength="5000"
                                      placeholder="Please explain your issue in detail..."
                                      required>{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                        {{-- Attachment --}}
                        <div class="form-group">

                            <label for="attachment">
                                Attach File <span class="text-muted">(Optional)</span>
                            </label>

                            <div class="attachment-box">

                                <div class="custom-file">

                                    <input type="file"
                                           name="attachment"
                                           id="attachment"
                                           class="custom-file-input @error('attachment') is-invalid @enderror"
                                           accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">

                                    <label class="custom-file-label" for="attachment">
                                        Choose attachment
                                    </label>

                                    @error('attachment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>

                                <small class="form-text text-muted mt-3">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Allowed formats: JPG, JPEG, PNG, PDF, DOC, DOCX.
                                    Maximum file size: 5 MB.
                                </small>

                                <div id="attachment-preview"></div>

                            </div>
                        </div>

                        <div class="alert alert-light border">
                            <i class="fas fa-info-circle text-info mr-2"></i>
                            Your request will be assigned to a Support Executive.
                            Our team will review your request and contact you.
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap">

                            <button type="button"
                                    class="btn btn-light help-back-btn"
                                    id="change-category">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Change Category
                            </button>

                            <button type="submit"
                                    class="btn btn-primary help-submit-btn mt-2 mt-sm-0"
                                    id="submit-help-request">
                                <i class="fas fa-paper-plane mr-1"></i>
                                Submit Request
                            </button>

                        </div>

                    </form>
                </div>
            </div>

        @endif

        {{-- Previous Help Requests --}}
        @if(isset($helpRequests) && $helpRequests->count())

            <div class="card request-card">

                <div class="card-header">
                    <h4>
                        <i class="fas fa-history text-primary mr-2"></i>
                        Your Previous Help Requests
                    </h4>
                </div>

                <div class="card-body">

                    @foreach($helpRequests as $help)

                        <div class="request-item">

                            <div class="d-flex justify-content-between align-items-center flex-wrap">

                                <span class="request-ticket">
                                    <i class="fas fa-ticket-alt mr-1"></i>
                                    {{ $help->ticket_number }}
                                </span>

                                <span class="badge badge-{{ $getStatusClass($help->status) }}">
                                    {{ ucwords(str_replace('_', ' ', $help->status ?? 'open')) }}
                                </span>

                            </div>

                            <div class="request-subject">
                                {{ $help->subject }}
                            </div>

                            <div class="request-meta">
                                Category:
                                {{ $categories[$help->help_category]['title'] ?? ucfirst(str_replace('_', ' ', $help->help_category ?? 'Other')) }}
                                &nbsp; | &nbsp;
                                Submitted:
                                {{ $help->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                            </div>

                            @if($help->description)
                                <p class="text-muted mt-2 mb-2" style="white-space: pre-line;">
                                    {{ $help->description }}
                                </p>
                            @endif
                            @if($help->admin_remark)
                                <div class="alert alert-light mt-2 mb-0">
                                    <strong>Support Remark:</strong>
                                    <div class="mt-1" style="white-space: pre-line;">
                                        {{ $help->admin_remark }}
                                    </div>
                                </div>
                            @endif

                            @if($help->attachment)

                                @php
                                    $extension = strtolower(pathinfo($help->attachment, PATHINFO_EXTENSION));
                                    $isImage = in_array($extension, ['jpg', 'jpeg', 'png']);
                                    $attachmentUrl = $getAttachmentUrl($help->attachment);
                                @endphp

                                <div class="previous-attachment mt-3">

                                    <strong class="d-block mb-2">
                                        <i class="fas fa-paperclip text-primary mr-1"></i>
                                        Uploaded Attachment
                                    </strong>

                                    <div class="d-flex align-items-center flex-wrap">

                                        @if($isImage)
                                            <a href="{{ $attachmentUrl }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="mr-3 mb-2">

                                                <img src="{{ $attachmentUrl }}"
                                                     alt="Attachment"
                                                     style="width:85px;height:70px;object-fit:cover;border-radius:7px;">

                                            </a>
                                        @else
                                            <i class="fas fa-file-alt fa-2x text-primary mr-3 mb-2"></i>
                                        @endif

                                        <div>

                                            <a href="{{ $attachmentUrl }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="btn btn-sm btn-outline-primary mr-2 mb-2">
                                                <i class="fas fa-eye mr-1"></i>
                                                View Attachment
                                            </a>

                                            <a href="{{ $attachmentUrl }}"
                                               download
                                               class="btn btn-sm btn-outline-success mb-2">
                                                <i class="fas fa-download mr-1"></i>
                                                Download
                                            </a>

                                        </div>

                                    </div>
                                </div>

                            @endif

                        </div>

                    @endforeach

                </div>
            </div>

        @endif

        <div class="mt-4 mb-4">
            <a href="{{ route('booking-puja-order.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Back to My Bookings
            </a>
        </div>

    </div>
</section>

@if(!$hasExistingHelp)
<script>
document.addEventListener('DOMContentLoaded', function () {

    const categories = @json($categories);

    const categorySelect = document.getElementById('help_category_selector');
    const categoryInput = document.getElementById('help_category');
    const formCard = document.getElementById('help-form-card');
    const categoryInfo = document.getElementById('selected-category-info');
    const categoryTitle = document.getElementById('selected-category-title');
    const categoryDescription = document.getElementById('selected-category-description');
    const categoryIcon = document.getElementById('selected-category-icon');
    const changeCategoryBtn = document.getElementById('change-category');
    const supportForm = document.getElementById('support-request-form');
    const submitButton = document.getElementById('submit-help-request');

    const attachmentInput = document.getElementById('attachment');
    const attachmentPreview = document.getElementById('attachment-preview');
    const attachmentLabel = document.querySelector('label[for="attachment"]');

    if (!categorySelect || !categoryInput || !formCard || !supportForm) {
        return;
    }

    function showCategoryWarning() {

        if (typeof window.Swal !== 'undefined') {

            window.Swal.fire({
                icon: 'warning',
                title: 'Help Category Required',
                text: 'Please select a help category before submitting your request.',
                confirmButtonText: 'OK',
                confirmButtonColor: '#6777ef'
            }).then(function () {
                categorySelect.focus();
                categorySelect.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            });

        } else {

            alert('Please select a help category before submitting your request.');
            categorySelect.focus();

        }
    }

    function selectCategory(value, shouldScroll = true) {

        if (!categories[value]) {

            categoryInput.value = '';
            categoryInfo.classList.remove('show');
            formCard.classList.remove('show');

            return;
        }

        categoryInput.value = value;

        categoryTitle.textContent = categories[value].title;
        categoryDescription.textContent = categories[value].description;
        categoryIcon.className = categories[value].icon;

        categoryInfo.classList.add('show');
        formCard.classList.add('show');

        if (shouldScroll) {
            formCard.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }
    }

    categorySelect.addEventListener('change', function () {
        selectCategory(this.value);
    });

    if (changeCategoryBtn) {

        changeCategoryBtn.addEventListener('click', function () {

            categorySelect.value = '';
            categoryInput.value = '';

            categoryInfo.classList.remove('show');
            formCard.classList.remove('show');

            categorySelect.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            categorySelect.focus();
        });
    }

    if (attachmentInput) {

        attachmentInput.addEventListener('change', function () {

            const file = this.files[0];

            attachmentPreview.innerHTML = '';

            if (!file) {
                attachmentLabel.textContent = 'Choose attachment';
                return;
            }

            const allowedExtensions = [
                'jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'
            ];

            const extension = file.name.split('.').pop().toLowerCase();

            if (!allowedExtensions.includes(extension)) {

                alert('Only JPG, JPEG, PNG, PDF, DOC and DOCX files are allowed.');

                this.value = '';
                attachmentLabel.textContent = 'Choose attachment';

                return;
            }

            if (file.size > 5 * 1024 * 1024) {

                alert('Attachment size cannot exceed 5 MB.');

                this.value = '';
                attachmentLabel.textContent = 'Choose attachment';

                return;
            }

            attachmentLabel.textContent = file.name;

            const isImage = ['jpg', 'jpeg', 'png'].includes(extension);
            const fileSize = (file.size / 1024 / 1024).toFixed(2);

            const previewItem = document.createElement('div');
            previewItem.className = 'attachment-preview-item';

            if (isImage) {

                const image = document.createElement('img');

                image.src = URL.createObjectURL(file);
                image.alt = 'Attachment Preview';

                previewItem.appendChild(image);

            } else {

                const icon = document.createElement('div');

                icon.className = 'attachment-file-icon';

                let iconClass = 'fa-file-alt';

                if (extension === 'pdf') {
                    iconClass = 'fa-file-pdf';
                } else if (['doc', 'docx'].includes(extension)) {
                    iconClass = 'fa-file-word';
                }

                icon.innerHTML = '<i class="fas ' + iconClass + '"></i>';

                previewItem.appendChild(icon);
            }

            const details = document.createElement('div');
            details.className = 'flex-grow-1';

            const name = document.createElement('div');
            name.className = 'attachment-name';
            name.textContent = file.name;

            const size = document.createElement('div');
            size.className = 'attachment-meta';
            size.textContent = fileSize + ' MB';

            details.appendChild(name);
            details.appendChild(size);

            previewItem.appendChild(details);
            attachmentPreview.appendChild(previewItem);
        });
    }

    supportForm.addEventListener('submit', function (event) {

        if (!categoryInput.value || !categories[categoryInput.value]) {

            event.preventDefault();
            showCategoryWarning();

            return false;
        }

        if (attachmentInput && attachmentInput.files.length > 0) {

            const file = attachmentInput.files[0];

            if (file.size > 5 * 1024 * 1024) {

                event.preventDefault();
                alert('Attachment size cannot exceed 5 MB.');

                return false;
            }
        }

        if (submitButton) {

            submitButton.disabled = true;

            submitButton.innerHTML =
                '<i class="fas fa-spinner fa-spin mr-1"></i> Submitting...';
        }
    });

    const oldCategory = categoryInput.value;

    if (oldCategory && categories[oldCategory]) {

        categorySelect.value = oldCategory;
        selectCategory(oldCategory, false);
    }

});
</script>
@endif

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    const successMessage = @json(session('success'));

    if (typeof window.Swal !== 'undefined') {

        window.Swal.fire({
            icon: 'success',
            title: 'Request Submitted Successfully!',
            text: successMessage,
            confirmButtonText: 'OK',
            confirmButtonColor: '#6777ef',
            allowOutsideClick: false,
            allowEscapeKey: false
        });

    } else {

        alert(successMessage);

    }

});
</script>
@endif

@endsection
