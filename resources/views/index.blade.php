@extends('ftemplate.layout')
@section('main')

<style>
{{-- index.blade.php mein @section('metadata') ke andar add karo --}}

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,700;1,400&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</style>
<style>
/* ── MEET THERAPISTS SECTION ── */
.meet-therapists-section {
    padding: 90px 0;
    background: linear-gradient(180deg, #fff 0%, #f0f4f8 100%);
    position: relative;
}

.meet-inner {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 24px;
    text-align: center;
}

.meet-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    /*background: #ccfbf1;*/
	 background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    /*color: #0a7870;*/
	color: white;
    border: 1px solid rgba(13,148,136,.2);
    padding: 6px 18px;
    border-radius: 30px;
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    margin-bottom: 18px;
}

.meet-title {
    /*font-family: 'Fraunces', serif; */
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 700;
    line-height: 1.15;
    color: #0e1c2a;
    margin-bottom: 16px;
}

.meet-title span {
   /* font-style: italic;  */
  /*  color: #0d9488;*/
      color: #667eea;
	
}

.meet-subtitle {
    font-size: 1rem;
    color: #4b6070;
    max-width: 540px;
    margin: 0 auto 48px;
    line-height: 1.7;
}

/* Preview Cards */
.meet-preview {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 48px;
}

.meet-preview-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 24px 16px;
    text-align: center;
    box-shadow: 0 4px 24px rgba(14,28,42,.08);
    border: 1.5px solid #dde4ec;
    transition: all .3s ease;
    text-decoration: none;
    color: inherit;
    display: block; 
}

.meet-preview-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 48px rgba(14,28,42,.13);
    border-color: #11b8dd;
    color: inherit;
    text-decoration: none;
}

.meet-preview-photo {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    object-fit: cover;
    margin: 0 auto 12px;
    border: 3px solid #ccfbf1;
    box-shadow: 0 0 0 3px rgba(13,148,136,.15);
    display: block;
}

.meet-preview-name {
    font-weight: 700;
    font-size: .92rem;
    color: #0e1c2a;
    margin-bottom: 4px;
}

.meet-preview-style {
    font-size: .75rem;
    /*color: #0d9488;*/
    color: #667eea;
    font-weight: 600;
}

/* CTA Button */
.meet-cta {
    display: inline-flex;
    align-items: center;
    gap: 12px;
   /* background: #0e1c2a;*/
    background: #11b8dd;
    color: #ffffff;
    padding: 16px 40px;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 700;
    text-decoration: none;
    transition: all .3s ease;
    box-shadow: 0 8px 30px rgba(14,28,42,.2);
    letter-spacing: .02em;
}

.meet-cta:hover {
    background: #0d9488;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 14px 40px rgba(13,148,136,.35);
    text-decoration: none;
}

.meet-cta-arrow {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .9rem;
    transition: transform .3s;
}

.meet-cta:hover .meet-cta-arrow {
    transform: translateX(4px);
}

/* Count Badge */
.meet-count-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #4b6070;
    font-size: .85rem;
    margin-top: 18px;
}

.meet-count-badge strong {
    color: #0e1c2a;
    font-weight: 700;
}

/* Responsive */
@media (max-width: 768px) {
    .meet-preview {
        grid-template-columns: repeat(2, 1fr);
    }
    .meet-therapists-section {
        padding: 60px 0;
    }
}

