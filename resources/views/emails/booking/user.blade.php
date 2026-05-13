@php
$booking = $booking ?? null;
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
</head>

<body style="margin:0; padding:0; font-family:'Segoe UI','Arial',sans-serif; background-color:#f5f7fa; color:#333;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa; padding:40px 0;">
<tr>
<td align="center">

<!-- Card Container -->
<table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.08); overflow:hidden; border:1px solid #e8eef9;">

<!-- Header -->
<tr>
<td style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); padding:15px 40px;">
<table width="100%" cellpadding="0" cellspacing="0">
<tr>

<td width="120" valign="middle">
<img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png" 
     width="120"
     style="display:block; border-radius:8px;">
</td>

<td align="right" valign="middle">
<h1 style="margin:0; font-size:22px; font-weight:500; color:#ffffff;">
Booking Confirmation
</h1>
</td>

</tr>
</table>
</td>
</tr>

<!-- Body -->
<tr>
<td style="padding:40px;">

<?php  get_mail_for('booking-confirmation',['customer_name'=> $booking->customer->name , 'service_name'=>$booking->service->service_name, 'therapist_name'=>$booking->therapistDetails->first_name , 'date'=>$booking->meeting_date , 'time'=>$booking->meeting_slot , 'status'=>$booking->status , 'company_name'=>$companyName],'message' ) ?>

<!-- Greeting -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
<tr>
<td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
<p style="margin:0; font-size:18px; color:#4b5563;">
Hi <strong style="color:#1e3a8a; font-size:20px;">
{{ $booking->customer->name }}
</strong>,
</p>
<p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
Your therapy session has been successfully booked. Here are your session details:
</p>
</td>
</tr>
</table>

<!-- Booking Details Card -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
<tr>
<td style="padding:25px; background:#f9fafb; border-radius:12px; border-left:4px solid #1e3a8a;">

<p style="margin:0 0 12px 0; font-size:16px;">
<strong>🧠 Service:</strong> {{ $booking->service->service_name }}
</p>

<p style="margin:0 0 12px 0; font-size:16px;">
<strong>👩‍⚕️ Therapist:</strong> {{ $booking->therapistDetails->first_name }}
</p>

<p style="margin:0 0 12px 0; font-size:16px;">
<strong>📅 Date:</strong> {{ \Carbon\Carbon::parse($booking->meeting_date)->format('d M Y') }}
</p>

<p style="margin:0 0 12px 0; font-size:16px;">
<strong>⏰ Time:</strong> {{ $booking->meeting_slot 
								? (explode(' - ', $booking->meeting_slot)[0] . ' - ' . last(explode(' - ', $booking->meeting_slot))) 
								: 'N/A' 
							}}
</p>

<p style="margin:0; font-size:16px;">
<strong>📌 Status:</strong> 
<span style="background:#dbeafe; padding:4px 10px; border-radius:6px; font-weight:600; color:#1e3a8a;">
{{ ucfirst($booking->status) }}
</span>
</p>

</td>
</tr>
</table>

<!-- CTA Button -->
<div style="text-align:center; margin:35px 0;">
<a href="{{ route('cook.booking.details', ['id' => $booking->id]) }}" 
   style="background:linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
          color:#ffffff;
          text-decoration:none;
          padding:16px 40px;
          border-radius:10px;
          font-weight:700;
          font-size:16px;
          display:inline-block;
          box-shadow:0 6px 12px rgba(30, 58, 138, 0.3);">
View My Booking
</a>

<p style="margin:15px 0 0 0; font-size:14px; color:#6b7280;">
You can manage or track your booking anytime from your dashboard.
</p>
</div>

<!-- Footer Message -->
<table width="100%" cellpadding="0" cellspacing="0" style="margin-top:30px;">
<tr>
<td style="text-align:center;">
<p style="margin:0; font-size:15px; color:#6b7280;">
Thank you for choosing us 💙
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
&copy; {{ date('Y') }} {{$companyName }}. All rights reserved.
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