@extends('admin.layouts.app')
@section('title', 'Support Ticket Management')
@section('content')
@can('support-tickets.index')
@php
    $currentStatus = $selectedStatus ?? request('status', 'open');
    $statusTitles = [
        'open' => 'Open Support Tickets',
        'in_progress' => 'In Progress Support Tickets',
        'closed' => 'Closed Support Tickets',
        'resolved' => 'Resolved Support Tickets',
        'cancelled' => 'Cancelled Support Tickets',
    ];  
    $pageTitle = $statusTitles[$currentStatus] ?? 'Support Ticket Management';
@endphp
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ $pageTitle }}</h4>
                        <div class="card-header-action">
                            @can('support-tickets.create')
                                <a href="{{ route('support-tickets.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i>
                                    Create Support Ticket
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                                <a href="{{ route('support-tickets.index', ['status' => 'open']) }}" class="text-decoration-none">
                                    <div class="card card-primary mb-0 {{ $currentStatus == 'open' ? 'border border-primary' : '' }}">
                                        <div class="card-body p-3">
                                            <h6 class="text-muted mb-1">Open</h6>
                                            <h4 class="mb-0 text-grey">
                                                {{ $statusCounts['open'] ?? 0 }}
                                            </h4>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                                <a href="{{ route('support-tickets.index', ['status' => 'in_progress']) }}" class="text-decoration-none">
                                    <div class="card card-info mb-0 {{ $currentStatus == 'in_progress' ? 'border border-info' : '' }}">
                                        <div class="card-body p-3">
                                            <h6 class="text-muted mb-1">In Progress</h6>
                                            <h4 class="mb-0 text-info">
                                                {{ $statusCounts['in_progress'] ?? 0 }}
                                            </h4>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                                <a href="{{ route('support-tickets.index', ['status' => 'resolved']) }}" class="text-decoration-none">
                                    <div class="card card-success mb-0 {{ $currentStatus == 'resolved' ? 'border border-success' : '' }}">
                                        <div class="card-body p-3">
                                            <h6 class="text-muted mb-1">Resolved</h6>
                                            <h4 class="mb-0 text-success">
                                                {{ $statusCounts['resolved'] ?? 0 }}
                                            </h4>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                                <a href="{{ route('support-tickets.index', ['status' => 'closed']) }}" class="text-decoration-none">
                                    <div class="card card-secondary mb-0 {{ $currentStatus == 'closed' ? 'border border-secondary' : '' }}">
                                        <div class="card-body p-3">
                                            <h6 class="text-muted mb-1">Closed</h6>
                                            <h4 class="mb-0 text-secondary">
                                                {{ $statusCounts['closed'] ?? 0 }}
                                            </h4>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-2 col-md-4 col-sm-6 mb-2">
                                <a href="{{ route('support-tickets.index', ['status' => 'cancelled']) }}" class="text-decoration-none">
                                    <div class="card card-danger mb-0 {{ $currentStatus == 'cancelled' ? 'border border-danger' : '' }}">
                                        <div class="card-body p-3">
                                            <h6 class="text-muted mb-1">Cancelled</h6>
                                            <h4 class="mb-0 text-danger">
                                                {{ $statusCounts['cancelled'] ?? 0 }}
                                            </h4>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="mb-3">
                            @foreach($statusTitles as $key => $title)
                                <a href="{{ route('support-tickets.index', ['status' => $key]) }}"
                                   class="btn btn-sm {{ $currentStatus == $key ? 'btn-primary' : 'btn-outline-primary' }} mb-2">
                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                    <span class="badge badge-light ml-1">
                                        {{ $statusCounts[$key] ?? 0 }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert">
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
                            <table class="table table-striped" id="table-1">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Ticket Number</th>
                                        <th>Customer</th>
                                        <th>Subject</th>
                                        <th>Category</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tickets as $ticket)
                                        <tr>
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td>
                                                <strong>{{ $ticket->ticket_number }}</strong>
                                            </td>
                                            <td>
                                                @if($ticket->creator)
                                                    <strong>{{ $ticket->creator->name }}</strong>
                                                    <br>
                                                    <small class="text-muted">
                                                        {{ $ticket->creator->email ?? '-' }}
                                                    </small>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>{{ $ticket->subject }}</td>
                                            <td>
                                                {{ $serviceCategories[$ticket->service_category] ?? ucfirst(str_replace('_', ' ', $ticket->service_category)) }}
                                            </td>
                                            <td>
                                                @switch($ticket->priority)
                                                    @case('low')
                                                        <span class="badge badge-success">Low</span>
                                                        @break
                                                    @case('medium')
                                                        <span class="badge badge-info">Medium</span>
                                                        @break
                                                    @case('high')
                                                        <span class="badge badge-warning">High</span>
                                                        @break
                                                    @case('urgent')
                                                        <span class="badge badge-danger">Urgent</span>
                                                        @break
                                                    @default
                                                        <span class="badge badge-secondary">
                                                            {{ ucfirst($ticket->priority) }}
                                                        </span>
                                                @endswitch
                                            </td>
                                            <td>
                                                @switch($ticket->status)
                                                    @case('open')
                                                        <span class="badge badge-primary">Open</span>
                                                        @break
                                                    @case('in_progress')
                                                        <span class="badge badge-info">In Progress</span>
                                                        @break
                                                    @case('resolved')
                                                        <span class="badge badge-success">Resolved</span>
                                                        @break
                                                    @case('closed')
                                                        <span class="badge badge-dark">Closed</span>
                                                        @break
                                                    @case('cancelled')
                                                        <span class="badge badge-danger">Cancelled</span>
                                                        @break
                                                    @default
                                                        <span class="badge badge-secondary">
                                                            {{ ucfirst($ticket->status) }}
                                                        </span>
                                                @endswitch
                                            </td>
                                            <td>
                                                {{ optional($ticket->created_at)->format('d M Y') }}
                                            </td>
                                            <td class="text-center">
                                                <div class="d-flex align-items-center justify-content-center">
                                                    @can('support-tickets.show')
                                                    <a href="{{ route('support-tickets.show', $ticket->id) }}"  class="btn btn-info btn-sm mr-1" title="View Ticket">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @endcan
                                                    @can('support-tickets.track')
                                                    <a href="{{ route('track-ticket.tracknumber', $ticket->ticket_number) }}"  class="btn btn-success btn-sm" title="Track Ticket">
                                                        <i class="fas fa-search-location"></i>
                                                    </a>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">
                                                No {{ strtolower(str_replace('_', ' ', $currentStatus)) }}
                                                support tickets found.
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
@else
    @php abort(403); @endphp
@endif
@endsection
@push('scripts')
<script>
$(document).ready(function () {
    $('#table-1').DataTable({
        ordering: true,
        order: [],
        searching: true,
        paging: true,
        info: true,
        pageLength: 10,
        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, 'All']
        ],
        columnDefs: [
            {
                orderable: false,
                targets: [0, 8]
            }
        ]
    });
});
</script>
@endpush