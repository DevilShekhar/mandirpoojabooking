@can('sanatan-event-types.create')
@extends('admin.layouts.app')
@section('title', 'Add Sanatan Event Type')
@section('content')
<div class="section">
    <div class="section-header">
        <h1>Add Sanatan Event Type</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">
                <a href="{{ route('dashboard') }}">Dashboard</a>
            </div>
            <div class="breadcrumb-item">
                <a href="{{ route('sanatan-event-types.index') }}">
                    Sanatan Event Types
                </a>
            </div>
            <div class="breadcrumb-item">Add Event Type</div>
        </div>
    </div>
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Add New Event Type</h4>
                        <a href="{{ route('sanatan-event-types.index') }}"
                           class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('sanatan-event-types.store') }}"    method="POST">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-8">
                                    <label>
                                        Event Type Name
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name"
                                           class="form-control @error('name') is-invalid @enderror"
                                           value="{{ old('name') }}"
                                           placeholder="Enter event type name"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-4">
                                    <label>
                                        Status
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="status"  class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="1"
                                            {{ old('status', '1') == '1' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="0"
                                            {{ old('status') == '0' ? 'selected' : '' }}>
                                            Inactive
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i>
                                    Save Event Type
                                </button>
                                <a href="{{ route('sanatan-event-types.index') }}"
                                   class="btn btn-light">
                                    Cancel
                                </a>
                            </div>
                        </form>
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