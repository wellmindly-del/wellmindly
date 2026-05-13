@extends('homenew.template.layout')



@section('title') {{ $therapist->therapist->first_name ?? 'Therapist' }} - Mindly @endsection




@section('metadata')

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">



<style>

:root {

    --ink:       #080f1a;

    --ink-soft:  #1a2535;

    --mist:      #f0f4f8;

    --white:     #ffffff;

    --teal:      #0abf9f;

    --teal-dark: #088c74;

    --teal-lt:   #d0faf3;

    --blue:      #3b72f0;

    --blue-lt:   #dce8ff;

    --gold:      #f0a500;

    --gold-lt:   #fff5d6;

    --rose:      #f04060;

    --slate:     #5a6a82;

    --border:    #e0e8f0;

    --radius:    20px;

    --radius-sm: 12px;

    --shadow:    0 4px 24px rgba(8,15,26,.08);

    --shadow-md: 0 8px 40px rgba(8,15,26,.12);

    --shadow-lg: 0 20px 64px rgba(8,15,26,.18);

}



*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }



body {

    font-family: 'DM Sans', sans-serif;

    background: var(--mist);

    color: var(--ink);

    -webkit-font-smoothing: antialiased;

}



/* ═══════════════════════════════

   HERO

═══════════════════════════════ */

.td-hero {

    position: relative;

    background: var(--ink);

    min-height: 460px;

    display: flex;

    align-items: flex-end;

    overflow: hidden;

}



.td-hero-bg {

    position: absolute;

    inset: 0;

    background:

        radial-gradient(ellipse 90% 70% at 75% 30%, rgba(10,191,159,.28) 0%, transparent 65%),

        radial-gradient(ellipse 60% 80% at 15% 90%, rgba(59,114,240,.22) 0%, transparent 65%),

        radial-gradient(ellipse 50% 50% at 50% 50%, rgba(240,165,0,.08) 0%, transparent 70%),

        linear-gradient(150deg, #080f1a 0%, #0e1e30 60%, #071520 100%);

}



.td-hero-grid {

    position: absolute;

    inset: 0;

    background-image:

        linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px),

        linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);

    background-size: 60px 60px;

    mask-image: linear-gradient(to bottom, transparent 0%, black 30%, black 70%, transparent 100%);

}



.td-hero-inner {

    position: relative;

    z-index: 2;

    width: 100%;

    max-width: 1160px;

    margin: 0 auto;

    padding: 70px 32px 0;

    display: flex;

    align-items: flex-end;

    gap: 44px;

}



.td-orb {

    position: absolute;

    border-radius: 50%;

    filter: blur(80px);

    pointer-events: none;

    z-index: 1;

}

.td-orb-1 { width: 320px; height: 320px; background: var(--teal);  opacity: .12; top: -80px; right: 80px; }

.td-orb-2 { width: 240px; height: 240px; background: var(--blue);  opacity: .12; bottom: 0;  left: 30px; }

.td-orb-3 { width: 160px; height: 160px; background: var(--gold);  opacity: .08; top: 40px;  left: 45%; }



.td-hero-wave {

    position: absolute;

    bottom: -1px; left: 0; right: 0;

    height: 80px;

    background: var(--mist);

    clip-path: ellipse(55% 100% at 50% 100%);

    z-index: 3;

}



.td-photo-wrap {

    flex-shrink: 0;

    position: relative;

    padding-bottom: 75px;

    z-index: 4;

    margin-bottom: 15px;

}



.td-photo-outer {

    width: 180px;

    height: 180px;

    border-radius: 50%;

    padding: 3px;

    background: linear-gradient(145deg, var(--teal), var(--blue) 50%, var(--teal));

    box-shadow: 0 0 0 6px rgba(10,191,159,.15), var(--shadow-lg);

    animation: haloSpin 6s linear infinite;

}



@keyframes haloSpin {

    from { background: linear-gradient(0deg,   var(--teal), var(--blue) 50%, var(--teal)); }

    to   { background: linear-gradient(360deg, var(--teal), var(--blue) 50%, var(--teal)); }

}



.td-photo {

    width: 100%;

    height: 100%;

    border-radius: 50%;

    object-fit: cover;

    border: 5px solid var(--ink);

    display: block;

}



.td-status-dot {

    position: absolute;

    bottom: 74px;

    right: 10px;

    width: 20px;

    height: 20px;

    border-radius: 50%;

    border: 3px solid var(--ink);

}

