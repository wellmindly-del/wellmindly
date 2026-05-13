<!DOCTYPE html>
<html lang="en">

<head>
    @include('customer.template.metadata')
    <title>@yield('title', 'Mindly - Empowering Transformation from Within')</title>
    @yield('metadata')

<style>
    * {
        box-sizing: border-box;
    }
    
    body {
        margin: 0;
        padding: 0;
        font-family: 'Inter', sans-serif;
        background-color: #f8fafc;
    }

    /* ========== LOADER STYLES ========== */
    body.loading .page-content {
        opacity: 0;
        pointer-events: none;
    }

    #pageLoader {
        position: fixed;
        inset: 0;
        background: linear-gradient(135deg, #ffffff 0%, #f0fdfa 100%);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        z-index: 99999;
    }

    .connection-loader {
        display: flex;
        align-items: center;
        gap: 25px;
    }

    .person {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f9a826, #0d9488);
        box-shadow: 0 8px 32px rgba(13, 148, 136, 0.3);
        animation: breathe 1.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
    }

    .person.right {
        animation-delay: 0.25s;
    }

    .pulse {
        width: 50px;
        height: 6px;
        border-radius: 3px;
        background: linear-gradient(90deg, transparent, #0d9488, transparent);
        animation: pulse 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }

    .loader-text {
        margin-top: 30px;
        color: #0d9488;
        font-size: 14px;
        font-weight: 500;
        letter-spacing: 0.5px;
    }

    @keyframes pulse {
        0%, 100% { opacity: 0.2; transform: scaleX(0.8); }
        50% { opacity: 1; transform: scaleX(1); }
    }

    @keyframes breathe {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* ========== LAYOUT STRUCTURE ========== */
    .page-content {
        transition: opacity 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    /* ========== NAVBAR ========== */
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 64px;
        background: white;
        border-bottom: 1px solid #e5e7eb;
        z-index: 50;
        display: flex;
        align-items: center;
        padding: 0 16px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .navbar-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }

    .navbar-brand img {
        height: 40px;
        width: auto;
    }

    .navbar-content {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: end;
        margin-left: 24px;
    }

    .search-box {
        position: relative;
        max-width: 320px;
        flex: 1;
    }

    .search-box input {
        width: 100%;
        padding: 10px 16px 10px 44px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #f9fafb;
        font-size: 14px;
        transition: all 0.2s;
    }

    .search-box input:focus {
        outline: none;
        border-color: #0d9488;
        background: white;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .search-box svg {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: #9ca3af;
    }

    .navbar-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .mobile-menu-btn {
        display: none;
        padding: 8px;
        border: none;
        background: transparent;
        border-radius: 8px;
        cursor: pointer;
        color: #374151;
    }

    .mobile-menu-btn:hover {
        background: #f3f4f6;
    }

    /* ========== ANNOUNCEMENT BANNER ========== */
    .announcement-banner {
        background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
        color: white;
        padding: 10px 16px;
        border-radius: 10px;
        margin: 0 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        overflow: hidden;
        max-width: 985px;
        width: -webkit-fill-available;
    }

    .announcement-banner marquee {
        flex: 1;
        font-size: 13px;
        font-weight: 500;
        max-width: 825px;
    }

    .announcement-link {
        color: #fef08a;
        text-decoration: none;
        white-space: nowrap;
        font-weight: 600;
        font-size: 12px;
    }

    .announcement-link:hover {
        color: #fde047;
    }

    /* ========== SIDEBAR ========== */
    .sidebar {
        position: fixed;
        top: 64px;
        left: 0;
        width: 260px;
        height: calc(100vh - 64px);
        background: white;
        border-right: 1px solid #e5e7eb;
        overflow-y: auto;
        z-index: 40;
        transition: transform 0.3s ease;
    }

    .sidebar-content {
        padding: 20px 12px;
    }

    .sidebar-section {
        margin-bottom: 8px;
    }

    .sidebar-section-title {
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 600;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        margin: 4px 0;
        border-radius: 10px;
        text-decoration: none;
        color: #4b5563;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .nav-item:hover {
        background: #f0fdfa;
        color: #0d9488;
    }

    .nav-item.active {
        background: linear-gradient(135deg, #0d9488 0%, #14b8a6 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(13, 148, 136, 0.3);
    }

    .nav-item.active .nav-icon {
        color: white;
    }

    .nav-icon {
        width: 22px;
        height: 22px;
        flex-shrink: 0;
        color: #6b7280;
        transition: color 0.2s;
    }

    .nav-item:hover .nav-icon {
        color: #0d9488;
    }

    .nav-badge {
        margin-left: auto;
        padding: 2px 8px;
        font-size: 11px;
        font-weight: 600;
        background: #fef3c7;
        color: #d97706;
        border-radius: 20px;
    }

    /* ========== MAIN CONTENT ========== */
    .main-wrapper {
        margin-left: 260px;
        margin-top: 64px;
        min-height: calc(100vh - 64px);
        display: flex;
        flex-direction: column;
    }

    .main-content {
        flex: 1;
        padding: 24px;
    }

    /* ========== NOTIFICATION DROPDOWN ========== */
    .notification-wrapper {
        position: relative;
    }

    .notification-btn {
        position: relative;
        padding: 10px;
        border-radius: 10px;
        border: none;
        background: #f9fafb;
        cursor: pointer;
        transition: all 0.2s;
    }

    .notification-btn:hover {
        background: #f0fdfa;
    }

    .notification-btn svg {
        width: 22px;
        height: 22px;
        color: #4b5563;
        pointer-events: none;
    }

    .notification-badge {
        position: absolute;
        top: 4px;
        right: 4px;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        font-size: 11px;
        font-weight: 600;
        color: white;
        background: #ef4444;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .notification-dropdown {
        position: absolute;
        right: 0;
        top: calc(100% + 8px);
        width: 380px;
        max-height: 450px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        border: 1px solid #e5e7eb;
        overflow: hidden;
        z-index: 100;
    }

    .notification-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #f3f4f6;
    }

    .notification-header h3 {
        font-size: 15px;
        font-weight: 600;
        color: #111827;
        margin: 0;
    }

    .notification-list {
        max-height: 350px;
        overflow-y: auto;
    }

    .notification-item {
        display: flex;
        gap: 12px;
        padding: 14px 20px;
        border-bottom: 1px solid #f9fafb;
        transition: background 0.2s;
        cursor: pointer;
    }

    .notification-item:hover {
        background: #f9fafb;
    }

    .notification-item.unread {
        background: #f0fdfa;
    }

    .notification-dot {
        width: 8px;
        height: 8px;
        background: #0d9488;
        border-radius: 50%;
        margin-top: 6px;
        flex-shrink: 0;
    }

    .notification-content {
        flex: 1;
    }

    .notification-content p {
        font-size: 13px;
        color: #374151;
        margin: 0 0 4px 0;
        line-height: 1.5;
    }

    .notification-time {
        font-size: 11px;
        color: #9ca3af;
    }

    .notification-empty {
        padding: 40px 20px;
        text-align: center;
        color: #9ca3af;
    }

    .notification-empty svg {
        width: 48px;
        height: 48px;
        margin-bottom: 12px;
        color: #d1d5db;
    }

    /* ========== USER MENU ========== */
    .user-menu {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .logout-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border: none;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        font-size: 13px;
        font-weight: 500;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
    }

    .logout-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .logout-btn svg {
        width: 18px;
        height: 18px;
    }

    /* ========== FOOTER ========== */
    .footer {
        background: white;
        border-top: 1px solid #e5e7eb;
        padding: 16px 24px;
        margin-top: auto;
    }

    .footer p {
        margin: 0;
        font-size: 13px;
        color: #6b7280;
        text-align: center;
    }

    .footer a {
        color: #0d9488;
        text-decoration: none;
        font-weight: 500;
    }

    .footer a:hover {
        text-decoration: underline;
    }

    /* ========== MOBILE OVERLAY ========== */
    .sidebar-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 35;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1024px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.open {
            transform: translateX(0);
        }

        .sidebar-overlay.show {
            display: block;
        }

        .main-wrapper {
            margin-left: 0;
        }

        .mobile-menu-btn {
            display: flex;
        }

        .search-box {
            display: none;
        }

        .announcement-banner {
            display: none;
        }
    }

    @media (max-width: 640px) {
        .navbar {
            padding: 0 12px;
        }

        .main-content {
            padding: 16px;
        }

        .notification-dropdown {
            width: calc(100vw - 24px);
            right: -60px;
        }

        .logout-btn span {
            display: none;
        }

        .logout-btn {
            padding: 10px;
        }
    }

    /* ========== CUSTOM SCROLLBAR ========== */
    .sidebar::-webkit-scrollbar,
    .notification-list::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track,
    .notification-list::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar::-webkit-scrollbar-thumb,
    .notification-list::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover,
    .notification-list::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }

    /* ========== UTILITY CLASSES ========== */
    .text-base {
        font-size: 0.875rem !important;
    }

    label {
        font-size: 13px !important;
        font-weight: 500;
        color: #374151;
    }

    input, select, textarea {
        font-size: 14px !important;
    }

    .head-title {
        font-size: 18px !important;
        font-weight: 600;
    }

    tbody {
        background: white !important;
    }
	
	.menu-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
}

