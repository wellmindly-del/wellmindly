<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>University Status Update</title>
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI','Arial',sans-serif; background-color:#f5f7fa; color:#333;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa; padding:40px 0;">
<tr>
<td align="center">

    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.08); overflow:hidden; border:1px solid #e8eef9;">

        <tr>
            <td style="background: {{ $status === 'approved' ? 'linear-gradient(135deg,#1e3a8a 0%,#2563eb 100%)' : 'linear-gradient(135deg,#4b5563 0%,#1f2937 100%)' }}; padding:20px 30px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="width:150px; vertical-align:middle;">
                            <img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png"
                                 alt="Logo"
                                 style="display:block; width:130px; height:auto; border-radius:8px;">
                        </td>
                        <td style="vertical-align:middle; text-align:right;">
                            <h1 style="margin:0; font-size:20px; font-weight:600; color:#ffffff;">
                                {{ $status === 'approved' ? '🎉 Request Approved' : '📩 Request Status' }}
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td style="padding:40px;">

                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:18px; color:#4b5563;">
                                Hello <strong style="color:#1e3a8a; font-size:20px;">{{ $requestData->contact_person_name }}</strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280; line-height: 1.5;">
                                Thank you for your patience. We have reviewed your application for <strong>{{ $requestData->college_name }}</strong>.
                            </p>
                        </td>
                    </tr>
                </table>

                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:{{ $status === 'approved' ? '#f0fdf4' : '#fef2f2' }}; border-radius:12px; border:1px solid {{ $status === 'approved' ? '#bbf7d0' : '#fecaca' }};">
                    <tr>
                        <td style="padding:25px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="48" valign="top">
                                        <div style="background:{{ $status === 'approved' ? '#16a34a' : '#dc2626' }}; width:40px; height:40px; border-radius:10px; text-align:center; line-height:40px;">
                                            <span style="color:white; font-size:20px;">{{ $status === 'approved' ? '✅' : '❌' }}</span>
                                        </div>
                                    </td>
                                    <td style="padding-left:15px;">
                                        <p style="margin:0 0 5px 0; font-size:14px; color:#6b7280; text-transform: uppercase; letter-spacing: 1px;">Current Status</p>
                                        <p style="margin:0; font-size:22px; font-weight:700; color:{{ $status === 'approved' ? '#16a34a' : '#dc2626' }};">
                                            {{ ucfirst($status) }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                @if($remark)
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:25px; border-radius:12px; background:linear-gradient(135deg,#f8fafc 0%,#f1f5f9 100%); border:1px solid #e2e8f0;">
                            <p style="margin:0 0 12px 0; font-size:16px; font-weight:600; color:#334155;">💬 Administrator Remark</p>
                            <div style="background:#ffffff; padding:15px; border-radius:10px; border:1px solid #e2e8f0; font-size:15px; line-height:24px; color:#475569; font-style: italic;">
                                "{{ $remark }}"
                            </div>
                        </td>
                    </tr>
                </table>
                @endif

                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:20px 25px; border-radius:12px; background:#eff6ff; border:1px solid #bfdbfe;">
                            <p style="margin:0; font-size:15px; color:#1e40af;">
                                💡 {{ $status === 'approved' ? 'You can now log in to your dashboard to manage your university profile.' : 'If you have any questions regarding this decision, please reach out to our support team.' }}
                            </p>
                        </td>
                    </tr>
                </table>

				{{--    <table width="100%" cellpadding="0" cellspacing="0" style="text-align:center; margin-top:40px;">
                    <tr>
                        <td>
                            <p style="margin:0; font-size:15px; color:#6b7280;">Best Regards,</p>
                            <p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#1e3a8a;">
                                {{ config('app.name') }} Team
                            </p>
                        </td>
                    </tr>
                </table> --}}
				
				                <!-- CTA Button -->
								{{--    <div style="text-align:center; margin:35px 0;">
                    <a href="{{ route('university.login') }}"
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
                </div> --}}
				
				                <!-- Signature -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                    <tr>
                        <td align="center" style="text-align:center;">
                            <p style="margin:0; font-size:15px; color:#6b7280;">Thank you for choosing us 💙</p>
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