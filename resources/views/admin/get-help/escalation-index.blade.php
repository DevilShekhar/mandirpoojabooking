@can('Escalations-tickets.view')
@extends('admin.layouts.app')
@section('title', 'Get Help Escalations')
@section('content')
@php
    $user = auth()->user();
    $isExecutive = $user && $user->hasRole('Support Executive');
    $isAdmin = $user && ( $user->hasRole('Admin') ||  $user->hasRole('Super Admin') );
@endphp
<div class="section">
    <div class="section-header">
        <h1>
            {{ $isExecutive ? 'My Forwarded Requests' : 'Get Help Escalations' }}
        </h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item">
                <a href="{{ url('/admin') }}">Dashboard</a>
            </div>
            <div class="breadcrumb-item active">
                Get Help Escalations
            </div>
        </div>
    </div>
    <div class="section-body">
        <div class="row mb-3">
            <div class="col-md-8">
                <h2 class="section-title">
                    Escalation Management
                </h2>
                <p class="section-lead">
                    @if($isExecutive)
                        View your forwarded requests and continue conversations with Admin.
                    @else
                        Review requests forwarded by Support Executives and send internal replies.
                    @endif
                </p>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>
                    <i class="fas fa-exclamation-circle"></i>
                    Forwarded Get Help Requests
                </h4>
                <div class="card-header-action">
                    <span class="badge badge-primary">
                        Total: {{ $escalations->count() }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover"  id="table-1" style="width:100%">
                        <thead>
                            <tr>
                                <th width="50">#</th>
                                <th>Ticket Details</th>
                                <th>Forwarded By</th>
                                <th>Assigned Admin</th>
                                <th>Forwarded Date</th>
                                <th width="150">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($escalations as $escalation)
                                @php
                                    $help = $escalation->getHelp;
                                @endphp
                                <tr>
                                    <td></td>
                                    <td>
                                        @if($help)
                                            <strong class="text-info">
                                                {{ $help->ticket_number ?? 'N/A' }}
                                            </strong>
                                            <br>
                                            <span>
                                                {{ $help->subject ?? 'No Subject' }}
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                {{ ucfirst(str_replace('_', ' ', $help->help_category ?? 'General')) }}
                                            </small>
                                        @else
                                            <span class="text-danger">
                                                Get Help request not found
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>
                                            {{ $escalation->escalatedBy->name ?? 'N/A' }}
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            Support Executive
                                        </small>
                                    </td>
                                    <td>
                                        @if($escalation->assignedAdmin)
                                            <strong>
                                                {{ $escalation->assignedAdmin->name }}
                                            </strong>
                                        @else
                                            <span class="badge badge-warning">
                                                Not Assigned
                                            </span>
                                        @endif
                                    </td>
                                    <td data-order="{{ optional($escalation->created_at)->timestamp ?? 0 }}">
                                        {{ optional($escalation->created_at)->format('d M Y') }}
                                        <br>
                                        <small class="text-muted">
                                            {{ optional($escalation->created_at)->format('h:i A') }}
                                        </small>
                                    </td>
                                    <td>
                                        <a href="{{ route('get-help-escalations.show', $escalation->id) }}"   class="btn btn-info btn-sm">
                                            <i class="fas fa-comments"></i>
                                            Follow Up
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <h6>
                                            No Escalation Requests Found
                                        </h6>
                                        <p class="text-muted mb-0">
                                            No forwarded Get Help requests are available.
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
@endsection
@push('scripts')
<script>
$(document).ready(function () {
    if ($.fn.DataTable) {
        if (!$.fn.DataTable.isDataTable('#table-1')) {
            $('#table-1').DataTable({
                processing: true,
                responsive: true,
                autoWidth: false,
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, "All"]
                ],
                order: [],
                columnDefs: [
                    {
                        targets: [0, 5],
                        orderable: false,
                        searchable: false
                    }
                ],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ requests",
                    infoEmpty: "Showing 0 to 0 of 0 requests",
                    zeroRecords: "No matching escalation requests found",
                    emptyTable: "No escalation requests available",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                },
                drawCallback: function () {
                    var api = this.api();
                    var start = api.page.info().start;
                    api.column(0, { page: 'current' }).nodes().each(function (cell, i) {
                        cell.innerHTML = start + i + 1;
                    });
                }
            });
        }
    } else {
        console.error('DataTables library is not loaded.');
    }
});
</script>
@endpush
@else
    @php
        abort(403);
    @endphp
@endcan