@media (max-width: 480px) {
    .meet-preview {
        grid-template-columns: repeat(2, 1fr);
    }
    .meet-cta {
        padding: 14px 28px;
        font-size: .9rem;
    }
}
</style>


    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 hero-content text-start">
                    <h1 class="hero-title text-start">
                        Empowering<br>Transformation from Within
                        <svg class="hero-title-vector" width="211" height="62" viewBox="0 0 211 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M208.755 24.9357C205.465 26.4953 198.056 30.5981 191.755 32.5065C179.923 36.9642 165.32 39.0716 154.32 36.2691C150.791 35.2042 147.852 33.4329 145.437 31.1336C147.03 28.6557 148.451 26.0863 149.533 23.3371C150.242 21.4204 150.982 19.4683 151.144 17.4194C151.267 14.9799 150.759 12.5447 150.205 10.1902C149.597 7.77449 148.864 5.27763 147.241 3.33463C144.318 -0.00648799 141.066 -0.434053 137.66 2.53013C129.531 9.42427 134.619 23.6578 140.217 30.7515C140.493 31.117 140.774 31.4582 141.065 31.8041C140.429 32.734 139.786 33.6309 139.142 34.5121C135.678 39.4003 131.333 44.6786 127.77 47.7499C117.998 56.6156 105.411 62.2012 96.0973 53.4983C89.4276 48.2814 87.9258 39.9909 86.933 30.3663C86.3262 21.569 84.0779 8.18709 72.7432 8.54293C62.677 10.0683 55.0057 17.3728 47.1847 23.293C39.4541 29.1712 32.0739 35.2675 23.437 38.4681C18.1139 40.3704 11.5387 40.7241 5.90087 40.3161C4.50501 40.2071 3.12736 39.9095 1.76361 39.5944C1.47907 39.5533 1.17002 39.6282 0.931806 39.8022C0.144928 40.3523 0.443131 41.7336 1.44264 41.848C4.60766 42.7123 7.8947 42.8004 11.1548 42.7388C14.8731 42.7104 18.6037 42.3709 22.2036 41.3894C27.4177 40.0811 32.0955 37.2876 36.567 34.3907C43.5981 29.8128 50.0486 24.4238 56.7701 19.4287C62.1442 15.2718 68.9024 11.4356 73.8397 11.4609C84.4363 12.4495 82.7999 28.2685 85.0878 39.5757C86.0444 44.3853 87.7681 49.2385 90.9555 53.0358C96.1209 58.6384 102.479 62.3068 110.296 60.7775C123.171 58.5572 133.38 47.9328 140.81 37.8096C141.676 36.6272 142.551 35.4379 143.397 34.226C148.017 38.4537 153.95 40.7356 160.38 41.0613C169.244 42.1082 178.129 40.7907 186.658 38.3487C193.687 36.292 200.608 33.8047 206.968 30.143C208.162 29.354 209.72 28.8967 210.6 27.7545C211.398 26.5144 210.245 24.7282 208.755 24.9357ZM138.805 20.8649C136.43 14.1466 135.687 7.82419 140.936 4.44162C140.999 4.40268 141.074 4.3624 141.135 4.32173C141.379 4.19867 141.634 4.08037 141.897 3.98688C141.984 3.96704 142.029 3.94601 142.083 3.93193C142.101 3.93188 142.124 3.92136 142.141 3.91739L142.157 3.91561C143.136 4.14553 142.784 4.02279 143.955 4.85415C144.056 4.96363 144.244 5.12689 144.381 5.25022C146.761 8.15899 147.193 11.5078 147.849 15.7859C148.01 19.6738 145.899 24.2312 143.16 28.624C141.363 26.3674 139.929 23.7479 138.805 20.8649Z" fill="#F9A825"/> 
                        </svg>
                    </h1>
                    <p class="hero-subtitle text-start">Unlock Your Full Individual and Collective Potential Through Inner Strengths, Guidance, and Emotional Well-being</p>
                    <a href="#" class="btn btn-primary btn-lg">Discover More</a>
                </div>
                <div class="col-lg-5 text-end">
                   <img src="{{ asset('public/' . (get_website_data('sildeimage', 'image')->data ?? 'noimage.png')) }}" class="hero-logo-1" alt="Hero">
                </div>
            </div>
        </div>
    </section>

    <!-- Therapy Cards Section -->
    <section class="therapy-cards-section">
        <div class="container">
            <h2 class="section-title">You deserve to be happy.</h2>
            <p class="section-subtitle">What type of therapy are you looking for?</p>
            
            <div class="row">
                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="therapy-card">
                        <div class="therapy-icon">
                          	<img src="{{ asset('public/' . (get_website_data('centerimage1', 'image')->data ?? 'noimage.png')) }}" alt="Individual">
                        </div>
                        <div class="therapy-footer d-flex justify-content-between align-items-center mt-auto">
                            <div class="text-start">
                                <h4 class="mb-1">Individual</h4>
                                <p class="mb-0">For myself</p>
                            </div>
                            <div class="btn">
                                              <a href="{{route('chat.message',['type'=>'Individual'])}}"> <i class="fas fa-arrow-right"></i> </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="therapy-card">
                        <div class="therapy-icon">
                          <img src="{{ asset('public/' . (get_website_data('centerimage2', 'image')->data ?? 'noimage.png')) }}" alt="Couples">
                        </div>
                        <div class="therapy-footer d-flex justify-content-between align-items-center mt-auto">
                            <div class="text-start">
                                <h4 class="mb-1">Couples</h4>
                                <p class="mb-0">For me and my partner</p>
                            </div>
                            <div class="btn">
                               <a href="{{route('chat.message',['type'=>'Couples'])}}"> <i class="fas fa-arrow-right"></i> </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 mb-4 animate-on-scroll">
                    <div class="therapy-card">
                        <div class="therapy-icon">
                            <img src="{{ asset('public/' . (get_website_data('centerimage3', 'image')->data ?? 'noimage.png')) }}" alt="Academic">
                        </div>
                        <div class="therapy-footer d-flex justify-content-between align-items-center mt-auto">
                            <div class="text-start">
                                <h4 class="mb-1">Academic</h4>
                                <p class="mb-0">For Students</p>
                            </div>
                            <div class="btn">
                                   <a href="{{route('chat.message',['type'=>'Student'])}}"><i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center mb-4 mb-lg-0 animate-on-scroll">
                    <img src="{{ asset('public/' . (get_website_data('websiteimage1', 'image')->data ?? 'noimage.png')) }}" alt="Stats" height="350">
                </div>
                <div class="col-lg-6 animate-on-scroll">
                    <div class="stats-list">
                
        <div class="stat-card">
           <span class="stat-number">{{ get_website_data('number1', 'text')->data }}</span>

            <p class="stat-label">{{ get_website_data('text1', 'text')->data }}</p>
        </div>

        <div class="stat-card">
            <span class="stat-number">{{ get_website_data('number2', 'text')->data }}</span>
            <p class="stat-label">{{ get_website_data('text2', 'text')->data }}</p>
        </div>

        <div class="stat-card">
            <span class="stat-number">{{ get_website_data('number3', 'text')->data }}</span>
            <p class="stat-label">{{ get_website_data('text3', 'text')->data }}</p>
        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
	
	<!-- Meet Our Therapists Section — homepage pe add karo -->
