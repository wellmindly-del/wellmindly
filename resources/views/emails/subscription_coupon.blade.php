<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Subscription Coupon</title>
</head>
<body style="margin:0; padding:0; font-family: 'Segoe UI', 'Arial', sans-serif; background-color:#f5f7fa; color:#333;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa; padding: 40px 0;">
        <tr>
            <td align="center">
                <!-- Card container -->
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.08); overflow:hidden; border:1px solid #e8eef9;">
                    <!-- Header with logo and title side by side -->
 <!-- Header with logo and title side by side -->
<tr>
    <td style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 10px 40px;">
        <table width="100%" cellpadding="0" cellspacing="0" style="table-layout: fixed;">
            <tr>
                <!-- Logo Left -->
                <td width="120" valign="middle" style="padding-right:20px;">
                    <img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png" 
                         width="120" 
                         style="display:block; border-radius:8px; box-shadow:0 4px 8px rgba(0,0,0,0.2);">
                </td>

                <!-- Title Right -->
                <td align="right" valign="middle" width="100%" 
    style="text-align:right; padding:0;">

    <h1 style="margin:0; 
               font-size:22px; 
               font-weight:500; 
               color:#ffffff; 
               line-height:1.2; 
               text-align:right;">

        New&nbsp;Subscription&nbsp;Coupon

    </h1>

</td>
            </tr>
        </table>
    </td>
</tr>

                    
                    <!-- Body Content -->
                    <tr>
                        <td style="padding:40px;">
						
						<?php  get_mail_for('subscription-coupon',['name'=>$student->name , 'sessions_per_user'=>$subscription->max_sessions_per_user , 'subscription_code'=>$subscription->subscription_code , 'end_date'=>$subscription->end_date , 'start_date'=>$subscription->start_date],'message' ) ?>
                            <!-- Greeting -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                                <tr>
                                    <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                                        <p style="margin:0; font-size:18px; color:#4b5563;">
                                            Hello <strong style="color:#1e3a8a; font-size:20px;">{{ $student->name }}</strong>,
                                        </p>
                                        <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                            Your college has shared an exclusive subscription coupon with you.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Benefits Card -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg, #f8fafc 0%, #f0f7ff 100%); border-radius:12px; border:1px solid #e0e7ff; overflow:hidden;">
                                <tr>
                                    <td style="padding:25px;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="48" valign="top">
                                                    <div style="background:#1e3a8a; width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                                                        <span style="color:white; font-size:20px;">🎯</span>
                                                    </div>
                                                </td>
                                                <td style="padding-left:15px;">
                                                    <p style="margin:0 0 8px 0; font-size:17px; font-weight:600; color:#1e3a8a;">
                                                        {{ $subscription->max_sessions_per_user }} Premium Sessions
                                                    </p>
                                                    <p style="margin:0; font-size:15px; color:#6b7280;">
                                                        Access to exclusive content and features
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Coupon Code Card -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin:25px 0;">
                                <tr>
                                    <td style="background:linear-gradient(135deg, #f0f4ff 0%, #e6eeff 100%); padding:28px; border-radius:12px; border:2px dashed #93c5fd; text-align:center;">
                                        <p style="margin:0 0 8px 0; font-size:15px; color:#4b5563; letter-spacing:0.5px;">
                                            YOUR SUBSCRIPTION CODE
                                        </p>
                                        <p style="margin:0; font-size:32px; font-weight:800; color:#1e3a8a; letter-spacing:3px; font-family:'Courier New', monospace;">
                                            {{ $subscription->subscription_code }}
                                        </p>
                                        <div style="margin:20px auto 0; width:200px; height:1px; background:linear-gradient(90deg, transparent, #93c5fd, transparent);"></div>
                                        <p style="margin:15px 0 0 0; font-size:15px; color:#555;">
                                            <span style="background:#1e3a8a; color:white; padding:4px 12px; border-radius:20px; font-weight:600;">
                                                Valid Until: {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                                            </span>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Duration Info -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                                <tr>
                                    <td style="padding:20px; background-color:#f9fafb; border-radius:10px; border-left:4px solid #1e3a8a;">
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="48" valign="top">
                                                    <div style="color:#1e3a8a; font-size:24px;">📅</div>
                                                </td>
                                                <td>
                                                    <p style="margin:0 0 5px 0; font-size:16px; font-weight:600; color:#374151;">
                                                        Coupon Duration
                                                    </p>
                                                    <p style="margin:0; font-size:16px; color:#6b7280;">
                                                        <span style="background:#dbeafe; padding:4px 10px; border-radius:6px; margin-right:10px;">
                                                            {{ \Carbon\Carbon::parse($subscription->start_date)->format('d M Y') }}
                                                        </span>
                                                        <span style="color:#9ca3af;">→</span>
                                                        <span style="background:#dbeafe; padding:4px 10px; border-radius:6px; margin-left:10px;">
                                                            {{ \Carbon\Carbon::parse($subscription->end_date)->format('d M Y') }}
                                                        </span>
                                                    </p>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <div style="text-align:center; margin:35px 0;">
                                <a href="{{ route('offer-therapist') }}" style="background:linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); color:#ffffff; text-decoration:none; padding:16px 40px; border-radius:10px; font-weight:700; font-size:17px; display:inline-block; box-shadow:0 6px 12px rgba(30, 58, 138, 0.3); transition:all 0.3s; border:none;">
                                    Use Subscription Now
                                </a>
                                <p style="margin:15px 0 0 0; font-size:14px; color:#6b7280;">
                                    Click above to start using your premium sessions
                                </p>
                            </div>

                            <!-- Important Note -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:30px; padding-top:25px; border-top:1px solid #e5e7eb;">
                                <tr>
                                    <td style="text-align:center;">
                                        <p style="margin:0; font-size:15px; color:#6b7280; line-height:1.6;">
                                            <span style="color:#ef4444; font-weight:600;">⚠️ Important:</span> 
                                            This coupon is exclusively for you. Please use it before the expiry date to avoid missing out.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- Footer Signature -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                                <tr>
                                    <td style="text-align:center;">
                                        <p style="margin:0; font-size:16px; color:#4b5563;">
                                            Best Regards,
                                        </p>
                                        <p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#1e3a8a;">
                                            Well Mindly
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                      <td align="center" 
    style="background:linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
           text-align:center;
           padding:25px;
           font-size:13px;
           color:#64748b;
           border-top:1px solid #e2e8f0;">

    <p align="center" style="margin:0 0 8px 0; text-align:center;">
        Need help? Contact us at 
        <a href="mailto:{{ $supportEmail }}" 
           style="color:#2563eb; text-decoration:none; font-weight:600;">
           {{ $supportEmail }}
        </a>
    </p>

    <p align="center" style="margin:0; text-align:center;">
        &copy; {{ date('Y') }} Well Mindly. All rights reserved.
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