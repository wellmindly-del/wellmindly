<!DOCTYPE html>
<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>WellMindly | Modular Dashboard</title>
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
            borderRadius: {"DEFAULT": "1rem", "lg": "1.5rem", "xl": "2rem", "full": "9999px"},
          },
        },
      }
    </script>
<style>
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
      .font-noto-serif { font-family: 'Noto Serif', serif; }
      .font-inter { font-family: 'Inter', sans-serif; }
      .bento-grid {
        display: grid;
        grid-template-columns: repeat(12, 1fr);
        gap: 1.5rem;
      }
    </style>
</head>
<body class="bg-surface text-on-surface font-body selection:bg-primary-fixed selection:text-on-primary-fixed antialiased">
<nav class="fixed top-0 w-full z-50 bg-background/80 backdrop-blur-md border-b border-outline-variant/20">
<div class="flex justify-between items-center w-full px-6 py-4 max-w-7xl mx-auto">
<div class="text-xl font-bold font-noto-serif text-on-surface">WellMindly</div>
<div class="hidden md:flex items-center space-x-6 text-sm font-medium">
<a class="text-on-surface/70 hover:text-primary transition-colors" href="#">Home</a>
<a class="text-on-surface/70 hover:text-primary transition-colors" href="#">Service</a>
<a class="text-on-surface/70 hover:text-primary transition-colors" href="#">About us</a>
<a class="text-on-surface/70 hover:text-primary transition-colors" href="#">Contact</a>
</div>
<div class="flex items-center gap-3">
<button class="px-4 py-2 text-primary font-medium text-sm rounded-full border border-primary/20 hover:bg-primary/5 transition-all">Dashboard</button>
<button class="px-4 py-2 bg-accent-yellow text-white rounded-full font-medium text-sm transition-all hover:shadow-md">Get Started</button>
</div>
</div>
</nav>
<main class="pt-24 pb-20 px-6 max-w-7xl mx-auto">
<div class="bento-grid">
<div class="col-span-12 lg:col-span-8 bg-surface-container rounded-xl p-8 lg:p-12 flex flex-col md:flex-row gap-8 items-center border border-outline-variant/10">
<div class="flex-1 order-2 md:order-1">
<h1 class="font-headline text-4xl lg:text-5xl text-primary font-bold mb-6 leading-tight">
                        You Don't Have to Carry It Alone.
                    </h1>
<p class="text-on-surface-variant mb-8 text-base lg:text-lg leading-relaxed">
                        WellMindly blends human care with smart tools to give you structured emotional support whenever you need it.
                    </p>
<button class="px-6 py-3 bg-accent-yellow text-white rounded-full font-semibold shadow-md hover:shadow-lg transition-all active:scale-95 inline-flex items-center gap-2">
                        Start Your 2 Minute Check In <span class="material-symbols-outlined text-sm">arrow_forward</span>
</button>
</div>
<div class="w-full md:w-1/3 order-1 md:order-2">
<img alt="Hero Illustration" class="w-full h-auto rounded-lg" src="https://lh3.googleusercontent.com/aida-public/AB6AXuB6nEoUySfbogeDpchGwU1kD75h0-VABs0gpmzsGTcHntiiEQ6iVx84ips5QizGrmJFAZhS6gDhBDCHAGZ3fhlX0udzI3yTdnqnvVUUGOKMyhWijbSVIKw5NTJk5WFagMjEatZjBu59SdBdR_25ks52VPNw9joKtmKIrEK05Ds_ZCu0NFsU6kbtl1lxFmmKKpzGJA2jrq5tzUhzF6khkPjLlC5cxQ0iQduL3HRqbEzZeuhF9zzGeyvUZbWS8Zc6ee-EHkOsk6wr1c8"/>
</div>
</div>
<div class="col-span-12 lg:col-span-4 bg-surface-container-low rounded-xl p-8 border border-outline-variant/10 flex flex-col justify-between">
<div>
<h2 class="font-headline text-2xl font-bold mb-4 text-on-surface">Our Vision</h2>
<p class="text-on-surface-variant text-sm leading-relaxed mb-6">
                        A future where emotional clarity is part of education. Seeking help should feel natural and safe, built into the everyday student experience.
                    </p>
