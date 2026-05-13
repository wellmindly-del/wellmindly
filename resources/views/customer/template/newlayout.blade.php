<!DOCTYPE html>
<html lang="en">

<head>
    @include('homenew.template.metadata')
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
  /*  .navbar {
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
    } */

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
      /*  margin-left: 260px; */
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
        @include('homenew.template.header')

        <!-- ========== MAIN CONTENT ========== -->
        <div class="main-wrapper">
            <main class="main-content">
                @yield('main')
            </main>

            <!-- ========== FOOTER ========== -->
            @include('homenew.template.footer')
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