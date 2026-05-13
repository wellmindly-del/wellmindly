<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Therapist Account is Ready</title>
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
                <table width="100%" cellpadding="0" cellspacing="0">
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
                                Welcome to {{ get_site_data_info('company_name') }}
                            </h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding:40px;">
			
			<?php  get_mail_for('your-therapist-account-is-ready',[ 'name'=>$therapist['first_name'] , 'email'=>$therapist['email'] , 'specialization'=>$therapist['specialization'] , 'number'=>$therapist['phone_number']],'message' ) ?>

                <!-- Greeting -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:25px;">
                    <tr>
                        <td style="padding-bottom:20px; border-bottom:2px solid #f0f4ff;">
                            <p style="margin:0; font-size:18px; color:#4b5563;">
                                Hi 
                                <strong style="color:#1e3a8a; font-size:20px;">
                                    {{ $therapist['first_name'] }}
                                </strong>,
                            </p>
                            <p style="margin:12px 0 0 0; font-size:16px; color:#6b7280;">
                                Your therapist account has been <strong style="color:#1e3a8a;">successfully registered</strong>.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Account Info Card -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px; background:linear-gradient(135deg,#f8fafc 0%,#f0f7ff 100%); border-radius:12px; border:1px solid #e0e7ff;">
                    <tr>
                        <td style="padding:25px;">
                            <p style="margin:0 0 10px 0; font-size:15px;">
                                <strong>Email:</strong> {{ $therapist['email'] }}
                            </p>

                            <p style="margin:0 0 10px 0; font-size:15px;">
                                <strong>Specialization:</strong> {{ $therapist['specialization'] }}
                            </p>

                            <p style="margin:0; font-size:15px;">
                                <strong>Contact Number:</strong> {{ $therapist['phone_number'] }}
                            </p>
							<p>
								<strong>Password:</strong> {{ $password }}
							</p>
                        </td>
                    </tr>
                </table>

                <!-- Notice -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:30px;">
                    <tr>
                        <td style="padding:20px 25px; border-radius:12px; background:linear-gradient(135deg,#eff6ff 0%,#dbeafe 100%); border:1px solid #93c5fd;">
                            <p style="margin:0; font-size:15px; color:#1e40af;">
                                      Your therapist account has been successfully created by the admin.  
											You can now log in using the credentials provided above and start managing your sessions.  
											If you have any questions, feel free to contact our support team.
                            </p>
                        </td>
                    </tr>
                </table>

                <!-- Signature -->
                <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:40px;">
                    <tr>
                        <td align="center">
                            <p style="margin:0; font-size:15px; color:#6b7280;">
                                Best regards,
                            </p>
                            <p style="margin:8px 0 0 0; font-size:18px; font-weight:700; color:#1e3a8a;">
                                {{ get_site_data_info('company_name') }} Team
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