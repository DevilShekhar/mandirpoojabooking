@extends('admin.layouts.app')
@section('title', 'Support Ticket Details')
@section('content')
@can('support-tickets.show')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Support Ticket Details</h4>
                        <div>
                            <a href="{{ route('support-tickets.index') }}"
                               class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i>
                                Back
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <h5>{{ $ticket->subject }}</h5>
                                <p class="text-muted mb-0">
                                    Ticket Number:
                                    <strong>{{ $ticket->ticket_number }}</strong>
                                </p>
                            </div>
                            <div class="col-md-4 text-md-right">
                                @php
                                    $statusColors = [
                                        'open' => 'primary',
                                        'in_progress' => 'warning',
                                        'resolved' => 'success',
                                        'closed' => 'secondary',
                                    ];
                                    $statusColor = $statusColors[$ticket->status] ?? 'dark';
                                @endphp
                                <span class="badge badge-{{ $statusColor }} p-2">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                                @php
                                    $priorityColors = [
                                        'low' => 'success',
                                        'medium' => 'info',
                                        'high' => 'warning',
                                        'urgent' => 'danger',
                                    ];
                                    $priorityColor = $priorityColors[$ticket->priority] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $priorityColor }} p-2">
                                    {{ ucfirst($ticket->priority) }} Priority
                                </span>
                            </div>
                        </div>
                        <hr>
                        <h5 class="mb-3">Ticket Information</h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">Ticket Number</label>
                                <p>
                                    <strong>{{ $ticket->ticket_number }}</strong>
                                </p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">Service Category</label>
                                <p>
                                    <strong>
                                        {{ $serviceCategories[$ticket->service_category] ?? ucfirst(str_replace('_', ' ', $ticket->service_category)) }}
                                    </strong>
                                </p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">Priority</label>
                                <p>
                                    <strong>{{ ucfirst($ticket->priority) }}</strong>
                                </p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">Reference Type</label>
                                <p>
                                    <strong>
                                        {{ $ticket->reference_type
                                            ? ucfirst(str_replace('_', ' ', $ticket->reference_type))
                                            : 'No Reference' }}
                                    </strong>
                                </p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">Reference ID</label>
                                <p>
                                    <strong>{{ $ticket->reference_id ?? 'N/A' }}</strong>
                                </p>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="text-muted">Ticket Status</label>
                                <p>
                                    <strong>
                                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                    </strong>
                                </p>
                            </div>
                        </div>
                        <hr>
                        <h5 class="mb-3">Ticket Description</h5>
                        <div class="card bg-light">
                            <div class="card-body">
                                {!! nl2br(e($ticket->remark)) !!}
                            </div>
                        </div>
                        <hr>
                        <h5 class="mb-3">
                            <i class="fas fa-paperclip"></i>
                            Attachment / Screenshot
                        </h5>
                        @if($ticket->attachment)
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-4 mb-3 mb-md-0">
                                            <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" title="View Full Image">
                                                <img src="{{ asset('storage/' . $ticket->attachment) }}"  alt="Ticket Attachment" class="img-fluid"
                                                     style="max-width: 250px; max-height: 220px; object-fit: contain; border: 1px solid #ddd; border-radius: 8px; padding: 5px; background: #fff;">
                                            </a>
                                        </div>
                                        <div class="col-md-8">
                                            <p class="mb-2">
                                                <strong>Uploaded Attachment</strong>
                                            </p>
                                            <a href="{{ asset('storage/' . $ticket->attachment) }}"  target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-eye"></i>
                                                View Full Image
                                            </a>
                                            <a href="{{ asset('storage/' . $ticket->attachment) }}"  download class="btn btn-sm btn-success">
                                                <i class="fas fa-download"></i>
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-light border">
                                <i class="fas fa-info-circle text-muted"></i>
                                No attachment or screenshot uploaded for this ticket.
                            </div>
                        @endif
                        <hr>
                        <h5 class="mb-3">Assignment Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">
                                    Ticket Created By
                                </label>
                                <p>
                                    <strong>
                                        {{ $ticket->creator->name ?? 'N/A' }}
                                    </strong>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">
                                    Assigned Support Executive
                                </label>
                                <p>
                                    <strong>
                                        {{ $ticket->supportExecutive->name ?? 'Not Assigned' }}
                                    </strong>
                                </p>
                                @if($ticket->support_executive_id)
                                    <small class="text-muted">
                                        Executive ID: {{ $ticket->support_executive_id }}
                                    </small>
                                @endif
                            </div>
                        </div>
                        <hr>
                        <h5 class="mb-3">Date Information</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Created At</label>
                                <p>
                                    <strong>
                                        {{ $ticket->created_at
                                            ? $ticket->created_at->format('d M Y, h:i A')
                                            : 'N/A' }}
                                    </strong>
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Last Updated</label>
                                <p>
                                    <strong>
                                        {{ $ticket->updated_at
                                            ? $ticket->updated_at->format('d M Y, h:i A')
                                            : 'N/A' }}
                                    </strong>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('support-tickets.index') }}"  class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Tickets
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@else
    @php
        abort(403);
    @endphp
@endcan
@endsection