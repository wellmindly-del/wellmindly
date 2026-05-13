<!DOCTYPE html>

<html class="scroll-smooth" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>WellMindly - Your Digital Sanctuary</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;family=Manrope:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "error": "#ba1a1a",
                        "surface-bright": "#fef8f3",
                        "on-background": "#1d1b19",
                        "secondary-fixed": "#e6deff",
                        "on-secondary-fixed": "#1c0957",
                        "tertiary-container": "#476e7a",
                        "outline": "#797581",
                        "on-primary": "#ffffff",
                        "secondary-container": "#bcaeff",
                        "surface-container-highest": "#e6e2dd",
                        "surface-variant": "#e6e2dd",
                        "surface": "#fef8f3",
                        "background": "#fef8f3",
                        "on-surface-variant": "#484550",
                        "primary": "#734700",
                        "on-primary-container": "#ffe5ca",
                        "surface-container-lowest": "#ffffff",
                        "secondary": "#61549e",
                        "on-secondary-fixed-variant": "#483b84",
                        "secondary-fixed-dim": "#cabeff",
                        "outline-variant": "#c9c4d2",
                        "surface-container-low": "#f8f3ee",
                        "on-tertiary-fixed": "#001f27",
                        "primary-container": "#945c00",
                        "on-tertiary-container": "#c6effd",
                        "error-container": "#ffdad6",
                        "inverse-surface": "#32302d",
                        "on-secondary": "#ffffff",
                        "surface-container-high": "#ece7e2",
                        "on-surface": "#1d1b19",
                        "on-error": "#ffffff",
                        "on-error-container": "#93000a",
                        "tertiary-fixed": "#c0e9f7",
                        "tertiary": "#2e5661",
                        "surface-dim": "#ded9d4",
                        "primary-fixed-dim": "#ffb960",
                        "tertiary-fixed-dim": "#a4cddb",
                        "inverse-primary": "#ffb960",
                        "on-tertiary-fixed-variant": "#244c57",
                        "inverse-on-surface": "#f5f0eb",
                        "on-primary-fixed": "#2b1700",
                        "on-secondary-container": "#4b3e87",
                        "primary-fixed": "#ffddb8",
                        "on-primary-fixed-variant": "#653e00",
                        "on-tertiary": "#ffffff",
                        "surface-tint": "#865300",
                        "surface-container": "#f2ede8"
                    },
                    fontFamily: {
                        "headline": ["Plus Jakarta Sans"],
                        "body": ["Manrope"],
                        "label": ["Manrope"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }
        .glass-nav {
            background: rgba(254, 248, 243, 0.8);
            backdrop-filter: blur(20px);
        }
    </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">
<nav class="fixed top-0 w-full z-50 glass-nav border-b border-surface-container-highest/30">
<div class="flex justify-between items-center px-8 py-4 max-w-7xl mx-auto">
<div class="text-2xl font-bold text-[#61549e] font-headline">WellMindly</div>
<div class="hidden md:flex items-center space-x-8 font-['Plus_Jakarta_Sans'] text-sm tracking-wide">
<a class="text-[#734700] font-semibold border-b-2 border-[#734700] pb-1" href="#">Home</a>
<div class="relative group">
<button class="flex items-center gap-1 text-[#1d1b19] opacity-80 hover:text-[#61549e] transition-colors py-1 font-semibold">
                        Services
                        <span class="material-symbols-outlined text-sm" data-icon="expand_more">expand_more</span>
</button>
<div class="absolute left-0 top-full pt-2 opacity-0 translate-y-2 pointer-events-none group-hover:opacity-100 group-hover:translate-y-0 group-hover:pointer-events-auto transition-all duration-200 z-50">
<div class="bg-surface border border-outline-variant shadow-xl rounded-xl py-2 min-w-[200px]">
<a class="block px-6 py-2.5 text-sm hover:bg-secondary-fixed-dim/30 hover:text-secondary transition-colors font-medium" href="#">Student Therapy</a>
<a class="block px-6 py-2.5 text-sm hover:bg-secondary-fixed-dim/30 hover:text-secondary transition-colors font-medium" href="#">Crisis Support</a>
<a class="block px-6 py-2.5 text-sm hover:bg-secondary-fixed-dim/30 hover:text-secondary transition-colors font-medium" href="#">Mindfulness Tools</a>
<a class="block px-6 py-2.5 text-sm hover:bg-secondary-fixed-dim/30 hover:text-secondary transition-colors font-medium" href="#">Workshops</a>
</div>
</div>
</div>
<a class="text-[#1d1b19] opacity-80 hover:text-[#61549e] transition-colors" href="#">About us</a>
<a class="text-[#1d1b19] opacity-80 hover:text-[#61549e] transition-colors" href="#">Contact</a>
<a class="text-[#1d1b19] opacity-80 hover:text-[#61549e] transition-colors" href="#">Blog</a>
</div>
<div class="flex items-center space-x-4">
<button class="text-sm font-semibold text-secondary">Dashboard</button>
<button class="bg-gradient-to-br from-primary to-primary-container text-on-primary px-6 py-2.5 rounded-full text-sm font-bold tracking-wider uppercase">Get Started</button>
</div>
</div>
</nav>
<main class="pt-16">
<section class="relative h-[80vh] min-h-[600px] w-full flex items-center justify-center overflow-hidden">
<img alt="Two people sitting comfortably on a soft beige sofa in a minimalist room, engaged in a supportive conversation" class="absolute inset-0 w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD8iEoLWgXrlZ0UwxH7JxIZKBLj9d7sbF6AEPfefuVPInNVwASqJ017yACWQcb-NtadkMExDrah8B0aMj-t4QLnkLsdOBSKoX2GwgPTtGqkoUYDoK5evMkxD7svfoelEJ_sT_COCqFrZt9BGbsub4M1O99RQMwBKO3XpZ3KL3YhoSv-JfUoBFFHOXb2rkAAbJ9GyJpIRCHknIROGm5CUjZMZoSdDyNK2hpW8vK2A95NN8dGJgepNtvZpLgWxQv2ne21fG3cG7oiOt8"/>
<div class="absolute inset-0 bg-black/40"></div>
<div class="relative z-10 max-w-4xl mx-auto px-8 text-center space-y-8">
<h1 class="font-headline text-5xl md:text-7xl font-extrabold text-white leading-[1.1] tracking-tight drop-shadow-md">
            You Don’t Have to Carry It Alone. 
        </h1>
<p class="text-xl md:text-2xl text-white/90 leading-relaxed max-w-2xl mx-auto drop-shadow-sm">
            A safe space for your mind. We blend compassionate human care with smart, proactive tools designed to support your mental well-being journey.
        </p>
<div class="pt-4">
<button class="bg-gradient-to-br from-primary to-primary-container text-on-primary px-10 py-5 rounded-full text-lg font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all">
                Start Your 2 Minute Check In
            </button>
</div>
</div>
</section>
<section class="bg-primary py-20">
<div class="w-full px-8 flex justify-center items-center">
<h2 class="font-headline text-3xl md:text-5xl font-bold text-on-primary-container tracking-tight text-center">
                    Designed for real student lives
                </h2>
</div>
</section>
<section class="w-full">
<div class="bg-tertiary-fixed py-24">
<div class="max-w-4xl mx-auto px-8 flex flex-col items-center">
<div class="w-full text-center mb-16">
<h3 class="font-headline text-4xl md:text-5xl font-bold text-tertiary mb-8">For Students</h3>
<div class="grid md:grid-cols-2 gap-8 text-left max-w-3xl mx-auto">
<div class="flex items-start gap-4">
<span class="material-symbols-outlined text-primary mt-1" data-icon="check_circle">check_circle</span>
<span class="text-lg font-medium">Daily emotional temperature checks</span>
</div>
<div class="flex items-start gap-4">
<span class="material-symbols-outlined text-primary mt-1" data-icon="check_circle">check_circle</span>
<span class="text-lg font-medium">Science-backed anxiety relief tools</span>
</div>
<div class="flex items-start gap-4">
<span class="material-symbols-outlined text-primary mt-1" data-icon="check_circle">check_circle</span>
<span class="text-lg font-medium">Personal progress dashboards</span>
</div>
<div class="flex items-start gap-4">
<span class="material-symbols-outlined text-primary mt-1" data-icon="check_circle">check_circle</span>
<span class="text-lg font-medium">Direct connection to student counselors</span>
</div>
</div>
<button class="mt-12 text-primary font-bold flex items-center gap-2 mx-auto group">
                            Explore all features <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform" data-icon="arrow_forward">arrow_forward</span>
</button>
</div>
</div>
</div>
<div class="bg-secondary py-24 text-on-secondary">
<div class="max-w-4xl mx-auto px-8 flex flex-col items-center text-center">
<h3 class="font-headline text-4xl md:text-6xl font-extrabold mb-8">You are not alone</h3>
<p class="text-secondary-fixed opacity-90 text-xl max-w-2xl mx-auto mb-16">
                        Join a community of thousands navigating the same challenges. Reach out, speak up, and find your balance.
                    </p>
<div class="w-full max-w-3xl rounded-[2rem] overflow-hidden shadow-2xl">
<img alt="A focused student sitting in a cozy library chair reading a thick book, soft purple atmospheric lighting" class="w-full h-auto" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCUvK0zVRRiy9m_FeltLuosrgG7NGyeeZ_O6LsGVV6GDk6jCDwkEOrrUfGipMhzKnBkTPSvPuriW_VGQ_6H7P-Eck5qFOe0ox2y0VQ3ELMd5Zeaw3npRzBNI8otV9s8BDjh4q07PB4LxbTfEOs7vNn5B8QVEVH2HiloKYxM6ce5G-RDkueVKcKa7Rc27mAdNMI8NefGaepuaXVzYrpXXui6BALKKWuXKl0mSpZTfLeksJZrjKwaB0OBpv1rn5MER7-D_VmKEcf9ruE"/>
</div>
</div>
</div>
</section>
<section class="bg-surface-container-low py-24">
<div class="max-w-4xl mx-auto px-8 flex flex-col items-center text-center space-y-12">
<div class="w-full overflow-hidden rounded-[3rem] shadow-xl">
<img alt="Group of diverse, smiling college students taking a joyful group selfie on a sunny university campus lawn" class="w-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuD6-TCeCcjWrhfyzWfy3XCeP73mF3Cb0Ol5QNTr2QXSf11lllceM7U_4fTX4otbHm0EDi_noxg2znJ_-nglPGpC0UWK7EnTZINvRuv6zboVK0Nij3HlUqq_5Cz6Vzkea5lc7AzAH2VV6SwgI8ZTWCqEBqJu0jbxe7PFJX8zoldPm0uy8ztIiqZXNAa1Xj75nnOvHyyXmK-SD0vhgtXbzdde_f75bISmb12LqTbplRzZBMsTwGpE7UNKW_MuPGHaCzDBhyJ4WGryH1w"/>
</div>
<div class="space-y-6">
<h2 class="font-headline text-4xl md:text-5xl font-bold text-primary">Our Vision</h2>
<p class="text-xl text-on-surface-variant leading-relaxed max-w-3xl mx-auto">
                        To build a world where mental wellness is a standard part of student life, not an afterthought. We're creating the infrastructure for emotional resilience, making professional support accessible, stigma-free, and seamlessly integrated into your daily routine.
                    </p>
<div class="pt-4">
<button class="bg-surface-container-highest text-on-surface px-10 py-4 rounded-full font-bold hover:bg-surface-variant transition-colors">
                            Learn About Our Mission
                        </button>
</div>
</div>
</div>
</section>
<section class="max-w-4xl mx-auto px-8 py-24">
<div class="text-center mb-16">
<h2 class="font-headline text-4xl font-bold mb-4">Safety and Ethics</h2>
<p class="text-on-surface-variant text-lg">Integrity and care are at the core of everything we do.</p>
</div>
<div class="space-y-4 max-w-2xl mx-auto">
<div class="bg-surface-container-low p-6 rounded-2xl flex items-center justify-between">
<span class="font-semibold text-lg">Non-medical mental wellness platform</span>
<span class="material-symbols-outlined text-primary text-3xl" data-icon="check_circle">check_circle</span>
</div>
<div class="bg-surface-container-low p-6 rounded-2xl flex items-center justify-between">
<span class="font-semibold text-lg">No clinical diagnoses or psychiatric treatment</span>
<span class="material-symbols-outlined text-error text-3xl" data-icon="cancel">cancel</span>
</div>
<div class="bg-surface-container-low p-6 rounded-2xl flex items-center justify-between">
<span class="font-semibold text-lg">Does not replace emergency services</span>
<span class="material-symbols-outlined text-error text-3xl" data-icon="cancel">cancel</span>
</div>
<div class="bg-surface-container-low p-6 rounded-2xl flex items-center justify-between">
<span class="font-semibold text-lg">Encrypted, private data handling</span>
<span class="material-symbols-outlined text-primary text-3xl" data-icon="check_circle">check_circle</span>
</div>
<div class="bg-surface-container-low p-6 rounded-2xl flex items-center justify-between">
<span class="font-semibold text-lg">Ethical AI and algorithmic transparency</span>
<span class="material-symbols-outlined text-primary text-3xl" data-icon="check_circle">check_circle</span>
</div>
</div>
</section>
<section class="w-full pb-24 px-8">
<div class="bg-secondary rounded-[3rem] p-16 md:p-32 text-center text-on-secondary max-w-7xl mx-auto">
<h2 class="font-headline text-4xl md:text-7xl font-extrabold mb-12 max-w-4xl mx-auto">
                    Find Support, Guidance, and Balance
                </h2>
<button class="bg-on-secondary text-secondary px-12 py-6 rounded-full text-2xl font-bold shadow-xl hover:scale-105 transition-transform">
                    Find Support Now
                </button>
</div>
</section>
</main>
<footer class="bg-[#f8f3ee] w-full pt-16 pb-8 border-t border-surface-container-highest">
<div class="grid grid-cols-1 md:grid-cols-4 gap-12 px-8 max-w-7xl mx-auto font-['Manrope'] text-sm leading-relaxed text-[#734700]">
<div class="space-y-6">
<div class="text-xl font-bold text-[#61549e]">WellMindly</div>
<p class="text-[#1d1b19] opacity-70">   Your digital sanctuary for mental well-being and proactive student care. </p>
<div class="flex gap-4">
<span class="material-symbols-outlined cursor-pointer hover:text-[#61549e]" data-icon="language">language</span>
<span class="material-symbols-outlined cursor-pointer hover:text-[#61549e]" data-icon="share">share</span>
<span class="material-symbols-outlined cursor-pointer hover:text-[#61549e]" data-icon="public">public</span>
</div>
</div>
<div class="space-y-4">
<h4 class="font-bold uppercase tracking-widest text-xs mb-6 opacity-60">Company</h4>
<ul class="space-y-3">
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">About Us</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Careers</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Privacy Policy</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Terms of Service</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-bold uppercase tracking-widest text-xs mb-6 opacity-60">Services</h4>
<ul class="space-y-3">
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Student Therapy</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Crisis Support</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Mindfulness Tools</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Workshops</a></li>
</ul>
</div>
<div class="space-y-4">
<h4 class="font-bold uppercase tracking-widest text-xs mb-6 opacity-60">Resources</h4>
<ul class="space-y-3">
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Support Center</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Blog</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Community Guidelines</a></li>
<li><a class="text-[#1d1b19] opacity-70 hover:opacity-100" href="#">Contact Support</a></li>
</ul>
</div>
</div>
<div class="max-w-7xl mx-auto px-8 mt-16 pt-8 border-t border-outline-variant/10 text-center">
<p class="text-[#1d1b19] opacity-50 text-xs">© 2026 WellMindly. Your Digital Sanctuary.</p>
</div>
</footer>
</body></html>