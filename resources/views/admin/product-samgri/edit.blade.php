@can('samgri-product.edit')
@extends('admin.layouts.app')
@section('title', 'Edit Samagri Product')
@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Edit Samagri Product</h4>
                        <div class="card-header-action">
                            <a href="{{ route('admin.product-samgri.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                    <form method="POST"  action="{{ route('admin.product-samgri.update', $productSamgri->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="section-title mt-0">
                                Samagri Product Information
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="name">
                                        Product Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="name" id="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $productSamgri->name) }}"
                                        placeholder="Enter Product Name"
                                        required>
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="status">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror"  required>
                                        <option value="active"
                                            {{ old('status', $productSamgri->status) == 'active' ? 'selected' : '' }}>
                                            Active
                                        </option>
                                        <option value="inactive"
                                            {{ old('status', $productSamgri->status) == 'inactive' ? 'selected' : '' }}>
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
                        </div>
                        <div class="card-footer text-right">
                            <a href="{{ route('admin.product-samgri.index') }}"
                                class="btn btn-secondary mr-1">
                                Cancel
                            </a>
                            <button type="reset" class="btn btn-light mr-1">
                                Reset
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@else
    @php
        abort(403);
    @endphp
@endcan