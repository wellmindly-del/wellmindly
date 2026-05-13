<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>WellMindly</title>
  <link rel="icon" type="image/png" href="./assets/img/Purple_logo.png" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('public/assets/css/homenew.css') }}"/>

      <link href="{{ asset('public/assets/css/media.css') }}" rel="stylesheet">
</head> 
<style>
.nav-btn{
    background: linear-gradient(135deg,#6457bb,#11b8dd);
    color: #fff !important;
    padding: 8px 18px;
    border-radius: 25px;
    font-weight: 600;
    transition: all 0.3s ease;
    margin-left: 10px;
	font-weight: bold !important;
}

.nav-btn:hover{
    background: linear-gradient(135deg,#14a7c8,#d92650);
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
}

.nav-link.login-btn{
    display: inline-block;
}
</style>

<style>
/* ── Dropdown wrapper ── */
.service-mega-dropdown { position: static !important; }
 
/* Ensure Bootstrap's dropdown can stretch full */
.service-mega-dropdown .service-mega-menu {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  min-width: 600px;
  border: none;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 20px 60px rgba(0,0,0,0.13), 0 4px 16px rgba(0,0,0,0.07);
  padding: 0 !important;
  margin-top: 10px;
  animation: megaDrop 0.22s cubic-bezier(.34,1.4,.64,1) both;
}
 
@keyframes megaDrop {
  from { opacity: 0; transform: translateX(-50%) translateY(-10px); }
  to   { opacity: 1; transform: translateX(-50%) translateY(0); }
}
 
/* ── Inner layout ── */
.mega-inner {
  background: #fff;
  padding: 22px 24px 20px;
}
 
/* ── Header ── */
.mega-header {
  margin-bottom: 16px;
  padding-bottom: 12px;
  border-bottom: 1px solid #f1f5f9;
  display: flex;
  align-items: center;
  gap: 12px;
}
 
.mega-tagline {
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: #94a3b8;
}
 
.mega-title {
  font-size: 0.85rem;
  font-weight: 700;
  color: #1e293b;
  margin: 0;
}
 
/* ── Tiles grid ── */
.mega-tiles {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 10px;
}
 
/* ── Single Tile ── */
.mega-tile {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 14px 16px;
  border-radius: 12px;
  background: #f8fafc;
  border: 1.5px solid #e2e8f0;
  text-decoration: none !important;
  color: inherit;
  transition: all 0.22s cubic-bezier(.34,1.4,.64,1);
  position: relative;
  overflow: hidden;
}
 
.mega-tile::before {
  content: '';
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, var(--clr, #2563eb) 0%, var(--clr2, #3b82f6) 100%);
  opacity: 0;
  transition: opacity 0.22s ease;
  border-radius: 11px;
}
 
.mega-tile:hover {
  border-color: transparent;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
 
.mega-tile:hover::before { opacity: 1; }
 
.mega-tile:hover .tile-icon-wrap,
.mega-tile:hover .tile-name,
.mega-tile:hover .tile-desc,
.mega-tile:hover .tile-arrow {
  color: #fff;
}
 
.mega-tile:hover .tile-icon-wrap {
  background: rgba(255,255,255,0.2);
  border-color: rgba(255,255,255,0.3);
}
 
/* ── Icon wrap ── */
.tile-icon-wrap {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  background: linear-gradient(135deg, rgba(var(--clr-rgb, 37,99,235), 0.08), rgba(var(--clr-rgb, 59,130,246), 0.08));
  background: color-mix(in srgb, var(--clr) 10%, white);
  border: 1.5px solid color-mix(in srgb, var(--clr) 20%, white);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  position: relative;
  z-index: 1;
  transition: all 0.22s ease;
}
 
.tile-icon-wrap svg {
  width: 20px;
  height: 20px;
  stroke: var(--clr);
  transition: stroke 0.22s ease;
}
 
.mega-tile:hover .tile-icon-wrap svg {
  stroke: #fff;
}
 
/* ── Text ── */
.tile-body {
  display: flex;
  flex-direction: column;
  gap: 2px;
  flex: 1;
  position: relative;
  z-index: 1;
}
 
.tile-name {
  font-size: 0.9rem;
  font-weight: 700;
  color: #1e293b;
  transition: color 0.2s;
  line-height: 1.2;
}
 
.tile-desc {
  font-size: 0.73rem;
  color: #64748b;
  transition: color 0.2s;
  line-height: 1.3;
}
 
/* ── Arrow ── */
.tile-arrow {
  font-size: 1rem;
  color: #cbd5e1;
  position: relative;
  z-index: 1;
  transition: color 0.2s, transform 0.2s;
  flex-shrink: 0;
}
 
.mega-tile:hover .tile-arrow {
  transform: translateX(3px);
}
 
/* ── Mobile collapse ── */
@media (max-width: 768px) {
  .service-mega-dropdown .service-mega-menu {
    min-width: calc(100vw - 32px);
    left: 16px;
    transform: none;
  }
  .mega-tiles {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 991px) {

  .service-mega-dropdown .service-mega-menu {
    display: none !important;
    position: relative !important;
    transform: none !important;
    left: 0 !important;
    min-width: 100% !important;
    margin-top: 10px;
  }

  .service-mega-dropdown.open .service-mega-menu {
    display: block !important;
  }

}
</style>


<body>
  <div class="page-wrap">
    <header class="wm-nav">
      <nav class="navbar navbar-expand-lg">
        <a href="#" class="wm-logo navbar-brand me-0" aria-label="WellMindly">
          <img src="{{ asset('public/assets/img/Group 75.svg') }}" alt="WellMindly logo" class="wm-logo-image" />
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas"
          data-bs-target="#mainNav" aria-controls="mainNav" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="mainNav" aria-labelledby="mainNavLabel">
          <div class="offcanvas-header">
            <a href="#" class="wm-logo" aria-label="WellMindly">
              <img src="{{ asset('public/assets/img/Group 75.svg') }}" alt="WellMindly logo" class="wm-logo-image" />
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>
          <div class="offcanvas-body">
            <ul class="navbar-nav ms-lg-auto gap-lg-4">
              <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}">Home</a>
              </li>
            <!--  <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  Service
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="{{route('business')}}">EAP</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{route('advice')}}">Employers</a>
                  </li>
				   <li>
                    <a class="dropdown-item" href="{{route('advice2')}}">Brokers</a>
                  </li>
				   <li>
                    <a class="dropdown-item" href="{{route('jobs')}}">Other Business</a>
                  </li>
                </ul>
              </li>-->
			  
			  			  <li class="nav-item dropdown service-mega-dropdown">
  <a class="nav-link dropdown-toggle service-toggle" href="#" role="button" data-bs-toggle="dropdown"
    aria-expanded="false" data-bs-auto-close="outside">
    Service
  </a>
 
  <div class="dropdown-menu service-mega-menu p-0">
    <div class="mega-inner">
      <div class="mega-header">
        <span class="mega-tagline">What we offer</span>
        <h6 class="mega-title">Our Services</h6>
      </div>
      <div class="mega-tiles">
 
        <!-- EAP -->
        <a href="#" class="mega-tile">
          <div class="tile-icon-wrap" style="--clr: #2563eb; --clr2: #3b82f6;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
              <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
          </div>
          <div class="tile-body">
            <span class="tile-name">Student Anxiety and Overthinking:</span>
            <span class="tile-desc">Students often feel overwhelmed by constant pressure to perform well, which leads to excessive worrying about studies, future, and expectations. 😟📚</span>
          </div>
          <span class="tile-arrow">→</span>
        </a>
 
        <!-- Employers -->
        <a href="#" class="mega-tile">
          <div class="tile-icon-wrap" style="--clr: #0d9488; --clr2: #10b981;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="7" width="20" height="14" rx="2"/>
              <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
              <line x1="12" y1="12" x2="12" y2="16"/>
              <line x1="10" y1="14" x2="14" y2="14"/>
            </svg>
          </div>
          <div class="tile-body">
            <span class="tile-name">Academic Pressure and Burnout:</span>
            <span class="tile-desc">Continuous academic expectations and heavy workloads can leave students mentally and physically exhausted, reducing motivation and overall well-being. 😓📚</span>
          </div>
          <span class="tile-arrow">→</span>
        </a>
 
        <!-- Brokers -->
        <a href="#" class="mega-tile">
          <div class="tile-icon-wrap" style="--clr: #7c3aed; --clr2: #a855f7;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/>
              <path d="M12 8v4l3 3"/>
              <path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49"/>
            </svg>
          </div>  
          <div class="tile-body">
            <span class="tile-name">Identity, Purpose, and Career Confusion:</span>
            <span class="tile-desc">Many students struggle to understand who they are and what path to choose, leading to uncertainty about their future and career direction. 🤔🎓</span>
          </div>
          <span class="tile-arrow">→</span>
        </a>
 
        <!-- Other Business -->
        <a href="#" class="mega-tile">
          <div class="tile-icon-wrap" style="--clr: #ea580c; --clr2: #f97316;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="3"/>
              <path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/>
              <path d="M15.54 8.46a5 5 0 0 1 0 7.07M8.46 8.46a5 5 0 0 0 0 7.07"/>
            </svg>
          </div>
          <div class="tile-body">
            <span class="tile-name">Relationships, Loneliness, and Emotional Pain:</span>
            <span class="tile-desc">Relationships, Loneliness, and Emotional Pain:

Students may feel isolated or emotionally hurt when friendships, family connections, or romantic relationships become complicated or distant. 💔🙂
 </span>
          </div>
          <span class="tile-arrow">→</span>
        </a>
 
      </div>
    </div>
  </div>
</li>
			  
              <li class="nav-item">
                <a class="nav-link" href="{{route('about')}}">About us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{route('contact')}}">Contact</a>
              </li>
			  @guest
			      <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  Registration
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="{{route('customer-registration-form')}}">Customer Registration</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{route('therapist-registration-form')}}">Counsellor Registration</a>
                  </li>
                </ul>
              </li>
			  @endguest
			  
              <li class="nav-item">
                <a class="nav-link" href="{{route('blogs')}}">Blog</a>
              </li>
			  			  <li class="nav-item">
    @if(Auth::guard('university')->check())
        <!-- University logged in -->
        <a class="btn btn-primary nav-btn" href="{{ route('university.dashboard') }}">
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
              <li class="nav-item dropdown nav-btn-login ms-lg-3">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">Login</a>
				 <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="{{ route('login') }}">🩺 Counsellor Login</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{ route('login') }}">👥 Customer Login</a>
                  </li>
				   <li>
                    <a class="dropdown-item" href="{{ route('university.login') }}">🎓 University Login</a>
                  </li>
				 
                </ul>
              </li>
			  @endif
			  </li>
              <li class="nav-item nav-btn-started">
                <a class="nav-link" href="{{ route('offer-therapist') }}">Get Started</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <!-- Sticky Header Duplicate -->
    <div class="sticky-header">
      <div class="page-wrap" style="padding-bottom: 0;">
        <header class="wm-nav">
          <nav class="navbar navbar-expand-lg">
            <a href="#" class="wm-logo navbar-brand me-0" aria-label="WellMindly">
              <img src="{{ asset('public/assets/img/Group 75.svg') }}" alt="WellMindly logo" class="wm-logo-image" />
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas"
              data-bs-target="#stickyNav" aria-controls="stickyNav" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="stickyNav" aria-labelledby="stickyNavLabel">
              <div class="offcanvas-header">
                <a href="#" class="wm-logo" aria-label="WellMindly">
                  <img src="./assets/img/Group 75.svg" alt="WellMindly logo" class="wm-logo-image" />
                </a>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
              </div>
              <div class="offcanvas-body">
                <ul class="navbar-nav mx-lg-auto gap-lg-4">
                  <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                  </li>
                       <!--   <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  Service
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="{{route('business')}}">EAP</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{route('advice')}}">Employers</a>
                  </li>
				   <li>
                    <a class="dropdown-item" href="{{route('advice2')}}">Brokers</a>
                  </li>
				   <li>
                    <a class="dropdown-item" href="{{route('jobs')}}">Other Business</a>
                  </li>
                </ul>
              </li> -->
			  
			  			  <li class="nav-item dropdown service-mega-dropdown">
  <a class="nav-link dropdown-toggle service-toggle" href="#" role="button" data-bs-toggle="dropdown"
    aria-expanded="false" data-bs-auto-close="outside">
    Service
  </a>
 
  <div class="dropdown-menu service-mega-menu p-0">
    <div class="mega-inner">
      <div class="mega-header">
        <span class="mega-tagline">What we offer</span>
        <h6 class="mega-title">Our Services</h6>
      </div>
      <div class="mega-tiles">
 
        <!-- EAP -->
        <a href="#" class="mega-tile">
          <div class="tile-icon-wrap" style="--clr: #2563eb; --clr2: #3b82f6;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
              <polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
          </div>
          <div class="tile-body">
            <span class="tile-name">Student Anxiety and Overthinking:</span>
            <span class="tile-desc">Students often feel overwhelmed by constant pressure to perform well, which leads to excessive worrying about studies, future, and expectations. 😟📚</span>
          </div>
          <span class="tile-arrow">→</span>
        </a>
 
        <!-- Employers -->
        <a href="#" class="mega-tile">
          <div class="tile-icon-wrap" style="--clr: #0d9488; --clr2: #10b981;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <rect x="2" y="7" width="20" height="14" rx="2"/>
              <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
              <line x1="12" y1="12" x2="12" y2="16"/>
              <line x1="10" y1="14" x2="14" y2="14"/>
            </svg>
          </div>
          <div class="tile-body">
            <span class="tile-name">Academic Pressure and Burnout:</span>
            <span class="tile-desc">Continuous academic expectations and heavy workloads can leave students mentally and physically exhausted, reducing motivation and overall well-being. 😓📚</span>
          </div>
          <span class="tile-arrow">→</span>
        </a>
 
        <!-- Brokers -->
        <a href="#" class="mega-tile">
          <div class="tile-icon-wrap" style="--clr: #7c3aed; --clr2: #a855f7;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/>
              <path d="M12 8v4l3 3"/>
              <path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49"/>
            </svg>
          </div>
          <div class="tile-body">
            <span class="tile-name">Identity, Purpose, and Career Confusion:</span>
            <span class="tile-desc">Many students struggle to understand who they are and what path to choose, leading to uncertainty about their future and career direction. 🤔🎓</span>
          </div>
          <span class="tile-arrow">→</span>
        </a>
 
        <!-- Other Business -->
        <a href="#" class="mega-tile">
          <div class="tile-icon-wrap" style="--clr: #ea580c; --clr2: #f97316;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="3"/>
              <path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/>
              <path d="M15.54 8.46a5 5 0 0 1 0 7.07M8.46 8.46a5 5 0 0 0 0 7.07"/>
            </svg>
          </div>
          <div class="tile-body">
            <span class="tile-name">Relationships, Loneliness, and Emotional Pain:</span>
            <span class="tile-desc">Relationships, Loneliness, and Emotional Pain:

