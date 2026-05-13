{{-- =============================================
     FILE: resources/views/homenew/template/header.blade.php
     Header Component — Updated Nav Order
     ============================================= --}}
    <nav class="navbar">
        <a href="{{ route('wellmindly') }}" class="logo">
            <div class="logo-top">well <span class="logo-dot"></span></div>
            <div class="logo-bottom">mindly</div>
        </a>

        {{-- Main Nav — Document ke hisaab se order --}}
        <ul class="nav-links">
            <li><a href="{{ route('wellmindly') }}" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('service.new') }}" class="{{ request()->is('services') || request()->is('how-it-works') ? 'active' : '' }}">How It Works</a></li>
            <li><a href="{{ route('talkmindly') }}" class="{{ request()->is('talkmindly') ? 'active' : '' }}">TalkMindly</a></li>
            <li><a href="{{ route('for-universities') }}" class="{{ request()->is('for-universities') ? 'active' : '' }}">For Universities</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->is('about_us') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->is('contact_us') ? 'active' : '' }}">Contact</a></li>

            <li><a href="{{ route('blogs') }}" class="{{ request()->routeIs('blogs') || request()->routeIs('blog.show') ? 'active' : '' }}">Reflections</a></li>
        </ul>
        <div class="nav-actions">
            <div class="nav-item dropdown">
                @if(Auth::guard('university')->check())
                    <a class="custom-btn" href="{{ route('university.dashboard') }}">🏠 Dashboard</a>
                @elseif(auth()->check())
                    @if(auth()->user()->role == 'admin')
                        <a class="custom-btn" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @elseif(auth()->user()->role == 'therapist')
                        <a class="custom-btn" href="{{ route('therapist.dashboard') }}">Dashboard</a>
                    @elseif(auth()->user()->role == 'user')
                        <a class="custom-btn" href="{{ route('customer.dashboard') }}">Dashboard</a>
                    @else
                        <form method="post" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="nav-link login-btn nav-btn">Logout</button>
                        </form>
                    @endif
                @else
                    <a href="#" class="btn-login nav-links">Login ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ route('login') }}">🩺 Counsellor Login</a></li>
                        <li><a href="{{ route('login') }}">👥 Customer Login</a></li>
                        <li><a href="{{ route('university.login') }}">🎓 University Login</a></li>
                        <li style="border-top:1px solid #f0f0f0; margin-top:4px; padding-top:4px;">
                            <a href="{{ route('customer-registration-form') }}">📝 Customer Registration</a>
                        </li>
                        <li><a href="{{ route('therapist-registration-form') }}">📝 Counsellor Registration</a></li>
                    </ul>
                @endif
            </div>
            <!-- <a href="{{ route('participation.consent') }}" class="btn-getstarted">Start 2-Minute Check-In</a> -->
            <a href="{{ route('customer.welltest') }}" class="btn-getstarted">Start 2-Minute Check-In</a>

        </div>

        <button class="hamburger" id="ham" onclick="toggleMobile()" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    @yield('hero')