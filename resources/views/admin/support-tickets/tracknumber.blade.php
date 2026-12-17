@extends('admin.layouts.app')
@section('title', 'Track Support Ticket')
@section('content')
@php
    $currentUser = auth()->user();
    $isCustomer = $currentUser  && $currentUser->hasRole('Customer') && (int) $currentUser->id === (int) $ticket->created_by;
    $isSupportExecutive = $currentUser  && $currentUser->hasRole('Support Executive') && (int) $currentUser->id === (int) $ticket->support_executive_id;
    $executiveHasReplied = $ticket->replies->contains(function ($reply) {
        return $reply->user
            && (
                $reply->user->hasRole('Support Executive')
                || $reply->user->hasRole('Admin')
                || $reply->user->hasRole('Super Admin')
                || $reply->user->hasRole('SuperAdmin')
            );
    });
    $showDiscussion = $isSupportExecutive || $executiveHasReplied;
    $canSendReply = $isSupportExecutive  || ($isCustomer && $executiveHasReplied);
    $isTicketPermanentlyClosed = in_array($ticket->status,['closed', 'cancelled'],true);
    $canReplyNow = $canSendReply && (!$isTicketPermanentlyClosed || $isSupportExecutive);
    $statusLabels = [
        'open' => 'Open',
        'in_progress' => 'In Progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
        'cancelled' => 'Cancelled',
    ];
    $statusClasses = [
        'open' => 'status-open',
        'in_progress' => 'status-progress',
        'resolved' => 'status-resolved',
        'closed' => 'status-closed',
        'cancelled' => 'status-cancelled',
    ];
    $priorityLabels = [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];
    $priorityClasses = [
        'low' => 'priority-low',
        'medium' => 'priority-medium',
        'high' => 'priority-high',
        'urgent' => 'priority-urgent',
    ];
