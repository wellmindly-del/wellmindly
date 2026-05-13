<!DOCTYPE html>
<html lang="en">
<head>
    @include('template.admin.metadata')
    <title>@yield('title', "Mindly - Therapist Portal")</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
            gap: 12px;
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

        .mobile-menu-btn svg {
            width: 24px;
            height: 24px;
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

        .notification-count-badge {
            background: #0d9488;
            color: white;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .mark-all-btn {
            background: none;
            border: none;
            color: #0d9488;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            transition: all 0.2s;
        }

        .mark-all-btn:hover {
            background: #f0fdfa;
        }

        .notification-list {
            max-height: 350px;
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 20px;
            border-bottom: 1px solid #f9fafb;
            transition: background 0.2s;
            cursor: pointer;
            position: relative;
        }

        .notification-item:hover {
            background: #f9fafb;
        }

        .notification-item.unread {
            background: #f0fdfa;
        }

        .notification-item.unread:hover {
            background: #e0f7f5;
        }

        .notification-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }

        .notification-dot {
            position: absolute;
            top: 18px;
            left: 12px;
            width: 8px;
            height: 8px;
            background: #0d9488;
            border-radius: 50%;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-content p {
            font-size: 13px;
            color: #374151;
            margin: 0 0 4px 0;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .notification-time {
            font-size: 11px;
            color: #9ca3af;
        }

        .notification-empty {
            padding: 40px 20px;
            text-align: center;
            color: #9ca3af;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 1rem;
            align-items: center;
        }

        .notification-empty svg {
            width: 48px;
            height: 48px;
            color: #d1d5db;
        }

        .notification-footer {
            padding: 12px 20px;
            border-top: 1px solid #f3f4f6;
            text-align: center;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .view-all-link {
            color: #0d9488;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
        }

        .view-all-link:hover {
            text-decoration: underline;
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

        /* ===== Toast Notifications ===== */
        .toast-container {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .toast-notification {
            min-width: 300px;
            max-width: 400px;
            padding: 1rem 1.25rem;
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideInRight 0.3s ease;
        }

        .toast-success {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: #ffffff;
        }

        .toast-error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: #ffffff;
        }

        .toast-icon {
            width: 24px;
            height: 24px;
            flex-shrink: 0;
        }

        .toast-message {
            flex: 1;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .toast-close {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: #ffffff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
            font-size: 16px;
        }

        .toast-close:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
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
        @include('therapist.template.header')
        <!-- ========== SIDEBAR ========== -->
        @include('therapist.template.sidebar')
        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- ========== MAIN CONTENT ========== -->
        <div class="main-wrapper">
            <main class="main-content">
                @yield('main')
            </main>

            <!-- ========== FOOTER ========== -->
            
        @include('therapist.template.footer')
        </div>

    </div>

    <!-- ========== SCRIPTS ========== -->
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

        // Close sidebar on window resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            }
        });
    });
    </script>

    @yield('jsscript')
    
    <script async defer src="{{asset('public/admin/assets/buttons.js')}}"></script>
    <script src="{{asset('public/admin/assets/app.bundle.js')}}"></script>
    <!-- <script src="{{asset('public/assets/js/notification.js')}}"></script> -->
    <!-- <script src="{{asset('public/admin/pdf/papaparse.min.js')}}"></script>
    <script src="{{asset('public/admin/pdf/jspdf.umd.min.js')}}"></script> -->
    <!-- <script src="{{asset('public/admin/pdf/jspdf.plugin.autotable.min.js')}}"></script>
    <script src="{{asset('public/admin/pdf/xlsx.full.min.js')}}"></script> -->
    <!-- <script src="{{asset('public/admin/custom/tables.js')}}"></script> -->
</body>

</html>