<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to {{ get_site_data_info('company_name') }}</title>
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
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <!-- Logo Left -->
                        <td style="width:150px; vertical-align:middle;">
                            <img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png"
                                 alt="Logo"
                                 style="display:block; width:130px; height:auto; border-radius:8px;">
                        </td>
                        <!-- Title Right -->
                        <td style="vertical-align:middle; text-align:right;">
                            <h1 style="margin:0; font-size:22px; font-weight:600; color:#ffffff; white-space:nowrap;">
                                Welcome Aboard 🎉
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding:40px;">

                <!-- Greeting -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:18px; color:#4b5563;">
                                Hi <strong style="color:#1e3a8a; font-size:20px;">{{ $student['full_name'] }}</strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                Your student account has been successfully created. You can now log in and start your wellness journey with us!
                            </p>
							
							<!-- 👇 Yeh line add karo -->
								<p style="margin:10px 0 0 0; font-size:15px; color:#6b7280;">
									You have been enrolled by <strong style="color:#1e3a8a;">{{ $student['college_name'] }}</strong>.
								</p>
                        </td>
                    </tr>
                </table>

                <!-- Login Details Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#f8fafc 0%,#f0f7ff 100%); border-radius:12px; border:1px solid #e0e7ff;">
                    <tr>
                        <td style="padding:25px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="48" valign="top">
                                        <div style="background:#1e3a8a; width:40px; height:40px; border-radius:10px; text-align:center; line-height:40px;">
                                            <span style="color:white; font-size:20px;">🔐</span>
                                        </div>
                                    </td>
                                    <td style="padding-left:15px;">
                                        <p style="margin:0 0 10px 0; font-size:16px; font-weight:700; color:#1e3a8a;">
                                            Your Login Credentials
                                        </p>
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Username:</strong>&nbsp; {{ $student['username'] }}
                                        </p>
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Email:</strong>&nbsp; {{ $student['email'] }}
                                        </p>
                                        <p style="margin:0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Password:</strong>&nbsp; {{ $student['password'] }}
                                        </p>
			
											<p style="margin:8px 0 0 0; font-size:15px; color:#374151;">
												<strong style="color:#1e3a8a;">University:</strong>&nbsp; {{ $student['college_name'] }}
											</p>

                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Security Notice -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:16px 20px; border-radius:10px; background:#fff7ed; border:1px solid #fed7aa;">
                            <p style="margin:0; font-size:14px; color:#92400e;">
                                🔒 <strong>Security Tip:</strong> Please change your password after your first login for better account security.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Info Notice -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:20px 25px; border-radius:12px; background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%); border:1px solid #93c5fd;">
                            <p style="margin:0; font-size:15px; color:#1e40af;">
                                🌟 We're thrilled to have you as part of the <strong>{{ get_site_data_info('company_name') }}</strong> community. Your mental wellness journey starts here!
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- CTA Button -->
                <div style="text-align:center; margin:35px 0;">
                    <a href="{{ route('login') }}"
                       style="background:linear-gradient(135deg,#1e3a8a 0%,#2563eb 100%);
                              color:#ffffff;
                              text-decoration:none;
                              padding:16px 40px;
                              border-radius:10px;
                              font-weight:700;
                              font-size:16px;
                              display:inline-block;
                              box-shadow:0 6px 12px rgba(30,58,138,0.3);">
                        Log In to Your Account
                    </a>
                </div>

                <!-- Signature -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                    <tr>
                        <td align="center" style="text-align:center;">
                            <p style="margin:0; font-size:15px; color:#6b7280;">Thank you for joining us 💙</p>
                            <p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#1e3a8a;">
                                {{ get_site_data_info('company_name') }}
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
                    &copy; {{ date('Y') }} {{ get_site_data_info('company_name') }}. All rights reserved.
                </p>
            </td>
        </tr>

    </table>

</td>
</tr>
</table>
</body>
</html>