Students may feel isolated or emotionally hurt when friendships, family connections, or romantic relationships become complicated or distant. 💔🙂
 </span>
          </div>
          <span class="tile-arrow">→</span>
        </a>
 
      </div>
    </div>
  </div>
</li>
 
              <li class="nav-item">
                <a class="nav-link" href="{{route('about')}}">About us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{route('contact')}}">Contact</a>
              </li>
			  
			      <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  Registration
                </a>
                <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="{{route('customer-registration-form')}}">Customer Registration</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{route('therapist-registration-form')}}">Counsellor Registration</a>
                  </li>
                </ul>
              </li>
			  
              <li class="nav-item">
                <a class="nav-link" href="{{route('blogs')}}">Blog</a>
              </li>
			  
			  <li class="nav-item">
    @if(Auth::guard('university')->check())
        <!-- University logged in -->
        <a class="btn btn-primary nav-btn" href="{{ route('university.dashboard') }}">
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
              <li class="nav-item dropdown nav-btn-login ms-lg-3">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                  aria-expanded="false">Login</a>
				 <ul class="dropdown-menu">
                  <li>
                    <a class="dropdown-item" href="{{ route('login') }}">🩺 Counsellor Login</a>
                  </li>
                  <li>
                    <a class="dropdown-item" href="{{ route('login') }}">👥 Customer Login</a>
                  </li>
				   <li>
                    <a class="dropdown-item" href="{{ route('university.login') }}">🎓 University Login</a>
                  </li>
				 
                </ul>
              </li>
			  @endif
			  </li>
              <li class="nav-item nav-btn-started">
                <a class="nav-link" href="{{ route('offer-therapist') }}">Get Started</a>
              </li>
                </ul>
              </div>
            </div>
          </nav>
        </header>
      </div>
    </div>



    <main>
      <section class="hero">
        <div class="row align-items-center g-4 g-lg-5">
          <div class="col-lg-6">
            <h1 class="hero-title">You Don’t Have to Carry It Alone.</h1>
            <p class="hero-copy">
              WellMindly blends human care with smart tools to give you
              structured emotional support whenever you need it.
            </p>
			
