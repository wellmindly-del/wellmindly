<!DOCTYPE html>

<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>WellMindly | Cultivating Resilience</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif:wght@400;700&amp;family=Inter:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "inverse-surface": "#31302d",
              "primary": "#625290",
              "inverse-primary": "#cfbdff",
              "background": "#fcf9f4",
              "on-primary-fixed": "#200e4b",
              "on-surface-variant": "#49454f",
              "surface-tint": "#655592",
              "inverse-on-surface": "#f3f0eb",
              "on-tertiary": "#ffffff",
              "tertiary-fixed": "#f0e0cc",
              "surface-variant": "#e5e2dd",
              "on-secondary-container": "#576754",
              "on-tertiary-fixed-variant": "#4f4537",
              "on-error": "#ffffff",
              "secondary": "#536350",
              "on-tertiary-container": "#fffbff",
              "secondary-fixed-dim": "#baccb4",
              "tertiary": "#655a4b",
              "on-primary": "#ffffff",
              "on-error-container": "#93000a",
              "on-primary-fixed-variant": "#4c3d79",
              "error-container": "#ffdad6",
              "primary-container": "#7b6baa",
              "surface-bright": "#fcf9f4",
              "surface-container": "#f0ede8",
              "tertiary-container": "#7e7362",
              "primary-fixed": "#e8ddff",
              "primary-fixed-dim": "#cfbdff",
              "on-tertiary-fixed": "#221a0e",
              "outline-variant": "#cac4d0",
              "secondary-fixed": "#d6e8d0",
              "on-secondary-fixed": "#111f10",
              "surface": "#fcf9f4",
              "surface-container-lowest": "#ffffff",
              "on-secondary-fixed-variant": "#3b4b39",
              "on-primary-container": "#fffbff",
              "surface-container-low": "#f6f3ee",
              "tertiary-fixed-dim": "#d3c4b1",
              "outline": "#7a7580",
              "surface-container-highest": "#e5e2dd",
              "surface-dim": "#dcdad5",
              "surface-container-high": "#ebe8e3",
              "secondary-container": "#d3e5cd",
              "on-surface": "#1c1c19",
              "on-background": "#1c1c19",
              "error": "#ba1a1a",
              "on-secondary": "#ffffff",
              "accent-yellow": "#f1a93c"
            },
            fontFamily: {
              "headline": ["Noto Serif"],
              "body": ["Inter"],
              "label": ["Inter"]
            },
            borderRadius: {
              "DEFAULT": "1rem", 
              "lg": "2rem", 
              "xl": "3rem", 
              "2xl": "4rem",
              "full": "9999px"
            },
            animation: {
              'pulse-slow': 'pulse 6s cubic-bezier(0.4, 0, 0.6, 1) infinite',
              'float': 'float 6s ease-in-out infinite',
            },
            keyframes: {
              float: {
                '0%, 100%': { transform: 'translateY(0)' },
                '50%': { transform: 'translateY(-20px)' },
              }
            }
          },
        },
      }
    </script>
<style>
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
      }
      .font-noto-serif { font-family: 'Noto Serif', serif; }
      .font-inter { font-family: 'Inter', sans-serif; }
      .glass-card {
        background: rgba(255, 255, 255, 0.4);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.3);
      }
      .soft-shadow {
        box-shadow: 0 20px 50px -12px rgba(98, 82, 144, 0.08);
      }
    </style>
