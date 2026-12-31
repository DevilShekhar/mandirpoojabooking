
@extends('admin.layouts.app')
@section('title', 'My Booking Details')
@section('content')
@canany(['my-tickit-booking.details', 'all-tickit-booking.details'])
@php
    $firstBooking = $bookings->first();
        $canCompleteTicket = $bookings->isNotEmpty()
        && $bookings->every(function ($booking) {
            return $booking->booking_status === 'confirmed'
                && $booking->payment_status === 'paid';
        });

    $isTicketCompleted = $bookings->isNotEmpty() && $bookings->every(function ($booking) {
        return $booking->booking_status === 'completed';
    });
    $isNotReached = $bookings->contains(function ($booking) {
        return $booking->booking_status === 'not_reached';
    });
    $cancellationStatus = $existingCancellation->cancellation_status ?? null;
    $actorType = $cancellationPolicy['actor_type'] ?? 'customer';
    $statusClass = 'status-secondary';
    if ($cancellationStatus === 'pending') {
        $statusClass = 'status-pending';
    } elseif (in_array($cancellationStatus, ['approved', 'cancelled'], true)) {
        $statusClass = 'status-success';
    } elseif ($cancellationStatus === 'rejected') {
        $statusClass = 'status-danger';
    }
    $isCustomer = $actorType === 'customer';
    $isAdminCancellation = in_array(
        $actorType,
        ['admin', 'super_admin', 'temple_manager'],
        true
    );
