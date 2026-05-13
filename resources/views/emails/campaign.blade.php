<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mailSubject }}</title>
</head>
<body style="margin:0; padding:0; font-family:'Segoe UI','Arial',sans-serif; background-color:#0a0a0a; color:#333;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#0a0a0a; padding:40px 0;">
<tr>
<td align="center">

    <!-- Card Container -->
    <table width="600" cellpadding="0" cellspacing="0" style="background:#111111; border-radius:20px; overflow:hidden;">

        <!-- ══ HERO HEADER — Bold Zomato Style ══ -->
        <tr>
            <td style="background:#FF3B30; padding:50px 40px 40px 40px; text-align:center; position:relative;">

                <!-- Top Label -->
                <p style="margin:0 0 16px 0; font-size:11px; font-weight:700; color:rgba(255,255,255,0.6); letter-spacing:.2em; text-transform:uppercase;">
                    ✦ Well Mindly Campaign ✦
                </p>

                <!-- BIG BOLD HEADLINE -->
                <h1 style="margin:0 0 20px 0; font-size:42px; font-weight:900; color:#ffffff; line-height:1.1; letter-spacing:-1px;">
                    {{ $mailSubject }}
                </h1>

                <!-- Subtext -->
                <p style="margin:0 0 30px 0; font-size:16px; color:rgba(255,255,255,0.8); line-height:1.6;">
                    Hey <strong style="color:#ffffff;">{{ $mailGreeting ?? 'there' }}</strong> 👋 &nbsp;—&nbsp;
                    we have something exciting just for you.
                </p>

                <!-- CTA Button -->
                <a href="{{ route('wellmindly') }}"
                   style="display:inline-block; background:#ffffff; color:#FF3B30;
                          text-decoration:none; font-size:15px; font-weight:800;
                          padding:16px 40px; border-radius:50px; letter-spacing:.02em;">
                    Explore Now →
                </a>

            </td>
        </tr>

        <!-- ══ ZIGZAG DIVIDER ══ -->
        <tr>
            <td style="background:#FF3B30; padding:0; line-height:0;">
                <svg viewBox="0 0 600 30" xmlns="http://www.w3.org/2000/svg" style="display:block;width:100%;">
                    <polygon points="0,0 50,30 100,0 150,30 200,0 250,30 300,0 350,30 400,0 450,30 500,0 550,30 600,0 600,30 0,30" fill="#111111"/>
                </svg>
            </td>
        </tr>

        <!-- ══ MAIN CONTENT ══ -->
        <tr>
            <td style="padding:40px 40px 30px 40px;">

                <!-- Content Card -->
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="background:#1a1a1a; border-radius:16px; border:1px solid #2a2a2a; padding:32px;">

                            <!-- Section Label -->
                            <p style="margin:0 0 16px 0; font-size:11px; font-weight:700;
                                      color:#FF3B30; letter-spacing:.15em; text-transform:uppercase;">
                                📣 &nbsp; Message For You
                            </p>

                            <!-- Dynamic Content -->
                            <div style="font-size:16px; line-height:1.8; color:#e5e5e5;">
                                {!! $mailBody !!}
                            </div>

                        </td>
                    </tr>
                </table>

            </td>
        </tr>

        <!-- ══ HIGHLIGHT STRIP ══ -->
        <tr>
            <td style="padding:0 40px 30px 40px;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <!-- Stat 1 -->
                        <td width="33%" style="text-align:center; background:#1a1a1a; border-radius:12px; padding:20px 10px; border:1px solid #2a2a2a;">
                            <p style="margin:0; font-size:28px; font-weight:900; color:#FF3B30;">💙</p>
                            <p style="margin:6px 0 0 0; font-size:12px; color:#888; font-weight:600; text-transform:uppercase; letter-spacing:.08em;">For You</p>
                        </td>
                        <td width="4%" style="padding:0;"></td>
                        <!-- Stat 2 -->
                        <td width="33%" style="text-align:center; background:#FF3B30; border-radius:12px; padding:20px 10px;">
                            <p style="margin:0; font-size:28px; font-weight:900; color:#ffffff;">🔥</p>
                            <p style="margin:6px 0 0 0; font-size:12px; color:rgba(255,255,255,0.8); font-weight:600; text-transform:uppercase; letter-spacing:.08em;">Hot Deal</p>
                        </td>
                        <td width="4%" style="padding:0;"></td>
                        <!-- Stat 3 -->
                        <td width="33%" style="text-align:center; background:#1a1a1a; border-radius:12px; padding:20px 10px; border:1px solid #2a2a2a;">
                            <p style="margin:0; font-size:28px; font-weight:900; color:#FF3B30;">⚡</p>
                            <p style="margin:6px 0 0 0; font-size:12px; color:#888; font-weight:600; text-transform:uppercase; letter-spacing:.08em;">Act Fast</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- ══ BIG CTA SECTION ══ -->
        <tr>
            <td style="padding:0 40px 40px 40px; text-align:center;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="background:linear-gradient(135deg,#FF3B30,#ff6b35); border-radius:16px; padding:32px;">
                            <p style="margin:0 0 8px 0; font-size:22px; font-weight:900; color:#ffffff; line-height:1.2;">
                                Don't miss out! 🎯
                            </p>
                            <p style="margin:0 0 20px 0; font-size:14px; color:rgba(255,255,255,0.8); line-height:1.6;">
                                This is your personal invitation from Well Mindly.
                            </p>
                            <a href="{{ config('app.url') }}"
                               style="display:inline-block; background:#ffffff; color:#FF3B30;
                                      text-decoration:none; font-size:15px; font-weight:800;
                                      padding:14px 36px; border-radius:50px;">
                                Visit Well Mindly →
                            </a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- ══ LOGO + SIGNATURE ══ -->
        <tr>
            <td style="padding:0 40px 30px 40px; text-align:center; border-top:1px solid #222;">
                <table width="100%" cellpadding="0" cellspacing="0">
                    <tr>
                        <td style="padding-top:30px; text-align:center;">
                            <img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png"
                                 alt="Well Mindly"
                                 style="width:90px; height:auto; border-radius:10px; margin-bottom:12px; display:block; margin-left:auto; margin-right:auto;">
                            <p style="margin:0; font-size:20px; font-weight:900; color:#ffffff; letter-spacing:-0.5px;">Well Mindly</p>
                            <p style="margin:4px 0 0 0; font-size:13px; color:#555;">Your mental wellness partner 💙</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <!-- ══ FOOTER ══ -->
        <tr>
            <td style="background:#0a0a0a; padding:24px 40px; text-align:center; border-top:1px solid #222; border-radius:0 0 20px 20px;">

                <table cellpadding="0" cellspacing="0" style="margin:0 auto 14px auto;">
                    <tr>
                        <td style="padding:0 10px;">
                            <a href="{{ config('app.url') }}" style="color:#FF3B30; text-decoration:none; font-size:12px; font-weight:600;">Website</a>
                        </td>
                        <td style="color:#333; font-size:12px;">|</td>
                        <td style="padding:0 10px;">
                            <a href="{{ config('app.url') }}/privacy" style="color:#FF3B30; text-decoration:none; font-size:12px; font-weight:600;">Privacy</a>
                        </td>
                        <td style="color:#333; font-size:12px;">|</td>
                        <td style="padding:0 10px;">
                            <a href="{{ config('app.url') }}/unsubscribe" style="color:#555; text-decoration:none; font-size:12px;">Unsubscribe</a>
                        </td>
                    </tr>
                </table>

                <p style="margin:0 0 6px 0; font-size:12px; color:#444;">
                    Questions?
                    <a href="mailto:support@wellmindly.com" style="color:#FF3B30; text-decoration:none; font-weight:600;">support@wellmindly.com</a>
                </p>
                <p style="margin:0; font-size:11px; color:#333; line-height:1.6;">
                    &copy; {{ date('Y') }} Well Mindly. All rights reserved.<br>
                    You are receiving this because you subscribed to our campaigns.
                </p>

            </td>
        </tr>

    </table>
    <!-- spacing -->
    <table width="600" cellpadding="0" cellspacing="0"><tr><td style="height:30px;"></td></tr></table>

</td>
</tr>
</table>

</body>
</html>