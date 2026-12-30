<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Puja Payment Successful</title>
</head>
<body style="margin:0; padding:0; background-color:#FFF6E6; font-family:Arial, Helvetica, sans-serif; color:#333333;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#FFF6E6; padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="650" cellpadding="0" cellspacing="0" border="0" style="max-width:650px; width:100%; background-color:#ffffff; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td align="center" style="background-color:#610233; padding:35px 20px; color:#ffffff;">
                            <div style="font-size:45px; margin-bottom:12px; color:#D3AE41;">
                                &#10004;
                            </div>
                            <h1 style="margin:0; font-size:25px; font-weight:700; color:#ffffff;">
                                Payment Successful!
                            </h1>
                            <p style="margin:12px 0 0; font-size:14px; color:#f5e8ed; line-height:1.7;">
                                Your Online Puja payment has been successfully received.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 25px;">
                            <p style="font-size:15px; margin:0 0 15px; color:#333333;">
                                Namaste <strong>{{ $customer->name ?? 'Devotee' }}</strong>,
                            </p>
                            <p style="font-size:14px; line-height:1.8; color:#555555; margin:0;">
                                Thank you for booking an Online Puja with
                                <strong style="color:#610233;">
                                    {{ config('app.name', 'All Sanatan') }}
                                </strong>.
                                We are pleased to inform you that your payment has been
                                successfully received. Please find your booking and
                                payment details below.
                            </p>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px; padding-bottom:10px; border-bottom:2px solid #D3AE41;">
                                Booking Details
                            </h3>
                            <table width="100%" cellpadding="11" cellspacing="0" border="0" style="border-collapse:collapse; border:1px solid #eee5d5;">
                                <tr style="background-color:#FFF6E6;">
                                    <td width="40%" style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Order Number</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        <strong>{{ $order->order_number ?? 'N/A' }}</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Puja Name</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        <strong>{{ $puja->title ?? 'Online Puja' }}</strong>
                                    </td>
                                </tr>
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30;">
                                        <strong>Package</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333;">
                                        {{ $package->package_name ?? 'N/A' }}
                                    </td>
                                </tr>
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px; padding-bottom:10px; border-bottom:2px solid #D3AE41;">
                                Puja Schedule Details
                            </h3>
                            <table width="100%" cellpadding="11" cellspacing="0" border="0" style="border-collapse:collapse; border:1px solid #eee5d5;">
                                <tr style="background-color:#FFF6E6;">
                                    <td width="40%" style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Puja Date</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        <strong>{{ $pujaDate ?? 'N/A' }}</strong>
                                    </td>
                                </tr>
                                @if(!empty($pujaTime))
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Puja Time</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $pujaTime }}
                                    </td>
                                </tr>
                                @endif
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Puja Day</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $puja->puja_day ?? 'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Tithi</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $puja->tithi ?? 'N/A' }}
                                    </td>
                                </tr>
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Muhurat</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $puja->muhurat ?? 'N/A' }}
                                    </td>
                                </tr>
                                @if(!empty($muhuratEnd))
                                <tr>
                                    <td style="font-size:13px; color:#795b30;">
                                        <strong>Muhurat End Time</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#333333;">
                                        {{ $muhuratEnd }}
                                    </td>
                                </tr>
                                @endif
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px; padding-bottom:10px; border-bottom:2px solid #D3AE41;">
                                Payment Details
                            </h3>
                            <table width="100%" cellpadding="11" cellspacing="0" border="0" style="border-collapse:collapse; border:1px solid #eee5d5;">
                                <tr style="background-color:#FFF6E6;">
                                    <td width="40%" style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Amount Paid</strong>
                                    </td>
                                    <td align="right" style="font-size:15px; color:#610233; font-weight:bold; border-bottom:1px solid #eee5d5;">
                                        ₹{{ number_format((float) $order->amount, 2) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Payment ID</strong>
                                    </td>
                                    <td align="right" style="font-size:12px; color:#333333; font-weight:bold; border-bottom:1px solid #eee5d5; word-break:break-all;">
                                        {{ $paymentId }}
                                    </td>
                                </tr>
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Payment Status</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; color:#610233; font-weight:bold; border-bottom:1px solid #eee5d5;">
                                        SUCCESSFUL
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30;">
                                        <strong>Booking Status</strong>
                                    </td>
                                    <td align="right" style="font-size:13px; font-weight:bold; color:{{ $bookingStatus === 'confirmed' ? '#610233' : '#946200' }};">
                                        {{ ucfirst(str_replace('_', ' ', $bookingStatus)) }}
                                    </td>
                                </tr>
                            </table>
                            @if($bookingStatus === 'confirmed')
                                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:25px; background-color:#FFF6E6; border:1px solid #D3AE41; border-left:4px solid #D3AE41; border-radius:6px;">
                                    <tr>
                                        <td style="padding:18px;">
                                            <p style="margin:0 0 8px; font-size:14px; font-weight:bold; color:#610233;">
                                                &#10004; Booking Confirmed!
                                            </p>
                                            <p style="margin:0; font-size:13px; line-height:1.8; color:#555555;">
                                                Your Online Puja booking has been confirmed successfully.
                                                Thank you for your devotion. We look forward to being
                                                a part of your spiritual journey.
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            @else
                                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:25px; background-color:#FFF6E6; border:1px solid #D3AE41; border-left:4px solid #D3AE41; border-radius:6px;">
                                    <tr>
                                        <td style="padding:18px;">
                                            <p style="margin:0 0 8px; font-size:14px; font-weight:bold; color:#610233;">
                                                Booking Under Review
                                            </p>
                                            <p style="margin:0; font-size:13px; line-height:1.8; color:#555555;">
                                                Your payment has been received successfully.
                                                Your booking is currently under review.
                                                Our team will contact you shortly with further updates.
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            @endif
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 12px;">
                                Thank You for Choosing Us!
                            </h3>
                            <p style="font-size:14px; line-height:1.8; color:#555555; margin:0 0 15px;">
                                We sincerely appreciate your trust in our Online Puja services.
                                May your prayers bring peace, positivity and happiness into your life.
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
                                This is an automatically generated payment confirmation email.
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