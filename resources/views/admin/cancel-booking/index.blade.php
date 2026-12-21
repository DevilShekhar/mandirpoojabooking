
@extends('admin.layouts.app')

@section('title', 'My Cancelled Orders')

@section('content')
<section class="section">
    <div class="section-body">

        {{-- Statistics --}}
        <div class="row">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                <div class="card card-statistic-1">
                    <div class="card-icon l-bg-purple">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="padding-20">
                            <div class="text-right">
                                <h3 class="font-light mb-0">{{ $cancellationCount ?? 0 }}</h3>
                                <span class="text-muted">Total Requests</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                <div class="card card-statistic-1">
                    <div class="card-icon l-bg-orange">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="padding-20">
                            <div class="text-right">
                                <h3 class="font-light mb-0">{{ $pendingCancellationCount ?? 0 }}</h3>
                                <span class="text-muted">Pending Requests</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                <div class="card card-statistic-1">
                    <div class="card-icon l-bg-green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="padding-20">
                            <div class="text-right">
                                <h3 class="font-light mb-0">{{ $approvedCancellationCount ?? 0 }}</h3>
                                <span class="text-muted">Approved Requests</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
                <div class="card card-statistic-1">
                    <div class="card-icon l-bg-red">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div class="card-wrap">
                        <div class="padding-20">
                            <div class="text-right">
                                <h3 class="font-light mb-0">{{ $rejectedCancellationCount ?? 0 }}</h3>
                                <span class="text-muted">Rejected Requests</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cancellation Table --}}
        <div class="row">
            <div class="col-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <h4>
                            <i class="fas fa-calendar-times text-primary mr-2"></i>
                            My Cancelled Orders
                        </h4>

                        <span class="badge badge-primary">
                            {{ $cancellationCount ?? 0 }} Requests
                        </span>
                    </div>

                    <div class="card-body">

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover"
                                   id="cancelled-orders-table">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Booking Number</th>
                                        <th>Puja</th>
                                        <th>Temple</th>
                                        <th>Booking Amount</th>
                                        <th>Cancellation Reason</th>
                                        <th>Request Status</th>
                                        <th>Refund Amount</th>
                                        <th>Refund Status</th>
                                        <th>Requested On</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($cancellations as $cancellation)

                                        @php
                                            $status = strtolower($cancellation->status ?? 'pending');

                                            $refundStatus = strtolower(
                                                $cancellation->refund_status ?? 'not_required'
                                            );

                                            $booking = $cancellation->booking;

                                            $bookingId = $booking?->id;
                                        @endphp

                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                <strong>
                                                    {{ $booking?->booking_number ?? 'N/A' }}
                                                </strong>
                                            </td>

                                            <td>
                                                <i class="fas fa-praying-hands text-primary mr-1"></i>
                                                {{ $booking?->puja?->name
                                                    ?? $booking?->pujaPackage?->name
                                                    ?? $booking?->package_name
                                                    ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ $booking?->temple?->name ?? 'N/A' }}
                                            </td>

                                            <td>
                                                <strong>
                                                    ₹{{ number_format((float) ($booking?->total_amount ?? 0), 2) }}
                                                </strong>
                                            </td>

                                            <td>
                                                {{ $cancellation->cancellation_reason ?? 'N/A' }}
                                            </td>

                                            <td>
                                                <span class="badge badge-{{
                                                    $status === 'approved'
                                                        ? 'success'
                                                        : ($status === 'rejected' ? 'danger' : 'warning')
                                                }}">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            </td>

                                            <td>
                                                ₹{{ number_format((float) ($cancellation->refund_amount ?? 0), 2) }}
                                            </td>

                                            <td>
                                                <span class="badge badge-{{
                                                    in_array($refundStatus, ['processed', 'completed', 'refunded'])
                                                        ? 'success'
                                                        : ($refundStatus === 'failed' ? 'danger' : 'warning')
                                                }}">
                                                    {{ ucwords(str_replace('_', ' ', $refundStatus)) }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ $cancellation->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                            </td>

                                            {{-- Action Buttons --}}
                                            <td>
                                                @if($bookingId)

                                                    <a href="{{ route('booking-puja-order.show', $bookingId) }}"
                                                       class="btn btn-sm btn-primary mb-1"
                                                       title="View Booking Details">
                                                        <i class="fas fa-eye"></i>
                                                        View
                                                    </a>
                                                    @can('get-help')
                                                    <a href="{{ route('booking-puja-order.get-help', $bookingId) }}"
                                                       class="btn btn-sm btn-info mb-1"
                                                       title="Get Help">
                                                        <i class="fas fa-headset"></i>
                                                        Get Help
                                                    </a>
                                                    @endcan

                                                @else
                                                    <span class="text-muted">Booking unavailable</span>
                                                @endif
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="11" class="text-center py-5">
                                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                                <h6 class="font-weight-bold">
                                                    No Cancellation Requests Found
                                                </h6>
                                                <p class="text-muted mb-0">
                                                    You have not submitted any cancellation requests yet.
                                                </p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {

        $('#cancelled-orders-table').DataTable({

            ordering: true,
            searching: true,
            paging: true,
            info: true,
            pageLength: 10,
            autoWidth: false,
            responsive: true,

            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, 'All']
            ],

            order: [[9, 'desc']],

            columnDefs: [
                {
                    orderable: false,
                    searchable: false,
                    targets: [0, 10]
                }
            ],

            language: {
                search: 'Search:',
                searchPlaceholder: 'Search booking or customer...',
                lengthMenu: 'Show _MENU_ bookings',
                info: 'Showing _START_ to _END_ of _TOTAL_ bookings',
                infoEmpty: 'Showing 0 to 0 of 0 bookings',
                zeroRecords: 'No matching cancellation requests found.',
                emptyTable: 'No cancellation requests found.',
                paginate: {
                    previous: 'Previous',
                    next: 'Next'
                }
            }

        });

    });
</script>
@endpush
