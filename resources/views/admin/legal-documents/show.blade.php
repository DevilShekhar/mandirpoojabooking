@extends('admin.layouts.app')
@section('title', 'View Legal Document')
@section('content')
@can('legal-documents.view')
<div class="section">
    <div class="section-header">
        <h1>View Legal Document</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item">
                <a href="{{ route('legal-documents.index') }}">
                    Legal Documents
                </a>
            </div>
            <div class="breadcrumb-item active">
                View Details
            </div>
        </div>
    </div>
    <div class="section-body">
        <div class="card">
            <div class="card-header">
                <h4>Legal Document Details</h4>
                <div class="card-header-action">
                    <a href="{{ route('legal-documents.edit', $legal_document->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit mr-1"></i>
                        Edit Document
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Document Name</label>
                        <p class="form-control-plaintext">
                            {{ $legal_document->name ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Document Title</label>
                        <p class="form-control-plaintext">
                            {{ $legal_document->title ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Uploaded Document</label>
                        <div class="mt-2">
                            @if($legal_document->file)
                                <a href="{{ route('legal-documents.view', $legal_document->id) }}" target="_blank"  rel="noopener noreferrer"  class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-file-alt mr-1"></i>
                                    View Document
                                    <i class="fas fa-external-link-alt ml-1"></i>
                                </a>
                                <a href="{{ route('legal-documents.download', $legal_document->id) }}" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download mr-1"></i>
                                    Download
                                </a>
                                <small class="d-block text-muted mt-2">
                                    {{ basename($legal_document->file) }}
                                </small>
                            @else
                                <span class="text-muted">
                                    No document uploaded
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Status</label>
                        <div class="mt-2">
                            @if($legal_document->status == 1)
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
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Created By</label>
                        <p class="form-control-plaintext">
                            {{ optional($legal_document->creator)->name ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Updated By</label>
                        <p class="form-control-plaintext">
                            {{ optional($legal_document->updater)->name ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Created At</label>
                        <p class="form-control-plaintext">
                            {{ $legal_document->created_at
                                ? $legal_document->created_at->format('d M Y, h:i A')
                                : 'N/A' }}
                        </p>
                    </div>
                    <div class="form-group col-md-6">
                        <label class="font-weight-bold">Last Updated</label>
                        <p class="form-control-plaintext">
                            {{ $legal_document->updated_at
                                ? $legal_document->updated_at->format('d M Y, h:i A')
                                : 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="card-footer text-right">
                <a href="{{ route('legal-documents.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Back
                </a>
                <a href="{{ route('legal-documents.edit', $legal_document->id) }}"  class="btn btn-primary">
                    <i class="fas fa-edit mr-1"></i>
                    Edit Legal Document
                </a>
            </div>
        </div>
    </div>
</div>
@else
    @php abort(403); @endphp
@endcan
@endsection