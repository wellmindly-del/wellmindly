{{-- =============================================
     FILE: resources/views/homenew/template/layout.blade.php
     Master Layout with Header/Footer includes
     ============================================= --}}
<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @include('homenew.template.metadata')
    <title>@yield('title', 'Mindly - Empowering Transformation from Within')</title>
    @yield('metadata')
    @stack('styles')
	
	<style>
        	
        	/* Additional page-specific styles */
        .custom-btn {
            background-color: #13b9dd;
            color: white;
            padding: 8px 20px;
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .custom-btn:hover {
            background-color: #6ac5ca;
        }
        
        
        .ab-stats {
            background: #fff;
            padding: 48px 60px;
            display: flex;
            justify-content: center;
            gap: 0;
            max-width: 1160px;
            margin: 0 auto;
           /* border-top: 1px solid #e8f0f0;
            border-bottom: 1px solid #e8f0f0; */
        }
        .ab-stat {
            flex: 1;
            text-align: center;
            padding: 0 24px;
          /*  border-right: 1px solid #e8f0f0; */
        }
        .ab-stat:last-child { border-right: none; }
        .ab-stat-num {
        	font-family: 'Newsreader', serif;
            font-size: 2.4rem;
        	font-style: italic;
            font-weight: 500;
            color: #18777b;
            line-height: 1;
            margin-bottom: 8px;
        }
        .ab-stat-lbl {
            font-size: 0.55rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        	color: #717a7a;
        }
        
        @media (max-width: 1024px) {
            .ab-stats  { padding: 40px; }
        }
        @media (max-width: 860px) {
            .ab-stats  { flex-wrap: wrap; padding: 32px 24px; gap: 24px; }
            .ab-stat   { flex: 0 0 45%; border-right: none; }
        }
/* ══════════════════════════════════════════
   MOBILE NAV — New Design
   Prefix: mn-
══════════════════════════════════════════ */
 
     .popup {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 15px 20px;
      border-radius: 5px;
      color: #fff;
      font-weight: bold;
      display: none;
      z-index: 99999;
      animation: fadeInOut 3s forwards;
    }
    .success { background: #28a745; }  
    .error   { background: #dc3545; } 

    @keyframes fadeInOut {
      0% { opacity: 0; transform: translateY(-20px); }
      10% { opacity: 1; transform: translateY(0); }
      90% { opacity: 1; }
      100% { opacity: 0; transform: translateY(-20px); }
    }
	
	
	
/* Overlay base */
.mobile-nav {
    display: none;
    flex-direction: column;
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: 300;
    font-family: 'DM Sans', sans-serif;
    overflow: hidden;
    background: #fff;
}
.mobile-nav.open {
    display: flex;
    animation: mnSlideIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) both;
}
 
@keyframes mnSlideIn {
    from { opacity: 0; transform: translateX(100%); }
    to   { opacity: 1; transform: translateX(0); }
}
 
/* ── Top brand bar ── */
.mn-top {
    background: #035c59;
    padding: 20px 20px 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-shrink: 0;
}
 
.mn-logo { line-height: 1; }
 
.mn-logo-top {
    font-size: 12px;
    font-weight: 800;
    color: rgba(255,255,255,0.85);
    display: flex;
    align-items: center;
    gap: 3px;
}
.mn-logo-dot {
    width: 5px; height: 5px;
    background: #f5a623;
    border-radius: 50%;
    display: inline-block;
    margin-bottom: -2px;
}
.mn-logo-bottom {
    font-size: 26px;
    font-weight: 900;
    color: #fff;
    letter-spacing: -0.5px;
    margin-top: -3px;
}
 
.mn-close {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.2);
    color: #fff;
    font-size: 18px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    transition: background 0.2s;
    flex-shrink: 0;
}
.mn-close:hover { background: rgba(255,255,255,0.25); }
 
/* ── Scrollable links area ── */
.mn-links {
    flex: 1;
    overflow-y: auto; 
    padding: 6px 0 0;
    -webkit-overflow-scrolling: touch;
}
 
/* ── Each nav link ── */
.mn-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 13px 20px;
    font-size: 15px;
    font-weight: 500;
    color: #1a3a3a;
    text-decoration: none !important;
    border-bottom: 1px solid #f4f8f8;
    transition: background 0.15s;
    cursor: pointer;
    background: #fff;
    width: 100%;
    border-left: none;
    border-right: none;
    border-top: none;
    font-family: 'DM Sans', sans-serif;
}
.mn-link:active,
.mn-link:hover { background: #f5fbfb; }
 
.mn-link-left {
    display: flex;
    align-items: center;
    gap: 12px;
}
 
/* Colored icon box */
.mn-link-icon {
    width: 34px; height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.ic-home    { background: #e8f8f4; color: #035c59; }
.ic-service { background: #edf5ff; color: #2563eb; }
.ic-about   { background: #fef3e8; color: #d97706; }
.ic-contact { background: #fce8f0; color: #e11d69; }
.ic-reg     { background: #f0eeff; color: #7c3aed; }
.ic-blog    { background: #e8faf0; color: #059669; }
 
.mn-link-label {
    font-size: 15px;
    font-weight: 500;
    color: #1a3a3a;
}
 
.mn-link-arrow {
    font-size: 18px;
    color: #c8dede;
    line-height: 1;
}
 
/* ── Dropdown wrapper ── */
.mn-dropdown { width: 100%; }
 
/* Arrow rotate when open */
.mn-dropdown.open .mn-arrow-icon {
    transform: rotate(90deg);
    color: #13b9dd;
}
.mn-arrow-icon {
    transition: transform 0.2s ease, color 0.2s;
}
 
/* ── Submenu ── */
.mn-sub {
    display: none;
    flex-direction: column;
    background: #f8fbfb;
    border-bottom: 1px solid #eef4f4;
    animation: mnSubOpen 0.2s ease both;
}
.mn-dropdown.open .mn-sub { display: flex; }
 
@keyframes mnSubOpen {
    from { opacity: 0; transform: translateY(-6px); }
    to   { opacity: 1; transform: translateY(0); }
}
 
.mn-sub-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 20px 12px 66px;
    font-size: 13.5px;
    color: #3d6060;
    border-bottom: 1px solid #f0f5f5;
    text-decoration: none !important;
    transition: background 0.15s;
    font-family: 'DM Sans', sans-serif;
}
.mn-sub-item:last-child { border-bottom: none; }
.mn-sub-item:hover { background: #eef8f8; color: #035c59; }
 
.mn-sub-dot {
    width: 6px; height: 6px;
    background: #13b9dd;
    border-radius: 50%;
    flex-shrink: 0;
}
 
/* ── Bottom action buttons ── */
.mn-actions {
    padding: 16px 20px 32px;
    display: flex;
    flex-direction: column;
    gap: 10px;
    border-top: 1px solid #eef4f4;
    flex-shrink: 0;
    background: #fff;
}
 
/* Login button + its dropdown */
.mn-login-dropdown { width: 100%; }
 
.mn-btn-login {
    width: 100%;
    padding: 13px 18px;
    border-radius: 12px;
    border: 1.5px solid #c8e0e0;
    background: #fff;
    font-size: 14px;
    font-weight: 600;
    color: #035c59;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    text-align: center;
    transition: background 0.2s, border-color 0.2s;
    display: block;
}
.mn-btn-login:hover { background: #f0fafa; border-color: #13b9dd; }
 
/* Login submenu — appears above the button */
.mn-login-sub {
    border-radius: 12px;
    border: 1.5px solid #e0eaea;
    overflow: hidden;
    margin-bottom: 4px;
}
.mn-login-dropdown.open .mn-login-sub { display: flex; }
.mn-login-sub .mn-sub-item {
    padding: 12px 16px;
}
 
/* Get Started button */
.mn-btn-start {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    padding: 14px 18px;
    border-radius: 12px;
    border: none;
    background: #035c59;
    font-size: 14px;
    font-weight: 600;
    color: #fff;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    text-decoration: none !important;
    transition: background 0.2s;
}
.mn-btn-start:hover { background: #13b9dd; }
 
.mn-btn-arrow {
    width: 24px; height: 24px;
    background: rgba(255,255,255,0.2);
    border-radius: 7px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
}

/* Floating Help Button */
.floating-help-btn {
    position: fixed;
    bottom: 25px;
    right: 25px;
    z-index: 9999;

    display: flex;
    align-items: center;
    gap: 10px;

    background: linear-gradient(135deg, #13b9dd, #035c59);
    color: #fff;

    padding: 12px 18px;
    border-radius: 50px;

    text-decoration: none;
    font-weight: 600;
    font-size: 14px;

    box-shadow: 0 10px 25px rgba(0,0,0,0.2);

    transition: all 0.3s ease;
    animation: pulseHelp 2s infinite;
}

/* Hover effect */
.floating-help-btn:hover {
    transform: translateY(-3px) scale(1.05);
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

/* Icon style */
.help-icon {
    font-size: 18px;
}

/* Pulse animation */
@keyframes pulseHelp {
    0% {
        box-shadow: 0 0 0 0 rgba(19,185,221,0.6);
    }
    70% {
        box-shadow: 0 0 0 15px rgba(19,185,221,0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(19,185,221,0);
    }
}

/* Mobile responsive */
@media (max-width: 768px) {
    .floating-help-btn {
        bottom: 15px;
        right: 15px;
        padding: 10px 14px;
        font-size: 13px;
    }

    .help-text {
        display: none; /* mobile pe sirf icon */
    }
}
</style>


</head>
<body>

    {{-- Global Mobile Nav Overlay (used by header) --}}
{{-- =============================================
     Mobile Nav — Replace karo layout.blade.php mein
     Purana: <div class="mobile-nav" id="mobileNav"> ... </div>
     Naya: Yeh div
     ============================================= --}}

{{-- =============================================
     Mobile Nav — Updated with new nav order
     ============================================= --}}
<div class="mobile-nav" id="mobileNav">

    {{-- Top teal brand bar --}}
    <div class="mn-top">
        <div class="mn-logo">
            <div class="mn-logo-top">well<span class="mn-logo-dot"></span></div>
            <div class="mn-logo-bottom">mindly</div>
        </div>
        <button class="mn-close" onclick="closeMobile()" aria-label="Close menu">✕</button>
    </div>

    {{-- Nav Links — New Order --}}
    <div class="mn-links">

        <a href="{{ route('wellmindly') }}" class="mn-link" onclick="closeMobile()">
            <div class="mn-link-left">
                <div class="mn-link-icon ic-home">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                        <polyline points="9 22 9 12 15 12 15 22"/>
                    </svg>
                </div>
                <span class="mn-link-label">Home</span>
            </div>
            <span class="mn-link-arrow">›</span>
        </a>

        <a href="{{ route('service.new') }}" class="mn-link" onclick="closeMobile()">
            <div class="mn-link-left">
                <div class="mn-link-icon ic-service">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <span class="mn-link-label">How It Works</span>
            </div>
            <span class="mn-link-arrow">›</span>
        </a>

        <a href="{{ route('talkmindly') }}" class="mn-link" onclick="closeMobile()">
            <div class="mn-link-left">
                <div class="mn-link-icon ic-reg" style="background:#e0f2fe; color:#0284c7;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                    </svg>
                </div>
                <span class="mn-link-label">TalkMindly</span>
            </div>
            <span class="mn-link-arrow">›</span>
        </a>

        <a href="{{ route('for-universities') }}" class="mn-link" onclick="closeMobile()">
            <div class="mn-link-left">
                <div class="mn-link-icon ic-about" style="background:#fef3c7; color:#d97706;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c0 2 2 3 6 3s6-1 6-3v-5"/>
                    </svg>
                </div>
                <span class="mn-link-label">For Universities</span>
            </div>
            <span class="mn-link-arrow">›</span>
        </a>

        <a href="{{ route('about') }}" class="mn-link" onclick="closeMobile()">
            <div class="mn-link-left">
                <div class="mn-link-icon ic-about">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M5.5 20a7 7 0 0 1 13 0"/>
                    </svg>
                </div>
                <span class="mn-link-label">About</span>
            </div>
            <span class="mn-link-arrow">›</span>
        </a>

        <a href="{{ route('blogs') }}" class="mn-link" onclick="closeMobile()">
            <div class="mn-link-left">
                <div class="mn-link-icon ic-blog">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9"/>
                        <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                    </svg>
                </div>
                <span class="mn-link-label">Reflections</span>
            </div>
            <span class="mn-link-arrow">›</span>
        </a>

        <a href="{{ route('contact') }}" class="mn-link" onclick="closeMobile()">
            <div class="mn-link-left">
                <div class="mn-link-icon ic-contact">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3.08 4.18 2 2 0 0 1 5.07 2h3a2 2 0 0 1 2 1.72c.13 1 .37 1.97.72 2.9a2 2 0 0 1-.45 2.11L9.09 9.91a16 16 0 0 0 6 6l1.18-1.18a2 2 0 0 1 2.11-.45c.93.35 1.9.59 2.9.72A2 2 0 0 1 22 16.92z"/>
                    </svg>
                </div>
                <span class="mn-link-label">Contact</span>
            </div>
            <span class="mn-link-arrow">›</span>
        </a>

        {{-- Registration moved to secondary — inside Login dropdown --}}
    </div>{{-- END .mn-links --}}

    {{-- Bottom Buttons --}}
    <div class="mn-actions">

        {{-- Login Dropdown — includes Registrations too --}}
        <div class="mn-dropdown mn-login-dropdown">
              @if(Auth::guard('university')->check())
                    <a class="mn-btn-login mn-dropdown-toggle" style="background: #13b9dd; color:white;" href="{{ route('university.dashboard') }}">🏠 Dashboard</a>
                @elseif(auth()->check())
                    @if(auth()->user()->role == 'admin')
                        <a class="mn-btn-login mn-dropdown-toggle" style="background: #13b9dd; color:white;" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @elseif(auth()->user()->role == 'therapist')
                        <a class="mn-btn-login mn-dropdown-toggle" style="background: #13b9dd; color:white;" href="{{ route('therapist.dashboard') }}">Dashboard</a>
                    @elseif(auth()->user()->role == 'user')
                        <a class="mn-btn-login mn-dropdown-toggle" style="background: #13b9dd; color:white;" href="{{ route('customer.dashboard') }}">Dashboard</a>
                    @else
                        <form method="post" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="nav-link login-btn nav-btn">Logout</button>
                        </form>
                    @endif
                @else

            <button class="mn-btn-login mn-dropdown-toggle" onclick="toggleMnDropdown(this)">
                Login &nbsp;▾
            </button>
            <div class="mn-sub mn-login-sub"> 
                <a href="{{ route('login') }}" class="mn-sub-item" onclick="closeMobile()">
                    <span class="mn-sub-dot"></span>Counsellor Login
                </a>
                <a href="{{ route('login') }}" class="mn-sub-item" onclick="closeMobile()">
                    <span class="mn-sub-dot"></span>Customer Login
                </a>
                <a href="{{ route('university.login') }}" class="mn-sub-item" onclick="closeMobile()">
                    <span class="mn-sub-dot"></span>University Login
                </a>
                <div style="border-top:1px solid #e0eaea; margin:4px 0;"></div>
                <a href="{{ route('customer-registration-form') }}" class="mn-sub-item" onclick="closeMobile()">
                    <span class="mn-sub-dot"></span>Customer Registration
                </a>
                <a href="{{ route('therapist-registration-form') }}" class="mn-sub-item" onclick="closeMobile()">
                    <span class="mn-sub-dot"></span>Counsellor Registration
                </a>
            </div>
            @endif
        </div>



        <a href="{{ route('participation.consent') }}" class="mn-btn-start" onclick="closeMobile()" style="color:white;">
            Start 2-Minute Check-In 
            <span class="mn-btn-arrow">→</span>
        </a>

    </div>

</div>{{-- END .mobile-nav --}}
<div id="popup" class="popup"></div>
    {{-- Main Header --}}
    @include('homenew.template.header')

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Main Footer --}}
    @include('homenew.template.footer')

    {{-- Core Scripts --}}
	
	    <script>
    @if (session('success'))
         showPopup('success', ' {{ session('success') }}')
    @endif
    @if (session('error'))
         showPopup('error', ' {{ session('error') }}')
    @endif
    function showPopup(type, message) {
        const popup = document.getElementById('popup');
        popup.className = 'popup ' + type;
        popup.innerText = message;
        popup.style.display = 'block';
        setTimeout(() => popup.style.display = 'none', 3000);
    }
   
  </script>
  
	<script>
function toggleMnDropdown(el) {
    // el is the toggle button/div
    const parent = el.closest('.mn-dropdown');
    const isOpen = parent.classList.contains('open');
    // Close all other dropdowns
    document.querySelectorAll('.mn-dropdown.open').forEach(d => d.classList.remove('open'));
    // Toggle current
    if (!isOpen) parent.classList.add('open');
}
</script>
    <script>
        // Mobile nav functions
        function toggleMobile() {
            document.getElementById('mobileNav').classList.toggle('open');
            document.body.style.overflow = document.getElementById('mobileNav').classList.contains('open') ? 'hidden' : '';
        }
        function closeMobile() {
            document.getElementById('mobileNav').classList.remove('open');
            document.body.style.overflow = '';
        }
        document.getElementById('mobileNav')?.addEventListener('click', function(e) {
            if (e.target === this) closeMobile();
        });

        // Scroll reveal
        const revs = document.querySelectorAll('.reveal');
        const io = new IntersectionObserver((entries) => {
            entries.forEach((e, i) => {
                if (e.isIntersecting) {
                    setTimeout(() => e.target.classList.add('vis'), i * 75);
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.08 });
        revs.forEach(r => io.observe(r));

        // Nav active on scroll
        // const sects = document.querySelectorAll('section[id], footer[id]');
        // const navAs = document.querySelectorAll('.nav-links a');
        // window.addEventListener('scroll', () => {
            // let cur = '';
            // sects.forEach(s => { if (scrollY >= s.offsetTop - 140) cur = s.id; });
            // navAs.forEach(a => {
                // a.classList.toggle('active', a.getAttribute('href') === '#' + cur);
            // });
        // }, { passive: true });

        // Desktop dropdown on mobile click
        document.querySelectorAll('.dropdown > .nav-links')?.forEach(item => {
            item.addEventListener('click', function(e) {
                if (window.innerWidth < 768) {
                    e.preventDefault();
                    this.parentElement.classList.toggle('active');
                }
            });
        });

        // Mobile dropdown toggle
        function toggleMobileDropdown(e, el) {
            e.preventDefault();
            const parent = el.parentElement;
            document.querySelectorAll('.mobile-dropdown').forEach(item => {
                if (item !== parent) item.classList.remove('active');
            });
            parent.classList.toggle('active');
        }
    </script>
	
	
<script>

function changeState(countrySelect) {

    if (!countrySelect.value) return;



    var formData = new FormData();

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 

                    || document.querySelector('input[name="_token"]')?.value;

    if(csrfToken) formData.append('_token', csrfToken);



    formData.append('type', 'state');

    formData.append('iso', countrySelect.value);



    fetch("{{ route('getajaxdataregistration') }}", {

        method: 'POST',

        body: formData,

        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }

    })

    .then(res => res.json())

    .then(data => {

        if(data.success && data.data.states){

            let stateSelect = document.getElementById("state");

            stateSelect.innerHTML = '<option value="">-- Select State --</option>';

            data.data.states.forEach(state => {

                let option = document.createElement("option");

                option.value = state.iso2;

                option.textContent = state.name;

                stateSelect.appendChild(option);

            });

            // Clear city dropdown

            document.getElementById("city").innerHTML = '<option value="">-- Select City --</option>';

        }

    })

    .catch(err => console.error(err));

}



function changeCity(stateSelect) {

    if (!stateSelect.value) return;



    var formData = new FormData();

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 

                    || document.querySelector('input[name="_token"]')?.value;

    if(csrfToken) formData.append('_token', csrfToken);



    formData.append('type', 'city');

    formData.append('iso', stateSelect.value);



    fetch("{{ route('getajaxdataregistration') }}", {

        method: 'POST',

        body: formData,

        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }

    })

    .then(res => res.json())

    .then(data => {

        if(data.success && data.data.cities){

            let citySelect = document.getElementById("city");

            citySelect.innerHTML = '<option value="">-- Select City --</option>';

            data.data.cities.forEach(city => {

                let option = document.createElement("option");

                option.value = city.name;

                option.textContent = city.name;

                citySelect.appendChild(option);

            });

        }

    })

    .catch(err => console.error(err));

}
function refreshCSRF() {
 
    fetch('/refresh-csrf')
    .then(res => res.json())
    .then(data => {
        document.querySelector('input[name="_token"]').value = data.csrf;
        document.querySelector('meta[name="csrf-token"]').setAttribute('content', data.csrf);
        $.ajaxSetup({
            headers: {
            'X-CSRF-TOKEN': data.csrf
            }
        });
    });
}
</script>


<script>
document.getElementById('footer-newsletter-btn').addEventListener('click', function () {
    const email  = document.getElementById('footer-newsletter-email').value.trim();
    const source = document.getElementById('footer-newsletter-source').value;
    const msgEl  = document.getElementById('footer-newsletter-msg');
    const btn    = this;

    if (!email) {
        showMsg('Please enter your email address.', '#e74c3c');
        return;
    }

    btn.disabled    = true;
    btn.textContent = '...';

    fetch("{{ route('newsletter.subscribe') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({ email, source }),
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showMsg(data.message, '#0e6b5e');
            document.getElementById('footer-newsletter-email').value = '';
        } else {
            showMsg(data.message, '#e74c3c');
        }
    })
    .catch(() => {
        showMsg('Something went wrong. Please try again.', '#e74c3c');
    })
    .finally(() => {
        btn.disabled    = false;
        btn.textContent = '→';
    });

    function showMsg(text, color) {
        msgEl.textContent    = text;
        msgEl.style.color    = color;
        msgEl.style.display  = 'block';
        setTimeout(() => { msgEl.style.display = 'none'; }, 4000);
    }
});
</script>
    @stack('scripts')
	
	<!-- Floating Help Button -->
<!-- <a href="{{ route('emergency-helplines') }}" class="floating-help-btn">
    <span class="help-icon">💬</span>
    <span class="help-text">Get Help Now</span>
</a> -->

<a href="https://wa.me/971507312108?text=Hello%20%2C%20Help%20me%20Please%20%21" class="floating-help-btn">
    <span class="help-icon">💬</span>
    <span class="help-text">Get Help Now</span>
</a>
</body>
</html>