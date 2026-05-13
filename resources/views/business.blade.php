@extends('ftemplate.layout')
@section('title') EAP Offerings - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection

@section('main')
<style>
    :root {
        --primary-blue: #2563eb;
        --primary-blue-light: #3b82f6;
        --primary-blue-dark: #1d4ed8;
        --secondary-indigo: #4f46e5;
        --accent-teal: #0d9488;
        --accent-emerald: #10b981;
        --accent-yellow: #f59e0b;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        --gradient-green: linear-gradient(135deg, var(--accent-emerald) 0%, var(--accent-teal) 100%);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }

    /* Hero Section */
    .eap-hero {
        min-height: 90vh;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(79, 70, 229, 0.9) 100%),
                    url('https://images.unsplash.com/photo-1559757148-5c350d0d3c56?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
        padding: 120px 0 80px;
        overflow: hidden;
    }

    .eap-hero::before {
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
        z-index: 2;
        color: white;
        max-width: 700px;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        background: linear-gradient(to right, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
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
        margin-bottom: 30px;
        max-width: 600px;
    }

    .hero-stats {
        display: flex;
        gap: 40px;
        margin-top: 40px;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--accent-yellow);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.9;
        margin-top: 5px;
    }

    /* Logo Carousel */
    .partners-section {
        padding: 60px 0;
        background: var(--light-bg);
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        color: var(--text-dark);
        margin-bottom: 50px;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: var(--gradient-primary);
        border-radius: 2px;
    }

    .logo-carousel {
        position: relative;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 40px;
    }

    .carousel-track {
        display: flex;
        gap: 40px;
        overflow-x: auto;
        scroll-behavior: smooth;
        padding: 20px 0;
        scrollbar-width: none;
    }

    .carousel-track::-webkit-scrollbar {
        display: none;
    }

    .logo-item {
        flex: 0 0 auto;
        width: 180px;
        height: 80px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
    }

    .logo-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }

    .logo-item img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
        filter: grayscale(100%);
        opacity: 0.7;
        transition: all 0.3s ease;
    }

    .logo-item:hover img {
        filter: grayscale(0);
        opacity: 1;
    }

    .carousel-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 50px;
        height: 50px;
        background: white;
        border: none;
        border-radius: 50%;
        box-shadow: var(--shadow-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10;
    }

    .carousel-btn:hover {
        background: var(--primary-blue);
        color: white;
        transform: translateY(-50%) scale(1.1);
    }

    .carousel-btn.prev {
        left: 0;
    }

    .carousel-btn.next {
        right: 0;
    }

    /* Features Section */
    .features-section {
        padding: 80px 0;
        background: white;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }

    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border-color: var(--primary-blue);
    }

    .feature-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 25px;
        background: var(--gradient-primary);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2rem;
    }

    .feature-title {
        font-size: 1.4rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 15px;
    }

    .feature-description {
        color: var(--text-light);
        line-height: 1.6;
        font-size: 0.95rem;
    }

    /* Stats Section */
    .stats-section {
        padding: 100px 0;
        background: var(--gradient-green);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .stats-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 10px;
        background: linear-gradient(90deg, var(--accent-yellow), transparent);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        text-align: center;
    }

    .stat-card {
        position: relative;
        z-index: 2;
    }

    .stat-card-number {
        font-size: 4rem;
        font-weight: 800;
        color: white;
        line-height: 1;
        margin-bottom: 15px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .stat-card-description {
        font-size: 1.1rem;
        opacity: 0.9;
        line-height: 1.4;
    }

    /* Testimonials */
    .testimonials-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .testimonial-slider {
        max-width: 900px;
        margin: 0 auto;
        position: relative;
    }

    .testimonial-card {
        background: white;
        border-radius: 20px;
        padding: 50px;
        box-shadow: var(--shadow-lg);
        text-align: center;
        position: relative;
        border: 2px solid transparent;
        background-clip: padding-box;
        background-image: linear-gradient(white, white), linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
        background-origin: border-box;
        background-clip: padding-box, border-box;
    }

    .testimonial-logo {
        width: 200px;
        margin: 0 auto 30px;
    }

    .testimonial-logo img {
        max-width: 100%;
        height: auto;
        filter: brightness(0) invert(0.3);
    }

    .testimonial-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--text-dark);
        font-style: italic;
        margin-bottom: 30px;
        position: relative;
        padding: 0 20px;
    }

    .testimonial-text::before,
    .testimonial-text::after {
        content: '"';
        font-size: 4rem;
        color: var(--primary-blue);
        opacity: 0.2;
        position: absolute;
        font-family: serif;
    }

    .testimonial-text::before {
        top: -20px;
        left: 0;
    }

    .testimonial-text::after {
        bottom: -40px;
        right: 0;
    }

    .testimonial-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
    }

    .testimonial-dots {
        display: flex;
        gap: 10px;
    }

    .testimonial-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--border-light);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .testimonial-dot.active {
        background: var(--primary-blue);
        transform: scale(1.2);
    }

    .testimonial-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: white;
        border: 2px solid var(--border-light);
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .testimonial-btn:hover {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
        transform: scale(1.1);
    }

    /* CTA Section */
    .cta-section {
        padding: 100px 0;
        background: var(--gradient-primary);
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
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none"><path d="M0,0 Q500,100 1000,0 L1000,100 L0,100 Z" fill="white"/></svg>');
        background-size: 100% auto;
        background-repeat: no-repeat;
        background-position: top;
        opacity: 0.05;
    }

    .cta-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .cta-description {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 600px;
        margin: 0 auto 40px;
        line-height: 1.6;
    }

    .cta-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        color: var(--primary-blue);
        padding: 18px 40px;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 99;
    }

    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        background: var(--accent-emerald);
        color: white;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .features-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .logo-item {
            width: 150px;
            height: 70px;
        }
    }

    @media (max-width: 768px) {
        .hero-title {
            font-size: 2.2rem;
        }
        
        .hero-stats {
            gap: 20px;
        }
        
        .stat-number {
            font-size: 2rem;
        }
        
        .features-grid {
            grid-template-columns: 1fr;
        }
        
        .testimonial-card {
            padding: 30px 20px;
        }
        
        .logo-carousel {
            padding: 0 20px;
        }
        
        .carousel-btn {
            width: 40px;
            height: 40px;
        }
    }

    @media (max-width: 576px) {
        .section-title {
            font-size: 2rem;
        }
        
        .cta-title {
            font-size: 2rem;
        }
        
        .stat-card-number {
            font-size: 3rem;
        }
        
        .logo-item {
            width: 120px;
            height: 60px;
            padding: 15px;
        }
    }