.menu-text {
    flex: 1;
}

/* 🔥 Badge Styling */
.msg-badge {
    background: #ef4444; /* red */
    color: #fff;
    font-size: 11px;
    font-weight: 600;
    min-width: 18px;
    height: 18px;
    padding: 0 6px;
    border-radius: 999px;

    display: inline-flex;
    align-items: center;
    justify-content: center;

    margin-left: auto;
}
</style>
<style>
.view-website-wrapper {
    position: sticky;
    top: 0;
    z-index: 20;
  /*  padding: 16px;
    background: #0f172a; */
}

/* Button */
.view-website-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 7px 10px;
    border-radius: 14px;
    text-decoration: none;
    color: #fff;
    font-weight: 600;

    background: linear-gradient(135deg, #ff7a18, #ff3d81, #7c3aed);
    background-size: 200% 200%;

    box-shadow: 0 10px 25px rgba(124,58,237,0.4);
    transition: all 0.4s ease;

    position: relative;
    overflow: hidden;
}

/* Gradient animation */
.view-website-btn:hover {
    transform: translateY(-3px) scale(1.02);
    background-position: right center;
    box-shadow: 0 15px 35px rgba(255, 61, 129, 0.5);
}

/* Icon circle */
.icon-wrap {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    backdrop-filter: blur(5px);
}