</head>
<body class="bg-surface text-on-surface font-body selection:bg-primary-fixed selection:text-on-primary-fixed overflow-x-hidden">
<!-- Abstract Background Elements -->
<div class="fixed inset-0 pointer-events-none -z-10 overflow-hidden">
<div class="absolute top-[-10%] right-[-5%] w-[40vw] h-[40vw] bg-primary/5 rounded-full blur-[100px] animate-pulse-slow"></div>
<div class="absolute bottom-[20%] left-[-10%] w-[50vw] h-[50vw] bg-accent-yellow/5 rounded-full blur-[120px] animate-pulse-slow" style="animation-delay: 2s;"></div>
</div>
<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-[#fcf9f4]/60 backdrop-blur-xl border-b border-on-surface/5">
<div class="flex justify-between items-center w-full px-8 py-5 max-w-7xl mx-auto">
<div class="text-2xl font-bold font-noto-serif text-[#1c1c19] tracking-tight">WellMindly</div>
<div class="hidden md:flex items-center space-x-10">
<a class="font-noto-serif text-base font-medium text-[#1c1c19]/80 hover:text-primary transition-all duration-300 relative group" href="#">
                    Home
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary transition-all duration-300 group-hover:w-full"></span>
</a>
<div class="relative group cursor-pointer">
<button class="flex items-center gap-1 font-noto-serif text-base font-medium text-[#1c1c19]/80 group-hover:text-primary transition-all duration-300">
                        Service <span class="material-symbols-outlined text-sm">expand_more</span>
</button>
</div>
<a class="font-noto-serif text-base font-medium text-[#1c1c19]/80 hover:text-primary transition-all duration-300" href="#">About us</a>
<a class="font-noto-serif text-base font-medium text-[#1c1c19]/80 hover:text-primary transition-all duration-300" href="#">Contact</a>
<a class="font-noto-serif text-base font-medium text-[#1c1c19]/80 hover:text-primary transition-all duration-300" href="#">Blog</a>
</div>
<div class="flex items-center gap-4">
<button class="px-7 py-2.5 bg-primary/10 text-primary rounded-full font-semibold hover:bg-primary hover:text-white transition-all duration-300 active:scale-95">Dashboard</button>
<button class="px-7 py-2.5 bg-accent-yellow text-white rounded-full font-semibold shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 active:scale-95">Get Started</button>
</div>
</div>
</nav>
<main class="">
<!-- Hero Section -->
<section class="relative px-8 py-24 md:py-40 max-w-7xl mx-auto">
<div class="grid md:grid-cols-2 gap-20 items-center">
<div class="relative z-10">
<h1 class="font-headline text-6xl md:text-8xl text-primary leading-[1.05] font-bold mb-10 tracking-tight">
                        You Don't Have to Carry It Alone.
                    </h1>
<p class="text-xl md:text-2xl text-on-surface-variant/80 mb-14 max-w-lg leading-relaxed font-light">
                        WellMindly blends human care with smart tools to give you structured emotional support whenever you need it.
                    </p>
<button class="group relative inline-flex items-center gap-3 px-10 py-5 bg-accent-yellow text-white rounded-full font-bold text-xl shadow-xl hover:shadow-2xl hover:-translate-y-1 transition-all duration-500 active:scale-95">
                        Start Your 2 Minute Check In
                        <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
</div>
<div class="relative animate-float">
<div class="absolute inset-0 bg-primary/5 rounded-full blur-3xl -z-10 scale-110"></div>
<img alt="Supportive Illustration" class="w-full h-auto drop-shadow-2xl" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6nEoUySfbogeDpchGwU1kD75h0-VABs0gpmzsGTcHntiiEQ6iVx84ips5QizGrmJFAZhS6gDhBDCHAGZ3fhlX0udzI3yTdnqnvVUUGOKMyhWijbSVIKw5NTJk5WFagMjEatZjBu59SdBdR_25ks52VPNw9joKtmKIrEK05Ds_ZCu0NFsU6kbtl1lxFmmKKpzGJA2jrq5tzUhzF6khkPjLlC5cxQ0iQduL3HRqbEzZeuhF9zzGeyvUZbWS8Zc6ee-EHkOsk6wr1c8"/>
</div>
</div>
</section>
<!-- Yellow Banner -->
<section class="px-8">
<div class="max-w-7xl mx-auto">
<div class="bg-accent-yellow py-10 rounded-[2.5rem] text-center shadow-xl relative overflow-hidden group">
<div class="absolute inset-0 bg-white/10 translate-y-full group-hover:translate-y-0 transition-transform duration-700"></div>
<h2 class="text-white text-4xl md:text-5xl font-headline italic font-medium relative z-10">Designed for real student lives</h2>
</div>
</div>
</section>
<!-- Feature Bento Grid -->
<section class="py-24 px-8">
<div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-12 gap-10">
<!-- Left Card: For Students -->
<div class="md:col-span-5 glass-card rounded-[3rem] p-12 flex flex-col h-full soft-shadow hover:translate-y-[-8px] transition-all duration-500">
<div class="w-16 h-16 bg-[#bfe3f1]/50 backdrop-blur rounded-2xl flex items-center justify-center mb-10">
<span class="material-symbols-outlined text-[#3e82a3] text-3xl">psychology</span>
</div>
<h3 class="text-4xl font-bold font-headline mb-6 text-on-surface">For Students</h3>
<p class="text-lg text-on-surface-variant mb-10 leading-relaxed">Simple steps that make a real difference in your daily life.</p>
<ul class="space-y-6 mb-12 flex-grow">
<li class="flex items-center gap-4 text-on-surface-variant group">
<span class="w-10 h-10 rounded-full bg-[#bfe3f1]/30 flex items-center justify-center transition-colors group-hover:bg-[#bfe3f1]">
<span class="material-symbols-outlined text-sm text-[#3e82a3]">check</span>
</span>
<span class="text-lg">Quick emotional check in</span>
</li>
<li class="flex items-center gap-4 text-on-surface-variant group">
<span class="w-10 h-10 rounded-full bg-[#bfe3f1]/30 flex items-center justify-center transition-colors group-hover:bg-[#bfe3f1]">
<span class="material-symbols-outlined text-sm text-[#3e82a3]">check</span>
</span>
<span class="text-lg">Guided tools for anxiety</span>
</li>
<li class="flex items-center gap-4 text-on-surface-variant group">
<span class="w-10 h-10 rounded-full bg-[#bfe3f1]/30 flex items-center justify-center transition-colors group-hover:bg-[#bfe3f1]">
<span class="material-symbols-outlined text-sm text-[#3e82a3]">check</span>
</span>
<span class="text-lg">Personal dashboards</span>
</li>
<li class="flex items-center gap-4 text-on-surface-variant group">
<span class="w-10 h-10 rounded-full bg-[#bfe3f1]/30 flex items-center justify-center transition-colors group-hover:bg-[#bfe3f1]">
<span class="material-symbols-outlined text-sm text-[#3e82a3]">check</span>
</span>
<span class="text-lg">Connect with a counselor</span>
</li>
</ul>
<button class="w-full py-5 bg-primary text-white rounded-full font-bold text-lg hover:bg-primary/90 shadow-lg hover:shadow-primary/20 transition-all active:scale-95">Explore tools</button>
</div>
<!-- Right Card: Illustration -->
<div class="md:col-span-7 bg-primary rounded-[3rem] p-12 relative overflow-hidden flex flex-col min-h-[550px] soft-shadow hover:translate-y-[-8px] transition-all duration-500">
<div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
<h3 class="text-4xl md:text-5xl font-bold font-headline text-white mb-8 relative z-10 leading-tight">You are not alone</h3>
<div class="mt-auto flex justify-end relative z-10">
<img alt="Individual student relaxing" class="w-4/5 h-auto object-contain drop-shadow-xl" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-nx1Z7cdulFXSs6RZpVDiaiHhoXa2fNLRAS2tPh5wZeGpDHI3AirjRizMCKYxHVP8Qvt-tT_fwA_wHo8S5RLQpNZ0xdIBlSC4J34mGlGr2uODNWlXUuEpKmiq2tT_cPqal4JsBzTDM16x-JMJ4B_zKcMqcS8mX9Sdwtu31dlz87h0s7pmRx660WrUi954sJCazV5DXL4TddCpvjU5U2lR1GCSIDDBgZ1LNIo-2A0H7zg6qF1Mm9hblSmhpQ2AsDbn3PWML-9QPsY"/>
</div>
</div>
</div>
</section>
<!-- Vision Section -->
<section class="py-4 px-8 bg-[#fff9f3]/80 relative overflow-hidden">
<div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-on-surface/5 to-transparent"></div>
<div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-24 items-center">
<div class="order-2 md:order-1 relative">
<div class="absolute inset-0 bg-accent-yellow/10 rounded-full blur-[100px] -z-10 scale-90"></div>
<img alt="Students group" class="w-full max-w-lg mx-auto drop-shadow-2xl" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC5F0tsCOgQkorZFBb2a1nhnvxSwAEKhusm7h1Ag73QbfCJ_8khTqzReS1_KbUP73bMy8rhLv5hBxVu_1MlcC8uvtQa2UrLguq0ElNb1QInZIgQ9oa_yEREH7Qo3HlujtcPtNNglsIHwUh9QvRdY0Ql36u2SAC3U4fay4qYxP0dcTSaXtRfLZ4qcjL-IHXmIuc8qsDbQtb_lYm5Ey-Al07dRYDcu0sX1YFGyynKCZKN8ltJVBgAR_DU_5XQWb820JAXO2jWIUcuLyk"/>
</div>
<div class="order-1 md:order-2">
<h2 class="font-headline text-5xl md:text-7xl font-bold mb-10 tracking-tight text-on-surface">Our Vision</h2>
<p class="text-2xl leading-relaxed text-on-surface-variant/90 max-w-xl font-light">
                        A future where emotional clarity is part of education. Seeking help should feel natural and safe, built into the everyday student experience.
                    </p>
<div class="mt-12 h-0.5 w-24 bg-accent-yellow"></div>
</div>
</div>
</section>
<!-- Safety & Ethics Section -->
<section class="py-40 px-8 bg-surface relative">
<div class="max-w-4xl mx-auto text-center mb-24">
<h2 class="font-headline text-5xl md:text-7xl font-bold mb-8 tracking-tight">Safety and Ethics</h2>
<p class="text-on-surface-variant text-xl md:text-2xl font-light max-w-2xl mx-auto">Built with responsibility at the core. We are entirely transparent about what we are, and what we are not.</p>
</div>
<div class="max-w-4xl mx-auto grid gap-6">
<!-- Ethics Item -->
<div class="flex items-center justify-between p-7 bg-white/80 rounded-2xl border border-on-surface/5 shadow-sm hover:shadow-md hover:border-primary/20 transition-all duration-300">
<span class="text-xl font-medium text-on-surface/80">Non-medical mental wellness platform</span>
<span class="material-symbols-outlined text-primary text-3xl">check_circle</span>
</div>
<div class="flex items-center justify-between p-7 bg-white/80 rounded-2xl border border-on-surface/5 shadow-sm transition-all duration-300">
<span class="text-xl font-medium text-on-surface/80">Diagnoses or psychiatric treatment</span>
<span class="material-symbols-outlined text-on-surface/80 text-3xl">cancel</span>
</div>
<div class="flex items-center justify-between p-7 bg-white/80 rounded-2xl border border-on-surface/5 shadow-sm transition-all duration-300">
<span class="text-xl font-medium text-on-surface/80">Replaces emergency services</span>
<span class="material-symbols-outlined text-on-surface/80 text-3xl">cancel</span>
</div>
<div class="flex items-center justify-between p-7 bg-white/80 rounded-2xl border border-on-surface/5 shadow-sm hover:shadow-md hover:border-primary/20 transition-all duration-300">
<span class="text-xl font-medium text-on-surface/80">Structured emotional support &amp; tools</span>
<span class="material-symbols-outlined text-primary text-3xl">check_circle</span>
</div>
<div class="flex items-center justify-between p-7 bg-white/80 rounded-2xl border border-on-surface/5 shadow-sm hover:shadow-md hover:border-primary/20 transition-all duration-300">
<span class="text-xl font-medium text-on-surface/80">Clear pathways for additional care</span>
<span class="material-symbols-outlined text-primary text-3xl">check_circle</span>
</div>
<div class="flex items-center justify-between p-7 bg-white/80 rounded-2xl border border-on-surface/5 shadow-sm hover:shadow-md hover:border-primary/20 transition-all duration-300">
<span class="text-xl font-medium text-on-surface/80">Consent, privacy, and ethical boundaries</span>
<span class="material-symbols-outlined text-primary text-3xl">check_circle</span>
</div>
<div class="flex items-center justify-between p-7 bg-white/80 rounded-2xl border border-on-surface/5 shadow-sm hover:shadow-md hover:border-primary/20 transition-all duration-300">
<span class="text-xl font-medium text-on-surface/80">Meaningful engagement over rushed interactions</span>
<span class="material-symbols-outlined text-primary text-3xl">check_circle</span>
</div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="w-full py-24 px-8 bg-surface-container-low/50 relative overflow-hidden">
<div class="max-w-7xl mx-auto grid md:grid-cols-12 gap-10">
<!-- Left Card -->
<div class="md:col-span-7 glass-card rounded-[3rem] p-16 flex flex-col justify-between soft-shadow min-h-[500px]">
<div class="space-y-16">
<div class="text-4xl font-bold font-noto-serif text-primary flex items-center gap-2">
                        well<span class="text-[#3e82a3]">mindly</span>
</div>
<div class="grid grid-cols-3 gap-12">
<div class="flex flex-col gap-5">
<h4 class="text-xs font-bold uppercase tracking-widest text-on-surface/40 mb-2">Company</h4>
<a class="text-on-surface/70 hover:text-primary transition-colors text-base font-medium" href="#">About</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-base font-medium" href="#">Services</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-base font-medium" href="#">Therapists</a>
</div>
<div class="flex flex-col gap-5">
<h4 class="text-xs font-bold uppercase tracking-widest text-on-surface/40 mb-2">Social</h4>
<a class="text-on-surface/70 hover:text-primary transition-colors text-base font-medium" href="#">Instagram</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-base font-medium" href="#">Facebook</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-base font-medium" href="#">LinkedIn</a>
</div>
<div class="flex flex-col gap-5">
<h4 class="text-xs font-bold uppercase tracking-widest text-on-surface/40 mb-2">Legal</h4>
<a class="text-on-surface/70 hover:text-primary transition-colors text-base font-medium" href="#">Terms</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-base font-medium" href="#">Privacy</a>
</div>
</div>
</div>
<div class="text-on-surface/30 text-sm mt-16 font-medium">
                    © 2026 WellMindly. All Rights Reserved
                </div>
</div>
<!-- Right Card -->
<div class="md:col-span-5 bg-primary rounded-[3rem] p-16 flex flex-col justify-between min-h-[500px] soft-shadow relative overflow-hidden group">
<div class="absolute inset-0 bg-white/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
<h2 class="text-4xl md:text-4xl font-headline text-white leading-[1.1] font-bold tracking-tight">
                    Find Support, Guidance, and Balance.
                </h2>
<div class="mt-auto">
<button class="w-full bg-white text-primary py-6 rounded-full font-bold text-xl hover:shadow-2xl hover:bg-white/95 transition-all active:scale-95">
                        Find Support Now
                    </button>
</div>
</div>
</div>
</footer>
</body></html>