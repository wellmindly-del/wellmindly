<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Withdrawal Status</title>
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
<table width="100%" cellpadding="0" cellspacing="0">
<tr>

<td width="120" valign="middle">
<img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png" 
     width="120"
     style="display:block; border-radius:8px;">
</td>

<td align="right" valign="middle">
<h1 style="margin:0; font-size:20px; font-weight:400; color:#ffffff;">
Withdrawal Status Update
</h1>
</td>

</tr>
</table>
</td>
</tr>

<!-- Body -->
<tr>
<td style="padding:40px;">

<?php  get_mail_for('withdrawal-status',[ 'name'=>$withdrawal->therapist->name , 'status'=>$withdrawal->status ,'reject_reason'=>$withdrawal->reject_reason ?? 'Not specified', 'amount'=>$withdrawal->amount , 'bank_name'=>$withdrawal->bank_name , 'account_holder_name'=>$withdrawal->account_holder_name],'message' ) ?>

<!-- Greeting -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
<tr>
<td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
<p style="margin:0; font-size:18px; color:#4b5563;">
Hello <strong style="color:#1e3a8a; font-size:20px;">
{{ $withdrawal->therapist->name }}
</strong>,
</p>
</td>
</tr>
</table>

<!-- Status Card -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; border-radius:12px; overflow:hidden;">
<tr>
<td style="padding:25px; border-radius:12px;
@if($withdrawal->status == 1)
background:linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
border:1px solid #10b981;
@else
background:linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
border:1px solid #ef4444;
@endif
">

@if($withdrawal->status == 1)

<p style="margin:0; font-size:20px; font-weight:700; color:#059669;">
✅ Your Withdrawal Request has been APPROVED
</p>

<p style="margin:10px 0 0 0; font-size:15px; color:#065f46;">
The amount will be credited to your bank account shortly.
</p>

@else

<p style="margin:0; font-size:20px; font-weight:700; color:#dc2626;">
❌ Your Withdrawal Request has been REJECTED
</p>

<p style="margin:12px 0 0 0; font-size:15px; color:#7f1d1d;">
<strong>Reason:</strong> {{ $withdrawal->reject_reason ?? 'Not specified' }}
</p>

@endif

</td>
</tr>
</table>

<!-- Details Card -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
<tr>
<td style="padding:25px; background:#f9fafb; border-radius:12px; border-left:4px solid #1e3a8a;">

<p style="margin:0 0 12px 0; font-size:16px;">
<strong>💰 Amount:</strong> {{ $withdrawal->amount }}
</p>

<p style="margin:0 0 12px 0; font-size:16px;">
<strong>🏦 Bank:</strong> {{ $withdrawal->bank_name }}
</p>

<p style="margin:0; font-size:16px;">
<strong>👤 Account Holder:</strong> {{ $withdrawal->account_holder_name }}
</p>

</td>
</tr>
</table>

<!-- Footer Message -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
<tr>
<td style="text-align:center;">
<p style="margin:0; font-size:16px; color:#4b5563;">
Thank you for using our platform.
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