</div>
<div class="flex justify-center">
<img alt="Vision Illustration" class="w-32 h-auto opacity-80" src="https://lh3.googleusercontent.com/aida-public/AB6AXuC5F0tsCOgQkorZFBb2a1nhnvxSwAEKhusm7h1Ag73QbfCJ_8khTqzReS1_KbUP73bMy8rhLv5hBxVu_1MlcC8uvtQa2UrLguq0ElNb1QInZIgQ9oa_yEREH7Qo3HlujtcPtNNglsIHwUh9QvRdY0Ql36u2SAC3U4fay4qYxP0dcTSaXtRfLZ4qcjL-IHXmIuc8qsDbQtb_lYm5Ey-Al07dRYDcu0sX1YFGyynKCZKN8ltJVBgAR_DU_5XQWb820JAXO2jWIUcuLyk"/>
</div>
</div>
<div class="col-span-12">
<div class="bg-accent-yellow py-3 px-6 rounded-xl flex items-center justify-center gap-4 shadow-sm">
<span class="material-symbols-outlined text-white">school</span>
<h2 class="text-white text-lg lg:text-xl font-headline italic font-medium">Designed for real student lives</h2>
</div>
</div>
<div class="col-span-12 lg:col-span-5 bg-surface-container-low rounded-xl p-8 border border-outline-variant/10">
<div class="flex items-center gap-3 mb-6">
<div class="w-10 h-10 bg-[#bfe3f1] rounded-lg flex items-center justify-center text-[#3e82a3]">
<span class="material-symbols-outlined">person</span>
</div>
<h3 class="text-2xl font-bold font-headline text-on-surface">For Students</h3>
</div>
<p class="text-sm text-on-surface-variant mb-6 italic">"Simple steps that make a real difference in your daily life."</p>
<ul class="space-y-3 mb-8">
<li class="flex items-center gap-3 text-sm font-medium text-on-surface-variant">
<span class="material-symbols-outlined text-[#3e82a3] text-sm">check_circle</span> Quick emotional check in
                    </li>
<li class="flex items-center gap-3 text-sm font-medium text-on-surface-variant">
<span class="material-symbols-outlined text-[#3e82a3] text-sm">check_circle</span> Guided tools for anxiety
                    </li>
<li class="flex items-center gap-3 text-sm font-medium text-on-surface-variant">
<span class="material-symbols-outlined text-[#3e82a3] text-sm">check_circle</span> Personal dashboards
                    </li>
<li class="flex items-center gap-3 text-sm font-medium text-on-surface-variant">
<span class="material-symbols-outlined text-[#3e82a3] text-sm">check_circle</span> Connect with a counselor
                    </li>
