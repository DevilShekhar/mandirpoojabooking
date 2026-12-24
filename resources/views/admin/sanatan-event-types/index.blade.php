@can('sanatan-event-types.index')
@extends('admin.layouts.app')
@section('title', 'Sanatan Event Types')
@section('content')
<div class="section">
    <div class="section-header">
        <h1>Sanatan Event Types</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </div>
            <div class="breadcrumb-item">Sanatan Event Types</div>
        </div>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Manage Sanatan Event Types</h4>
                        @can('sanatan-event-types.create')
                            <a href="{{ route('sanatan-event-types.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Event Type
                            </a>
                        @endcan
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
                            <table class="table table-striped table-hover" id="table-1">
                                <thead>
                                    <tr>
                                        <th width="60">#</th>
                                        <th>Event Type Name</th>
                                        <th width="120">Status</th>
                                        <th width="160">Created At</th>
                                        <th width="150">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($eventTypes as $key => $eventType)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <strong>{{ $eventType->name }}</strong>
                                            </td>
                                            <td>
                                                @if($eventType->status == 1)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-danger">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $eventType->created_at ? $eventType->created_at->format('d M Y') : '-' }}
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @can('sanatan-event-types.show')
                                                        <a href="{{ route('sanatan-event-types.show', $eventType->id) }}"
                                                           class="btn btn-info btn-sm mr-1"
                                                           title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endcan
                                                    @can('sanatan-event-types.edit')
                                                        <a href="{{ route('sanatan-event-types.edit', $eventType->id) }}"
                                                           class="btn btn-warning btn-sm mr-1"
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('sanatan-event-types.delete')
                                                        @if($eventType->status == 1)
                                                            <form action="{{ route('sanatan-event-types.destroy', $eventType->id) }}"
                                                                  method="POST"
                                                                  class="delete-form d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                        class="btn btn-danger btn-sm delete-btn"
                                                                        title="Deactivate">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="text-muted" title="Already inactive">
                                                                <i class="fas fa-ban"></i>
                                                            </span>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                No Sanatan Event Types Found.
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
</div>
@endsection
@push('scripts')
<script>
    $(document).ready(function () {
       // Initialize DataTable
        $('#table-1').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            responsive: true,
            language: {
                emptyTable: "No event types available",
                search: "Search Event Type:"
            }
        });
        // SweetAlert Delete Confirmation
        $(document).on('click', '.delete-btn', function (e) {
            e.preventDefault();
            let form = $(this).closest('.delete-form');
            Swal.fire({
                title: 'Are you sure?',
                text: 'This event type will be deactivated!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#74304c',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, deactivate it!',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                allowOutsideClick: false
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
@else
    @php
        abort(403);
    @endphp
@endcan