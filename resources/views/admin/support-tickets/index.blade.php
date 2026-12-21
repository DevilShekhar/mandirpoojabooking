@extends('admin.layouts.app')
@section('title', 'Get Help Management')
@section('content')
@php
    $currentStatus = $status ?? request('status', 'open');
    $statusTitles = [
        'open'        => 'Open Get Help Requests',
        'in_progress' => 'In Progress Get Help Requests',
        'resolved'    => 'Resolved Get Help Requests',
        'closed'      => 'Closed Get Help Requests',
        'cancelled'   => 'Cancelled Get Help Requests',
    ];
    $pageTitle = $statusTitles[$currentStatus] ?? 'Get Help Management';
    $statusColors = [
        'open'        => 'green',
        'in_progress' => 'info',
        'resolved'    => 'success',
        'closed'      => 'secondary',
        'cancelled'   => 'danger',
    ];
@endphp
<section class="section">
    <div class="section-header">
        <h1>
            <i class="fas fa-headset mr-2"></i>
            {{ $pageTitle }}
        </h1>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                        <h4>Get Help Management</h4>
                        <span class="badge badge-primary">
                            Total: {{ $statusCounts->sum() }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            @foreach($statusTitles as $key => $title)
                                @php
                                    $color = $statusColors[$key];
                                    $count = $statusCounts[$key] ?? 0;
                                @endphp
                                <div class="col-lg col-md-4 col-sm-6 mb-3">
                                    <a href="{{ request()->url() }}?status={{ $key }}"  class="text-decoration-none">
                                        <div class="card status-card mb-0 {{ $currentStatus == $key ? 'active-status' : '' }}">
                                            <div class="card-body p-3">
                                                <h6 class="text-muted mb-2">
                                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                                </h6>
                                                <h3 class="mb-0 text-{{ $color }}">
                                                    {{ $count }}
                                                </h3>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        <div class="mb-4">
                            @foreach($statusTitles as $key => $title)
                                <a href="{{ request()->url() }}?status={{ $key }}" class="btn btn-sm mb-2 {{ $currentStatus == $key ? 'btn-primary' : 'btn-outline-primary' }}">
                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                    <span class="badge badge-light ml-1">
                                        {{ $statusCounts[$key] ?? 0 }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle mr-1"></i>
                                {{ session('success') }}
                                <button type="button"  class="close"  data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle mr-1"></i>
                                {{ session('error') }}
                                <button type="button"  class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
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
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="table-1" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Ticket Number</th>
                                        <th>Customer</th>
                                        <th>Booking Type</th>
                                        <th>Booking Reference</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($getHelps as $help)
                                        @php
                                            $customer = $help->customer ?? $help->creator;
                                            $bookingType = 'Other';
                                            $bookingReference = '-';
                                            if ($help->online_order_id) {
                                                $bookingType = 'Online Puja';
                                                $bookingReference =  optional($help->booking)->order_number  ?? $help->online_order_id;
                                            } elseif ($help->sanatan_event_order_id) {
                                                $bookingType = 'Sanatan Event';
                                                $bookingReference = optional($help->sanatanEventBooking)->order_number ?? $help->sanatan_event_order_id;
                                            } elseif ($help->ticket_booking_order_id) {
                                                $bookingType = 'Darshan / Ticket Booking';
                                                $bookingReference = optional($help->ticketBooking)->razorpay_order_id ?? $help->ticket_booking_order_id;
                                            } elseif ($help->puja_booking_order_id) {
                                                $bookingType = 'Puja Booking';
                                                $bookingReference =  optional($help->pujaBooking)->booking_number ?? $help->puja_booking_order_id;
                                            }
                                            $statusLabels = [
                                                'open'        => 'Open',
                                                'in_progress' => 'In Progress',
                                                'resolved'    => 'Resolved',
                                                'closed'      => 'Closed',
                                                'cancelled'   => 'Cancelled',
                                            ];
                                            $statusColor = $statusColors[$help->status] ?? 'dark';
                                        @endphp
                                        <tr>
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td>
                                                <strong>
                                                    {{ $help->ticket_number }}
                                                </strong>
                                            </td>
                                            <td>
                                                @if($customer)
                                                    <strong>
                                                        {{ $customer->name ?? 'N/A' }}
                                                    </strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ $customer->email ?? '-' }}
                                                    </small>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-light">
                                                    {{ $bookingType }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ $bookingReference }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $statusColor }}">
                                                    {{ $statusLabels[$help->status] ?? ucfirst(str_replace('_', ' ', $help->status)) }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ optional($help->created_at)->format('d M Y') }}
                                                <br>
                                                <small class="text-muted">
                                                    {{ optional($help->created_at)->format('h:i A') }}
                                                </small>
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    @if(!empty($help->online_order_id))
                                                        <a href="{{ route('my-online-pujabooking.get-help', [
                                                            'id' => $help->online_order_id
                                                        ]) }}" class="btn btn-info btn-sm"  title="View Online Puja Get Help">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @elseif(!empty($help->sanatan_event_order_id))
                                                        <a href="{{ route('customer.sanatan-event-bookings.get-help', [
                                                            'id' => $help->sanatan_event_order_id
                                                        ]) }}"  class="btn btn-info btn-sm" title="View Sanatan Event Get Help">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @elseif(!empty($help->ticket_booking_order_id))
                                                        <a href="{{ route('admin.my-tickit-booking.get-help', [
                                                            'orderId' => $help->ticket_booking_order_id
                                                        ]) }}" class="btn btn-info btn-sm" title="View Ticket Booking Get Help">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @elseif(!empty($help->puja_booking_order_id))
                                                        <a href="{{ route('booking-puja-order.get-help', [
                                                            'id' => $help->puja_booking_order_id
                                                        ]) }}" class="btn btn-info btn-sm" title="View Puja Booking Get Help">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @else
                                                        <button type="button"  class="btn btn-secondary btn-sm"  disabled title="No booking reference available">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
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
@push('styles')
<style>
    .status-card {
        transition: all .2s ease;
        border: 1px solid #eee;
    }
    .status-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 15px rgba(0,0,0,.08);
    }
    .active-status {
        border: 2px solid #6777ef;
    }
    #table-1 {
        width: 100% !important;
    }
    #table-1 th {
        white-space: nowrap;
        vertical-align: middle;
    }
    #table-1 td {
        vertical-align: middle;
    }
    .badge {
        font-size: 11px;
        padding: 6px 9px;
    }
    .dataTables_wrapper .dataTables_filter input {
        border: 1px solid #ced4da;
        border-radius: 5px;
        padding: 7px 12px;
        margin-left: 8px;
    }
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #ced4da;
        border-radius: 5px;
        padding: 5px 10px;
    }
