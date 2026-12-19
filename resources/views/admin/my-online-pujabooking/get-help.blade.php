
@extends('admin.layouts.app')
@section('title', 'Get Help')
@section('content')
@php
    $puja = $booking->puja ?? null;
    $bookingStatus = strtolower($booking->booking_status ?? 'pending');
    $statusClass = ['confirmed' => 'success', 'completed' => 'success', 'cancelled' => 'danger', 'pending' => 'warning'][$bookingStatus] ?? 'secondary';
    $pujaName = $puja->title ?? $booking->puja_name ?? 'Online Puja Booking';
    $templeName = $puja->temple_name ?? 'Not Available';
    $pujaDate = !empty($puja->puja_datetime) ? \Carbon\Carbon::parse($puja->puja_datetime)->format('d F Y, h:i A') : 'Not Available';
    $packageName = $booking->package_name ?? ($booking->package->name ?? 'Not Available');
    $currency = $booking->currency ?? 'INR';
    $amount = number_format((float) ($booking->amount ?? 0), 2);
    $bookingReference = $booking->order_number ?? $booking->id;
    $helpCategories = [
        'reschedule' => ['title' => 'Reschedule Booking', 'icon' => 'fas fa-calendar-alt', 'description' => 'Request a change to your Online Puja booking date or schedule.'],
        'cancellation' => ['title' => 'Cancel Booking', 'icon' => 'fas fa-calendar-times', 'description' => 'Request cancellation of your Online Puja booking.'],
        'online_puja' => ['title' => 'Online Puja Issue', 'icon' => 'fas fa-praying-hands', 'description' => 'Report an issue related to your online puja service.'],
        'darshan_ticket' => ['title' => 'Darshan Ticket Issue', 'icon' => 'fas fa-ticket-alt', 'description' => 'Get help with your darshan ticket or booking details.'],
        'payment_refund' => ['title' => 'Payment or Refund', 'icon' => 'far fa-credit-card', 'description' => 'Report payment failure, refund delay or payment-related issues.'],
        'other' => ['title' => 'Other Assistance', 'icon' => 'fas fa-headset', 'description' => 'Tell us about any other issue related to your booking.'],
    ];
    $helpStatuses = ['open' => 'warning', 'pending' => 'warning', 'in_progress' => 'info', 'resolved' => 'success', 'closed' => 'secondary', 'cancelled' => 'danger'];
    $helpRequests = $helpRequests ?? collect();
    $existingHelp = $existingHelp ?? $helpRequests->first();
    $hasExistingHelp = $existingHelp !== null;
    if ($hasExistingHelp && !$helpRequests->contains('id', $existingHelp->id)) {
        $helpRequests = collect([$existingHelp])->merge($helpRequests);
    }
