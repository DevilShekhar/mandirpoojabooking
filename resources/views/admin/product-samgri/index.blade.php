@can('samgri-product.index')
    @extends('admin.layouts.app')
    @section('title', 'Product Samagri')
    @section('content')
        <section class="section">
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Product Samagri</h4>
                                <div class="card-header-action">
                                    <span class="badge badge-primary mr-2">
                                        Total Products: {{ $products->count() }}
                                    </span>
                                    @can('samgri-product.create')
                                        <button type="button" class="btn btn-success mr-2"  data-toggle="modal" data-target="#importProductModal">
                                            <i class="fas fa-file-import"></i>
                                            Import Excel / CSV
                                        </button>
                                        <a href="{{ route('admin.product-samgri.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i>
                                            Add Product
                                        </a>
                                    @endcan
                                </div>
                            </div>
                            <div class="card-body">
                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show">
                                        <i class="fas fa-check-circle"></i>
                                        {{ session('success') }}
                                        <button type="button" class="close"
                                            data-dismiss="alert">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        {{ session('error') }}
                                        <button type="button" class="close"  data-dismiss="alert">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                @endif
                                @if($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show">
                                        <strong>
                                            <i class="fas fa-exclamation-circle"></i>
                                            Please check the following:
                                        </strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="close"
                                            data-dismiss="alert">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                @endif
                                <div class="table-responsive">
                                    <table class="table table-striped" id="table-1">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Product Name</th>
                                                <th>Created By</th>
                                                <th>Updated By</th>
                                                <th>Status</th>
                                                <th>Created Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($products as $product)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <strong>
                                                            <i class="fas fa-box text-primary"></i>
                                                            {{ $product->name }}
                                                        </strong>
                                                    </td>
                                                    <td>
                                                        <i class="fas fa-user text-primary"></i>
                                                        {{ $product->creator->name ?? '-' }}
                                                    </td>
                                                    <td>
                                                        <i class="fas fa-user-edit text-info"></i>
                                                        {{ $product->updater->name ?? '-' }}
                                                    </td>
                                                    <td>
                                                        @if($product->status === 'active')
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
                                                        <strong>
                                                            <i class="fas fa-calendar-alt text-primary"></i>
                                                            {{ $product->created_at
                                                                ? $product->created_at->format('d M Y')
                                                                : '-' }}
                                                        </strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            <i class="far fa-clock"></i>
                                                            {{ $product->created_at
                                                                ? $product->created_at->format('h:i A')
                                                                : '-' }}
                                                        </small>
                                                    </td>
                                                    <td>
                                                        @can('samgri-product.show')
                                                            <a href="{{ route('admin.product-samgri.show', $product->id) }}" class="btn btn-sm btn-primary" title="View Details">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                        @endcan
                                                        @can('samgri-product.edit')
                                                            <a href="{{ route('admin.product-samgri.edit', $product->id) }}" class="btn btn-sm btn-warning" title="Edit Product">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @endcan
                                                        @can('samgri-product.destroy')
                                                            <form action="{{ route('admin.product-samgri.destroy', $product->id) }}"  method="POST" class="d-inline delete-product-form">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button" class="btn btn-sm btn-danger delete-product-btn"  data-name="{{ $product->name }}" title="Delete Product">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center">
                                                        <i class="fas fa-box-open text-muted"></i>
                                                        No Product Samagri found.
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
        <div class="modal fade"  id="importProductModal" tabindex="-1" role="dialog"  aria-labelledby="importProductModalLabel"  aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importProductModalLabel">
                            <i class="fas fa-file-import text-success"></i>
                            Import Product Samagri
                        </h5>
                        <button type="button"  class="close"  data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('admin.product-samgri.import') }}"  method="POST"  enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                Upload your Excel or CSV file to import products.
                                <br>
                                <small>
                                    Only the product name column is required.
                                </small>
                            </div>
                            <div class="form-group">
                                <label>
                                    Select Excel / CSV File
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="file"
                                    name="file"
                                    id="importFile"
                                    class="form-control"
                                    accept=".xlsx,.xls,.csv"
                                    required>
                                <small class="text-muted">
                                    Allowed formats: XLSX, XLS, CSV.
                                    Maximum file size: 5 MB.
                                </small>
                            </div>
                            <div class="alert alert-warning mb-0">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Important:</strong>
                                If any product name already exists,
                                the entire import will be cancelled.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button"   class="btn btn-secondary"  data-dismiss="modal">
                                <i class="fas fa-times"></i>
                                Cancel
                            </button>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-upload"></i>
                                Import Products
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endsection
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#table-1').DataTable({
                    order: []
                });
                @if($errors->any() || session('error'))
                    $('#importProductModal').modal('show');
                @endif
                $('#importProductModal').on('hidden.bs.modal', function() {
                    $('#importFile').val('');
                });
                $(document).on('click', '.delete-product-btn', function() {
                    let form = $(this).closest('form');
                    let productName = $(this).data('name');
                    Swal.fire({
                        title: 'Are you sure?',
                        html: 'Do you want to delete <strong>' + $('<div>').text(productName).html() + '</strong>?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="fas fa-trash"></i> Yes, Delete',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true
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