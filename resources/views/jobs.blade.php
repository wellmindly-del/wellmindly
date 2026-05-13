@extends('ftemplate.layout')
@section('title') Other Business - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection

@section('main')
<style>
    :root {
        --primary-indigo: #4f46e5;
        --primary-indigo-light: #6366f1;
        --primary-indigo-dark: #4338ca;
        --secondary-purple: #7c3aed;
        --accent-teal: #0d9488;
        --accent-amber: #f59e0b;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --gradient-indigo: linear-gradient(135deg, var(--primary-indigo) 0%, var(--secondary-purple) 100%);
        --gradient-teal: linear-gradient(135deg, var(--accent-teal) 0%, #0d9488 100%);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --shadow-xl: 0 20px 40px -10px rgba(0, 0, 0, 0.15);
    }

    /* Hero Section */
    .business-hero {
        min-height: 90vh;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.9) 0%, rgba(124, 58, 237, 0.9) 100%),
                    url('https://therapy.webvire.com/public/Business/other-orgs-hero.png?v=1&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
        padding: 120px 0 80px;
        overflow: hidden;
    }

    .business-hero::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 100px;
        background: white;
        clip-path: polygon(0 100%, 100% 0, 100% 100%);
    }

    .hero-content {
        position: relative;
        z-index: 10;
        color: white;
        max-width: 800px;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 1.5rem;
        background: linear-gradient(90deg, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.5rem;
        }
    }

    .hero-description {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 2rem;
        max-width: 600px;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 2rem;
        margin: 3rem 0;
    }

    .stat-box {
        text-align: center;
        padding: 1.5rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        transition: transform 0.3s ease;
    }

    .stat-box:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.15);
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--accent-amber);
        margin-bottom: 0.5rem;
        display: block;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.8;
        color: white;
    }

    /* Introduction Section */
    .introduction-section {
        padding: 80px 0;
        background: white;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: var(--gradient-indigo);
        border-radius: 2px;
    }

    .section-subtitle {
        font-size: 1.2rem;
        text-align: center;
        color: var(--text-light);
        max-width: 700px;
        margin: 0 auto 3rem;
        line-height: 1.6;
    }

    /* Business Categories */
    .categories-section {
        padding: 80px 0;
        background: var(--light-bg);
        position: relative;
    }

    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .category-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: var(--shadow-lg);
        border: 2px solid transparent;
        background-clip: padding-box;
        background-image: linear-gradient(white, white), var(--gradient-indigo);
        background-origin: border-box;
        background-clip: padding-box, border-box;
        transition: all 0.3s ease;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .category-card:hover {
        transform: translateY(-10px);
        box-shadow: var(--shadow-xl);
        background-image: linear-gradient(white, white), linear-gradient(135deg, var(--primary-indigo-dark), var(--secondary-purple));
    }

    .category-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1.5rem;
        background: var(--gradient-indigo);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
        transition: transform 0.3s ease;
    }

    .category-card:hover .category-icon {
        transform: scale(1.1) rotate(5deg);
    }

    .category-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1rem;
    }

    .category-description {
        color: var(--text-light);
        line-height: 1.6;
        margin-bottom: 1.5rem;
        font-size: 0.95rem;
    }

    /* Features Grid */
    .features-section {
        padding: 80px 0;
        background: white;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
        margin-top: 3rem;
    }

    .feature-item {
        text-align: center;
        padding: 2rem;
    }

    .feature-icon-wrapper {
        width: 70px;
        height: 70px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-indigo);
        font-size: 1.8rem;
        transition: all 0.3s ease;
    }

    .feature-item:hover .feature-icon-wrapper {
        background: var(--gradient-indigo);
        color: white;
        transform: scale(1.1);
    }

    .feature-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.75rem;
    }

    .feature-description {
        color: var(--text-light);
        font-size: 0.9rem;
        line-height: 1.5;
    }

    /* University Section */
    .university-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .university-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    @media (max-width: 992px) {
        .university-content {
            grid-template-columns: 1fr;
            gap: 3rem;
        }
    }

    .university-image {
        text-align: center;
    }

    .university-image img {
        max-width: 100%;
        height: auto;
        border-radius: 20px;
        box-shadow: var(--shadow-xl);
        transition: transform 0.3s ease;
    }

    .university-image img:hover {
        transform: scale(1.02);
    }

    .university-text h2 {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .university-text p {
        font-size: 1.1rem;
        line-height: 1.6;
        color: var(--text-light);
        margin-bottom: 2rem;
    }

    /* Non-Profit Section */
    .nonprofit-section {
        padding: 80px 0;
        background: white;
    }

    .nonprofit-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
    }

    @media (max-width: 992px) {
        .nonprofit-content {
            grid-template-columns: 1fr;
            gap: 3rem;
        }
    }

    .nonprofit-image {
        text-align: center;
        order: 2;
    }

    .nonprofit-text {
        order: 1;
    }

    .nonprofit-text h2 {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
        line-height: 1.2;
    }

    .nonprofit-text p {
        font-size: 1.1rem;
        line-height: 1.6;
        color: var(--text-light);
        margin-bottom: 2rem;
    }

    /* CTA Section */
    .cta-section {
        padding: 100px 0;
        background: var(--gradient-indigo);
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 100%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none"><path d="M0,0 Q500,80 1000,0 L1000,100 L0,100 Z" fill="white"/></svg>');
        background-size: 100% auto;
        background-repeat: no-repeat;
        background-position: top;
        opacity: 0.05;
    }

    .cta-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 2;
    }

    .cta-description {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto 3rem;
        line-height: 1.6;
        position: relative;
        z-index: 2;
    }

    .cta-button {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        background: white;
        color: var(--primary-indigo);
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 2;
    }

    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        background: var(--accent-amber);
        color: white;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .categories-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }
        .section-title {
            font-size: 2rem;
        }
        .categories-grid {
            grid-template-columns: 1fr;
        }
        .features-grid {
            grid-template-columns: 1fr;
        }
        .stat-number {
            font-size: 2rem;
        }
        .university-text h2,
        .nonprofit-text h2 {
            font-size: 1.8rem;
        }
    }

    @media (max-width: 480px) {
        .cta-title {
            font-size: 2rem;
        }
        .cta-button {
            padding: 0.875rem 2rem;
        }
        .category-card,
        .feature-item {
            padding: 1.5rem;
        }
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fade-in-up {
        animation: fadeInUp 0.6s ease forwards;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .floating {
        animation: float 3s ease-in-out infinite;
    }
</style>

<!-- Hero Section -->
<section class="business-hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title fade-in-up">
                Comprehensive Mental Health Solutions for Every Organization
            </h1>
            <p class="hero-description fade-in-up">
                As the industry leader with over 750,000 sessions monthly, we deliver 
                scalable mental health solutions tailored to organizations of all sizes 
                and sectors.
            </p>
            
            <div class="stats-grid fade-in-up">
                <div class="stat-box">
                    <span class="stat-number" data-count="750">750K+</span>
                    <span class="stat-label">Monthly Sessions</span>
                </div>
                <div class="stat-box">
                    <span class="stat-number" data-count="32">32K+</span>
                    <span class="stat-label">Licensed Therapists</span>
                </div>
                <div class="stat-box">
                    <span class="stat-number" data-count="88">88%</span>
                    <span class="stat-label">24-Hour Match Rate</span>
                </div>
                <div class="stat-box">
                    <span class="stat-number" data-count="1000">1000+</span>
                    <span class="stat-label">Partner Organizations</span>
                </div>
            </div>
            
            <a href="#solutions" class="cta-button fade-in-up">
                <i class="fas fa-calendar-check"></i>
                Explore Solutions
            </a>
        </div>
    </div>
</section>

<!-- Introduction Section -->
<section class="introduction-section" id="solutions">
    <div class="container">
        <h2 class="section-title fade-in-up">Scalable Solutions for Every Organization</h2>
        <p class="section-subtitle fade-in-up">
            Whether your team has five members or is a Fortune 500 company, our flexible, 
            usage-based plans provide comprehensive mental health support that scales with your needs.
        </p>
    </div>
</section>

<!-- Business Categories -->
<section class="categories-section">
    <div class="container">
        <div class="categories-grid">
            <div class="category-card fade-in-up">
                <div class="category-icon">
                    <i class="fas fa-university"></i>
                </div>
                <h3 class="category-title">Educational Institutions</h3>
                <p class="category-description">
                    Support student mental health with our scalable platform designed for 
                    academic environments. Free up campus resources for acute cases while 
                    providing accessible care to all students.
                </p>
                <a href="#universities" class="cta-button" style="padding: 0.75rem 1.5rem; font-size: 0.95rem;">
                    Learn More
                </a>
            </div>
            
            <div class="category-card fade-in-up">
                <div class="category-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h3 class="category-title">Non-Profit Organizations</h3>
                <p class="category-description">
                    Specialized solutions for mission-driven organizations. We offer 
                    customized packages to support your team's mental well-being while 
                    respecting budget constraints.
                </p>
                <a href="#nonprofits" class="cta-button" style="padding: 0.75rem 1.5rem; font-size: 0.95rem;">
                    Learn More
                </a>
            </div>
            
            <div class="category-card fade-in-up">
                <div class="category-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h3 class="category-title">Small & Medium Businesses</h3>
                <p class="category-description">
                    Affordable mental health solutions designed for growing businesses. 
                    Improve employee well-being, reduce burnout, and boost productivity 
                    with our flexible plans.
                </p>
                <a href="#contact" class="cta-button" style="padding: 0.75rem 1.5rem; font-size: 0.95rem;">
                    Learn More
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <h2 class="section-title fade-in-up">Why Organizations Choose Mindly</h2>
        
        <div class="features-grid">
            <div class="feature-item fade-in-up">
                <div class="feature-icon-wrapper">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="feature-title">Largest Network</h3>
                <p class="feature-description">
                    32,000+ therapists across specialties and demographics
                </p>
            </div>
            
            <div class="feature-item fade-in-up">
                <div class="feature-icon-wrapper">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="feature-title">Rapid Matching</h3>
                <p class="feature-description">
                    88% of users matched with a therapist within 24 hours
                </p>
            </div>
            
            <div class="feature-item fade-in-up">
                <div class="feature-icon-wrapper">
                    <i class="fas fa-comments"></i>
                </div>
                <h3 class="feature-title">Flexible Communication</h3>
                <p class="feature-description">
                    Video, phone, and chat sessions to suit every preference
                </p>
            </div>
            
            <div class="feature-item fade-in-up">
                <div class="feature-icon-wrapper">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="feature-title">Comprehensive Analytics</h3>
                <p class="feature-description">
                    Real-time utilization reports and ROI tracking
                </p>
            </div>
        </div>
    </div>
</section>

<!-- University Section -->
<section class="university-section" id="universities">
    <div class="university-content">
        <div class="university-image fade-in-up">
            <img src="https://therapy.webvire.com/public/Business/hat.png?v=ab3ccb07d4f4" 
                 alt="University Mental Health" loading="lazy" class="floating">
        </div>
        
        <div class="university-text fade-in-up">
            <h2>Transform Student Mental Health Support</h2>
            <p>
                Mindly provides educational institutions with a scalable solution to 
                address student mental health needs efficiently. Our platform allows 
                universities to allocate campus-based resources to acute cases while 
                ensuring all students have access to timely, professional support.
            </p>
            <p>
                With flexible scheduling, diverse therapist options, and secure 
                communication channels, we help create a healthier, more productive 
                campus environment.
            </p>
            <a href="#contact" class="cta-button">
                <i class="fas fa-graduation-cap"></i>
                University Solutions
            </a>
        </div>
    </div>
</section>

<!-- Non-Profit Section -->
<section class="nonprofit-section" id="nonprofits">
    <div class="nonprofit-content">
        <div class="nonprofit-text fade-in-up">
            <h2>Mental Health Support for Mission-Driven Teams</h2>
            <p>
                We proudly partner with non-profit organizations to provide accessible 
                mental health services for their workforce. Understanding budget 
                constraints, we offer tailored solutions that respect financial 
                limitations while delivering exceptional care.
            </p>
            <p>
                Our flexible pricing models and specialized packages ensure that 
                mission-driven teams receive the support they need to continue 
                making a difference in their communities.
            </p>
            <a href="#contact" class="cta-button">
                <i class="fas fa-hands-helping"></i>
                Non-Profit Packages
            </a>
        </div>
        
        <div class="nonprofit-image fade-in-up">
            <img src="https://therapy.webvire.com/public/Business/nonprofit.png?v=ab3ccb07d4f4" 
                 alt="Non-Profit Mental Health" loading="lazy" class="floating">
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title fade-in-up">Ready to Transform Your Organization's Mental Health?</h2>
        <p class="cta-description fade-in-up">
            Join thousands of organizations that trust Mindly for comprehensive, 
            scalable mental health solutions. Schedule a consultation to discover 
            how we can support your team's well-being.
        </p>
        <a href="{{ route('contact') }}" class="cta-button fade-in-up">
            <i class="fas fa-calendar-alt"></i>
            Schedule a Consultation
        </a>
    </div>
</section>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    $(document).ready(function() {
        // Animated number counters
        function animateCounters() {
            $('.stat-number').each(function() {
                const $this = $(this);
                const text = $this.text();
                const target = parseInt(text.replace('K+', '').replace('%', ''));
                
                $this.css('opacity', '0');
                
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            $this.css('opacity', '1');
                            
                            if (text.includes('K+')) {
                                // Animate thousands
                                let count = 0;
                                const increment = target / 20;
                                const timer = setInterval(() => {
                                    count += increment;
                                    if (count >= target) {
                                        count = target;
                                        clearInterval(timer);
                                    }
                                    $this.text(Math.floor(count) + 'K+');
                                }, 50);
                            } else if (text.includes('%')) {
                                // Animate percentages
                                let count = 0;
                                const timer = setInterval(() => {
                                    count++;
                                    if (count >= target) {
                                        clearInterval(timer);
                                    }
                                    $this.text(count + '%');
                                }, 30);
                            }
                            
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.5 });
                
                observer.observe(this);
            });
        }
        
        // Initialize animations
        animateCounters();
        
        // Add scroll animations
        function initScrollAnimations() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in-up');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            // Observe all animated elements
            $('.fade-in-up').each(function() {
                observer.observe(this);
            });
        }
        
        initScrollAnimations();
        
        // Smooth scrolling for anchor links
        $('a[href^="#"]').on('click', function(e) {
            if (this.hash !== '') {
                e.preventDefault();
                const hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top - 100
                }, 800);
            }
        });
        
        // Add hover effects to cards
        $('.category-card, .feature-item').hover(
            function() {
                $(this).addClass('animate');
            },
            function() {
                $(this).removeClass('animate');
            }
        );
        
        // Parallax effect for hero
        $(window).on('scroll', function() {
            const scrolled = $(window).scrollTop();
            $('.business-hero').css('background-position-y', `${scrolled * 0.5}px`);
        });
        
        // Floating animation for images
        function initFloatingAnimations() {
            $('.floating').each(function(index) {
                $(this).css('animation-delay', `${index * 0.5}s`);
            });
        }
        
        initFloatingAnimations();
    });
</script>
@endsection