</style>

<!-- Hero Section -->
<section class="eap-hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Empower Your Workforce With Mental Wellness</h1>
            <p class="hero-description">
                Partner with Mindly to provide comprehensive mental health support for your employees. 
                Access our extensive network of certified therapists and deliver quality care that drives 
                productivity, retention, and overall well-being.
            </p>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">60+</div>
                    <div class="stat-label">EAP Partners</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24h</div>
                    <div class="stat-label">Therapist Match Time</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">30k+</div>
                    <div class="stat-label">Monthly Sessions</div>
                </div>
            </div>
            
            <a href="#contact" class="cta-button" style="margin-top: 30px;">
                <i class="fas fa-calendar-check"></i>
                Request a Demo
            </a>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="partners-section">
    <div class="container">
        <h2 class="section-title">Trusted by Industry Leaders</h2>
        
        <div class="logo-carousel">
            <button class="carousel-btn prev">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <div class="carousel-track" id="carouselTrack">
                <!-- Logos will be added here via JavaScript -->
            </div>
            
            <button class="carousel-btn next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card-number">60+</div>
                <div class="stat-card-description">Enterprise Partners Working With Us</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-number">24h</div>
                <div class="stat-card-description">Average Therapist Connection Time</div>
            </div>
            <div class="stat-card">
                <div class="stat-card-number">30k+</div>
                <div class="stat-card-description">EAP Sessions Delivered Monthly</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <h2 class="section-title">What You Get With Mindly EAP</h2>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="feature-title">Largest Therapist Network</h3>
                <p class="feature-description">
                    32,000+ licensed therapists across specialties, ensuring perfect matches for every employee's unique needs.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="feature-title">24-Hour Match Guarantee</h3>
                <p class="feature-description">
                    88% of employees connect with their therapist within 24 hours, minimizing wait times and maximizing support.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3 class="feature-title">Multiple Communication Channels</h3>
                <p class="feature-description">
                    Video, phone, and live chat options provide flexibility and comfort for every communication preference.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="feature-title">Comprehensive Analytics</h3>
                <p class="feature-description">
                    Real-time utilization reports and insights to measure program effectiveness and ROI.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3 class="feature-title">Pay-Per-Use Pricing</h3>
                <p class="feature-description">
                    Simple, transparent pricing based on actual usage without hidden fees or long-term commitments.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3 class="feature-title">14-Day Implementation</h3>
                <p class="feature-description">
                    Zero-integration rollout process gets your program live within two weeks of agreement.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="testimonials-section">
    <div class="container">
        <h2 class="section-title">What Our Partners Say</h2>
        
        <div class="testimonial-slider">
            <div class="testimonial-card" id="testimonialCard">
                <!-- Testimonial content loaded via JavaScript -->
            </div>
            
            <div class="testimonial-nav">
                <button class="testimonial-btn" id="prevTestimonial">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <div class="testimonial-dots" id="testimonialDots">
                    <!-- Dots loaded via JavaScript -->
                </div>
                
                <button class="testimonial-btn" id="nextTestimonial">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Ready to Transform Your Workplace?</h2>
        <p class="cta-description">
            Join the growing number of forward-thinking companies that prioritize employee mental health. 
            Schedule a personalized demo to see how Mindly can enhance your EAP offerings.
        </p>
        <a href="{{ route('contact') }}" class="cta-button">
            <i class="fas fa-calendar-check"></i>
            Request a Personalized Demo
        </a>
    </div>
