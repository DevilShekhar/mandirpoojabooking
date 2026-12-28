@can('samgri-product.show')
@extends('admin.layouts.app')
@section('title', 'Samagri Product Details')
@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Samagri Product Details</h4>
                        <div class="card-header-action">
                            @can('samgri-product.edit')
                                <a href="{{ route('admin.product-samgri.edit', $productSamgri->id) }}"  class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            @endcan
                            <a href="{{ route('admin.product-samgri.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="section-title mt-0">
                            Samagri Product Information
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th width="30%">
                                            <i class="fas fa-hashtag text-primary"></i>
                                            Product ID
                                        </th>
                                        <td>{{ $productSamgri->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>
                                            <i class="fas fa-box text-primary"></i>
                                            Product Name
                                        </th>
                                        <td>
                                            <strong>{{ $productSamgri->name }}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            <i class="fas fa-toggle-on text-primary"></i>
                                            Status
                                        </th>
                                        <td>
                                            @if($productSamgri->status === 'active')
                                                <span class="badge badge-success">
                                                    Active
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            <i class="fas fa-user text-primary"></i>
                                            Created By
                                        </th>
                                        <td>
                                            {{ $productSamgri->creator->name ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            <i class="fas fa-user-edit text-primary"></i>
                                            Updated By
                                        </th>
                                        <td>
                                            {{ $productSamgri->updater->name ?? '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            <i class="fas fa-calendar-alt text-primary"></i>
                                            Created At
                                        </th>
                                        <td>
                                            {{ $productSamgri->created_at
                                                ? $productSamgri->created_at->format('d M Y, h:i A')
                                                : '-' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>
                                            <i class="fas fa-clock text-primary"></i>
                                            Last Updated
                                        </th>
                                        <td>
                                            {{ $productSamgri->updated_at
                                                ? $productSamgri->updated_at->format('d M Y, h:i A')
                                                : '-' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('admin.product-samgri.index') }}"  class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Products
                        </a>
                        @can('samgri-product.edit')
                            <a href="{{ route('admin.product-samgri.edit', $productSamgri->id) }}"  class="btn btn-primary">
                                <i class="fas fa-edit"></i>
                                Edit Product
                            </a>
                        @endcan
                    </div>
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