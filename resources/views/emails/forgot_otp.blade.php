<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Password Reset OTP</title>
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI','Arial',sans-serif; background-color:#f5f7fa; color:#333;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa; padding:40px 0;">
<tr>
<td align="center">

    <!-- Card Container -->
    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.08); overflow:hidden; border:1px solid #e8eef9;">

        <!-- Header -->
        <tr>
            <td style="background:linear-gradient(135deg,#1e3a8a 0%,#2563eb 100%); padding:20px 30px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <!-- Logo -->
                        <td style="width:150px; vertical-align:middle;">
                            <img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png"
                                 alt="Logo"
                                 style="display:block; width:130px; height:auto; border-radius:8px;">
                        </td>

                        <!-- Title -->
                        <td style="vertical-align:middle; text-align:right;">
                            <h1 style="margin:0; font-size:20px; font-weight:600; color:#ffffff;">
                                Password Reset 🔐
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding:40px;">
			
			<?php  get_mail_for('password-reset-otp',['name'=>$name , 'otp'=>$otp],'message' ) ?>

                <!-- Greeting -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:18px; color:#4b5563;">
                                Hi 
                                <strong style="color:#1e3a8a; font-size:20px;">
                                    {{ $name }}
                                </strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                Use the OTP below to reset your password.  
                                This code will expire in <strong style="color:#1e3a8a;">5 minutes</strong>.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- OTP Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#f8fafc 0%,#e0f2fe 100%); border-radius:12px; border:1px solid #bfdbfe;">
                    <tr>
                        <td style="padding:35px; text-align:center;">
                            <p style="margin:0 0 15px 0; font-size:14px; color:#475569;">
                                Your One-Time Password
                            </p>
                            <div style="display:inline-block;
                                        padding:18px 30px;
                                        background:linear-gradient(135deg,#1e3a8a 0%,#2563eb 100%);
                                        color:#ffffff;
                                        border-radius:12px;
                                        font-size:26px;
                                        font-weight:700;
                                        letter-spacing:8px;
                                        box-shadow:0 8px 18px rgba(37,99,235,0.3);">
                                {{ $otp }}
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- Info Notice -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:20px 25px; border-radius:12px; background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%); border:1px solid #93c5fd;">
                            <p style="margin:0; font-size:14px; color:#1e40af;">
                                If you didn’t request a password reset, please ignore this email.  
                                Your account remains secure.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Signature -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                    <tr>
                        <td align="center">
                            <p style="margin:0; font-size:15px; color:#6b7280;">
                                Stay secure 🔒
                            </p>
                            <p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#1e3a8a;">
                                {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }}
                            </p>
                        </td>
                    </tr>
                </table>

            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td align="center"
                style="background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%);
                       padding:25px;
                       font-size:13px;
                       color:#64748b;
                       border-top:1px solid #e2e8f0;">
                <p style="margin:0 0 8px 0;">
                    Need help? Contact us at
                    <a href="mailto:{{ get_site_data_info('contact_email') }}"
                       style="color:#2563eb; text-decoration:none; font-weight:600;">
                        {{ get_site_data_info('contact_email') }}
                    </a>
                </p>
                <p style="margin:0;">
                    &copy; {{ date('Y') }} {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }}. All rights reserved.
                </p>
            </td>
        </tr>

    </table>

</td>
</tr>
</table>

</body>
</html>