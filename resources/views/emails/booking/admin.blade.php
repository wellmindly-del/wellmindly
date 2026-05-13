@php
$booking = $booking ?? null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>New Therapy Booking Notification</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f9fafb; margin: 0; padding: 0;">

    <table width="100%" bgcolor="#f9fafb" cellpadding="0" cellspacing="0" style="padding: 30px 0;">
        <tr>
            <td align="center">

                <!-- Outer container -->
                <table width="600" cellpadding="0" cellspacing="0" style="background: #ffffff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); overflow: hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 20px 30px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <!-- Logo Left -->
                                    <td style="width:150px; vertical-align:middle;">
                                        <img src="{{ asset('public/assets/img/mindly_logo.png') }}" 
                                             alt="Mindly Logo" 
                                             style="display:block; width:130px; height:auto; border-radius:6px;">
                                    </td>
                                    <!-- Title Right -->
                                    <td style="vertical-align:middle; text-align:right;">
                                        <h2 style="margin:0; font-size:20px; font-weight:700; color:#ffffff; white-space:nowrap;">
                                            New Therapy Booking Created ⚡
                                        </h2>
                                    </td>
                                </tr> 
                            </table>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 30px; color: #333; font-size: 15px; line-height: 1.5;">
						
						<?php  get_mail_for('new-therapy-booking-created',['customer_name'=> $booking->customer->name, 'therapist_name'=>$booking->therapistDetails->first_name , 'service_name'=>$booking->service->service_name , 'date'=>$booking->meeting_date, 'time'=>$booking->meeting_slot],'message' ) ?>
						
                            <p style="margin-top: 0;">Hello Admin,</p>
                            <p>A new therapy booking has just been made. Below are the details:</p>

                            <!-- Booking Details Card -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin: 20px 0; background: linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%); border-radius: 12px; border: 1px solid #e0e7ff;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding: 6px 0; font-size:15px; color:#374151;">
                                                    <strong style="color:#1e3a8a;">👤 Customer:</strong>&nbsp; {{ $booking->customer->name }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; font-size:15px; color:#374151;">
                                                    <strong style="color:#1e3a8a;">🧠 Therapist:</strong>&nbsp; {{ $booking->therapistDetails->first_name }}
                                                </td>
                                            </tr> 
                                            <tr>
                                                <td style="padding: 6px 0; font-size:15px; color:#374151;">
                                                    <strong style="color:#1e3a8a;">🩺 Service:</strong>&nbsp; {{ $booking->service->service_name }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; font-size:15px; color:#374151;">
                                                    <strong style="color:#1e3a8a;">📅 Date:</strong>&nbsp; {{ $booking->meeting_date }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; font-size:15px; color:#374151;">
                                                    <strong style="color:#1e3a8a;">⏰ Time:</strong>&nbsp; {{ $booking->meeting_slot }}
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <p>You can view all bookings below:</p>

                            <!-- CTA Button -->
                            <div style="text-align:center; margin: 25px 0;">
                                <a href="{{ url('/admin/bookings') }}" 
                                   style="display: inline-block; padding: 14px 32px; 
                                          background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); 
                                          color: #fff; text-decoration: none; 
                                          border-radius: 8px; font-weight: 700; font-size:15px;
                                          box-shadow: 0 4px 10px rgba(30,58,138,0.3);">
                                   View All Bookings
                                </a>
                            </div>

                            <p style="font-size: 13px; color: #555; margin-top: 20px;">Keep up the great work!</p>

                            <!-- Signature -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:30px; border-top: 2px solid #f0f4ff; padding-top:20px;">
                                <tr>
                                    <td align="center" style="text-align:center; padding-top:20px;">
                                        <p style="margin:0; font-size:15px; color:#6b7280;">Thank you for choosing us 💙</p>
                                        <p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#1e3a8a;">{{ $companyName }}</p>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); 
                                   padding: 20px 30px; font-size: 13px; color: #6b7280; 
                                   text-align: center; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0 0 8px 0;">
                                Need help? Contact us at 
                                <a href="mailto:{{ $supportEmail }}" style="color: #2563eb; text-decoration: none; font-weight: 600;">
                                    {{ $supportEmail }}
                                </a>
                            </p>
                            <p style="margin: 0;">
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