@extends('ftemplate.layout')

@section('title') Terms & Conditions - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection
@section('metadata')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inside the Student Mind | WellMindly</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --brand-color: #11b8dd;
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --accent-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warm-gradient: linear-gradient(135deg, #f6d365 0%, #fda085 100%);

            --bg-darkest: #08090d;
            --bg-dark: #0d1017;
            --bg-medium: #121620;
            --bg-card: #171d2e;
            --bg-card-hover: #1e2742;
            --bg-elevated: #1f2640;

            --text-bright: #ffffff;
            --text-primary: #e0e6f0;
            --text-secondary: #94a3b8;
            --text-muted: #64748b;

            --border-subtle: rgba(255,255,255,0.06);
            --border-light: rgba(255,255,255,0.10);
            --border-active: rgba(17,184,221,0.5);

            --glow-brand: rgba(17,184,221,0.25);
            --glow-purple: rgba(102,126,234,0.25);
            --glow-pink: rgba(240,147,251,0.2);

            --radius-sm: 12px;
            --radius-md: 18px;
            --radius-lg: 24px;
            --radius-xl: 32px;
        }

        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{
            font-family:'Inter',sans-serif;
            background:var(--bg-darkest);
            color:var(--text-primary);
            line-height:1.7;
            overflow-x:hidden;
        }
        ::-webkit-scrollbar{width:6px}
        ::-webkit-scrollbar-track{background:var(--bg-dark)}
        ::-webkit-scrollbar-thumb{background:var(--bg-card);border-radius:3px}

        /* ── Ambient ── */
        .ambient{position:fixed;inset:0;pointer-events:none;z-index:-1;overflow:hidden}
        .ambient .orb{position:absolute;border-radius:50%;filter:blur(120px);opacity:.22;animation:drift 22s ease-in-out infinite alternate}
        .orb-a{width:650px;height:650px;background:var(--primary-gradient);top:-15%;right:-10%;animation-delay:0s}
        .orb-b{width:420px;height:420px;background:var(--accent-gradient);bottom:10%;left:-8%;animation-delay:-8s}
        .orb-c{width:350px;height:350px;background:var(--secondary-gradient);top:45%;right:5%;animation-delay:-15s}
        @keyframes drift{0%{transform:translate(0,0) scale(1)}50%{transform:translate(40px,-40px) scale(1.08)}100%{transform:translate(-30px,30px) scale(.95)}}

        /* ── Utility ── */
        .serif{font-family:'Playfair Display',serif}
        .container{max-width:1280px;margin:0 auto;padding:0 2rem}

        /* ── Hero ── */
        .hero{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:130px 2rem 90px;text-align:center;position:relative}
        .hero-content{max-width:860px}
        .hero-badge{display:inline-flex;align-items:center;gap:.55rem;padding:.45rem 1.2rem;background:rgba(102,126,234,.12);border:1px solid rgba(102,126,234,.28);border-radius:50px;font-size:.82rem;color:var(--brand-color);margin-bottom:2rem;animation:fadeUp .7s ease}
        .hero-badge i{font-size:.5rem}
        .hero h1{font-family:'Playfair Display',serif;font-size:clamp(2.8rem,7.5vw,5rem);font-weight:600;color:var(--text-bright);line-height:1.08;margin-bottom:1.4rem;animation:fadeUp .7s ease .08s both}
        .hero h1 em{font-style:normal;background:var(--primary-gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
        .hero .sub{font-size:1.3rem;color:var(--text-secondary);margin-bottom:1.8rem;animation:fadeUp .7s ease .16s both}
        .hero .desc{font-size:1.05rem;color:var(--text-muted);line-height:1.9;max-width:680px;margin:0 auto 2.8rem;animation:fadeUp .7s ease .24s both}
        .hero-btns{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;animation:fadeUp .7s ease .32s both}
        .btn{padding:.95rem 2rem;border-radius:50px;font-size:.95rem;font-weight:500;text-decoration:none;display:inline-flex;align-items:center;gap:.65rem;transition:.3s;cursor:pointer;border:none;font-family:inherit}
        .btn-primary{background:var(--primary-gradient);color:#fff;box-shadow:0 8px 30px var(--glow-purple)}
        .btn-primary:hover{transform:translateY(-3px);box-shadow:0 14px 40px var(--glow-purple)}
        .btn-ghost{background:rgba(255,255,255,.04);color:var(--text-primary);border:1px solid var(--border-light)}
        .btn-ghost:hover{background:rgba(255,255,255,.08);border-color:var(--brand-color);transform:translateY(-3px)}
        .scroll-hint{position:absolute;bottom:36px;left:50%;transform:translateX(-50%);animation:bounce 2.2s infinite}
        .scroll-hint i{color:var(--text-muted);font-size:1.3rem}
        @keyframes bounce{0%,20%,50%,80%,100%{transform:translateX(-50%) translateY(0)}40%{transform:translateX(-50%) translateY(-10px)}60%{transform:translateX(-50%) translateY(-5px)}}
        @keyframes fadeUp{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}

        /* ── Sections ── */
        section{padding:100px 0;position:relative}
        .sec-head{text-align:center;margin-bottom:3.5rem}
        .sec-label{display:inline-flex;align-items:center;gap:.45rem;padding:.35rem .9rem;background:rgba(17,184,221,.1);border-radius:30px;font-size:.75rem;color:var(--brand-color);text-transform:uppercase;letter-spacing:1.2px;margin-bottom:.8rem}
        .sec-title{font-family:'Playfair Display',serif;font-size:clamp(1.9rem,4.5vw,2.9rem);font-weight:600;color:var(--text-bright);margin-bottom:.8rem}
        .sec-sub{font-size:1.05rem;color:var(--text-secondary);max-width:600px;margin:0 auto;line-height:1.7}

        /* ──────────────────────────────
           Carousel Engine
        ────────────────────────────── */
        .carousel-wrap{position:relative;padding:0 2rem}
        .carousel-viewport{overflow:hidden;border-radius:var(--radius-lg)}
        .carousel-track{display:flex;transition:transform .55s cubic-bezier(.4,0,.2,1);will-change:transform}
        .carousel-track.no-transition{transition:none}

        /* arrows */
        .arrow{position:absolute;top:50%;transform:translateY(-50%);width:52px;height:52px;border-radius:50%;background:rgba(23,29,46,.85);backdrop-filter:blur(10px);border:1px solid var(--border-light);display:grid;place-items:center;cursor:pointer;z-index:10;transition:.3s;color:var(--text-secondary);font-size:1.1rem}
        .arrow:hover{background:var(--bg-elevated);border-color:var(--brand-color);color:var(--brand-color);box-shadow:0 0 20px var(--glow-brand)}
        .arrow-left{left:0}
        .arrow-right{right:0}
        @media(min-width:1340px){.arrow-left{left:-26px}.arrow-right{right:-26px}}

        /* dots */
        .dots{display:flex;justify-content:center;gap:.55rem;margin-top:2rem}
        .dot{width:10px;height:10px;border-radius:50%;background:var(--border-light);cursor:pointer;transition:.3s;border:none}
        .dot.active{background:var(--brand-color);box-shadow:0 0 10px var(--glow-brand);transform:scale(1.2)}

        /* progress bar alternative for some carousels */
        .progress-bar-wrap{max-width:300px;margin:2rem auto 0;height:3px;background:var(--border-subtle);border-radius:2px;overflow:hidden}
        .progress-bar-fill{height:100%;background:var(--primary-gradient);border-radius:2px;transition:width .55s cubic-bezier(.4,0,.2,1)}

        /* ── Featured Cards ── */
        .featured-section{background:linear-gradient(180deg,var(--bg-darkest),var(--bg-dark))}
        .f-slide{min-width:100%;padding:0 .5rem;display:flex;gap:1.5rem}
        @media(min-width:768px){.f-slide{min-width:50%;padding:0 .75rem}}
        @media(min-width:1024px){.f-slide{min-width:33.333%;padding:0 .75rem}}

        .f-card{flex:1;background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:var(--radius-lg);overflow:hidden;cursor:pointer;transition:.35s}
        .f-card:hover{border-color:var(--border-active);transform:translateY(-6px);box-shadow:0 20px 50px rgba(0,0,0,.35)}
        .f-card-img{height:200px;position:relative;overflow:hidden;display:grid;place-items:center}
        .f-card-img i{font-size:3rem;color:#fff;opacity:.4}
        .f-card-img::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,transparent 40%,var(--bg-card))}
        .f-card:nth-child(1) .f-card-img{background:var(--primary-gradient)}
        .f-card:nth-child(2) .f-card-img{background:var(--secondary-gradient)}
        .f-card:nth-child(3) .f-card-img{background:var(--accent-gradient)}
        .f-card-body{padding:1.6rem}
        .f-tag{display:inline-block;padding:.25rem .7rem;background:rgba(17,184,221,.12);color:var(--brand-color);border-radius:20px;font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;margin-bottom:.8rem}
        .f-card-body h3{font-family:'Playfair Display',serif;font-size:1.35rem;color:var(--text-bright);margin-bottom:.6rem;line-height:1.3}
        .f-card-body p{color:var(--text-muted);font-size:.9rem;line-height:1.6;margin-bottom:1.2rem}
        .f-foot{display:flex;align-items:center;justify-content:space-between;padding-top:1rem;border-top:1px solid var(--border-subtle)}
        .f-foot .time{display:flex;align-items:center;gap:.4rem;color:var(--text-muted);font-size:.8rem}
        .f-foot .read{color:var(--brand-color);font-size:.85rem;display:flex;align-items:center;gap:.4rem;transition:.3s}
        .f-card:hover .read{gap:.7rem}

        /* ── 2 AM Section ── */
        .two-am{background:var(--bg-dark);overflow:hidden}
        .two-am::before{content:'';position:absolute;top:0;left:0;right:0;height:1px;background:linear-gradient(90deg,transparent,var(--border-light),transparent)}
        .two-am-clock{font-family:'Playfair Display',serif;font-size:clamp(4rem,10vw,7rem);font-weight:700;background:var(--primary-gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;opacity:.22;text-align:center;margin-bottom:.5rem;user-select:none}
        .two-am .sec-sub{margin-bottom:0}

        .am-slide{min-width:100%;padding:0 .5rem}
        @media(min-width:700px){.am-slide{min-width:50%;padding:0 .75rem}}
        @media(min-width:1100px){.am-slide{min-width:33.333%;padding:0 .75rem}}
        .am-card{background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:var(--radius-lg);padding:2rem;cursor:pointer;transition:.35s;position:relative;overflow:hidden;height:100%}
        .am-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--primary-gradient);transform:scaleX(0);transition:.35s;transform-origin:left}
        .am-card:hover{border-color:rgba(102,126,234,.45);transform:translateY(-5px);box-shadow:0 18px 40px rgba(0,0,0,.28)}
        .am-card:hover::before{transform:scaleX(1)}
        .am-stamp{display:flex;align-items:center;gap:.45rem;color:var(--brand-color);font-size:.82rem;margin-bottom:1.3rem}
        .am-text{color:var(--text-secondary);font-size:.95rem;line-height:1.85;font-style:italic}
        .am-thought{font-family:'Playfair Display',serif;font-size:1.35rem;color:var(--text-bright);margin-top:1.4rem;padding-top:1.3rem;border-top:1px solid var(--border-subtle)}
        .two-am .center-btn{text-align:center;margin-top:2.5rem}

        /* ── Thoughts ── */
        .thoughts{background:linear-gradient(180deg,var(--bg-dark),var(--bg-medium))}
        .th-slide{min-width:100%;padding:0 .75rem}
        @media(min-width:600px){.th-slide{min-width:50%;padding:0 .75rem}}
        @media(min-width:1000px){.th-slide{min-width:33.333%;padding:0 .75rem}}
        .th-card{background:var(--bg-card);border:1px solid var(--border-subtle);padding:2rem 2rem 1.6rem;border-radius:var(--radius-md);cursor:pointer;transition:.3s;position:relative;height:100%;display:flex;flex-direction:column;justify-content:center}
        .th-card:hover{border-color:var(--border-active);transform:scale(1.02);box-shadow:0 14px 35px rgba(0,0,0,.2)}
        .th-card .q{position:absolute;top:8px;left:14px;font-family:'Playfair Display',serif;font-size:3.5rem;color:var(--brand-color);opacity:.2;line-height:1}
        .th-card p{padding-left:1.2rem;font-style:italic;color:var(--text-primary);font-size:1.05rem;line-height:1.65}
        .th-card .share-ic{position:absolute;bottom:12px;right:14px;opacity:0;transition:.3s;color:var(--text-muted);font-size:.85rem}
        .th-card:hover .share-ic{opacity:1}

        /* ── Voices ── */
        .voices{background:var(--bg-medium)}
        .v-slide{min-width:100%;padding:0 .5rem}
        @media(min-width:600px){.v-slide{min-width:50%;padding:0 .75rem}}
        @media(min-width:900px){.v-slide{min-width:33.333%;padding:0 .75rem}}
        @media(min-width:1200px){.v-slide{min-width:25%;padding:0 .75rem}}
        .v-card{background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:var(--radius-md);padding:1.6rem;cursor:pointer;transition:.3s;height:100%}
        .v-card:hover{border-color:var(--border-active);transform:translateY(-4px);box-shadow:0 16px 36px rgba(0,0,0,.22)}
        .v-num{width:34px;height:34px;background:var(--primary-gradient);border-radius:50%;display:grid;place-items:center;font-size:.8rem;font-weight:600;color:#fff;margin-bottom:.9rem}
        .v-card h3{font-family:'Playfair Display',serif;font-size:1.1rem;color:var(--text-bright);margin-bottom:.45rem;line-height:1.35}
        .v-card .preview{color:var(--text-muted);font-size:.85rem;line-height:1.55}
        .v-foot{display:flex;align-items:center;justify-content:space-between;margin-top:1.1rem;padding-top:1.1rem;border-top:1px solid var(--border-subtle)}
        .v-foot .anon{display:flex;align-items:center;gap:.4rem;color:var(--text-muted);font-size:.78rem}
        .v-foot .go{color:var(--brand-color);font-size:.82rem;display:flex;align-items:center;gap:.35rem}

        /* ── Share ── */
        .share-section{background:linear-gradient(180deg,var(--bg-medium),var(--bg-dark))}
        .share-wrap{max-width:680px;margin:0 auto}
        .share-intro{text-align:center;margin-bottom:3rem}
        .share-icon{width:76px;height:76px;background:var(--primary-gradient);border-radius:50%;display:grid;place-items:center;font-size:1.8rem;color:#fff;margin:0 auto 1.8rem}
        .share-form{background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:var(--radius-lg);padding:2.5rem}
        .fg{margin-bottom:1.4rem}
        .fg label{display:block;color:var(--text-secondary);font-size:.88rem;margin-bottom:.4rem}
        .fg input,.fg textarea,.fg select{width:100%;padding:.95rem 1.15rem;background:var(--bg-medium);border:1px solid var(--border-subtle);border-radius:var(--radius-sm);color:var(--text-primary);font-size:.95rem;font-family:inherit;transition:.3s}
        .fg input:focus,.fg textarea:focus,.fg select:focus{outline:none;border-color:var(--brand-color);box-shadow:0 0 0 3px var(--glow-brand)}
        .fg textarea{min-height:180px;resize:vertical}
        .fg select option{background:var(--bg-dark);color:var(--text-primary)}
        .fg .note{color:var(--text-muted);font-size:.78rem;margin-top:.35rem}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
        .submit-btn{width:100%;padding:1.15rem;background:var(--primary-gradient);border:none;border-radius:var(--radius-sm);color:#fff;font-size:1.05rem;font-weight:600;cursor:pointer;transition:.3s;display:flex;align-items:center;justify-content:center;gap:.65rem;font-family:inherit}
        .submit-btn:hover{transform:translateY(-2px);box-shadow:0 12px 35px var(--glow-purple)}

        /* ── Reflect ── */
        .reflect{background:var(--bg-dark)}
        .reflect-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.8rem;max-width:1000px;margin:0 auto}
        .r-card{background:linear-gradient(145deg,var(--bg-card),var(--bg-medium));border:1px solid var(--border-subtle);border-radius:var(--radius-lg);padding:2.5rem;text-align:center;transition:.35s}
        .r-card:hover{border-color:rgba(102,126,234,.4);transform:translateY(-5px)}
        .r-icon{width:56px;height:56px;background:rgba(102,126,234,.12);border-radius:50%;display:grid;place-items:center;font-size:1.35rem;color:var(--brand-color);margin:0 auto 1.3rem}
        .r-card p{font-family:'Playfair Display',serif;font-size:1.2rem;color:var(--text-bright);line-height:1.5}

        /* ── Support ── */
        .support{background:linear-gradient(180deg,var(--bg-dark),var(--bg-darkest))}
        .support-inner{max-width:780px;margin:0 auto;text-align:center}
        .support-ic{width:96px;height:96px;background:var(--accent-gradient);border-radius:50%;display:grid;place-items:center;font-size:2.2rem;color:#fff;margin:0 auto 2rem;box-shadow:0 16px 50px rgba(79,172,254,.28)}
        .support-inner .txt{color:var(--text-secondary);font-size:1.05rem;line-height:1.85;margin-bottom:2.8rem}
        .support-btns{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap}
        .sup-btn{padding:1.15rem 2.2rem;border-radius:50px;font-size:.95rem;font-weight:500;text-decoration:none;display:inline-flex;align-items:center;gap:.7rem;transition:.3s;cursor:pointer;border:none;font-family:inherit}
        .sup-primary{background:var(--accent-gradient);color:#fff;box-shadow:0 8px 28px rgba(79,172,254,.25)}
        .sup-primary:hover{transform:translateY(-3px);box-shadow:0 14px 40px rgba(79,172,254,.35)}
        .sup-ghost{background:rgba(255,255,255,.04);color:var(--text-primary);border:1px solid var(--border-light)}
        .sup-ghost:hover{background:rgba(255,255,255,.08);border-color:var(--brand-color);transform:translateY(-3px)}

        /* ── Modal ── */
        .modal-overlay{position:fixed;inset:0;background:rgba(8,9,13,.94);z-index:2000;display:none;overflow-y:auto;backdrop-filter:blur(12px)}
        .modal-overlay.open{display:block}
        .modal-box{max-width:680px;margin:80px auto;padding:3rem;animation:modalIn .4s ease}
        @keyframes modalIn{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}
        .modal-close{position:fixed;top:28px;right:28px;width:48px;height:48px;background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:50%;display:grid;place-items:center;cursor:pointer;transition:.3s;z-index:2001}
        .modal-close:hover{background:var(--bg-card-hover);border-color:var(--brand-color)}
        .modal-close i{font-size:1.15rem;color:var(--text-primary)}
        .s-label{display:inline-block;padding:.35rem .9rem;background:rgba(17,184,221,.12);color:var(--brand-color);border-radius:20px;font-size:.82rem;margin-bottom:1.3rem}
        .s-title{font-family:'Playfair Display',serif;font-size:clamp(1.8rem,4vw,2.4rem);color:var(--text-bright);line-height:1.25;margin-bottom:2rem}
        .s-body{color:var(--text-secondary);font-size:1.1rem;line-height:2}
        .s-body p{margin-bottom:1.3rem}
        .s-body em{color:var(--text-bright);font-style:italic}
        .s-foot{margin-top:2.5rem;padding-top:1.8rem;border-top:1px solid var(--border-subtle);display:flex;justify-content:space-between}
        .s-nav{display:flex;align-items:center;gap:.65rem;padding:.7rem 1.3rem;background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:28px;color:var(--text-secondary);cursor:pointer;transition:.3s;font-size:.9rem;font-family:inherit}
        .s-nav:hover{border-color:var(--brand-color);color:var(--brand-color)}

        /* ── Footer ── */
        footer{background:var(--bg-darkest);padding:55px 2rem 28px;border-top:1px solid var(--border-subtle)}
        .foot-inner{max-width:1200px;margin:0 auto}
        .foot-top{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:2rem}
        .foot-logo{display:flex;align-items:center;gap:.7rem}
        .foot-logo-i{width:38px;height:38px;background:var(--primary-gradient);border-radius:11px;display:grid;place-items:center;font-size:1.1rem;color:#fff}
        .foot-logo span{font-size:1.2rem;font-weight:700;color:var(--text-bright)}
        .foot-links{display:flex;gap:1.8rem}
        .foot-links a{color:var(--text-muted);text-decoration:none;font-size:.88rem;transition:.25s}
        .foot-links a:hover{color:var(--brand-color)}
        .foot-social{display:flex;gap:.8rem}
        .foot-social a{width:38px;height:38px;background:var(--bg-card);border:1px solid var(--border-subtle);border-radius:50%;display:grid;place-items:center;color:var(--text-secondary);transition:.3s;text-decoration:none}
        .foot-social a:hover{background:var(--primary-gradient);border-color:transparent;color:#fff;transform:translateY(-3px)}
        .foot-bottom{margin-top:2.5rem;padding-top:1.8rem;border-top:1px solid var(--border-subtle);text-align:center;color:var(--text-muted);font-size:.82rem}

        /* ── Toast ── */
        .toast{position:fixed;bottom:28px;right:28px;padding:.9rem 1.8rem;background:var(--bg-card);border:1px solid var(--border-light);border-radius:var(--radius-sm);color:var(--text-primary);display:flex;align-items:center;gap:.9rem;z-index:3000;transform:translateX(120%);transition:.4s cubic-bezier(.4,0,.2,1)}
        .toast.show{transform:translateX(0)}
        .toast-i{width:38px;height:38px;background:var(--accent-gradient);border-radius:50%;display:grid;place-items:center;color:#fff;flex-shrink:0}

        /* ── Fade in ── */
        .fade{opacity:0;transform:translateY(22px);transition:opacity .6s ease,transform .6s ease}
        .fade.vis{opacity:1;transform:translateY(0)}

        /* ── Responsive ── */
        @media(max-width:768px){
            .burger{display:block}
            .hero{padding:100px 1.5rem 60px}
            .hero-btns{flex-direction:column;align-items:center}
            .btn{width:100%;justify-content:center}
            section{padding:70px 0}
            .carousel-wrap{padding:0 1rem}
            .arrow{width:40px;height:40px;font-size:.9rem}
            .arrow-left{left:4px}
            .arrow-right{right:4px}
            .form-row{grid-template-columns:1fr}
            .share-form{padding:1.8rem}
            .modal-box{margin:60px 1rem;padding:2rem}
            .s-foot{flex-direction:column;gap:.8rem}
            .foot-top{flex-direction:column;text-align:center}
            .foot-links{flex-direction:column;gap:.8rem}
            .support-btns{flex-direction:column;align-items:center}
            .sup-btn{width:100%;justify-content:center}
        }
    </style>
@endsection

@section('main')
<!-- Ambient -->
<div class="ambient">
    <div class="orb orb-a"></div>
    <div class="orb orb-b"></div>
    <div class="orb orb-c"></div>
</div>

<!-- Hero -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge"><i class="fas fa-circle"></i> A Space for Real Thoughts</div>
        <h1>Inside the <em>Student Mind</em></h1>
        <p class="sub">Real student thoughts that rarely get spoken about.</p>
        <p class="desc">
            University life looks exciting from the outside.
            But inside every student's mind there are doubts, questions, pressure, dreams and quiet fears.<br><br>
            This space is for those stories.
            If you have ever felt confused, overwhelmed, lonely or unsure about your future, you are not the only one.
        </p>
        <div class="hero-btns">
            <a href="#stories" class="btn btn-primary"><i class="fas fa-book-open"></i> Read Student Stories</a>
            <a href="#share" class="btn btn-ghost"><i class="fas fa-pen"></i> Share Your Story</a>
        </div>
    </div>
    <div class="scroll-hint"><i class="fas fa-chevron-down"></i></div>
</section>

<!-- ════════════ FEATURED STORIES CAROUSEL ════════════ -->
<section class="featured-section" id="stories">
    <div class="container">
        <div class="sec-head">
            <span class="sec-label"><i class="fas fa-star"></i> Featured</span>
            <h2 class="sec-title">Stories From Campus Life</h2>
            <p class="sec-sub">Personal reflections that resonate with students everywhere</p>
        </div>

        <div class="carousel-wrap" id="featuredCarousel">
            <button class="arrow arrow-left" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
            <div class="carousel-viewport">
                <div class="carousel-track">
                    <!-- slide 1 -->
                    <div class="f-slide">
                        <div class="f-card" onclick="openStory(1)">
                            <div class="f-card-img" style="background:var(--primary-gradient)"><i class="fas fa-moon"></i></div>
                            <div class="f-card-body">
                                <span class="f-tag">Anxiety</span>
                                <h3>The Night Before Results</h3>
                                <p>It is late. Your result will come out tomorrow. You try to distract yourself but your mind keeps returning to one question…</p>
                                <div class="f-foot">
                                    <span class="time"><i class="far fa-clock"></i> 3 min</span>
                                    <span class="read">Read <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- slide 2 -->
                    <div class="f-slide">
                        <div class="f-card" onclick="openStory(3)">
                            <div class="f-card-img" style="background:var(--secondary-gradient)"><i class="fas fa-graduation-cap"></i></div>
                            <div class="f-card-body">
                                <span class="f-tag">Doubt</span>
                                <h3>The Day I Questioned My Degree</h3>
                                <p>It happened in the middle of a lecture. Your professor was explaining something important. But your mind asked a different question…</p>
                                <div class="f-foot">
                                    <span class="time"><i class="far fa-clock"></i> 2 min</span>
                                    <span class="read">Read <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- slide 3 -->
                    <div class="f-slide">
                        <div class="f-card" onclick="openStory(4)">
                            <div class="f-card-img" style="background:var(--accent-gradient)"><i class="fas fa-walking"></i></div>
                            <div class="f-card-body">
                                <span class="f-tag">Loneliness</span>
                                <h3>Feeling Lonely in a Campus Full of People</h3>
                                <p>You were just with friends. Music was playing. Everyone was laughing. Now you are walking back alone…</p>
                                <div class="f-foot">
                                    <span class="time"><i class="far fa-clock"></i> 2 min</span>
                                    <span class="read">Read <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- slide 4 -->
                    <div class="f-slide">
                        <div class="f-card" onclick="openStory(5)">
                            <div class="f-card-img" style="background:var(--warm-gradient)"><i class="fas fa-balance-scale"></i></div>
                            <div class="f-card-body">
                                <span class="f-tag">Comparison</span>
                                <h3>The Comparison Moment</h3>
                                <p>You meet an old school friend. They already have a job offer. On the way back you wonder: Am I falling behind?</p>
                                <div class="f-foot">
                                    <span class="time"><i class="far fa-clock"></i> 2 min</span>
                                    <span class="read">Read <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- slide 5 -->
                    <div class="f-slide">
                        <div class="f-card" onclick="openStory(14)">
                            <div class="f-card-img" style="background:linear-gradient(135deg,#43e97b,#38f9d7)"><i class="fas fa-hands-helping"></i></div>
                            <div class="f-card-body">
                                <span class="f-tag">Connection</span>
                                <h3>The Friend Who Listens</h3>
                                <p>You finally tell a friend how stressed you feel. They don't give advice. They just listen. And somehow that feels enough.</p>
                                <div class="f-foot">
                                    <span class="time"><i class="far fa-clock"></i> 2 min</span>
                                    <span class="read">Read <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- slide 6 -->
                    <div class="f-slide">
                        <div class="f-card" onclick="openStory(19)">
                            <div class="f-card-img" style="background:linear-gradient(135deg,#a18cd1,#fbc2eb)"><i class="fas fa-seedling"></i></div>
                            <div class="f-card-body">
                                <span class="f-tag">Strength</span>
                                <h3>The Quiet Strength</h3>
                                <p>You look back at the past few years. All the stress. All the effort. And realize something powerful…</p>
                                <div class="f-foot">
                                    <span class="time"><i class="far fa-clock"></i> 2 min</span>
                                    <span class="read">Read <i class="fas fa-arrow-right"></i></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="arrow arrow-right" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            <div class="dots" id="featuredDots"></div>
        </div>
    </div>
</section>

<!-- ════════════ 2 AM SERIES CAROUSEL ════════════ -->
<section class="two-am" id="twoam">
    <div class="container">
        <div class="two-am-clock">2:00</div>
        <div class="sec-head">
            <h2 class="sec-title">The 2 AM Series</h2>
            <p class="sec-sub">
                Some thoughts only appear when the world becomes quiet.<br>
                At 2 AM many students start asking the questions they avoid during the day.<br>
                These are those thoughts.
            </p>
        </div>

        <div class="carousel-wrap" id="amCarousel">
            <button class="arrow arrow-left" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
            <div class="carousel-viewport">
                <div class="carousel-track">
                    <div class="am-slide">
                        <div class="am-card" onclick="openStory(2)">
                            <div class="am-stamp"><i class="far fa-clock"></i> 2:17 AM</div>
                            <p class="am-text">It is 2 AM.<br>Your phone lights up again.<br>Someone just posted their internship success.<br>You stare at the screen.<br>Then one thought quietly appears.</p>
                            <p class="am-thought">Am I falling behind?</p>
                        </div>
                    </div>
                    <div class="am-slide">
                        <div class="am-card" onclick="openStory(8)">
                            <div class="am-stamp"><i class="far fa-clock"></i> 2:43 AM</div>
                            <p class="am-text">It is late at night.<br>Your mind suddenly starts thinking about life five years from now.<br>Where will you be?</p>
                            <p class="am-thought">I don't know the answer.</p>
                        </div>
                    </div>
                    <div class="am-slide">
                        <div class="am-card" onclick="openStory(11)">
                            <div class="am-stamp"><i class="far fa-clock"></i> 2:05 AM</div>
                            <p class="am-text">You sit down to study.<br>Your books are open.<br>Your mind feels empty.<br>Not distracted. Not lazy.</p>
                            <p class="am-thought">Just tired.</p>
                        </div>
                    </div>
                    <div class="am-slide">
                        <div class="am-card" onclick="openStory(15)">
                            <div class="am-stamp"><i class="far fa-clock"></i> 2:31 AM</div>
                            <p class="am-text">Everyone was celebrating.<br>Photos. Smiles. Congratulations.<br>Later that night a quiet thought appears.</p>
                            <p class="am-thought">What happens now?</p>
                        </div>
                    </div>
                    <div class="am-slide">
                        <div class="am-card" onclick="openStory(6)">
                            <div class="am-stamp"><i class="far fa-clock"></i> 2:12 AM</div>
                            <p class="am-text">You look around the library.<br>Everyone looks focused.<br>Everyone looks like they know what they are doing.</p>
                            <p class="am-thought">Am I the only one who feels confused?</p>
                        </div>
                    </div>
                    <div class="am-slide">
                        <div class="am-card" onclick="openStory(12)">
                            <div class="am-stamp"><i class="far fa-clock"></i> 2:56 AM</div>
                            <p class="am-text">You open social media for a few minutes.<br>You close it feeling like everyone else is doing better than you.</p>
                            <p class="am-thought">Why do I keep comparing?</p>
                        </div>
                    </div>
                </div>
            </div>
            <button class="arrow arrow-right" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            <div class="progress-bar-wrap"><div class="progress-bar-fill" id="amProgress"></div></div>
        </div>

        <div class="center-btn">
            <a href="#voices" class="btn btn-primary"><i class="fas fa-moon"></i> Explore All 2 AM Stories</a>
        </div>
    </div>
</section>

<!-- ════════════ THOUGHTS CAROUSEL ════════════ -->
<section class="thoughts" id="thoughts">
    <div class="container">
        <div class="sec-head">
            <span class="sec-label"><i class="fas fa-comment-dots"></i> Unspoken</span>
            <h2 class="sec-title">Thoughts Every Student Has Had</h2>
            <p class="sec-sub">The words we think but rarely say out loud</p>
        </div>

        <div class="carousel-wrap" id="thoughtCarousel">
            <button class="arrow arrow-left" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
            <div class="carousel-viewport">
                <div class="carousel-track">
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>Sometimes I look confident but inside I feel completely lost.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>Sometimes I wonder if everyone else understands life better than me.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>Sometimes I feel tired in a way sleep does not fix.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>I smile and say I'm fine, but I haven't felt fine in weeks.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>I'm scared of failing the people who believe in me.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>I don't know what I want from life, and that terrifies me.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>Everyone seems to have a plan except me.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>I pretend social media doesn't affect me, but it does.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                    <div class="th-slide"><div class="th-card"><span class="q">"</span><p>I keep telling myself "tomorrow will be different" but it never is.</p><span class="share-ic"><i class="fas fa-share-alt"></i></span></div></div>
                </div>
            </div>
            <button class="arrow arrow-right" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            <div class="dots" id="thoughtDots"></div>
        </div>
    </div>
</section>

<!-- ════════════ STUDENT VOICES CAROUSEL ════════════ -->
<section class="voices" id="voices">
    <div class="container">
        <div class="sec-head">
            <span class="sec-label"><i class="fas fa-microphone-alt"></i> Real Stories</span>
            <h2 class="sec-title">Student Voices</h2>
            <p class="sec-sub">Students across universities are sharing their experiences anonymously. These stories are real reflections of student life.</p>
        </div>

        <div class="carousel-wrap" id="voiceCarousel">
            <button class="arrow arrow-left" aria-label="Previous"><i class="fas fa-chevron-left"></i></button>
            <div class="carousel-viewport">
                <div class="carousel-track">
                    <div class="v-slide"><div class="v-card" onclick="openStory(13)"><div class="v-num">01</div><h3>When I Failed My First Exam</h3><p class="preview">You see the marks. Lower than expected…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(10)"><div class="v-num">02</div><h3>The Pressure to Make My Parents Proud</h3><p class="preview">Your parents ask about your plans…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(11)"><div class="v-num">03</div><h3>The Day I Realized I Was Burnt Out</h3><p class="preview">Your books are open. Your mind feels empty…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(4)"><div class="v-num">04</div><h3>The Loneliness No One Talks About</h3><p class="preview">Walking back to your room alone…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(9)"><div class="v-num">05</div><h3>The Group Project Silence</h3><p class="preview">You had an idea but didn't say it…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(17)"><div class="v-num">06</div><h3>The Career Fair</h3><p class="preview">Everyone looks certain about their future…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(7)"><div class="v-num">07</div><h3>The Motivation Crash</h3><p class="preview">Your energy disappeared somewhere…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(16)"><div class="v-num">08</div><h3>The Confidence Mask</h3><p class="preview">People say you look confident…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(20)"><div class="v-num">09</div><h3>The Realization</h3><p class="preview">Maybe I am not the only one…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                    <div class="v-slide"><div class="v-card" onclick="openStory(18)"><div class="v-num">10</div><h3>The Night You Realize Something</h3><p class="preview">You've survived more than you think…</p><div class="v-foot"><span class="anon"><i class="fas fa-user-secret"></i> Anonymous</span><span class="go">Read <i class="fas fa-arrow-right"></i></span></div></div></div>
                </div>
            </div>
            <button class="arrow arrow-right" aria-label="Next"><i class="fas fa-chevron-right"></i></button>
            <div class="dots" id="voiceDots"></div>
        </div>
    </div>
</section>

<!-- ════════════ SHARE STORY ════════════ -->
<section class="share-section" id="share">
    <div class="container">
        <div class="share-wrap">
            <div class="share-intro fade">
                <div class="share-icon"><i class="fas fa-feather-alt"></i></div>
                <h2 class="sec-title">Your Story Matters</h2>
                <p class="sec-sub">
                    Many students carry thoughts they never speak about.
                    If you would like to share your experience anonymously, this space is open for you.
                    Your story might help another student realize they are not alone.
                </p>
            </div>
            <form class="share-form fade" id="storyForm" onsubmit="submitStory(event)">
                <div class="fg">
                    <label for="sTitle">Story Title</label>
                    <input type="text" id="sTitle" placeholder="Give your story a title…" required>
                </div>
                <div class="fg">
                    <label for="sBody">Your Story</label>
                    <textarea id="sBody" placeholder="Share your experience… What happened? How did it feel?" required></textarea>
                    <p class="note">Your story will be shared anonymously</p>
                </div>
                <div class="form-row">
                    <div class="fg">
                        <label for="sUni">University (Optional)</label>
                        <input type="text" id="sUni" placeholder="Your university">
                    </div>
                    <div class="fg">
                        <label for="sYear">Year of Study (Optional)</label>
                        <select id="sYear">
                            <option value="">Select year</option>
                            <option>1st Year</option>
                            <option>2nd Year</option>
                            <option>3rd Year</option>
                            <option>4th Year</option>
                            <option>Graduate</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="submit-btn"><i class="fas fa-paper-plane"></i> Submit Your Story</button>
            </form>
        </div>
    </div>
</section>

<!-- ════════════ REFLECT ════════════ -->
<section class="reflect">
    <div class="container">
        <div class="sec-head">
            <span class="sec-label"><i class="fas fa-spa"></i> Pause</span>
            <h2 class="sec-title">Take a Moment</h2>
        </div>
        <div class="reflect-grid">
            <div class="r-card fade"><div class="r-icon"><i class="fas fa-brain"></i></div><p>What thought has been repeating in your mind recently?</p></div>
            <div class="r-card fade"><div class="r-icon"><i class="fas fa-weight-hanging"></i></div><p>What pressure are you carrying that nobody else sees?</p></div>
            <div class="r-card fade"><div class="r-icon"><i class="fas fa-eye"></i></div><p>What is something about student life you wish people understood?</p></div>
        </div>
    </div>
</section>

<!-- ════════════ SUPPORT ════════════ -->
<section class="support" id="support">
    <div class="container">
        <div class="support-inner fade">
            <div class="support-ic"><i class="fas fa-heart"></i></div>
            <h2 class="sec-title">You Do Not Have to Handle Everything Alone</h2>
            <p class="txt">
                Sometimes reading stories helps you realize something important.
                You are not the only one thinking these things.<br><br>
                If you ever want to understand your thoughts better or talk to someone,
                WellMindly offers a safe space for reflection and support.
            </p>
            <div class="support-btns">
                <a href="#" class="sup-btn sup-primary"><i class="fas fa-clipboard-check"></i> Start Emotional Check-In</a>
                <a href="#" class="sup-btn sup-ghost"><i class="fas fa-comments"></i> Talk to a Counselor</a>
            </div>
        </div>
    </div>
</section>

<!-- ═══ Modal ═══ -->
<div class="modal-overlay" id="modal">
    <button class="modal-close" onclick="closeStory()"><i class="fas fa-times"></i></button>
    <div class="modal-box">
        <span class="s-label" id="mLabel">Story 01</span>
        <h1 class="s-title" id="mTitle"></h1>
        <div class="s-body" id="mBody"></div>
        <div class="s-foot">
            <button class="s-nav" onclick="navStory(-1)"><i class="fas fa-arrow-left"></i> Previous</button>
            <button class="s-nav" onclick="navStory(1)">Next <i class="fas fa-arrow-right"></i></button>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="toast" id="toast">
    <div class="toast-i"><i class="fas fa-check"></i></div>
    <span id="toastMsg">Your story has been submitted!</span>
</div>
<script>
/* ═══════════════════════════════════
   Stories Data
═══════════════════════════════════ */
const stories = {
    1:{t:"The Night Before Results",b:`<p>It is late.</p><p>Your result will come out tomorrow.</p><p>You try to distract yourself by watching videos.</p><p>But your mind keeps returning to one question.</p><p><em>What if I failed?</em></p><p>You realize how much this number on a screen suddenly feels connected to your entire future.</p>`},
    2:{t:"The Internship Post",b:`<p>Your phone lights up.</p><p>A friend just posted their internship success.</p><p>Everyone in the comments is congratulating them.</p><p>You type "congratulations" too.</p><p>Then you close the app slowly.</p><p>And wonder if your turn will ever come.</p>`},
    3:{t:"The Degree Doubt",b:`<p>It happened in the middle of a lecture.</p><p>Your professor was explaining something important.</p><p>But your mind asked a completely different question.</p><p><em>Did I choose the right degree?</em></p>`},
    4:{t:"The Silent Walk Back",b:`<p>You were just with friends.</p><p>Music was playing. Everyone was laughing.</p><p>Now you are walking back to your room alone.</p><p>And suddenly the night feels quieter than usual.</p>`},
    5:{t:"The Comparison Moment",b:`<p>You meet an old school friend.</p><p>They already have a job offer.</p><p>They sound confident about their future.</p><p>On the way back home you keep thinking about one question.</p><p><em>Am I falling behind?</em></p>`},
    6:{t:"The Library Thought",b:`<p>You look around the library.</p><p>Everyone looks focused.</p><p>Everyone looks like they know what they are doing.</p><p>You start wondering if you are the only one who feels confused.</p>`},
    7:{t:"The Motivation Crash",b:`<p>At the start of the semester you were determined.</p><p>You made schedules.</p><p>You set goals.</p><p>Now it is the middle of the semester.</p><p>Your energy disappeared somewhere along the way.</p>`},
    8:{t:"The Late Night Future Question",b:`<p>It is late at night.</p><p>Your mind suddenly starts thinking about life five years from now.</p><p>Where will you be?</p><p>You realize you do not know the answer.</p>`},
    9:{t:"The Group Project Silence",b:`<p>You had an idea during the meeting.</p><p>But you did not say it.</p><p>You were worried it might sound stupid.</p><p>Later someone suggested almost the same idea.</p><p>Everyone liked it.</p>`},
    10:{t:"The Pressure From Home",b:`<p>Your parents ask about your plans after graduation.</p><p>You say something confident.</p><p>But inside you wish someone could tell you what the right path is.</p>`},
    11:{t:"The Burnout Day",b:`<p>You sit down to study.</p><p>Your books are open.</p><p>Your mind feels empty.</p><p>Not distracted. Not lazy.</p><p><em>Just tired.</em></p>`},
    12:{t:"The Social Media Scroll",b:`<p>You open social media for a few minutes.</p><p>You close it feeling like everyone else is doing better than you.</p>`},
    13:{t:"The First Failure",b:`<p>You see the marks.</p><p>Lower than expected.</p><p>You feel like you disappointed yourself.</p><p>And maybe everyone else too.</p>`},
    14:{t:"The Friend Who Listens",b:`<p>You finally tell a friend how stressed you feel.</p><p>They do not give advice.</p><p>They just listen.</p><p>And somehow that feels enough.</p>`},
    15:{t:"The Graduation Question",b:`<p>Everyone is celebrating.</p><p>Photos. Smiles. Congratulations.</p><p>Later that night a quiet thought appears.</p><p><em>What happens now?</em></p>`},
    16:{t:"The Confidence Mask",b:`<p>People say you look confident.</p><p>They have no idea how often you doubt yourself.</p>`},
    17:{t:"The Career Fair",b:`<p>You walk past many company booths.</p><p>Everyone looks certain about their future.</p><p>You are still trying to figure yours out.</p>`},
    18:{t:"The Night You Realize Something",b:`<p>You have survived a lot of pressure already.</p><p>More than you give yourself credit for.</p>`},
    19:{t:"The Quiet Strength",b:`<p>You look back at the past few years.</p><p>All the stress. All the effort.</p><p>And realize something.</p><p><em>You are stronger than you thought.</em></p>`},
    20:{t:"The Realization",b:`<p>You read a story from another student.</p><p>It sounds exactly like something you experienced.</p><p>For the first time you feel something comforting.</p><p><em>Maybe I am not the only one.</em></p>`}
};
let cur = 1;

function openStory(id){
    cur = id;
    const s = stories[id];
    document.getElementById('mLabel').textContent = `Story ${String(id).padStart(2,'0')}`;
    document.getElementById('mTitle').textContent = s.t;
    document.getElementById('mBody').innerHTML = s.b;
    document.getElementById('modal').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeStory(){
    document.getElementById('modal').classList.remove('open');
    document.body.style.overflow = '';
}
function navStory(dir){
    cur += dir;
    if(cur < 1) cur = 20;
    if(cur > 20) cur = 1;
    openStory(cur);
}
document.addEventListener('keydown', e => {
    if(e.key==='Escape') closeStory();
    if(document.getElementById('modal').classList.contains('open')){
        if(e.key==='ArrowRight') navStory(1);
        if(e.key==='ArrowLeft') navStory(-1);
    }
});
document.getElementById('modal').addEventListener('click', e => {
    if(e.target === document.getElementById('modal')) closeStory();
});

/* ═══════════════════════════════════
   Carousel Engine
═══════════════════════════════════ */
class Carousel {
    constructor(wrapId, opts = {}){
        this.wrap = document.getElementById(wrapId);
        if(!this.wrap) return;
        this.track = this.wrap.querySelector('.carousel-track');
        this.slides = [...this.track.children];
        this.total = this.slides.length;
        this.idx = 0;
        this.perView = opts.perView || {1400:3, 768:2, 0:1};
        this.autoplay = opts.autoplay || 0;
        this.dotsId = opts.dotsId || null;
        this.progressId = opts.progressId || null;
        this.loop = opts.loop !== undefined ? opts.loop : true;

        this.leftBtn = this.wrap.querySelector('.arrow-left');
        this.rightBtn = this.wrap.querySelector('.arrow-right');

        this._getPerView();
        this._buildDots();
        this._updateProgress();
        this._bind();
        this._position();
        if(this.autoplay) this._startAuto();

        window.addEventListener('resize', ()=>{
            this._getPerView();
            this._buildDots();
            this._clampIdx();
            this._position();
            this._updateProgress();
        });
    }

    _getPerView(){
        const w = window.innerWidth;
        const breakpoints = Object.keys(this.perView).map(Number).sort((a,b)=>b-a);
        for(const bp of breakpoints){
            if(w >= bp){ this.visible = this.perView[bp]; break; }
        }
        this.maxIdx = Math.max(0, this.total - this.visible);
    }

    _clampIdx(){
        if(this.idx > this.maxIdx) this.idx = this.maxIdx;
        if(this.idx < 0) this.idx = 0;
    }

    _position(animate = true){
        if(!animate) this.track.classList.add('no-transition');
        const pct = (this.idx / this.total) * 100;
        this.track.style.transform = `translateX(-${pct}%)`;
        if(!animate) requestAnimationFrame(()=> this.track.classList.remove('no-transition'));
        this._updateDots();
        this._updateProgress();
    }

    _bind(){
        this.leftBtn?.addEventListener('click', ()=> this.prev());
        this.rightBtn?.addEventListener('click', ()=> this.next());

        /* Touch */
        let sx=0, dx=0, moving=false;
        const vp = this.wrap.querySelector('.carousel-viewport');
        vp.addEventListener('touchstart', e=>{ sx = e.touches[0].clientX; moving=true; this._stopAuto(); }, {passive:true});
        vp.addEventListener('touchmove', e=>{ if(moving) dx = e.touches[0].clientX - sx; }, {passive:true});
        vp.addEventListener('touchend', ()=>{
            if(Math.abs(dx)>40){ dx<0 ? this.next() : this.prev(); }
            dx=0; moving=false; if(this.autoplay) this._startAuto();
        });

        /* Mouse drag */
        let mouseDown=false, startX=0, dragDx=0;
        vp.addEventListener('mousedown', e=>{ mouseDown=true; startX=e.clientX; vp.style.cursor='grabbing'; this._stopAuto(); e.preventDefault(); });
        window.addEventListener('mousemove', e=>{ if(mouseDown){ dragDx = e.clientX - startX; }});
        window.addEventListener('mouseup', ()=>{
            if(mouseDown){
                if(Math.abs(dragDx)>40){ dragDx<0 ? this.next() : this.prev(); }
                dragDx=0; mouseDown=false; vp.style.cursor=''; if(this.autoplay) this._startAuto();
            }
        });

        /* Pause on hover */
        this.wrap.addEventListener('mouseenter', ()=> this._stopAuto());
        this.wrap.addEventListener('mouseleave', ()=>{ if(this.autoplay) this._startAuto(); });
    }

    next(){
        if(this.idx < this.maxIdx){ this.idx++; }
        else if(this.loop){ this.idx = 0; }
        this._position();
    }
    prev(){
        if(this.idx > 0){ this.idx--; }
        else if(this.loop){ this.idx = this.maxIdx; }
        this._position();
    }
    goTo(i){
        this.idx = Math.min(i, this.maxIdx);
        this._position();
    }

    _buildDots(){
        if(!this.dotsId) return;
        const dotsEl = document.getElementById(this.dotsId);
        dotsEl.innerHTML = '';
        const pages = this.maxIdx + 1;
        for(let i=0; i<pages; i++){
            const d = document.createElement('button');
            d.className = 'dot' + (i===this.idx?' active':'');
            d.addEventListener('click', ()=> this.goTo(i));
            dotsEl.appendChild(d);
        }
    }
    _updateDots(){
        if(!this.dotsId) return;
        const dots = document.getElementById(this.dotsId).children;
        [...dots].forEach((d,i)=> d.classList.toggle('active', i===this.idx));
    }
    _updateProgress(){
        if(!this.progressId) return;
        const bar = document.getElementById(this.progressId);
        const pct = this.maxIdx === 0 ? 100 : ((this.idx / this.maxIdx) * 100);
        bar.style.width = pct + '%';
    }

    _startAuto(){
        this._stopAuto();
        this._timer = setInterval(()=> this.next(), this.autoplay);
    }
    _stopAuto(){
        if(this._timer) clearInterval(this._timer);
    }
}

/* ═══ Init Carousels ═══ */
const featuredC = new Carousel('featuredCarousel', {
    perView: {1024:3, 768:2, 0:1},
    dotsId: 'featuredDots',
    autoplay: 5000
});

const amC = new Carousel('amCarousel', {
    perView: {1100:3, 700:2, 0:1},
    progressId: 'amProgress',
    autoplay: 6000
});

const thoughtC = new Carousel('thoughtCarousel', {
    perView: {1000:3, 600:2, 0:1},
    dotsId: 'thoughtDots',
    autoplay: 4500
});

const voiceC = new Carousel('voiceCarousel', {
    perView: {1200:4, 900:3, 600:2, 0:1},
    dotsId: 'voiceDots',
    autoplay: 5500
});

/* ═══ Form ═══ */
function submitStory(e){
    e.preventDefault();
    showToast('Your story has been submitted! Thank you for sharing. 💙');
    e.target.reset();
}

/* ═══ Toast ═══ */
function showToast(msg){
    const t = document.getElementById('toast');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(()=> t.classList.remove('show'), 3500);
}

/* ═══ Thought Share ═══ */
document.querySelectorAll('.th-card').forEach(c=>{
    c.addEventListener('click', ()=>{
        const txt = c.querySelector('p').textContent;
        if(navigator.clipboard){
            navigator.clipboard.writeText(txt).then(()=> showToast('Thought copied to clipboard!'));
        }
    });
});

/* ═══ Scroll Fade ═══ */
const obs = new IntersectionObserver(entries=>{
    entries.forEach(e=>{ if(e.isIntersecting) e.target.classList.add('vis'); });
}, {threshold:.12, rootMargin:'0px 0px -40px 0px'});
document.querySelectorAll('.fade').forEach(el=> obs.observe(el));

/* ═══ Smooth Anchor ═══ */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
    a.addEventListener('click', e=>{
        e.preventDefault();
        const t = document.querySelector(a.getAttribute('href'));
        if(t) t.scrollIntoView({behavior:'smooth', block:'start'});
        document.getElementById('navLinks').classList.remove('open');
    });
});
</script>
@endsection