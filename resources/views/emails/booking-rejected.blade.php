<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Booking Rejected</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f9fafb; margin: 0; padding: 0;">

    <table width="100%" bgcolor="#f9fafb" cellpadding="0" cellspacing="0" style="padding: 30px 0;">
        <tr>
            <td align="center">

                <table width="600" cellpadding="0" cellspacing="0" style="background: #ffffff; border-radius: 16px; box-shadow: 0 8px 24px rgba(0,0,0,0.08); overflow: hidden; border: 1px solid #e8eef9;">

                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 20px 30px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td style="width:150px; vertical-align:middle;">
                                        <img src="{{ asset('public/assets/img/mindly_logo.png') }}" 
                                             alt="Mindly Logo" 
                                             style="display:block; width:130px; height:auto; border-radius:6px;">
                                    </td>
                                    <td style="vertical-align:middle; text-align:right;">
                                        <h2 style="margin:0; font-size:20px; font-weight:700; color:#ffffff; white-space:nowrap;">
                                            Booking Rejected ❌
                                        </h2>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
						
						<?php  get_mail_for('booking-rejected',['user_name'=> $userName , 'service_name'=>$serviceName , 'therapist_name'=>$therapistName , 'date'=>$date , 'time'=>$slot  , 'company_name'=>$companyName],'message' ) ?>

                            <!-- Greeting -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                                <tr>
                                    <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                                        <p style="margin:0; font-size:18px; color:#4b5563;">
                                            Hi <strong style="color:#1e3a8a; font-size:20px;">{{ $userName }}</strong>,
                                        </p>
                                        <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                            Unfortunately, your therapy booking has been rejected. We're sorry for the inconvenience.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Booking Details Card -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%); border-radius:12px; border:1px solid #e0e7ff;">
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
                                                    <p style="margin:0 0 8px 0; font-size:17px; font-weight:600; color:#1e3a8a;">
                                                        {{ $serviceName }}
                                                    </p>
                                                    <p style="margin:0 0 4px 0; font-size:15px; color:#6b7280;">
                                                        Therapist: {{ $therapistName }}
                                                    </p>
                                                    <p style="margin:0 0 4px 0; font-size:15px; color:#6b7280;">
                                                        Date: {{ $date }}
                                                    </p>
                                                    <p style="margin:0; font-size:15px; color:#6b7280;">
                                                        Time: {{ $slot }}
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Rejection Notice Card -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                                <tr>
                                    <td style="padding:25px; border-radius:12px; background:linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%); border:1px solid #fca5a5;">
                                        <p style="margin:0; font-size:18px; font-weight:600; color:#991b1b;">❌ Booking Rejected</p>
                                        <p style="margin:10px 0 0 0; font-size:15px; color:#b91c1c;">
                                            You can choose another time or therapist from the booking page.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <div style="text-align:center; margin:35px 0;">
                                <a href="{{ url('/our-therapist') }}" 
                                   style="background:linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
                                          color:#ffffff;
                                          text-decoration:none;
                                          padding:16px 40px;
                                          border-radius:10px;
                                          font-weight:700;
                                          font-size:16px;
                                          display:inline-block;
                                          box-shadow:0 6px 12px rgba(30,58,138,0.3);">
                                   Book Again
                                </a>
                                <p style="margin:15px 0 0 0; font-size:14px; color:#6b7280;">
                                    We apologize for the inconvenience.
                                </p>
                            </div>

                            <!-- Signature -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                                <tr>
                                    <td align="center" style="text-align:center;">
                                        <p style="margin:0; font-size:15px; color:#6b7280;">Thank you for choosing us 💙</p>
                                        <p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#1e3a8a;">{{ $companyName }}</p>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" 
                            style="background:linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
                                   padding:25px;
                                   font-size:13px;
                                   color:#64748b;
                                   border-top:1px solid #e2e8f0;">
                            <p style="margin:0 0 8px 0;">
                                Need help? Contact us at 
                                <a href="mailto:{{ $supportEmail }}" style="color:#2563eb; text-decoration:none; font-weight:600;">
                                    {{ $supportEmail }}
                                </a>
                            </p>
                            <p style="margin:0;">
                                &copy; {{ date('Y') }} {{ $companyName }}. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>