/* Text */
.text {
    flex: 1;
}

/* Arrow */
.arrow {
    font-size: 16px;
    transition: transform 0.3s ease;
}

/* Arrow move */
.view-website-btn:hover .arrow {
    transform: translateX(6px);
}

/* Shine effect */
.view-website-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -80%;
    width: 60%;
    height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.4), transparent);
    transform: skewX(-20deg);
}

.view-website-btn:hover::before {
    left: 120%;
    transition: 0.6s;
}

/* Subtle pulse glow */
@keyframes glow {
    0% { box-shadow: 0 0 0 rgba(255, 61, 129, 0.4); }
    50% { box-shadow: 0 0 20px rgba(255, 61, 129, 0.6); }
    100% { box-shadow: 0 0 0 rgba(255, 61, 129, 0.4); }
}

.view-website-btn {
    animation: glow 3s infinite;
}
</style>
</head>

<body class="loading">

    <!-- ========== LOADER ========== -->
    <div id="pageLoader">
        <div class="connection-loader">
            <div class="person left"></div>
            <div class="pulse"></div>
            <div class="person right"></div>
        </div>
        <p class="loader-text">{{ env('LOADER_TEXT', 'Connecting minds...') }}</p>
    </div>

    <!-- ========== PAGE CONTENT ========== -->
    <div class="page-content">

        <!-- ========== NAVBAR ========== -->
        @include('customer.template.header')

        <!-- ========== SIDEBAR ========== -->
        @include('customer.template.sidebar')

        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- ========== MAIN CONTENT ========== -->
        <div class="main-wrapper">
            <main class="main-content">
                @yield('main')
            </main>

            <!-- ========== FOOTER ========== -->
            @include('customer.template.footer')
        </div>

    </div>

    <!-- ========== SCRIPTS ========== -->
	
	<script>
function startSidebarCount() {
	
    // setInterval(fetchUnreadCount, 5000); // har 5 sec
	// ✅ Only run on page load
window.addEventListener('DOMContentLoaded', fetchUnreadCount);
    fetchUnreadCount();
}

function fetchUnreadCount() {
     fetch("{{ route('chat.global.poll') }}")
    .then(res => res.json())
    .then(data => {
        if (!data.success) return;

        updateSidebarBadge(data.total_unread || 0);
    })
    .catch(()=>{});
}



function updateSidebarBadge(count) {
    let badge = document.getElementById('navChatUnreadBadge');
    if(!badge) {
        const navLink = document.querySelector('a[href*="/chat"]') ||
                        document.querySelector('a[href*="messaging"]');
        if(!navLink) return;
        badge = document.createElement('span');
        badge.id = 'navChatUnreadBadge';
        badge.className = 'nav-chat-badge';
        navLink.appendChild(badge);
    }
    if(count > 0) {
        badge.textContent   = count > 99 ? '99+' : count;
        badge.style.display = 'inline-flex';
    } else {
        badge.style.display = 'none';
    }
}

// 🚀 Har page pe chalega
document.addEventListener('DOMContentLoaded', function () {
    startSidebarCount();
});
</script>

    <script>
    // Loader Control
    window.addEventListener("load", function() {
        const loader = document.getElementById("pageLoader");
        const body = document.body;

        setTimeout(() => {
            loader.style.transition = "opacity 0.5s ease, transform 0.5s ease";
            loader.style.opacity = "0";
            loader.style.transform = "scale(0.95)";

            body.classList.remove("loading");

            setTimeout(() => {
                loader.remove();
            }, 500);
        }, 1500);
    });

    // Sidebar Toggle
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('toggleSidebar');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            });
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            }
        });
    });
    </script>

    @yield('jsscript')
    
    <script src="{{asset('public/admin/custom/tables.js')}}"></script>
    <script async defer src="{{asset('public/admin/assets/buttons.js')}}"></script>
    <script src="{{asset('public/admin/assets/app.bundle.js')}}"></script>
    <script src="{{asset('public/admin/pdf/papaparse.min.js')}}"></script>
    <script src="{{asset('public/admin/pdf/jspdf.umd.min.js')}}"></script>
    <script src="{{asset('public/admin/pdf/jspdf.plugin.autotable.min.js')}}"></script>
    <script src="{{asset('public/admin/pdf/xlsx.full.min.js')}}"></script>
</body>

</html>