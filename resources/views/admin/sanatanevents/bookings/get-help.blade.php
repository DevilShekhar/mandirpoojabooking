@extends('admin.layouts.app')

@section('title', 'Get Help')

@section('content')

@php
    use Carbon\Carbon;
    $user = auth()->user();
    $isCustomer = $user && $user->hasRole('Customer');
    $isExecutive = $user && $user->hasRole('Support Executive');
    $isAdmin = $user && (
        $user->hasRole('Admin') ||
        $user->hasRole('Super Admin')
    );

    $event = $booking->event ?? $booking->sanatanEvent ?? null;

    $eventName = $event->title
        ?? $event->name
        ?? $booking->event_name
        ?? $booking->sanatan_event_name
        ?? 'Sanatan Event';

    $bookingNumber = $booking->booking_number
        ?? $booking->order_number
        ?? $booking->ticket_number
        ?? ('EVT-' . $booking->id);

    $bookingStatus = strtolower($booking->booking_status ?? $booking->status ?? 'pending');
    $paymentStatus = strtolower($booking->payment_status ?? 'pending');

    $statusClass = [
        'confirmed' => 'success',
        'completed' => 'success',
        'paid' => 'success',
        'pending' => 'warning',
        'processing' => 'info',
        'cancelled' => 'danger',
        'failed' => 'danger',
        'refunded' => 'secondary',
    ][$bookingStatus] ?? 'secondary';

    $paymentClass = [
        'paid' => 'success',
        'completed' => 'success',
        'pending' => 'warning',
        'failed' => 'danger',
        'refunded' => 'info',
    ][$paymentStatus] ?? 'secondary';

    $currency = $booking->currency ?? 'INR';

    $totalAmount = $booking->total_amount
        ?? $booking->amount
        ?? $booking->grand_total
        ?? 0;

    $eventDate = $booking->event_date
        ?? $event->event_date
        ?? $event->start_date
        ?? null;

    $eventTime = $booking->event_time
        ?? $event->event_time
        ?? $event->start_time
        ?? null;

    $venue = $booking->venue
        ?? $event->venue
        ?? $event->location
        ?? $event->venue_name
        ?? 'Not Available';

    $hasExistingHelp = isset($existingHelp) && $existingHelp;

    /*
    |--------------------------------------------------------------------------
    | Help Categories
    |--------------------------------------------------------------------------
    */

    $helpCategories = [
        'reschedule' => [
            'title' => 'Reschedule Booking',
            'icon' => 'fas fa-calendar-alt',
            'description' => 'Request a change to your event booking date or scheduled time.',
        ],
        'cancellation' => [
            'title' => 'Cancel Booking',
            'icon' => 'fas fa-calendar-times',
            'description' => 'Request cancellation of your event booking and get assistance with the cancellation policy.',
        ],
        'online_puja' => [
            'title' => 'Event Details Issue',
            'icon' => 'fas fa-calendar-check',
            'description' => 'Get assistance with event information, schedules, venue details or participation.',
        ],
        'darshan_ticket' => [
            'title' => 'Ticket / Entry Issue',
            'icon' => 'fas fa-ticket-alt',
            'description' => 'Get help with booking tickets, attendee details, confirmation or event entry information.',
        ],
        'payment_refund' => [
            'title' => 'Payment Or Refund',
            'icon' => 'fas fa-rupee-sign',
            'description' => 'Report payment failures, duplicate transactions or request assistance with refund status.',
        ],
        'other' => [
            'title' => 'Other Assistance',
            'icon' => 'fas fa-headset',
            'description' => 'Tell us about any other questions or concerns related to your event booking.',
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

    $statusLabels = [
        'open' => 'Open',
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
        'cancelled' => 'Cancelled',
    ];

    $formatDate = function ($date, $format = 'd M Y, h:i A') {
        if (empty($date)) {
            return 'N/A';
        }

        try {
            return Carbon::parse($date)->format($format);
        } catch (\Throwable $e) {
            return 'N/A';
        }
    };

    $formattedEventTime = 'N/A';

    if (!empty($eventTime)) {
        try {
            $formattedEventTime = Carbon::parse($eventTime)->format('h:i A');
        } catch (\Throwable $e) {
            $formattedEventTime = $eventTime;
        }
    }
@endphp

<style>
.help-page {
    color: #343a40;
}

.help-page .card {
    border: 1px solid #e8e8e8;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,.035);
    overflow: hidden;
}

.booking-card {
    margin-bottom: 24px;
}

.booking-card .card-body,
.category-select-card .card-body,
.help-form-card .card-body {
    padding: 22px;
}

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
    overflow-wrap: anywhere;
}

.booking-info {
    font-size: 14px;
    margin-bottom: 9px;
    color: #42464b;
    overflow-wrap: anywhere;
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

.help-form-card.show {
    display: block;
}

.help-form-card .form-control {
    border-radius: 7px;
    min-height: 42px;
}

.help-form-card textarea.form-control {
    min-height: 120px;
}

.help-submit-btn {
    border-radius: 7px;
    padding: 10px 20px;
    font-weight: 600;
}

.request-card {
    margin-top: 25px;
}

.request-item {
    padding: 18px 0;
    border-bottom: 1px solid #eee;
}

.request-item:last-child {
    border-bottom: 0;
}

.request-ticket {
    font-size: 14px;
    font-weight: 700;
    color: #6777ef;
    overflow-wrap: anywhere;
}

.request-subject {
    font-weight: 600;
    font-size: 14px;
    margin: 10px 0;
}

.request-meta {
    font-size: 12px;
    color: #888;
}

.ticket-status-column {
    min-width: 110px;
    text-align: right;
}

.ticket-status-column .badge {
    padding: 7px 11px;
    font-size: 12px;
}

.conversation-box {
    margin-top: 18px;
    padding: 18px;
    border-radius: 9px;
    background: #fafafa;
    border: 1px solid #eee;
}

.conversation-item {
    padding: 14px;
    border-left: 3px solid #5b9bd5;
    background: #f5f9fd;
    border-radius: 0 8px 8px 0;
    margin-bottom: 12px;
}

.conversation-item.support-reply {
    border-left-color: #4e9b73;
    background: #f5faf7;
}

.conversation-message {
    white-space: pre-wrap;
    overflow-wrap: anywhere;
    margin: 10px 0;
    color: #444;
    font-size: 13px;
}

.conversation-meta {
    font-size: 11px;
    color: #888;
}

.conversation-attachment {
    display: inline-block;
    margin-top: 6px;
    font-size: 12px;
}

.conversation-empty {
    text-align: center;
    padding: 20px;
    color: #888;
}

.conversation-empty i {
    display: block;
    font-size: 30px;
    margin-bottom: 8px;
}

.ticket-action-buttons {
    display: flex;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 15px;
}

.ticket-action-buttons .btn {
    border-radius: 6px;
    padding: 8px 14px;
    font-weight: 600;
}

.btn-forward-admin {
    color: #fff;
    background: #74304c;
    border-color: #74304c;
}

.btn-forward-admin:hover {
    color: #fff;
    background: #572238;
    border-color: #572238;
}

.btn-view-escalation {
    color: #fff;
    background: #b88635;
    border-color: #b88635;
}

.btn-view-escalation:hover {
    color: #fff;
    background: #956b28;
    border-color: #956b28;
}

.internal-remark {
    margin-top: 15px;
    background: #fffaf0;
    border: 1px solid #f0dfb8;
    border-radius: 8px;
    padding: 15px;
}

.internal-remark-title {
    color: #805b1d;
    font-size: 13px;
    font-weight: 700;
}

.internal-remark-content {
    font-size: 13px;
    color: #555;
    margin-top: 7px;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

.escalation-status {
    display: inline-block;
    font-size: 11px;
    padding: 5px 9px;
    border-radius: 20px;
    background: #fff0d5;
    color: #875c16;
    font-weight: 600;
    margin-top: 8px;
}

.help-modal .modal-content {
    border: 0;
    border-radius: 12px;
    overflow: hidden;
}

.help-modal .modal-header {
    background: #74304c;
    color: #fff;
}

.help-modal .modal-header .close {
    color: #fff;
    opacity: 1;
    text-shadow: none;
}

.help-modal .modal-body {
    padding: 22px;
}

.help-modal .form-control {
    border-radius: 7px;
}

.help-modal .modal-footer {
    border-top: 1px solid #eee;
}

.attachment-box {
    border: 1px dashed #d5d5d5;
    border-radius: 9px;
    padding: 16px;
    background: #fafafa;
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
    flex-shrink: 0;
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

.status-select {
    height: 44px !important;
    border: 1px solid #dedede !important;
    border-radius: 7px !important;
    font-size: 14px;
    box-shadow: none !important;
}

.status-select:focus {
    border-color: #74304c !important;
    box-shadow: 0 0 0 3px rgba(116,48,76,.10) !important;
}

@media(max-width:576px) {
    .booking-card .card-body,
    .category-select-card .card-body,
    .help-form-card .card-body {
        padding: 15px;
    }

    .booking-actions {
        gap: 7px;
    }

    .booking-action-btn {
        padding: 9px 5px;
        font-size: 12px;
    }

    .ticket-status-column {
        text-align: left;
        margin-top: 10px;
    }

    .conversation-box {
        padding: 12px;
    }

    .ticket-action-buttons {
        justify-content: flex-start;
    }
}

.conversation-link {
    color: #74304c;
    font-weight: 600;
    text-decoration: underline;
    word-break: break-word;
}

.conversation-link:hover {
    color: #a34c6b;
    text-decoration: underline;
}
</style>

<section class="section help-page">
    <div class="section-header">
        <h1>
            <i class="fas fa-headset mr-2"></i>
            Get Help
        </h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item">
                <a href="{{ route('customer.sanatan-event-bookings.index') }}">
                    My Sanatan Event Bookings
                </a>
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
        <div class="card booking-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div>
                        <h5 class="booking-title">{{ $eventName }}</h5>

                        <div class="booking-number">
                            Booking Reference: {{ $bookingNumber }}
                        </div>
                    </div>
                    <span class="badge badge-{{ $statusClass }} p-2">
                        {{ ucfirst(str_replace('_', ' ', $bookingStatus)) }}
                    </span>
                </div>
                <div class="booking-info">
                    <i class="fas fa-calendar-alt"></i>
                    Event Name: {{ $eventName }}
                </div>
                <div class="booking-info">
                    <i class="fas fa-ticket-alt"></i>
                    Booking Number: {{ $bookingNumber }}
                </div>
                <div class="booking-info">
                    <i class="fas fa-map-marker-alt"></i>
                    Venue: {{ $venue }}
                </div>
                <div class="booking-info">
                    <i class="fas fa-calendar-check"></i>
                    Event Date: {{ $formatDate($eventDate, 'd F Y') }}
                </div>
                @if($eventTime)
                    <div class="booking-info">
                        <i class="fas fa-clock"></i>
                        Event Time: {{ $formattedEventTime }}
                    </div>
                @endif
                <div class="booking-info">
                    <i class="fas fa-rupee-sign"></i>
                    Total Amount:
                    {{ $currency }} {{ number_format((float) $totalAmount, 2) }}
                </div>
                <div class="booking-info">
                    <i class="fas fa-credit-card"></i>
                    Payment Status:
                    <span class="badge badge-{{ $paymentClass }}">
                        {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                    </span>
                </div>
                <div class="booking-info">
                    <i class="fas fa-calendar-check"></i>
                    Booked On:
                    {{ $formatDate($booking->created_at ?? null) }}
                </div>
                <div class="booking-actions">
                    <a href="{{ route('customer.sanatan-event-bookings.show', $booking->id) }}"    class="booking-action-btn">
                        <i class="fas fa-eye mr-1"></i>
                        View Booking
                    </a>
                    @if(!$hasExistingHelp)
                        <a href="#help-categories" class="booking-action-btn">
                            <i class="fas fa-headset mr-1"></i>
                            Get Help
                        </a>
                    @else
                        <a href="#previous-requests" class="booking-action-btn">
                            <i class="fas fa-ticket-alt mr-1"></i>
                            View Ticket
                        </a>
                    @endif
                </div>
                <p class="booking-help-text">
                    Manage your Sanatan Event booking, request cancellation
                    or report a booking-related problem.
                </p>
            </div>
        </div>
        @if(!$hasExistingHelp)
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
                            <select id="help_category_selector"  class="form-control category-select">
                                <option value="">-- Select Your Issue --</option>
                                @foreach($helpCategories as $key => $category)
                                    <option value="{{ $key }}"
                                        {{ old('help_category') == $key ? 'selected' : '' }}>
                                        {{ $category['title'] }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="category-help-text">
                                Please select the category that best describes your issue.
                            </p>
                        </div>
                        <div class="selected-category-info" id="selected-category-info">
                            <div class="selected-category-icon">
                                <i id="selected-category-icon" class="fas fa-info-circle"></i>
                            </div>
                            <div>
                                <div class="selected-category-title" id="selected-category-title"></div>
                                <p class="selected-category-description"  id="selected-category-description"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card help-form-card {{ old('help_category') ? 'show' : '' }}" id="help-form-card">
                <div class="card-header">
                    <h4>
                        <i class="fas fa-comment-dots text-primary mr-2"></i>
                        Issue Details
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('customer.sanatan-event-bookings.get-help.store', $booking->id) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          id="support-request-form">
                        @csrf
                        <input type="hidden"
                               name="help_category"
                               id="help_category"
                               value="{{ old('help_category') }}">
                        <div class="form-group">
                            <label>
                                Subject <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="subject"
                                   class="form-control"
                                   value="{{ old('subject') }}"
                                   maxlength="255"
                                   required>
                        </div>
                        <div class="form-group">
                            <label>
                                Describe Your Issue <span class="text-danger">*</span>
                            </label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="5"
                                      maxlength="5000"
                                      required>{{ old('description') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Attach File (Optional)</label>
                            <div class="attachment-box">
                                <input type="file"
                                       name="attachment"
                                       id="attachment"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <small class="form-text text-muted">
                                    JPG, JPEG, PNG, PDF, DOC, DOCX. Maximum 5 MB.
                                </small>
                                <div id="attachment-preview"></div>
                            </div>
                        </div>
                        <div class="alert alert-light border">
                            <i class="fas fa-info-circle text-primary mr-1"></i>
                            Submitting a help request does not automatically approve
                            cancellation, refunds, rescheduling or changes to your
                            event booking. Our support team will review your request.
                        </div>
                        <div class="d-flex justify-content-between flex-wrap">
                            <button type="button"
                                    class="btn btn-light"
                                    id="change-category">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Change Category
                            </button>
                            <button type="submit"
                                    class="btn btn-primary help-submit-btn"
                                    id="submit-help-request">
                                <i class="fas fa-paper-plane mr-1"></i>
                                Submit Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
        @if(isset($helpRequests) && $helpRequests->count())
            <div class="card request-card" id="previous-requests">
                <div class="card-header">
                    <h4>
                        <i class="fas fa-history text-primary mr-2"></i>
                        Your Previous Help Requests
                    </h4>
                </div>
                <div class="card-body">
                    @foreach($helpRequests as $help)
                        @php
                            $currentStatus = strtolower($help->status ?? 'open');
                            $statusColor = $helpStatuses[$currentStatus] ?? 'secondary';
                            $statusText = $statusLabels[$currentStatus]
                                ?? ucfirst(str_replace('_', ' ', $currentStatus));
                            $ticketEscalation = isset($escalations) ? $escalations->get($help->id): null;
                            $hasEscalation = $ticketEscalation !== null;
                            $isAssignedExecutive = $isExecutive && (string) ($help->assigned_to ?? '')=== (string) ($user->id ?? '');
                        @endphp
                        <div class="request-item">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="request-ticket">
                                        <i class="fas fa-ticket-alt mr-1"></i>
                                        {{ $help->ticket_number }}
                                    </div>
                                    <div class="request-subject">
                                        {{ $help->subject }}
                                    </div>
                                </div>
                                <div class="col-md-4 ticket-status-column">
                                    <small class="text-muted d-block mb-1">
                                        Ticket Status
                                    </small>
                                    <span class="badge badge-{{ $statusColor }}">
                                        {{ $statusText }}
                                    </span>
                                </div>
                            </div>
                            <div class="request-meta mt-2">
                                Category:
                                {{ $helpCategories[$help->help_category]['title'] ?? $help->help_category }}
                                &nbsp; | &nbsp;
                                Submitted:
                                {{ $help->created_at ? $formatDate($help->created_at) : 'N/A' }}
                            </div>
                            @if($help->description)
                                <div class="mt-3">
                                    <strong class="d-block mb-1">Your Issue:</strong>
                                    <p class="mb-2"
                                       style="white-space:pre-wrap;overflow-wrap:anywhere;">{{ $help->description }}</p>
                                </div>
                            @endif
                            @if(!$isCustomer && $help->admin_remark)
                                <div class="internal-remark">
                                    <div class="internal-remark-title">
                                        <i class="fas fa-user-shield mr-1"></i>
                                        Internal Admin Remark
                                    </div>
                                    <div class="internal-remark-content">
                                        {{ $help->admin_remark }}
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        This remark is visible only to authorized
                                        internal staff.
                                    </small>
                                </div>
                            @endif
                            @if(!$isCustomer && $hasEscalation)
                                <div>
                                    <span class="escalation-status">
                                        <i class="fas fa-share-square mr-1"></i>
                                        Forwarded to Admin
                                    </span>
                                </div>
                            @endif
                            <div class="conversation-box">
                                <h6 class="font-weight-bold mb-3">
                                    <i class="fas fa-comments mr-1 text-primary"></i>
                                    Conversation History
                                </h6>
                                @if($help->replies && $help->replies->count())
                                    @foreach($help->replies as $reply)
                                        @php
                                            $isCustomerReply =
                                                (string) ($reply->user_id ?? '')
                                                === (string) ($help->customer_id ?? '');
                                            $replyStatus = $reply->status ?? null;
                                        @endphp
                                        <div class="conversation-item {{ $isCustomerReply ? '' : 'support-reply' }}">
                                            <div class="d-flex justify-content-between flex-wrap">
                                                <strong>
                                                    <i class="fas {{ $isCustomerReply ? 'fa-user' : 'fa-headset' }} mr-1"></i>
                                                    {{ $reply->user->name?? ($isCustomerReply ? 'Customer' : 'Support Team') }}
                                                </strong>
                                                <span class="conversation-meta">
                                                    {{ $reply->created_at? $formatDate($reply->created_at) : 'N/A' }}
                                                </span>
                                            </div>
                                            <div class="conversation-message">
                                                {!! nl2br(
                                                    preg_replace(
                                                        '/(https?:\/\/[^\s<]+)/i',
                                                        '<a href="$1" target="_blank" rel="noopener noreferrer" class="conversation-link">$1 <i class="fas fa-external-link-alt ml-1"></i></a>',
                                                        e($reply->remark)
                                                    )
                                                ) !!}
                                            </div>
                                            @if($replyStatus)
                                                @php
                                                    $replyStatus = strtolower($replyStatus);
                                                @endphp
                                                <span class="badge badge-{{ $helpStatuses[$replyStatus] ?? 'secondary' }}">
                                                    {{ $statusLabels[$replyStatus] ?? ucfirst(str_replace('_', ' ', $replyStatus)) }}
                                                </span>
                                            @endif
                                            @if($reply->attachment)
                                                <div>
                                                    <a href="{{ asset('storage/' . $reply->attachment) }}"
                                                       target="_blank"
                                                       rel="noopener noreferrer"
                                                       class="conversation-attachment">
                                                        <i class="fas fa-paperclip mr-1"></i>
                                                        {{ $reply->attachment_name ?? 'View Attachment' }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <div class="conversation-empty">
                                        <i class="far fa-comments"></i>
                                        No replies yet. Your support conversation will appear here.
                                    </div>
                                @endif
                            </div>                     
                            <div class="ticket-action-buttons">
                                @if($isCustomer)
                                    <button type="button"
                                            class="btn btn-sm btn-success open-reply-modal"
                                            data-ticket="{{ $help->ticket_number }}"
                                            data-status="{{ $currentStatus }}"
                                            data-reply-url="{{ route('support-tickets.track.reply', [
                                                'ticketnumber' => $help->ticket_number
                                            ]) }}">

                                        <i class="fas fa-headset mr-1"></i>
                                        Contact Support Team
                                    </button>
                                @endif
                                @if($isAssignedExecutive)
                                    @if(!$hasEscalation)
                                        <a href="{{ route('get-help-escalations.create', $help->id) }}"
                                           class="btn btn-sm btn-forward-admin">
                                            <i class="fas fa-share-square mr-1"></i>
                                            Forward to Admin
                                        </a>
                                    @else
                                       <a href="{{ route('get-help-escalations.show', $existingEscalation->id) }}"
                                    class="btn btn-sm btn-info">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Already Forwarded to Admin
                                    </a>
                                    @endif
                                    <button type="button"
                                            class="btn btn-sm btn-success open-reply-modal"
                                            data-ticket="{{ $help->ticket_number }}"
                                            data-status="{{ $currentStatus }}"
                                            data-reply-url="{{ route('support-tickets.track.reply', [
                                                'ticketnumber' => $help->ticket_number
                                            ]) }}">
                                        <i class="fas fa-reply mr-1"></i>
                                        Reply to Customer
                                    </button>
                                @endif
                                @if($isAdmin && $hasEscalation)
                                    <a href="{{ route('get-help-escalations.show', $ticketEscalation->id) }}"
                                       class="btn btn-sm btn-view-escalation">
                                        <i class="fas fa-eye mr-1"></i>
                                        View Escalation
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="mt-4 mb-4">
            <a href="{{ route('customer.sanatan-event-bookings.index') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Back to My Sanatan Event Bookings
            </a>
        </div>
    </div>
</section>
<div class="modal fade help-modal"
     id="helpReplyModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="helpReplyModalLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered"
         role="document">
        <div class="modal-content">
            <form id="helpReplyForm"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="helpReplyModalLabel">
                            <i class="fas fa-reply mr-2"></i>
                            Reply to Support Team
                        </h5>
                        <small>
                            Ticket Number:
                            <strong id="replyTicketNumber">-</strong>
                        </small>
                    </div>
                    <button type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Send a message or additional information regarding
                        your support request.
                    </div>
                    <div class="form-group">
                        <label for="reply_remark">
                            Your Reply / Remark
                            <span class="text-danger">*</span>
                        </label>
                        <textarea name="remark"
                                  id="reply_remark"
                                  class="form-control"
                                  rows="5"
                                  maxlength="5000"
                                  placeholder="Write your message here..."
                                  required></textarea>
                    </div>
                    @if($isExecutive)
                        <div class="form-group">
                            <label for="reply_status">
                                Ticket Status
                                <span class="text-danger">*</span>
                            </label>
                            <select name="status"
                                    id="reply_status"
                                    class="form-control status-select"
                                    required>
                                <option value="open">Open</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                            <small class="form-text text-muted">
                                Select the status to apply to this support ticket.
                            </small>
                        </div>
                    @else
                        <div class="alert alert-light border">
                            <i class="fas fa-info-circle text-primary mr-1"></i>
                            Your message will be sent to the support team.
                            Ticket status can only be updated by the support team.
                        </div>
                    @endif
                    <div class="form-group">
                        <label for="reply_attachment">
                            Attach File (Optional)
                        </label>
                        <div class="attachment-box">
                            <input type="file"
                                   name="attachment"
                                   id="reply_attachment"
                                   class="form-control"
                                   accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            <small class="form-text text-muted">
                                JPG, JPEG, PNG, PDF, DOC, DOCX. Maximum 5 MB.
                            </small>
                            <div id="reply-attachment-preview"></div>
                        </div>
                    </div>
                    <div class="alert alert-light border mb-0">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt mr-1"></i>
                            Your reply will be securely submitted to the support ticket.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit"
                            class="btn btn-success"
                            id="submit-reply-btn">
                        <i class="fas fa-paper-plane mr-1"></i>
                        Submit Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categories = @json($helpCategories);
    const categorySelect = document.getElementById('help_category_selector');
    const categoryInput = document.getElementById('help_category');
    const formCard = document.getElementById('help-form-card');
    const categoryInfo = document.getElementById('selected-category-info');
    const categoryTitle = document.getElementById('selected-category-title');
    const categoryDescription = document.getElementById('selected-category-description');
    const categoryIcon = document.getElementById('selected-category-icon');
    const changeCategoryBtn = document.getElementById('change-category');
    function selectCategory(value, shouldScroll = true) {
        if (!categories[value]) {
            if (categoryInput) {
                categoryInput.value = '';
            }
            if (categoryInfo) {
                categoryInfo.classList.remove('show');
            }
            if (formCard) {
                formCard.classList.remove('show');
            }
            return;
        }
        if (!categoryInput || !categoryInfo || !formCard) {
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
    if (categorySelect && categoryInput && formCard) {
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
        const oldCategory = categoryInput.value;
        if (oldCategory && categories[oldCategory]) {
            categorySelect.value = oldCategory;
            selectCategory(oldCategory, false);
        }
    }
    function previewAttachment(input, previewContainer) {
        if (!input || !previewContainer) {
            return;
        }
        let currentObjectUrl = null;
        input.addEventListener('change', function () {
            const file = this.files[0];
            previewContainer.innerHTML = '';
            if (currentObjectUrl) {
                URL.revokeObjectURL(currentObjectUrl);
                currentObjectUrl = null;
            }
            if (!file) {
                return;
            }
            const allowedExtensions = [
                'jpg',
                'jpeg',
                'png',
                'pdf',
                'doc',
                'docx'
            ];
            const extension = file.name.split('.').pop().toLowerCase();
            if (!allowedExtensions.includes(extension)) {
                alert('Only JPG, JPEG, PNG, PDF, DOC and DOCX files are allowed.');
                this.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('Attachment size cannot exceed 5 MB.');
                this.value = '';
                return;
            }
            const previewItem = document.createElement('div');
            previewItem.className = 'attachment-preview-item';
            if (['jpg', 'jpeg', 'png'].includes(extension)) {
                const image = document.createElement('img');
                currentObjectUrl = URL.createObjectURL(file);
                image.src = currentObjectUrl;
                image.alt = 'Attachment Preview';
                previewItem.appendChild(image);
            } else {
                const icon = document.createElement('div');
                icon.className = 'attachment-file-icon';
                icon.innerHTML = '<i class="fas fa-file-alt"></i>';
                previewItem.appendChild(icon);
            }
            const details = document.createElement('div');
            details.className = 'flex-grow-1';
            const name = document.createElement('div');
            name.className = 'attachment-name';
            name.textContent = file.name;
            const size = document.createElement('div');
            size.className = 'attachment-meta';
            size.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
            details.appendChild(name);
            details.appendChild(size);
            previewItem.appendChild(details);
            previewContainer.appendChild(previewItem);
        });
    }
    previewAttachment(
        document.getElementById('attachment'),
        document.getElementById('attachment-preview')
    );
    previewAttachment(
        document.getElementById('reply_attachment'),
        document.getElementById('reply-attachment-preview')
    );

    const supportForm = document.getElementById('support-request-form');
    const submitButton = document.getElementById('submit-help-request');
    if (supportForm) {
        supportForm.addEventListener('submit', function (e) {
            if (
                !categoryInput ||
                !categoryInput.value ||
                !categories[categoryInput.value]
            ) {
                e.preventDefault();
                alert('Please select a help category before submitting.');
                if (categorySelect) {
                    categorySelect.focus();
                }
                return false;
            }
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML =
                    '<i class="fas fa-spinner fa-spin mr-1"></i> Submitting...';
            }
        });
    }
    const replyForm = document.getElementById('helpReplyForm');
    const replyTicketNumber = document.getElementById('replyTicketNumber');
    const replyRemark = document.getElementById('reply_remark');
    const replyStatus = document.getElementById('reply_status');
    const replySubmitButton = document.getElementById('submit-reply-btn');
    document.querySelectorAll('.open-reply-modal').forEach(function (button) {
        button.addEventListener('click', function () {
            const ticketNumber = this.dataset.ticket;
            const replyUrl = this.dataset.replyUrl;
            const currentStatus = this.dataset.status || 'open';
            if (!ticketNumber || !replyUrl || !replyForm) {
                alert('Ticket information is missing.');
                return;
            }
            replyForm.action = replyUrl;
            replyTicketNumber.textContent = ticketNumber;
            replyForm.reset();
            if (replyStatus) {
                replyStatus.value = currentStatus;
            }
            const attachmentPreview =
                document.getElementById('reply-attachment-preview');
            if (attachmentPreview) {
                attachmentPreview.innerHTML = '';
            }
            if (replySubmitButton) {
                replySubmitButton.disabled = false;
                replySubmitButton.innerHTML =
                    '<i class="fas fa-paper-plane mr-1"></i> Submit Reply';
            }
            $('#helpReplyModal').modal('show');
        });
    });
    if (replyForm) {
        replyForm.addEventListener('submit', function (e) {
            if (!replyRemark || !replyRemark.value.trim()) {
                e.preventDefault();
                alert('Please enter your reply.');
                if (replyRemark) {
                    replyRemark.focus();
                }
                return false;
            }
            if (replyStatus && !replyStatus.value) {
                e.preventDefault();
                alert('Please select ticket status.');
                replyStatus.focus();
                return false;
            }
            if (replySubmitButton) {
                replySubmitButton.disabled = true;
                replySubmitButton.innerHTML =
                    '<i class="fas fa-spinner fa-spin mr-1"></i> Sending Reply...';
            }
        });
    }
});
</script>
@endpush