@endphp
<style>
    .booking-details-page {
        color: #343a40;
    }
    .booking-details-page .card {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
        margin-bottom: 24px;
        background: #fff;
    }
    .booking-details-page .card-header {
        background: #FFF6E6;
        border-bottom: 1px solid #D3AE41;
        padding: 16px 20px;
    }
    .booking-details-page .card-header h5 {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
        color: #610233;
    }
    .booking-alert.booking-alert-info.mb-3 h4 {
        color: #610233;
    }
    .booking-details-page .card-body {
        padding: 22px;
    }
    .detail-label {
        display: block;
        color: #777f8b;
        font-size: 12px;
        margin-bottom: 6px;
        font-weight: 500;
        text-transform: uppercase;
    }
    .detail-value {
        color: #252b36;
        font-size: 14px;
        font-weight: 600;
        word-break: break-word;
    }
    .booking-details-page .table thead th {
        background: #f8f9fa;
        color: #424b57;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 13px 12px;
    }
    .booking-details-page .table tbody td,
    .booking-details-page .table tfoot th {
        padding: 13px 12px;
        vertical-align: middle;
        font-size: 13px;
    }
    .booking-details-page .table tfoot {
        background: #f8f9fa;
    }
    .booking-details-page .badge {
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
    }
    .status-success {
        background: #e8f5ed;
        color: #21834a;
    }
    .status-pending {
        background: #610233;
        color: #FFF6E6;
    }
    .status-danger {
        background: #fdebec;
        color: #c43d45;
    }
    .status-secondary {
        background: #f0f1f3;
        color: #555e6b;
    }
    .policy-box {
        border: 1px solid #e5e7eb;
        background: #fff;
        border-radius: 7px;
        padding: 20px;
    }
    .policy-value {
        font-size: 17px;
        font-weight: 600;
        color: #303744;
        margin-top: 5px;
    }

    .refund-value {
        color: #21834a;
    }

    .booking-alert {
        border: 1px solid #e5e7eb;
        background: #f8f9fa;
        color: #424b57;
        border-radius: 6px;
        padding: 15px 18px;
    }

    .booking-alert-success {
        background: #f5faf6;
        border-color: #dcecdf;
    }

    .booking-alert-danger {
        background: #fff7f7;
        border-color: #f1dada;
    }

    .booking-alert-info {
        background: #f7f9fc;
        border-color: #e0e5ec;
    }

    .policy-note {
        color: #777f8b;
        font-size: 12px;
    }

    .aadhaar-thumbnail {
        width: 65px;
        height: 55px;
        object-fit: cover;
        border-radius: 5px;
        border: 1px solid #dedede;
        cursor: pointer;
    }

    .aadhaar-view-button {
        border: none;
        padding: 0;
        background: transparent;
        cursor: pointer;
    }

    .aadhaar-modal {
        display: none;
        position: fixed;
        z-index: 99999;
        inset: 0;
        background: rgba(0,0,0,.82);
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .aadhaar-modal.show {
        display: flex;
    }

    .aadhaar-modal-content {
        position: relative;
        max-width: 850px;
        width: 100%;
        max-height: 90vh;
        background: #fff;
        border-radius: 8px;
        padding: 15px;
        text-align: center;
    }

    .aadhaar-modal-content img {
        max-width: 100%;
        max-height: 75vh;
        object-fit: contain;
        display: block;
        margin: auto;
    }

    .aadhaar-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .aadhaar-modal-close {
        border: none;
        background: transparent;
        font-size: 27px;
        cursor: pointer;
    }

    .booking-details-page .form-control {
        border-radius: 5px;
        border-color: #dfe3e8;
    }

    .booking-details-page .btn {
        border-radius: 5px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 500;
    }

    @media(max-width: 767px) {
        .booking-details-page .card-body {
            padding: 15px;
        }
    }
    .cancel-popup {
        text-align: left;
        padding: 5px 2px;
    }
    .cancel-popup-icon {
        width: 62px;
        height: 62px;
        background: #fbeaf0;
        color: #700039;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        margin: 0 auto 12px;
    }
    .cancel-popup-heading {
        text-align: center;
        color: #65002f;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 5px;
    }
    .cancel-popup-subtitle {
        text-align: center;
        color: #777;
        font-size: 13px;
        margin-bottom: 22px;
    }
    .cancel-popup-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #343a40;
        margin-bottom: 9px;
        text-align: left;
    }
    .cancel-reasons {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cancel-reason-option {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 44px;
        border: 1px solid #e5e5e5;
        border-radius: 9px;
        padding: 5px 10px;
        cursor: pointer;
        font-size: 12px;
        color: #303030;
        margin: 0;
        text-align: left;
    }
    .cancel-reason-option input {
        width: 17px;
        height: 17px;
        accent-color: #700039;
        flex-shrink: 0;
    }
    .cancel-reason-option .reason-icon {
        width: 29px;
        height: 29px;
        border-radius: 7px;
        background: #fbe5ec;
        color: #700039;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cancel-reason-option:has(input:checked) {
        border-color: #800044;
        background: #fff0f5;
    }
    .cancel-description {
        width: 100%;
        min-height: 85px;
        padding: 11px;
        border: 1px solid #dfe3e8;
        border-radius: 8px;
        resize: vertical;
        font-size: 13px;
        outline: none;
        box-sizing: border-box;
    }
    .cancel-description:focus {
        border-color: #800044;
        box-shadow: 0 0 0 2px rgba(128,0,68,.10);
    }
    .cancel-char-counter {
        text-align: right;
        color: #777;
        font-size: 11px;
        margin-top: 5px;
    }
    .cancel-popup-swal {
        width: 580px !important;
        max-width: 95% !important;
        border-radius: 14px !important;
    }
    @media(max-width: 576px) {
        .cancel-popup-heading {
            font-size: 20px;
        }
        .cancel-reason-option {
            font-size: 11px;
        }
    }
    .btn.download-ticket {
        border-radius: 5px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 500;
        color: #fff;
        background: #610233;
    }
    .btn.download-ticket:hover {
    background: #D3AE41 !important;
    border-color: #D3AE41 !important;
    color: #610233 !important;
    box-shadow: 0 5px 12px rgba(211, 174, 65, 0.3);
    transform: translateY(-2px);
}
</style>

<div class="container-fluid py-4 booking-details-page">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2 class="mb-1">Booking Details</h2>
            <p class="text-muted mb-0">
                View ticket booking and member information.
            </p>
        </div>
        <div class="d-flex flex-wrap" style="gap:10px;">
            @can('my-download-tickit-booking')
            <a href="{{ route('admin.my-tickit-booking.download',['orderId' => $firstBooking->razorpay_order_id]) }}"  class="btn download-ticket">
                <i class="fas fa-file-pdf mr-1"></i>
                Download Ticket
            </a>
            @endcan
            <a href="{{ route('admin.my-tickit-booking') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Back to My Bookings
            </a>
        </div>
    </div>
    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>

        </div>
    @endif

    {{-- Error Messages --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">

            <strong>Please check the following:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>

        </div>
    @endif

    {{-- Booking Summary --}}
    <div class="card">

        <div class="card-header">
            <h5>Booking Summary</h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-4 mb-4">
                    <span class="detail-label">Booking Reference</span>

                    <div class="detail-value">
                        {{ $firstBooking->booking_reference }}
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <span class="detail-label">Razorpay Order ID</span>

                    <div class="detail-value">
                        {{ $firstBooking->razorpay_order_id }}
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <span class="detail-label">Temple</span>

                    <div class="detail-value">
                        {{ optional($firstBooking->temple)->name ?? 'N/A' }}
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <span class="detail-label">Visit Date</span>

                    <div class="detail-value">
                        {{ $firstBooking->booking_date
                            ? \Illuminate\Support\Carbon::parse($firstBooking->booking_date)->format('d-m-Y')
                            : 'N/A' }}
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <span class="detail-label">Booking Created At</span>

                    <div class="detail-value">
                        {{ $firstBooking->created_at
                            ? \Illuminate\Support\Carbon::parse($firstBooking->created_at)->format('d-m-Y h:i A')
                            : 'N/A' }}
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <span class="detail-label">Total Members</span>

                    <div class="detail-value">
                        {{ $bookings->count() }}
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <span class="detail-label">Total Amount</span>

                    <div class="detail-value refund-value">
                        ₹{{ number_format($totalAmount, 2) }}
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <span class="detail-label">Payment Status</span>

                    @php
                        $paymentClass = in_array(
                            $firstBooking->payment_status,
                            ['refunded', 'partially_refunded'],
                            true
                        ) ? 'status-pending' : 'status-success';
                    @endphp

                    <span class="badge {{ $paymentClass }}">
                        {{ ucfirst(str_replace('_', ' ', $firstBooking->payment_status)) }}
                    </span>
                </div>

                <div class="col-md-4 mb-3">
                    <span class="detail-label">Booking Status</span>

                    <span class="badge
                        {{ $firstBooking->booking_status === 'cancel_requested'
                            ? 'status-pending'
                            : ($firstBooking->booking_status === 'cancelled'
                                ? 'status-danger'
                                : 'status-success') }}">

                        {{ ucfirst(str_replace('_', ' ', $firstBooking->booking_status)) }}

                    </span>
                </div>

            </div>

        </div>
    </div>
    {{-- Ticket OTP Verification --}}
    <div class="card mt-4">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5>
                <i class="fas fa-shield-alt"></i>
                Ticket OTP Verification
            </h5>

            @if($isTicketCompleted)
                <span class="badge status-success">Completed</span>
            @else
                <span class="badge status-pending">Pending Verification</span>
            @endif
        </div>

        <div class="card-body">

            @can('ticket-otp.show')
                <div class="booking-alert booking-alert-info mb-3">
                    <span class="detail-label">Ticket OTP</span>
                    <h4 class="mb-0">
                        {{ $firstBooking->ticket_otp ?? 'N/A' }}
                    </h4>
                </div>
            @endcan

            <div class="row">

                <div class="col-md-6 mb-3">
                    <span class="detail-label">Booking Reference</span>
                    <div class="detail-value">
                        {{ $firstBooking->booking_reference ?? 'N/A' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <span class="detail-label">Payment Status</span>
                    <div class="detail-value">
                        {{ ucfirst($firstBooking->payment_status ?? 'N/A') }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <span class="detail-label">Booking Status</span>
                    <div class="detail-value">
                        {{ ucfirst($firstBooking->booking_status ?? 'N/A') }}
                    </div>
                </div>

                @if($isTicketCompleted)

                    <div class="col-md-6 mb-3">
                        <span class="detail-label">Completed At</span>
                        <div class="detail-value">
                            {{ $firstBooking->completed_at
                                ? \Carbon\Carbon::parse($firstBooking->completed_at)->format('d-m-Y h:i A')
                                : 'N/A' }}
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <span class="detail-label">OTP Verified At</span>
                        <div class="detail-value">
                            {{ $firstBooking->ticket_otp_verified_at
                                ? \Carbon\Carbon::parse($firstBooking->ticket_otp_verified_at)->format('d-m-Y h:i A')
                                : 'N/A' }}
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <span class="detail-label">OTP Verified By</span>
                        <div class="detail-value">
                            {{ $firstBooking->ticketOtpVerifiedBy?->name ?? 'N/A' }}
                        </div>
                    </div>

                @endif

            </div>

            <hr>

            @if($isTicketCompleted)

                <div class="booking-alert booking-alert-success">
                    <i class="fas fa-check-circle"></i>
                    Ticket booking successfully completed after OTP verification.
                </div>

            @elseif($canCompleteTicket)

                @can('complete-tickit-booking')
                    <p class="text-muted">
                        Customer must provide the six-digit OTP received
                        in their ticket booking confirmation email.
                    </p>

                    <button type="button"
                        class="btn btn-success"
                        id="markTicketCompleted">
                        <i class="fas fa-check-circle"></i>
                        Mark as Completed
                    </button>
                @endcan

            @else

                <div class="booking-alert booking-alert-danger">
                    Booking must be confirmed and payment must be paid
                    before completion.
                </div>

            @endif

        </div>
    </div>

    @if(!auth()->user()->hasRole('Darshan Verification Officer') && !$isTicketCompleted && !$isNotReached)
        {{-- Ticket Cancellation --}}
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5>Ticket Cancellation</h5>

                @if($existingCancellation)
                    <span class="badge {{ $statusClass }}">
                        {{ in_array($cancellationStatus, ['approved', 'cancelled'], true)
                            ? 'Cancelled'
                            : ucfirst($cancellationStatus) }}
                    </span>
                @endif

            </div>

            <div class="card-body">

                {{-- Existing Cancellation Details --}}
                @if($existingCancellation)

                    <div class="booking-alert booking-alert-info">

                        <h6 class="font-weight-bold mb-3">
                            Cancellation Request Details
                        </h6>

                        <div class="row">

                            <div class="col-md-4 mb-3">
                                <span class="detail-label">Cancellation Status</span>

                                <div class="detail-value">
                                    {{ in_array($existingCancellation->cancellation_status, ['approved', 'cancelled'], true)
                                        ? 'Cancelled'
                                        : ucfirst($existingCancellation->cancellation_status) }}
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <span class="detail-label">Total Amount</span>

                                <div class="detail-value">
                                    ₹{{ number_format((float) $existingCancellation->total_amount, 2) }}
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <span class="detail-label">Deduction Percentage</span>

                                <div class="detail-value">
                                    {{ number_format((float) $existingCancellation->deduction_percentage, 2) }}%
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <span class="detail-label">Refund Percentage</span>

                                <div class="detail-value">
                                    {{ number_format((float) $existingCancellation->refund_percentage, 2) }}%
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <span class="detail-label">Refund Amount</span>

                                <div class="detail-value refund-value">
                                    ₹{{ number_format((float) $existingCancellation->refund_amount, 2) }}
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <span class="detail-label">Refund Status</span>

                                <div class="detail-value">
                                    {{ ucfirst(str_replace('_', ' ', $existingCancellation->refund_status ?? 'N/A')) }}
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <span class="detail-label">Request Date</span>

                                <div class="detail-value">
                                    {{ $existingCancellation->requested_at
                                        ? \Illuminate\Support\Carbon::parse($existingCancellation->requested_at)->format('d-m-Y h:i A')
                                        : 'N/A' }}
                                </div>
                            </div>

                            @if(!empty($existingCancellation->razorpay_refund_id))

                                <div class="col-md-12 mb-3">

                                    <span class="detail-label">Razorpay Refund ID</span>

                                    <div class="detail-value">
                                        {{ $existingCancellation->razorpay_refund_id }}
                                    </div>

                                </div>

                            @endif

                        </div>

                        @if(!empty($existingCancellation->refund_error))

                            <div class="booking-alert booking-alert-danger mb-3">
                                {{ $existingCancellation->refund_error }}
                            </div>

                        @endif

                        @if($existingCancellation->cancellation_category || $existingCancellation->cancellation_reason)

                        <hr>
                        @if($existingCancellation->cancellation_category)
                            <span class="detail-label">Cancellation Category</span>

                            <div class="detail-value">
                                {{ $existingCancellation->cancellation_category }}
                            </div>
                        @endif
                        @if($existingCancellation->cancellation_reason)
                            <span class="detail-label mt-2">Cancellation Reason</span>

                            <div class="detail-value">
                                {{ $existingCancellation->cancellation_reason }}
                            </div>
                        @endif

                    @endif

                    </div>

                    @if($cancellationStatus === 'pending')

                        <div class="booking-alert mt-3">
                            Your cancellation request is waiting for approval.
                        </div>

                    @elseif($cancellationStatus === 'approved')

                        <div class="booking-alert booking-alert-success mt-3">

                            Your ticket booking has been cancelled.

                            Refund Status:

                            <strong>
                                {{ ucfirst(str_replace('_', ' ', $existingCancellation->refund_status ?? 'processing')) }}
                            </strong>

                        </div>

                    @elseif($cancellationStatus === 'cancelled')

                        <div class="booking-alert booking-alert-success mt-3">
                            Your ticket booking has been cancelled.
                        </div>

                    @elseif($cancellationStatus === 'rejected')

                        <div class="booking-alert booking-alert-danger mt-3">
                            Your cancellation request was rejected.
                        </div>

                    @endif

                @else

                    {{-- Cancellation Policy --}}
                    <div class="policy-box mb-4">

                        <h6 class="font-weight-bold mb-3">
                            Cancellation & Refund Policy
                        </h6>

                        {{-- Role-Based Policy --}}
                        <div class="booking-alert booking-alert-info mb-4">

                            @if($isCustomer)

                                <strong>Customer Cancellation Policy</strong>

                                <p class="mb-0 mt-2">
                                    Cancellation is allowed only within 72 hours
                                    of booking creation. Refund is calculated
                                    according to the applicable refund slab.
                                </p>

                            @elseif($isAdminCancellation)

                                <strong>Administrative Cancellation Policy</strong>

                                <p class="mb-0 mt-2">
                                    Admin, Super Admin and Temple Manager are
                                    eligible for a 100% refund when cancelling
                                    a booking.
                                </p>

                            @endif

                        </div>

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <span class="detail-label">
                                    Booking Created At
                                </span>

                                <div class="policy-value">
                                    {{ $cancellationPolicy['booking_created_at'] }}
                                </div>

                            </div>

                            <div class="col-md-4 mb-3">

                                <span class="detail-label">
                                    Time Since Booking Created
                                </span>

                                <div class="policy-value">
                                    {{ number_format($cancellationPolicy['elapsed_hours'], 2) }}
                                    Hours
                                </div>

                            </div>

                            <div class="col-md-4 mb-3">

                                <span class="detail-label">
                                    Applicable Policy Slab
                                </span>

                                <div class="policy-value">
                                    {{ $cancellationPolicy['policy_slab'] ?: 'Not Applicable' }}
                                </div>

                            </div>

                            <div class="col-md-4 mb-3">

                                <span class="detail-label">
                                    Deduction Percentage
                                </span>

                                <div class="policy-value">
                                    {{ number_format((float) $cancellationPolicy['deduction_percentage'], 2) }}%
                                </div>

                            </div>

                            <div class="col-md-4 mb-3">

                                <span class="detail-label">
                                    Refund Percentage
                                </span>

                                <div class="policy-value refund-value">
                                    {{ number_format((float) $cancellationPolicy['refund_percentage'], 2) }}%
                                </div>

                            </div>

                            <div class="col-md-4 mb-3">

                                <span class="detail-label">
                                    Refund Amount
                                </span>

                                <div class="policy-value refund-value">
                                    ₹{{ number_format((float) $cancellationPolicy['refund_amount'], 2) }}
                                </div>

                            </div>

                            <div class="col-md-4 mb-3">

                                <span class="detail-label">
                                    Deduction Amount
                                </span>

                                <div class="policy-value">
                                    ₹{{ number_format((float) $cancellationPolicy['deduction_amount'], 2) }}
                                </div>

                            </div>

                        </div>

                        @if($isCustomer)

                        
                        @else

                            <div class="policy-note mt-3">
                                Administrative cancellations are eligible
                                for a full refund, regardless of booking age.
                            </div>

                        @endif

                    </div>

                    @if($canCancel)
                        <form id="ticketCancellationForm" action="{{ route('admin.my-tickit-booking.cancel-request', $firstBooking->razorpay_order_id) }}"  method="POST">
                            @csrf
                            <input  type="hidden" name="cancellation_category" id="cancellation_category" value="{{ old('cancellation_category') }}">
                            <input type="hidden" name="cancellation_reason" id="cancellation_reason" value="{{ old('cancellation_reason') }}">
                            <button type="submit" class="btn btn-danger">
                                @if($isCustomer)
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Request Cancellation
                                    ({{ $cancellationPolicy['refund_percentage'] }}% Refund)
                                @else
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Cancel Booking (100% Refund)
                                @endif
                            </button>
                        </form>
                    @else
                        <div class="booking-alert booking-alert-danger">
                            <strong>Cancellation Not Available</strong>
                            <p class="mb-0 mt-2">
                                {{ $cancellationPolicy['message'] }}
                            </p>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif
    {{-- Member Details --}}
    <div class="card">

        <div class="card-header">
            <h5>Member Details</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Member Name</th>
                            <th>Aadhaar Number</th>
                            <th>Aadhaar Photo</th>
                            <th>Ticket Type</th>
                            <th>Visitor Category</th>
                            <th>Age</th>
                            <th>Visit Date</th>
                            <th>Price</th>
                            <th>Payment Status</th>
                            <th>Booking Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($bookings as $booking)

                            @php

                                $aadhaarPhotoUrl = null;

                                if (!empty($booking->aadhaar_photo)) {

                                    $photoPath = $booking->aadhaar_photo;

                                    if (\Illuminate\Support\Str::startsWith(
                                        $photoPath,
                                        ['http://', 'https://']
                                    )) {

                                        $aadhaarPhotoUrl = $photoPath;

                                    } elseif (\Illuminate\Support\Str::startsWith(
                                        $photoPath,
                                        'storage/'
                                    )) {

                                        $aadhaarPhotoUrl = asset($photoPath);

                                    } else {

                                        $aadhaarPhotoUrl =
                                            \Illuminate\Support\Facades\Storage::url($photoPath);
                                    }
                                }

                            @endphp

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>
                                        {{ $booking->member_name ?? 'N/A' }}
                                    </strong>
                                </td>

                                <td>
                                    {{ $booking->aadhaar_number ?: 'N/A' }}
                                </td>

                                <td>

                                    @if($aadhaarPhotoUrl)

                                        <button
                                            type="button"
                                            class="aadhaar-view-button"
                                            onclick="openAadhaarModal(
                                                @js($aadhaarPhotoUrl),
                                                @js($booking->member_name)
                                            )"
                                        >

                                            <img
                                                src="{{ $aadhaarPhotoUrl }}"
                                                alt="Aadhaar Photo"
                                                class="aadhaar-thumbnail"
                                                loading="lazy"
                                            >

                                        </button>

                                    @else

                                        <span class="text-muted">
                                            Not Uploaded
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    {{ strtoupper($booking->ticket_type ?? 'N/A') }}
                                </td>

                                <td>
                                    {{ $booking->type ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $booking->age ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $booking->booking_date
                                        ? \Illuminate\Support\Carbon::parse($booking->booking_date)->format('d-m-Y')
                                        : 'N/A' }}
                                </td>

                                <td>
                                    ₹{{ number_format((float) $booking->price, 2) }}
                                </td>

                                <td>

                                    <span class="badge
                                        {{ in_array($booking->payment_status, ['refunded', 'partially_refunded'], true)
                                            ? 'status-pending'
                                            : 'status-success' }}">

                                        {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}

                                    </span>

                                </td>

                                <td>

                                    <span class="badge
                                        {{ $booking->booking_status === 'cancelled'
                                            ? 'status-danger'
                                            : ($booking->booking_status === 'cancel_requested'
                                                ? 'status-pending'
                                                : 'status-success') }}">

                                        {{ ucfirst(str_replace('_', ' ', $booking->booking_status)) }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="text-center">
                                    No booking members found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    <tfoot>

                        <tr>

                            <th colspan="8" class="text-right">
                                Total Amount
                            </th>

                            <th>
                                ₹{{ number_format($totalAmount, 2) }}
                            </th>

                            <th colspan="2"></th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>
    </div>

</div>

{{-- Aadhaar Image Modal --}}
<div
    id="aadhaarImageModal"
    class="aadhaar-modal"
    role="dialog"
    aria-modal="true"
    onclick="closeAadhaarModalOnBackdrop(event)"
>

    <div class="aadhaar-modal-content">

        <div class="aadhaar-modal-header">

            <h5 id="aadhaarModalTitle">
                Aadhaar Photo
            </h5>

            <button
                type="button"
                class="aadhaar-modal-close"
                onclick="closeAadhaarModal()"
                aria-label="Close"
            >
                &times;
            </button>

        </div>

        <img
            id="aadhaarFullImage"
            src=""
            alt="Full Aadhaar Photo"
        >

    </div>

</div>

{{-- SweetAlert --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('ticketCancellationForm');
        if (!form) return;
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const hiddenCategory = document.getElementById('cancellation_category');
            const hiddenReason = document.getElementById('cancellation_reason');
            const result = await Swal.fire({
                html: `
                    <div class="cancel-popup">
                        <div class="cancel-popup-icon">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h3 class="cancel-popup-heading">
                            Request Ticket Cancellation
                        </h3>
                        <p class="cancel-popup-subtitle">
                            Please let us know the reason for cancelling your booking.
                        </p>
                        <label class="cancel-popup-label">
                            Cancellation Category <span style="color:red">*</span>
                        </label>
                        <div class="cancel-reasons">
                            <label class="cancel-reason-option">
                                <input type="radio" name="cancel_popup_type"   value="Change in my plan / schedule">
                                <span class="reason-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </span>
                                <span>Change in my plan / schedule</span>
                            </label>
                            <label class="cancel-reason-option">
                                <input type="radio" name="cancel_popup_type"  value="Health issue / emergency">
                                <span class="reason-icon">
                                    <i class="fas fa-briefcase-medical"></i>
                                </span>
                                <span>Health issue / emergency</span>
                            </label>
                            <label class="cancel-reason-option">
                                <input type="radio" name="cancel_popup_type" value="Booked by mistake / wrong details">
                                <span class="reason-icon">
                                    <i class="fas fa-rupee-sign"></i>
                                </span>
                                <span>Booked by mistake / wrong details</span>
                            </label>
                            <label class="cancel-reason-option">
                                <input type="radio" name="cancel_popup_type" value="Not able to attend">
                                <span class="reason-icon">
                                    <i class="fas fa-users"></i>
                                </span>
                                <span>Not able to attend</span>
                            </label>
                            <label class="cancel-reason-option">
                                <input type="radio" name="cancel_popup_type" value="Change in location / travel issue">
                                <span class="reason-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </span>
                                <span>Change in location / travel issue</span>
                            </label>
                            <label class="cancel-reason-option">
                                <input type="radio" name="cancel_popup_type" value="Other">
                                <span class="reason-icon">
                                    <i class="fas fa-ellipsis-h"></i>
                                </span>
                                <span>Other (please specify)</span>
                            </label>
                        </div>
                        <div style="margin-top:20px;">
                            <label class="cancel-popup-label">
                                Please specify the reason
                                <span style="color:red">*</span>
                            </label>
                            <textarea id="cancel_popup_description" class="cancel-description"  maxlength="500" placeholder="Enter your cancellation reason here..."></textarea>
                            <div class="cancel-char-counter">
                                <span id="cancelPopupCharCount">0</span> / 500
                            </div>
                        </div>
                    </div>
                `,
                customClass: {
                    popup: 'cancel-popup-swal'
                },
                showCancelButton: true,
                confirmButtonText:
                    '<i class="far fa-times-circle"></i> Submit Cancellation Request',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#700039',
                cancelButtonColor: '#777',
                buttonsStyling: true,
                didOpen: function () {
                    const textarea = document.getElementById(
                        'cancel_popup_description'
                    );
                    const counter = document.getElementById(
                        'cancelPopupCharCount'
                    );
                    textarea.addEventListener('input', function () {
                        counter.textContent = this.value.length;
                    });
                },
                preConfirm: function () {
                    const selectedCategory = document.querySelector(
                        'input[name="cancel_popup_type"]:checked'
                    );
                    const description = document.getElementById(
                        'cancel_popup_description'
                    );
                    if (!selectedCategory) {
                        Swal.showValidationMessage(
                            'Please select a cancellation category.'
                        );
                        return false;
                    }
                    const reasonText = description.value.trim();
                    if (!reasonText) {
                        Swal.showValidationMessage(
                            'Please enter your cancellation reason.'
                        );
                        description.focus();
                        return false;
                    }
                    if (reasonText.length < 3) {
                        Swal.showValidationMessage(
                            'Please enter at least 3 characters.'
                        );
                        description.focus();
                        return false;
                    }
                    if (reasonText.length > 500) {
                        Swal.showValidationMessage(
                            'Cancellation reason cannot exceed 500 characters.'
                        );
                        return false;
                    }
                    return {
                        category: selectedCategory.value,
                        description: reasonText
                    };
                }
            });
            if (result.isConfirmed) {
                hiddenCategory.value = result.value.category;
                hiddenReason.value = result.value.description;
                HTMLFormElement.prototype.submit.call(form);
            }
        });
    });
    function openAadhaarModal(imageUrl, memberName) {
        const modal = document.getElementById('aadhaarImageModal');
        const image = document.getElementById('aadhaarFullImage');
        const title = document.getElementById('aadhaarModalTitle');
        image.src = imageUrl;
        title.textContent = memberName  ? 'Aadhaar Photo - ' + memberName : 'Aadhaar Photo';
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function closeAadhaarModal() {
        const modal = document.getElementById('aadhaarImageModal');
        const image = document.getElementById('aadhaarFullImage');
        modal.classList.remove('show');
        image.src = '';
        document.body.style.overflow = '';
    }
    function closeAadhaarModalOnBackdrop(event) {
        if (event.target.id === 'aadhaarImageModal') {
            closeAadhaarModal();
        }
    }
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeAadhaarModal();
        }
    });
</script>
@push('scripts')
<script>
    $(document).ready(function () {

        $('#markTicketCompleted').on('click', function () {

            Swal.fire({
                title: 'Ticket OTP Verification',
                text: 'Enter the six-digit OTP received by the customer.',
                icon: 'question',
                input: 'text',
                inputPlaceholder: 'Enter 6 Digit OTP',

                inputAttributes: {
                    maxlength: 6,
                    minlength: 6,
                    autocomplete: 'one-time-code',
                    inputmode: 'numeric'
                },

                showCancelButton: true,
                confirmButtonText: 'Verify & Complete',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#28a745',

                inputValidator: (value) => {
                    if (!value) {
                        return 'Please enter OTP.';
                    }

                    if (!/^[0-9]{6}$/.test(value)) {
                        return 'Please enter a valid 6-digit OTP.';
                    }
                }

            }).then((result) => {

                if (result.isConfirmed) {

                    let form = $('<form>', {
                        method: 'POST',
                        action: @json(route(
                            'admin.my-tickit-booking.complete',
                            ['orderId' => $firstBooking->razorpay_order_id]
                        ))
                    });

                    form.append($('<input>', {
                        type: 'hidden',
                        name: '_token',
                        value: @json(csrf_token())
                    }));

                    form.append($('<input>', {
                        type: 'hidden',
                        name: 'otp',
                        value: result.value
                    }));

                    $('body').append(form);
                    form.submit();
                }
            });
        });
    });
</script>
@endpush


@else

    @php abort(403); @endphp

@endcan

@endsection