@endphp
<style>
    .st-page {
        padding-bottom: 30px;
    }
    .st-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 10px;
        box-shadow: 0 2px 12px rgba(30, 45, 70, .045);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .st-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }

    .st-card-header h4 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #263445;
    }

    .st-card-body {
        padding: 22px;
    }

    .st-heading {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .st-heading-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #edf4ff;
        color: #2874c7;
        font-size: 15px;
    }

    .ticket-reference {
        font-size: 13px;
        color: #758397;
        margin-bottom: 7px;
    }

    .ticket-reference strong {
        color: #2874c7;
        font-weight: 700;
    }

    .ticket-subject {
        font-size: 21px;
        line-height: 1.4;
        font-weight: 700;
        color: #263445;
        margin: 0 0 18px;
    }

    .ticket-info {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .ticket-info-item {
        background: #f7f9fc;
        border: 1px solid #edf0f4;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 12px;
        color: #69788c;
    }

    .ticket-info-item strong {
        color: #344256;
        margin-left: 4px;
    }

    .status-badge,
    .priority-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .2px;
    }

    .status-open {
        background: #e8f2ff;
        color: #1765b1;
    }

    .status-progress {
        background: #fff4df;
        color: #a56a00;
    }

    .status-resolved {
        background: #e4f7ed;
        color: #18804b;
    }

    .status-closed {
        background: #edf0f3;
        color: #687585;
    }

    .status-cancelled {
        background: #ffebeb;
        color: #c0392b;
    }

    .priority-low {
        background: #e9f7ef;
        color: #27804d;
    }

    .priority-medium {
        background: #e8f2ff;
        color: #2366ad;
    }

    .priority-high {
        background: #fff3df;
        color: #ad710b;
    }

    .priority-urgent {
        background: #ffe8e8;
        color: #c0392b;
    }

    .st-detail-section {
        border-top: 1px solid #edf0f4;
        padding-top: 18px;
        margin-top: 18px;
    }

    .st-detail-section h6 {
        font-size: 13px;
        font-weight: 700;
        color: #344256;
        margin-bottom: 10px;
    }

    .st-detail-content {
        color: #657387;
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .st-attachment {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        background: #f5f8fc;
        border: 1px solid #e7edf4;
        border-radius: 6px;
        color: #2874c7;
        font-size: 12px;
        margin-top: 8px;
    }

    .st-attachment:hover {
        color: #155ca7;
        text-decoration: none;
    }

    .activity-list {
        position: relative;
        padding-left: 28px;
    }

    .activity-list:before {
        content: "";
        position: absolute;
        left: 8px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: #e8edf3;
    }

    .activity-item {
        position: relative;
        margin-bottom: 22px;
    }

    .activity-item:last-child {
        margin-bottom: 0;
    }

    .activity-marker {
        position: absolute;
        left: -27px;
        top: 5px;
        width: 18px;
        height: 18px;
        border: 3px solid #fff;
        border-radius: 50%;
        background: #2874c7;
        box-shadow: 0 0 0 1px #dce6f1;
        z-index: 1;
    }

    .activity-item.customer .activity-marker {
        background: #16a085;
    }

    .activity-content {
        background: #fafbfd;
        border: 1px solid #e9eef4;
        border-radius: 8px;
        padding: 15px 17px;
        margin-bottom:10px;
    }

    .activity-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 10px;
    }

    .activity-author {
        color: #344256;
        font-size: 13px;
        font-weight: 700;
    }

    .activity-type {
        color: #2874c7;
        font-size: 11px;
        font-weight: 600;
        margin-left: 6px;
    }

    .activity-date {
        color: #95a0ae;
        font-size: 11px;
    }

    .activity-message {
        color: #5f6e81;
        font-size: 13px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .activity-status {
        display: inline-block;
        margin-top: 12px;
        padding: 5px 9px;
        border-radius: 5px;
        background: #edf4fb;
        color: #47739e;
        font-size: 11px;
        font-weight: 600;
    }

    .activity-attachment {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 12px;
        padding: 7px 10px;
        background: #fff;
        border: 1px solid #e3eaf1;
        border-radius: 5px;
        color: #2874c7;
        font-size: 12px;
    }

    .activity-attachment:hover {
        text-decoration: none;
        color: #155ca7;
    }

    .activity-image {
        display: block;
        max-width: 180px;
        max-height: 130px;
        object-fit: cover;
        border-radius: 6px;
        margin-top: 12px;
        border: 1px solid #e6ebf1;
    }

    .st-empty {
        padding: 35px 15px;
        text-align: center;
        color: #8491a2;
        font-size: 13px;
    }

    .st-empty i {
        display: block;
        font-size: 30px;
        color: #c5cfda;
        margin-bottom: 12px;
    }

    .activity-footer {
        border-top: 1px solid #edf0f4;
        margin-top: 22px;
        padding-top: 18px;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        flex-wrap: wrap;
    }

    .waiting-panel {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 16px;
        background: #f2f7fd;
        border: 1px solid #dceafa;
        border-radius: 8px;
        color: #52708f;
        font-size: 13px;
        line-height: 1.7;
    }

    .waiting-panel i {
        color: #2874c7;
        font-size: 18px;
        margin-top: 2px;
    }

    .reply-modal .modal-content {
        border: 0;
        border-radius: 10px;
        overflow: hidden;
    }

    .reply-modal .modal-header {
        background: #f7f9fc;
        border-bottom: 1px solid #e9eef4;
        padding: 18px 22px;
    }

    .reply-modal .modal-title {
        color: #263445;
        font-size: 16px;
        font-weight: 700;
    }

    .reply-modal .modal-body {
        padding: 22px;
    }

    .reply-reference {
        padding: 10px 12px;
        background: #f3f7fc;
        border-radius: 6px;
        color: #68788c;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .reply-modal label {
        font-size: 12px;
        font-weight: 700;
        color: #46566a;
        margin-bottom: 7px;
    }

    .reply-modal .form-control {
        border-radius: 6px;
        border-color: #dfe6ee;
        font-size: 13px;
    }

    .reply-modal textarea {
        min-height: 130px;
        resize: vertical;
    }

    .st-btn {
        border-radius: 6px;
        padding: 9px 16px;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 767px) {
        .st-card-header,
        .st-card-body {
            padding: 16px;
        }

        .ticket-subject {
            font-size: 18px;
        }

        .activity-top {
            display: block;
        }

        .activity-date {
            display: block;
            margin-top: 5px;
        }
    }
</style>
<section class="section st-page">
    <div class="section-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-1"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Please check the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif
        <div class="st-card">
            <div class="st-card-header">
                <div class="st-heading">
                    <span class="st-heading-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </span>
                    <h4>Ticket Information</h4>
                </div>
                <span class="status-badge {{ $statusClasses[$ticket->status] ?? 'status-open' }}">
                    {{ $statusLabels[$ticket->status] ?? ucfirst(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </div>
            <div class="st-card-body">
                <div class="ticket-reference">
                    Ticket Reference:
                    <strong>{{ $ticket->ticket_number }}</strong>
                </div>
                <h3 class="ticket-subject">
                    {{ $ticket->subject }}
                </h3>
                <div class="ticket-info">
                    <div class="ticket-info-item">
                        Priority:
                        <span class="priority-badge {{ $priorityClasses[$ticket->priority] ?? 'priority-medium' }}">
                            {{ $priorityLabels[$ticket->priority] ?? ucfirst($ticket->priority) }}
                        </span>
                    </div>
                    <div class="ticket-info-item">
                        Category:
                        <strong>{{ $ticket->service_category ?? 'General' }}</strong>
                    </div>
                    <div class="ticket-info-item">
                        Created:
                        <strong>{{ optional($ticket->created_at)->format('d M Y, h:i A') }}</strong>
                    </div>                
                </div>
                <div class="st-detail-section">
                    <h6>
                        <i class="fas fa-align-left mr-1"></i>
                        Ticket Description
                    </h6>
                    <div class="st-detail-content">
                        {!! nl2br(e($ticket->remark)) !!}
                    </div>
                </div>
                @if($ticket->attachment)
                    <div class="st-detail-section">
                        <h6>
                            <i class="fas fa-paperclip mr-1"></i>
                            Original Attachment
                        </h6>
                        <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" class="st-attachment">
                            <i class="fas fa-file-download"></i>
                            View / Download Attachment
                        </a>
                    </div>
                @endif
            </div>
        </div>
        @if($showDiscussion)
            <div class="st-card">
                <div class="st-card-header">
                    <div class="st-heading">
                        <span class="st-heading-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </span>
                        <div>
                            <h4>Support Ticket Communication</h4>
                            <small class="text-muted">
                                {{ $ticket->replies->count() }} record(s)
                            </small>
                        </div>
                    </div>
                    @if($canReplyNow)
                        <button type="button" class="btn btn-primary st-btn"   data-toggle="modal"  data-target="#replyModal">
                            <i class="fas fa-paper-plane mr-1"></i>
                            {{ $isCustomer ? 'Send Request' : 'Reply to Customer' }}
                        </button>
                    @endif
                </div>
                <div class="st-card-body">
                    @forelse($ticket->replies as $reply)
                        @php
                            $replyUser = $reply->user;
                            $isSupportReply = $replyUser && (
                                $replyUser->hasRole('Support Executive')
                                || $replyUser->hasRole('Admin')
                                || $replyUser->hasRole('Super Admin')
                                || $replyUser->hasRole('SuperAdmin')
                            );
                            $activityType = $isSupportReply
                                ? 'Support Response'
                                : 'Customer Response';
                            $isImage = $reply->attachment && in_array(
                                strtolower(pathinfo($reply->attachment, PATHINFO_EXTENSION)),
                                ['jpg', 'jpeg', 'png', 'gif', 'webp']
                            );
                        @endphp
                        <div class="activity-list">
                            <div class="activity-item {{ $isSupportReply ? 'support' : 'customer' }}">
                                <span class="activity-marker"></span>
                                <div class="activity-content">
                                    <div class="activity-top">
                                        <div>
                                            <span class="activity-author">
                                                {{ $replyUser->name ?? 'User' }}
                                            </span>                                        
                                        </div>
                                        <span class="activity-date">
                                            <i class="far fa-clock mr-1"></i>
                                            {{ optional($reply->created_at)->format('d M Y, h:i A') }}
                                        </span>
                                    </div>
                                    <div class="activity-message">
                                        {!! nl2br(e($reply->remark)) !!}
                                    </div>
                                    @if($reply->status)
                                        <div>
                                            <span class="activity-status">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Status:
                                                {{ $statusLabels[$reply->status] ?? ucfirst(str_replace('_', ' ', $reply->status)) }}
                                            </span>
                                        </div>
                                    @endif
                                    @if($reply->attachment)
                                        @if($isImage)
                                            <a href="{{ asset('storage/' . $reply->attachment) }}"
                                               target="_blank">
                                                <img src="{{ asset('storage/' . $reply->attachment) }}"  alt="Reply attachment"  class="activity-image">
                                            </a>
                                        @endif
                                        <div>
                                            <a href="{{ asset('storage/' . $reply->attachment) }}" target="_blank"  class="activity-attachment">
                                                <i class="fas fa-paperclip"></i>
                                                {{ $reply->attachment_name ?: 'View Attachment' }}
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="st-empty">
                            <i class="fas fa-clipboard"></i>
                            No communication records are available yet.
                        </div>
                    @endforelse
                    @if($canReplyNow)
                        <div class="activity-footer">
                            <button type="button" class="btn btn-primary st-btn" data-toggle="modal"  data-target="#replyModal">
                                <i class="fas fa-paper-plane mr-1"></i>
                                {{ $isCustomer ? 'Send Request' : 'Reply to Customer' }}
                            </button>
                        </div>
                    @elseif($isCustomer && $isTicketPermanentlyClosed)
                        <div class="waiting-panel mt-3">
                            <i class="fas fa-lock"></i>
                            <div>
                                <strong>This ticket is {{ $ticket->status }}.</strong>
                                Customer replies are not available for closed or cancelled tickets.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            @if($isCustomer)
                <div class="st-card">
                    <div class="st-card-body">
                        <div class="waiting-panel">
                            <i class="fas fa-info-circle"></i>
                            <div>
                                <strong>Your ticket has been submitted successfully.</strong>
                                <br>
                                The support team will review your request and respond here.
                                You will be able to send a request after receiving the initial support response.
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endif
    </div>
</section>
@if($canReplyNow)
    <div class="modal fade reply-modal"  id="replyModal" tabindex="-1" role="dialog"   aria-labelledby="replyModalLabel"  aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="replyModalLabel">
                        <i class="fas fa-paper-plane mr-2"></i>
                        {{ $isCustomer ? 'Send Request to Support' : 'Reply to Customer' }}
                    </h5>
                    <button type="button"  class="close"  data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <form action="{{ route('support-tickets.track.reply', $ticket->ticket_number) }}" method="POST"   enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="reply-reference">
                            <i class="fas fa-ticket-alt mr-1"></i>
                            Ticket Reference:
                            <strong>{{ $ticket->ticket_number }}</strong>
                        </div>
                        <div class="form-group">
                            <label for="remark">
                                {{ $isCustomer ? 'Your Message' : 'Reply Message' }}
                                <span class="text-danger">*</span>
                            </label>
                            <textarea name="remark"  id="remark"  class="form-control @error('remark') is-invalid @enderror"
                                      placeholder="{{ $isCustomer ? 'Describe your request or provide additional information...' : 'Enter your response to the customer...' }}"
                                      required maxlength="10000">{{ old('remark') }}</textarea>
                            @error('remark')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        @if($isSupportExecutive)
                            <div class="form-group">
                                <label for="status">
                                    Update Ticket Status
                                </label>
                                <select name="status"  id="status"  class="form-control @error('status') is-invalid @enderror">
                                    <option value="">Keep Current Status</option>
                                    @foreach($statusLabels as $value => $label)
                                        <option value="{{ $value }}"
                                            {{ old('status', $ticket->status) == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                        <div class="form-group mb-0">
                            <label for="attachment">
                                Attachment
                                <small class="text-muted">(Optional, Max 10 MB)</small>
                            </label>
                            <input type="file"  name="attachment"  id="attachment" class="form-control @error('attachment') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.zip">
                            @error('attachment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Allowed: Images, PDF, Word, Excel, CSV, TXT and ZIP files.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button"   class="btn btn-light st-btn" data-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-primary st-btn">
                            <i class="fas fa-paper-plane mr-1"></i>
                            {{ $isCustomer ? 'Send Request' : 'Send Reply' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection
@section('scripts')
<script>
    $(document).ready(function () {
        @if($errors->has('remark') || $errors->has('attachment') || $errors->has('status'))
            $('#replyModal').modal('show');
        @endif
    });
</script>
@endsection