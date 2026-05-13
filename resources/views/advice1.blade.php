@extends('ftemplate.layout')
@section('title') Brokers - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection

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

    /* Hero Section - Match EAP page colors */
    .brokers-hero {
        min-height: 90vh;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(79, 70, 229, 0.9) 100%),
                    url('https://therapy.webvire.com/public/Business/brokers-hero.png?v=1');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
        padding: 120px 0 80px;
        overflow: hidden;
    }

    .brokers-hero::before {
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

    /* Benefits Section - Match EAP features section */
    .benefits-section {
        padding: 80px 0;
        background: white;
    }

    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }

    .benefit-card {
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

    .benefit-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--gradient-primary);
    }

    .benefit-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        border-color: var(--primary-blue);
    }

    .benefit-icon {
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

    .benefit-title {
        font-size: 1.4rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 15px;
    }

    .benefit-description {
        color: var(--text-light);
        line-height: 1.6;
        font-size: 0.95rem;
    }

    /* Standards Section - Match EAP testimonials section */
    .standards-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        position: relative;
        overflow: hidden;
    }

    .standards-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    @media (max-width: 992px) {
        .standards-container {
            grid-template-columns: 1fr;
            gap: 40px;
        }
    }

    .standards-image {
        text-align: center;
    }

    .standards-image img {
        max-width: 100%;
        height: auto;
        border-radius: 20px;
        box-shadow: var(--shadow-lg);
        transition: transform 0.3s ease;
    }

    .standards-image img:hover {
        transform: scale(1.02);
    }

    .standards-content h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .standards-content p {
        font-size: 1.1rem;
        line-height: 1.6;
        color: var(--text-light);
        margin-bottom: 30px;
    }

    /* Security Features */
    .security-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }

    .security-card {
        background: white;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        box-shadow: var(--shadow-lg);
        border: 2px solid transparent;
        background-clip: padding-box;
        background-image: linear-gradient(white, white), linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
        background-origin: border-box;
        background-clip: padding-box, border-box;
        transition: all 0.3s ease;
        position: relative;
    }

    .security-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .security-icon {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
        background: var(--gradient-primary);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
    }

    .security-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .security-description {
        font-size: 0.95rem;
        color: var(--text-light);
        line-height: 1.5;
    }

    /* CTA Section - Match EAP CTA */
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
        .benefits-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        
        .logo-item {
            width: 150px;
            height: 70px;
        }
        
        .security-features {
            grid-template-columns: repeat(2, 1fr);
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
        
        .benefits-grid {
            grid-template-columns: 1fr;
        }
        
        .logo-carousel {
            padding: 0 20px;
        }
        
        .carousel-btn {
            width: 40px;
            height: 40px;
        }
        
        .security-features {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .section-title {
            font-size: 2rem;
        }
        
        .cta-title {
            font-size: 2rem;
        }
        
        .logo-item {
            width: 120px;
            height: 60px;
            padding: 15px;
        }
        
        .standards-content h2 {
            font-size: 2rem;
        }
    }

    .cta-custom-container{
      position: relative;
    }
</style>

<!-- Hero Section -->
<section class="brokers-hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Empower Your Clients with Industry-Leading Mental Health Solutions</h1>
            <p class="hero-description">
                As the largest mental health provider in the industry, with over 750,000 sessions every month, 
                we offer brokers unparalleled experience and comprehensive solutions for their clients' well-being needs.
            </p>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">750k+</div>
                    <div class="stat-label">Monthly Sessions</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">32k+</div>
                    <div class="stat-label">Licensed Therapists</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">88%</div>
                    <div class="stat-label">24-Hour Match Rate</div>
                </div>
            </div>
            
            <a href="#contact" class="cta-button" style="margin-top: 30px; background: var(--accent-yellow); color: white;">
                <i class="fas fa-handshake"></i>
                Partner With Us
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
                <!-- Logos loaded via JavaScript -->
            </div>
            
            <button class="carousel-btn next">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<!-- Benefits Section -->
<section class="benefits-section">
    <div class="container">
        <h2 class="section-title">Comprehensive Benefits for Your Clients</h2>
        
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="benefit-title">Largest Therapist Network</h3>
                <p class="benefit-description">
                    32,000+ licensed therapists across specialties, ensuring perfect matches for every client's unique mental health needs.
                </p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="benefit-title">24-Hour Match Guarantee</h3>
                <p class="benefit-description">
                    88% of clients connect with their therapist within 24 hours, ensuring timely support when it's needed most.
                </p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-comments"></i>
                </div>
                <h3 class="benefit-title">Flexible Communication Options</h3>
                <p class="benefit-description">
                    Video, phone, and live chat sessions provide flexibility and comfort for every communication preference.
                </p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="benefit-title">Comprehensive Analytics</h3>
                <p class="benefit-description">
                    Real-time utilization reports and insights to help clients measure program effectiveness and ROI.
                </p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3 class="benefit-title">Transparent Pricing Model</h3>
                <p class="benefit-description">
                    Simple, pay-per-use pricing without hidden fees or long-term commitments, making budgeting predictable.
                </p>
            </div>
            
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3 class="benefit-title">Rapid Implementation</h3>
                <p class="benefit-description">
                    Zero-integration rollout process gets programs live within 14 days, minimizing disruption for clients.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Standards Section -->
<section class="standards-section">
    <div class="standards-container">
        <div class="standards-image">
            <img src="https://therapy.webvire.com/public/Business/zoomillustration.png?v=ab3ccb07d4f4" 
                 alt="Industry Standards" loading="lazy">
        </div>
        
        <div class="standards-content">
            <h2>Setting the Gold Standard for Mental Health Care</h2>
            <p>
                As the benchmark for online mental health services, we deliver clinically-proven results 
                with uncompromising quality. Our commitment to excellence ensures your clients receive 
                the highest standard of care available in the industry.
            </p>
            
            <div class="security-features">
                <div class="security-card">
                    <div class="security-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h4 class="security-title">Banking-Grade Security</h4>
                    <p class="security-description">
                        256-bit encryption ensures total privacy and confidentiality for all client communications.
                    </p>
                </div>
                
                <div class="security-card">
                    <div class="security-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 class="security-title">HITRUST Certified</h4>
                    <p class="security-description">
                        HITRUST Risk-based, 2-year (r2) Certified for enterprise-grade security and compliance.
                    </p>
                </div>
                
                <div class="security-card">
                    <div class="security-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4 class="security-title">Quality Assurance</h4>
                    <p class="security-description">
                        Built on state-of-the-art technology with rigorous clinical oversight and continuous improvement.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container cta-custom-container">
        <h2 class="cta-title">Partner with the Industry Leader</h2>
        <p class="cta-description">
            Join thousands of successful brokers who trust Mindly to provide their clients with 
            exceptional mental health solutions. Schedule a consultation to learn how our 
            partnership program can enhance your offerings.
        </p>
        <a href="{{ route('contact') }}" class="cta-button">
            <i class="fas fa-calendar-check"></i>
            Schedule a Partnership Consultation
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
        
        // Animate elements on scroll
        function animateOnScroll() {
            $('.benefit-card, .security-card').each(function() {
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
        
        // Add parallax effect to hero
        $(window).on('scroll', function() {
            const scrolled = $(window).scrollTop();
            $('.brokers-hero').css('background-position-y', `${scrolled * 0.5}px`);
        });
        
        // Logo carousel auto-scroll
        let autoScrollDirection = 1;
        function autoScrollLogos() {
            const track = $('.carousel-track')[0];
            if (track.scrollLeft >= track.scrollWidth - track.clientWidth - 10) {
                autoScrollDirection = -1;
            } else if (track.scrollLeft <= 10) {
                autoScrollDirection = 1;
            }
            
            track.scrollLeft += autoScrollDirection * 2;
        }
        
        // Start auto-scroll
        let scrollInterval = setInterval(autoScrollLogos, 50);
        
        // Pause auto-scroll on hover
        $('.carousel-track').hover(
            function() { clearInterval(scrollInterval); },
            function() { scrollInterval = setInterval(autoScrollLogos, 50); }
        );
    });
</script>
@endsection