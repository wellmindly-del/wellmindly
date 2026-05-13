<nav class="navbar">
    <button class="mobile-menu-btn" id="toggleSidebar" aria-label="Toggle menu">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="15" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
        </svg>
    </button>

    <a href="{{route('customer.index')}}" class="navbar-brand">
        <img src="{{asset('public/assets/img/mindly_logo.png')}}" alt="Mindly Logo">
    </a>

    <div class="navbar-content">
        <!-- <div class="search-box hidden">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
            <input type="text" placeholder="Search anything...">
        </div> -->

        @php 
            $userCoupon = fetchUserCoupons(auth()->id());
        @endphp

        @if($latestAnnouncement ?? false)
        <div class="announcement-banner">
            <marquee scrollamount="4">
                📢 <strong>{{ $latestAnnouncement->title }}</strong>
                — {{ \Illuminate\Support\Str::limit($latestAnnouncement->description, 70) }} 
                ({{ $latestAnnouncement->created_at->format('d M Y h:i A') }})
            </marquee>
            @if(!empty($latestAnnouncement->image))
                <a href="{{ asset('public/'.$latestAnnouncement->image) }}" 
                   target="_blank" 
                   class="announcement-link">
                    📎 View Attachment
                </a>
            @endif
        </div>
      {{--  @elseif($userCoupon)
        <div class="announcement-banner">
            <marquee scrollamount="4">
                    📢 <strong>You have a welcome coupon use it.</strong>
                        Code: <strong>{{ $userCoupon->code }}</strong> 
                        Discount: <strong>{{ $userCoupon->discount_percent }}%</strong> 
                        Expiry: <strong>{{ \Illuminate\Support\Carbon::parse($userCoupon->end_date)->format('d M Y') }}</strong>
                    ({{ $userCoupon->created_at->format('d M Y h:i A') }})
            </marquee>
            <a href="javascript:void(0)" 
            class="announcement-link" 
            onclick="copyCoupon('{{ $userCoupon->code }}')">
                📎 Copy Code
            </a>
        </div> --}}
        @endif

        <div class="navbar-actions">
            @include('customer.template.notification')
			
		<!--	<div class="header-help-btn">
    <a href="https://therapy.webvire.com/ai-chatbot/" target="_blank">
        <span class="help-dot"></span>
        💬 Help
    </a>
</div> -->

            <div class="user-menu">
                    <a href="{{ route('emergency-helplines') }}"  class="logout-btn" target="_blank" style="background: linear-gradient(135deg, #13b9dd, #035c59);
    color: #fff;">
                   💬 
                        <span >Help</span> 
                    </a>
            </div>

            <div class="user-menu">
                <form method="post" action="{{route('logout')}}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>



