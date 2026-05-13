<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Immediate Attention Required</title>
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
                                 alt="Mindly Logo"
                                 style="display:block; width:130px; height:auto; border-radius:8px;">
                        </td>
                        <!-- Title Right -->
                        <td style="vertical-align:middle; text-align:right;">
                            <h1 style="margin:0; font-size:22px; font-weight:600; color:#ffffff; white-space:nowrap;">
                                ⚠️ Immediate Attention Required
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding:40px;">

                <!-- Greeting / Intro -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:16px; color:#4b5563;">
                                Hi <strong style="color:#1e3a8a; font-size:18px;">{{ $studentName }}</strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:15px; color:#6b7280;">
                                A student has been identified through the WellMindly onboarding assessment as requiring a higher level of psychological or medical support.
                            </p>
                            <p style="margin:8px 0 0 0; font-size:15px; color:#6b7280;">
                                As per protocol, the student has <strong>NOT</strong> been onboarded onto the platform. Immediate follow-up is recommended.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Guidance List -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:20px 25px; border-radius:12px; background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%); border:1px solid #93c5fd;">
                            <p style="margin:0; font-size:15px; color:#1e40af; font-weight:600;">Recommended Follow-Up:</p>
                            <ul style="margin:8px 0 0 20px; font-size:14px; color:#374151;">
                                <li>University counseling services</li>
                                <li>Licensed mental health professionals</li>
                            </ul>
                            <p style="margin-top:10px; font-size:13px; color:#64748b;">
                                This flag is generated purely for student safety and wellbeing. No diagnosis is made. Please treat this as a priority and confidential matter.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Student Info Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#f8fafc 0%,#f0f7ff 100%); border-radius:12px; border:1px solid #e0e7ff;">
                    <tr>
                        <td style="padding:25px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="48" valign="top">
                                        <div style="background:#1e3a8a; width:40px; height:40px; border-radius:10px; text-align:center; line-height:40px;">
                                            <span style="color:white; font-size:20px;">📝</span>
                                        </div>
                                    </td>
                                    <td style="padding-left:15px;">
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Username:</strong> {{ $username }}
                                        </p>
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Email:</strong> {{ $email }}
                                        </p>
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Phone:</strong> {{ $phone }}
                                        </p>
                                        <p style="margin:0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Student Report:</strong> <a href="{{ $reportLink }}" style="color:#2563eb; text-decoration:none;">View Report</a>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Info Notice -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:20px 25px; border-radius:12px; background:linear-gradient(135deg,#fff7ed 0%,#fffbf0 100%); border:1px solid #fdba74;">
                            <p style="margin:0; font-size:15px; color:#c2410c;">
                                ⚠️ Please treat this email as confidential and urgent.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Signature -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                    <tr>
                        <td align="center" style="text-align:center;">
                            <p style="margin:0; font-size:15px; color:#6b7280;">Thank you for taking student safety seriously 💙</p>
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