<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Visiting Us</title>
</head>
<body style="margin:0; padding:0; background:#f3f5f9; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f3f5f9; padding:30px 10px;">
        <tr>
            <td align="center">
                <table width="650" cellpadding="0" cellspacing="0" border="0" style="max-width:650px; width:100%; background:#ffffff; border-radius:12px; overflow:hidden;">
                    <tr>
                        <td align="center" style="background:#610233; padding:35px 20px; color:#ffffff;">
                            <div style="font-size:45px; margin-bottom:12px; color:#D3AE41;">
                                &#10004;
                            </div>
                            <h1 style="margin:0; font-size:25px; font-weight:700; color:#ffffff;">
                                Thank You for Visiting!
                            </h1>
                            <p style="margin:12px 0 0; font-size:14px; color:#f5e8ed; line-height:1.6;">
                                Your Darshan journey has been completed successfully.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px 25px;">
                            <p style="font-size:15px; margin-top:0; color:#333;">
                                Dear {{ $booking->user->name ?? 'Devotee' }},
                            </p>
                            <p style="font-size:14px; line-height:1.8; color:#555;">
                                It was our pleasure to welcome you!
                                Thank you for choosing
                                <strong style="color:#610233;">
                                    {{ config('app.name', 'All Sanatan') }}
                                </strong>
                                for your spiritual journey.
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px; background:#FFF6E6; border:1px solid #D3AE41; border-radius:8px;">
                                <tr>
                                    <td align="center" style="padding:25px 15px;">
                                        <p style="margin:0; font-size:12px; color:#795b30; text-transform:uppercase; letter-spacing:1px;">
                                            Your Darshan Destination
                                        </p>
                                        <h2 style="margin:12px 0 0; font-size:22px; color:#610233;">
                                            {{ $booking->temple->name ?? 'Our Temple' }}
                                        </h2>
                                    </td>
                                </tr>
                            </table>
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px; background:#f8f9fa; border:1px solid #e5e7eb; border-radius:8px;">
                                <tr>
                                    <td align="center" style="padding:22px 15px;">                                   
                                        <h2 style="margin:10px 0; font-size:19px; color:#610233;">
                                            Darshan Successfully Completed
                                        </h2>
                                        <p style="margin:0; font-size:13px; color:#666; line-height:1.7;">
                                            Your temple visit has been successfully completed.
                                            We hope your Darshan experience brought you
                                            peace, positivity and happiness.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            <h3 style="font-size:17px; color:#610233; margin:30px 0 15px;">
                                A Heartfelt Thank You!
                            </h3>
                            <p style="font-size:14px; line-height:1.8; color:#555;">
                                We sincerely appreciate your visit and are grateful
                                that you chose to experience the divine blessings
                                of our temple.
                            </p>
                            <p style="font-size:14px; line-height:1.8; color:#555;">
                                We look forward to welcoming you and your family
                                again for another memorable spiritual experience.
                            </p>
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px; background:#FFF6E6; border-left:4px solid #D3AE41;">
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
                            <p style="font-size:14px; margin-top:25px; line-height:1.7; color:#555;">
                                With gratitude and warm wishes,
                            </p>
                            <p style="font-size:14px; margin-bottom:0; line-height:1.7; color:#333;">
                                Warm Regards,<br>
                                <strong style="color:#610233; font-size:16px;">
                                    {{ config('app.name', 'All Sanatan') }}
                                </strong>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="background:#FFF6E6; padding:22px 15px;">
                            <p style="font-size:13px; margin:0; color:#610233; font-weight:bold;">
                                Thank You for Being a Part of Our Spiritual Journey
                            </p>
                            <p style="font-size:11px; line-height:1.6; color:#795b30; margin:10px 0 0;">
                                This is an automatically generated email.
                                Please do not reply to this email.
                            </p>
                            <p style="font-size:11px; color:#610233; margin:8px 0 0;">
                                &copy; {{ date('Y') }} {{ config('app.name', 'All Sanatan') }}.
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