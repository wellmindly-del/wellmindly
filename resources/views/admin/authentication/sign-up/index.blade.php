<!DOCTYPE html>
<html lang="en">

<head>
    @include('template.admin.metadata')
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

        0%,
        100% {
            opacity: 0.2;
            transform: scaleX(0.8);
        }

        50% {
            opacity: 1;
            transform: scaleX(1);
        }
    }

    @keyframes breathe {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.1);
        }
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
        width: 100%;
        border: none;
        background: transparent;
        cursor: pointer;
        text-align: left;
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

    .nav-item.active .nav-icon,
    .nav-item.active .nav-arrow {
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

    /* ========== DROPDOWN ARROW ========== */
    .nav-arrow {
        width: 18px;
        height: 18px;
        margin-left: auto;
        color: #9ca3af;
        transition: transform 0.3s ease;
    }

    .nav-dropdown-toggle[aria-expanded="true"] .nav-arrow {
        transform: rotate(180deg);
    }

    /* ========== SUBMENU STYLES ========== */
    .nav-dropdown {
        position: relative;
    }

    .nav-submenu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease, opacity 0.3s ease;
        opacity: 0;
        padding-left: 20px;
    }

    .nav-submenu.open {
        max-height: 500px;
        opacity: 1;
    }

    .nav-subitem {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        margin: 2px 0;
        border-radius: 8px;
        text-decoration: none;
        color: #6b7280;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .nav-subitem:hover {
        background: #f0fdfa;
        color: #0d9488;
    }

    .nav-subitem.active {
        background: #f0fdfa;
        color: #0d9488;
        font-weight: 600;
    }

    .nav-subdot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #d1d5db;
        flex-shrink: 0;
        transition: all 0.2s;
    }

    .nav-subitem:hover .nav-subdot,
    .nav-subitem.active .nav-subdot {
        background: #0d9488;
        transform: scale(1.2);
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

    .sidebar-overlay.show {
        display: block;
    }

    /* ========== RESPONSIVE ========== */
    @media (max-width: 1024px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.open {
            transform: translateX(0);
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
    }

    /* ========== CUSTOM SCROLLBAR ========== */
    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }

    /* ========== UTILITY CLASSES ========== */
    .text-base {
        font-size: 0.8rem !important;
    }

    label {
        font-size: 13px !important;
        font-weight: 500;
        color: #374151;
    }

    input,
    select,
    textarea {
        font-size: 14px !important;
    }

    .head-title {
        font-size: 18px !important;
        font-weight: 600;
    }

    tbody {
        background: white !important;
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

        <!-- ========== MAIN CONTENT ========== -->
        <div class="main-wrapper">
            <main class="main-content">

            <main class="bg-gray-50">
  
<div class="mx-auto md:h-screen flex flex-col justify-center items-center px-6 pt-8 pt:mt-0">
    <a href="{{url('/')}}" class="text-2xl font-semibold flex justify-center items-center mb-8 lg:mb-10">
        <img src="{{asset('public/windster/images/logo.svg')}}" class="h-10 mr-4" alt="Windster Logo">
        <span class="self-center text-2xl font-bold whitespace-nowrap"></span> 
    </a>
    <!-- Card -->
    <div class="bg-white shadow rounded-lg md:mt-0 w-full sm:max-w-screen-sm xl:p-0">
        <div class="p-6 sm:p-8 lg:p-16 space-y-8">
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">
                Create a Free Account
            </h2>
            <form class="mt-8 space-y-6" action="#">
                <div>
                    <label for="email" class="text-sm font-medium text-gray-900 block mb-2">Your email</label>
                    <input type="email" name="email" id="email" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5" placeholder="name@company.com" required>
                </div>
                <div>
                    <label for="password" class="text-sm font-medium text-gray-900 block mb-2">Your password</label>
                    <input type="password" name="password" id="password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5" required>
                </div>
                <div>
                    <label for="confirm-password" class="text-sm font-medium text-gray-900 block mb-2">Confirm password</label>
                    <input type="password" name="confirm-password" id="confirm-password" placeholder="••••••••" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-cyan-600 focus:border-cyan-600 block w-full p-2.5" required>
                </div>
                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="remember" aria-describedby="remember" name="remember" type="checkbox" class="bg-gray-50 border-gray-300 focus:ring-3 focus:ring-cyan-200 h-4 w-4 rounded" required>
                    </div>
                    <div class="text-sm ml-3">
                        <label for="remember" class="font-medium text-gray-900">I accept the <a href="#" class="text-teal-500 hover:underline">Terms and Conditions</a></label>
                    </div>
                </div>
                <button type="submit" class="text-white bg-cyan-600 hover:bg-cyan-700 focus:ring-4 focus:ring-cyan-200 font-medium rounded-lg text-base px-5 py-3 w-full sm:w-auto text-center">Create account</button>
                <div class="text-sm font-medium text-gray-500">
                    Already have an account? <a href="{{url('/')}}/windster/authentication/sign-in/" class="text-teal-500 hover:underline">Login here</a>
                </div>
            </form>
        </div>
    </div>
</div>
</main>

        </main>
    </div>

    </div>


    <!-- <script src="{{asset('public/admin/custom/tables.js')}}"></script> -->
    <script async defer src="{{asset('public/admin/assets/buttons.js')}}"></script>
    <script src="{{asset('public/admin/assets/app.bundle.js')}}"></script>
    <script>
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
    </script>
</body>

</html>