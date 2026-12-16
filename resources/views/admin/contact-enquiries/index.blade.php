
@can('contact-enquiries.index')
@extends('admin.layouts.app')

@section('title', 'Contact Enquiries')

@section('content')
<section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Contact Enquiries</h4>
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
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Booking ID</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Submitted At</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse($enquiries as $enquiry)
                                    <tr>
                                        <td class="text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>
                                            <strong>{{ $enquiry->name }}</strong>
                                        </td>

                                        <td>
                                            {{ $enquiry->email }}
                                        </td>

                                        <td>
                                            {{ $enquiry->phone }}
                                        </td>

                                        <td>
                                            {{ $enquiry->booking_id ?: '-' }}
                                        </td>

                                        <td>
                                            {{ $enquiry->subject }}
                                        </td>

                                        <td style="min-width: 200px; max-width: 300px;">
                                            {{ \Illuminate\Support\Str::limit($enquiry->message, 80) }}
                                        </td>

                                        <td>
                                            @if($enquiry->status == 'pending')
                                                <div class="badge badge-warning badge-shadow">
                                                    Pending
                                                </div>
                                            @elseif($enquiry->status == 'in_progress')
                                                <div class="badge badge-info badge-shadow">
                                                    In Progress
                                                </div>
                                            @elseif($enquiry->status == 'resolved')
                                                <div class="badge badge-success badge-shadow">
                                                    Resolved
                                                </div>
                                            @elseif($enquiry->status == 'closed')
                                                <div class="badge badge-danger badge-shadow">
                                                    Closed
                                                </div>
                                            @else
                                                <div class="badge badge-secondary badge-shadow">
                                                    {{ ucfirst($enquiry->status) }}
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $enquiry->submitted_at
                                                ? $enquiry->submitted_at->format('d M Y h:i A')
                                                : '-' }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            No contact enquiries found.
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
                    targets: [0, 6]
                }
            ],
            order: [[8, 'desc']]
        });
    });
</script>
@endpush

@else
    @php
        abort(403);
    @endphp
@endcan