</section>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    $(document).ready(function() {
        // Logo data
        const logos = [
            'https://therapy.webvire.com/public/Business/mci.png',
            'https://therapy.webvire.com/public/Business/melita.png',
            'https://therapy.webvire.com/public/Business/noom.png',
            'https://therapy.webvire.com/public/Business/peckham.png',
            'https://therapy.webvire.com/public/Business/right-networks.png',
            'https://therapy.webvire.com/public/Business/rmu.png',
            'https://therapy.webvire.com/public/Business/bpa-health.png',
            'https://therapy.webvire.com/public/Business/canopy.png',
            'https://therapy.webvire.com/public/Business/corpcare.png',
            'https://therapy.webvire.com/public/Business/lifematters.png',
            'https://therapy.webvire.com/public/Business/magellan.png',
            'https://therapy.webvire.com/public/Business/mines.png',
            'https://therapy.webvire.com/public/Business/wellspring.png',
            'https://therapy.webvire.com/public/Business/vital.png',
            'https://therapy.webvire.com/public/Business/acore.png',
            'https://therapy.webvire.com/public/Business/15five.png',
            'https://therapy.webvire.com/public/Business/alvotech.png',
            'https://therapy.webvire.com/public/Business/fostersource.png'
        ];
        
        // Testimonial data
        const testimonials = [
            {
                text: '"To supplement our telehealth network, Magellan Healthcare partnered with Mindly to ensure fast access to high-quality care for our members. Their matching algorithm that takes into consideration each member\'s individual preferences and needs, and a diversified group of 30,000+ licensed therapists are a few of the many features that members mention when saying they are very satisfied with the services. The Mindly team makes it easy to collaborate and continuously improve our offering."',
                logo: 'https://assets.betterhelp.com/bhorg/magellan-white.png?v=ab3ccb07d4f4'
            },
            {
                text: '"Mindly has been instrumental in expanding our mental health services. Their platform\'s ease of use combined with their extensive therapist network has resulted in outstanding member satisfaction scores. We\'ve seen a significant improvement in employee engagement and mental well-being since implementing their solution."',
                logo: 'https://assets.betterhelp.com/bhorg/concern-white.png?v=ab3ccb07d4f4'
            },
            {
                text: '"Our partnership with Mindly has enabled our members to easily access mental health services from anywhere. The platform is intuitive, the therapists are exceptional, and the support team is always responsive. The feedback from our users has been overwhelmingly positive, and we\'ve seen tangible improvements in workplace productivity and satisfaction."',
                logo: 'https://assets.betterhelp.com/bhorg/lifematters-white.png?v=ab3ccb07d4f4'
            }
        ];
        
        // Initialize logo carousel
        const carouselTrack = $('#carouselTrack');
        logos.forEach(logo => {
            carouselTrack.append(`
                <div class="logo-item">
                    <img src="${logo}" alt="Partner Logo" loading="lazy">
                </div>
            `);
        });
        
        // Logo carousel navigation
        $('.carousel-btn.next').click(function() {
            carouselTrack.animate({ scrollLeft: '+=200' }, 300);
        });
        
        $('.carousel-btn.prev').click(function() {
            carouselTrack.animate({ scrollLeft: '-=200' }, 300);
        });
        
        // Testimonial slider
        let currentTestimonial = 0;
        
        function updateTestimonial() {
            const testimonial = testimonials[currentTestimonial];
            $('#testimonialCard').html(`
                <div class="testimonial-logo">
                    <img src="${testimonial.logo}" alt="Company Logo">
                </div>
                <div class="testimonial-text">
                    ${testimonial.text}
                </div>
            `);
            
            // Update dots
            $('#testimonialDots').empty();
            testimonials.forEach((_, index) => {
                $('#testimonialDots').append(`
                    <div class="testimonial-dot ${index === currentTestimonial ? 'active' : ''}" 
                         data-index="${index}"></div>
                `);
            });
        }
        
        // Initialize testimonial
        updateTestimonial();
        
        // Testimonial navigation
        $('#nextTestimonial').click(function() {
            currentTestimonial = (currentTestimonial + 1) % testimonials.length;
            updateTestimonial();
        });
        
        $('#prevTestimonial').click(function() {
            currentTestimonial = (currentTestimonial - 1 + testimonials.length) % testimonials.length;
            updateTestimonial();
        });
        
        // Dot click
        $(document).on('click', '.testimonial-dot', function() {
            currentTestimonial = parseInt($(this).data('index'));
            updateTestimonial();
        });
        
        // Auto-advance testimonials
        setInterval(function() {
            currentTestimonial = (currentTestimonial + 1) % testimonials.length;
            updateTestimonial();
        }, 5000);
        
        // Smooth scroll for CTA button
        $('a[href^="#"]').on('click', function(e) {
            if (this.hash !== '') {
                e.preventDefault();
                const hash = this.hash;
                $('html, body').animate({
                    scrollTop: $(hash).offset().top - 100
                }, 800);
            }
        });
        
        // Add scroll animations
        function animateOnScroll() {
            $('.feature-card, .stat-card').each(function() {
                const elementTop = $(this).offset().top;
                const elementBottom = elementTop + $(this).outerHeight();
                const viewportTop = $(window).scrollTop();
                const viewportBottom = viewportTop + $(window).height();
                
                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('animate');
                }
            });
        }
        
        $(window).on('scroll', animateOnScroll);
        animateOnScroll(); // Initial check
    });
</script>
@endsection