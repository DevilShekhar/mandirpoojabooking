@extends('admin.layouts.app')
@section('title', 'Puja Booking Details')
@section('content')
@php
    $currentUser = auth()->user();
    $isCustomer = $currentUser && $currentUser->hasRole('Customer') && (int) $currentUser->id === (int) $pujaBooking->user_id;
    $bookingStatus = strtolower($pujaBooking->booking_status ?? 'pending');
    $paymentStatus = strtolower($pujaBooking->payment_status ?? 'pending');
    $isCompleted = $bookingStatus === 'completed';
    $completedBy = $pujaBooking->completedBy;
    $completedAt = $pujaBooking->completed_at;
    $hasCompletionPermission = $currentUser && $currentUser->can('complete-puja-booking');
    $canCompletePuja = $bookingStatus === 'confirmed'
        && in_array($paymentStatus, ['paid', 'success', 'captured'], true);
    $isTempleManager = $currentUser && $currentUser->hasRole('Temple Manager')
        && \Illuminate\Support\Facades\DB::table('temple_user')
            ->where('temple_id', $pujaBooking->temple_id)
            ->where('user_id', $currentUser->id)
            ->exists();
    $isAssignedPandit = $currentUser && $currentUser->hasRole('Pandit')
        && (int) $pujaBooking->pandit_id === (int) $currentUser->id;
    $isPlatformAdmin = $currentUser && $currentUser->hasAnyRole(['Admin', 'Super Admin']);
    $canCancelByRole = $isCustomer || $isTempleManager || $isAssignedPandit || $isPlatformAdmin;

    // Cancellation window is calculated from booking created_at, not Puja schedule time.
    $bookingCreatedAt = $pujaBooking->created_at
        ? \Carbon\Carbon::parse($pujaBooking->created_at)->timezone(config('app.timezone'))
        : null;
    $elapsedHoursForCancellation = $bookingCreatedAt
        ? (now(config('app.timezone'))->getTimestamp() - $bookingCreatedAt->getTimestamp()) / 3600
        : null;

    $previewCancellationPercentage = 0;
    if ($isCustomer && $elapsedHoursForCancellation !== null && $elapsedHoursForCancellation >= 0 && $elapsedHoursForCancellation <= 72) {
        if ($elapsedHoursForCancellation >= 48) $previewCancellationPercentage = 10;
        elseif ($elapsedHoursForCancellation >= 24) $previewCancellationPercentage = 20;
        elseif ($elapsedHoursForCancellation >= 12) $previewCancellationPercentage = 30;
        elseif ($elapsedHoursForCancellation >= 6) $previewCancellationPercentage = 40;
        elseif ($elapsedHoursForCancellation >= 3) $previewCancellationPercentage = 60;
        elseif ($elapsedHoursForCancellation >= 1) $previewCancellationPercentage = 80;
        else $previewCancellationPercentage = 100;
    }

    $cancellationRequest = $canCancelByRole
        ? \App\Models\CustomerBookingCancellation::where('puja_booking_id', $pujaBooking->id)->latest('id')->first()
        : null;
    $bookingCanBeCancelled = !in_array($bookingStatus, ['cancelled', 'completed'], true);
    $customerWithinCancellationWindow = $elapsedHoursForCancellation !== null
        && $elapsedHoursForCancellation >= 0
        && $elapsedHoursForCancellation <= 72;
    $canRequestCancellation = $canCancelByRole
        && $bookingCanBeCancelled
        && !$cancellationRequest
        && (!$isCustomer || $customerWithinCancellationWindow);
    $bookingBadge = match ($bookingStatus) {
        'confirmed' => 'success',
        'cancelled', 'failed' => 'danger',
        'completed' => 'primary',
        default => 'warning',
    };
    $paymentBadge = match ($paymentStatus) {
        'paid', 'success', 'captured' => 'success',
        'partially_refunded' => 'info',
        'failed', 'refunded' => 'danger',
        default => 'warning',
    };
    $selectedProducts = $selectedProducts ?? collect();
    if (is_array($selectedProducts)) {
        $selectedProducts = collect($selectedProducts);
    }