.td-status-dot.online  { background: #22c55e; box-shadow: 0 0 0 5px rgba(34,197,94,.2); animation: pulse-green 2s infinite; }

.td-status-dot.offline { background: #ef4444; box-shadow: 0 0 0 5px rgba(239,68,68,.2); }



@keyframes pulse-green {

    0%, 100% { box-shadow: 0 0 0 5px rgba(34,197,94,.2); }

    50%       { box-shadow: 0 0 0 10px rgba(34,197,94,.0); }

}



.td-hero-text {

    flex: 1;

    padding-bottom: 68px;

    color: var(--white);

    z-index: 4;

}



.td-back-btn {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    font-size: .82rem;

    color: rgba(255,255,255,.45);

    text-decoration: none;

    margin-bottom: 20px;

    transition: color .2s, gap .2s;

    letter-spacing: .04em;

    font-weight: 500;

}

.td-back-btn:hover { color: rgba(255,255,255,.85); gap: 10px; }



.td-verified-chip {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    background: rgba(10,191,159,.15);

    border: 1px solid rgba(10,191,159,.3);

    color: #5ef0d8;

    padding: 4px 14px;

    border-radius: 30px;

    font-size: .74rem;

    font-weight: 700;

    letter-spacing: .06em;

    text-transform: uppercase;

    margin-bottom: 14px;

}



.td-hero-name {

    font-family: 'Playfair Display', serif;

    font-size: clamp(2rem, 4.5vw, 3.2rem);

    font-weight: 700;

    line-height: 1.08;

    margin-bottom: 12px;

    letter-spacing: -.02em;

    background: linear-gradient(135deg, #ffffff 0%, rgba(255,255,255,.75) 100%);

    -webkit-background-clip: text;

    -webkit-text-fill-color: transparent;

    background-clip: text;

}



.td-hero-specialty {

    font-size: .95rem;

    color: rgba(255,255,255,.55);

    margin-bottom: 20px;

    display: flex;

    align-items: center;

    gap: 8px;

    font-weight: 400;

}

.td-hero-specialty i { color: var(--teal); }



.td-hero-tags {

    display: flex;

    flex-wrap: wrap;

    gap: 8px;

    margin-bottom: 22px;

}



.td-tag {

    padding: 5px 15px;

    border-radius: 30px;

    font-size: .78rem;

    font-weight: 600;

    letter-spacing: .03em;

    border: 1px solid;

    backdrop-filter: blur(8px);

    transition: transform .2s;

}

.td-tag:hover { transform: translateY(-2px); }

.td-tag.teal   { background: rgba(10,191,159,.15); border-color: rgba(10,191,159,.35); color: #5ef0d8; }

.td-tag.blue   { background: rgba(59,114,240,.15); border-color: rgba(59,114,240,.35); color: #93c5fd; }

.td-tag.gold   { background: rgba(240,165,0,.15);  border-color: rgba(240,165,0,.35);  color: #fcd34d; }



/* ═══════════════════════════════

   BODY LAYOUT

═══════════════════════════════ */

.td-body {

    max-width: 1160px;

    margin: 0 auto;

    padding: 44px 32px 90px;

    display: grid;

    grid-template-columns: 1fr 380px;

    gap: 32px;

}



/* ═══════════════════════════════

   STATS STRIP

═══════════════════════════════ */

.td-stats {

    display: grid;

    grid-template-columns: repeat(3, 1fr);

    background: var(--white);

    border-radius: var(--radius);

    box-shadow: var(--shadow-md);

    overflow: hidden;

    border: 1px solid var(--border);

}



.td-stat {

    text-align: center;

    padding: 28px 16px;

    position: relative;

    transition: background .25s;

}

.td-stat:not(:last-child)::after {

    content: '';

    position: absolute;

    right: 0; top: 20%; bottom: 20%;

    width: 1px;

    background: var(--border);

}

.td-stat:hover { background: #f8fafc; }



.td-stat-number {

    font-family: 'Playfair Display', serif;

    font-size: 2.4rem;

    color: var(--ink);

    line-height: 1;

    margin-bottom: 8px;

    font-weight: 600;

}

.td-stat-number.teal { color: var(--teal-dark); }



.td-stat-label {

    font-size: .72rem;

    color: var(--slate);

    text-transform: uppercase;

    letter-spacing: .1em;

    font-weight: 700;

}



/* ═══════════════════════════════

   CARDS

═══════════════════════════════ */

.td-card {

    background: var(--white);

    border-radius: var(--radius);

    box-shadow: var(--shadow);

    border: 1px solid var(--border);

    overflow: hidden;

    transition: box-shadow .3s, transform .3s;

}

.td-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }



.td-card-header {

    padding: 22px 28px 18px;

    display: flex;

    align-items: center;

    gap: 14px;

    border-bottom: 1px solid var(--border);

    background: linear-gradient(135deg, rgba(240,244,248,1) 0%, rgba(255,255,255,1) 100%);

}



.td-card-icon {

    width: 44px;

    height: 44px;

    border-radius: 13px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 1rem;

    flex-shrink: 0;

}



.icon-teal   { background: var(--teal-lt);  color: var(--teal-dark); }

.icon-blue   { background: var(--blue-lt);  color: var(--blue); }

.icon-gold   { background: var(--gold-lt);  color: var(--gold); }



.td-card-title {

    font-family: 'Playfair Display', serif;

    font-size: 1.15rem;

    font-weight: 600;

    color: var(--ink);

}



.td-card-body { padding: 26px 28px; }



.td-about-text {

    font-size: .97rem;

    line-height: 1.85;

    color: var(--slate);

    font-weight: 400;

}



.td-info-grid {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 20px;

}



.td-info-item {

    display: flex;

    gap: 14px;

    align-items: flex-start;

    padding: 16px;

    background: var(--mist);

    border-radius: var(--radius-sm);

    border: 1px solid var(--border);

    transition: border-color .2s, background .2s;

}

.td-info-item:hover { border-color: var(--teal); background: var(--teal-lt); }



.td-info-icon {

    width: 38px;

    height: 38px;

    border-radius: 10px;

    background: var(--white);

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: .88rem;

    color: var(--teal-dark);

    flex-shrink: 0;

    box-shadow: 0 2px 8px rgba(0,0,0,.06);

}



.td-info-label {

    font-size: .7rem;

    font-weight: 700;

    color: var(--slate);

    text-transform: uppercase;

    letter-spacing: .08em;

    margin-bottom: 4px;

}



.td-info-value {

    font-size: .9rem;

    color: var(--ink);

    font-weight: 600;

}



.td-achievements-list {

    list-style: none;

    display: flex;

    flex-direction: column;

    gap: 14px;

}



.td-achievements-list li {

    display: flex;

    align-items: flex-start;

    gap: 14px;

    font-size: .95rem;

    color: var(--slate);

    line-height: 1.6;

    padding: 12px 16px;

    background: var(--gold-lt);

    border-radius: var(--radius-sm);

    border-left: 3px solid var(--gold);

}



.td-achievements-list li i {

    color: var(--gold);

    flex-shrink: 0;

    margin-top: 2px;

    font-size: .9rem;

}



.td-social {

    display: flex;

    gap: 12px;

    padding: 18px 28px;

    border-top: 1px solid var(--border);

    background: #f8fafc;

}



.td-social-btn {

    display: inline-flex;

    align-items: center;

    gap: 8px;

    padding: 10px 22px;

    border-radius: 30px;

    font-size: .84rem;

    font-weight: 700;

    text-decoration: none;

    transition: transform .2s, box-shadow .2s;

    letter-spacing: .02em;

}

.td-social-btn:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.15); }

.td-social-btn.linkedin  { background: #0077b5; color: white; }

.td-social-btn.instagram { background: linear-gradient(135deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); color: white; }



/* ═══════════════════════════════

   SERVICES SECTION

═══════════════════════════════ */

.td-services-section {

    grid-column: 1 / -1;

    margin-top: 8px;

}



.td-services-section-header {

    display: flex;

    align-items: center;

    gap: 16px;

    margin-bottom: 22px;

}



.td-services-section-header h2 {

    font-family: 'Playfair Display', serif;

    font-size: 1.6rem;

    font-weight: 700;

    color: var(--ink);

    flex: 1;

}



.td-services-section-header p {

    font-size: .88rem;

    color: var(--slate);

    margin-top: 3px;

}



.td-svc-header-left { flex: 1; }



.td-svc-total-badge {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    background: linear-gradient(135deg, #11b8dd, #0aaab2);

    color: white;

    padding: 8px 18px;

    border-radius: 30px;

    font-size: .82rem;

    font-weight: 700;

    box-shadow: 0 4px 16px rgba(10,191,159,.35);

    letter-spacing: .03em;

}



.td-services-grid {

    display: grid;

    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));

    gap: 18px;

}



/* ── SERVICE CARD — DIV (not <a>) ── */

.td-service-card {

    background: var(--white);

    border-radius: var(--radius);

    border: 1.5px solid var(--border);

    overflow: hidden;

    color: inherit;

    display: flex;

    flex-direction: column;

    transition: transform .3s cubic-bezier(.34,1.56,.64,1), box-shadow .3s, border-color .3s;

    position: relative;

    box-shadow: var(--shadow);

    cursor: default;

}



.td-service-card::before {

    content: '';

    position: absolute;

    top: 0; left: 0; right: 0;

    height: 3px;

    background: var(--card-gradient);

    opacity: 0;

    transition: opacity .3s;

}

.td-service-card:hover::before { opacity: 1; }



.td-service-card:hover {

    transform: translateY(-6px) scale(1.015);

    box-shadow: var(--shadow-lg);

    border-color: transparent;

}



.td-svc-card-top {

    padding: 22px 22px 16px;

    display: flex;

    align-items: flex-start;

    gap: 16px;

}



.td-svc-card-icon {

    width: 56px;

    height: 56px;

    border-radius: 16px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 1.4rem;

    flex-shrink: 0;

    overflow: hidden;

    border: 1.5px solid;

    transition: transform .3s;

}

.td-service-card:hover .td-svc-card-icon { transform: scale(1.1) rotate(-5deg); }

.td-svc-card-icon img { width: 100%; height: 100%; object-fit: cover; }



.td-svc-card-info { flex: 1; }



.td-svc-card-name {

    font-size: 1rem;

    font-weight: 700;

    color: var(--ink);

    margin-bottom: 6px;

    line-height: 1.3;

}



.td-svc-card-duration {

    display: inline-flex;

    align-items: center;

    gap: 5px;

    font-size: .76rem;

    font-weight: 600;

    padding: 3px 10px;

    border-radius: 20px;

    border: 1px solid;

}



.td-svc-card-bottom {

    margin-top: auto;

    padding: 14px 22px 18px;

    border-top: 1px solid var(--border);

    display: flex;

    align-items: center;

    justify-content: space-between;

    background: #fafbfc;

}



.td-svc-card-price {

    font-family: 'DM Sans', sans-serif;

    font-size: 1.3rem;

    font-weight: 700;

    color: var(--ink);

}



.td-svc-card-price span {

    font-family: 'Outfit', sans-serif;

    font-size: .78rem;

    font-weight: 500;

    color: var(--slate);

}



.td-svc-card-btn {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    padding: 9px 18px;

    border-radius: 30px;

    font-size: .82rem;

    font-weight: 700;

    color: white;

    border: none;

    cursor: pointer;

    letter-spacing: .03em;

    transition: transform .2s, box-shadow .2s;

}

.td-svc-card-btn:hover { transform: translateX(4px); }



.td-svc-empty {

    text-align: center;

    padding: 48px 20px;

    color: var(--slate);

    grid-column: 1 / -1;

    background: var(--white);

    border-radius: var(--radius);

    border: 2px dashed var(--border);

}

.td-svc-empty i { font-size: 2.5rem; margin-bottom: 12px; display: block; color: var(--border); }

.td-svc-empty p { font-size: .95rem; }



.td-svc-secure-note {

    margin-top: 16px;

    display: flex;

    align-items: center;

    gap: 8px;

    font-size: .8rem;

    color: var(--slate);

    font-weight: 500;

}

.td-svc-secure-note i { color: var(--teal); }



/* ═══════════════════════════════

   SIDEBAR

═══════════════════════════════ */

.td-sidebar {

    display: flex;

    flex-direction: column;

    gap: 24px;

}



.td-booking {

    background: var(--ink);

    border-radius: var(--radius);

    overflow: hidden;

    box-shadow: var(--shadow-lg);

    position: relative;

    top: 24px;

    border: 1px solid rgba(255,255,255,.06);

}



.td-booking-header {

    padding: 28px 28px 22px;

    background: linear-gradient(135deg, rgba(10,191,159,.25), rgba(59,114,240,.2));

    border-bottom: 1px solid rgba(255,255,255,.07);

    position: relative;

    overflow: hidden;

}



.td-booking-header::after {

    content: '';

    position: absolute;

    top: -40px; right: -40px;

    width: 150px; height: 150px;

    border-radius: 50%;

    background: rgba(10,191,159,.08);

    filter: blur(20px);

}



.td-booking-price-label {

    font-size: .72rem;

    color: rgba(255,255,255,.45);

    text-transform: uppercase;

    letter-spacing: .12em;

    font-weight: 700;

    margin-bottom: 8px;

}



.td-booking-price {

    font-family: 'Playfair Display', serif;

    font-size: 3rem;

    color: var(--white);

    line-height: 1;

    margin-bottom: 6px;

}



.td-booking-price span {

    font-family: 'Outfit', sans-serif;

    font-size: .95rem;

    font-weight: 400;

    color: rgba(255,255,255,.4);

}



.td-booking-duration {

    font-size: .84rem;

    color: rgba(255,255,255,.5);

    display: flex;

    align-items: center;

    gap: 7px;

}

.td-booking-duration i { color: var(--teal); }



.td-booking-body { padding: 22px 28px; }



.td-booking-row {

    display: flex;

    justify-content: space-between;

    align-items: center;

    padding: 12px 0;

    border-bottom: 1px solid rgba(255,255,255,.06);

    font-size: .88rem;

}

.td-booking-row:last-of-type { border-bottom: none; }



.td-booking-row-label { color: rgba(255,255,255,.4); font-weight: 400; }

.td-booking-row-value { color: rgba(255,255,255,.88); font-weight: 600; }



.td-mode-badge {

    background: rgba(10,191,159,.18);

    color: #5ef0d8;

    border: 1px solid rgba(10,191,159,.3);

    padding: 4px 13px;

    border-radius: 20px;

    font-size: .78rem;

    font-weight: 700;

}



.td-select-btn {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    width: 100%;

    padding: 17px;

    border-radius: var(--radius-sm);

    border: none;

    background: linear-gradient(135deg, var(--teal) 0%, #0891b2 100%);

    color: white;

    font-size: 1rem;

    font-weight: 700;

    font-family: 'Outfit', sans-serif;

    cursor: pointer;

    letter-spacing: .03em;

    transition: transform .25s, box-shadow .25s;

    margin-top: 22px;

    box-shadow: 0 8px 24px rgba(10,191,159,.35);

}

.td-select-btn:hover { transform: translateY(-3px); box-shadow: 0 14px 36px rgba(10,191,159,.45); }

.td-select-btn:active { transform: translateY(0); }



.td-trust {

    background: var(--white);

    border-radius: var(--radius);

    padding: 24px;

    box-shadow: var(--shadow);

    border: 1px solid var(--border);

    margin-top: 25px;

}



.td-trust-title {

    font-size: .72rem;

    font-weight: 800;

    text-transform: uppercase;

    letter-spacing: .1em;

    color: var(--slate);

    margin-bottom: 18px;

    display: flex;

    align-items: center;

    gap: 8px;

}

.td-trust-title::before {

    content: '';

    display: inline-block;

    width: 16px; height: 2px;

    background: var(--teal);

}



.td-trust-item {

    display: flex;

    align-items: center;

    gap: 13px;

    margin-bottom: 14px;

    font-size: .88rem;

    color: var(--ink);

    font-weight: 500;

}

.td-trust-item:last-child { margin-bottom: 0; }



.td-trust-icon {

    width: 34px;

    height: 34px;

    background: var(--teal-lt);

    color: var(--teal-dark);

    border-radius: 9px;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: .82rem;

    flex-shrink: 0;

}



.td-section-gap { display: flex; flex-direction: column; gap: 24px; }



/* ═══════════════════════════════

   ANIMATIONS

═══════════════════════════════ */

@keyframes fadeUp {

    from { opacity: 0; transform: translateY(28px); }

    to   { opacity: 1; transform: translateY(0); }

}



.td-card, .td-stats, .td-booking, .td-trust, .td-services-section, .td-service-card {

    animation: fadeUp .5s ease both;

}

.td-card:nth-child(1)  { animation-delay: .06s; }

.td-card:nth-child(2)  { animation-delay: .12s; }

.td-card:nth-child(3)  { animation-delay: .18s; }

.td-stats              { animation-delay: .08s; }

.td-booking            { animation-delay: .1s;  }

.td-trust              { animation-delay: .22s; }

.td-services-section   { animation-delay: .28s; }



/* ═══════════════════════════════

   SERVICE MODAL

═══════════════════════════════ */

.svc-detail-modal {

    display: none;

    position: fixed;

    inset: 0;

    background: rgba(8,15,26,.6);

    backdrop-filter: blur(6px);

    z-index: 9999;

    align-items: center;

    justify-content: center;

    padding: 20px;

}

.svc-detail-modal.active { display: flex; }



.svc-detail-content {

    background: var(--white);

    border-radius: 24px;

    width: 100%;

    max-width: 480px;

    max-height: 90vh;

    overflow-y: auto;

    box-shadow: 0 32px 80px rgba(8,15,26,.25);

    position: relative;

    animation: svcModalIn .38s cubic-bezier(.34,1.56,.64,1) both;

}

@keyframes svcModalIn {

    from { opacity: 0; transform: translateY(36px) scale(.95); }

    to   { opacity: 1; transform: translateY(0) scale(1); }

}



.svc-detail-close {

    position: absolute;

    top: 14px; right: 14px;

    width: 34px; height: 34px;

    border-radius: 50%;

    background: var(--mist);

    border: 1px solid var(--border);

    color: var(--slate);

    display: flex; align-items: center; justify-content: center;

    cursor: pointer;

    font-size: .82rem;

    transition: background .2s, transform .2s;

    z-index: 2;

}

.svc-detail-close:hover {

    background: #fee2e2; color: var(--rose);

    border-color: #fca5a5; transform: rotate(90deg);

}



.svc-detail-title {

    font-family: 'Playfair Display', serif;

    font-size: 1.1rem; font-weight: 700;

    color: var(--ink);

    padding: 24px 24px 0;

    display: flex; align-items: center; gap: 10px;

    margin-bottom: 18px;

}

.svc-detail-title i { color: var(--teal-dark); }



.svc-detail-image {

    margin: 0 24px 18px;

    border-radius: 16px; overflow: hidden;

    height: 160px;

    background: var(--mist);

    border: 1px solid var(--border);

    display: flex; align-items: center; justify-content: center;

}

.svc-detail-image img { width: 100%; height: 100%; object-fit: cover; }

.svc-detail-image .svc-no-image { font-size: 3rem; color: var(--border); }



.svc-detail-items {

    padding: 0 24px;

    display: flex; flex-direction: column; gap: 10px;

    margin-bottom: 20px;

}

.svc-detail-row {

    display: flex; align-items: center; gap: 12px;

    background: var(--mist); border: 1px solid var(--border);

    border-radius: 12px; padding: 12px 16px;

    transition: border-color .2s;

}

.svc-detail-row:hover { border-color: var(--teal); }

.svc-detail-row--desc { align-items: flex-start; }

.svc-detail-row > i { color: var(--teal-dark); font-size: .88rem; flex-shrink: 0; margin-top: 2px; }

.svc-detail-label {

    font-size: .68rem; font-weight: 800;

    text-transform: uppercase; letter-spacing: .09em;

    color: var(--slate); min-width: 74px; flex-shrink: 0;

}

.svc-detail-value { font-size: .9rem; font-weight: 600; color: var(--ink); flex: 1; line-height: 1.5; }



.svc-detail-pricing {

    margin: 0 24px 20px;

    background: var(--ink);

    border-radius: 16px; padding: 18px 20px;

    position: relative; overflow: hidden;

}

.svc-detail-pricing::before {

    content: ''; position: absolute;

    top: -30px; right: -30px;

    width: 120px; height: 120px; border-radius: 50%;

    background: rgba(10,191,159,.12); filter: blur(20px);

}

.svc-detail-pricing h4 {

    font-size: .72rem; font-weight: 800;

    text-transform: uppercase; letter-spacing: .1em;

    color: rgba(255,255,255,.45);

    margin-bottom: 12px;

    display: flex; align-items: center; gap: 7px;

}

.svc-detail-pricing h4 i { color: var(--teal); }

.svc-detail-price-amount {

    font-family: 'Playfair Display', serif;

    font-size: 2.2rem; font-weight: 700;

    color: var(--white); line-height: 1;

}

.svc-detail-price-label {

    font-size: .78rem; color: rgba(255,255,255,.4);

    margin-top: 4px; font-weight: 500;

}



.svc-detail-actions {

    display: flex; gap: 12px;

    padding: 0 24px 24px;

}

.svc-detail-btn {

    flex: 1;

    display: inline-flex; align-items: center; justify-content: center; gap: 8px;

    padding: 13px 20px; border-radius: 12px;

    font-size: .9rem; font-weight: 700;

    font-family: 'Outfit', sans-serif;

    cursor: pointer; letter-spacing: .02em;

    text-decoration: none;

    transition: transform .2s, box-shadow .2s; border: none;

}

.svc-detail-btn:hover { transform: translateY(-2px); }

.svc-detail-btn--cancel {

    background: var(--mist); color: var(--slate);

    border: 1px solid var(--border);

}

.svc-detail-btn--cancel:hover { background: #fee2e2; color: var(--rose); border-color: #fca5a5; }

.svc-detail-btn--book {

    background: linear-gradient(135deg, var(--teal) 0%, #0891b2 100%);

    color: white; box-shadow: 0 6px 20px rgba(10,191,159,.35);

}

.svc-detail-btn--book:hover { box-shadow: 0 10px 28px rgba(10,191,159,.45); color: white; text-decoration: none; }



/* ═══════════════════════════════

   RESPONSIVE

═══════════════════════════════ */

@media (max-width: 900px) {

    .td-body { grid-template-columns: 1fr; padding: 28px 18px 70px; }

    .td-services-section { grid-column: 1; }

    .td-hero-inner { flex-direction: column; align-items: center; text-align: center; gap: 20px; padding: 50px 20px 0; margin-top: 60px; }

    .td-photo-wrap { padding-bottom: 0; }

    .td-hero-tags, .td-hero-specialty, .td-verified-chip { justify-content: center; }

    .td-booking { position: relative; top: auto; }

}



@media (max-width: 640px) {

    .td-info-grid { grid-template-columns: 1fr; }

    .td-stats { grid-template-columns: 1fr 1fr; }

    .td-photo-outer { width: 130px; height: 130px; }

    .td-hero-name { font-size: 1.9rem; }

    .td-services-grid { grid-template-columns: 1fr; }

    .td-booking-price { font-size: 2.2rem; }

    .td-card-body { padding: 18px; }

    .td-card-header { padding: 16px 18px 14px; }

    .td-social { flex-direction: column; }

    .td-social-btn { justify-content: center; }

    .svc-detail-image { height: 130px; margin: 0 16px 16px; }

    .svc-detail-items { padding: 0 16px; }

    .svc-detail-pricing { margin: 0 16px 16px; }

    .svc-detail-actions { padding: 0 16px 20px; flex-direction: column; }

    .svc-detail-title { padding: 20px 16px 0; }

}



@media (max-width: 400px) {

    .td-hero-name { font-size: 1.65rem; }

    .td-photo-outer { width: 110px; height: 110px; }

    .td-stat-number { font-size: 1.6rem; }

}

</style>

@endsection



@section('content')



@php

    $t = $therapist;

    $firstName  = ucfirst($t->first_name  ?? 'N/A');

	$middleName = ucfirst($t->middle_name ?? 'N/A');

    $lastName   = ucfirst($t->last_name   ?? '');

    $fullName   = "$firstName $middleName $lastName";

    $photo      = !empty($t->profile_photo)

                    ? asset('public/'.$t->profile_photo)

                    : 'https://ui-avatars.com/api/?name='.urlencode($firstName).'&background=0abf9f&color=fff&size=300';

    $currency   = $t->currency ?? 'AED';

    $fee        = $t->fee      ?? 'N/A';

    $experience = $t->experience ?? null;

    $specialization = $t->specialization ?? 'N/A';

    $qualification  = $t->qualification  ?? 'N/A';

    $language       = $t->language       ?? 'N/A';

    $mode           = $t->mode_session   ?? 'N/A';

    $gender         = $t->gender         ?? 'N/A';

    $style          = $t->therapy_style  ?? 'N/A';

    $bio            = $t->bio            ?? null;

    $achievements   = $t->achievements   ?? null;

    $linkedin       = $t->linkedin       ?? null;

    $instagram      = $t->instagram      ?? null;

    $duration       = $service->service_duration ?? 'N/A';

	$sessionduration = $therapist->session_duration ?? 'N/A';

    $therapistId    = $therapist->user_id;



    $langsArray  = json_decode($language, true);

    $langsString = is_array($langsArray) ? implode(', ', $langsArray) : 'N/A';



    $svcColors = [

        ['gradient'=>'linear-gradient(135deg,#3b72f0,#60a5fa)', 'bg'=>'rgba(59,114,240,.08)', 'icon_bg'=>'rgba(59,114,240,.12)', 'icon_color'=>'#3b72f0', 'border'=>'rgba(59,114,240,.2)', 'btn'=>'linear-gradient(135deg,#3b72f0,#2558d8)', 'shadow'=>'0 8px 24px rgba(59,114,240,.3)', 'badge_bg'=>'rgba(59,114,240,.1)', 'badge_color'=>'#3b72f0', 'badge_border'=>'rgba(59,114,240,.25)'],

        ['gradient'=>'linear-gradient(135deg,#0abf9f,#0891b2)', 'bg'=>'rgba(10,191,159,.08)', 'icon_bg'=>'rgba(10,191,159,.12)', 'icon_color'=>'#0abf9f', 'border'=>'rgba(10,191,159,.2)', 'btn'=>'linear-gradient(135deg,#0abf9f,#0891b2)', 'shadow'=>'0 8px 24px rgba(10,191,159,.3)', 'badge_bg'=>'rgba(10,191,159,.1)', 'badge_color'=>'#0abf9f', 'badge_border'=>'rgba(10,191,159,.25)'],

        ['gradient'=>'linear-gradient(135deg,#f0a500,#f59e0b)', 'bg'=>'rgba(240,165,0,.08)',  'icon_bg'=>'rgba(240,165,0,.12)',  'icon_color'=>'#d97706', 'border'=>'rgba(240,165,0,.2)',  'btn'=>'linear-gradient(135deg,#f0a500,#d97706)', 'shadow'=>'0 8px 24px rgba(240,165,0,.3)',  'badge_bg'=>'rgba(240,165,0,.1)',  'badge_color'=>'#d97706', 'badge_border'=>'rgba(240,165,0,.25)'],

        ['gradient'=>'linear-gradient(135deg,#9333ea,#a855f7)', 'bg'=>'rgba(147,51,234,.08)', 'icon_bg'=>'rgba(147,51,234,.12)', 'icon_color'=>'#9333ea', 'border'=>'rgba(147,51,234,.2)', 'btn'=>'linear-gradient(135deg,#9333ea,#7c3aed)', 'shadow'=>'0 8px 24px rgba(147,51,234,.3)', 'badge_bg'=>'rgba(147,51,234,.1)', 'badge_color'=>'#9333ea', 'badge_border'=>'rgba(147,51,234,.25)'],

        ['gradient'=>'linear-gradient(135deg,#ea580c,#f97316)', 'bg'=>'rgba(234,88,12,.08)',  'icon_bg'=>'rgba(234,88,12,.12)',  'icon_color'=>'#ea580c', 'border'=>'rgba(234,88,12,.2)',  'btn'=>'linear-gradient(135deg,#ea580c,#c2410c)', 'shadow'=>'0 8px 24px rgba(234,88,12,.3)',  'badge_bg'=>'rgba(234,88,12,.1)',  'badge_color'=>'#ea580c', 'badge_border'=>'rgba(234,88,12,.25)'],

    ];

    $svcIcons = ['fa-brain','fa-heart','fa-leaf','fa-bolt','fa-star'];

@endphp



<!-- ══════════════ HERO ══════════════ -->

<section class="td-hero">

    <div class="td-hero-bg"></div>

    <div class="td-hero-grid"></div>

    <div class="td-orb td-orb-1"></div>

    <div class="td-orb td-orb-2"></div>

    <div class="td-orb td-orb-3"></div>

    <div class="td-hero-wave"></div>



    <div class="td-hero-inner">

        <div class="td-photo-wrap">

            <div class="td-photo-outer">

                <img src="{{ $photo }}" alt="{{ $fullName }}" class="td-photo">

            </div>

            <div class="td-status-dot {{ $t->status == 1 ? 'online' : 'offline' }}"

                 title="{{ $t->status == 1 ? 'Available' : 'Unavailable' }}"></div>

        </div>



        <div class="td-hero-text">

            <a href="{{ url()->previous() }}" class="td-back-btn">

                <i class="fas fa-arrow-left"></i> Back to Counsellors

            </a>

            <div class="td-verified-chip">

                <i class="fas fa-check-circle"></i> Verified Counsellor

            </div>

            <h1 class="td-hero-name">{{ $fullName }}</h1>

            <div class="td-hero-specialty">

                <i class="fas fa-graduation-cap"></i> {{ $style }}

            </div>

            <div class="td-hero-tags">

                @if($specialization && $specialization !== 'N/A')

                    @foreach(explode(',', $specialization) as $s)

                        <span class="td-tag teal">{{ trim($s) }}</span>

                    @endforeach

                @endif

                @if($gender !== 'N/A')

                    <span class="td-tag blue">

                        <i class="fas fa-{{ strtolower($gender) == 'male' ? 'mars' : 'venus' }}"></i>

                        {{ ucfirst($gender) }}

                    </span>

                @endif

                @if($experience)

                    <span class="td-tag gold">{{ $experience }}+ yrs experience</span>

                @endif

            </div>

        </div> 

    </div>

</section>



<!-- ══════════════ BODY ══════════════ -->

<div class="td-body">



    <div class="td-section-gap"> 



        <!-- Stats Strip -->

        <div class="td-stats">

            <div class="td-stat">

                <div class="td-stat-number teal">{{ $experience ?? '—' }}</div>

                <div class="td-stat-label">Years Exp.</div>

            </div>

            <div class="td-stat">

                <div class="td-stat-number">{{ ucfirst($mode !== 'N/A' ? (strlen($mode) > 13 ? substr($mode,0,7).'…' : $mode) : '—') }}</div>

                <div class="td-stat-label">Session Mode</div>

            </div>

            <div class="td-stat">

                <div class="td-stat-number">{{ $language !== 'N/A' ? count(explode(',', $language)) : '—' }}</div>

                <div class="td-stat-label">Languages</div>

            </div>

        </div>



        <!-- About -->

        @if($bio)

        <div class="td-card">

            <div class="td-card-header">

                <div class="td-card-icon icon-teal"><i class="fas fa-user-circle"></i></div>

                <div class="td-card-title">About {{ $firstName }}</div>

            </div>

            <div class="td-card-body">

                <p class="td-about-text">{{ $bio }}</p>

            </div>

        </div>

        @endif



        <!-- Professional Details -->

        <div class="td-card">

            <div class="td-card-header">

                <div class="td-card-icon icon-blue"><i class="fas fa-id-card"></i></div>

                <div class="td-card-title">Professional Details</div>

            </div>

            <div class="td-card-body">

                <div class="td-info-grid">

                    <div class="td-info-item">

                        <div class="td-info-icon"><i class="fas fa-stethoscope"></i></div>

                        <div>

                            <div class="td-info-label">Specialization</div>

                            <div class="td-info-value">{{ $specialization }}</div>

                        </div>

                    </div>

                    <div class="td-info-item">

                        <div class="td-info-icon"><i class="fas fa-graduation-cap"></i></div>

                        <div>

                            <div class="td-info-label">Qualification</div>

                            <div class="td-info-value">{{ $qualification }}</div>

                        </div>

                    </div>

                    <div class="td-info-item">

                        <div class="td-info-icon"><i class="fas fa-language"></i></div>

                        <div>

                            <div class="td-info-label">Languages</div>

                            <div class="td-info-value">{{ $langsString }}</div>

                        </div>

                    </div>

                    <div class="td-info-item">

                        <div class="td-info-icon"><i class="fas fa-venus-mars"></i></div>

                        <div>

                            <div class="td-info-label">Gender</div>

                            <div class="td-info-value">{{ ucfirst($gender) }}</div>

                        </div>

                    </div>

                    <div class="td-info-item">

                        <div class="td-info-icon"><i class="fas fa-laptop"></i></div>

                        <div>

                            <div class="td-info-label">Session Mode</div>

                            <div class="td-info-value">{{ ucfirst($mode) }}</div>

                        </div>

                    </div>

                    <div class="td-info-item">

                        <div class="td-info-icon"><i class="fas fa-dna"></i></div>

                        <div>

                            <div class="td-info-label">Therapy Style</div>

                            <div class="td-info-value">{{ $style }}</div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- Achievements -->

        @if($achievements)

        <div class="td-card">

            <div class="td-card-header">

                <div class="td-card-icon icon-gold"><i class="fas fa-trophy"></i></div>

                <div class="td-card-title">Achievements & Recognition</div>

            </div>

            <div class="td-card-body">

                <ul class="td-achievements-list">

                    @foreach(explode("\n", $achievements) as $ach)

                        @if(trim($ach))

                            <li><i class="fas fa-award"></i> {{ trim($ach) }}</li>

                        @endif

                    @endforeach

                </ul>

            </div>

            {{-- @if($linkedin || $instagram)

            <div class="td-social">

                @if($linkedin)

                    <a href="{{ $linkedin }}" target="_blank" class="td-social-btn linkedin">

                        <i class="fab fa-linkedin"></i> LinkedIn

                    </a>

                @endif

                @if($instagram)

                    <a href="{{ $instagram }}" target="_blank" class="td-social-btn instagram">

                        <i class="fab fa-instagram"></i> Instagram

                    </a>

                @endif

            </div>

            @endif --}}

        </div>

        @endif



    </div><!-- /left -->



    <!-- SIDEBAR -->

    <div class="td-sidebar">

        <div class="td-booking">

            <div class="td-booking-header">

                <div class="td-booking-price-label">Session Fee</div>

                <div class="td-booking-price">

                    {{ $currency }} {{ $fee !== 'N/A' ? number_format((float)$fee, 0) : '—' }}

                    <span>/ session</span>

                </div>

                <div class="td-booking-duration">

                    <i class="fas fa-clock"></i> {{ $sessionduration }}

                </div>

            </div>

            <div class="td-booking-body">

                <div class="td-booking-row">

                    <span class="td-booking-row-label">Service</span>

                    <span class="td-booking-row-value">{{ $services->service_name ?? 'Therapy' }}</span>

                </div>

                <div class="td-booking-row">

                    <span class="td-booking-row-label">Duration</span>

                    <span class="td-booking-row-value">{{ $sessionduration }}</span>

                </div>

                <div class="td-booking-row">

                    <span class="td-booking-row-label">Mode</span>

                    <span class="td-booking-row-value">

                        <span class="td-mode-badge">{{ ucfirst($mode) }}</span>

                    </span>

                </div>

                <div class="td-booking-row">

                    <div class="td-booking-row-label">Language</div>

                    <div class="td-booking-row-value">{{ $langsString }}</div>

                </div>



                <!-- <form method="POST" action="{{ route('appointment.schedule') }}" id="therapist-select-form">

                    @csrf

                    <input type="hidden" name="therapist_id" value="{{ $therapistId }}">

                    <input type="hidden" name="service_id"   value="{{ $services->id ?? '' }}">

                    <button type="submit" class="td-select-btn">

                        <i class="fas fa-calendar-check"></i>

                        Book This Counsellor

                    </button>

                </form> -->

                <button type="button" class="td-select-btn" onclick="scrollToServices()">
                    <i class="fas fa-calendar-check"></i>
                    Book This Counsellor
                </button>

            </div>

        </div>



        <div class="td-trust">

            <div class="td-trust-title">Why Choose Mindly</div>

            <div class="td-trust-item">

                <div class="td-trust-icon"><i class="fas fa-shield-alt"></i></div>

                100% Confidential Sessions

            </div>

            <div class="td-trust-item">

                <div class="td-trust-icon"><i class="fas fa-certificate"></i></div>

                Certified & Verified Counsellors

            </div>

            <div class="td-trust-item">

                <div class="td-trust-icon"><i class="fas fa-headset"></i></div>

                24/7 Support Available

            </div>

            <div class="td-trust-item">

                <div class="td-trust-icon"><i class="fas fa-undo-alt"></i></div>

                Easy Rescheduling

            </div>

        </div>

    </div>



    <!-- ══ AVAILABLE SERVICES ══ -->

    <div class="td-services-section">



        <div class="td-services-section-header">

            <div class="td-svc-header-left">

                <h2>Available Services</h2>

                <p>Choose a service to book your session with {{ $firstName }}</p>

            </div>

            <div class="td-svc-total-badge">

                <i class="fas fa-briefcase-medical"></i>

                {{ $therapistServices->count() }} {{ $therapistServices->count() == 1 ? 'Service' : 'Services' }}

            </div>

        </div>



        <div class="td-services-grid">

            @php

                $svcIcons2 = ['fa-brain','fa-heart','fa-leaf','fa-bolt','fa-star','fa-spa','fa-hands-helping','fa-smile'];

            @endphp



            @forelse($therapistServices as $index => $ts)

                @php

                    $svc = $ts->serviceDetails;

                    $sc  = $svcColors[$index % count($svcColors)];

                    $si  = $svcIcons2[$index % count($svcIcons2)];

                @endphp

                @if($svc)



                {{-- ✅ CARD AB <div> HAI, <a> NAHI --}}

                <div class="td-service-card"

                     style="

                         --card-gradient: {{ $sc['gradient'] }};

                         --card-btn-bg: {{ $sc['btn'] }};

                         --card-btn-shadow: {{ $sc['shadow'] }};

                         border-color: {{ $sc['border'] }};

                     ">



                    <div class="td-svc-card-top">

                        <div class="td-svc-card-icon"

                             style="background:{{ $sc['icon_bg'] }};border-color:{{ $sc['border'] }};">

                            @if($svc->service_image)

                                <img src="{{ asset('public/'.$svc->service_image) }}" alt="{{ $svc->service_name }}">

                            @else

                                <i class="fas {{ $si }}" style="color:{{ $sc['icon_color'] }};"></i>

                            @endif

                        </div>

                        <div class="td-svc-card-info">

                            <div class="td-svc-card-name">{{ ucfirst($svc->service_name) }}</div>

                            <span class="td-svc-card-duration"

                                  style="background:{{ $sc['badge_bg'] }};color:{{ $sc['badge_color'] }};border-color:{{ $sc['badge_border'] }};">

                                <i class="fas fa-clock"></i> {{ $svc->service_duration }}

                            </span>

                        </div>

                    </div>



                    <div class="td-svc-card-bottom">

                        @if($svc->price)

                        <div class="td-svc-card-price">

                            {{ $svc->currency ?? '₹' }}{{ number_format((float)$svc->price, 0) }}

                            <span>/ session</span>

                        </div>

                        @else

                        <div class="td-svc-card-price">—</div>

                        @endif



                        {{-- ✅ VIEW SERVICE BUTTON — MODAL OPEN KARTA HAI --}}

                        <!-- <div class="td-svc-card-btn"

                             style="background:{{ $sc['btn'] }};box-shadow:{{ $sc['shadow'] }};"

                             data-name="{{ ucfirst($svc->service_name) }}"

                             data-duration="{{ $svc->service_duration }}"

                             data-price="{{ ($svc->currency ?? '₹') . number_format((float)($svc->price ?? 0), 0) }}"

                             data-desc="{{ $svc->description ?? '' }}"
                             

                             data-image="{{ $svc->service_image ? asset('public/'.$svc->service_image) : '' }}"

                             data-book="{{ route('appointment.schedule') }}?therapist={{ $therapistId }}&service={{ $svc->id }}"

                             onclick="openServiceModal(event, this)">

                            View Service <i class="fas fa-eye"></i>

                        </div> -->

                        <div class="td-svc-card-btn"
                            style="background:{{ $sc['btn'] }};box-shadow:{{ $sc['shadow'] }};"
                            data-name="{{ ucfirst($svc->service_name) }}"
                            data-duration="{{ $svc->service_duration }}"
                            data-price="{{ ($svc->currency ?? 'AED') . ' ' . number_format((float)($svc->price ?? 0), 0) }}"
                            data-desc="{{ $svc->service_details ?? ($svc->description ?? '') }}"
                            data-image="{{ $svc->service_image ? asset('public/'.$svc->service_image) : '' }}"
                            data-svcid="{{ $svc->id }}"
                            data-therapistid="{{ $therapistId }}"
                            data-bookurl="{{ route('appointment.schedule', [$therapistId, 'dr-'.Str::slug($firstName.' '.$lastName)]) }}"
                            onclick="openServiceModal(event, this)">
                            Book Now <i class="fas fa-calendar-check"></i>
                        </div>

                    </div>



                </div>

                @endif

            @empty

                <div class="td-svc-empty">

                    <i class="fas fa-inbox"></i>

                    <p>No services available at the moment.</p>

                </div>

            @endforelse

        </div>



        <div class="td-svc-secure-note">

            <i class="fas fa-lock"></i>

            All bookings are secure & confidential

        </div>



    </div>



</div><!-- /td-body -->





<!-- ══════════════ SERVICE DETAIL MODAL ══════════════ -->

<div id="modal-data" class="svc-detail-modal">

    <div class="svc-detail-content">



        <button class="svc-detail-close" onclick="closeServiceModal()">

            <i class="fas fa-times"></i>

        </button>



        <h4 class="svc-detail-title">

            <i class="fas fa-concierge-bell"></i> Service Details

        </h4>



        <div class="svc-detail-image" id="modalImage"></div>



        <div class="svc-detail-items">

            <div class="svc-detail-row">

                <i class="fas fa-tag"></i>

                <div class="svc-detail-label">Service</div>

                <div class="svc-detail-value" id="servicename"></div>

            </div>

            <div class="svc-detail-row">

                <i class="fas fa-clock"></i>

                <div class="svc-detail-label">Duration</div>

                <div class="svc-detail-value" id="serviceduration"></div>

            </div>

            <div class="svc-detail-row svc-detail-row--desc">

                <i class="fas fa-info-circle"></i>

                <div class="svc-detail-label">Description</div>

                <div class="svc-detail-value" id="servicedetail"></div>

            </div>

        </div>



        <div class="svc-detail-pricing">

            <h4><i class="fas fa-credit-card"></i> Service Pricing</h4>

            <div class="svc-detail-price-amount" id="price_india"></div>

            <div class="svc-detail-price-label">per session</div>

        </div>



        <div class="svc-detail-actions">

            <button class="svc-detail-btn svc-detail-btn--cancel" onclick="closeServiceModal()">

                <i class="fas fa-times"></i> Cancel

            </button>

            <a href="#" id="svcBookLink" class="svc-detail-btn svc-detail-btn--book">

                <i class="fas fa-calendar-check"></i> Book Now

            </a>

        </div>



    </div>

</div>



<script>
// ── Sidebar "Book This Counsellor" → scroll to Available Services ──
function scrollToServices() {
    const svcSection = document.querySelector('.td-services-section');
    if (svcSection) {
        svcSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
 
        // Highlight karein briefly
        svcSection.style.transition = 'box-shadow 0.4s ease';
        svcSection.style.boxShadow  = '0 0 0 3px rgba(10,191,159,0.45)';
        setTimeout(() => { svcSection.style.boxShadow = 'none'; }, 1800);
    }
}
 
// ── "Book Now" button on service card → open modal ──
function openServiceModal(e, btn) {
    e.preventDefault();
    e.stopPropagation();
 
    // Modal fields fill karo
    document.getElementById('servicename').textContent     = btn.dataset.name     || 'Service';
    document.getElementById('serviceduration').textContent = btn.dataset.duration || 'N/A';
    document.getElementById('servicedetail').textContent   = btn.dataset.desc     || 'No description available.';
    document.getElementById('price_india').textContent     = btn.dataset.price    || '—';
 
    // Image ya icon
    const imgBox = document.getElementById('modalImage');
    imgBox.innerHTML = btn.dataset.image
        ? `<img src="${btn.dataset.image}" alt="${btn.dataset.name}">`
        : `<i class="fas fa-concierge-bell svc-no-image"></i>`;
 
    // ✅ "Book Now" modal button — localStorage set karke booking page par bhejo
    const bookLink = document.getElementById('svcBookLink');
    bookLink.onclick = function(ev) {
        ev.preventDefault();
 
        const svcId       = btn.dataset.svcid      || '';
        const therapistId = btn.dataset.therapistid || '';
        const bookUrl     = btn.dataset.bookurl     || '#';
 
        if (!svcId || !therapistId) {
            alert('Service ya therapist ID nahi mili. Please refresh karein.');
            return;
        }
 
        // ✅ Plain string store karo — customer-therapist.js yehi expect karta hai
        localStorage.setItem('service',   svcId);
        localStorage.setItem('therapist', therapistId);
 
        // Booking page par redirect
        window.location.href = bookUrl;
    };
 
    // Modal kholo
    document.getElementById('modal-data').classList.add('active');
    document.body.style.overflow = 'hidden';
}
 
function closeServiceModal() {
    document.getElementById('modal-data').classList.remove('active');
    document.body.style.overflow = '';
}
 
// Overlay click se band
document.getElementById('modal-data').addEventListener('click', function(e) {
    if (e.target === this) closeServiceModal();
});
 
// ESC se band
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeServiceModal();
});
</script>
 


@endsection