@php
$booking = $booking ?? null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Received – Session Confirmed</title>
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI','Arial',sans-serif; background-color:#f5f7fa; color:#333;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f7fa; padding:40px 0;">
<tr>
<td align="center">

    <!-- Card Container -->
    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.08); overflow:hidden; border:1px solid #e8eef9;">

        <!-- Header -->
        <tr>
            <td style="background:linear-gradient(135deg,#16a34a 0%,#22c55e 100%); padding:20px 30px;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <!-- Logo -->
                        <td style="width:150px; vertical-align:middle;">
                            <img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png"
                                 alt="Logo"
                                 style="display:block; width:130px; height:auto; border-radius:8px;">
                        </td>

                        <!-- Title -->
                        <td style="vertical-align:middle; text-align:right;">
                            <h1 style="margin:0; font-size:20px; font-weight:600; color:#ffffff;">
                                Session Confirmed 💳
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding:40px;">
			  @php  $meetingdate = $booking->meeting_date 
                                    ? \Carbon\Carbon::parse($booking->meeting_date)->format('d M Y') 
                                    : 'N/A'  ; @endphp
									
			<?php  get_mail_for('payment-received-session-confirmed',['first_name'=> ($booking->therapistDetails)->first_name ?? 'N/A'  , 'customer_name'=>optional($booking->customer)->name ?? 'N/A' , 'service_name'=>optional($booking->service)->service_name ?? 'N/A' , 'meeting_date'=>$meetingdate, 'time'=>$booking->meeting_slot ?? 'N/A', 'notes'=>$booking->notes ],'message' ) ?>

                <!-- Greeting -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:18px; color:#4b5563;">
                                Hello 
                                <strong style="color:#16a34a; font-size:20px;">
                                    {{ optional($booking->therapistDetails)->first_name ?? 'N/A' }}
                                </strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                The client has successfully completed the payment. Your session is now 
                                <strong style="color:#16a34a;">confirmed</strong>.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Booking Details Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#f0fdf4 0%,#dcfce7 100%); border-radius:12px; border:1px solid #bbf7d0;">
                    <tr>
                        <td style="padding:25px;">
                            <p style="margin:0 0 10px 0; font-size:15px;">
                                <strong>Client:</strong> {{ optional($booking->customer)->name ?? 'N/A' }}
                            </p>

                            <p style="margin:0 0 10px 0; font-size:15px;">
                                <strong>Service:</strong> {{ optional($booking->service)->service_name ?? 'N/A' }}
                            </p>

                            <p style="margin:0 0 10px 0; font-size:15px;">
                                <strong>Date:</strong>
                                {{ $booking->meeting_date 
                                    ? \Carbon\Carbon::parse($booking->meeting_date)->format('M d, Y') 
                                    : 'N/A' }}
                            </p>

                            <!-- <p style="margin:0 0 10px 0; font-size:15px;">
                                <strong>Time:</strong> {{ $booking->meeting_slot ?? 'N/A' }}
                            </p> -->

                            @php
                                $slots = explode(' - ', $booking->meeting_slot);

                                $start = $slots[0] ?? '';
                                $end = end($slots);
                            @endphp

                            <p style="margin:0 0 10px 0; font-size:15px;">
                                <strong>Time:</strong> {{ $start }} - {{ $end }}
                            </p>

                            @if(!empty($booking->notes))
                                <p style="margin:0; font-size:15px;">
                                    <strong>Notes:</strong> {{ $booking->notes }}
                                </p>
                            @endif
                        </td>
                    </tr>
                </table>

                <!-- CTA Button -->
                <div style="text-align:center; margin:35px 0;">
                    <a href="{{ $booking ? url('/therapist/bookings/' . $booking->id) : '#' }}"
                       style="background:linear-gradient(135deg,#16a34a 0%,#22c55e 100%);
                              color:#ffffff;
                              text-decoration:none;
                              padding:16px 40px;
                              border-radius:10px; 
                              font-weight:700;
                              font-size:16px;
                              display:inline-block;
                              box-shadow:0 6px 12px rgba(22,163,74,0.3);">
                        View Booking
                    </a>
                </div>

                <!-- Signature -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                    <tr>
                        <td align="center">
                            <p style="margin:0; font-size:15px; color:#6b7280;">
                                Thank you for being part of our team 💚
                            </p>
                            <p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#16a34a;">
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
                       style="color:#16a34a; text-decoration:none; font-weight:600;">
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