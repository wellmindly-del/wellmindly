<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Password Reset OTP</title>
</head>
<body style="font-family:Arial, sans-serif; background:#f5f7fa; padding:20px;">
  <div style="max-width:600px;margin:0 auto;background:#fff;padding:24px;border-radius:8px;">
    <h2 style="color:#03222D;margin-top:0;">Password Reset</h2>
    <p>Hi {{ $name }},</p>
    <p>Use the OTP below to reset your password. It will expire in 5 minutes.</p>
    <div style="text-align:center;margin:24px 0;">
      <span style="display:inline-block;padding:14px 22px;background:#063446;color:#fff;border-radius:6px;font-size:22px;letter-spacing:6px;">{{ $otp }}</span>
    </div>
    <p>If you didn't request this, ignore this email.</p>
    <p style="color:#888;font-size:13px;margin-top:18px;">— {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} Team</p>
  </div>
</body>
</html>