@endphp
<style>
.help-page{color:#343a40}
.help-page .card{border:1px solid #e8e8e8;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.035);overflow:hidden}
.help-page .card-header{background:#fff;border-bottom:1px solid #eee;padding:17px 22px}
.help-page .card-header h4{font-size:16px;font-weight:700;margin:0;color:#30343a}
.booking-card{margin-bottom:24px}
.booking-card .card-body,.category-select-card .card-body,.help-form-card .card-body{padding:22px}
.booking-title{font-size:19px;font-weight:700;color:#292d32;margin-bottom:7px}
.booking-number{font-size:13px;color:#858585;margin-bottom:15px}
.booking-info{font-size:14px;margin-bottom:10px;color:#42464b}
.booking-info i{width:22px;color:#a58b68}
.booking-actions{display:flex;gap:10px;border-top:1px solid #eee;padding-top:16px;margin-top:18px}
.booking-action-btn{flex:1;text-align:center;border:1px solid #dedede;background:#fff;border-radius:25px;padding:10px;font-size:13px;font-weight:600;color:#555;transition:.2s}
.booking-action-btn:hover{border-color:#6777ef;color:#6777ef;text-decoration:none}
.booking-help-text{font-size:12px;color:#888;margin:12px 0 0}
.help-section-title{font-size:17px;font-weight:700;margin-bottom:16px;color:#30343a}
.category-select-card{margin-bottom:20px}
.category-label{font-size:14px;font-weight:600;color:#343a40;margin-bottom:9px}
.category-select{height:48px!important;border:1px solid #dedede!important;border-radius:8px!important;font-size:14px;padding:10px 14px;box-shadow:none!important}
.category-select:focus{border-color:#a58b68!important;box-shadow:0 0 0 3px rgba(165,139,104,.10)!important}
.selected-category-info{display:none;padding:14px 16px;margin-top:16px;background:#fcf9f4;border:1px solid #eee4d6;border-radius:8px}
.selected-category-info.show{display:flex;align-items:flex-start}
.selected-category-icon{font-size:20px;color:#a58b68;margin-right:13px;margin-top:3px;min-width:22px}
.selected-category-title{font-size:14px;font-weight:700;color:#343a40;margin-bottom:4px}
.selected-category-description{font-size:13px;color:#777;margin-bottom:0}
.help-form-card{margin-top:20px;display:none}
.help-form-card.show{display:block}
.help-form-card .form-control{border-radius:7px;min-height:42px}
.help-form-card textarea.form-control{min-height:120px}
.help-submit-btn{border-radius:7px;padding:10px 20px;font-weight:600}
.help-back-btn{border-radius:7px}
.existing-ticket-card{border-left:4px solid #d39e00!important;background:#fffdf5;margin-bottom:22px}
.existing-ticket-icon{width:48px;height:48px;min-width:48px;border-radius:50%;background:#fff1c2;color:#b8860b;display:flex;align-items:center;justify-content:center;font-size:21px}
.existing-ticket-number{font-size:19px;font-weight:700;color:#6777ef;margin-top:12px;letter-spacing:.3px}
.existing-ticket-status{display:inline-block;margin-top:10px}
.ticket-detail{font-size:13px;color:#666;margin-top:9px}
.ticket-detail i{width:19px;color:#a58b68}
.already-submitted-card{text-align:center;padding:25px 20px;margin-bottom:22px}
.already-submitted-icon{font-size:42px;color:#28a745;margin-bottom:12px}
.request-card{margin-top:25px}
.request-item{padding:16px 0;border-bottom:1px solid #eee}
.request-item:last-child{border-bottom:0}
.request-ticket{font-size:13px;font-weight:700;color:#6777ef}
.request-subject{font-weight:600;font-size:14px;margin:7px 0}
.request-meta{font-size:12px;color:#888;margin-top:5px}
.help-page .form-control.is-invalid{border-color:#dc3545}
.ticket-remark{background:#f8f9fa;border-left:3px solid #a58b68;padding:12px 15px;border-radius:5px;margin-top:14px;font-size:13px}
.attachment-upload-box{border:2px dashed #d6d6d6;border-radius:10px;background:#fafafa;padding:22px;text-align:center;transition:.2s}
.attachment-upload-box:hover{border-color:#6777ef;background:#f8f9ff}
.attachment-upload-icon{width:48px;height:48px;border-radius:50%;background:#eef0ff;color:#6777ef;display:flex;align-items:center;justify-content:center;font-size:21px;margin:0 auto 10px}
.attachment-upload-box label{font-weight:700;font-size:14px;color:#343a40;margin-bottom:5px}
.attachment-upload-box p{font-size:12px;color:#888;margin-bottom:12px}
.attachment-file-input{display:block;width:100%;font-size:13px;color:#555}
.attachment-preview{display:none;text-align:left;background:#fff;border:1px solid #e5e5e5;border-radius:8px;padding:12px;margin-top:14px}
.attachment-file-info{display:flex;align-items:center;min-width:0;gap:10px}
.attachment-file-icon{width:38px;height:38px;min-width:38px;border-radius:7px;background:#f0f1ff;color:#6777ef;display:flex;align-items:center;justify-content:center;font-size:17px}
.attachment-file-name{font-size:13px;font-weight:600;color:#343a40;overflow-wrap:anywhere}
.attachment-file-size{font-size:11px;color:#888;margin-top:3px}
.attachment-actions{display:flex;gap:7px;flex-wrap:wrap;margin-top:10px}
.attachment-btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;border-radius:5px;padding:6px 12px;font-size:12px;font-weight:600;text-decoration:none!important;border:1px solid #ddd;background:#fff;color:#555}
.attachment-btn.view{border-color:#6777ef;color:#6777ef}
.attachment-btn.download{border-color:#28a745;color:#28a745}
.attachment-btn:hover{opacity:.8}
.saved-attachment{border:1px solid #e7e7e7;border-radius:8px;background:#fff;padding:12px;margin-top:12px}
.saved-attachment-title{font-size:12px;color:#777;font-weight:600;margin-bottom:8px}
@media(max-width:576px){.booking-card .card-body,.category-select-card .card-body,.help-form-card .card-body{padding:15px}.help-page .card-header{padding:15px}.booking-actions{gap:7px}.booking-action-btn{padding:9px 5px;font-size:12px}.existing-ticket-card .card-body{padding:15px}.attachment-actions{gap:5px}}
</style>
<section class="section help-page">
    <div class="section-header">
        <h1><i class="fas fa-headset mr-2"></i>Get Help</h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item"><a href="{{ route('admin.my-online-pujabooking.index') }}">My Online Puja Bookings</a></div>
            <div class="breadcrumb-item active">Get Help</div>
        </div>
    </div>
    <div class="section-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger"><strong>Please correct the following errors:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <div class="card booking-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap">
                    <div><h5 class="booking-title">{{ $pujaName }}</h5><div class="booking-number">Booking ID: {{ $bookingReference }}</div></div>
                    <span class="badge badge-{{ $statusClass }} p-2">{{ ucfirst($booking->booking_status ?? 'Pending') }}</span>
                </div>
                <div class="booking-info"><i class="fas fa-place-of-worship"></i>Temple: {{ $templeName }}</div>
                <div class="booking-info"><i class="fas fa-calendar-alt"></i>Puja Date: {{ $pujaDate }}</div>
                <div class="booking-info"><i class="fas fa-box"></i>Package: {{ $packageName }}</div>
                <div class="booking-info"><i class="fas fa-rupee-sign"></i>Amount: {{ $currency }} {{ $amount }}</div>
                @if(!empty($booking->payment_status))
                    <div class="booking-info"><i class="fas fa-credit-card"></i>Payment Status: {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}</div>
                @endif
                @if(!empty($booking->created_at))
                    <div class="booking-info"><i class="far fa-calendar-check"></i>Booked On: {{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y, h:i A') }}</div>
                @endif
                <div class="booking-actions">
                    <a href="{{ route('admin.my-online-pujabooking.show', $booking->id) }}" class="booking-action-btn"><i class="fas fa-eye mr-1"></i>View Booking</a>
                    @if(!$hasExistingHelp)
                        <a href="#help-categories" class="booking-action-btn"><i class="fas fa-headset mr-1"></i>Get Help</a>
                    @else
                        <a href="#existing-ticket" class="booking-action-btn"><i class="fas fa-ticket-alt mr-1"></i>View Ticket</a>
                    @endif
                </div>
                <p class="booking-help-text">Manage your booking, request rescheduling or cancellation, or report a problem related to your Online Puja.</p>
            </div>
        </div>
        @if($hasExistingHelp)
            <div class="card existing-ticket-card" id="existing-ticket">
                <div class="card-body">
                    <div class="d-flex align-items-start">
                        <div class="existing-ticket-icon mr-3"><i class="fas fa-ticket-alt"></i></div>
                        <div class="flex-grow-1">
                            <h5 class="font-weight-bold mb-1">Get Help Request Already Submitted</h5>
                            <p class="text-muted mb-2">Your support request has already been registered for this Online Puja booking.</p>
                            <div class="existing-ticket-number"><i class="fas fa-ticket-alt mr-1"></i>{{ $existingHelp->ticket_number }}</div>
                            <div class="existing-ticket-status"><span class="badge badge-{{ $helpStatuses[$existingHelp->status] ?? 'secondary' }} p-2">{{ ucwords(str_replace('_', ' ', $existingHelp->status ?? 'open')) }}</span></div>
                            <div class="ticket-detail"><i class="fas fa-comment-alt"></i>Subject: {{ $existingHelp->subject }}</div>
                            <div class="ticket-detail"><i class="fas fa-list"></i>Category: {{ $helpCategories[$existingHelp->help_category]['title'] ?? ucfirst(str_replace('_', ' ', $existingHelp->help_category ?? 'Other')) }}</div>
                            @if(!empty($existingHelp->description))
                                <div class="ticket-detail"><i class="fas fa-align-left"></i>Description: {{ $existingHelp->description }}</div>
                            @endif
                            <div class="ticket-detail"><i class="far fa-calendar-check"></i>Submitted: {{ $existingHelp->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</div>
                            @if(!empty($existingHelp->attachment))
                                <div class="saved-attachment">
                                    <div class="saved-attachment-title"><i class="fas fa-paperclip mr-1"></i>Uploaded Attachment</div>
                                    <div class="attachment-file-info">
                                        <div class="attachment-file-icon"><i class="fas fa-file-alt"></i></div>
                                        <div class="flex-grow-1"><div class="attachment-file-name">{{ basename($existingHelp->attachment) }}</div><div class="attachment-file-size">Attached to ticket {{ $existingHelp->ticket_number }}</div></div>
                                    </div>
                                    <div class="attachment-actions">
                                        <a class="attachment-btn view" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existingHelp->attachment) }}" target="_blank" rel="noopener noreferrer"><i class="fas fa-eye"></i>View</a>
                                        <a class="attachment-btn download" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existingHelp->attachment) }}" download="{{ basename($existingHelp->attachment) }}"><i class="fas fa-download"></i>Download</a>
                                    </div>
                                </div>
                            @endif
                            @if(!empty($existingHelp->admin_remark))
                                <div class="ticket-remark"><strong><i class="fas fa-comment-dots mr-1"></i>Support Remark:</strong><p class="mb-0 mt-2">{{ $existingHelp->admin_remark }}</p></div>
                            @endif
                            @if(!empty($existingHelp->resolved_at))
                                <div class="ticket-detail mt-3"><i class="fas fa-check-circle"></i>Resolved On: {{ \Carbon\Carbon::parse($existingHelp->resolved_at)->format('d M Y, h:i A') }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="card already-submitted-card">
                <div class="card-body"><div class="already-submitted-icon"><i class="fas fa-check-circle"></i></div><h5 class="font-weight-bold">Your Request Has Already Been Submitted</h5><p class="text-muted mb-0">Your Get Help request is already registered. Please refer to your existing ticket for further assistance. You cannot create another request for this booking.</p></div>
            </div>
        @else
            <div id="help-categories">
                <h5 class="help-section-title"><i class="fas fa-headset mr-2 text-primary"></i>Get Help - Select Your Issue</h5>
                <div class="card category-select-card">
                    <div class="card-body">
                        <div class="form-group mb-0">
                            <label for="help_category_selector" class="category-label">Select Help Category <span class="text-danger">*</span></label>
                            <select id="help_category_selector" class="form-control category-select">
                                <option value="">-- Select Your Issue --</option>
                                @foreach($helpCategories as $key => $category)
                                    <option value="{{ $key }}" {{ old('help_category') == $key ? 'selected' : '' }}>{{ $category['title'] }}</option>
                                @endforeach
                            </select>
                            <p class="text-muted mt-2 mb-0" style="font-size:12px;"><i class="fas fa-info-circle mr-1"></i>Please select the category that best describes your issue.</p>
                            @error('help_category')<div class="text-danger mt-2">{{ $message }}</div>@enderror
                        </div>
                        <div class="selected-category-info" id="selected-category-info">
                            <div class="selected-category-icon"><i id="selected-category-icon" class="fas fa-info-circle"></i></div>
                            <div><div class="selected-category-title" id="selected-category-title">Selected Issue</div><p class="selected-category-description" id="selected-category-description">Please describe your issue.</p></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card help-form-card" id="help-form-card">
                <div class="card-header"><h4><i class="fas fa-comment-dots text-primary mr-2"></i>Issue Details</h4></div>
                <div class="card-body">
                    <form action="{{ route('my-online-pujabooking.get-help.store', $booking->id) }}" method="POST" enctype="multipart/form-data" id="support-request-form">
                        @csrf
                        <input type="hidden" name="help_category" id="help_category" value="{{ old('help_category') }}">
                        <div class="form-group">
                            <label for="subject">Subject <span class="text-danger">*</span></label>
                            <input type="text" id="subject" name="subject" class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}" placeholder="Enter your issue subject" maxlength="255" required>
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="description">Describe Your Issue <span class="text-danger">*</span></label>
                            <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="5" maxlength="5000" placeholder="Please explain your issue in detail..." required>{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label>Upload Attachment <small class="text-muted">(Optional)</small></label>
                            <div class="attachment-upload-box">
                                <div class="attachment-upload-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <label for="attachment">Choose a file to upload</label>
                                <p>Upload a screenshot or document related to your issue.</p>
                                <input type="file" id="attachment" name="attachment" class="attachment-file-input @error('attachment') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                                <small class="form-text text-muted mt-2">JPG, JPEG, PNG, PDF, DOC, DOCX | Maximum 5 MB</small>
                                <div class="attachment-preview" id="attachment-preview">
                                    <div class="attachment-file-info">
                                        <div class="attachment-file-icon"><i class="fas fa-file-alt"></i></div>
                                        <div class="flex-grow-1"><div class="attachment-file-name" id="attachment-name"></div><div class="attachment-file-size" id="attachment-size"></div></div>
                                    </div>
                                </div>
                            </div>
                            @error('attachment')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <button type="button" class="btn btn-light help-back-btn" id="change-category"><i class="fas fa-arrow-left mr-1"></i>Change Category</button>
                            <button type="submit" class="btn btn-primary help-submit-btn mt-2 mt-sm-0" id="submit-help-request"><i class="fas fa-paper-plane mr-1"></i>Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
        @if($helpRequests->count())
            <div class="card request-card">
                <div class="card-header"><h4><i class="fas fa-history text-primary mr-2"></i>Your Help Request History</h4></div>
                <div class="card-body">
                    @foreach($helpRequests as $help)
                        <div class="request-item">
                            <div class="d-flex justify-content-between align-items-center flex-wrap">
                                <span class="request-ticket"><i class="fas fa-ticket-alt mr-1"></i>{{ $help->ticket_number }}</span>
                                <span class="badge badge-{{ $helpStatuses[$help->status] ?? 'secondary' }}">{{ ucwords(str_replace('_', ' ', $help->status ?? 'open')) }}</span>
                            </div>
                            <div class="request-subject">{{ $help->subject }}</div>
                            <div class="request-meta">Category: {{ $helpCategories[$help->help_category]['title'] ?? ucfirst(str_replace('_', ' ', $help->help_category ?? 'Other')) }} &nbsp; | &nbsp; Submitted: {{ $help->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</div>
                            @if(!empty($help->attachment))
                                <div class="saved-attachment">
                                    <div class="saved-attachment-title"><i class="fas fa-paperclip mr-1"></i>Uploaded Attachment</div>
                                    <div class="attachment-file-info">
                                        <div class="attachment-file-icon"><i class="fas fa-file-alt"></i></div>
                                        <div class="flex-grow-1"><div class="attachment-file-name">{{ basename($help->attachment) }}</div><div class="attachment-file-size">Attached to ticket {{ $help->ticket_number }}</div></div>
                                    </div>
                                    <div class="attachment-actions">
                                        <a class="attachment-btn view" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($help->attachment) }}" target="_blank" rel="noopener noreferrer"><i class="fas fa-eye"></i>View</a>
                                        <a class="attachment-btn download" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($help->attachment) }}" download="{{ basename($help->attachment) }}"><i class="fas fa-download"></i>Download</a>
                                    </div>
                                </div>
                            @endif
                            @if(!empty($help->admin_remark))
                                <div class="ticket-remark"><strong>Support Remark:</strong><p class="mb-0 mt-2">{{ $help->admin_remark }}</p></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="mt-4 mb-4"><a href="{{ route('admin.my-online-pujabooking.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i>Back to My Bookings</a></div>
    </div>
</section>
@if(!$hasExistingHelp)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const categories = @json($helpCategories);
    const categorySelect = document.getElementById('help_category_selector');
    const categoryInput = document.getElementById('help_category');
    const formCard = document.getElementById('help-form-card');
    const categoryInfo = document.getElementById('selected-category-info');
    const categoryTitle = document.getElementById('selected-category-title');
    const categoryDescription = document.getElementById('selected-category-description');
    const categoryIcon = document.getElementById('selected-category-icon');
    const changeCategoryBtn = document.getElementById('change-category');
    const supportForm = document.getElementById('support-request-form');
    const submitButton = document.getElementById('submit-help-request');
    const attachmentInput = document.getElementById('attachment');
    const attachmentPreview = document.getElementById('attachment-preview');
    const attachmentName = document.getElementById('attachment-name');
    const attachmentSize = document.getElementById('attachment-size');
    if (!categorySelect || !categoryInput || !formCard || !supportForm) return;
    function selectCategory(value, shouldScroll = true) {
        if (!categories[value]) {
            categoryInput.value = '';
            categoryInfo.classList.remove('show');
            formCard.classList.remove('show');
            return;
        }
        categoryInput.value = value;
        categoryTitle.textContent = categories[value].title;
        categoryDescription.textContent = categories[value].description;
        categoryIcon.className = categories[value].icon;
        categoryInfo.classList.add('show');
        formCard.classList.add('show');
        if (shouldScroll) formCard.scrollIntoView({behavior:'smooth',block:'nearest'});
    }
    categorySelect.addEventListener('change', function () { selectCategory(this.value); });
    if (changeCategoryBtn) {
        changeCategoryBtn.addEventListener('click', function () {
            categorySelect.value = '';
            categoryInput.value = '';
            categoryInfo.classList.remove('show');
            formCard.classList.remove('show');
            categorySelect.scrollIntoView({behavior:'smooth',block:'center'});
            categorySelect.focus();
        });
    }
    if (attachmentInput) {
        attachmentInput.addEventListener('change', function () {
            const file = this.files[0];
            attachmentPreview.style.display = 'none';
            if (!file) return;
            const allowedExtensions = ['jpg','jpeg','png','pdf','doc','docx'];
            const extension = file.name.split('.').pop().toLowerCase();
            if (!allowedExtensions.includes(extension)) {
                alert('Invalid file format. Please upload JPG, JPEG, PNG, PDF, DOC or DOCX.');
                this.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must not exceed 5 MB.');
                this.value = '';
                return;
            }
            attachmentName.textContent = file.name;
            attachmentSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB';
            attachmentPreview.style.display = 'block';
        });
    }
    supportForm.addEventListener('submit', function (e) {
        if (!categoryInput.value || !categories[categoryInput.value]) {
            e.preventDefault();
            alert('Please select a help category before submitting your request.');
            categorySelect.focus();
            categorySelect.scrollIntoView({behavior:'smooth',block:'center'});
            return false;
        }
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Submitting...';
        }
    });
    const oldCategory = categoryInput.value;
    if (oldCategory && categories[oldCategory]) {
        categorySelect.value = oldCategory;
        selectCategory(oldCategory, false);
    }
});
</script>
@endif
@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const successMessage = @json(session('success'));
    if (typeof window.Swal !== 'undefined') {
        window.Swal.fire({
            icon:'success',
            title:'Request Submitted Successfully!',
            text:successMessage,
            confirmButtonText:'OK',
            confirmButtonColor:'#6777ef',
            allowOutsideClick:false,
            allowEscapeKey:false
        });
    }
});
</script>
@endif
@endsection
