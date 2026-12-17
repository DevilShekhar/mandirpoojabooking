@extends('admin.layouts.app')
@section('title', 'Create Support Ticket')
@section('content')
@can('support-tickets.create')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Create Support Ticket</h4>
                        <div class="card-header-action">
                            <a href="{{ route('support-tickets.index') }}"
                               class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i>
                                Back to Tickets
                            </a>
                        </div>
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
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <strong>Please correct the following errors:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('support-tickets.store') }}"  method="POST"  enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label>
                                        Booking ID / Razorpay Order ID
                                    </label>
                                    <select name="reference_key" id="reference_key" class="form-control @error('reference_key') is-invalid @enderror">
                                        <option value="">
                                            No Booking / Order Reference
                                        </option>
                                        @forelse($references as $reference)
                                            <option  value="{{ $reference['key'] }}"  {{ old('reference_key') == $reference['key'] ? 'selected' : '' }}>
                                                {{ $reference['label'] }}
                                                - Record ID: {{ $reference['id'] }}
                                                - Order ID: {{ $reference['razorpay_order_id'] }}
                                            </option>
                                        @empty
                                            <option value="" disabled>
                                                No available orders found
                                            </option>
                                        @endforelse
                                    </select>
                                    @error('reference_key')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Only orders without an existing support ticket
                                        are displayed. An Order ID can only be used
                                        once to generate a support ticket.
                                    </small>
                                    @if(count($references) == 0)
                                        <div class="text-success mt-2">
                                            <i class="fas fa-check-circle"></i>
                                            All available orders already have tickets,
                                            or no orders were found.
                                        </div>
                                    @endif
                                </div>
                                <div class="form-group col-md-6">
                                    <label>
                                        Service Category
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="service_category" class="form-control @error('service_category') is-invalid @enderror" required>
                                        <option value="">
                                            Select Service Category
                                        </option>
                                        @foreach($serviceCategories as $key => $category)
                                            <option value="{{ $key }}" {{ old('service_category') == $key ? 'selected' : '' }}>
                                                {{ $category }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('service_category')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label>
                                        Priority
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select name="priority" class="form-control @error('priority') is-invalid @enderror"  required>
                                        <option value="">Select Priority</option>
                                        <option value="low"
                                            {{ old('priority') == 'low' ? 'selected' : '' }}>
                                            Low
                                        </option>
                                        <option value="medium"
                                            {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>
                                            Medium
                                        </option>
                                        <option value="high"
                                            {{ old('priority') == 'high' ? 'selected' : '' }}>
                                            High
                                        </option>
                                        <option value="urgent"
                                            {{ old('priority') == 'urgent' ? 'selected' : '' }}>
                                            Urgent
                                        </option>
                                    </select>
                                    @error('priority')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-12">
                                    <label>
                                        Subject
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text"  name="subject"
                                           class="form-control @error('subject') is-invalid @enderror"
                                           placeholder="Enter ticket subject"
                                           value="{{ old('subject') }}"
                                           maxlength="255"
                                           required>
                                    @error('subject')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-12">
                                    <label>
                                        Describe Your Issue
                                        <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="remark" rows="5"   class="form-control @error('remark') is-invalid @enderror"
                                        placeholder="Explain your issue in detail..."  required>{{ old('remark') }}</textarea>
                                    @error('remark')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-12">
                                    <label>Attachment</label>
                                    <input type="file"  name="attachment"
                                           id="attachment"  class="form-control-file @error('attachment') is-invalid @enderror"
                                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                    @error('attachment')
                                        <div class="text-danger mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Allowed formats: JPG, JPEG, PNG, WEBP.
                                        Maximum size: 5 MB.
                                    </small>
                                    <div id="attachmentPreviewContainer" class="mt-3"  style="display:none;">
                                        <img id="attachmentPreview"
                                             src=""
                                             alt="Attachment Preview"
                                             style="max-width:200px;max-height:200px;border:1px solid #ddd;border-radius:5px;padding:5px;">
                                        <button type="button" id="removeAttachment"   class="btn btn-danger btn-sm d-block mt-2">
                                            <i class="fas fa-trash"></i>
                                            Remove Image
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <a href="{{ route('support-tickets.index') }}" class="btn btn-secondary">
                                    Cancel
                                </a>
                                <button type="submit" id="submitTicket"   class="btn btn-primary">
                                    <i class="fas fa-paper-plane"></i>
                                    Create Ticket
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@else
    @php
        abort(403);
    @endphp
@endcan
@endsection
@push('scripts')
<script>
$(document).ready(function () {
    // Attachment preview
    $('#attachment').on('change', function () {
        const file = this.files[0];
        if (!file) {
            clearAttachment();
            return;
        }
        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];
        if (!allowedTypes.includes(file.type)) {
            alert('Please select JPG, JPEG, PNG or WEBP image.');
            clearAttachment();
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            alert('Image size must not exceed 5 MB.');
            clearAttachment();
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            $('#attachmentPreview').attr('src', e.target.result);
            $('#attachmentPreviewContainer').show();
        };
        reader.readAsDataURL(file);
    });
    // Remove attachment
    $('#removeAttachment').on('click', function () {
        clearAttachment();
    });
    function clearAttachment() {
        $('#attachment').val('');
        $('#attachmentPreview').attr('src', '');
        $('#attachmentPreviewContainer').hide();
    }
    // Prevent multiple form submissions
    $('form').on('submit', function () {
        const button = $('#submitTicket');
        if (button.prop('disabled')) {
            return false;
        }
        button.prop('disabled', true);
        button.html('<i class="fas fa-spinner fa-spin"></i> Generating...');
    });
});
</script>
@endpush