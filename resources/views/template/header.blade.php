    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
    <img src="{{ asset('public/' . (get_website_data('headerimage', 'image')->data ?? 'noimage.png')) }}" class="logo">


            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
			
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item mx-2"><a class="nav-link" href="{{route('home')}}">Home</a></li>
                    <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" id="servicesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Business
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="servicesDropdown">
                            <li><a class="dropdown-item" href="{{route('business')}}">EAP</a></li>
                            <li><a class="dropdown-item" href="{{route('advice')}}">Employers</a></li>
                            <li><a class="dropdown-item" href="{{route('advice2')}}">Brokers</a></li>
                            <li><a class="dropdown-item" href="{{route('jobs')}}">Other Business</a></li>
                        </ul>
                    </li>
                    <li class="nav-item mx-2"><a class="nav-link" href="{{route('about')}}">About</a></li>
                    <li class="nav-item mx-2"><a class="nav-link" href="{{route('contact')}}">Contact</a></li>
					
                    @if(!auth()->check())
			        <li class="nav-item dropdown mx-2">
                        <a class="nav-link dropdown-toggle" href="#" id="registrationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Registration
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="registrationDropdown">
                            <li><a class="dropdown-item" href="{{route('customer-registration-form')}}">Customer Registration</a></li>
                            <li><a class="dropdown-item" href="{{route('therapist-registration-form')}}">Therapist Registration</a></li>
                        </ul>
                    </li> 
					@endif

                    <li class="nav-item mx-2"><a class="nav-link" href="{{route('blogs')}}">Blog</a></li>
					@if(!auth()->check())
<li class="nav-item mx-2">
    <a class="nav-link" href="{{ route('university.login') }}">
        University Login
    </a>
</li>
@endif


                    <li class="nav-item mx-2"> 
                    @php if(!auth()->user()){ @endphp
                     <a class="nav-link login-btn" href="{{route('login')}}">Login</a></li> 
                    @php }else{
                    if(auth()->user()->role=='admin'){ @endphp
                        <a class="nav-link login-btn" href="{{route('admin.dashboard')}}">Dashboard</a></li> 
                    @php    } elseif(auth()->user()->role=='therapist'){ @endphp
                        <a class="nav-link login-btn" href="{{route('therapist.dashboard')}}">Dashboard</a></li> 
                    @php    } elseif(auth()->user()->role=='user'){ @endphp
                        <a class="nav-link login-btn" href="{{route('customer.dashboard')}}">Dashboard</a></li> 
                    @php    } else{  @endphp
                    <form method="post" action="{{route('logout')}}">
                        @csrf
                       <button type="submit" class="nav-link login-btn" href="{{route('logout')}}">Logout</button>
                     </form>
                    @php } }  @endphp
                    </li>
                    <li class="nav-item mx-2"><a class="btn btn-primary" href="{{route('offer-therapist')}}">Get Started</a></li>
                </ul>
            </div>
        </div>
    </nav>
