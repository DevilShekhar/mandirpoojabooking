@can('legal-documents.view')
@extends('admin.layouts.app')
@section('title', 'Legal Documents Management')
@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Terms & Conditions / Privacy Policy Management</h4>
                        <div class="card-header-action">
                            @can('legal-documents.create')
                                <a href="{{ route('legal-documents.create') }}"
                                   class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add Document
                                </a>
                            @endcan
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-striped" id="table-1">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th>Document Name</th>
                                        <th>Title</th>
                                        <th>File</th>
                                        <th>Status</th>
                                        <th>Created By</th>
                                        <th>Updated By</th>
                                        <th>Created At</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($documents as $document)
                                        <tr>
                                            <td class="text-center">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td>
                                                <strong>
                                                    {{ $document->name }}
                                                </strong>
                                            </td>
                                            <td>
                                                {{ $document->title }}
                                            </td>
                                            <td>
                                                @if($document->file)
                                                    @php
                                                        $extension = strtolower(
                                                            pathinfo($document->file, PATHINFO_EXTENSION)
                                                        );
                                                        $fileIcon = $extension === 'pdf'
                                                            ? 'fa-file-pdf text-danger'
                                                            : 'fa-file-word text-primary';
                                                    @endphp
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas {{ $fileIcon }} fa-2x mr-2"></i>
                                                        <div>
                                                            <strong>
                                                                {{ strtoupper($extension) }}
                                                            </strong>
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ basename($document->file) }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="badge badge-danger">
                                                        File Not Found
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($document->status == 1)
                                                    <span class="badge badge-success">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="badge badge-danger">
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $document->creator->name ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $document->updater->name ?? '-' }}
                                            </td>
                                            <td>
                                                {{ $document->created_at ? $document->created_at->format('d M Y') : '-' }}
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center justify-content-center">
                                                    @can('legal-documents.view')
                                                        <a href="{{ route('legal-documents.show', $document->id) }}"
                                                           class="btn btn-info btn-sm mr-1"
                                                           title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endcan
                                                    @can('legal-documents.download')
                                                        <a href="{{ route('legal-documents.download', $document->id) }}"
                                                           class="btn btn-success btn-sm mr-1"
                                                           title="Download">
                                                            <i class="fas fa-download"></i>
                                                        </a>
                                                    @endcan
                                                    @can('legal-documents.edit')
                                                        <a href="{{ route('legal-documents.edit', $document->id) }}"
                                                           class="btn btn-primary btn-sm mr-1"
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('legal-documents.delete')
                                                        <form action="{{ route('legal-documents.destroy', $document->id) }}"
                                                              method="POST"
                                                              class="d-inline delete-legal-document-form">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                    class="btn btn-danger btn-sm"
                                                                    title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">
                                                No legal documents found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if(method_exists($documents, 'links'))
                            <div class="mt-3">
                                {{ $documents->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@push('scripts')
<script>
    $(document).ready(function() {
        $('#table-1').DataTable({
            ordering: true,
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
                    targets: [0, 3, 8]
                }
            ]
        });
        $('.delete-legal-document-form').on('submit', function(e) {
            e.preventDefault();
            let form = this;
            Swal.fire({
                title: 'Are you sure?',
                text: 'This legal document and its uploaded file will be deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#fc544b',
                cancelButtonColor: '#6777ef',
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then(function(result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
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
</script>
@endpush
@else
    @php
        abort(403);
    @endphp
@endcan