@php
    if(auth()->check()) {
        // Logged-in users ke liye role based dashboard
        $checkInUrl = match(auth()->user()->role) {
            'admin' => route('admin.dashboard'),
            'therapist' => route('therapist.dashboard'),
            'user' => route('customer.dashboard'),
            default => route('login'), // fallback
        };
    } else {
        // Guest ke liye login page
        $checkInUrl = route('login');
    }
@endphp

<button onclick="window.location.href='{{ $checkInUrl }}'" class="btn-primary-pill">
    Start Your 2 Minute Check In →
</button>

           <!-- <button onclick="window.location.href='{{ route('login') }}'" class="btn-primary-pill">
              Start Your 2 Minute Check In →
            </button>-->
          </div>
          <div class="col-lg-6">
            <div class="hero-art-wrap">
              <div class="illustration-placeholder">
                <img src="{{ asset('public/assets/img/hero.svg') }}" alt="Hero support illustration" />
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="highlight-banner mt-5">
        Designed for real student lives
      </section>

      <section class="card-row my-5">
        <div class="row g-3 g-lg-4">
          <div class="col-md-4">
            <article class="student-card">
              <div class="student-icon" aria-hidden="true"></div>
              <h3>For Students</h3>
              <p>
                Simple steps that make a real difference in your daily life.
              </p>
              <ul class="student-list">
                <li>Quick emotional check in</li>
                <li>Guided tools for anxiety</li>
                <li>Personal dashboards</li>
                <li>Connect with a counselor</li>
              </ul>
              <button class="student-btn" type="button">Explore tools</button>
            </article>
          </div>
          <div class="col-md-8">
            <article class="alone-card">
              <h3>You are not alone</h3>
              <div class="alone-placeholder">
                <img style="width: min(100%, 334px); height: auto; max-height: 338px"
                  src="{{ asset('public/assets/img/Group 1000005307.svg') }}" alt="You are not alone illustration" />
              </div>
            </article>
          </div>
        </div>
      </section>

      <section class="vision-band my-5">
        <div class="vision-inner">
          <div class="row align-items-center g-4">
            <div class="col-md-6">
              <div class="vision-placeholder">
                <img src="{{ asset('public/assets/img/img3.png') }}" alt="Our vision illustration" />
              </div>
            </div>
            <div class="col-md-6">
              <div class="vision-copy">
                <h2>Our Vision</h2>
                <p>
                  A future where emotional clarity is part of education.
                  Seeking help should feel natural and safe, built into the
                  everyday student experience.
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="safety my-5">
        <h2>Safety and Ethics</h2>
        <p>
          Built with responsibility at the core. We are entirely transparent
          about what we are, and what we are not.
        </p>

        <div class="ethics-list">
          <div class="ethics-item">
            <span>Non-medical mental wellness platform</span>
            <span class="ethics-mark">✓</span>
          </div>
          <div class="ethics-item inactive">
            <span>Diagnoses or psychiatric treatment</span>
            <span class="ethics-mark">✕</span>
          </div>
          <div class="ethics-item">
            <span>Replaces emergency services</span>
            <span class="ethics-mark">✕</span>
          </div>
          <div class="ethics-item inactive">
            <span>Structured emotional support &amp; tools</span>
            <span class="ethics-mark">✓</span>
          </div>
          <div class="ethics-item">
            <span>Clear pathways for additional care</span>
            <span class="ethics-mark">✓</span>
          </div>
          <div class="ethics-item inactive">
            <span>Consent, privacy, and ethical boundaries</span>
            <span class="ethics-mark">✓</span>
          </div>
          <div class="ethics-item">
            <span>Meaningful engagement over rushed interactions</span>
            <span class="ethics-mark">✓</span>
          </div>
        </div>
      </section>
    </main>

    <footer class="footer-row">
      <div class="row g-3 g-lg-4">
        <div class="col-md-6">
          <div class="footer-card footer-left">
            <a href="#" class="wm-logo" aria-label="WellMindly">
              <img src="{{ asset('public/assets/img/Group 75.svg') }}" alt="WellMindly logo" class="wm-logo-image" />
            </a>

            <div class="footer-links row row-cols-3 row-cols-sm-3 gx-3 gy-2">
              <div class="col">
                <a href="{{route('about')}}">About</a>
                <a href="{{ route('offer-therapist') }}">Services</a>
                <a href="{{ route('therapists.all') }}">Therapists</a>
                <a href="{{route('blogs')}}">Resources</a>
                <a href="{{route('contact')}}">Contact</a>
              </div>
			  <!-- we can add social media links from blog -->
			  @if(!empty($siteInfo['facebook']) || !empty($siteInfo['instagram']) || !empty($siteInfo['linkedin']))
              <div class="col">
		   @if(!empty($siteInfo['instagram']))
                <a href="{{ $siteInfo['instagram'] }}" target="_blank">Instagram</a>
			@endif
				 @if(!empty($siteInfo['facebook']))
                <a href="{{ $siteInfo['facebook'] }}" target="_blank">Facebook</a>
			@endif
                <a href="#">YouTube</a>
				@if(!empty($siteInfo['linkedin']))
                <a href="{{ $siteInfo['linkedin'] }}" target="_blank">LinkedIn</a>
			@endif
              </div>
			  @endif
              <div class="col">
                <a href="{{ route('term-services') }}">Terms Of Use</a>
                <a href="{{ route('privacy-policies') }}">Privacy & Policy</a>
              </div>
            </div>

            <div class="footer-copy">
              © [2026] Well Mindly. All Rights Reserved
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="footer-card footer-right">
            <h3>Find Support, Guidance, and Balance.</h3>
			<a href="{{ route('contact') }}">
            <button class="btn" type="button">Find Support Now</button>
			</a>
          </div>
        </div>
      </div>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Sticky Navbar on Scroll
    const stickyHeader = document.querySelector('.sticky-header');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 200) {
        stickyHeader.classList.add('show');
      } else {
        stickyHeader.classList.remove('show');
      }
    });
  </script>
  <script>
document.querySelectorAll('.service-toggle').forEach(function(el) {
  el.addEventListener('click', function(e) {
    if (window.innerWidth < 992) {
      e.preventDefault();

      let parent = this.closest('.service-mega-dropdown');
      let menu = parent.querySelector('.service-mega-menu');

      // toggle class on parent
      parent.classList.toggle('open');

      // close others
      document.querySelectorAll('.service-mega-dropdown').forEach(item => {
        if (item !== parent) {
          item.classList.remove('open');
        }
      });
    }
  });
});
</script>
</body>

</html>