<section class="meet-therapists-section">
    <div class="meet-inner">
        <div class="meet-eyebrow">
            <i class="fas fa-user-md"></i> Our Specialists
        </div>
        <h2 class="meet-title">
            Meet Our <span>Certified</span><br>Counsellor
        </h2>
        <p class="meet-subtitle">
            Hand-picked, verified professionals ready to guide you
            toward better mental health and well-being.
        </p>
 
        <!-- Preview: first 4 therapists -->
        <div class="meet-preview">
            @foreach($previewTherapists as $pt)
            @php
                $t = $pt->therapist ?? $pt;
                $fn = ucfirst($t->first_name ?? 'N/A');
				$mn = ucfirst($t->middle_name ?? 'N/A');
                $ln = ucfirst($t->last_name ?? '');
                $photo = !empty($t->profile_photo)
                    ? asset('public/'.$t->profile_photo)
                    : 'https://ui-avatars.com/api/?name='.urlencode($fn).'&background=0d9488&color=fff&size=150';
                $slug = 'dr-' . Str::slug("$fn $ln");
                $tid  = $pt->therapist_id ?? $t->id;
            @endphp
            <a href="{{ route('therapist.detail', [$tid, $slug]) }}" class="meet-preview-card">
                <img src="{{ $photo }}" alt="Dr. {{ $fn }}" class="meet-preview-photo">
                <div class="meet-preview-name"> {{ $fn }} {{ $mn }} {{ $ln }}</div>
                <div class="meet-preview-style">{{ $t->therapy_style ?? 'Therapist' }}</div>
            </a>
            @endforeach
        </div>
 
        <a href="{{ route('therapists.all') }}" class="meet-cta">
            View All Counsellors
            <span class="meet-cta-arrow"><i class="fas fa-arrow-right"></i></span>
        </a>
 
        <div class="meet-count-badge">
            <i class="fas fa-users"></i>
            <strong>{{ $Therapists }}</strong> verified Counsellors available
        </div>
    </div>