</style>
@endpush
@push('scripts')
<script>
$(document).ready(function () {
    if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#table-1')) {
        $('#table-1').DataTable({
            ordering: true,
            order: [[6, 'desc']],
            paging: true,
            searching: true,
            info: true,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, 'All']
            ],
            columnDefs: [
                {
                    orderable: false,
                    searchable: false,
                    targets: [0, 7]
                }
            ],
            language: {
                search: "Search:",
                searchPlaceholder: "Search Get Help requests...",
                emptyTable: "No Get Help requests found.",
                zeroRecords: "No matching Get Help requests found.",
                lengthMenu: "Show _MENU_ requests",
                info: "Showing _START_ to _END_ of _TOTAL_ requests",
                infoEmpty: "Showing 0 to 0 of 0 requests",
                paginate: {
                    previous: "Previous",
                    next: "Next"
                }
            }
        });
    } else if (!$.fn.DataTable) {
        console.error('DataTables library is not loaded.');
    }
    @if(session('success'))
        Swal.fire({
            title: 'Success!',
            text: @json(session('success')),
            icon: 'success',
            confirmButtonColor: '#6777ef',
            confirmButtonText: 'OK'
        });
    @endif
    @if(session('error'))
        Swal.fire({
            title: 'Error!',
            text: @json(session('error')),
            icon: 'error',
            confirmButtonColor: '#6777ef',
            confirmButtonText: 'OK'
        });
    @endif
});
</script>
@endpush