</ul>
<button class="w-full py-3 bg-[#bfe3f1] text-[#3e82a3] rounded-full font-bold hover:bg-[#aed8eb] transition-all">Explore tools</button>
</div>
<div class="col-span-12 lg:col-span-7 bg-surface-container rounded-xl p-8 border border-outline-variant/10">
<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
<div>
<h2 class="font-headline text-2xl font-bold text-on-surface">Safety and Ethics</h2>
<p class="text-xs text-on-surface-variant mt-1 uppercase tracking-wider font-semibold">Responsible by design</p>
</div>
<p class="text-xs text-on-surface-variant max-w-xs md:text-right">We are transparent about what we are, and what we are not.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-3">
<div class="p-3 bg-surface-container-lowest rounded-lg border border-outline-variant/5 flex items-center justify-between">
<span class="text-xs font-medium text-on-surface-variant">Non-medical wellness</span>
<span class="material-symbols-outlined text-accent-yellow text-sm">check_circle</span>
</div>
<div class="p-3 bg-surface-container-lowest rounded-lg border border-outline-variant/5 flex items-center justify-between opacity-60">
<span class="text-xs font-medium text-on-surface-variant">Psychiatric treatment</span>
<span class="material-symbols-outlined text-outline text-sm">cancel</span>
</div>
<div class="p-3 bg-surface-container-lowest rounded-lg border border-outline-variant/5 flex items-center justify-between opacity-60">
<span class="text-xs font-medium text-on-surface-variant">Emergency services</span>
<span class="material-symbols-outlined text-outline text-sm">cancel</span>
</div>
<div class="p-3 bg-surface-container-lowest rounded-lg border border-outline-variant/5 flex items-center justify-between">
<span class="text-xs font-medium text-on-surface-variant">Emotional support tools</span>
<span class="material-symbols-outlined text-accent-yellow text-sm">check_circle</span>
</div>
<div class="p-3 bg-surface-container-lowest rounded-lg border border-outline-variant/5 flex items-center justify-between">
<span class="text-xs font-medium text-on-surface-variant">Pathways for care</span>
<span class="material-symbols-outlined text-accent-yellow text-sm">check_circle</span>
</div>
<div class="p-3 bg-surface-container-lowest rounded-lg border border-outline-variant/5 flex items-center justify-between">
<span class="text-xs font-medium text-on-surface-variant">Ethical boundaries</span>
<span class="material-symbols-outlined text-accent-yellow text-sm">check_circle</span>
</div>
<div class="col-span-1 md:col-span-2 p-3 bg-surface-container-lowest rounded-lg border border-outline-variant/5 flex items-center justify-between">
<span class="text-xs font-medium text-on-surface-variant">Meaningful engagement over rushed interactions</span>
<span class="material-symbols-outlined text-accent-yellow text-sm">verified</span>
</div>
</div>
</div>
<div class="col-span-12 bg-primary rounded-xl p-10 lg:p-12 overflow-hidden relative flex flex-col md:flex-row items-center gap-10">
<div class="flex-1 relative z-10">
<h3 class="text-4xl lg:text-5xl font-bold font-headline text-white mb-6">You are not alone</h3>
<p class="text-white/80 text-lg leading-relaxed max-w-md">Join thousands of students who have found their balance through community and structure.</p>
</div>
<div class="w-full md:w-1/2 flex justify-end">
<img alt="Community Illustration" class="w-full max-w-md h-auto" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD-nx1Z7cdulFXSs6RZpVDiaiHhoXa2fNLRAS2tPh5wZeGpDHI3AirjRizMCKYxHVP8Qvt-tT_fwA_wHo8S5RLQpNZ0xdIBlSC4J34mGlGr2uODNWlXUuEpKmiq2tT_cPqal4JsBzTDM16x-JMJ4B_zKcMqcS8mX9Sdwtu31dlz87h0s7pmRx660WrUi954sJCazV5DXL4TddCpvjU5U2lR1GCSIDDBgZ1LNIo-2A0H7zg6qF1Mm9hblSmhpQ2AsDbn3PWML-9QPsY"/>
</div>
</div>
</div>
</main>
<footer class="w-full py-16 px-6 bg-surface-container-low border-t border-outline-variant/10">
<div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-6">
<div class="lg:col-span-7 bg-white rounded-xl p-10 border border-outline-variant/5 flex flex-col justify-between shadow-sm">
<div>
<div class="text-2xl font-bold font-headline text-primary mb-8 flex items-center gap-2">
                        well<span class="text-[#3e82a3]">mindly</span>
</div>
<div class="grid grid-cols-2 md:grid-cols-3 gap-8">
<div class="flex flex-col gap-3">
<span class="text-xs font-bold uppercase tracking-wider text-on-surface/40 mb-1">Company</span>
<a class="text-on-surface/70 hover:text-primary transition-colors text-sm" href="#">About</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-sm" href="#">Services</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-sm" href="#">Therapists</a>
</div>
<div class="flex flex-col gap-3">
<span class="text-xs font-bold uppercase tracking-wider text-on-surface/40 mb-1">Follow</span>
<a class="text-on-surface/70 hover:text-primary transition-colors text-sm" href="#">Instagram</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-sm" href="#">LinkedIn</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-sm" href="#">YouTube</a>
</div>
<div class="flex flex-col gap-3">
<span class="text-xs font-bold uppercase tracking-wider text-on-surface/40 mb-1">Legal</span>
<a class="text-on-surface/70 hover:text-primary transition-colors text-sm" href="#">Terms Of Use</a>
<a class="text-on-surface/70 hover:text-primary transition-colors text-sm" href="#">Privacy &amp; Policy</a>
</div>
</div>
</div>
<div class="text-on-surface/40 text-[10px] mt-12 flex justify-between items-center">
<span>© 2026 WellMindly. All Rights Reserved</span>
<div class="flex gap-4">
<span class="material-symbols-outlined text-sm">share</span>
<span class="material-symbols-outlined text-sm">lock</span>
</div>
</div>
</div>
<div class="lg:col-span-5 bg-primary rounded-xl p-10 flex flex-col justify-between shadow-md">
<h2 class="text-3xl lg:text-4xl font-headline text-white leading-tight font-bold">
                    Find Support, Guidance, and Balance.
                </h2>
<div class="mt-12">
<button class="w-full bg-white text-primary py-4 rounded-full font-bold text-lg hover:shadow-lg transition-all active:scale-[0.98]">
                        Find Support Now
                    </button>
<p class="text-white/60 text-center mt-4 text-xs">Start your journey today</p>
</div>
</div>
</div>
</footer>

</body></html>