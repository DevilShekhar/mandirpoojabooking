<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Puja Samagri Delivery Confirmation</title>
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
                                Puja Samagri Delivery Confirmation
                            </h1>
                            <p style="margin:12px 0 0; font-size:14px; color:#f5e8ed; line-height:1.7;">
                                Your Samagri booking has been successfully verified.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 25px;">
                            <p style="font-size:15px; margin:0 0 15px; color:#333333;">
                                Dear <strong>{{ $bookingDetails['customer_name'] ?? 'Devotee' }}</strong>,
                            </p>
                            <p style="font-size:14px; line-height:1.8; color:#555555; margin:0;">
                                Thank you for choosing
                                <strong style="color:#610233;">
                                    {{ config('app.name', 'All Sanatan') }}
                                </strong>.
                                Your Puja Samagri booking has been successfully verified.
                                Please keep the following OTP ready for delivery completion.
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top:25px; background-color:#FFF6E6; border:1px solid #D3AE41; border-radius:10px;">
                                <tr>
                                    <td align="center" style="padding:28px 15px;">
                                        <p style="margin:0; font-size:12px; color:#795b30; text-transform:uppercase; letter-spacing:1.5px; font-weight:bold;">
                                            Your Puja Completion OTP
                                        </p>
                                        <h1 style="margin:18px 0; font-size:36px; letter-spacing:9px; font-weight:700; color:#610233;">
                                            {{ $bookingDetails['otp'] }}
                                        </h1>
                                        <div style="width:65px; height:2px; background-color:#D3AE41; margin:0 auto 15px;"></div>
                                        <p style="margin:0; font-size:13px; line-height:1.7; color:#795b30;">
                                            Please keep this OTP confidential and share it only
                                            after successful delivery of your Samagri.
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
                                            Do not share this OTP before receiving your complete
                                            Samagri order. Share it with the authorized delivery
                                            officer only after successful delivery.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px; padding-bottom:10px; border-bottom:2px solid #D3AE41;">
                                Booking Information
                            </h3>
                            <table width="100%" cellpadding="11" cellspacing="0" border="0" style="border-collapse:collapse; border:1px solid #eee5d5;">
                                <tr style="background-color:#FFF6E6;">
                                    <td width="40%" style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Booking ID</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        <strong>{{ $bookingDetails['booking_id'] }}</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Customer Name</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $bookingDetails['customer_name'] }}
                                    </td>
                                </tr>
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Mobile Number</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $bookingDetails['customer_mobile'] }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size:13px; color:#795b30; border-bottom:1px solid #eee5d5;">
                                        <strong>Puja Name</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333; border-bottom:1px solid #eee5d5;">
                                        {{ $bookingDetails['puja_name'] }}
                                    </td>
                                </tr>
                                <tr style="background-color:#FFF6E6;">
                                    <td style="font-size:13px; color:#795b30;">
                                        <strong>Temple Name</strong>
                                    </td>
                                    <td style="font-size:13px; color:#333333;">
                                        {{ $bookingDetails['temple_name'] }}
                                    </td>
                                </tr>
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px; padding-bottom:10px; border-bottom:2px solid #D3AE41;">
                                Selected Samagri Products
                            </h3>
                            <table width="100%" cellpadding="10" cellspacing="0" border="0" style="border-collapse:collapse; border:1px solid #eee5d5;">
                                <thead>
                                    <tr style="background-color:#610233;">
                                        <th align="left"
                                            style="font-size:12px; color:#ffffff; padding:13px 9px;">
                                            Product
                                        </th>
                                        <th align="right"
                                            style="font-size:12px; color:#ffffff; padding:13px 9px;">
                                            Unit Price
                                        </th>
                                        <th align="center"
                                            style="font-size:12px; color:#ffffff; padding:13px 9px;">
                                            Quantity
                                        </th>
                                        <th align="right"
                                            style="font-size:12px; color:#ffffff; padding:13px 9px;">
                                            Amount
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($bookingDetails['products'] as $product)
                                        <tr style="background-color:#FFF6E6;">
                                            <td style="font-size:12px; color:#333333; padding:12px 9px; border-bottom:1px solid #eee5d5;">
                                                <strong>{{ $product['name'] }}</strong>
                                            </td>
                                            <td align="right" style="font-size:12px; color:#555555; padding:12px 9px; border-bottom:1px solid #eee5d5; white-space:nowrap;">
                                                ₹{{ number_format($product['price'], 2) }}
                                            </td>
                                            <td align="center" style="font-size:12px; color:#555555; padding:12px 9px; border-bottom:1px solid #eee5d5;">
                                                {{ $product['quantity'] }}
                                                {{ $product['unit'] ?? '' }}
                                            </td>
                                            <td align="right" style="font-size:12px; color:#610233; font-weight:bold; padding:12px 9px; border-bottom:1px solid #eee5d5; white-space:nowrap;">
                                                ₹{{ number_format($product['amount'], 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" align="center" style="padding:20px; font-size:13px; color:#777777;">
                                                No Samagri products found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr style="background-color:#FFF6E6;">
                                        <td colspan="3" align="right" style="padding:16px 10px; font-size:13px; color:#610233;">
                                            <strong>Total Samagri Amount</strong>
                                        </td>
                                        <td align="right" style="padding:16px 10px; font-size:15px; color:#610233; white-space:nowrap;">
                                            <strong>
                                                ₹{{ number_format($bookingDetails['products_total'], 2) }}
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0"  style="margin-top:25px; background-color:#FFF6E6; border:1px solid #D3AE41; border-radius:8px;">
                                <tr>
                                    <td style="padding:18px;">
                                        <h3 style="font-size:15px; margin:0 0 10px; color:#610233;">
                                            Delivery Confirmation Instructions
                                        </h3>
                                        <p style="font-size:13px; line-height:1.8; color:#555555; margin:0;">
                                            1. Verify all selected Samagri products have been delivered.<br>
                                            2. Check the quantity and condition of the products.                                          
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 12px;">
                                Thank You for Choosing Us!
                            </h3>
                            <p style="font-size:14px; line-height:1.8; color:#555555; margin:0 0 15px;">
                                We sincerely appreciate your trust in our Puja services.
                                We hope your spiritual journey is filled with divine blessings,
                                peace and positivity.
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
                                This is an automatically generated email.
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