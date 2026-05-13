{{-- =============================================
     FILE: resources/views/homenew/template/metadata.blade.php
     Updated with all global styles
     ============================================= --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="author" content="Webvire">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Newsreader:ital,wght@0,400;1,500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter&family=Roboto&family=Open+Sans&family=Newsreader&display=swap" rel="stylesheet">
<link rel="apple-touch-icon" sizes="180x180" href="{{asset('public/assets/img/mindly_logo.png')}}">
<link rel="icon" type="image/png" href="{{asset('public/assets/img/mindly_logo.png')}}">
<style>
/* ══════════════════════════════════════════════
   RESET & BASE
══════════════════════════════════════════════ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; font-size: 16px; }

body {
   /* font-family: 'DM Sans', sans-serif; */
	font-family: 'Inter', sans-serif;
    color: #111;
    overflow-x: hidden;  
    -webkit-font-smoothing: antialiased;
}

img { display: block; max-width: 100%; height: auto; }
a   { text-decoration: none; }

/* ══════════════════════════════════════════════
   CSS VARIABLES
══════════════════════════════════════════════ */
:root {
    --teal:        #69c5ca;
    --teal-dark:   #035c59;
    --purple:      #caabd5;
    --purple-mid:  #a855f7;
    --purple-soft: #e9d5ff;
    --black:       #111111;
    --gray:        #555555;
    --white:       #ffffff;

    --pad-xl: 123px;
    --pad-lg:  80px;
    --pad-md:  48px;
    --pad-sm:  24px;
    --pad-xs:  16px;
}

/* ══════════════════════════════════════════════
   HERO BACKGROUND WRAPPER
══════════════════════════════════════════════ */
.page-bg-wrap {
    background:
        radial-gradient(ellipse 60vw 55vh at 0% 10%,  rgba(230,180,255,0.38) 0%, transparent 55%),
        radial-gradient(ellipse 55vw 45vh at 100% 12%, rgba(78,205,196,0.18) 0%, transparent 60%),
        #fff;
}

/* ══════════════════════════════════════════════
   MOBILE NAV OVERLAY
══════════════════════════════════════════════ */
.mobile-nav {
    display: none;
    flex-direction: column;
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 300;
    background: rgba(255,255,255,0.98);
    padding: 80px var(--pad-sm) var(--pad-sm);
    overflow-y: auto;
}
.mobile-nav.open { display: flex; }


.mobile-nav-close {
    position: absolute;
    top: 18px; right: 20px;
    font-size: 28px; background: none; border: none;
    cursor: pointer; color: #333; line-height: 1;
}

.mobile-nav a {
    font-size: 18px; font-weight: 500;
    color: #222; padding: 14px 25px;
    border-bottom: 1px solid #f0f0f0;
}
.mobile-nav-btns {
    display: flex; gap: 12px; margin-top: 24px; flex-wrap: wrap;
}

/* ══════════════════════════════════════════════
   GOOGLE FONTS
══════════════════════════════════════════════ */
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,700;1,400;1,500;1,600;1,700&display=swap');

/* Mobile Dropdown */
.mobile-dropdown { width: 100%; }
.mobile-dropdown > a { display: block; padding: 12px; text-decoration: none; color: #333; }
.mobile-dropdown-menu { display: none; flex-direction: column; padding-left: 10px; }
.mobile-dropdown.active .mobile-dropdown-menu { display: flex; }
.mobile-dropdown-menu a { padding: 10px 12px; text-decoration: none; color: #555; font-size: 14px; }
.mobile-dropdown-menu a:hover { background: #f5f5f5; }

/* ══════════════════════════════════════════════
   NAVBAR
══════════════════════════════════════════════ */
/*nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px var(--pad-xl);
    position: relative;
    z-index: 10;
}*/

/* nav {
	background: radial-gradient(ellipse 60vw 55vh at 0% 10%, rgba(230, 180, 255, 0.38) 0%, transparent 55%), radial-gradient(ellipse 55vw 45vh at 100% 12%, rgba(78, 205, 196, 0.18) 0%, transparent 60%), #fff;

    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px var(--pad-xl);
    position: sticky;   /* ← change */
    top: 0;             /* ← add */
    z-index: 100;       /* ← increase */
    /*background: rgba(255,255,255,0.92);   */
    backdrop-filter: blur(12px);          /* ← add */
    -webkit-backdrop-filter: blur(12px);  /* ← add */
    /*border-bottom: 1px solid rgba(0,0,0,0.06); */ /* ← add */
} */

/* .nav-item { position: relative; list-style: none; }

.dropdown-menu {
    position: absolute;
    top: 100%; left: 0;
    min-width: 200px;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    display: none;
    padding: 5px 0;
    z-index: 1000;
}
.dropdown-menu li  { list-style: none; }
.dropdown-menu a   { display: block; padding: 10px 15px; color: #333; text-decoration: none; transition: .2s; }
.dropdown-menu a:hover { background: #f5f5f5; } */

/* @media (min-width: 768px) {
    .dropdown:hover .dropdown-menu { display: block; }
}
@media (max-width: 767px) {
    .dropdown-menu { position: static; box-shadow: none; }
    .dropdown.active .dropdown-menu { display: block; }
} */

/* LOGO */
.logo { line-height: 1; }
.logo-top {
    font-size: clamp(14px, 1.8vw, 25px);
    font-weight: 800;
    color: var(--teal-dark);
    display: flex; align-items: center; gap: 6px;
    margin-bottom: -6px;
}
.logo-dot {
    width: clamp(8px, 1.2vw, 15px);
    height: clamp(8px, 1.2vw, 15px);
    border-radius: 50%;
    background: #f8af3a;
    display: inline-block; flex-shrink: 0;
}
.logo-bottom {
    font-size: clamp(28px, 4.5vw, 55px);
    font-weight: 900;
    color: var(--teal-dark);
    letter-spacing: -1px; line-height: 1;
}

/* NAV LINKS */
/* .nav-links { display: flex; gap: clamp(16px, 2.5vw, 36px); list-style: none; }
.nav-links a {
	 font-family: 'DM Sans', sans-serif !important;  
    font-size: clamp(12px, 1.1vw, 15px);
    font-weight: 500; color: #9b9696;
    transition: color .2s;
} */
/* .nav-links a:hover { color: var(--black); }
.nav-links a.active { color: var(--teal-dark); font-weight: 600; } */

/* NAV BUTTONS */
/* .nav-actions { display: flex; gap: 14px; align-items: center; }
.btn-login {
    padding: 8px clamp(16px, 2vw, 35px);
    border-radius: 50px;
    border: 1.5px solid #ddd;
    background: white;
    font-size: clamp(12px, 1vw, 14px);
    font-weight: 600; color: var(--black);
    cursor: pointer; transition: border-color .2s;
}
.btn-login:hover { border-color: var(--teal); }
.btn-getstarted {
    padding: 8px clamp(16px, 2vw, 35px);
    border-radius: 50px;
    background: var(--teal-dark); color: white;
    font-size: clamp(12px, 1vw, 14px);
    font-weight: 600; border: none; cursor: pointer;
    transition: background .2s, transform .15s;
}
.btn-getstarted:hover { background: var(--teal); transform: translateY(-1px); } */

/* HAMBURGER */
/* .hamburger {
    display: none;
    flex-direction: column; gap: 5px;
    cursor: pointer; padding: 4px;
    background: none; border: none;
}
.hamburger span {
    display: block; width: 24px; height: 2.5px;
    background: var(--black); border-radius: 2px; transition: .3s;
}  */

    /* ══════════════════════════════════════════════
   NAVBAR — Fixed Spacing & No Wrap
══════════════════════════════════════════════ */
nav {
    background: radial-gradient(ellipse 60vw 55vh at 0% 10%, rgba(230, 180, 255, 0.38) 0%, transparent 55%), 
                radial-gradient(ellipse 55vw 45vh at 100% 12%, rgba(78, 205, 196, 0.18) 0%, transparent 60%), 
                #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px clamp(20px, 4vw, 60px);
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

.nav-item { position: relative; list-style: none; }

.dropdown-menu {
    position: absolute;
    top: 100%; left: 0;
    min-width: 220px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    display: none;
    padding: 6px 0;
    z-index: 1000;
    border: 1px solid #f0f0f0;
}
.dropdown-menu li  { list-style: none; }
.dropdown-menu a   { display: block; padding: 10px 16px; color: #333; text-decoration: none; transition: .2s; font-size: 13px; }
.dropdown-menu a:hover { background: #f8fbfb; color: #035c59; }

@media (min-width: 768px) {
    .dropdown:hover .dropdown-menu { display: block; }
}
@media (max-width: 767px) {
    .dropdown-menu { position: static; box-shadow: none; }
    .dropdown.active .dropdown-menu { display: block; }
}


/* NAV LINKS — FIXED */
.nav-links { 
    display: flex; 
    gap: clamp(10px, 1.8vw, 28px); 
    list-style: none; 
    align-items: center;
    flex: 1;
    justify-content: center;
    margin: 0 20px;
}
.nav-links li { white-space: nowrap; }
.nav-links a {
    font-family: 'DM Sans', sans-serif !important;  
    font-size: clamp(11px, 1vw, 14px);
    font-weight: 500; 
    color: #9b9696;
    transition: color .2s;
    white-space: nowrap;
    display: block;
    padding: 4px 0;
}
.nav-links a:hover { color: var(--black); }
.nav-links a.active { color: var(--teal-dark); font-weight: 600; }

/* NAV BUTTONS — FIXED */
.nav-actions { 
    display: flex; 
    gap: 10px; 
    align-items: center; 
    flex-shrink: 0;
}
.btn-login {
    padding: 7px clamp(12px, 1.5vw, 20px);
    border-radius: 50px;
    border: 1.5px solid #ddd;
    background: white;
    font-size: clamp(11px, 0.9vw, 13px);
    font-weight: 600; 
    color: var(--black);
    cursor: pointer; 
    transition: border-color .2s;
    white-space: nowrap;
}
.btn-login:hover { border-color: var(--teal); }
.btn-getstarted {
    padding: 8px clamp(12px, 1.5vw, 22px);
    border-radius: 50px;
    background: var(--teal-dark); 
    color: white;
    font-size: clamp(11px, 0.9vw, 13px);
    font-weight: 600; 
    border: none; 
    cursor: pointer;
    transition: background .2s, transform .15s;
    white-space: nowrap;
    line-height: 1.3;
    text-align: center;
}
.btn-getstarted:hover { background: var(--teal); transform: translateY(-1px); }

/* Custom btn (Dashboard) */
.custom-btn {
    background-color: #13b9dd;
    color: white;
    padding: 7px 16px;
    border: none;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    white-space: nowrap;
    display: inline-block;
    text-decoration: none;
}
.custom-btn:hover {
    background-color: #6ac5ca;
}

/* HAMBURGER */
.hamburger {
    display: none;
    flex-direction: column; 
    gap: 5px;
    cursor: pointer; 
    padding: 4px;
    background: none; 
    border: none;
    flex-shrink: 0;
}
.hamburger span {
    display: block; 
    width: 24px; 
    height: 2.5px;
    background: var(--black); 
    border-radius: 2px; 
    transition: .3s;
}

/* ══════════════════════════════════════════════
   HERO SECTION
══════════════════════════════════════════════ */
.hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: clamp(24px, 4vw, 60px);
    padding: clamp(32px, 5vh, 60px) var(--pad-xl);
    min-height: calc(100vh - 90px);
}

.hero-left { width: 104%; }

.hero-h1 {
    font-size: clamp(32px, 4.8vw, 70px);
    font-weight: 800; 
	font-family: 'Inter', sans-serif;
    line-height: 1.1;
    color: var(--black);
    margin-bottom: clamp(16px, 2.5vh, 28px);
}
.it-purple {
   /* font-family: 'Playfair Display', serif;
    font-style: italic; font-weight: 600; */
	 font: italic 500 72px 'Newsreader', serif;
    color: var(--purple);
}

.hero-p {
    font-size: clamp(14px, 1.3vw, 19px);
    line-height: 1.75;
    color: var(--gray);
    max-width: 460px;
    margin-bottom: clamp(24px, 3.5vh, 38px);
}

.hero-btns { display: flex; gap: 14px; flex-wrap: wrap; }
.btn-teal {
    padding: clamp(10px,1.2vh,14px) clamp(20px,2vw,30px);
    border-radius: 50px;
    background: var(--teal); color: white;
    font-size: clamp(13px, 1.1vw, 15px); font-weight: 500;
    border: none; cursor: pointer;
    transition: background .2s, transform .15s; display: inline-block;
}
.btn-teal:hover { background: var(--teal-dark); transform: translateY(-2px); }
.btn-lavender {
    padding: clamp(10px,1.2vh,14px) clamp(20px,2vw,30px);
    border-radius: 50px;
    background: var(--purple); color: white;
    font-size: clamp(13px, 1.1vw, 15px); font-weight: 500;
    border: none; cursor: pointer;
    transition: background .2s, transform .15s; display: inline-block;
}
.btn-lavender:hover { background: #b896c4; transform: translateY(-2px); }

.hero-right { display: flex; align-items: center; justify-content: flex-end; }
.hero-card {
    width: 100%;
    max-width: min(520px, 48vw);
    aspect-ratio: 1 / 1;
    border-radius: clamp(20px, 3vw, 36px);
    overflow: hidden;
}
.hero-card img {
    width: 100%; height: 100%;
    object-fit: contain;
    object-position: center bottom;
}

/* ══════════════════════════════════════════════
   STATS SECTION
══════════════════════════════════════════════ */
.stats-section {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: clamp(20px, 3vw, 40px);
    padding: clamp(40px, 6vh, 64px) var(--pad-xl);
    background:
        radial-gradient(ellipse 500px 280px at 80% 60%, rgba(78,205,196,0.10) 0%, transparent 70%),
        radial-gradient(ellipse 400px 260px at 10% 50%, rgba(195,170,235,0.12) 0%, transparent 70%),
        white;
}
.stat-num {
    font-size: clamp(30px, 4vw, 54px);
    font-weight: 700;
    color: var(--teal);
    line-height: 1;
}
.stat-lbl {
    font-size: clamp(12px, 1.1vw, 15px);
    color: var(--gray);
    margin-top: 8px;
    line-height: 1.45;
}

/* ══════════════════════════════════════════════
   TOOLS SECTION
══════════════════════════════════════════════ */
.tools-section {
    padding: clamp(50px, 8vh, 80px) clamp(var(--pad-sm), 6vw, var(--pad-lg));
    background:
        radial-gradient(ellipse 600px 400px at 2%  70%, rgba(195,170,235,0.20) 0%, transparent 65%),
        radial-gradient(ellipse 500px 320px at 98% 25%, rgba(78,205,196,0.12)  0%, transparent 65%),
        white;
}
.tools-header { text-align: center; margin-bottom: clamp(32px, 5vh, 56px); }
.tools-h2 {
    font-size: clamp(26px, 4vw, 58px);
    font-weight: 500; color: var(--black);
    line-height: 1.2; margin-bottom: 12px;
}
.it-teal {
    font-family: 'Newsreader', serif;
    font-style: italic; font-weight: 500; color: var(--purple);
}
.it-tealad {
    font-family: 'Newsreader', serif;
    font-style: italic; font-weight: 500; color: var(--teal);
}
.it-purple2 {
    font-family: 'Newsreader', serif;
    font-style: italic; font-weight: 500; color: var(--purple);
    font-size: 1.08em;
}
.tools-sub {
    font-size: clamp(14px, 1.5vw, 22px);
    color: var(--gray);
    line-height: 1.6;
}

.tools-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: clamp(14px, 2vw, 22px);
    max-width: 1100px;
    margin: 0 auto;
}

.tool-card {
    border-radius: clamp(16px, 2vw, 26px);
    overflow: hidden;
    display: flex;
    align-items: stretch;
    transition: transform .25s, box-shadow .25s;
}
.tool-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,.10); }
.tool-card.c-purple { background: #fbf2ff; }
.tool-card.c-teal   { background: #e3feff; }

/* .tool-thumb {
    width: clamp(140px, 22vw, 255px);
    min-width: clamp(140px, 22vw, 255px);
    flex-shrink: 0;
    overflow: hidden;
    display: flex; align-items: center; justify-content: center;
} */
.tool-thumb.t-purple { background: #d8b4fe; }
.tool-thumb.t-teal   { background: var(--teal-dark); }
.tool-thumb img {
    width: 100%; height: 100%;
    object-fit: cover;
	padding: 12px;
    object-position: center;
    display: block;
}

.tool-body {
    padding: clamp(16px, 2.5vw, 26px) clamp(16px, 2vw, 24px);
    flex: 1;
    display: flex; flex-direction: column; justify-content: center;
}
.tool-title {
    font-family: 'Newsreader', serif;
    font-style: italic; font-weight: 700;
    font-size: clamp(16px, 2.2vw, 30px);
    line-height: 1.25;
}
.tool-title.col-purple { color: var(--purple); }
.tool-title.col-teal   { color: var(--teal); }
.tool-desc {
    font-size: clamp(12px, 1.1vw, 14.5px);
    color: var(--gray); line-height: 1.6;
    margin-bottom: clamp(14px, 2vh, 22px);
}
.btn-sm {
    display: inline-block;
    padding: clamp(8px,1vh,10px) clamp(18px,2vw,26px);
    border-radius: 50px;
    font-size: clamp(11px, 1vw, 13px); font-weight: 600;
    color: white; border: none; cursor: pointer;
    transition: opacity .2s, transform .15s;
    width: fit-content;
}
.btn-sm:hover { opacity: .85; transform: translateY(-1px); }
.btn-sm.p { background: var(--purple); }
.btn-sm.t { background: var(--teal); }

/* ══════════════════════════════════════════════
   VISION SECTION
══════════════════════════════════════════════ */
.vision-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    gap: clamp(24px, 5vw, 80px);
    padding: clamp(48px, 8vh, 80px) var(--pad-xl);
    background: linear-gradient(
        to right,
        #e2d1ea 0%, #fdfcfd 18%, #e9f8f7 60%, #cdeae9 85%, #fefefe 100%
    );
}
.vision-img {
    width: 100%;
    max-width: min(420px, 42vw);
    aspect-ratio: 1;
    overflow: hidden;
    border-radius: clamp(20px, 3vw, 36px);
    display: flex; align-items: center; justify-content: center;
}
.vision-img img { width: 100%; height: 100%; object-fit: contain; }
.vision-text h2 {
    font-size: clamp(32px, 5.5vw, 81px);
    font-weight: 800; line-height: 1.08;
    margin-bottom: clamp(14px, 2vh, 22px);
}
.vision-text p {
    font-size: clamp(14px, 1.3vw, 18px);
    line-height: 1.75; color: var(--gray);
    margin-bottom: clamp(20px, 3vh, 30px);
    max-width: 490px;
}

/* ══════════════════════════════════════════════
   SAFETY & ETHICS
══════════════════════════════════════════════ */
.safety-section {
    padding: clamp(48px, 8vh, 80px) clamp(var(--pad-sm), 6vw, var(--pad-lg));
    text-align: center;
    background:
        radial-gradient(ellipse 500px 280px at 95% 10%, rgba(78,205,196,0.10)  0%, transparent 65%),
        radial-gradient(ellipse 400px 280px at 5%  85%, rgba(195,170,235,0.14) 0%, transparent 65%),
        white;
}
.safety-h2 { font-size: clamp(30px, 5vw, 72px); font-weight: 800; margin-bottom: 10px; }
.safety-sub {
    font-size: clamp(17px, 2.5vw, 28px); 
    margin-bottom: clamp(28px, 4vh, 44px);
}
.ethics-list {
    display: flex; flex-direction: column;
    gap: clamp(10px, 1.5vh, 14px);
    max-width: min(740px, 90vw);
    margin: 0 auto;
}
.ethics-pill {
    background: #f3eeff;
    border-radius: 15px;
    padding: clamp(32px, 2.5vh, 30px) clamp(20px, 3vw, 44px);
    font-size: clamp(13px, 1.2vw, 17px);
    font-weight: 500; color: var(--black);
	z-index: 1;
    transition: transform .2s, background .2s;
}
.ethics-pill:hover { transform: scale(1.015); background: #ebe0ff; }

/* ══════════════════════════════════════════════
   CTA SECTION
══════════════════════════════════════════════ */
.cta-section {
    padding: clamp(60px, 10vh, 110px) clamp(var(--pad-sm), 6vw, var(--pad-lg));
    text-align: center;
    background: linear-gradient(
        to right,
        #e2d1ea 0%, #fefdfe 25%, #e9f8f7 60%, #cdeae9 85%, #fefefe 100%
    );
}
.cta-h2 {
    font-size: clamp(32px, 6vw, 82px);
    font-weight: 400; line-height: 1.1;
    margin-bottom: clamp(28px, 4vh, 44px);
}

/* ══════════════════════════════════════════════
   FOOTER
══════════════════════════════════════════════ */
/*footer {
    background: #035c59;
    padding: clamp(44px, 7vh, 80px) var(--pad-xl);
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 40px;
    align-items: start;
}*/
.f-logo-top {
    font-size: clamp(16px, 2vw, 29px);
    font-weight: 900; color: white;
    display: flex; align-items: center; gap: 6px;
    line-height: 1; margin-bottom: -4px;
}
.f-dot { width: 8px; height: 8px; border-radius: 50%; background: white; display: inline-block; flex-shrink: 0; }
.f-logo-name {
    font-size: clamp(36px, 5vw, 60px);
    font-weight: 900; color: white;
    letter-spacing: -0.5px; line-height: 1;
    margin-bottom: clamp(18px, 3vh, 35px);
}
.f-tagline  { font-size: clamp(14px, 1.5vw, 24px); color: white; line-height: 1.65; font-weight: 100; margin-bottom: 18px; }
.f-follow   { font-size: clamp(14px, 1.3vw, 20px); font-weight: 200; color: white; margin-bottom: clamp(10px, 1.5vh, 20px); }
.f-socials  { display: flex; flex-direction: column; gap: 7px; }
.f-socials a { font-size: clamp(13px, 1vw, 15px); color: rgba(255,255,255,.85); transition: color .2s; }
.f-socials a:hover { color: white; }
.f-nav { display: flex; flex-direction: column; gap: clamp(16px, 2.5vh, 30px); text-align: right; }
.f-nav a { font-size: clamp(13px, 1.1vw, 15px); color: rgba(255,255,255,.85); font-weight: 300; transition: color .2s; }
.f-nav a:hover { color: white; }

/* ══════════════════════════════════════════════
   SCROLL REVEAL
══════════════════════════════════════════════ */
.reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity .65s ease, transform .65s ease;
}
.reveal.vis { opacity: 1; transform: none; }

@keyframes fadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: none; }
}
.a1 { animation: fadeUp .7s .08s both; }
.a2 { animation: fadeUp .7s .22s both; }
.a3 { animation: fadeUp .7s .36s both; }
.a4 { animation: fadeUp .7s .50s both; }

/* ══════════════════════════════════════════════
   MEGA DROPDOWN STYLES
══════════════════════════════════════════════ */
.service-mega-dropdown {
    position: relative !important;
}

.service-mega-dropdown .service-mega-menu {
    position: absolute;
    left: 50%;
    transform: translateX(-50%);
    min-width: 600px;
    border: none;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0,0,0,0.13), 0 4px 16px rgba(0,0,0,0.07);
    padding: 0 !important;
    margin-top: 0px;
    top: 100%; 
    animation: megaDrop 0.22s cubic-bezier(.34,1.4,.64,1) both;
}

@keyframes megaDrop {
    from { opacity: 0; transform: translateX(-50%) translateY(-10px); }
    to   { opacity: 1; transform: translateX(-50%) translateY(0); }
}

.mega-inner {
    background: #fff;
    padding: 22px 24px 20px;
}

.mega-header {
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 12px;
}

.mega-tagline {
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #94a3b8;
}

.service-mega-dropdown .dropdown-menu {
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transform: translateX(-50%) translateY(10px);
    transition: 0.2s ease;
}

.service-mega-dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateX(-50%) translateY(0);
}

.mega-title {
    font-size: 0.85rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.mega-tiles {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}

.mega-tile {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    border-radius: 12px;
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    text-decoration: none !important;
    color: inherit;
    transition: all 0.22s cubic-bezier(.34,1.4,.64,1);
    position: relative;
    overflow: hidden;
}

.mega-tile::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, var(--clr, #2563eb) 0%, var(--clr2, #3b82f6) 100%);
    opacity: 0;
    transition: opacity 0.22s ease;
    border-radius: 11px;
}

.mega-tile:hover {
    border-color: transparent;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

.mega-tile:hover::before { opacity: 1; }

.mega-tile:hover .tile-icon-wrap,
.mega-tile:hover .tile-name,
.mega-tile:hover .tile-desc,
.mega-tile:hover .tile-arrow {
    color: #fff;
}

.mega-tile:hover .tile-icon-wrap {
    background: rgba(255,255,255,0.2);
    border-color: rgba(255,255,255,0.3);
}

.tile-icon-wrap {
    width: 44px;
    height: 44px;
    border-radius: 10px;
    background: color-mix(in srgb, var(--clr) 10%, white);
    border: 1.5px solid color-mix(in srgb, var(--clr) 20%, white);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    position: relative;
    z-index: 1;
    transition: all 0.22s ease;
}

.tile-icon-wrap svg {
    width: 20px;
    height: 20px;
    stroke: var(--clr);
    transition: stroke 0.22s ease;
}

.mega-tile:hover .tile-icon-wrap svg {
    stroke: #fff;
}

.tile-body {
    display: flex;
    flex-direction: column;
    gap: 2px;
    flex: 1;
    position: relative;
    z-index: 1;
}

.tile-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: #1e293b;
    transition: color 0.2s;
    line-height: 1.2;
}

.tile-desc {
    font-size: 0.73rem;
    color: #64748b;
    transition: color 0.2s;
    line-height: 1.3;
}

.tile-arrow {
    font-size: 1rem;
    color: #cbd5e1;
    position: relative;
    z-index: 1;
    transition: color 0.2s, transform 0.2s;
    flex-shrink: 0;
}

.mega-tile:hover .tile-arrow {
    transform: translateX(3px);
}

/* ══════════════════════════════════════════════
   RESPONSIVE BREAKPOINTS
══════════════════════════════════════════════ */
@media (max-width: 1200px) { :root { --pad-xl: 80px; } }

/* @media (max-width: 1024px) {
    :root { --pad-xl: 48px; }
    nav { flex-wrap: nowrap; }
    .nav-links { gap: 18px; }
    .nav-links a { font-size: 13px; }
    .hero { min-height: auto; padding-top: 40px; padding-bottom: 40px; }
    .hero-card { max-width: 46vw; }
    .stats-section { padding-top: 48px; padding-bottom: 48px; }
    .tool-card { min-height: 0; }
    .tool-thumb { width: clamp(130px, 20vw, 220px); min-width: clamp(130px, 20vw, 220px); }
    .vision-img { max-width: 40vw; }
    footer { grid-template-columns: 1fr auto; }
} */
    @media (max-width: 1024px) {
    :root { --pad-xl: 48px; }
    nav { padding: 12px 24px; }
    .nav-links { gap: 14px; margin: 0 12px; }
    .nav-links a { font-size: 12px; }
    .btn-login, .btn-getstarted, .custom-btn { padding: 6px 14px; font-size: 12px; }
    .logo-bottom { font-size: 32px; }
    .hero { min-height: auto; padding-top: 40px; padding-bottom: 40px; }
    .hero-card { max-width: 46vw; }
    .stats-section { padding-top: 48px; padding-bottom: 48px; }
    .tool-card { min-height: 0; }
    .tool-thumb { width: clamp(130px, 20vw, 220px); min-width: clamp(130px, 20vw, 220px); }
    .vision-img { max-width: 40vw; }
    footer { grid-template-columns: 1fr auto; }
}

/* @media (max-width: 900px) {
    :root { --pad-xl: 36px; }
    .nav-links { gap: 14px; }
    .nav-links a { font-size: 12px; }
    .btn-login, .btn-getstarted { padding: 7px 18px; font-size: 12px; }
    .hero { gap: 20px; }
    .hero-card { max-width: 44vw; }
    .stats-section { grid-template-columns: repeat(4,1fr); gap: 16px; }
    .tool-thumb { width: clamp(120px, 18vw, 200px); min-width: clamp(120px, 18vw, 200px); }
    .tool-title { font-size: clamp(15px, 2vw, 22px); }
    .tool-desc  { font-size: 12px; }
    .vision-section { gap: 28px; }
    .vision-img { max-width: 38vw; }
} */

    @media (max-width: 900px) {
    :root { --pad-xl: 36px; }
    .nav-links { gap: 10px; margin: 0 8px; }
    .nav-links a { font-size: 11px; }
    .btn-login, .btn-getstarted { padding: 6px 12px; font-size: 11px; }
    .custom-btn { padding: 6px 12px; font-size: 11px; }
    .hero { gap: 20px; }
    .hero-card { max-width: 44vw; }
    .stats-section { grid-template-columns: repeat(4,1fr); gap: 16px; }
    .tool-thumb { width: clamp(120px, 18vw, 200px); min-width: clamp(120px, 18vw, 200px); }
    .tool-title { font-size: clamp(15px, 2vw, 22px); }
    .tool-desc  { font-size: 12px; }
    .vision-section { gap: 28px; }
    .vision-img { max-width: 38vw; }
}

@media (max-width: 768px) {
    :root { --pad-xl: 20px; }
    .nav-links, .nav-actions { display: none !important; }
    .hamburger { display: flex; }
    nav { padding: 14px 20px; }
    .hero { grid-template-columns: 1fr; padding: 24px 20px 40px; min-height: auto; gap: 24px; }
    .hero-right { order: -1; justify-content: center; }
    .hero-card  { max-width: min(340px, 85vw); aspect-ratio: 1 / 1; border-radius: 24px; margin: 0 auto; }
    .hero-left  { text-align: center; }
    .hero-h1    { font-size: clamp(28px, 7vw, 44px); text-align: center; }
    .hero-p     { font-size: 15px; max-width: 100%; margin-left: auto; margin-right: auto; }
    .hero-btns  { gap: 10px; justify-content: center; }
    .btn-teal, .btn-lavender { padding: 12px 22px; font-size: 14px; flex: 1; text-align: center; min-width: 0; }
    .stats-section { grid-template-columns: repeat(2, 1fr); gap: 24px 60px; padding: 36px 180px; }
    .stat-num { font-size: clamp(28px, 7vw, 42px); }
    .stat-lbl  { font-size: 13px; }
    .tools-section { padding: 44px 20px; }
    .tools-h2  { font-size: clamp(24px, 6vw, 36px); }
    .tools-sub { font-size: 15px; }
    .tools-grid { grid-template-columns: 1fr; gap: 16px; }
    .tool-card  { flex-direction: column; border-radius: 20px; }
    .tool-thumb { width: 100%; min-width: 100%; }
    .tool-thumb img { object-fit: cover; height: 100% !important; }
    .tool-body  { padding: 20px; }
    .tool-title { font-size: clamp(18px, 5vw, 24px); text-align: center; }
    .tool-desc  { font-size: 13px; text-align: center; }
    .btn-sm { margin: 0 auto; }
    .vision-section { grid-template-columns: 1fr; padding: 44px 20px; gap: 28px; }
    .vision-img { max-width: min(320px, 80vw); aspect-ratio: 1; margin: 0 auto; border-radius: 24px; }
    .vision-text { text-align: center; }
    .vision-text h2 { font-size: clamp(32px, 8vw, 52px); text-align: center; }
    .vision-text p  { font-size: 15px; max-width: 100%; margin-left: auto; margin-right: auto; }
    .safety-section { padding: 44px 20px; }
    .safety-h2  { font-size: clamp(24px, 6vw, 38px); }
    .safety-sub { font-size: 15px; margin-bottom: 24px; }
    .ethics-pill { padding: 16px 20px; font-size: 14px; border-radius: 12px; }
    .cta-section { padding: 56px 20px; }
    .cta-h2 { font-size: clamp(28px, 7.5vw, 48px); margin-bottom: 28px; }
    footer { grid-template-columns: 1fr; padding: 44px 20px; gap: 32px; text-align: center; }
    .f-logo-top  { justify-content: center; }
    .f-logo-name { font-size: clamp(32px, 9vw, 48px); margin-bottom: 16px; }
    .f-tagline   { font-size: 15px; }
    .f-follow    { font-size: 14px; }
    .f-socials { flex-direction: row; flex-wrap: wrap; justify-content: center; gap: 15px; }
    .f-nav { flex-direction: row; flex-wrap: wrap; gap: 12px 20px; justify-content: center; text-align: center; }
    .f-nav a { font-size: 14px; }
    
    /* Mega menu mobile */
    .service-mega-dropdown .service-mega-menu {
        min-width: calc(100vw - 32px);
        left: 16px;
        transform: none;
        display: none !important;
        position: relative !important;
        margin-top: 10px;
    }
    .service-mega-dropdown.open .service-mega-menu {
        display: block !important;
    }
    .mega-tiles {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 540px) {
    .hero-h1 { font-size: clamp(24px, 7vw, 34px); }
    .hero-btns { flex-direction: column; width: 100%; max-width: 280px; margin: 0 auto; }
    .btn-teal, .btn-lavender { width: 100%; justify-content: center; }
    .stats-section { gap: 20px 50px; padding: 30px 125px; }
    .stat-num { font-size: 26px; }
    .stat-lbl { font-size: 12px; }
    .tools-section { padding: 36px 16px; }
    .tool-title { font-size: clamp(18px, 5vw, 24px); }
    .vision-section { padding: 36px 16px; }
    .vision-img { max-width: min(280px, 85vw); }
    .vision-text h2 { font-size: clamp(28px, 8vw, 42px); }
    .safety-section { padding: 36px 16px; }
    .safety-h2 { font-size: clamp(22px, 6.5vw, 32px); }
    .ethics-pill { font-size: 13px; padding: 14px 16px; }
    .cta-section { padding: 44px 16px; }
    .cta-h2 { font-size: clamp(24px, 7.5vw, 38px); }
    footer { padding: 36px 16px; }
    .f-logo-name { font-size: clamp(28px, 9vw, 40px); }
}

@media (max-width: 380px) {
    nav { padding: 12px 14px; }
    .hero { padding: 20px 14px 32px; }
    .hero-h1 { font-size: 22px; }
    .hero-p  { font-size: 13px; }
    .hero-card { max-width: 82vw; }
    .stats-section { padding: 24px 85px; gap: 16px 20px; }
    .stat-num { font-size: 22px; }
    .tools-section { padding: 28px 14px; }
    .tools-h2  { font-size: 22px; }
    .tool-title { font-size: 16px; }
    .vision-section { padding: 28px 14px; }
    .vision-text h2 { font-size: 26px; }
    .safety-section { padding: 28px 14px; }
    .cta-section    { padding: 36px 14px; }
    .cta-h2         { font-size: 22px; }
    footer { padding: 28px 14px; }
    .f-logo-name { font-size: 28px; }
}

.bg-wave { 
    position: absolute;
    top: 80px;
    left: 0;
    width: 100%;
    height: 320px;
    z-index: 0; 
    pointer-events: none;
}

.bg-wavead { 
    position: absolute; 
    top: 42px;
    left: 0;
    width: 100%;
    height: 590px;
    z-index: 0; 
    pointer-events: none;
}

.tools-section,
.safety-section {
    position: relative;
    overflow: hidden;
}

.tools-header,
.tools-grid {
    position: relative;
    z-index: 1;
}
</style>

<!--new footer -->

<!-- 
==============================================
FOOTER CSS FIX — metadata.blade.php mein
poora footer <style> block replace karo
==============================================
-->
<style>
/* ══════════════════════════════════════════
   WELL MINDLY – FOOTER
══════════════════════════════════════════ */

.wm-footer {
    background: white !important;
    font-family: 'DM Sans', sans-serif;
    padding: 0 !important;   /*  MAIN FIX: purana 123px padding kill */
    margin: 0 !important;
    width: 100%;
    box-sizing: border-box;
}

/* Gradient top bar */
.wm-footer::before {
    content: '';
    display: block;
    height: 4px;
    background: linear-gradient(90deg, #035c59 0%, #13b9dd 55%, #f5a623 100%);
    width: 100%;
}

/* ── Desktop 3-col grid ── */
.wm-footer-inner {
    max-width: 1320px;
    margin: 0 auto;
    padding: 60px 60px 52px;
    display: grid;
    grid-template-columns: 1.7fr 2fr 1.5fr;
    gap: 80px;
    align-items: start;
    box-sizing: border-box;
    width: 100%;
}

/* ── Logo ── */
.wm-f-logo {
    display: inline-block;
    text-decoration: none;
    margin-bottom: 16px;
    line-height: 1;
}
.wm-f-logo-top {
    font-size: 2rem;
    font-weight: 800;
    color: #035c59;
    display: flex;
    align-items: center;
}
.wm-f-logo-dot {
    display: inline-block;
    width: 11px;
    height: 11px;
    background: #f5a623;
    border-radius: 50%;
    margin: 1px 0px -7px 0px;
    flex-shrink: 0;
}
.wm-f-logo-mindly {
    font-size: 3.1rem;
    font-weight: 900;
    color: #035c59;
    margin-top: -5px;
    line-height: 1;
}
.wm-f-desc {
    font-size: 0.80rem;
		font-family: 'Inter', sans-serif;
    color: #748397;
    line-height: 1.75;
    max-width: 260px;
    margin: 0 0 16px 0;
}

/* ── Social circles ── */
.wm-f-brand-socials {
    display: none; /* desktop pe hide */
    gap: 10px;
    margin-top: 16px;
    flex-wrap: wrap;
}
.wm-f-social-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 1.5px solid #d0e8e8;
    background: #f4fafa;
    color: #035c59;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    flex-shrink: 0;
    transition: background 0.2s;
}
.wm-f-social-circle:hover { background: #e0f5f5; }

/* ── Nav + Support wrapper ── */
.wm-f-cols-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
}

/* ── Column heading ── */
.wm-f-heading {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    /* color: #13b9dd; */
	color: #035c59;
    text-transform: uppercase;
    margin: 0 0 20px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ── Nav list ── */
.wm-f-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 13px;
}
.wm-f-list li a {
    text-decoration: none;
	font-family: 'Inter', sans-serif;
    font-size: 0.8rem;
   /* color: #3d6060;*/
    color: #748397;
    transition: color 0.2s;
}
.wm-f-list li a:hover { color: #13b9dd; }

/* ── Subscribe ── */
.wm-f-col-subscribe {}

.wm-f-sub-icon {
    width: 22px;
    height: 22px;
    background: #13b9dd;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.wm-f-subscribe-text {
    font-size: 0.80rem;
	font-family: 'Inter', sans-serif;
    color: #748397;
    line-height: 1.7;
    margin: 0 0 16px 0;
}
.wm-f-email-row {
    display: flex;
    align-items: stretch;
    background: #fff;
    border-radius: 25px;
    overflow: hidden;
    border: 1.5px solid #c8e0e0;
    width: 100%;
    max-width: 280px;
    box-sizing: border-box;
}
.wm-f-email-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 11px 14px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.85rem;
    color: #1a3a3a;
    background: transparent;
    min-width: 0;
}
.wm-f-email-input::placeholder { color: #b0c4c4; }
.wm-f-email-btn {
    background: #035c59;
    border: none;
    padding: 0 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border-radius: 0 8px 8px 0;
    transition: background 0.2s;
}
.wm-f-email-btn:hover { background: #13b9dd; }

/* ── Divider ── */
.wm-f-divider {
    width: calc(100% - 120px);
    max-width: 1200px;
    margin: 0 auto;
    height: 1px;
    background: #e0eaea;
}

/* ── Bottom bar ── */
.wm-f-bottom {
    max-width: 1320px;
    margin: 0 auto;
    padding: 16px 60px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    box-sizing: border-box;
    width: 100%;
}
.wm-f-copy {
    font-size: 0.83rem;
    color: #a8bfbf;
    margin: 0;
}
.wm-f-bottom-icons {
    display: flex;
    align-items: center;
    gap: 20px;
}
.wm-f-icon {
    color: #a8bfbf;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: color 0.2s;
}
.wm-f-icon:hover { color: #13b9dd; }


/* ══════════════════════════════════════════
   TABLET: 769px – 1024px
══════════════════════════════════════════ */
@media (max-width: 1024px) and (min-width: 769px) {

    .wm-footer-inner {
        grid-template-columns: 1fr 1fr;
        gap: 36px;
        padding: 44px 36px 40px;
        width: 100%;
        max-width: 100%;
    }
    .wm-f-brand {
        grid-column: span 2;
        text-align: center;
    }
    .wm-f-logo {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    .wm-f-logo-top { justify-content: center; }
    .wm-f-desc {
        max-width: 420px;
        margin: 0 auto;
        text-align: center;
    }
    .wm-f-brand-socials {
        display: flex;
        justify-content: center;
    }
    .wm-f-cols-row { text-align: center; }
    .wm-f-list { align-items: center; }
    .wm-f-heading { justify-content: center; }
    .wm-f-col-subscribe { text-align: center; }
    .wm-f-subscribe-text {
        max-width: 280px;
        margin: 0 auto 16px;
    }
    .wm-f-email-row {
        max-width: 300px;
        margin: 0 auto;
    }
    .wm-f-divider { width: calc(100% - 72px); }
    .wm-f-bottom { padding: 14px 36px 24px; }
}


/* ══════════════════════════════════════════
   MOBILE: up to 768px  — FULL WIDTH FIX
══════════════════════════════════════════ */
@media (max-width: 768px) {

    /* Root fix — no padding/margin anywhere */
    .wm-footer {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        overflow-x: hidden;
    }

    .wm-footer-inner {
        display: flex !important;
        flex-direction: column !important;
        gap: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box;
    }

    /* ── Brand ── */
    .wm-f-brand {
        width: 100%;
        box-sizing: border-box;
        text-align: center;
        padding: 28px 20px 22px;
        border-bottom: 1px solid #eef4f4;
    }
    .wm-f-logo {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 8px;
    }
    .wm-f-logo-top {
        font-size: 1.4rem;
        justify-content: center;
    }
    .wm-f-logo-mindly { font-size: 2.3rem; }
    .wm-f-desc {
        font-size: 13px;
        max-width: 100%;
        margin: 0 auto;
        text-align: center;
    }
    .wm-f-brand-socials {
        display: flex;
        justify-content: center;
    }

    /* ── Nav + Support row ── */
    .wm-f-cols-row {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 0 !important;
        width: 100%;
        box-sizing: border-box;
        border-bottom: 1px solid #eef4f4;
    }
    .wm-f-col {
        padding: 22px 16px;
        text-align: center;
        box-sizing: border-box;
    }
    .wm-f-col:first-child {
        border-right: 1px solid #eef4f4;
    }
    .wm-f-heading {
        font-size: 10px;
        color: #13b9dd;
        margin-bottom: 14px;
        justify-content: center;
    }
    .wm-f-list {
        align-items: center;
        gap: 10px;
    }
    .wm-f-list li a { font-size: 13px; }

    /* ── Subscribe ── */
    .wm-f-col-subscribe {
        width: 100%;
        box-sizing: border-box;
        padding: 22px 20px;
        background: #f5fbfb;
        border-bottom: 1px solid #eef4f4;
        text-align: center;
    }
    .wm-f-col-subscribe .wm-f-heading {
        justify-content: center;
        margin-bottom: 10px;
    }
    .wm-f-subscribe-text {
        font-size: 13px;
        text-align: center;
        max-width: 100%;
        margin: 0 auto 14px;
    }
    .wm-f-email-row {
        max-width: 100% !important;
        width: 100% !important;
        margin: 0 !important;
        box-sizing: border-box;
        border-radius: 10px;
    }
    .wm-f-email-input {
        padding: 12px 13px;
        font-size: 13px;
    }
    .wm-f-email-btn {
        padding: 0 16px;
        border-radius: 0 8px 8px 0;
        width: auto;
        min-height: unset;
    }

    /* ── Divider ── */
    .wm-f-divider {
        width: calc(100% - 40px) !important;
        max-width: 100%;
        margin: 0 20px !important;
    }

    /* ── Bottom bar ── */
    .wm-f-bottom {
        width: 100% !important;
        max-width: 100% !important;
        box-sizing: border-box;
        padding: 14px 20px 20px !important;
        flex-direction: row;
        justify-content: space-between;
        flex-wrap: nowrap;
        gap: 8px;
    }
    .wm-f-copy { font-size: 11px; }
    .wm-f-bottom-icons { gap: 16px; }
    .wm-f-icon svg { width: 18px; height: 18px; }
}


/* ══════════════════════════════════════════
   SMALL MOBILE: up to 400px
══════════════════════════════════════════ */
@media (max-width: 400px) {
    .wm-f-brand { padding: 22px 14px 18px; }
    .wm-f-logo-top { font-size: 1.2rem; }
    .wm-f-logo-mindly { font-size: 2rem; }
    .wm-f-desc { font-size: 12px; }
    .wm-f-col { padding: 18px 10px; }
    .wm-f-list li a { font-size: 12px; }
    .wm-f-col-subscribe { padding: 18px 14px 20px; }
    .wm-f-subscribe-text { font-size: 12px; }
    .wm-f-email-input { padding: 11px 10px; font-size: 12px; }
    .wm-f-bottom { padding: 12px 14px 18px !important; }
    .wm-f-copy { font-size: 10px; }
}
</style>
 