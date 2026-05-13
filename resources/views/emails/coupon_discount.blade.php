<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coupon Offer</title>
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
                                Exclusive Coupon Just for You 🎁
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding:40px;">
			
			<?php  get_mail_for('coupon-offer',['discount_percent'=> rtrim(rtrim($coupandata->discount_percent, '0'), '.'), 'coupondata'=>$coupandata->code ?? '' , 'end_date'=>$coupandata->end_date ?? ''  , 'company_name'=>$companyName],'message' ) ?>

                <!-- Greeting -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:18px; color:#4b5563;">
                                Hi <strong style="color:#1e3a8a; font-size:20px;">User</strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                We're delighted to share a special coupon discount with you! Use this coupon to receive
                                <span style="color:#dc2626; font-size:22px; font-weight:700;">
                                    {{ rtrim(rtrim($coupandata->discount_percent, '0'), '.') }}%
                                </span>
                                off your next therapy session.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Coupon Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#f0f4ff 0%,#e6eeff 100%); border-radius:12px; border:1px solid #c7d2fe;">
                    <tr>
                        <td style="padding:30px;" align="center">
                            <h3 style="margin:0 0 15px 0; color:#1e3a8a; font-size:20px;">🎁 Your Coupon Code</h3>

                            <!-- Coupon Code Box -->
                            <div style="background:#ffffff; border:2px dashed #2563eb; padding:14px 30px; border-radius:12px; display:inline-block;">
                                <span style="font-size:28px; font-weight:700; color:#1e3a8a; letter-spacing:4px;">
                                    {{ $coupandata->code ?? '' }}
                                </span>
                            </div>

                            <p style="margin:18px 0 0 0; font-size:15px; color:#4b5563;">
                                Valid Until:
                                <strong style="color:#dc2626; font-size:17px;">
                                    {{ $coupandata->end_date ?? '' }}
                                </strong>
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Info Notice -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:20px 25px; border-radius:12px; background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%); border:1px solid #93c5fd;">
                            <p style="margin:0; font-size:15px; color:#1e40af;">
                                🔔 Use this coupon at checkout to enjoy your discount. Don't miss out before it expires!
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- CTA Button -->
                <div style="text-align:center; margin:35px 0;">
                    <a href="https://therapy.webvire.com"
                       style="background:linear-gradient(135deg,#1e3a8a 0%,#2563eb 100%);
                              color:#ffffff;
                              text-decoration:none;
                              padding:16px 40px;
                              border-radius:10px;
                              font-weight:700;
                              font-size:16px;
                              display:inline-block;
                              box-shadow:0 6px 12px rgba(30,58,138,0.3);">
                        Apply Coupon Now
                    </a>
                    <p style="margin:15px 0 0 0; font-size:14px; color:#6b7280;">
                        If you have any questions, feel free to contact our support team.
                    </p>
                </div>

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