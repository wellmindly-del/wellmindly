<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verify Your Email</title>
</head>
<body style="margin:0; padding:0; font-family: 'Segoe UI', 'Arial', sans-serif; background-color:#f5f7fa; color:#333;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa; padding: 40px 0;">
<tr>
<td align="center">

<!-- Card Container -->
<table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.08); overflow:hidden; border:1px solid #e8eef9;">

<!-- Header -->
<tr>
<td style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding: 15px 40px;">
<table width="100%">
<tr>
<td align="left" width="120">
<img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png"
width="120"
style="display:block; border-radius:8px;">
</td>
<td align="right">
<h1 style="margin:0; font-size:22px; font-weight:500; color:#ffffff;">
Email Verification
</h1>
</td>
</tr>
</table>
</td>
</tr>

<!-- Body -->
<tr>
<td style="padding:40px;">


<?php  get_mail_for('email-verification-mail',['otp'=> $otp , 'name'=>$name , 'company_name'=>$companyName],'message' ) ?>

<!-- Greeting -->
<p style="margin:0; font-size:18px; color:#4b5563;">
Hello <strong style="color:#1e3a8a;">{{ $name }}</strong>, 
</p>

<p style="margin:15px 0 25px 0; font-size:16px; color:#6b7280;">

</p>

<!-- OTP Card -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin:25px 0;">
<tr>
<td style="background:linear-gradient(135deg, #f0f4ff 0%, #e6eeff 100%); padding:28px; border-radius:12px; border:2px dashed #93c5fd; text-align:center;">

<p style="margin:0 0 8px 0; font-size:14px; color:#4b5563;">
YOUR VERIFICATION CODE
</p>

<p style="margin:0; font-size:36px; font-weight:800; color:#1e3a8a; letter-spacing:6px; font-family:'Courier New', monospace;">
{{ $otp }}
</p>

<p style="margin:15px 0 0 0; font-size:14px; color:#555;">
<span style="background:#1e3a8a; color:white; padding:6px 14px; border-radius:20px; font-weight:600;">
Valid for 10 minutes
</span>
</p>

</td>
</tr>
</table>

<!-- Note -->
<p style="font-size:14px; color:#6b7280;">
If you did not request this verification, please ignore this email.
</p>

<!-- Signature -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
<tr>
<td style="text-align:center;">
<p style="margin:0; font-size:16px; color:#4b5563;">
Thank you,
</p>
<p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#1e3a8a;">
{{ $companyName }}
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

<p style="margin:0 0 8px 0;">
Need help? Contact us at
<a href="mailto:{{ $supportEmail }}"
style="color:#2563eb; text-decoration:none; font-weight:600;">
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