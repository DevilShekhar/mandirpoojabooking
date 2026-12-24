@can('sanatan-event-types.show')
@extends('admin.layouts.app')
@section('title', 'View Sanatan Event Type')
@section('content')
<div class="section">
    <div class="section-header">
        <h1>View Sanatan Event Type</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </div>
            <div class="breadcrumb-item">
                <a href="{{ route('sanatan-event-types.index') }}">
                    Sanatan Event Types
                </a>
            </div>
            <div class="breadcrumb-item">View Event Type</div>
        </div>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Sanatan Event Type Details</h4>
                        <div>
                            @can('sanatan-event-types.edit')
                                <a href="{{ route('sanatan-event-types.edit', $sanatan_event_type->id) }}"
                                   class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            @endcan
                            <a href="{{ route('sanatan-event-types.index') }}"
                               class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-muted">
                                    Event Type Name
                                </label>
                                <div class="form-control bg-light">
                                    {{ $sanatan_event_type->name }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-muted">
                                    Status
                                </label>
                                <div>
                                    @if($sanatan_event_type->status == 1)
                                        <span class="badge badge-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            Inactive
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-muted">
                                    Created By
                                </label>
                                <div class="form-control bg-light">
                                    {{ optional($sanatan_event_type->creator)->name ?? '-' }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-muted">
                                    Updated By
                                </label>
                                <div class="form-control bg-light">
                                    {{ optional($sanatan_event_type->updater)->name ?? '-' }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-muted">
                                    Created At
                                </label>
                                <div class="form-control bg-light">
                                    {{ $sanatan_event_type->created_at
                                        ? $sanatan_event_type->created_at->format('d M Y, h:i A')
                                        : '-' }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-muted">
                                    Updated At
                                </label>
                                <div class="form-control bg-light">
                                    {{ $sanatan_event_type->updated_at
                                        ? $sanatan_event_type->updated_at->format('d M Y, h:i A')
                                        : '-' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@else
    @php
        abort(403);
    @endphp
@endcan