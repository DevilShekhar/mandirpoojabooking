<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanatan Event Booking Confirmation</title>
</head>
<body style="margin:0; padding:0; background-color:#FFF6E6; font-family:Arial, Helvetica, sans-serif; color:#333333;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0"  style="background-color:#FFF6E6; padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="650" cellpadding="0" cellspacing="0" border="0" style="max-width:650px; width:100%; background-color:#ffffff; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td align="center" style="background-color:#610233; padding:35px 20px; color:#ffffff;">
                            <div style="font-size:45px; margin-bottom:12px; color:#D3AE41;">
                                &#10004;
                            </div>
                            <h1 style="margin:0; font-size:25px; font-weight:700; color:#ffffff;">
                                Sanatan Event Booking Confirmed
                            </h1>
                            <p style="margin:12px 0 0; font-size:14px; color:#f5e8ed; line-height:1.7;">
                                Your payment has been successfully received and your booking is confirmed.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 25px;">
                            <p style="font-size:15px; margin:0 0 15px; color:#333333;">
                                Namaste <strong>{{ $customer->name ?? 'Devotee' }}</strong>,
                            </p>
                            <p style="font-size:14px; line-height:1.8; color:#555555; margin:0;">
                                Thank you for choosing
                                <strong style="color:#610233;">
                                    {{ config('app.name', 'All Sanatan') }}
                                </strong>.
                                We are delighted to inform you that your payment has been
                                successfully received and your Sanatan event booking
                                has been confirmed.
                            </p>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px; padding-bottom:10px; border-bottom:2px solid #D3AE41;">
                                Booking Information
                            </h3>
                            <table width="100%" cellpadding="11" cellspacing="0" border="0"  style="border-collapse:collapse; border:1px solid #eee5d5;">
                                <tr style="background-color:#FFF6E6;">
                                    <td width="40%" style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Booking ID</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        <strong>#{{ $booking->id }}</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Event Name</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        <strong>{{ $sanatan->name ?? 'N/A' }}</strong>
                                    </td>
                                </tr>
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Event Date</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $booking->event_date ? \Carbon\Carbon::parse($booking->event_date)->format('d M Y') : 'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Event Time</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $booking->event_time ? \Carbon\Carbon::parse($booking->event_time)->format('h:i A') : 'N/A' }}
                                    </td>
                                </tr>
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Customer Name</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $customer->name ?? 'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30;">
                                        <strong>Email Address</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; word-break:break-word;">
                                        {{ $customer->email ?? 'N/A' }}
                                    </td>
                                </tr>
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px; padding-bottom:10px; border-bottom:2px solid #D3AE41;">
                                Payment Information
                            </h3>
                            <table width="100%" cellpadding="11" cellspacing="0" border="0" style="border-collapse:collapse; border:1px solid #eee5d5;">
                                <tr style="background-color:#FFF6E6;">
                                    <td width="40%" style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Booking Amount</strong>
                                    </td>
                                    <td align="right" style="font-size:15px; color:#610233; font-weight:bold; border-bottom:1px solid #eee5d5;">
                                        ₹{{ number_format((float) $booking->amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Payment Status</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#610233; font-weight:bold; border-bottom:1px solid #eee5d5;">
                                        {{ ucfirst($booking->payment_status ?? 'Paid') }}
                                    </td>
                                </tr>
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30;">
                                        <strong>Payment ID</strong>
                                    </td>
                                    <td align="right" style="font-size:12px; color:#333333; font-weight:bold; word-break:break-all;">
                                        {{ $booking->razorpay_payment_id ?? 'N/A' }}
                                    </td>
                                </tr>
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px; padding-bottom:10px; border-bottom:2px solid #D3AE41;">
                                Your Event Booking OTP
                            </h3>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#FFF6E6; border:1px solid #D3AE41; border-radius:10px;">
                                <tr>
                                    <td align="center" style="padding:28px 15px;">
                                        <p style="margin:0; font-size:12px; color:#795b30; text-transform:uppercase; letter-spacing:1.5px; font-weight:bold;">
                                            Your Booking Verification OTP
                                        </p>
                                        <h1 style="margin:18px 0; font-size:36px; letter-spacing:9px; font-weight:700; color:#610233;">
                                            {{ $booking->sanatan_otp ?? 'N/A' }}
                                        </h1>
                                        <div style="width:65px; height:2px; background-color:#D3AE41; margin:0 auto 15px;"></div>
                                        <p style="margin:0; font-size:13px; line-height:1.7; color:#795b30;">
                                            Please keep this OTP confidential and use it
                                            only for the authorized booking verification process.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:20px; background-color:#FFF6E6; border-left:4px solid #D3AE41;">
                                <tr>
                                    <td style="padding:16px 18px;">
                                        <p style="margin:0 0 8px; font-size:14px; font-weight:bold; color:#610233;">
                                            &#128274; Important Security Information
                                        </p>
                                        <p style="margin:0; font-size:13px; line-height:1.7; color:#555555;">
                                            Keep your booking OTP safe.
                                            Do not share it with anyone unnecessarily.
                                            Share it only with the authorized event representative
                                            when verification is required.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 12px;">
                                Thank You for Choosing All Sanatan!
                            </h3>
                            <p style="font-size:14px; line-height:1.8; color:#555555; margin:0 0 15px;">
                                We sincerely appreciate your trust and participation
                                in our Sanatan events. We are delighted to be a part
                                of your spiritual journey.
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:20px; background-color:#FFF6E6; border-left:4px solid #D3AE41;">
                                <tr>
                                    <td align="center" style="padding:20px 15px;">
                                        <p style="margin:0; font-size:17px; font-weight:bold; color:#610233;">
                                            May God Bless You!
                                        </p>
                                        <p style="margin:10px 0 0; font-size:13px; line-height:1.7; color:#795b30;">
                                            May divine blessings bring peace, prosperity,
                                            happiness and good health to you and your family.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <p style="font-size:14px; margin-top:25px; line-height:1.7; color:#555555;">
                                With gratitude and warm wishes,
                            </p>
                            <p style="font-size:14px; margin-bottom:0; line-height:1.7; color:#333333;">
                                Warm Regards,<br>
                                <strong style="color:#610233; font-size:16px;">
                                    {{ config('app.name', 'All Sanatan') }}
                                </strong>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="background-color:#FFF6E6; padding:24px 15px; border-top:1px solid #D3AE41;">
                            <p style="font-size:13px; margin:0; color:#610233; font-weight:bold;">
                                Thank You for Being a Part of Our Spiritual Journey
                            </p>
                            <p style="font-size:11px; line-height:1.6; color:#795b30; margin:10px 0 0;">
                                This is an automatically generated booking confirmation email.
                                Please do not reply to this email.
                            </p>
                            <p style="font-size:11px; color:#610233; margin:10px 0 0;">
                                &copy; {{ date('Y') }}
                                {{ config('app.name', 'All Sanatan') }}.
                                All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>