<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Therapy Booking Session Reminder</title>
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
                                Session Reminder ⏰
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding:40px;">
			
			<?php  get_mail_for('session-reminder',['first_name'=>$user->name , 'service_name'=>$serviceName, 'therapist_name'=>$therapistName, 'date'=>$date , 'time'=>$slot , 'meeting_id'=>$booking->zoommetting->meeting_id ?? 'N/A' , 'password'=>$booking->zoommetting->password ?? 'N/A'],'message' ) ?>

                <!-- Greeting -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:18px; color:#4b5563;">
                                Hi <strong style="color:#1e3a8a; font-size:20px;">{{ $user->name }}</strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                Your therapy session has been successfully scheduled. Your meeting link is provided below.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Appointment Details Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#f8fafc 0%,#f0f7ff 100%); border-radius:12px; border:1px solid #e0e7ff;">
                    <tr>
                        <td style="padding:25px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="48" valign="top">
                                        <div style="background:#1e3a8a; width:40px; height:40px; border-radius:10px; text-align:center; line-height:40px;">
                                            <span style="color:white; font-size:20px;">🧠</span>
                                        </div>
                                    </td>
                                    <td style="padding-left:15px;">
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Service:</strong>&nbsp;
                                            <span style="color:#16a34a; font-weight:700; font-size:17px;">{{ $serviceName }}</span>
                                        </p>
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Therapist:</strong>&nbsp; {{ $therapistName ?? 'N/A' }}
                                        </p>
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Date:</strong>&nbsp; {{ $date }}
                                        </p>
                                        <p style="margin:0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Time:</strong>&nbsp; {{ $slot }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Meeting Credentials Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#fefce8 0%,#fef9c3 100%); border-radius:12px; border:1px solid #fde047;">
                    <tr>
                        <td style="padding:25px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="48" valign="top">
                                        <div style="background:#ca8a04; width:40px; height:40px; border-radius:10px; text-align:center; line-height:40px;">
                                            <span style="color:white; font-size:20px;">🔐</span>
                                        </div>
                                    </td>
                                    <td style="padding-left:15px;">
                                        <p style="margin:0 0 12px 0; font-size:16px; font-weight:700; color:#854d0e;">
                                            Zoom Meeting Credentials
                                        </p>
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Meeting ID:</strong>&nbsp;
                                            <span style="font-family:monospace; color:#2563eb; font-weight:600; background:#e0e7ff; padding:2px 8px; border-radius:4px;">
                                                {{$booking->zoommetting->meeting_id ?? 'N/A'}}
                                            </span>
                                        </p>
                                        <p style="margin:0; font-size:15px; color:#374151;">
                                            <strong style="color:#1e3a8a;">Password:</strong>&nbsp;
                                            <span style="font-family:monospace; color:#dc2626; font-weight:600; background:#fee2e2; padding:2px 8px; border-radius:4px;">
                                                {{$booking->zoommetting->password ?? 'N/A'}}
                                            </span>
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
                        <td style="padding:20px 25px; border-radius:12px; background:linear-gradient(135deg,#ecfdf5 0%,#d1fae5 100%); border:1px solid #6ee7b7;">
                            <p style="margin:0; font-size:15px; color:#047857;">
                                💡 You can also log in to your account and go to <strong>Bookings → Meeting Link</strong> to join your session.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- CTA Button -->
                <div style="text-align:center; margin:35px 0;">
                    <a href="{{$booking->zoommetting->join_url ?? '#'}}"
                       style="background:linear-gradient(135deg,#16a34a 0%,#22c55e 100%);
                              color:#ffffff;
                              text-decoration:none;
                              padding:16px 40px;
                              border-radius:10px;
                              font-weight:700;
                              font-size:16px;
                              display:inline-block;
                              box-shadow:0 6px 12px rgba(22,163,74,0.3);">
                        🎥 Join Session Now
                    </a>
                </div>

                <!-- Signature -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                    <tr>
                        <td align="center" style="text-align:center;">
                            <p style="margin:0; font-size:15px; color:#6b7280;">Thank you for choosing us! 💙</p>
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