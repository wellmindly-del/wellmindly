<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WellMindly – You Don't Have to Carry It Alone</title>
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Nunito', sans-serif;
      background: #FDF6EE;
      color: #1a1a2e;
      overflow-x: hidden;
    }

    /* =============================================
       NAVBAR — white bg, full width, logo+links+btns
    ============================================= */
    .wm-nav {
      width: 100%;
      background: #ffffff;
      box-shadow: 0 1px 8px rgba(0,0,0,0.07);
      position: sticky;
      top: 0;
      z-index: 999;
    }
    .wm-nav-inner {
      max-width: 1280px;
      margin: 72px auto;
      padding: 0 105px;
      height: 68px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }

    .wm-nav-logo { text-decoration: none; display: inline-flex; align-items: center; }
    .wm-nav-logo img { height: 45px; width: auto; display: block; }

    .wm-nav-links {
      display: flex;
      align-items: center;
      gap: 36px;
      list-style: none;
    }
    .wm-nav-links a {
      text-decoration: none;
      font-size: 14px;
      font-weight: 600;
      color: #3a3a3a;
      transition: color .2s;
      white-space: nowrap;
    }
    .wm-nav-links a:hover { color: #5B4FCF; }
    .wm-nav-links .wm-has-dropdown > a { display: flex; align-items: center; gap: 4px; }
    .wm-nav-links .wm-has-dropdown > a::after {
      content: '';
      display: inline-block;
      width: 0; height: 0;
      border-left: 4px solid transparent;
      border-right: 4px solid transparent;
      border-top: 5px solid #3a3a3a;
      margin-top: 1px;
    }

    .wm-nav-actions { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
    .wm-btn-login {
      padding: 8px 22px;
      border: 1.8px solid #5B4FCF;
      border-radius: 50px;
      background: transparent;
      color: #5B4FCF;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
      transition: all .2s;
      white-space: nowrap;
    }
    .wm-btn-login:hover { background: #5B4FCF; color: #fff; }
    .wm-btn-getstarted {
      padding: 9px 22px;
      background: #F5A623;
      border-radius: 50px;
      color: #fff;
      font-size: 13.5px;
      font-weight: 700;
      text-decoration: none;
      transition: background .2s;
      white-space: nowrap;
    }
    .wm-btn-getstarted:hover { background: #e09310; }

    /* =============================================
       HERO — cream bg, two-col, max-width container
    ============================================= */
    .wm-hero {
      width: 100%;
      background: #FDF6EE;
    }
    .wm-hero-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 2px 105px 64px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 48px;
    }

    .wm-hero-text { flex: 1; max-width: 500px; }
    .wm-hero-text h1 {
      font-family: 'Poppins', sans-serif;
      font-size: 48px;
      font-weight: 800;
      line-height: 1.1;
      color: #5B4FCF;
      margin-bottom: 18px;
    }
    .wm-hero-text p {
      font-size: 15px;
      color: #666;
      line-height: 1.75;
      margin-bottom: 32px;
      max-width: 400px;
    }
    .wm-btn-checkin {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 14px 28px;
      background: #F5A623;
      color: #fff;
      border-radius: 50px;
      font-size: 14px;
      font-weight: 700;
      text-decoration: none;
      box-shadow: 0 6px 20px rgba(245,166,35,0.38);
      transition: transform .2s, box-shadow .2s;
    }
    .wm-btn-checkin:hover { transform: translateY(-2px); box-shadow: 0 10px 26px rgba(245,166,35,0.46); }
    .wm-btn-checkin span { font-size: 16px; }

    .wm-hero-illus {
      flex-shrink: 0;
      width: 420px;
    }
    .wm-hero-illus svg { width: 100%; height: auto; display: block; }

    /* =============================================
       ORANGE BANNER — full bleed
    ============================================= */
    .wm-banner {
      width: 100%;
      background: #F5A623;
      text-align: center;
      padding: 22px 24px;
      font-family: 'Poppins', sans-serif;
      font-size: 22px;
      font-weight: 800;
	  border-radius: 20px;
      color: #fff;
      letter-spacing: 0.2px;
    }

    /* =============================================
       STUDENTS SECTION — cream bg
    ============================================= */
    .wm-students {
      width: 100%;
      background: #FDF6EE;
    }
    .wm-students-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 56px 105px;
      display: flex;
      gap: 24px;
      align-items: stretch;
    }

    /* White card — left, narrow */
    .wm-card-white {
      background: #f0f7f9;
      border-radius: 24px;
      padding: 36px 30px;
      flex: 0 0 260px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.07);
      display: flex;
      flex-direction: column;
      gap: 16px;
    }
    .wm-card-white-icon {
      width: 48px; height: 48px;
      background: #EEF0FF;
      border-radius: 14px;
      display: flex; align-items: center; justify-content: center;
    }
    .wm-card-white h3 {
      font-family: 'Poppins', sans-serif;
      font-size: 18px;
      font-weight: 700;
      color: #1a1a2e;
    }
    .wm-card-white > p {
      font-size: 13px;
      color: #999;
      line-height: 1.65;
    }
    .wm-feature-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .wm-feature-list li {
      font-size: 13px;
      font-weight: 600;
      color: #555;
      display: flex; align-items: center; gap: 10px;
    }
    .wm-feature-list li::before {
      content: '';
      width: 18px; height: 18px;
      flex-shrink: 0;
      border-radius: 50%;
      background: #5B4FCF url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='white'%3E%3Cpath fill-rule='evenodd' d='M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z' clip-rule='evenodd'/%3E%3C/svg%3E") no-repeat center / 11px;
    }
    .wm-btn-explore {
      display: block;
	  background: #d1e9f5;
      padding: 11px 0;
      border-radius: 15px;
      color: #5B4FCF;
      font-weight: 700;
      font-size: 13px;
      text-decoration: none;
      text-align: center;
      margin-top: auto;
      transition: all .2s;
    }
    .wm-btn-explore:hover { background: #5B4FCF; color: #fff; }

    /* Purple card — right, flex-1 */
    .wm-card-purple {
      flex: 1;
      background: #5B4FCF;
      border-radius: 24px;
      padding: 40px 38px;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 32px;
      box-shadow: 0 8px 32px rgba(91,79,207,0.28);
      position: relative;
      overflow: hidden;
    }
    .wm-card-purple::before {
      content: '';
      position: absolute;
      bottom: -60px; right: -60px;
      width: 240px; height: 240px;
      background: rgba(255,255,255,0.06);
      border-radius: 50%;
    }
    .wm-card-purple-text { flex: 1; position: relative; z-index: 1; }
    .wm-card-purple-text h3 {
      font-family: 'Poppins', sans-serif;
      font-size: 24px;
      font-weight: 800;
      margin-bottom: 22px;
    }
    .wm-pain-list { list-style: none; display: flex; flex-direction: column; gap: 13px; }
    .wm-pain-list li {
      font-size: 14px;
      font-weight: 700;
      display: flex; align-items: flex-start; gap: 10px;
      line-height: 1.4;
    }
    .wm-pain-list li::before {
      content: '';
      width: 8px; height: 8px;
      background: #F5A623;
      border-radius: 50%;
      flex-shrink: 0;
      margin-top: 4px;
    }
    .wm-card-purple-illus {
      flex-shrink: 0;
      width: 170px;
      position: relative; z-index: 1;
    }
    .wm-card-purple-illus svg { width: 100%; display: block; }

    /* =============================================
       OUR VISION — cream bg, illus left, text right
    ============================================= */
    .wm-vision {
      width: 100%;
      background: #FDF6EE;
    }
    .wm-vision-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 72px 150px;
      display: flex;
      align-items: center;
      gap: 90px;
    }
    .wm-vision-illus { flex-shrink: 0; width: 340px; }
    .wm-vision-illus svg { width: 100%; display: block; }
    .wm-vision-text h2 {
      font-family: 'Poppins', sans-serif;
      font-size: 36px;
      font-weight: 800;
      color: #1a1a2e;
      margin-bottom: 16px;
    }
    .wm-vision-text p {
      font-size: 16px;
      color: #666;
      line-height: 1.8;
      max-width: 420px;
    }

    /* =============================================
       SAFETY & ETHICS — white bg, center
    ============================================= */
    .wm-ethics {
      width: 100%;
      background: #ffffff;
    }
    .wm-ethics-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 72px 48px;
      text-align: center;
    }
    .wm-ethics-inner h2 {
      font-family: 'Poppins', sans-serif;
      font-size: 34px;
      font-weight: 800;
      color: #1a1a2e;
      margin-bottom: 10px;
    }
    .wm-ethics-sub {
      font-size: 14.5px;
      color: #999;
      margin-bottom: 40px;
      line-height: 1.65;
    }
    .wm-ethics-list {
      max-width: 580px;
      margin: 0 auto;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .wm-ethics-row {

      border-radius: 14px;
      padding: 16px 22px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 14px;
      font-weight: 600;
      color: #555;
      text-align: left;
      transition: transform .18s;
    }
	
	.wm-ethics-row:nth-child(odd) {
  background: #FDF6EE;
}
    .wm-ethics-row:hover { transform: translateX(4px); }
    .wm-ethics-badge {
      width: 28px; height: 28px;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
      margin-left: 16px;
    }
    .wm-badge-yes { background: #FFF3D8; }
    .wm-badge-no  { background: #F0F0F0; }

    /* =============================================
       FOOTER — cream bg, white card + purple card
    ============================================= */
    .wm-footer {
      width: 100%;
      background: white;
    }
    .wm-footer-inner {
      max-width: 1280px;
      margin: 0 auto;
      padding: 48px 105px;
      display: flex;
      gap: 20px;
      align-items: stretch;
    }

    /* Footer white card */
    .wm-footer-white {
      background: #fff;
      border-radius: 22px;
	  border:1px solid purple;
      padding: 34px 32px;
      flex: 1;
      box-shadow: 0 2px 16px rgba(0,0,0,0.06);
      display: flex;
      flex-direction: column;
    }
    .wm-footer-logo-wrap { margin-bottom: 26px; }
    .wm-footer-logo-wrap img { height: 36px; width: auto; display: block; }
    .wm-footer-cols {
      display: flex;
      gap: 40px;
      margin-bottom: 24px;
      flex: 1;
    }
    .wm-footer-col { display: flex; flex-direction: column; gap: 10px; }
    .wm-footer-col a {
      font-size: 12px;
      font-weight: 300;
      color: #8eb2ec;
      text-decoration: none;
      transition: color .2s;
    }
    .wm-footer-col a:hover { color: #5B4FCF; }
    .wm-footer-copy { font-size: 11.5px; color: #bbb; margin-top: auto; }

    /* Footer purple card */
    .wm-footer-purple {
      background: #5B4FCF;
      border-radius: 22px;
      padding: 48px 40px;
      flex: 1;
      color: #fff;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      justify-content: center;
      gap: 28px;
      box-shadow: 0 8px 32px rgba(91,79,207,0.28);
      position: relative;
      overflow: hidden;
    }
    .wm-footer-purple::before {
      content: '';
      position: absolute;
      bottom: -50px; right: -50px;
      width: 200px; height: 200px;
      background: rgba(255,255,255,0.07);
      border-radius: 50%;
    }
    .wm-footer-purple h3 {
      font-family: 'Poppins', sans-serif;
      font-size: 34px;
      font-weight: 800;
      line-height: 1.22;
      position: relative; z-index: 1;
    }
    .wm-btn-support {
      display: inline-block;
      padding: 14px 36px;
      background: #fff;
      color: #5B4FCF;
      border-radius: 50px;
      font-size: 14px;
      font-weight: 800;
      text-decoration: none;
      transition: transform .2s, box-shadow .2s;
      box-shadow: 0 4px 16px rgba(0,0,0,0.1);
      position: relative; z-index: 1;
    }
    .wm-btn-support:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(0,0,0,0.16); }

    /* =============================================
       ANIMATIONS
    ============================================= */
    @keyframes wmFadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes wmFadeIn {
      from { opacity: 0; }
      to   { opacity: 1; }
    }
    .wm-hero-text h1 { animation: wmFadeUp .65s ease both; }
    .wm-hero-text p  { animation: wmFadeUp .65s .1s ease both; }
    .wm-btn-checkin  { animation: wmFadeUp .65s .22s ease both; }
    .wm-hero-illus   { animation: wmFadeIn .8s .15s ease both; }

    /* =============================================
       RESPONSIVE
    ============================================= */
    @media (max-width: 1100px) {
      .wm-nav-inner,
      .wm-hero-inner,
      .wm-students-inner,
      .wm-vision-inner,
      .wm-ethics-inner,
      .wm-footer-inner { padding-left: 32px; padding-right: 32px; }
    }
    @media (max-width: 900px) {
      .wm-hero-inner { flex-direction: column; padding-top: 48px; padding-bottom: 40px; }
      .wm-hero-text h1 { font-size: 34px; }
      .wm-hero-illus { width: 100%; max-width: 380px; }
      .wm-students-inner { flex-direction: column; }
      .wm-card-white { flex: none; }
      .wm-vision-inner { flex-direction: column; gap: 40px; }
      .wm-vision-illus { width: 100%; max-width: 300px; margin: 0 auto; }
      .wm-footer-inner { flex-direction: column; }
    }
    @media (max-width: 640px) {
      .wm-nav-links { display: none; }
      .wm-nav-inner { padding: 0 20px; }
      .wm-hero-inner,
      .wm-students-inner,
      .wm-vision-inner,
      .wm-ethics-inner,
      .wm-footer-inner { padding-left: 20px; padding-right: 20px; }
      .wm-hero-text h1 { font-size: 28px; }
      .wm-card-purple { flex-direction: column; }
      .wm-card-purple-illus { width: 120px; }
    }
  </style>
</head>
<body>

{{-- ================================================
     NAVBAR
================================================ --}}

  <div class="wm-nav-inner">

    <a href="{{ url('/') }}" class="wm-nav-logo">
      <img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png"
           alt="WellMindly"/>
    </a>

    <ul class="wm-nav-links">
      <li><a href="{{ url('/') }}">Home</a></li>
      <li class="wm-has-dropdown"><a href="#">Service</a></li>
      <li><a href="#">About</a></li>
      <li><a href="#">Contact</a></li>
      <li><a href="#">Blog</a></li>
    </ul>

    <div class="wm-nav-actions">
      <a href="{{ url('/login') }}" class="wm-btn-login">Login</a>
      <a href="{{ url('/register') }}" class="wm-btn-getstarted">Get Started</a>
    </div>

  </div>



{{-- ================================================
     HERO
================================================ --}}
<section class="wm-hero">
  <div class="wm-hero-inner">

    <div class="wm-hero-text">
      <h1>You Don't Have to<br>Carry It Alone.</h1>
      <p>WellMindly blends human care with smart tools to give you structured emotional support whenever you need it.</p>
      <a href="#" class="wm-btn-checkin">
        Start your 2 minute check in <span>→</span>
      </a>
    </div>

    <div class="wm-hero-illus">
      <svg viewBox="0 0 500 370" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="250" cy="352" rx="190" ry="16" fill="#e8e0f7" opacity="0.45"/>
        <!-- LEFT STUDENT: girl, purple outfit, reading -->
        <g transform="translate(28,22)">
          <rect x="52" y="167" width="13" height="108" rx="6" fill="#c5b5ee"/>
          <rect x="18" y="232" width="138" height="14" rx="7" fill="#b5a5e0"/>
          <rect x="26" y="246" width="11" height="52" rx="5" fill="#b5a5e0"/>
          <rect x="136" y="246" width="11" height="52" rx="5" fill="#b5a5e0"/>
          <rect x="44" y="158" width="86" height="80" rx="18" fill="#5B4FCF"/>
          <path d="M44 222 Q48 265 87 270 Q126 265 130 222Z" fill="#5B4FCF" opacity="0.9"/>
          <rect x="16" y="170" width="32" height="14" rx="7" fill="#FDDBB4" transform="rotate(18,16,170)"/>
          <rect x="124" y="168" width="32" height="14" rx="7" fill="#FDDBB4" transform="rotate(-22,124,168)"/>
          <rect x="79" y="148" width="16" height="18" rx="7" fill="#FDDBB4"/>
          <circle cx="87" cy="118" r="42" fill="#FDDBB4"/>
          <path d="M48 105 Q52 58 87 53 Q122 58 126 105 Q116 80 87 77 Q58 80 48 105Z" fill="#2C1A0E"/>
          <path d="M48 105 Q41 148 44 168" stroke="#2C1A0E" stroke-width="11" fill="none" stroke-linecap="round"/>
          <circle cx="76" cy="121" r="5" fill="#5a3a20"/>
          <circle cx="98" cy="121" r="5" fill="#5a3a20"/>
          <circle cx="78" cy="119" r="1.8" fill="#fff" opacity="0.7"/>
          <circle cx="100" cy="119" r="1.8" fill="#fff" opacity="0.7"/>
          <path d="M70 111 Q76 107 82 111" stroke="#3d1f0a" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <path d="M92 111 Q98 107 104 111" stroke="#3d1f0a" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <path d="M76 133 Q87 141 98 133" stroke="#c07050" stroke-width="2.8" fill="none" stroke-linecap="round"/>
          <ellipse cx="69" cy="129" rx="9" ry="5.5" fill="#f4a0a0" opacity="0.3"/>
          <ellipse cx="105" cy="129" rx="9" ry="5.5" fill="#f4a0a0" opacity="0.3"/>
          <rect x="24" y="244" width="96" height="62" rx="8" fill="#fff" stroke="#e0e0e0" stroke-width="1.5"/>
          <rect x="72" y="244" width="4" height="62" fill="#e0e0e0"/>
          <line x1="36" y1="262" x2="66" y2="262" stroke="#ddd" stroke-width="2"/>
          <line x1="36" y1="273" x2="66" y2="273" stroke="#ddd" stroke-width="2"/>
          <line x1="36" y1="284" x2="66" y2="284" stroke="#ddd" stroke-width="2"/>
          <line x1="80" y1="262" x2="110" y2="262" stroke="#ddd" stroke-width="2"/>
          <line x1="80" y1="273" x2="110" y2="273" stroke="#ddd" stroke-width="2"/>
          <text x="-14" y="50" font-size="34" fill="#5B4FCF" opacity="0.35" font-family="Georgia,serif" font-weight="bold">?</text>
          <text x="148" y="28" font-size="28" fill="#F5A623" opacity="0.45" font-family="Georgia,serif" font-weight="bold">?</text>
        </g>
        <!-- RIGHT STUDENT: boy, orange outfit, laptop -->
        <g transform="translate(268,14)">
          <rect x="56" y="162" width="13" height="112" rx="6" fill="#c5b5ee"/>
          <rect x="14" y="236" width="144" height="14" rx="7" fill="#b5a5e0"/>
          <rect x="22" y="250" width="11" height="52" rx="5" fill="#b5a5e0"/>
          <rect x="144" y="250" width="11" height="52" rx="5" fill="#b5a5e0"/>
          <rect x="36" y="155" width="96" height="86" rx="18" fill="#F5A623"/>
          <rect x="12" y="168" width="30" height="14" rx="7" fill="#FDDBB4" transform="rotate(22,12,168)"/>
          <rect x="128" y="165" width="30" height="14" rx="7" fill="#FDDBB4" transform="rotate(-16,128,165)"/>
          <rect x="80" y="144" width="16" height="18" rx="7" fill="#FDDBB4"/>
          <circle cx="88" cy="112" r="44" fill="#FDDBB4"/>
          <path d="M47 98 Q51 52 88 47 Q125 52 129 98 Q118 74 88 71 Q58 74 47 98Z" fill="#1a0e00"/>
          <rect x="44" y="102" width="10" height="24" rx="5" fill="#1a0e00"/>
          <rect x="114" y="102" width="10" height="24" rx="5" fill="#1a0e00"/>
          <circle cx="76" cy="115" r="5" fill="#5a3a20"/>
          <circle cx="100" cy="115" r="5" fill="#5a3a20"/>
          <circle cx="78" cy="113" r="1.8" fill="#fff" opacity="0.7"/>
          <circle cx="102" cy="113" r="1.8" fill="#fff" opacity="0.7"/>
          <path d="M70 104 Q76 100 82 104" stroke="#3d1f0a" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <path d="M94 104 Q100 100 106 104" stroke="#3d1f0a" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <path d="M76 129 Q88 137 100 129" stroke="#c07050" stroke-width="2.8" fill="none" stroke-linecap="round"/>
          <ellipse cx="67" cy="124" rx="10" ry="5.5" fill="#f4a0a0" opacity="0.28"/>
          <ellipse cx="109" cy="124" rx="10" ry="5.5" fill="#f4a0a0" opacity="0.28"/>
          <rect x="10" y="224" width="126" height="76" rx="9" fill="#2a2a3a"/>
          <rect x="15" y="229" width="116" height="64" rx="6" fill="#4E7BEE"/>
          <line x1="26" y1="244" x2="120" y2="244" stroke="rgba(255,255,255,0.4)" stroke-width="2"/>
          <line x1="26" y1="255" x2="102" y2="255" stroke="rgba(255,255,255,0.4)" stroke-width="2"/>
          <line x1="26" y1="266" x2="112" y2="266" stroke="rgba(255,255,255,0.4)" stroke-width="2"/>
          <rect x="48" y="276" width="50" height="6" rx="3" fill="rgba(255,255,255,0.18)"/>
          <rect x="144" y="250" width="30" height="36" rx="6" fill="#fff" stroke="#ddd" stroke-width="1.5"/>
          <path d="M174 258 Q188 258 188 270 Q188 282 174 282" stroke="#ddd" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <rect x="144" y="250" width="30" height="9" rx="4" fill="#F5A623" opacity="0.55"/>
          <path d="M153 244 Q155 236 153 229" stroke="#ccc" stroke-width="2" fill="none" stroke-linecap="round"/>
          <path d="M162 242 Q164 234 162 226" stroke="#ccc" stroke-width="2" fill="none" stroke-linecap="round"/>
          <text x="154" y="22" font-size="30" fill="#5B4FCF" opacity="0.38" font-family="Georgia,serif" font-weight="bold">?</text>
          <text x="-8" y="16" font-size="24" fill="#F5A623" opacity="0.42" font-family="Georgia,serif" font-weight="bold">?</text>
        </g>
      </svg>
    </div>

  </div>
  {{-- ================================================
     ORANGE BANNER
================================================ --}}

</section>

  <div class="wm-hero-inner">
  <div class="wm-banner">Designed for real student lives</div>
  
  </div>



{{-- ================================================
     STUDENTS SECTION
================================================ --}}
<section class="wm-students">
  <div class="wm-students-inner">

    {{-- White card --}}
    <div class="wm-card-white">
      <div class="wm-card-white-icon">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#5B4FCF">
          <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
        </svg>
      </div>
      <h3>For Students</h3>
      <p>Simple steps that make a real difference in your daily life.</p>
      <ul class="wm-feature-list">
        <li>Quick emotional check in</li>
        <li>Guided tools for anxiety</li>
        <li>Personal dashboards</li>
        <li>Connect with a counsellor</li>
      </ul>
      <a href="#" class="wm-btn-explore">Explore tools</a>
    </div>

    {{-- Purple card --}}
    <div class="wm-card-purple">
      <div class="wm-card-purple-text">
        <h3>You are not alone</h3>
        <ul class="wm-pain-list">
          <li>Feeling too much pressure from studies?</li>
          <li>Worried about your future?</li>
          <li>Feeling lonely on campus?</li>
          <li>Always comparing yourself to others?</li>
        </ul>
      </div>
      <div class="wm-card-purple-illus">
        <svg viewBox="0 0 155 235" xmlns="http://www.w3.org/2000/svg">
          <rect x="22" y="182" width="110" height="11" rx="5" fill="rgba(255,255,255,0.22)"/>
          <rect x="30" y="193" width="9" height="38" rx="4" fill="rgba(255,255,255,0.2)"/>
          <rect x="116" y="193" width="9" height="38" rx="4" fill="rgba(255,255,255,0.2)"/>
          <rect x="10" y="144" width="11" height="44" rx="5" fill="rgba(255,255,255,0.17)"/>
          <rect x="0" y="168" width="155" height="16" rx="8" fill="rgba(255,255,255,0.18)"/>
          <rect x="86" y="138" width="60" height="32" rx="6" fill="rgba(255,255,255,0.2)"/>
          <line x1="116" y1="138" x2="116" y2="170" stroke="rgba(255,255,255,0.1)" stroke-width="2"/>
          <line x1="94" y1="148" x2="110" y2="148" stroke="rgba(255,255,255,0.18)" stroke-width="1.5"/>
          <line x1="94" y1="156" x2="110" y2="156" stroke="rgba(255,255,255,0.18)" stroke-width="1.5"/>
          <rect x="40" y="114" width="60" height="58" rx="15" fill="rgba(255,255,255,0.2)"/>
          <rect x="65" y="106" width="14" height="16" rx="6" fill="#FDDBB4"/>
          <circle cx="72" cy="80" r="36" fill="#FDDBB4"/>
          <path d="M38 67 Q42 32 72 28 Q102 32 106 67 Q98 46 72 44 Q46 46 38 67Z" fill="#1a0e00"/>
          <rect x="36" y="70" width="9" height="22" rx="4" fill="#1a0e00"/>
          <rect x="99" y="70" width="9" height="22" rx="4" fill="#1a0e00"/>
          <path d="M56 62 Q62 57 68 61" stroke="#5a3010" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <path d="M76 61 Q82 57 88 62" stroke="#5a3010" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <circle cx="62" cy="76" r="4" fill="#7a4a2a"/>
          <circle cx="82" cy="76" r="4" fill="#7a4a2a"/>
          <path d="M62 91 Q72 85 82 91" stroke="#c07050" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <ellipse cx="55" cy="83" rx="7" ry="4" fill="#f4a0a0" opacity="0.25"/>
          <ellipse cx="89" cy="83" rx="7" ry="4" fill="#f4a0a0" opacity="0.25"/>
          <ellipse cx="72" cy="114" rx="20" ry="10" fill="#FDDBB4"/>
          <ellipse cx="102" cy="50" rx="5" ry="9" fill="rgba(140,210,255,0.65)" transform="rotate(-14,102,50)"/>
          <ellipse cx="112" cy="67" rx="3.5" ry="7" fill="rgba(140,210,255,0.5)" transform="rotate(-8,112,67)"/>
        </svg>
      </div>
    </div>

  </div>
</section>


{{-- ================================================
     OUR VISION
================================================ --}}
<section class="wm-vision">
  <div class="wm-vision-inner">

    <div class="wm-vision-illus">
      <svg viewBox="0 0 340 295" xmlns="http://www.w3.org/2000/svg">
        <ellipse cx="170" cy="278" rx="140" ry="16" fill="#e8e0f7" opacity="0.4"/>
        <!-- LEFT student -->
        <g transform="translate(4,68)">
          <rect x="24" y="142" width="62" height="68" rx="13" fill="#F5A623"/>
          <rect x="54" y="134" width="16" height="16" rx="6" fill="#FDDBB4"/>
          <circle cx="55" cy="112" r="32" fill="#FDDBB4"/>
          <path d="M25 100 Q29 66 55 62 Q81 66 85 100 Q78 80 55 77 Q32 80 25 100Z" fill="#3d2000"/>
          <rect x="23" y="104" width="9" height="20" rx="4" fill="#3d2000"/>
          <rect x="78" y="104" width="9" height="20" rx="4" fill="#3d2000"/>
          <circle cx="47" cy="114" r="3.5" fill="#5a3a20"/>
          <circle cx="63" cy="114" r="3.5" fill="#5a3a20"/>
          <path d="M47 126 Q55 132 63 126" stroke="#c07050" stroke-width="2" fill="none" stroke-linecap="round"/>
          <ellipse cx="41" cy="120" rx="7" ry="4" fill="#f4a0a0" opacity="0.28"/>
          <ellipse cx="69" cy="120" rx="7" ry="4" fill="#f4a0a0" opacity="0.28"/>
          <path d="M86 155 Q106 150 118 156" stroke="#F5A623" stroke-width="13" fill="none" stroke-linecap="round"/>
        </g>
        <!-- MIDDLE student -->
        <g transform="translate(108,20)">
          <rect x="26" y="172" width="68" height="82" rx="14" fill="#5B4FCF"/>
          <rect x="57" y="162" width="16" height="18" rx="7" fill="#c9906a"/>
          <circle cx="60" cy="136" r="37" fill="#c9906a"/>
          <path d="M25 122 Q29 84 60 80 Q91 84 95 122 Q86 103 60 100 Q34 103 25 122Z" fill="#0d0600"/>
          <rect x="22" y="126" width="10" height="24" rx="5" fill="#0d0600"/>
          <rect x="88" y="126" width="10" height="24" rx="5" fill="#0d0600"/>
          <circle cx="50" cy="138" r="4" fill="#5a3a20"/>
          <circle cx="70" cy="138" r="4" fill="#5a3a20"/>
          <path d="M50 151 Q60 158 70 151" stroke="#a06040" stroke-width="2.5" fill="none" stroke-linecap="round"/>
          <ellipse cx="43" cy="145" rx="8" ry="4.5" fill="#f4a0a0" opacity="0.25"/>
          <ellipse cx="77" cy="145" rx="8" ry="4.5" fill="#f4a0a0" opacity="0.25"/>
          <rect x="84" y="165" width="26" height="44" rx="7" fill="#1a1a2a"/>
          <rect x="87" y="169" width="20" height="34" rx="5" fill="#4E7BEE"/>
          <circle cx="97" cy="178" r="4" fill="rgba(255,255,255,0.3)"/>
          <line x1="90" y1="186" x2="104" y2="186" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
          <line x1="90" y1="192" x2="100" y2="192" stroke="rgba(255,255,255,0.45)" stroke-width="1.5"/>
        </g>
        <!-- RIGHT student -->
        <g transform="translate(224,68)">
          <rect x="8" y="142" width="62" height="68" rx="13" fill="#e74c8b"/>
          <rect x="38" y="134" width="16" height="16" rx="6" fill="#FDDBB4"/>
          <circle cx="40" cy="112" r="32" fill="#FDDBB4"/>
          <path d="M10 100 Q14 66 40 62 Q66 66 70 100 Q62 80 40 77 Q18 80 10 100Z" fill="#2C1A0E"/>
          <ellipse cx="40" cy="64" rx="14" ry="6" fill="#2C1A0E"/>
          <ellipse cx="40" cy="54" rx="8" ry="14" fill="#2C1A0E"/>
          <circle cx="40" cy="41" r="6" fill="#2C1A0E"/>
          <rect x="8" y="104" width="9" height="20" rx="4" fill="#2C1A0E"/>
          <circle cx="32" cy="114" r="3.5" fill="#5a3a20"/>
          <circle cx="48" cy="114" r="3.5" fill="#5a3a20"/>
          <path d="M32 126 Q40 132 48 126" stroke="#c07050" stroke-width="2" fill="none" stroke-linecap="round"/>
          <ellipse cx="26" cy="120" rx="7" ry="4" fill="#f4a0a0" opacity="0.28"/>
          <ellipse cx="54" cy="120" rx="7" ry="4" fill="#f4a0a0" opacity="0.28"/>
          <path d="M8 155 Q-12 150 -24 156" stroke="#e74c8b" stroke-width="13" fill="none" stroke-linecap="round"/>
        </g>
        <rect x="136" y="252" width="44" height="34" rx="10" fill="#3a3a8e"/>
        <rect x="142" y="258" width="32" height="22" rx="6" fill="#4a4aae"/>
        <circle cx="158" cy="269" r="4" fill="#5B4FCF"/>
        <rect x="194" y="260" width="15" height="28" rx="5" fill="#88ccee"/>
        <rect x="195" y="255" width="13" height="8" rx="3" fill="#66aacc"/>
      </svg>
    </div>

    <div class="wm-vision-text">
      <h2>Our Vision</h2>
      <p>A future where emotional clarity is part of education. Seeking help should feel natural and safe, built into the everyday student experience.</p>
    </div>

  </div>
</section>


{{-- ================================================
     SAFETY & ETHICS
================================================ --}}
<section class="wm-ethics">
  <div class="wm-ethics-inner">
    <h2>Safety and Ethics</h2>
    <p class="wm-ethics-sub">
      Built with responsibility at the core. We are entirely transparent<br>
      about what we are, and what we are not.
    </p>

    <div class="wm-ethics-list">
      @php
        $ethicsItems = [
          ['text' => 'Non-medical mental wellness platform',           'yes' => true],
          ['text' => 'Diagnoses or psychiatric treatment',             'yes' => false],
          ['text' => 'Replaces emergency services',                    'yes' => false],
          ['text' => 'Structured emotional support & tools',          'yes' => true],
          ['text' => 'Clear pathways for additional care',            'yes' => true],
          ['text' => 'Consent, privacy, and ethical boundaries',      'yes' => true],
          ['text' => 'Meaningful engagement over rushed interactions', 'yes' => true],
        ];
      @endphp

      @foreach($ethicsItems as $item)
        <div class="wm-ethics-row">
          <span>{{ $item['text'] }}</span>
          <div class="wm-ethics-badge {{ $item['yes'] ? 'wm-badge-yes' : 'wm-badge-no' }}">
            @if($item['yes'])
              <svg width="14" height="14" viewBox="0 0 24 24" fill="#F5A623">
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/>
              </svg>
            @else
              <svg width="14" height="14" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9" stroke="#ccc" stroke-width="2" fill="none"/>
              </svg>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>


{{-- ================================================
     FOOTER
================================================ --}}
<footer class="wm-footer">
  <div class="wm-footer-inner">

    {{-- White card --}}
    <div class="wm-footer-white">
      <div class="wm-footer-logo-wrap">
        <img src="https://therapy.webvire.com/public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png"
             alt="WellMindly"/>
      </div>
      <div class="wm-footer-cols">
        <div class="wm-footer-col">
          <a href="#">About</a>
          <a href="#">Services</a>
          <a href="#">Therapists</a>
          <a href="#">Resources</a>
          <a href="#">Contact</a>
        </div>
        <div class="wm-footer-col">
          <a href="#">Instagram</a>
          <a href="#">Facebook</a>
          <a href="#">YouTube</a>
          <a href="#">LinkedIn</a>
        </div>
        <div class="wm-footer-col">
          <a href="#">Terms of Use</a>
          <a href="#">Privacy Policy</a>
        </div>
      </div>
      <p class="wm-footer-copy">© {{ date('Y') }} Well Mindly. All rights reserved.</p>
    </div>

    {{-- Purple card --}}
    <div class="wm-footer-purple">
      <h3>Find Support,<br>Guidance, and<br>Balance.</h3>
      <a href="#" class="wm-btn-support">Find Support Now</a>
    </div>

  </div>
</footer>

</body>
</html>