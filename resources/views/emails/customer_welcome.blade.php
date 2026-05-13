<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome to Mindly</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9fafc;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .email-container {
            max-width: 700px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .header {
            background-color: #2563eb;
            color: #ffffff;
            padding: 25px;
            text-align: center;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .content {
            padding: 25px 30px;
            color: #333333;
            line-height: 1.6;
            font-size: 16px;
        }

        .content p {
            margin: 15px 0;
        }

        .info-box {
            background: #f3f4f6;
            border-left: 4px solid #2563eb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }

        .info-box p {
            margin: 6px 0;
        }

        .button {
            display: inline-block;
            background-color: #2563eb;
            color: #fff !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 500;
            margin: 20px 0;
            transition: background 0.2s ease;
        }

        .button:hover {
            background-color: #1e4fc5;
        }

        .footer {
            background: #f9fafc;
            border-top: 1px solid #e5e7eb;
            padding: 20px;
            font-size: 13px;
            color: #777;
            text-align: center;
        }

        @media screen and (max-width: 620px) {
            .email-container {
                width: 90%;
            }
            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            Welcome to Mindly 🌿
        </div>

        <div class="content">
            <p>Hello <strong>{{ $customer['name'] ?? 'there' }}</strong>,</p>

            <p>{{ $customer['message_type'] ?? 'Welcome to Mindly! Your account has been successfully created.' }}</p>

            <p>Here are your login details:</p>

            <div class="info-box">
                <p><strong>Email:</strong> {{ $customer['email'] ?? '' }}</p>
                <p><strong>Password:</strong> {{ $customer['passwordmail'] ?? '' }}</p>
            </div>

            <p>Click below to access your Mindly account and start your journey towards wellness:</p>

            <p style="text-align: center;">
                <a href="{{ route('login') }}" class="button">Login to Mindly</a>
            </p>

            <p>If you have any questions or need help, please contact our support team — we’re here for you.</p>

            <p>With care,<br><strong>The Mindly Team</strong></p>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} Mindly. All rights reserved.<br>
            <a href="{{ url('/') }}">Visit Mindly</a></p>
        </div>
    </div>
</body>
</html>