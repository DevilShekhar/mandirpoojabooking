@extends('admin.layouts.app')
@section('title', 'Get Help Escalations')
@section('content')
@php
    use Illuminate\Support\Facades\Storage;
    $user = auth()->user();
    $isExecutive = $user && $user->hasRole('Support Executive');
    $isAdmin = $user && (
        $user->hasRole('Admin') ||
        $user->hasRole('Super Admin')
    );
    $mode = $pageMode ?? 'list';
    $statusColors = [
        'open' => 'warning',
        'pending' => 'warning',
        'in_progress' => 'info',
        'replied' => 'success',
        'returned' => 'primary',
        'resolved' => 'success',
        'closed' => 'secondary',
    ];
    $statusLabels = [
        'open' => 'Open',
        'pending' => 'Pending',
        'in_progress' => 'In Progress',
        'replied' => 'Replied',
        'returned' => 'Returned to Executive',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];
    $categoryLabels = [
        'reschedule' => 'Reschedule Booking',
        'cancellation' => 'Cancel Booking',
        'online_puja' => 'Online Puja',
        'darshan_ticket' => 'Darshan Ticket',
        'payment_refund' => 'Payment & Refund',
        'other' => 'Other Issue',
    ];
    $statusColor = function ($status) use ($statusColors) {
        return $statusColors[strtolower($status ?? 'open')] ?? 'secondary';
    };
    $statusLabel = function ($status) use ($statusLabels) {
        $status = strtolower($status ?? 'open');
        return $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status));
    };
    $formatCategory = function ($category) use ($categoryLabels) {
        return $categoryLabels[$category]  ?? ucfirst(str_replace('_', ' ', $category ?? 'Other'));
    };
