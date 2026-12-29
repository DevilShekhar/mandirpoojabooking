
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <title>All Sanatan - Email Verification</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f5f1e9;
            font-family: Arial, Helvetica, sans-serif;
        }

        table {
            border-spacing: 0;
            border-collapse: collapse;
        }

        .email-wrapper {
            width: 100%;
            background-color: #f5f1e9;
            padding: 35px 12px;
        }

        .email-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
        }

        .header {
            background-color: #541b35;
            padding: 32px 20px;
            text-align: center;
        }

        .brand-name {
            color: #ffffff;
            font-size: 29px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 0;
        }

        .brand-tagline {
            color: #e8cb88;
            font-size: 13px;
            margin: 10px 0 0;
        }

        .content {
            padding: 35px 30px;
            color: #444444;
        }

        .heading {
            color: #541b35;
            font-size: 24px;
            margin: 0 0 20px;
        }

        .paragraph {
            color: #555555;
            font-size: 14px;
            line-height: 1.8;
        }

        .otp-box {
            background-color: #fbf6ec;
            border: 1px dashed #c69b42;
            border-radius: 10px;
            padding: 20px 15px;
            text-align: center;
            margin: 25px 0;
        }

        .otp-code {
            color: #541b35;
            font-size: 34px;
            font-weight: bold;
            letter-spacing: 9px;
            margin: 0;
        }

        .expiry {
            color: #a36e17;
            font-size: 14px;
            font-weight: bold;
            text-align: center;
        }

        .security-box {
            background-color: #fff8ed;
            border-left: 4px solid #c69b42;
            padding: 15px;
            margin-top: 25px;
            border-radius: 4px;
        }

        .security-text {
            color: #684b24;
            font-size: 13px;
            line-height: 1.7;
            margin: 0;
        }

        .footer {
            background-color: #f8f5ef;
            padding: 22px 15px;
            text-align: center;
        }

        .footer-text {
            color: #777777;
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        @media only screen and (max-width: 480px) {
            .content {
                padding: 25px 18px;
            }

            .heading {
                font-size: 21px;
            }

            .otp-code {
                font-size: 27px;
                letter-spacing: 6px;
            }

            .brand-name {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

    <table width="100%" role="presentation" class="email-wrapper">
        <tr>
            <td align="center">

                <table
                    width="100%"
                    role="presentation"
                    class="email-container"
                    style="max-width:600px;"
                >

                    <!-- =====================================
                         HEADER
                    ====================================== -->

                    <tr>
                        <td class="header">

                            <h1 class="brand-name">
                                All Sanatan
                            </h1>

                            <p class="brand-tagline">
                                Your Spiritual Journey Begins Here
                            </p>

                        </td>
                    </tr>

                    <!-- =====================================
                         EMAIL CONTENT
                    ====================================== -->

                    <tr>
                        <td class="content">

                            <h2 class="heading">
                                Email Verification
                            </h2>

                            <p class="paragraph">
                                Namaste
                                <strong>{{ $name }}</strong>,
                            </p>

                            @if(!empty($isResend))

                                <p class="paragraph">
                                    You requested a new verification OTP
                                    for your All Sanatan account.
                                    Please use the new OTP below to
                                    complete your registration.
                                </p>

                            @else

                                <p class="paragraph">
                                    Thank you for choosing
                                    <strong>All Sanatan</strong>.

                                    We are delighted to welcome you to
                                    our spiritual community.
                                </p>

                                <p class="paragraph">
                                    To complete your registration and
                                    verify your email address, please
                                    enter the following One-Time
                                    Password (OTP).
                                </p>

                            @endif

                            <!-- =====================================
                                 OTP BOX
                            ====================================== -->

                            <table width="100%" role="presentation">
                                <tr>
                                    <td align="center">

                                        <div class="otp-box">

                                            <p style="
                                                color:#777777;
                                                font-size:12px;
                                                letter-spacing:2px;
                                                margin:0 0 12px;
                                                font-weight:bold;
                                            ">
                                                YOUR VERIFICATION CODE
                                            </p>

                                            <p class="otp-code">
                                                {{ $otp }}
                                            </p>

                                        </div>

                                    </td>
                                </tr>
                            </table>

                            <p class="expiry">
                                <span style="font-size:17px;">&#9201;</span>
                                Valid for 5 minutes only
                            </p>

                            <p class="paragraph">
                                Please enter this OTP on the
                                All Sanatan verification page.
                                This code can only be used once.
                            </p>

                            <!-- =====================================
                                 SECURITY NOTICE
                            ====================================== -->

                            <div class="security-box">

                                <p class="security-text">

                                    <strong>Important Security Notice</strong>
                                    <br><br>

                                    Never share your OTP with anyone.
                                    All Sanatan will never ask you to
                                    disclose your verification code
                                    over phone, email, or message.

                                </p>

                            </div>

                            <!-- =====================================
                                 WRONG REGISTRATION NOTICE
                            ====================================== -->

                            <p class="paragraph" style="margin-top:25px;">

                                If you did not request this registration
                                or OTP, please ignore this email.

                                Your account will not be created
                                without successful email verification.

                            </p>

                            <!-- =====================================
                                 SIGNATURE
                            ====================================== -->

                            <p style="
                                color:#541b35;
                                font-size:14px;
                                line-height:1.8;
                                margin-top:25px;
                            ">

                                With Regards,<br>

                                <strong>Team All Sanatan</strong>

                            </p>

                        </td>
                    </tr>

                    <!-- =====================================
                         FOOTER
                    ====================================== -->

                    <tr>
                        <td class="footer">

                            <p class="footer-text">
                                <strong style="color:#541b35;">
                                    All Sanatan
                                </strong>
                            </p>

                            <p class="footer-text">
                                Your Spiritual Journey Begins Here
                            </p>

                            <p class="footer-text" style="margin-top:12px;">
                                &copy; {{ date('Y') }}
                                All Sanatan. All rights reserved.
                            </p>

                            <p class="footer-text" style="margin-top:5px;">
                                This is an automated email.
                                Please do not reply to this message.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