@endphp
<div class="container-fluid puja-details-page">
    <div class="puja-page-heading d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <div class="puja-heading-title">
                <span class="puja-heading-icon"><i class="fas fa-om"></i></span>
                <div><h4 class="mb-1">Puja Booking Details</h4>
                    <p class="mb-0">
                        Booking: {{ $pujaBooking->booking_number ?: '#' . $pujaBooking->id }}
                    </p>
                    @if(auth()->user()->can('samgri-otp.show'))
                        @if(!empty($pujaBooking->samgri_otp) && $pujaBooking->samgri_otp_verified == 0)
                            <div class="samgri-otp-info mt-3">
                                <span class="otp-label text-white">
                                    <i class="fas fa-shield-alt"></i> Samgri OTP:
                                </span>
                                <strong class="text-white">{{ $pujaBooking->samgri_otp ?? 'N/A' }}</strong>
                            </div>
                        @elseif($pujaBooking->samgri_otp_verified == 1)
                            <div class="samgri-otp-info mt-3">
                                <span class="otp-label text-white">
                                    <i class="fas fa-check-circle"></i>
                                    Samgri Items Successfully Delivered
                                </span>
                            </div>
                        @endif
                    @endif
                    @if(auth()->user()->can('puja_completed-otp.show') && !empty($pujaBooking->puja_completed_otp))
                        <div class="samgri-otp-info mt-3">
                            <span class="otp-label text-white">
                                <i class="fas fa-shield-alt"></i>
                                Puja Completion OTP:
                            </span>
                            <strong class="text-white">
                                {{ $pujaBooking->puja_completed_otp }}
                            </strong>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <a href="{{ route('booking-puja-order.index') }}" class="btn puja-back-btn mt-2 mt-md-0">
            <i class="fas fa-arrow-left"></i> Back to Bookings
        </a>
    </div>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    @if($bookingStatus !== 'not_reached' && ($canCancelByRole || $cancellationRequest))
        <div class="card mb-4 puja-cancellation-card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Booking Cancellation</h5>
            </div>
            <div class="card-body">
                @if($cancellationRequest)
                    @php
                        $cancellationStatus = strtolower((string) ($cancellationRequest->status ?? 'cancelled'));
                        $refundStatus = strtolower((string) ($cancellationRequest->refund_status ?? 'not_required'));
                        $cancellationBadge = match ($cancellationStatus) {
                            'cancelled' => 'danger',
                            'approved' => 'success', // Existing records from the earlier approval workflow.
                            'rejected' => 'secondary',
                            default => 'warning',
                        };
                        $refundBadge = match ($refundStatus) {
                            'processed' => 'success',
                            'failed' => 'danger',
                            'not_required' => 'secondary',
                            default => 'warning',
                        };
                        $cancelledAtValue = $cancellationRequest->cancelled_at ?: $cancellationRequest->created_at;
                    @endphp
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <strong>Cancellation Status</strong>
                            <div>
                                <span class="badge badge-{{ $cancellationBadge }}">
                                    {{ $cancellationStatus === 'approved' ? 'Approved (Legacy)' : ucfirst($cancellationStatus) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Cancelled By</strong>
                            <div>
                                {{ $cancellationRequest->cancellation_role
                                    ?: ($cancellationRequest->cancelled_by ? 'User #' . $cancellationRequest->cancelled_by : 'Not recorded in older record') }}
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Refund Status</strong>
                            <div>
                                <span class="badge badge-{{ $refundBadge }}">
                                    {{ ucfirst(str_replace('_', ' ', $refundStatus)) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Cancellation Charge</strong>
                            <div>
                                {{ number_format((float) ($cancellationRequest->cancellation_percentage ?? 0), 2) }}%
                                (₹{{ number_format((float) ($cancellationRequest->cancellation_charge ?? 0), 2) }})
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Refund Amount</strong>
                            <div>₹{{ number_format((float) ($cancellationRequest->refund_amount ?? 0), 2) }}</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Cancelled At</strong>
                            <div>
                                {{ $cancelledAtValue ? \Carbon\Carbon::parse($cancelledAtValue)->format('d M Y, h:i A') : '-' }}
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <strong>Cancellation Reason</strong>
                        <p class="mb-0">{{ $cancellationRequest->cancellation_reason ?: '-' }}</p>
                    </div>
                    @if($cancellationRequest->review_notes)
                        <div class="mb-3">
                            <strong>Previous Admin Review Notes</strong>
                            <p class="mb-0">{{ $cancellationRequest->review_notes }}</p>
                        </div>
                    @endif
                    @if($cancellationRequest->razorpay_refund_id)
                        <div class="mb-3">
                            <strong>Razorpay Refund ID</strong>
                            <div>{{ $cancellationRequest->razorpay_refund_id }}</div>
                        </div>
                    @endif
                    @if($cancellationRequest->refund_error)
                        <div class="alert alert-danger mb-3">
                            <strong>Refund Error:</strong> {{ $cancellationRequest->refund_error }}
                        </div>
                    @endif
                    @if(in_array($refundStatus, ['processing', 'pending'], true))
                        <div class="alert alert-info mb-0">
                            The booking is cancelled. The refund of ₹{{ number_format((float) $cancellationRequest->refund_amount, 2) }} is pending or being processed.
                        </div>
                    @elseif($refundStatus === 'failed')
                        <div class="alert alert-danger mb-0">
                            The booking is cancelled, but the refund could not be confirmed. Please contact support. Do not submit another refund until the Razorpay payment and refund history have been checked.
                        </div>
                    @elseif($refundStatus === 'processed')
                        <div class="alert alert-success mb-0">
                            The booking is cancelled and the refund has been processed successfully.
                        </div>
                    @else
                        <div class="alert alert-secondary mb-0">
                            The booking is cancelled. No refund is due for this cancellation.
                        </div>
                    @endif
                @elseif(in_array($bookingStatus, ['cancelled', 'completed'], true))
                    <p class="text-muted mb-0">This booking cannot be cancelled because it is {{ $bookingStatus }}.</p>
                @elseif($isCustomer && $elapsedHoursForCancellation !== null && $elapsedHoursForCancellation > 72)
                    <div class="alert alert-warning mb-0">Cancellation is not allowed because more than 72 hours have passed since this booking was created.</div>
                @elseif($isCustomer && ($elapsedHoursForCancellation === null || $elapsedHoursForCancellation < 0))
                    <div class="alert alert-warning mb-0">Cancellation is not available because the booking creation time is missing or invalid.</div>
                @elseif($canRequestCancellation)
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <div class="text-muted mb-2 mb-md-0">
                            <p class="mb-1">Cancelling this booking will happen immediately after confirmation.</p>
                            @if($isCustomer)
                                <strong>Applicable cancellation charge: {{ $previewCancellationPercentage }}%</strong>
                            @else
                                <strong>Temple/Platform cancellation: 0% charge and 100% refund of the captured payment.</strong>
                            @endif
                        </div>
                        <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#cancelBookingModal">
                            <i class="fas fa-times-circle"></i> Cancel Booking
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @endif
    <div class="card mb-4 puja-booking-card mt-2">
        <div class="card-header">
            <h5 class="mb-0">Booking Information</h5>
        </div>
        <div class="card-body">
            <div class="puja-booking-summary">
                <div class="puja-booking-reference"><span class="puja-field-label">Booking Reference</span><strong>{{ $pujaBooking->booking_number ?: ('#' . $pujaBooking->id) }}</strong><small><i class="far fa-calendar-alt"></i> Booked {{ $pujaBooking->created_at?->format('d M Y, h:i A') ?? '-' }}</small></div>
                <div class="puja-status-panel"><div><span class="puja-status-dot"></span><div><small>Booking Status</small><strong>{{ ucfirst($bookingStatus) }}</strong></div></div><div><span class="puja-status-dot payment-dot"></span><div><small>Payment Status</small><strong>{{ ucfirst($paymentStatus) }}</strong></div></div></div>
                <div class="puja-timeline"><div class="puja-timeline-step {{ in_array($bookingStatus, ['confirmed','completed']) ? 'is-done' : 'is-current' }}"><span><i class="fas fa-check"></i></span><strong>Booked</strong><small>{{ $pujaBooking->created_at?->format('d M Y') ?? '-' }}</small></div><div class="puja-timeline-step {{ in_array($paymentStatus, ['paid','success','captured']) ? 'is-done' : '' }}"><span><i class="fas fa-check"></i></span><strong>Payment {{ in_array($paymentStatus, ['paid','success','captured']) ? 'Confirmed' : 'Pending' }}</strong><small>{{ $pujaBooking->updated_at?->format('d M Y') ?? '-' }}</small></div><div class="puja-timeline-step {{ $bookingStatus === 'completed' ? 'is-done' : '' }}"><span><i class="fas fa-check"></i></span><strong>{{ $bookingStatus === 'completed' ? 'Puja Completed' : 'Puja Scheduled' }}</strong><small>{{ $pujaBooking->schedule_date?->format('d M Y') ?? '-' }}</small></div></div>
            </div>
            <div class="row puja-booking-extra">
                <div class="col-md-4 mb-3">
                    <strong>Booking Number</strong>
                    <div>{{ $pujaBooking->booking_number ?? '-' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <strong>Booking Status</strong>
                    <div>
                        <span class="badge badge-{{ $bookingBadge }}">
                            {{ ucfirst($bookingStatus) }}
                        </span>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <strong>Payment Status</strong>
                    <div>
                        <span class="badge badge-{{ $paymentBadge }}">
                            {{ ucfirst($paymentStatus) }}
                        </span>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <strong>Created</strong>
                    <div>{{ $pujaBooking->created_at?->format('d M Y, h:i A') ?? '-' }}</div>
                </div>
                <div class="col-md-4 mb-3">
                    <strong>Last Updated</strong>
                    <div>{{ $pujaBooking->updated_at?->format('d M Y, h:i A') ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-4 puja-customer-card">
        <div class="card-header">
            <h5 class="mb-0">Customer Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="fas fa-user"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Name</strong>
                        <div>{{ $pujaBooking->customer_name ?: ($pujaBooking->user?->name ?? '-') }}</div>
                    </div>
                </div>
                <div class="col-md-12 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="fas fa-envelope"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Email</strong>
                        <div>{{ $pujaBooking->customer_email ?: ($pujaBooking->user?->email ?? '-') }}</div>
                    </div>
                </div>
                <div class="col-md-12 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="fas fa-phone"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Mobile</strong>
                        <div>{{ $pujaBooking->customer_mobile ?: ($pujaBooking->user?->phone ?? $pujaBooking->user?->mobile ?? '-') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-4 puja-info-card">
        <div class="card-header">
            <h5 class="mb-0">Puja Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="fas fa-place-of-worship"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Temple</strong>
                        <div>{{ $pujaBooking->temple?->name ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="fas fa-om"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Deity</strong>
                        <div>{{ $pujaBooking->deity?->name ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="fas fa-fire-alt"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Puja</strong>
                        <div>{{ $pujaBooking->puja?->name ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="fas fa-box-open"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Package</strong>
                        <div>{{ $pujaBooking->package_name ?: ($pujaBooking->pujaPackage?->name ?? '-') }}</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="far fa-calendar-alt"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Schedule Date</strong>
                        <div>{{ $pujaBooking->schedule_date?->format('d M Y') ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="far fa-clock"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Schedule Time</strong>
                        <div>{{ $pujaBooking->schedule_time ? \Illuminate\Support\Carbon::parse($pujaBooking->schedule_time)->format('h:i A') : '-' }}</div>
                    </div>
                </div>
                <div class="col-md-4 mb-3 puja-detail-item">
                    <span class="puja-detail-icon"><i class="fas fa-users"></i></span>
                    <div class="puja-detail-copy">
                        <strong>Person Count</strong>
                        <div>{{ $pujaBooking->person_count ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card mb-4 puja-products-card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">

        <h5 class="mb-0">
                <i class="fas fa-shopping-basket"></i> Selected Products
            </h5>
            @can('samgri-otp.show')
                @if(is_null($pujaBooking->samgri_otp_verified_at))
                    <div class="samgri-otp-info">
                        <span class="otp-label">
                            <i class="fas fa-shield-alt"></i> Samgri OTP:
                        </span>

                        <strong>{{ $pujaBooking->samgri_otp ?? 'N/A' }}</strong>
                    </div>
                @else
                    <div class="samgri-otp-info">
                        <span class="otp-label text-success">
                            <i class="fas fa-check-circle"></i>
                            Items Successfully Delivered
                        </span>
                    </div>
                @endif
            @endcan

        </div>
        <div class="card-body table-responsive">
            @if($selectedProducts->isNotEmpty())
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th>Product ID</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $productsTotal = 0;
                        @endphp
                        @foreach($selectedProducts as $index => $product)
                            @php
                                $productName = data_get($product, 'product_name')
                                    ?? data_get($product, 'name')
                                    ?? data_get($product, 'title')
                                    ?? 'Product';
                                $productId = data_get($product, 'product_id')
                                    ?? data_get($product, 'id')
                                    ?? '-';
                                $quantity = max(0, (float) (
                                    data_get($product, 'quantity')
                                    ?? data_get($product, 'qty')
                                    ?? 1
                                ));
                                $unit = data_get($product, 'unit') ?? data_get($product, 'unit_name') ?? '-';
                                $unitPrice = (float) (
                                    data_get($product, 'unit_price')
                                    ?? data_get($product, 'price')
                                    ?? data_get($product, 'amount')
                                    ?? 0
                                );
                                $lineTotal = (float) (
                                    data_get($product, 'total')
                                    ?? data_get($product, 'subtotal')
                                    ?? data_get($product, 'line_total')
                                    ?? ($unitPrice * $quantity)
                                );
                                $productsTotal += $lineTotal;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $productName }}</td>
                                <td>{{ $productId }}</td>
                                <td>{{ $quantity }}</td>
                                <td>{{ $unit }}</td>
                                <td>₹{{ number_format($unitPrice, 2) }}</td>
                                <td>₹{{ number_format($lineTotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6" class="text-right">Selected Products Total</th>
                            <th>₹{{ number_format($productsTotal, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            @else
                <div class="alert alert-light border mb-0">
                    <i class="fas fa-info-circle"></i>
                    No selected products were found for this booking.
                </div>
            @endif
        </div>
    </div>
    <div class="card mb-4 puja-amount-card">
        <div class="card-header">
            <h5 class="mb-0">Amount Details</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach([
                    'Base Amount' => $pujaBooking->base_amount,
                    'Discount Amount' => $pujaBooking->discount_amount,                
                    'Samgri Amount' => $pujaBooking->addon_amount,       
                    'Total Amount' => $pujaBooking->total_amount,
                ] as $label => $amount)
                    <div class="col-md-3 col-sm-6 mb-3">
                        <strong>{{ $label }}</strong>
                        <div>₹{{ number_format((float) ($amount ?? 0), 2) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="card mb-4 puja-payment-card">
        <div class="card-header">
            <h5 class="mb-0">Payment Details</h5>
        </div>
        <div class="card-body table-responsive">
            @if(isset($bookingPayments) && $bookingPayments->isNotEmpty())
                @php
                    $hasFailureDetails = $bookingPayments->contains(function ($payment) {
                        return strtolower($payment->status ?? '') === 'failed' && (!empty($payment->error_description) || !empty($payment->error_reason) || !empty($payment->error_code));
                    });
                @endphp
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Order ID</th>
                            <th>Payment ID</th>
                            <th>Amount</th>
                            <th>Currency</th>
                            <th>Status</th>
                            <th>Date</th>
                            @if($hasFailureDetails)
                                <th>Failure Details</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bookingPayments as $index => $payment)
                            @php
                                $status = strtolower($payment->status ?? 'pending');
                                $paymentRowBadge = in_array(
                                    $status,
                                    ['paid', 'success', 'captured', 'completed'],true
                                )
                                    ? 'success'
                                    : ($status === 'refunded'
                                        ? 'info'
                                        : ($status === 'failed' ? 'danger' : 'warning'));
                                $failureDetail = $payment->error_description
                                    ?: $payment->error_reason
                                    ?: $payment->error_code;
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $payment->razorpay_order_id ?? '-' }}</td>
                                <td>{{ $payment->razorpay_payment_id ?? '-' }}</td>
                                <td>
                                    ₹{{ number_format(((float) ($payment->amount_paise ?? 0)) / 100, 2) }}
                                </td>
                                <td>{{ $payment->currency ?? 'INR' }}</td>
                                <td>
                                    <span class="badge badge-{{ $paymentRowBadge }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </td>
                                <td>{{ $payment->created_at?->format('d M Y, h:i A') ?? '-' }}</td>
                                @if($hasFailureDetails)
                                    <td>
                                        @if($status === 'failed' && !empty($failureDetail))
                                            {{ $failureDetail }}
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted mb-0">
                    No Razorpay payments are linked to this booking.
                </p>
            @endif
        </div>
    </div>
    @if($pujaBooking->booking_status !== 'not_reached')
    <div class="row">
        <div class="col-lg-12">
            <div class="card puja-completion-card mb-4">
                <div class="card-header puja-completion-header">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex align-items-center">
                            <div class="completion-header-icon">
                                <i class="fas fa-check-double"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Puja Completion Details</h5>
                                <p class="mb-0">
                                    Booking completion status and verification information
                                </p>
                            </div>
                        </div>
                        @if($isCompleted)
                            <span class="completion-status completed">
                                <i class="fas fa-check-circle"></i>
                                Completed
                            </span>
                        @else
                            <span class="completion-status pending">
                                <i class="fas fa-clock"></i>
                                Pending Completion
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($isCompleted)
                        <div class="completion-success-banner mb-4">
                            <div class="completion-success-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <div>
                                <h6>Puja Successfully Completed</h6>
                                <p class="mb-0">
                                    This puja booking has been marked as completed.
                                </p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="completion-info-box">
                                    <div class="completion-info-icon">
                                        <i class="fas fa-receipt"></i>
                                    </div>
                                    <div>
                                        <span>Booking Number</span>
                                        <strong>
                                            {{ $pujaBooking->booking_number ?: '#'.$pujaBooking->id }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="completion-info-box">
                                    <div class="completion-info-icon">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                    <div>
                                        <span>Completed By</span>
                                        <strong>
                                            {{ $completedBy?->name ?? 'N/A' }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="completion-info-box">
                                    <div class="completion-info-icon">
                                        <i class="fas fa-calendar-check"></i>
                                    </div>
                                    <div>
                                        <span>Completion Date</span>
                                        <strong>
                                            {{ $completedAt
                                                ? \Illuminate\Support\Carbon::parse($completedAt)->format('d M Y')
                                                : 'N/A' }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="completion-info-box">
                                    <div class="completion-info-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <span>Completion Time</span>
                                        <strong>
                                            {{ $completedAt
                                                ? \Illuminate\Support\Carbon::parse($completedAt)->format('h:i A')
                                                : 'N/A' }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="completion-info-box">
                                    <div class="completion-info-icon">
                                        <i class="fas fa-tasks"></i>
                                    </div>
                                    <div>
                                        <span>Booking Status</span>
                                        <strong class="text-success">
                                            {{ ucfirst($bookingStatus) }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-3">
                                <div class="completion-info-box">
                                    <div class="completion-info-icon">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                    <div>
                                        <span>Payment Status</span>
                                        <strong class="text-success">
                                            {{ ucfirst($paymentStatus) }}
                                        </strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row align-items-center">
                            <div class="col-lg-8 mb-3 mb-lg-0">
                                <div class="completion-pending-info">
                                    <div class="completion-pending-icon">
                                        <i class="fas fa-hourglass-half"></i>
                                    </div>
                                    <div>
                                        <h6>Puja Completion Pending</h6>
                                        <p class="mb-2">
                                            This booking has not yet been marked as completed.
                                        </p>
                                        <div class="completion-booking-meta">
                                            <span>
                                                <i class="fas fa-receipt"></i>
                                                {{ $pujaBooking->booking_number ?: '#'.$pujaBooking->id }}
                                            </span>
                                            <span>
                                                <i class="fas fa-calendar-alt"></i>
                                                {{ $pujaBooking->schedule_date?->format('d M Y') ?? 'Date not available' }}
                                            </span>
                                        </div>
                                        @if($bookingStatus !== 'confirmed')
                                            <small class="text-danger">
                                                Only confirmed bookings can be completed.
                                            </small>
                                        @elseif(!$canCompletePuja)
                                            <small class="text-danger">
                                                Payment must be successful before completion.
                                            </small>
                                        @endif
                                    </div>
                                    @can('puja_completed-otp.show')
                                        <div class="samgri-otp-info mt-3">
                                            <span class="otp-label">
                                                <i class="fas fa-shield-alt"></i>
                                                Puja Completion OTP:
                                            </span>

                                            <strong class="">
                                                {{ $pujaBooking->puja_completed_otp ?? 'N/A' }}
                                            </strong>
                                        </div>

                                        @if($pujaBooking->puja_completed_otp_at)
                                            <small class="text-muted d-block mt-1">
                                                <i class="fas fa-clock"></i>
                                                Generated:
                                                {{ $pujaBooking->puja_completed_otp_at->format('d M Y, h:i A') }}
                                            </small>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                            
                            <div class="col-lg-4 text-lg-right">

                                @if($hasCompletionPermission)

                                    @if($canCompletePuja)

                                        <form action="{{ route('booking-puja-order.complete', ['pujaBooking' => $pujaBooking->id]) }}"
                                            method="POST"
                                            id="completePujaBookingForm">

                                            @csrf

                                            <input type="hidden" name="otp" id="completion_otp">

                                            <button type="button"
                                                    class="btn btn-success completion-action-btn"
                                                    id="completePujaBookingBtn">

                                                <i class="fas fa-check-circle mr-1"></i>
                                                Mark as Completed

                                            </button>

                                        </form>

                                    @else

                                        <div class="completion-notice completion-notice-warning">
                                            <i class="fas fa-info-circle"></i>

                                            @if($bookingStatus !== 'confirmed')
                                                Only confirmed bookings can be completed.
                                            @else
                                                Payment must be paid, successful, or captured before completion.
                                            @endif
                                        </div>

                                    @endif

                                @else

                                    <div class="completion-notice completion-notice-muted">
                                        <i class="fas fa-lock"></i>
                                        You do not have permission to complete this booking.
                                    </div>

                                @endif

                            </div>

                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif
    <div class="card mb-4 puja-pandit-card">
        <div class="card-header">
            <h5 class="mb-0">Assigned Pandit Details</h5>
        </div>
        <div class="card-body">
            @if($pujaBooking->pandit)
                <div class="row">
                    <div class="col-md-4 mb-3 puja-detail-item">
                        <span class="puja-detail-icon"><i class="fas fa-user-tie"></i></span>
                        <div class="puja-detail-copy">
                            <strong>Pandit Name</strong>
                            <div>{{ $pujaBooking->pandit->name ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 puja-detail-item">
                        <span class="puja-detail-icon"><i class="fas fa-envelope"></i></span>
                        <div class="puja-detail-copy">
                            <strong>Email</strong>
                            @php
                            $panditEmail = $pujaBooking->pandit->email ?? null;
                                $maskedEmail = $panditEmail
                                    ? str_repeat('*', max(strlen(explode('@', $panditEmail)[0]) - 1, 1))
                                        . substr(explode('@', $panditEmail)[0], -1)
                                        . '@' . (explode('@', $panditEmail)[1] ?? '')
                                    : '-';
                            @endphp
                            <div class="d-flex align-items-center gap-2">
                                <span class="masked-contact"
                                    data-original="{{ $panditEmail ?? '-' }}"
                                    data-masked="{{ $maskedEmail }}"
                                    data-visible="false">
                                    {{ $maskedEmail }}
                                </span>
                                @if($panditEmail)
                                    <button type="button"
                                            class="btn btn-sm btn-link p-0 toggle-contact"
                                            title="View email"
                                            aria-label="View email">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 puja-detail-item">
                        <span class="puja-detail-icon"><i class="fas fa-phone"></i></span>
                        <div class="puja-detail-copy">
                            <strong>Mobile</strong>
                            @php
                                $panditMobile = $pujaBooking->pandit->phone
                                    ?? $pujaBooking->pandit->mobile
                                    ?? null;
                                $maskedMobile = $panditMobile
                                    ? str_repeat('*', max(strlen($panditMobile) - 3, 0))
                                        . substr($panditMobile, -3)
                                    : '-';
                            @endphp
                            <div class="d-flex align-items-center gap-2">
                                <span class="masked-contact"
                                    data-original="{{ $panditMobile ?? '-' }}"
                                    data-masked="{{ $maskedMobile }}"
                                    data-visible="false">
                                    {{ $maskedMobile }}
                                </span>
                                @if($panditMobile)
                                    <button type="button"
                                            class="btn btn-sm btn-link p-0 toggle-contact"
                                            title="View mobile"
                                            aria-label="View mobile">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-muted mb-0">
                    No Pandit assigned to this booking.
                </p>
            @endif
        </div>
    </div>
    <a href="{{ route('booking-puja-order.index') }}" class="btn btn-secondary mb-4">
        <i class="fas fa-arrow-left"></i> Back to Bookings
    </a>
</div>
@if($canRequestCancellation)
    <div class="modal fade" id="cancelBookingModal" tabindex="-1" role="dialog" aria-labelledby="cancelBookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form action="{{ route('customer-cancel-booking.store', $pujaBooking->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="cancelBookingModalLabel">Confirm Booking Cancellation</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <strong>Important:</strong> Your booking will be cancelled immediately after you submit this form.
                            @if($isCustomer)
                                A {{ $previewCancellationPercentage }}% cancellation charge will apply according to the time elapsed since this booking was created.
                            @else
                                Temple/Platform cancellation has a 0% cancellation charge and a 100% refund of the captured payment.
                            @endif
                        </div>
                        <div class="form-group">
                            <label for="cancellation_reason">Cancellation Reason <span class="text-danger">*</span></label>
                            <textarea name="cancellation_reason" id="cancellation_reason"
                                class="form-control @error('cancellation_reason') is-invalid @enderror"
                                rows="4" minlength="5" maxlength="2000"
                                placeholder="Please explain why you want to cancel this booking..." required>{{ old('cancellation_reason') }}</textarea>
                            @error('cancellation_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Keep Booking</button>
                        <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<style>
.puja-details-page{--puja-navy:#10264a;--puja-orange:#e88708;--puja-muted:#64748b;color:#172b4d;padding-bottom:28px}.puja-details-page .puja-page-heading{padding:8px 2px 18px;border-bottom:1px solid #e8edf5;gap:16px}.puja-heading-title{display:flex;align-items:center;gap:12px}.puja-heading-title h4{font-size:25px;font-weight:800;color:#fff;letter-spacing:-.4px}.puja-heading-title p{font-size:13px;color:#fff}.puja-heading-icon{width:42px;height:42px;display:grid;place-items:center;border-radius:13px;background:#fff0d8;color:var(--puja-orange);font-size:22px}.puja-back-btn{background:linear-gradient(135deg,#f5a623,#dc7900);border:0;color:white!important;border-radius:9px;padding:10px 16px;font-weight:700;box-shadow:0 4px 12px #e887082b}.puja-details-page>.card{border:1px solid #e8edf5;border-radius:13px;overflow:hidden;box-shadow:0 5px 18px rgba(16,38,74,.055);background:#fff;margin-bottom:18px!important}.puja-details-page .card-header{background:linear-gradient(100deg,#fff8ed,#fff);border-bottom:1px solid #f3e8d8;padding:14px 18px}.puja-details-page .card-header h5{font-size:15px;font-weight:800;color:var(--puja-navy);display:flex;align-items:center;gap:9px}.puja-details-page .card-header h5 i{color:var(--puja-orange)}.puja-details-page .card-body{padding:18px}.puja-details-page strong{color:#243b61}.puja-details-page .card-body .row>div>strong,.puja-details-page .card-body .row>div>div>strong{font-size:11px;text-transform:uppercase;letter-spacing:.45px;color:#73829a;display:block;margin-bottom:5px}.puja-details-page .card-body .row>div>div{font-size:13px;color:#142b50;overflow-wrap:anywhere}.puja-details-page .badge{padding:6px 10px;border-radius:20px;font-weight:700;font-size:11px}.puja-booking-card{background:linear-gradient(115deg,#fff 0%,#fffdf9 100%)}.puja-booking-summary{display:grid;grid-template-columns:1.05fr .8fr 1.5fr;gap:20px;align-items:center}.puja-booking-reference{display:flex;flex-direction:column;gap:8px}.puja-field-label{font-size:11px;color:#71819b;font-weight:700;text-transform:uppercase;letter-spacing:.6px}.puja-booking-reference strong{font-size:20px;line-height:1.3;overflow-wrap:anywhere;color:var(--puja-navy)}.puja-booking-reference small{font-size:12px;color:#667893}.puja-booking-reference small i{color:var(--puja-orange);margin-right:5px}.puja-status-panel{display:grid;gap:12px;padding:14px;background:#effbf5;border:1px solid #d2f1df;border-radius:10px}.puja-status-panel>div{display:flex;align-items:center;gap:10px}.puja-status-dot{width:12px;height:12px;flex:none;border-radius:50%;background:#16a34a;box-shadow:0 0 0 4px #d7f6e4}.puja-status-dot.payment-dot{background:#15803d}.puja-status-panel small{display:block;font-size:15px;font-weight:800;color:#64748b}.puja-status-panel strong{font-size:13px;color:#08783b}.puja-timeline{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));position:relative;gap:8px}.puja-timeline:before{content:'';position:absolute;top:13px;left:16%;right:16%;height:2px;background:#dce5ef}.puja-timeline-step{position:relative;z-index:1;display:flex;align-items:center;flex-direction:column;text-align:center;gap:6px}.puja-timeline-step>span{width:27px;height:27px;display:grid;place-items:center;border-radius:50%;background:#e6edf5;color:#8290a5;border:3px solid white;font-size:10px}.puja-timeline-step.is-done>span{background:#16a34a;color:#fff}.puja-timeline-step.is-current>span{background:#fff0d8;color:#d97706;border:2px solid #f4b54d}.puja-timeline-step strong{font-size:11px;line-height:1.3}.puja-timeline-step small{font-size:10px;color:#70809a}.puja-booking-extra{border-top:1px solid #eef1f6;margin-top:16px;padding-top:14px}.puja-details-page .puja-customer-card,.puja-details-page .puja-info-card{height:100%}.puja-details-page .puja-products-card table,.puja-details-page .puja-payment-card table{font-size:12px;margin-bottom:0}.puja-details-page .table thead th{background:#f3f6fa;color:#e40505;font-size:12px;font-weight:900;text-transform:uppercase;letter-spacing:.4px;border-bottom:1px solid #e2e8f0;padding:12px 10px;white-space:nowrap}.puja-details-page .table td{padding:11px 10px;vertical-align:middle;border-color:#edf1f6;color:#233a5d}.puja-details-page .table-striped tbody tr:nth-of-type(odd){background:#fbfcfe}.puja-details-page .table tfoot{background:#fff0d8;color:#8f350a}.puja-details-page .table tfoot th{padding:13px 10px;border-color:#f8e3c1}.puja-details-page .puja-amount-card .card-body>.row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin:0}.puja-details-page .puja-amount-card .card-body>.row>[class*="col-"]{max-width:none;width:auto;padding:12px;border:1px solid #edf1f6;border-radius:9px;margin:0!important;background:#fff}.puja-details-page .puja-amount-card .card-body>.row>[class*="col-"]:last-child{background:#fff1dc;border-color:#ffe0b0}.puja-details-page .puja-amount-card .card-body>.row>div>strong{font-size:10px}.puja-details-page .puja-amount-card .card-body>.row>div>div{font-size:16px;font-weight:800;color:#0f3974}.puja-details-page .puja-amount-card .card-body>.row>[class*="col-"]:last-child>div{font-size:20px;color:#9a3412}.puja-details-page .puja-products-card .card-body,.puja-details-page .puja-payment-card .card-body{overflow-x:auto}.puja-details-page .puja-pandit-card .card-body{background:linear-gradient(110deg,#fff,#fffdf8)}.puja-details-page .puja-cancellation-card{border-color:#f6d7d7}.puja-details-page .puja-cancellation-card .card-header{background:#fff6f6;border-color:#f8dddd}.puja-details-page .modal-content{border:0;border-radius:14px;overflow:hidden}.puja-details-page .btn{font-weight:600}.puja-details-page .alert{border-radius:10px}@media(min-width:992px){.puja-details-page{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:0 18px}.puja-details-page>.puja-page-heading,.puja-details-page>.alert,.puja-details-page>.puja-cancellation-card,.puja-details-page>.puja-booking-card,.puja-details-page>.puja-products-card,.puja-details-page>.puja-pandit-card,.puja-details-page> a.btn{grid-column:1/-1}.puja-details-page>.puja-customer-card{grid-column:span 5}.puja-details-page>.puja-info-card{grid-column:span 7}.puja-details-page>.puja-amount-card{grid-column:span 6}.puja-details-page>.puja-payment-card{grid-column:span 6}.puja-details-page>.puja-customer-card,.puja-details-page>.puja-info-card{align-self:stretch}.puja-details-page>.puja-customer-card .card-body,.puja-details-page>.puja-info-card .card-body{height:calc(100% - 49px)}}@media(max-width:991.98px){.puja-booking-summary{grid-template-columns:1fr 1fr}.puja-timeline{grid-column:1/-1}.puja-details-page .puja-amount-card .card-body>.row{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:575.98px){.puja-heading-title h4{font-size:20px}.puja-details-page .card-body{padding:13px}.puja-booking-summary{grid-template-columns:1fr}.puja-timeline{grid-column:auto;gap:3px}.puja-timeline-step strong{font-size:10px}.puja-details-page .puja-amount-card .card-body>.row{grid-template-columns:1fr 1fr}.puja-details-page .table{min-width:650px}.puja-details-page .puja-page-heading{align-items:flex-start!important}}
 .toggle-contact {color: #74304c;text-decoration: none;font-size: 15px;cursor: pointer;border: none;background: transparent;}.toggle-contact:hover {color: #a58b68;}.masked-contact {letter-spacing: 1px;overflow-wrap: anywhere;}
/* Exact reference-layout refinements */
.puja-details-page{max-width:100%;padding:18px 20px 30px;background:#f5f8fc;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:16px}
.puja-details-page .puja-page-heading{grid-column:1/-1;padding:20px;margin-bottom:0!important;border-bottom:0;align-items:center;background: #ea0505;border-radius: 10px;}
.puja-page-heading{position:relative;padding-top:22px!important}
.puja-heading-title{gap:10px}.puja-heading-icon{width:30px;height:30px;background:transparent;font-size:23px;border-radius:0;color:#e88708}
.puja-heading-title h4{font-size:23px;letter-spacing:-.5px;margin-bottom:2px!important}.puja-heading-title p{font-size:11px;margin:0!important}
.puja-back-btn{font-size:12px;padding:10px 15px}
.puja-details-page>.puja-booking-card{grid-column:1/-1;position:relative;background:linear-gradient(110deg,#fff 0%,#fffdf8 58%,#fff 100%)}
.puja-details-page>.puja-booking-card:before{content:'🛕';position:absolute;left:0;top:0;bottom:0;width:145px;display:flex;align-items:center;justify-content:center;font-size:65px;background:radial-gradient(circle at 55% 60%,#fff0c7 0,#fff8e7 52%,#fff 74%);border-right:1px solid #fff0d8}
.puja-details-page>.puja-booking-card .card-header{display:none}
.puja-details-page>.puja-booking-card .card-body{padding:20px 18px 20px 165px}
.puja-details-page .puja-booking-extra{display:none!important}
.puja-booking-summary{grid-template-columns:minmax(230px,1.1fr) minmax(160px,.75fr) minmax(300px,1.4fr);gap:18px}
.puja-booking-reference strong{font-size:19px}.puja-status-panel{padding:12px}.puja-timeline-step strong{font-size:11px}
.puja-details-page>.puja-customer-card{grid-column:span 5}.puja-details-page>.puja-info-card{grid-column:span 7}
.puja-details-page>.puja-products-card{grid-column:1/-1}
.puja-details-page>.puja-amount-card{grid-column:span 6}.puja-details-page>.puja-payment-card{grid-column:span 6}
.puja-details-page>.puja-pandit-card{grid-column:1/-1}
.puja-details-page .card-header{padding:12px 16px}.puja-details-page .card-header h5{font-size:14px}
.puja-details-page .puja-customer-card .card-header h5:before{content:'\f2bd'}
.puja-details-page .puja-info-card .card-header h5:before{content:'\f06d'}
.puja-details-page .puja-amount-card .card-header h5:before{content:'\f555'}
.puja-details-page .puja-payment-card .card-header h5:before{content:'\f09d'}
.puja-details-page .puja-pandit-card .card-header h5:before{content:'\f2bd'}
.puja-details-page .puja-customer-card .card-header h5:before,.puja-details-page .puja-info-card .card-header h5:before,.puja-details-page .puja-amount-card .card-header h5:before,.puja-details-page .puja-payment-card .card-header h5:before,.puja-details-page .puja-pandit-card .card-header h5:before{font-family:'Font Awesome 5 Free';font-weight:900;color:#e88708;font-size:17px;margin-right:2px}
.puja-details-page .puja-products-card .card-header h5:before{content:'\f07a';font-family:'Font Awesome 5 Free';font-weight:900;color:#e88708;font-size:17px}
.puja-details-page .puja-products-card .card-header h5 i{display:none}
.puja-details-page .puja-customer-card .card-body .row>div,.puja-details-page .puja-info-card .card-body .row>div{border-right:1px solid #edf1f6}
.puja-details-page .puja-amount-card .card-body>.row{grid-template-columns:repeat(4,minmax(0,1fr));gap:8px}
.puja-details-page .puja-amount-card .card-body>.row>[class*="col-"]{padding:10px 8px}
.puja-details-page .puja-payment-card .table{font-size:10px}
.puja-details-page .puja-payment-card .table td{padding:9px 7px}
@media(max-width:1199.98px){.puja-booking-summary{grid-template-columns:minmax(190px,1fr) minmax(150px,.8fr)}.puja-timeline{grid-column:1/-1}.puja-details-page>.puja-customer-card,.puja-details-page>.puja-info-card,.puja-details-page>.puja-amount-card,.puja-details-page>.puja-payment-card{grid-column:1/-1}}
@media(max-width:575.98px){.puja-details-page{padding:14px 10px}.puja-page-heading:before{left:10px}.puja-details-page>.puja-booking-card:before{display:none}.puja-details-page>.puja-booking-card .card-body{padding:14px}.puja-booking-summary{grid-template-columns:1fr}.puja-timeline{grid-column:auto}.puja-details-page .puja-amount-card .card-body>.row{grid-template-columns:repeat(2,minmax(0,1fr))}}

/* Field-level icons for Customer, Puja and Assigned Pandit details */
.puja-details-page .puja-detail-item{
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding-top:5px;
    padding-bottom:8px;
}
.puja-details-page .puja-detail-icon{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    flex:0 0 34px;
    width:34px;
    height:34px;
    border-radius:10px;
    color:#e88708;
    background:#fff2df;
    border:1px solid #ffe6c2;
    font-size:14px;
}
.puja-details-page .puja-detail-copy{
    min-width:0;
    flex:1;
}
.puja-details-page .puja-detail-copy>strong{
    display:block;
    margin:0 0 5px;
    color:#73829a;
    font-size:10px;
    line-height:1.3;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.45px;
}
.puja-details-page .puja-detail-copy>div{
    color:#142b50;
    font-size:12px;
    line-height:1.45;
    overflow-wrap:anywhere;
}
.puja-details-page .puja-customer-card .card-body .row>div,
.puja-details-page .puja-info-card .card-body .row>div{
    border-right:1px solid #edf1f6;
}
.puja-details-page .puja-customer-card .card-body .row>div:last-child,
.puja-details-page .puja-info-card .card-body .row>div:nth-child(3n){
    border-right:0;
}
@media(max-width:575.98px){
    .puja-details-page .puja-detail-icon{flex-basis:30px;width:30px;height:30px}
}


/* Ensure the Bootstrap row wrapping the completion card spans the full grid. */
@media (min-width: 992px) {
    .puja-details-page > .row {
        grid-column: 1 / -1;
        min-width: 0;
        width: 100%;
    }
}

.completion-notice {
    display: inline-block;
    max-width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 12px;
    line-height: 1.5;
    text-align: left;
}

.completion-notice-warning {
    color: #8a5a08;
    background: #fff7e5;
    border: 1px solid #f3dfb4;
}

.completion-notice-muted {
    color: #64748b;
    background: #f4f6f9;
    border: 1px solid #e2e8f0;
}

/* Puja Completion Card */

.puja-completion-card {
    border: 1px solid #e5eaf1;
    border-radius: 13px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 5px 20px rgba(16, 38, 74, 0.06);
}

.puja-completion-header {
    background: linear-gradient(110deg, #fff8ed, #ffffff);
    border-bottom: 1px solid #f1e7d8;
    padding: 17px 20px;
}

.completion-header-icon {
    width: 43px;
    height: 43px;
    border-radius: 11px;
    background: #fff0d8;
    color: #df870d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
    margin-right: 13px;
}

.puja-completion-header h5 {
    font-size: 16px;
    font-weight: 800;
    color: #10264a;
}

.puja-completion-header p {
    font-size: 12px;
    color: #75839a;
}

.completion-status {
    padding: 7px 14px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 800;
    white-space: nowrap;
}

.completion-status.completed {
    color: #08783b;
    background: #e6f8ed;
    border: 1px solid #c6eed5;
}

.completion-status.pending {
    color: #a16207;
    background: #fff5dd;
    border: 1px solid #f8e4b2;
}

.completion-success-banner {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 15px 17px;
    background: #effbf3;
    border: 1px solid #d3f0dc;
    border-radius: 10px;
}

.completion-success-icon {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #16a34a;
    color: #fff;
    font-size: 16px;
}

.completion-success-banner h6 {
    margin-bottom: 4px;
    font-size: 14px;
    font-weight: 800;
    color: #08783b;
}

.completion-success-banner p {
    font-size: 12px;
    color: #52735e;
}

.completion-info-box {
    height: 100%;
    min-height: 75px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px;
    background: #fff;
    border: 1px solid #edf0f5;
    border-radius: 10px;
    transition: all .2s ease;
}

.completion-info-box:hover {
    border-color: #f3d8ad;
    background: #fffdf9;
}

.completion-info-icon {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fff3e2;
    color: #e88708;
    border-radius: 10px;
    font-size: 15px;
}

.completion-info-box span {
    display: block;
    color: #7b879a;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .45px;
    margin-bottom: 5px;
}

.completion-info-box strong {
    display: block;
    color: #193354;
    font-size: 13px;
    font-weight: 800;
    overflow-wrap: anywhere;
}

.completion-pending-info {
    display: flex;
    align-items: flex-start;
    gap: 14px;
}

.completion-pending-icon {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #fff4dd;
    color: #d97706;
    font-size: 19px;
}

.completion-pending-info h6 {
    font-size: 15px;
    color: #10264a;
    font-weight: 800;
    margin-bottom: 5px;
}

.completion-pending-info p {
    font-size: 12px;
    color: #75839a;
}

.completion-booking-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 8px;
}

.completion-booking-meta span {
    color: #53647c;
    font-size: 11px;
    font-weight: 600;
}

.completion-booking-meta i {
    color: #e88708;
    margin-right: 4px;
}

.completion-action-btn {
    padding: 11px 20px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    background: #159447;
    border: 0;
    box-shadow: 0 4px 12px rgba(21, 148, 71, .17);
}

.completion-action-btn:hover {
    background: #08783b;
    transform: translateY(-1px);
}

@media(max-width: 575px) {
    .puja-completion-header {
        padding: 13px;
    }

    .puja-completion-header h5 {
        font-size: 14px;
    }

    .completion-status {
        margin-top: 12px;
    }

    .completion-info-box {
        min-height: 65px;
    }

    .completion-pending-info {
        gap: 10px;
    }

    .completion-action-btn {
        width: 100%;
    }
}

</style>

@endsection

@push('scripts')

<script>
$(document).ready(function () {

    $('#completePujaBookingBtn').on('click', function () {

        Swal.fire({
            title: 'Verify Completion OTP',

            html: `
                <p class="text-muted mb-3">
                    Enter the 6-digit OTP received by the customer.
                </p>

                <input
                    type="text"
                    id="completionOtpInput"
                    class="swal2-input"
                    placeholder="Enter 6-digit OTP"
                    maxlength="6"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    style="text-align:center; letter-spacing:8px; font-size:24px; font-weight:bold;"
                >
            `,

            icon: 'question',

            showCancelButton: true,

            confirmButtonText: 'Verify & Complete',

            cancelButtonText: 'Cancel',

            confirmButtonColor: '#28a745',

            cancelButtonColor: '#6c757d',

            allowOutsideClick: false,

            focusConfirm: false,

            didOpen: () => {
                document.getElementById('completionOtpInput').focus();
            },

            preConfirm: () => {

                const otp = document
                    .getElementById('completionOtpInput')
                    .value.trim();

                if (!/^[0-9]{6}$/.test(otp)) {

                    Swal.showValidationMessage(
                        'Please enter a valid 6-digit OTP.'
                    );

                    return false;
                }

                return otp;
            }

        }).then((result) => {

            if (result.isConfirmed) {

                $('#completion_otp').val(result.value);

                Swal.fire({
                    title: 'Completing Puja...',
                    text: 'Please wait while we verify the OTP.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $('#completePujaBookingForm').trigger('submit');
            }

        });

    });

});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-contact').forEach(function (button) {
            button.addEventListener('click', function () {
                const container = this.closest('.puja-detail-copy');
                const contact = container.querySelector('.masked-contact');
                const icon = this.querySelector('i');
                const isVisible = contact.dataset.visible === 'true';
                if (isVisible) {
                    contact.textContent = contact.dataset.masked;
                    contact.dataset.visible = 'false';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                    this.title = 'View contact';
                } else {
                    contact.textContent = contact.dataset.original;
                    contact.dataset.visible = 'true';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                    this.title = 'Hide contact';
                }
            });
        });
    });
</script>
@endpush