</section>


    <!-- Transform Section Hero -->
    <section class="transform-section-hero text-center">
        <h2>Empower Transform Achieve</h2>
    </section>

    <!-- Transform Section -->
    <section class="transform-section">
     <div class="container">
    <div class="row align-items-center">
      <!-- Left Illustration -->
      <div class="col-lg-6 text-center" style="margin-bottom:10px;">
         <img src="{{ asset('public/' . (get_website_data('websiteimage2', 'image')->data ?? 'noimage.png')) }}" alt="Achieve" class="img-fluid" height="350">
      </div>

      <!-- Right Content -->
      <div class="col-lg-6">
        <div class="feature-block">
          <h4>{{ get_website_data('title1', 'text')->data }}</h4>
          <p>{{ get_website_data('description1', 'text')->data }}</p>
        </div>
        <div class="feature-block">
          <h4>{{ get_website_data('title2', 'text')->data }}</h4>
          <p>{{ get_website_data('description2', 'text')->data }}</p>
        </div>
        <div class="feature-block">
          <h4>{{ get_website_data('title3', 'text')->data }}</h4>
          <p>{{ get_website_data('description3', 'text')->data }}</p>
        </div>
      </div>
    </div>
    <div class="row mt-5">
      <div class="col-12 d-flex justify-content-center">
        <a href="#" class="btn btn-lg start-btn">Start Now</a>
      </div>
    </div>
  </div>
    </section>

    <!-- Comparison Section -->
    <section class="comparison-section">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--dark);">Well Mindly VS In-Office Therapy</h2>
            <div class="comparison-table animate-on-scroll">
                <div class="row table-header">
                    <div class="col-6"></div>
                    <div class="col-3 mindly-header">
                        <span>
                            <img src="{{ asset('public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png') }}" alt="Mindly" height="26">
                        </span>
                    </div>
                    <div class="col-3 office-header">
                        <span>In-Office</span>
                    </div>
                </div>
                <div class="comparison-row row g-0">
                    <div class="col-6 comparison-feature">Provided by a qualified therapist</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-check"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">In-office visits</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-times"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-check"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Messaging any time</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Chat sessions</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Phone sessions</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Video sessions</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Easy scheduling</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Digital worksheets</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Group sessions</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Smart provider matching</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Easy to switch providers</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
                <div class="comparison-row row">
                    <div class="col-6 comparison-feature">Access therapy from anywhere</div>
                    <div class="col-3 check-col mindly-col"><i class="fas fa-check"></i></div>
                    <div class="col-3 check-col"><i class="fas fa-times"></i></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom Cards Section -->
   <section class="bottom-cards-section">
        <div class="container">
            <h2 class="text-center mb-5" style="color: var(--text-dark);">Unleash Potential, Inspire Leadership, and Build Coaching Success</h2>
            <div class="row">
           <div class="col-lg-4">
				<div class="bottom-card">
					<div class="text-center">
						<img src="{{ asset('public/' . (get_website_data('cardimage1', 'image')->data ?? 'noimage.png')) }}" 
							 alt="Card Image" 
							 height="250px" width="335px">
					</div>
					<div class="text-center mt-2">
						<p>{{ get_website_data('cardtext1', 'text')->data ?? '' }}</p>
					</div>
					<div class="text-end">
						<a href="{{ get_website_data('cardurl1', 'text')->data ?? '#' }}" 
						   class="btn btn-outline-light btn-sm rounded-circle">
							<i class="fas fa-arrow-right"></i>
						</a>
					</div>
				</div>
			</div>

                <div class="col-lg-4">
                    <div class="bottom-card">
                        <div class="text-center">
                          	<img src="{{ asset('public/' . (get_website_data('cardimage2', 'image')->data ?? 'noimage.png')) }}" 
							 alt="Card Image" 
							 height="250px" width="335px">
                        </div>
                        <div class="text-center mt-2">
                         	<p>{{ get_website_data('cardtext2', 'text')->data ?? '' }}</p>
                        </div>
                        <div class="text-end">
                           <a href="{{ get_website_data('cardurl2', 'text')->data ?? '#' }}" 
						   class="btn btn-outline-light btn-sm rounded-circle">
							<i class="fas fa-arrow-right"></i>
						</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bottom-card">
                        <div class="text-center">
                        	<img src="{{ asset('public/' . (get_website_data('cardimage3', 'image')->data ?? 'noimage.png')) }}" 
							 alt="Card Image" 
							 height="250px" width="335px">
                        </div>

                        <div class="text-center mt-2">
                          	<p>{{ get_website_data('cardtext3', 'text')->data ?? '' }}</p>
                        </div>
                        <div class="text-end">
                            <a href="{{ get_website_data('cardurl1', 'text')->data ?? '#' }}" 
						   class="btn btn-outline-light btn-sm rounded-circle">
							<i class="fas fa-arrow-right"></i>
						</a>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </section>



    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Scroll animation
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
 @endsection