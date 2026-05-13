<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assessment Guidance</title>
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
                                Assessment Guidance 📝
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
                                Hi <strong style="color:#1e3a8a; font-size:20px;">{{ $studentName }}</strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                Thank you for completing the assessment and for sharing honestly.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Guidance Content -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#f8fafc 0%,#f0f7ff 100%); border-radius:12px; border:1px solid #e0e7ff;">
                    <tr>
                        <td style="padding:25px;">
                            <p style="margin:0 0 12px 0; font-size:15px; color:#374151;">
                                Based on your responses, it looks like you may be going through a level of distress that requires more specialized support than what we are able to provide on this platform.
                            </p>
                            <p style="margin:0 0 12px 0; font-size:15px; color:#374151;">
                                WellMindly is designed as a non-medical wellbeing space, and in your case, it would be more helpful and important to connect with a qualified mental health professional such as a psychologist or psychiatrist as soon as possible.
                            </p>
                            <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                We strongly encourage you to:
                            </p>
                            <ul style="margin:0 0 0 20px; padding:0; font-size:15px; color:#374151;">
                                <li>Reach out to a licensed mental health professional</li>
                                <li>Speak to a trusted adult, counselor, or family member</li>
                                <li>Contact a local mental health helpline if needed</li>
                            </ul>
                            <p style="margin:12px 0 0 0; font-size:15px; color:#374151;">
                                This decision is made with your safety and wellbeing as the highest priority. You are not alone, and support is available.
                            </p>
                        </td>
                    </tr>
                </table>



                <!-- Signature -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                    <tr>
                        <td align="center" style="text-align:center;">
                            <p style="margin:0; font-size:15px; color:#6b7280;">Take care of yourself 💙</p>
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