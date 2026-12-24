@can('legal-documents.create')
@extends('admin.layouts.app')
@section('title', 'Create Legal Document')
@section('content')
<div class="section">
    <div class="section-header">
        <h1>Create Legal Document</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item">
                <a href="{{ route('legal-documents.index') }}">
                    Legal Documents
                </a>
            </div>
            <div class="breadcrumb-item active">Create</div>
        </div>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Legal Document Details</h4>
            </div>
            <form action="{{ route('legal-documents.store') }}"  method="POST"   enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>
                                Document Name <span class="text-danger">*</span>
                            </label>
                            <input type="text"  name="name"  class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"   placeholder="Enter document name">
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group col-md-6">
                            <label>
                                Document Title <span class="text-danger">*</span>
                            </label>
                            <input type="text"  name="title"  class="form-control @error('title') is-invalid @enderror"  value="{{ old('title') }}" placeholder="Enter document title">
                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group col-md-12">
                            <label>
                                Upload Document <span class="text-danger">*</span>
                            </label>
                            <input type="file"  name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx">
                            @error('file')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="form-text text-muted">
                                Allowed formats: PDF, DOC, DOCX. Maximum size: 2MB.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <a href="{{ route('legal-documents.index') }}"  class="btn btn-secondary"> Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        Save Legal Document
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@else
    @php
        abort(403);
    @endphp
@endcan