<!-- ===== FLOATING "NOT FEELING WELL?" BUTTON ===== -->
<style>
    /* Floating Button Container */
    .nfw-float {
        position: fixed;
        bottom: 32px;
        right: 32px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }
 
    /* Tooltip label */
    .nfw-label {
        background: #11b8dd;
        color: #3b3b5c;
        font-family: 'Segoe UI', sans-serif;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.4px;
        padding: 5px 12px;
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(99,60,180,0.13);
        opacity: 0;
        transform: translateY(6px);
        transition: opacity 0.3s ease, transform 0.3s ease;
        pointer-events: none;
        white-space: nowrap;
        border: 1px solid rgba(99,60,180,0.12);
    }
 
    .nfw-float:hover .nfw-label {
        opacity: 1;
        transform: translateY(0);
    }
 
    /* Main Button */
    .nfw-btn {
        width: 64px;
        height: 64px;
        border-radius: 50%;
        background: linear-gradient(135deg, #8be3e9 0%, #1ab9c1 50%, #07727e 100%);
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 24px rgba(124,58,237,0.45), 0 2px 8px rgba(0,0,0,0.15);
        position: relative;
        transition: transform 0.3s cubic-bezier(.34,1.56,.64,1), box-shadow 0.3s ease;
        text-decoration: none;
        outline: none;
    }
 
    .nfw-btn:hover {
        transform: scale(1.12) translateY(-3px);
        box-shadow: 0 12px 36px rgba(124,58,237,0.55), 0 4px 12px rgba(0,0,0,0.18);
    }
 
    .nfw-btn:active {
        transform: scale(0.97);
    }
 
    /* Pulse rings */
    .nfw-btn::before,
    .nfw-btn::after {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 50%;
        background: linear-gradient(135deg, #26d9c4, #11b8dd);
        opacity: 0;
        animation: nfw-pulse 2.4s ease-out infinite;
    }
 
    .nfw-btn::after {
        animation-delay: 1.2s;
    }
 
    @keyframes nfw-pulse {
        0%   { transform: scale(1); opacity: 0.5; }
        100% { transform: scale(1.9); opacity: 0; }
    }
 
    /* Icon inside button */
    .nfw-icon {
        position: relative;
        z-index: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }
 
    .nfw-emoji {
        font-size: 1.6rem;
        line-height: 1;
        animation: nfw-float 3s ease-in-out infinite;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }
 
    @keyframes nfw-float {
        0%, 100% { transform: translateY(0px); }
        50%       { transform: translateY(-4px); }
    }
 
    /* Badge dot */
    .nfw-badge {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 12px;
        height: 12px;
        background: #34d40c;
        border-radius: 50%;
        border: 2px solid #fff;
        animation: nfw-blink 1.8s ease-in-out infinite;
        z-index: 2;
    }
 
    @keyframes nfw-blink {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.5; transform: scale(0.8); }
    }
 
    /* Expanded text pill (shows on hover) */
    .nfw-pill {
        position: absolute;
        right: 74px;
        top: 50%;
        transform: translateY(-50%) translateX(10px);
        background: linear-gradient(135deg, #e3dc72, #ceba27);
        color: #fff;
        font-family: 'Segoe UI', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        padding: 8px 16px;
        border-radius: 30px;
        white-space: nowrap;
        box-shadow: 0 4px 16px rgba(124,58,237,0.35);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease, transform 0.3s cubic-bezier(.34,1.56,.64,1);
    }
 
    .nfw-pill::after {
        content: '';
        position: absolute;
        right: -6px;
        top: 50%;
        transform: translateY(-50%);
        border: 6px solid transparent;
        border-right: none;
        border-left-color: #ec4899;
    }
 
    .nfw-float:hover .nfw-pill {
        opacity: 1;
        transform: translateY(-50%) translateX(0);
        pointer-events: auto;
    }
 
    /* Glow ring on hover */
    .nfw-glow {
        position: absolute;
        inset: -4px;
        border-radius: 50%;
        background: conic-gradient(from 0deg, #12aba6, #e9205c, #9409b3, #7e150c, #b1a21b);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: 0;
        animation: nfw-spin 3s linear infinite;
        filter: blur(3px);
    }
 
    .nfw-btn:hover .nfw-glow {
        opacity: 0.7;
    }
 
    @keyframes nfw-spin {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }
 
    @media (max-width: 576px) {
        .nfw-float {
            bottom: 20px;
            right: 18px;
        }
        .nfw-btn {
            width: 56px;
            height: 56px;
        }
        .nfw-emoji {
            font-size: 1.4rem;
        }
    }
	
	/* HEADER HELP BUTTON */
.header-help-btn a {
    display: flex;
    align-items: center;
    gap: 8px;

    padding: 9px 5px;
    border-radius: 9px;

    background: linear-gradient(135deg, #13b9dd, #035c59);
    color: #fff;

    font-size: 13px;
    font-weight: 600;
    text-decoration: none;

    box-shadow: 0 6px 18px rgba(0,0,0,0.15);

    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

/* Hover effect */
.header-help-btn a:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
}

/* glowing dot */
.help-dot {
    width: 8px;
    height: 8px;
    background: #34d40c;
    border-radius: 50%;
    animation: blinkDot 1.5s infinite;
}

/* blinking animation */
@keyframes blinkDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.7); }
}

/* optional shine effect */
.header-help-btn a::after {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 40%;
    height: 100%;
    background: rgba(255,255,255,0.25);
    transform: skewX(-25deg);
    transition: 0.5s;
}

.header-help-btn a:hover::after {
    left: 120%;
}
</style>
 
<div class="nfw-float">
    <span class="nfw-label">Talk to Virtual Assistant 🤖</span>
    <a href="https://therapy.webvire.com/ai-chatbot/" target="_blank" class="nfw-btn" aria-label="Not Feeling Well? Talk to AI">
        <div class="nfw-glow"></div>
        <div class="nfw-badge"></div>
        <div class="nfw-icon">
            <span class="nfw-emoji">💬</span>
        </div>
        <span class="nfw-pill">Not Feeling Well?</span>
    </a>
</div>

  
<script>
function copyCoupon(code) {
    navigator.clipboard.writeText(code).then(function() {
        alert("Coupon code copied: " + code);
    }).catch(function(err) {
        console.error('Failed to copy: ', err);
    });
}
</script>