@can('legal-documents.edit')
@extends('admin.layouts.app')
@section('title', 'Edit Legal Document')
@section('content')
<div class="section">
    <div class="section-header">
        <h1>Edit Legal Document</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item">
                <a href="{{ route('legal-documents.index') }}">
                    Legal Documents
                </a>
            </div>
            <div class="breadcrumb-item active">Edit</div>
        </div>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Legal Document Details</h4>
            </div>
            <form action="{{ route('legal-documents.update', $legal_document->id) }}"  method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>
                                Document Name <span class="text-danger">*</span>
                            </label>
                            <input type="text"  name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $legal_document->name) }}" placeholder="Enter document name">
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
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $legal_document->title) }}"  placeholder="Enter document title">
                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="form-group col-md-6">
                            <label>Upload New Document</label>
                            <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf,.doc,.docx">
                            @error('file')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="form-text text-muted">
                                Allowed formats: PDF, DOC, DOCX. Maximum size: 10MB.
                                Leave empty to keep the existing document.
                            </small>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Current Document</label>
                            <div class="mt-2">
                                @if($legal_document->file)
                                    <a href="{{ route('legal-documents.view', $legal_document->id) }}" target="_blank"  rel="noopener noreferrer" class="text-info font-weight-bold"  title="Click to open document">
                                        <i class="fas fa-file-alt mr-1"></i>
                                        {{ basename($legal_document->file) }}
                                        <i class="fas fa-external-link-alt ml-1"></i>
                                    </a>
                                @else
                                    <span class="text-muted">
                                        No document uploaded
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="form-group col-md-6">
                            <label>
                                Status <span class="text-danger">*</span>
                            </label>
                            <select name="status" class="form-control @error('status') is-invalid @enderror">
                                <option value="0"
                                    {{ old('status', $legal_document->status) == '0' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                                <option value="1"
                                    {{ old('status', $legal_document->status) == '1' ? 'selected' : '' }}>
                                    Active
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer text-right">
                    <a href="{{ route('legal-documents.index') }}"  class="btn btn-secondary">
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update Legal Document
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