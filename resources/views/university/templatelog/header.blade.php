    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png') }}" class="logo" alt="Mindly">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Home</a></li>
                    <li class="nav-item dropdown dropdown-hover">
                        <a class="nav-link dropdown-toggle dropdown-right"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                            Business
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{route('business')}}">EAP</a></li>
                            <li><a class="dropdown-item" href="{{route('advice')}}">Employers</a></li>
                            <li><a class="dropdown-item" href="{{route('advice2')}}">Brokers</a></li>
                            <li><a class="dropdown-item" href="{{route('jobs')}}">Other Business</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{route('about')}}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{route('contact')}}">Contact</a></li>
                    <li class="nav-item dropdown dropdown-hover">
                        <a class="nav-link dropdown-toggle dropdown-right" 
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                            Registration
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{route('customer-registration-form')}}">Customer Registration</a></li>
                            <li><a class="dropdown-item" href="{{route('therapist-registration-form')}}">Therapist Registration</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{route('blogs')}}">Blog</a></li>
					
<li class="nav-item">
    @if(Auth::guard('university')->check())
        <!-- University logged in -->
        <a class="nav-link neon-university" href="{{ route('university.dashboard') }}">
            🏠 Dashboard
        </a>
    @elseif(auth()->check())
        <!-- Normal User/Admin/Therapist logged in -->
        @if(auth()->user()->role == 'admin')
            <a class="nav-link login-btn nav-btn" href="{{ route('admin.dashboard') }}">Dashboard</a>
        @elseif(auth()->user()->role == 'therapist')
            <a class="nav-link login-btn nav-btn" href="{{ route('therapist.dashboard') }}">Dashboard</a>
        @elseif(auth()->user()->role == 'user')
            <a class="nav-link login-btn nav-btn" href="{{ route('customer.dashboard') }}">Dashboard</a>
        @else
            <form method="post" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="nav-link login-btn nav-btn">Logout</button>
            </form>
        @endif
    @else
        <!-- Guest -->
        <a class="nav-link login-btn nav-btn" href="{{ route('login') }}">Login</a>
        <a class="nav-link login-btn neon-university" href="{{ route('university.login') }}">🎓 University Login</a>
    @endif
</li>



                    <li class="nav-item"><a class="dropdown-item btn btn-primary nav-btn" href="{{route('offer-therapist')}}">Get Started</a></li>
                </ul>
            </div>
        </div>
    </nav>