<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>All Sanatan - Temple Darshan Ticket</title>
    <style>
        @page {
            margin: 5px;
            size: A4;
        }
        * {
            box-sizing: border-box;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #352b30;
            background: #f7f1e5;
            margin: 0;
            padding: 8px;
        }
        .ticket-wrapper {
            border: 1px solid #d9c58b;
            border-radius: 18px;
            padding: 15px;
            background: #fffaf0;
        }
        .header {
            background: #4b083d;
            border-radius: 12px;
            border-bottom: 4px solid #d7b74f;
            padding: 15px 12px;
            margin-bottom: 15px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-left {
            width: 52%;
            border-right: 1px solid #c5a34d;
            padding-right: 12px;
            vertical-align: middle;
        }
        .header-right {
            padding-left: 14px;
            vertical-align: middle;
        }
        .logo {
            width: 310px;
            height: 100px;
            display: block;
        }
        .brand-subtitle {
            color: #f1bf27;
            font-size: 8px;
            margin-top: 6px;
        }
        .official {
            color: #f1bf27;
            font-size: 11px;
            font-weight: bold;        
        }
        .header-right h2 {
            color: #fff;
            font-size: 22px;
            margin: 3px 0 2px;
            font-weight:800px;
        }
        .header-right p {
            color: #fff;
            font-size: 10px;
            margin: 1px 0;
        }
        .confirmed {
            display: inline-block;
            background: #21834d;
            color: #fff;
            padding: 4px 16px;
            border-radius: 15px;
            font-size: 8px;
            font-weight: bold;
            margin-top: 5px;
        }
        .label {
            color: #806e72;
            font-size: 8px;
            font-weight: bold;
            display: block;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .value {
            color: #421039;
            font-size: 11px;
            font-weight: bold;
        }
        .booking-reference {
            margin: 14px 3px;
        }
        .booking-reference .value {
            font-size: 14px;
            letter-spacing: .5px;
        }
        .temple-name {
            font-size: 12px;
            color: #393039;
            font-weight: bold;
            margin-top: 5px;
        }
        .visit-card {
            width: 100%;
            border: 1px solid #dfd2b8;
            border-radius: 10px;
            padding: 9px;
            margin: 13px 0;
            background: #fff;
        }
        .visit-table {
            width: 100%;
        }
        .visit-date {
            background: #f3eaf3;
            border-radius: 7px;
            padding: 9px;
        }
        .visit-date .value {
            font-size: 14px;
        }
        .member-count {
            padding-left: 15px;
            border-left: 2px solid #e9dfc9;
        }
        .member-count .value {
            font-size: 20px;
        }
        .payment-card {
            background: #e8f5e9;
            border: 1px solid #c9e2ca;
            border-radius: 12px;
            padding: 14px;
            margin: 13px 0;
        }
        .payment-table {
            width: 100%;
        }
        .payment-cell {
            vertical-align: middle;
            padding: 2px;
        }
        .payment-title {
            color: #176d42;
            font-size: 12px;
            font-weight: bold;
            margin: 0;
            white-space: nowrap;
        }
        .pdf-icon {
            color: #ffffff;
            background-color: #188348;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: inline-block;
            text-align: center;
            vertical-align: middle;
            font-weight: bold;
            font-size: 16px;
            font-family: DejaVu Sans, sans-serif;
            margin-right: 6px;
        }
        .payment-title-text {
            display: inline-block;
            vertical-align: middle;
        }
        .paid-badge {
            background-color: #188348;
            color: #ffffff;
            padding: 6px 28px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-top: 7px;
            margin-left: 30px;
            text-align: center;
        }
        .payment-amount {
            color: #176d42;
            font-size: 11px;
            font-weight: bold;
            text-align: right;
        }
        .otp-card {
            background: #4b083d;
            border-radius: 11px;
            padding: 13px 15px;
            margin: 13px 0;
            color: #fff;
        }
        .otp-table {
            width: 100%;
            border-collapse: collapse;
        }
        .otp-label {
            color: #fad608;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .verification{
            color: #fff;
            font-size: 8px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .otp-number {
            color: #fff;
            font-size: 23px;
            font-weight: bold;
        }
        .verification-divider {
            border-left: 1px solid #9b648c;
            padding-left: 15px;
        }
        .verification-status {
            font-size: 11px;
            font-weight: bold;
            margin-top: 6px;
        }
        .pending {
            color: #f3d777;
        }
        .verified {
            color: #72e6a0;
        }
        .status-card {
            background: #fff;
            border: 1px solid #e3d7bd;
            border-radius: 10px;
            padding: 12px;
            margin: 12px 0;
        }
        .section-title {
            color: #4b083d;
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 9px;
            padding-bottom: 7px;
            border-bottom: 1px solid #e3d9c7;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
        }
        .details-table td {
            width: 50%;
            padding: 5px 3px;
            vertical-align: top;
        }
        .details-table .value {
            font-size: 9px;
        }
        .success-text {
            color: #188348;
        }
        .members {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .members th {
            background: #f4eee2;
            color: #66534f;
            padding: 8px 4px;
            text-align: left;
            font-size: 8px;
            border-bottom: 1px solid #e1d7c6;
        }
        .members td {
            padding: 9px 4px;
            border-bottom: 1px solid #e8e0d2;
            font-size: 9px;
            color: #393039;
        }
        .member-note {
            color: #897b78;
            font-size: 8px;
            padding-top: 8px;
        }
        .notice {
            margin-top: 14px;
            padding: 3px;
        }
        .notice-title {
            color: #4b083d;
            font-size: 9px;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .notice p {
            color: #766c69;
            font-size: 8px;
            line-height: 1.6;
            margin: 3px 0;
        }
        .total-card {
            border: 2px solid #d8bd60;
            background: #f9f0d7;
            border-radius: 9px;
            padding: 10px 12px;
            margin-top: 12px;
        }
        .total-table {
            width: 100%;
        }
        .total-label {
            color: #5b3b30;
            font-size: 9px;
            font-weight: bold;
        }
        .total-amount {
            color: #292329;
            font-size: 14px;
            font-weight: bold;
            text-align: right;
        }
        .footer {
            border-top: 2px solid #d8bd60;
            margin-top: 13px;
            padding-top: 9px;
            text-align: center;
        }
        .footer-title {
            color: #4b083d;
            font-size: 9px;
            font-weight: bold;
        }
        .footer p {
            color: #857773;
            font-size: 7px;
            margin: 4px 0;
        }
    </style>
</head>
<body>
@php
    $logoPath = public_path('assets/frontend/assets/images/menu/logo/allsanatan.png');
    $logoBase64 = null;
    if (file_exists($logoPath)) {
        $logoBase64 = 'data:image/png;base64,' .base64_encode(file_get_contents($logoPath));
    }
    $ticketOtp = $firstBooking->ticket_otp ?? null;
    $isOtpVerified = !empty($firstBooking->ticket_otp_verified_at);
    $verificationStatus = $isOtpVerified ? 'Verified' : 'Pending Verification';
    $isPaid = strtolower(str_replace(' ', '_', $firstBooking->payment_status ?? '')) === 'paid';
    @endphp
<div class="ticket-wrapper">
    <div class="header">
        <table class="header-table">
            <tr>
                <td class="header-left">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}"  alt="All Sanatan Logo" class="logo">
                    @else
                        <strong style="color:#f3d777;font-size:20px;">
                            ALL SANATAN
                        </strong>
                    @endif                
                </td>
                <td class="header-right">
                    <div class="official">
                        OFFICIAL BOOKING PASS
                    </div>
                    <h2>TEMPLE DARSHAN</h2>
                    <p>Booking confirmation and entry details</p>
                    <span class="confirmed">
                        {{ strtoupper($firstBooking->booking_status ?? 'CONFIRMED') }}
                    </span>
                </td>
            </tr>
        </table>
    </div>
    <div class="booking-reference">
        <span class="label">Booking Reference</span>
        <div class="value">
            {{ $firstBooking->booking_reference ?? 'N/A' }}
        </div>
        <br>
        <span class="label">Temple</span>
        <div class="temple-name">
            {{ optional($firstBooking->temple)->name ?? 'N/A' }}
        </div>
    </div>
    <div class="visit-card">
        <table class="visit-table">
            <tr>
                <td width="72%">
                    <div class="visit-date">
                        <span class="label">Visit Date</span>
                        <span class="value">
                            {{ $firstBooking->booking_date ? \Carbon\Carbon::parse($firstBooking->booking_date)->format('d F Y') : 'N/A' }}
                        </span>
                    </div>
                </td>
                <td width="28%" class="member-count">
                    <span class="label">Total Members</span>
                    <div class="value">
                        {{ str_pad($bookings->count(), 2, '0', STR_PAD_LEFT) }}
                    </div>
                </td>
            </tr>
        </table>
    </div>
    <div class="payment-card">
        <table class="payment-table">
            <tr>
                <td width="65%" class="payment-cell">
                    <div class="payment-title">
                        <span class="pdf-icon">&#10003;</span>
                        <span class="payment-title-text">PAYMENT RECEIVED</span>
                    </div>
                    <div class="paid-badge">
                        {{ $isPaid ? 'PAID' : strtoupper(str_replace('_', ' ', $firstBooking->payment_status ?? 'PENDING')) }}
                    </div>
                </td>
                <td width="35%" class="payment-amount">
                    Rs. {{ number_format((float) $totalAmount, 2) }}
                    <br>
                    <span class="label">Payment Amount</span>
                </td>
            </tr>
        </table>
    </div>
    <div class="otp-card">
        <table class="otp-table">
            <tr>
                <td width="55%">
                    <div class="otp-label">
                        TICKET OTP
                    </div>
                    <div class="otp-number">
                        {{ $ticketOtp !== null && $ticketOtp !== '' ? $ticketOtp : 'N/A' }}
                    </div>
                </td>
                <td width="45%" class="verification-divider">
                    <div class="verification">
                        VERIFICATION STATUS
                    </div>
                    <div class="verification-status {{ $isOtpVerified ? 'verified' : 'pending' }}">
                        {{ $verificationStatus }}
                    </div>
                    @if($isOtpVerified)
                        <div style="font-size:7px;color:#e8dce4;margin-top:5px;">
                            Verified on: {{ \Carbon\Carbon::parse($firstBooking->ticket_otp_verified_at)->format('d-m-Y h:i A') }}
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>
    <div class="status-card">
        <div class="section-title">
            BOOKING DETAILS
        </div>
        <table class="details-table">
            <tr>
                <td>
                    <span class="label">Booking Created At</span>
                    <span class="value">
                        {{ $firstBooking->created_at  ? \Carbon\Carbon::parse($firstBooking->created_at)->format('d F Y, h:i A') : 'N/A' }}
                    </span>
                </td>
                <td>
                    <span class="label">Booking Status</span>
                    <span class="value success-text">
                        {{ strtoupper(str_replace('_', ' ', $firstBooking->booking_status ?? 'PENDING')) }}
                    </span>
                </td>
            </tr>
            <tr>
                <td>
                    <span class="label">Payment Status</span>
                    <span class="value success-text">
                        {{ strtoupper(str_replace('_', ' ', $firstBooking->payment_status ?? 'PENDING')) }}
                    </span>
                </td>
                <td>
                    <span class="label">Total Amount</span>
                    <span class="value">
                        Rs. {{ number_format((float) $totalAmount, 2) }}
                    </span>
                </td>
            </tr>                   
        </table>
    </div>
    <div class="status-card">
        <div class="section-title">
            DEVOTEE / MEMBER DETAILS
        </div>
        <table class="members">
            <thead>
                <tr>
                    <th>MEMBER NAME</th>
                    <th>TICKET TYPE</th>
                    <th>CATEGORY</th>
                    <th>AGE</th>
                    <th>PRICE</th>

                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                    <tr>
                        <td>
                            <strong>
                                {{ $booking->member_name ?? 'N/A' }}
                            </strong>
                        </td>
                        <td>
                            {{ strtoupper($booking->ticket_type ?? 'N/A') }}
                        </td>
                        <td>
                            {{ $booking->type ?? 'N/A' }}
                        </td>
                        <td>
                            {{ $booking->age ?? 'N/A' }}
                        </td>
                        <td>
                            <strong>
                                Rs. {{ number_format((float) $booking->price, 2) }}
                            </strong>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="member-note">
            {{ $bookings->count() }} attendee(s) included in this booking.
        </div>
    </div>
    <div class="notice">
        <div class="notice-title">
            IMPORTANT ENTRY INFORMATION
        </div>
        <p>
           Please carry this ticket and keep your OTP available for verification
        </p>
        <p>
           Present the ticket to authorised temple staff. Entry is subject to temple rules and verification.
        </p>   
    </div>
    <div class="total-card">
        <table class="total-table">
            <tr>
                <td class="total-label">
                    TOTAL PAID
                </td>
                <td class="total-amount">
                    Rs. {{ number_format((float) $totalAmount, 2) }}
                </td>
            </tr>
        </table>
    </div>
    <div class="footer">
        <div class="footer-title">
            ALL SANATAN | TEMPLE, PUJA & DARSHAN SERVICES
        </div>
        <p>
          Keep this PDF available on your phone or carry a printed copy.
        </p>     
    </div>
</div>
</body>
</html>