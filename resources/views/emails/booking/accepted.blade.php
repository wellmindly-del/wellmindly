<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Therapy Booking Payment Reminder</title>
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI','Arial',sans-serif; background-color:#f5f7fa; color:#333;">

<!-- Outer Table -->
<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa; padding:40px 0;">
<tr>
<td align="center">

    <!-- Card Container -->
    <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.08); overflow:hidden; border:1px solid #e8eef9;">

        <!-- Header -->
      <!-- Header -->
<tr>
    <td style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding:15px 40px;">
        <table width="100%" cellpadding="0" cellspacing="0" border="0">
            <tr>
                <!-- Logo Left -->
                <td style="width:130px; vertical-align:middle;"> 
                    <img src="{{ asset('public/assets/img/mindly_logo.png') }}" 
                         style="display:block; width:110px; height:auto; border-radius:8px;">
                </td>
                <!-- Title Right -->
                <td style="vertical-align:middle; text-align:right; float:inline-end;">
                    <h1 style="margin:10px; font-size:20px; font-weight:700; color:#ffffff; line-height:1.2; white-space:nowrap;">
                        Payment Required
                    </h1>
                </td>
            </tr>
        </table>
    </td>
</tr>

        <!-- Body -->
        <tr>
            <td style="padding:40px;">
			
			<?php  get_mail_for('payment-reminder',['first_name'=> $user->name, 'service_name'=>$serviceName, 'therapist'=>$therapistName ?? 'N/A' , 'date'=>$date, 'time'=>$slot ],'message' ) ?>

                <!-- Greeting -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:18px; color:#4b5563;">
                                Hi <strong style="color:#1e3a8a; font-size:20px;">{{ $user->name }}</strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                Your therapy session has been scheduled successfully. To confirm your booking, please complete your payment.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Appointment Details Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%); border-radius:12px; border:1px solid #e0e7ff; overflow:hidden;">
                    <tr>
                        <td style="padding:25px;">
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="48" valign="top">
                                        <div style="background:#1e3a8a; width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                                            <span style="color:white; font-size:20px;">🧠</span>
                                        </div>
                                    </td>
                                    <td style="padding-left:15px;">
                                        <p style="margin:0 0 8px 0; font-size:17px; font-weight:600; color:#1e3a8a;">
                                            {{ $serviceName }}
                                        </p>
                                        <p style="margin:0 0 4px 0; font-size:15px; color:#6b7280;">
                                            Therapist: {{ $therapistName ?? 'N/A' }}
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

                <!-- Payment Highlight Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:25px; border-radius:12px; background:linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border:1px solid #93c5fd;">
                            <p style="margin:0; font-size:18px; font-weight:600; color:#1e3a8a;">🔔 Payment Pending</p>
                            <p style="margin:10px 0 0 0; font-size:15px; color:#1e40af;">
                                Please complete your payment to confirm your booking slot.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- CTA Button -->
                <div style="text-align:center; margin:35px 0;">
                    <a href="{{route('razorpay.payment',['code'=> encryptId($booking->id)])}}" 
                       style="background:linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
                              color:#ffffff;
                              text-decoration:none;
                              padding:16px 40px;
                              border-radius:10px;
                              font-weight:700;
                              font-size:16px;
                              display:inline-block;
                              box-shadow:0 6px 12px rgba(30, 58, 138, 0.3);">
                       Pay Now & Confirm Booking
                    </a>
                    <p style="margin:15px 0 0 0; font-size:14px; color:#6b7280;">
                        Or log in to your dashboard → Bookings → Payments to complete manually.
                    </p>
                </div>

                <!-- Signature Block -->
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
    <!-- End Card -->

</td>
</tr>
</table>
</body>
</html>