@endphp
@can('Escalations-tickets.create')
<style>
.escalation-page { color:#343a40; }
.escalation-page .card {
    border:1px solid #e8e8e8;
    border-radius:12px;
    box-shadow:0 2px 8px rgba(0,0,0,.035);
    overflow:hidden;
    margin-bottom:22px;
}
.escalation-page .card-header {
    background:#fff;
    border-bottom:1px solid #eee;
    padding:17px 20px;
}
.escalation-page .card-header h4 {
    font-size:16px;
    font-weight:700;
    margin:0;
    color:#343a40;
}
.escalation-page .card-body { padding:22px; }
.escalation-ticket {
    font-size:14px;
    font-weight:700;
    color:#74304c;
    overflow-wrap:anywhere;
}
.escalation-subject {
    font-size:15px;
    font-weight:600;
    margin:8px 0;
}
.escalation-meta {
    font-size:12px;
    color:#888;
    line-height:1.9;
}
.escalation-description {
    font-size:13px;
    color:#555;
    white-space:pre-wrap;
    overflow-wrap:anywhere;
    line-height:1.7;
}
.escalation-info {
    padding:14px 16px;
    background:#fcf9f4;
    border:1px solid #eee4d6;
    border-radius:9px;
    margin-bottom:18px;
}
.escalation-info-item {
    font-size:13px;
    margin-bottom:10px;
}
.escalation-info-item:last-child { margin-bottom:0; }
.escalation-info-item i {
    width:21px;
    color:#a58b68;
}
.escalation-form .form-control,
.escalation-modal .form-control {
    border-radius:7px;
    font-size:14px;
}
.escalation-form .form-control {
    min-height:43px;
}
.escalation-form textarea.form-control,
.escalation-modal textarea.form-control {
    min-height:125px;
}
.escalation-form .form-control:focus,
.escalation-modal .form-control:focus {
    border-color:#a58b68;
    box-shadow:0 0 0 3px rgba(165,139,104,.10);
}
.escalation-submit-btn,
.escalation-reply-btn {
    background: #74304c;
    border-color: #74304c;
    color: #fff;
    border-radius: 7px;
    font-weight: 600;
    transition: all 0.25s ease;
}
.escalation-submit-btn:hover,
.escalation-reply-btn:hover {
    background: #572238;
    border-color: #572238;
    color: #000 !important;
    box-shadow: 0 4px 10px rgba(116, 48, 76, 0.25);
    transform: translateY(-1px);
}
.escalation-submit-btn:focus,
.escalation-reply-btn:focus {
    background: #572238;
    border-color: #572238;
    color: #fff;
    outline: none;
    box-shadow: 0 0 0 3px rgba(116, 48, 76, 0.2);
}
.escalation-submit-btn:active,
.escalation-reply-btn:active {
    background: #482032 !important;
    border-color: #482032 !important;
    color: #fff !important;
    transform: translateY(0);
}
.escalation-submit-btn:disabled,
.escalation-reply-btn:disabled {
    background: #a77b8b;
    border-color: #a77b8b;
    color: #fff;
    opacity: 0.7;
    cursor: not-allowed;
}
.escalation-submit-btn {
    padding:10px 20px;
}
.escalation-submit-btn:hover,
.escalation-reply-btn:hover {
    background:#592239;
    border-color:#592239;
    color:#fff;
}
.escalation-list-item {
    padding:19px 0;
    border-bottom:1px solid #eee;
}
.escalation-list-item:last-child { border-bottom:0; }
.escalation-status {
    padding:7px 11px;
    font-size:12px;
    border-radius:5px;
}
.escalation-actions {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    flex-wrap:wrap;
    gap:8px;
    margin-top:14px;
}
.escalation-conversation {
    margin-top:20px;
    padding:18px;
    border-radius:9px;
    background:#fafafa;
    border:1px solid #eee;
}
.escalation-message {
    padding:14px;
    border-left:3px solid #4e9b73;
    background:#f5faf7;
    border-radius:0 8px 8px 0;
    margin-bottom:13px;
}
.escalation-message.executive-message {
    border-left-color:#5b9bd5;
    background:#f5f9fd;
}
.escalation-message:last-child { margin-bottom:0; }
.escalation-message-text {
    white-space:pre-wrap;
    overflow-wrap:anywhere;
    font-size:13px;
    color:#444;
    line-height:1.7;
    margin:10px 0;
}
.escalation-message-meta {
    font-size:11px;
    color:#888;
}

.escalation-empty {
    padding:28px 15px;
    text-align:center;
    color:#888;
}

.escalation-empty i {
    display:block;
    font-size:32px;
    margin-bottom:10px;
}

.escalation-modal .modal-content {
    border:0;
    border-radius:12px;
    overflow:hidden;
}

.escalation-modal .modal-header {
    background:#74304c;
    color:#fff;
    padding:17px 22px;
}

.escalation-modal .modal-header .close {
    color:#fff;
    opacity:1;
    text-shadow:none;
}

.escalation-modal .modal-body { padding:22px; }

.escalation-modal .modal-footer {
    border-top:1px solid #eee;
    padding:15px 22px;
}

.escalation-filter {
    display:flex;
    align-items:center;
    flex-wrap:wrap;
    gap:10px;
}

.escalation-filter .form-control {
    min-width:160px;
    max-width:210px;
    border-radius:7px;
    height:40px;
    font-size:13px;
}

.escalation-attachment {
    display:inline-block;
    margin-top:8px;
    font-size:12px;
}

@media(max-width:576px) {
    .escalation-page .card-body { padding:15px; }
    .escalation-actions { justify-content:flex-start; }
    .escalation-conversation { padding:12px; }
    .escalation-filter .form-control {
        max-width:100%;
        width:100%;
    }
}
</style>
<section class="section escalation-page">
    <div class="section-header">
        <h1>
            <i class="fas fa-share-square mr-2"></i>
            @if($mode === 'forward')
                Forward Get Help to Admin
            @elseif($mode === 'conversation')
                Escalation Conversation
            @else
                Get Help Escalations
            @endif
        </h1>
        <div class="section-header-breadcrumb">
            <div class="breadcrumb-item active">
                Get Help Escalations
            </div>
        </div>
    </div>
    <div class="section-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle mr-2"></i>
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
        @if($mode === 'list')
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h4>
                            <i class="fas fa-ticket-alt mr-2 text-primary"></i>
                            {{ $isExecutive ? 'My Forwarded Get Help Requests' : 'All Get Help Escalations' }}
                        </h4>
                        <span class="badge badge-light p-2">
                            {{ $escalations->total() }} Records
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('get-help-escalations.index') }}" class="mb-4">
                        <div class="escalation-filter">
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                @foreach($statusLabels as $key => $label)
                                    <option value="{{ $key }}"
                                        {{ request('status') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <a href="{{ route('get-help-escalations.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-redo mr-1"></i> Reset
                            </a>
                        </div>
                    </form>
                    @forelse($escalations as $escalation)
                        @php
                            $help = $escalation->getHelp;
                        @endphp
                        <div class="escalation-list-item">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="escalation-ticket">
                                        <i class="fas fa-ticket-alt mr-1"></i>
                                        {{ $escalation->ticket_number ?? $help->ticket_number ?? 'N/A' }}
                                    </div>
                                    <div class="escalation-subject">
                                        {{ $help->subject ?? 'Get Help Request' }}
                                    </div>
                                    <div class="escalation-meta">
                                        <div>
                                            <i class="fas fa-user mr-1"></i>
                                            Customer:
                                            {{ $help->customer->name ?? 'N/A' }}
                                        </div>
                                        <div>
                                            <i class="fas fa-user-headset mr-1"></i>
                                            Forwarded By:
                                            {{ $escalation->escalatedBy->name ?? 'N/A' }}
                                        </div>
                                        @if($isAdmin)
                                            <div>
                                                <i class="fas fa-user-shield mr-1"></i>
                                                Assigned Admin:
                                                {{ $escalation->assignedAdmin->name ?? 'Not Assigned' }}
                                            </div>
                                        @endif
                                        <div>
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            {{ $escalation->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-md-right mt-2">
                                    <span class="badge badge-{{ $statusColor($escalation->status) }} escalation-status">
                                        {{ $statusLabel($escalation->status) }}
                                    </span>
                                    <div class="escalation-meta mt-2">
                                        Category:
                                        {{ $formatCategory($help->help_category ?? null) }}
                                    </div>
                                </div>
                            </div>
                            @if($escalation->escalation_remark)
                                <div class="mt-3 p-3" style="background:#fcf9f4;border-radius:8px;">
                                    <strong>
                                        <i class="fas fa-comment-alt mr-1"></i>
                                        Escalation Remark
                                    </strong>
                                    <div class="escalation-description mt-2">
                                        {{ $escalation->escalation_remark }}
                                    </div>
                                </div>
                            @endif
                            <div class="escalation-actions">
                                <a href="{{ route('get-help-escalations.show', $escalation->id) }}"  class="btn btn-sm btn-primary">
                                    <i class="fas fa-comments mr-1"></i>
                                    View Conversation
                                </a>
                                @if($isExecutive && $help)
                                    <a href="{{ route('get-help-escalations.create', $help->id) }}" class="btn btn-sm btn-outline-secondary">
                                        <i class="fas fa-share-square mr-1"></i>
                                        View / Forward
                                    </a>
                                @endif
                                @if($isAdmin)
                                    <button type="button"  class="btn btn-sm escalation-reply-btn js-open-escalation-modal"  data-ticket="{{ $escalation->ticket_number }}"
                                            data-url="{{ route('get-help-escalations.reply', $escalation->id) }}">
                                        <i class="fas fa-reply mr-1"></i>
                                        Reply to Executive
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="escalation-empty">
                            <i class="far fa-folder-open"></i>
                            <h6>No Escalations Found</h6>
                            <p class="mb-0">There are no escalation records available.</p>
                        </div>
                    @endforelse
                    @if($escalations->hasPages())
                        <div class="mt-4">
                            {{ $escalations->links() }}
                        </div>
                    @endif
                </div>
            </div>
        @elseif($mode === 'forward')
            @php
                $help = $getHelp ?? $help ?? null;
            @endphp
            @if($help)
                <div class="card">
                    <div class="card-header">
                        <h4>
                            <i class="fas fa-share-square mr-2 text-primary"></i>
                            Forward Get Help to Admin
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="escalation-info">
                            <div class="escalation-info-item">
                                <i class="fas fa-ticket-alt"></i>
                                Ticket:
                                <strong>{{ $help->ticket_number }}</strong>
                            </div>
                            <div class="escalation-info-item">
                                <i class="fas fa-user"></i>
                                Customer:
                                <strong>{{ $help->customer->name ?? 'N/A' }}</strong>
                            </div>
                            <div class="escalation-info-item">
                                <i class="fas fa-tag"></i>
                                Subject:
                                <strong>{{ $help->subject }}</strong>
                            </div>
                            <div class="escalation-info-item">
                                <i class="fas fa-list"></i>
                                Category:
                                <strong>{{ $formatCategory($help->help_category) }}</strong>
                            </div>
                        </div>
                        <h6 class="font-weight-bold mb-3">Customer's Original Issue</h6>
                        <div class="p-3 mb-4"  style="background:#fafafa;border:1px solid #eee;border-radius:8px;">
                            <div class="escalation-description">
                                {{ $help->description ?? 'No description available.' }}
                            </div>
                            @if($help->attachment)
                                <a href="{{ Storage::disk('public')->url($help->attachment) }}"  target="_blank"   rel="noopener noreferrer" class="escalation-attachment">
                                    <i class="fas fa-paperclip mr-1"></i>
                                    View Customer Attachment
                                </a>
                            @endif
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-1"></i>
                            Admin remarks and escalation conversations are private.
                            Customers cannot see these messages.
                        </div>
                        <form action="{{ route('get-help-escalations.forward', $help->id) }}"   method="POST" id="forwardEscalationForm"  class="escalation-form">
                            @csrf
                            <div class="form-group">
                                <label>
                                    Forward Remark
                                    <span class="text-danger">*</span>
                                </label>
                                <textarea name="escalation_remark"  class="form-control"  rows="6"  maxlength="5000" required
                                          placeholder="Explain why this issue needs Admin assistance...">{{ old('escalation_remark') }}</textarea>
                            </div>
                            <div class="d-flex justify-content-between flex-wrap">
                                <a href="{{ route('get-help-escalations.index') }}"  class="btn btn-light">
                                    <i class="fas fa-arrow-left mr-1"></i> Back
                                </a>
                                <button type="submit"  class="btn escalation-submit-btn"  id="forwardSubmitBtn">
                                    <i class="fas fa-share-square mr-1"></i>
                                    Forward to Admin
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="alert alert-danger">Get Help request not found.</div>
            @endif
        @elseif($mode === 'conversation')
            @php
                $escalation = $escalation ?? $getHelpEscalation ?? null;
                $help = $escalation->getHelp ?? null;
            @endphp
            @if($escalation)
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <h4>
                                <i class="fas fa-comments mr-2 text-primary"></i>
                                Escalation Conversation
                            </h4>                          
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="escalation-info">
                            <div class="escalation-info-item">
                                <i class="fas fa-ticket-alt"></i>
                                Ticket:
                                <strong>{{ $escalation->ticket_number }}</strong>
                            </div>
                            <div class="escalation-info-item">
                                <i class="fas fa-user"></i>
                                Customer:
                                <strong>{{ $help->customer->name ?? 'N/A' }}</strong>
                            </div>
                            <div class="escalation-info-item">
                                <i class="fas fa-user-headset"></i>
                                Forwarded By:
                                <strong>{{ $escalation->escalatedBy->name ?? 'N/A' }}</strong>
                            </div>
                            <div class="escalation-info-item">
                                <i class="fas fa-user-shield"></i>
                                Assigned Admin:
                                <strong>{{ $escalation->assignedAdmin->name ?? 'Not Assigned' }}</strong>
                            </div>
                            <div class="escalation-info-item">
                                <i class="far fa-calendar-alt"></i>
                                Created:
                                <strong>{{ $escalation->created_at?->format('d M Y, h:i A') ?? 'N/A' }}</strong>
                            </div>
                        </div>
                        <h6 class="font-weight-bold mb-3">Original Customer Issue</h6>
                        <div class="p-3 mb-4" style="background:#fafafa;border:1px solid #eee;border-radius:8px;">
                            <h6 class="font-weight-bold">
                                {{ $help->subject ?? 'Get Help Request' }}
                            </h6>
                            <div class="escalation-description">
                                {{ $help->description ?? 'No description available.' }}
                            </div>
                            @if($help && $help->attachment)
                                <a href="{{ Storage::disk('public')->url($help->attachment) }}"  target="_blank"  rel="noopener noreferrer"  class="escalation-attachment">
                                    <i class="fas fa-paperclip mr-1"></i>
                                    View Customer Attachment
                                </a>
                            @endif
                        </div>
                        <div class="escalation-message executive-message">
                            <div class="d-flex justify-content-between flex-wrap">
                                <strong>
                                    <i class="fas fa-user-headset mr-1"></i>
                                    {{ $escalation->escalatedBy->name ?? 'Support Executive' }}
                                </strong>
                                <span class="escalation-message-meta">
                                    {{ $escalation->created_at?->format('d M Y, h:i A') }}
                                </span>
                            </div>
                            <div class="escalation-message-text">
                                {{ $escalation->escalation_remark }}
                            </div>
                        </div>
                        <div class="escalation-conversation">
                            <h6 class="font-weight-bold mb-3">
                                <i class="fas fa-comments mr-1 text-primary"></i>
                                Admin & Support Executive Conversation
                            </h6>
                            @forelse($escalation->replies ?? [] as $reply)
                                @php
                                    $isExecutiveReply =  (int) ($reply->user_id ?? 0) ===  (int) ($escalation->escalated_by ?? 0);
                                @endphp
                                <div class="escalation-message {{ $isExecutiveReply ? 'executive-message' : '' }}">
                                    <div class="d-flex justify-content-between flex-wrap">
                                        <strong>
                                            <i class="fas {{ $isExecutiveReply ? 'fa-user-headset' : 'fa-user-shield' }} mr-1"></i>
                                            {{ $reply->user->name ?? ($isExecutiveReply ? 'Support Executive' : 'Admin') }}
                                        </strong>
                                        <span class="escalation-message-meta">
                                            {{ $reply->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                        </span>
                                    </div>
                                    <div class="escalation-message-text">
                                        {{ $reply->remark }}
                                    </div>
                                    @if($reply->attachment)
                                        <a href="{{ Storage::disk('public')->url($reply->attachment) }}"  target="_blank"  rel="noopener noreferrer" class="escalation-attachment">
                                            <i class="fas fa-paperclip mr-1"></i>
                                            {{ $reply->attachment_name ?? 'View Attachment' }}
                                        </a>
                                    @endif
                                </div>
                            @empty
                                <div class="escalation-empty">
                                    <i class="far fa-comments"></i>
                                    No follow-up replies yet.
                                </div>
                            @endforelse
                        </div>
                        <div class="escalation-actions">
                            @if($isAdmin || $isExecutive)
                                <button type="button" class="btn escalation-reply-btn js-open-escalation-modal"
                                        data-ticket="{{ $escalation->ticket_number }}"
                                        data-url="{{ route('get-help-escalations.reply', $escalation->id) }}">
                                    <i class="fas fa-reply mr-1"></i>
                                    {{ $isAdmin ? 'Reply to Support Executive' : 'Follow Up with Admin' }}
                                </button>
                            @endif                       
                            <a href="{{ route('get-help-escalations.index') }}" class="btn btn-light">
                                <i class="fas fa-arrow-left mr-1"></i>
                                Back to Escalations
                            </a>
                        </div>
                    </div>
                </div>
                @if($isAdmin)
                    <div class="modal fade escalation-modal"  id="returnExecutiveModal"  tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <form action="{{ route('get-help-escalations.return', $escalation->id) }}"  method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">
                                            <i class="fas fa-undo mr-2"></i>
                                            Return to Support Executive
                                        </h5>
                                        <button type="button"  class="close"   data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="alert alert-info">
                                            This remark is private and will only be visible to the assigned Support Executive.
                                        </div>
                                        <div class="form-group">
                                            <label>
                                                Admin Remark
                                                <span class="text-danger">*</span>
                                            </label>
                                            <textarea name="remark" class="form-control"  rows="5" maxlength="5000" required
                                                placeholder="Enter instructions for Support Executive..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button"  class="btn btn-light"  data-dismiss="modal">
                                            Cancel
                                        </button>
                                        <button type="submit" class="btn escalation-submit-btn">
                                            <i class="fas fa-paper-plane mr-1"></i>
                                            Return to Executive
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            @else
                <div class="alert alert-danger">
                    Escalation record not found.
                </div>
            @endif
        @endif
    </div>
</section>
@if($isAdmin || $isExecutive)
<div class="modal fade escalation-modal" id="escalationReplyModal" tabindex="-1" role="dialog"  aria-labelledby="escalationReplyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form id="escalationReplyForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="escalationReplyModalLabel">
                            <i class="fas fa-reply mr-2"></i>
                            @if($isAdmin)
                                Reply to Support Executive
                            @else
                                Follow Up with Admin
                            @endif
                        </h5>
                        <small>
                            Ticket Number:
                            <strong id="escalationReplyTicket">-</strong>
                        </small>
                    </div>
                    <button type="button"  class="close" data-dismiss="modal"  aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-shield-alt mr-1"></i>
                        @if($isAdmin)
                            Your reply will be sent privately to the Support Executive. The customer cannot see this message.
                        @else
                            Your follow-up will be sent privately to Admin/Super Admin. The customer cannot see this message.
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="escalation_reply_remark">
                            Your Reply / Remark
                            <span class="text-danger">*</span>
                        </label>
                        <textarea name="remark" id="escalation_reply_remark" class="form-control" rows="6" maxlength="5000" required
                                  placeholder="Write your message here..."></textarea>
                    </div>
                    <div class="form-group">
                        <label for="escalation_reply_attachment">
                            Attachment (Optional)
                        </label>
                        <input type="file" name="attachment"  id="escalation_reply_attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                        <small class="form-text text-muted">
                            JPG, JPEG, PNG, PDF, DOC, DOCX. Maximum 5 MB.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button"  class="btn btn-light" data-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit"  class="btn escalation-submit-btn" id="escalationReplySubmit">
                        <i class="fas fa-paper-plane mr-1"></i>
                        Submit Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@else
    @php
        abort(403);
    @endphp
@endcan
@endsection
@push('scripts')
<script>
(function ($) {
    'use strict';
    $(document).ready(function () {
        $('#forwardEscalationForm').on('submit', function (e) {
            const remark = $(this).find('[name="escalation_remark"]').val();
            if (!remark || !remark.trim()) {
                e.preventDefault();
                alert('Please enter a forwarding remark.');
                return false;
            }
            $('#forwardSubmitBtn')
                .prop('disabled', true)
                .html('<i class="fas fa-spinner fa-spin mr-1"></i> Forwarding...');
        });
        $(document).off('click.escalationReply', '.js-open-escalation-modal');
        $(document).on(
            'click.escalationReply',
            '.js-open-escalation-modal',
            function (e) {
                e.preventDefault();
                e.stopPropagation();
                const button = $(this);
                const ticket = button.attr('data-ticket');
                const url = button.attr('data-url');
                const modal = $('#escalationReplyModal');
                const form = $('#escalationReplyForm');
                if (!modal.length || !form.length) {
                    alert('Reply popup is not available. Please refresh the page.');
                    return false;
                }
                if (!ticket || !url) {
                    alert('Escalation ticket information is missing.');
                    return false;
                }
                form.attr('action', url);
                form[0].reset();
                $('#escalationReplyTicket').text(ticket);
                $('#escalationReplySubmit')
                    .prop('disabled', false)
                    .html('<i class="fas fa-paper-plane mr-1"></i> Submit Reply');
                modal.modal({
                    backdrop: true,
                    keyboard: true,
                    show: true
                });
                return false;
            }
        );
        $('#escalationReplyForm').on('submit', function (e) {
            const remark = $('#escalation_reply_remark').val();
            const attachment = $('#escalation_reply_attachment')[0];
            if (!remark || !remark.trim()) {
                e.preventDefault();
                alert('Please enter your reply.');
                $('#escalation_reply_remark').focus();
                return false;
            }
            if (attachment && attachment.files.length > 0) {
                const file = attachment.files[0];
                const extension = file.name.split('.').pop().toLowerCase();
                const allowedExtensions = [
                    'jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'
                ];
                if (!allowedExtensions.includes(extension)) {
                    e.preventDefault();
                    alert('Only JPG, JPEG, PNG, PDF, DOC and DOCX files are allowed.');
                    return false;
                }
                if (file.size > 5 * 1024 * 1024) {
                    e.preventDefault();
                    alert('Attachment size cannot exceed 5 MB.');
                    return false;
                }
            }
            $('#escalationReplySubmit')
                .prop('disabled', true)
                .html('<i class="fas fa-spinner fa-spin mr-1"></i> Sending Reply...');
        });
        $('#escalationReplyModal').on('hidden.bs.modal', function () {
            const form = $('#escalationReplyForm');
            if (form.length) {
                form[0].reset();
                form.removeAttr('action');
            }
            $('#escalationReplyTicket').text('-');
            $('#escalationReplySubmit')
                .prop('disabled', false)
                .html('<i class="fas fa-paper-plane mr-1"></i> Submit Reply');
        });
    });
})(jQuery);
</script>
@endpush