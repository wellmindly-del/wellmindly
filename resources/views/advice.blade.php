@extends('ftemplate.layout')
@section('title') Employers - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection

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
    .employers-hero {
        min-height: 90vh;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(79, 70, 229, 0.9) 100%),
                    url('https://images.unsplash.com/photo-1552664730-d307ca884978?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
        padding: 120px 0 80px;
        overflow: hidden;
    }

    .employers-hero::before {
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

    /* Clinical Results Section - Match EAP stats section */
    .clinical-results {
        padding: 100px 0;
        background: var(--gradient-green);
        color: white;
        position: relative;
        overflow: hidden;
    }

    .clinical-results::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 10px;
        background: linear-gradient(90deg, var(--accent-yellow), transparent);
    }

    .results-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    @media (max-width: 992px) {
        .results-container {
            grid-template-columns: 1fr;
            gap: 40px;
        }
    }

    .results-content h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .results-content p {
        font-size: 1.1rem;
        line-height: 1.6;
        opacity: 0.9;
        margin-bottom: 30px;
    }

    .results-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }

    .result-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .result-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.15);
        border-color: var(--accent-yellow);
    }

    .result-percentage {
        font-size: 4rem;
        font-weight: 800;
        color: white;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        line-height: 1;
        margin-bottom: 10px;
        display: block;
    }

    .result-description {
        font-size: 1.1rem;
        opacity: 0.9;
        line-height: 1.4;
    }

    .result-note {
        font-size: 0.85rem;
        opacity: 0.7;
        margin-top: 20px;
        font-style: italic;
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

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: var(--gradient-primary);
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

    /* Testimonials Slider */
    .testimonials-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .testimonial-slider {
        max-width: 1200px;
        margin: 0 auto;
        position: relative;
        padding: 0 60px;
    }

    .testimonial-wrapper {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
        margin-bottom: 40px;
    }

    @media (max-width: 992px) {
        .testimonial-wrapper {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .testimonial-wrapper {
            grid-template-columns: 1fr;
        }
    }

    .testimonial-card {
        background: white;
        border-radius: 20px;
        padding: 40px 30px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
        position: relative;
    }

    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        border-color: var(--primary-blue);
    }

    .stars {
        color: var(--accent-yellow);
        font-size: 1.2rem;
        margin-bottom: 20px;
        display: flex;
        gap: 2px;
    }

    .testimonial-text {
        font-size: 1rem;
        line-height: 1.7;
        color: var(--text-light);
        margin-bottom: 25px;
        font-style: italic;
        position: relative;
    }

    .testimonial-text::before {
        content: '"';
        font-size: 3rem;
        color: var(--primary-blue);
        opacity: 0.2;
        position: absolute;
        top: -15px;
        left: -10px;
        font-family: serif;
    }

    .employee-info {
        display: flex;
        align-items: center;
        gap: 15px;
        padding-top: 20px;
        border-top: 1px solid var(--border-light);
    }

    .employee-icon {
        width: 50px;
        height: 50px;
        background: var(--gradient-green);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .employee-details h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .employee-details p {
        font-size: 0.9rem;
        color: var(--text-light);
    }

    .slider-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
    }

    .slider-dots {
        display: flex;
        gap: 10px;
    }

    .slider-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--border-light);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .slider-dot.active {
        background: var(--primary-blue);
        transform: scale(1.2);
    }

    .slider-btn {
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

    .slider-btn:hover {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
        transform: scale(1.1);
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
        
        .results-stats {
            grid-template-columns: 1fr;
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
        
        .result-percentage {
            font-size: 3rem;
        }
        
        .logo-item {
            width: 120px;
            height: 60px;
            padding: 15px;
        }
        
        .testimonial-slider {
            padding: 0 20px;
        }
    }
</style>

<!-- Hero Section -->
<section class="employers-hero">
    <div class="container">
        <div class="hero-content">
            <h1 class="hero-title">Industry Leadership in Employee Mental Health</h1>
            <p class="hero-description">
                As the largest mental health provider in the industry, with over 750,000 sessions every month, 
                we have more experience than anyone else in supporting your employees' mental well-being.
            </p>
            
            <div class="hero-stats">
                <div class="stat-item">
                    <div class="stat-number">750k+</div>
                    <div class="stat-label">Monthly Sessions</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">32k+</div>
                    <div class="stat-label">Therapists</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">88%</div>
                    <div class="stat-label">24h Match Rate</div>
                </div>
            </div>
            
            <a href="{{ route('contact') }}" class="cta-button" style="margin-top: 30px;">
                <i class="fas fa-calendar-check"></i>
                Request a Demo
            </a>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="partners-section">
    <div class="container">
        <h2 class="section-title">Trusted by Leading Organizations</h2>
        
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

<!-- Clinical Results Section -->
<section class="clinical-results">
    <div class="results-container">
        <div class="results-content">
            <h2>Evidence-Based Clinical Results</h2>
            <p>
                Since 2013, Mindly has supported millions of clients and hundreds of organizations 
                by providing clinically-proven and evidence-based results for companies seeking 
                to improve employee well-being.
            </p>
            <a href="#contact" class="cta-button" style="background: var(--accent-yellow); color: white;">
                <i class="fas fa-chart-line"></i>
                View Full Results
            </a>
            <p class="result-note">* After 6 weeks of therapy on Mindly</p>
        </div>
        
        <div class="results-stats">
            <div class="result-card">
                <span class="result-percentage">69%</span>
                <div class="result-description">report improved anxiety symptoms</div>
            </div>
            
            <div class="result-card">
                <span class="result-percentage">73%</span>
                <div class="result-description">report improved depression symptoms</div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <h2 class="section-title">Comprehensive Mental Health Solutions</h2>
        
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
                <h3 class="feature-title">Flexible Communication</h3>
                <p class="feature-description">
                    Video, phone, and live chat options provide flexibility and comfort for every communication preference.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="feature-title">Advanced Analytics Dashboard</h3>
                <p class="feature-description">
                    Real-time utilization reports and insights to measure program effectiveness and ROI.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <h3 class="feature-title">Transparent Pricing</h3>
                <p class="feature-description">
                    Simple, transparent pricing based on actual usage without hidden fees or long-term commitments.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h3 class="feature-title">Rapid Implementation</h3>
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
        <h2 class="section-title">Employee Testimonials</h2>
        
        <div class="testimonial-slider">
            <div class="testimonial-wrapper" id="testimonialWrapper">
                <!-- Testimonials loaded via JavaScript -->
            </div>
            
            <div class="slider-nav">
                <button class="slider-btn" id="prevTestimonial">
                    <i class="fas fa-chevron-left"></i>
                </button>
                
                <div class="slider-dots" id="sliderDots">
                    <!-- Dots loaded via JavaScript -->
                </div>
                
                <button class="slider-btn" id="nextTestimonial">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Transform Your Workplace Culture</h2>
        <p class="cta-description">
            Join thousands of forward-thinking companies that prioritize employee mental health. 
            Schedule a personalized demo to see how Mindly can enhance your employee benefits program.
        </p>
        <a href="{{ route('contact') }}" class="cta-button">
            <i class="fas fa-calendar-check"></i>
            Schedule a Demo Today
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
            [
                {
                    text: "Fernanda has been incredibly supportive with my varied questions and concerns. Her guidance has been instrumental in helping me navigate work-related stress.",
                    company: "Fortune 100 Company",
                    initials: "JH"
                },
                {
                    text: "My therapist responds in a very timely manner and provides thoughtful, practical advice. After each session, I feel more hopeful and confident about my career path.",
                    company: "Fortune 100 Company",
                    initials: "MS"
                },
                {
                    text: "The sessions have been very helpful in managing workplace anxiety. I've gained valuable tools that I can apply both professionally and personally.",
                    company: "Fortune 500 Company",
                    initials: "TK"
                }
            ],
            [
                {
                    text: "Amazing support from a very friendly therapist. The convenience of online sessions has made it easy to prioritize my mental health alongside my demanding work schedule.",
                    company: "Global Tech Company",
                    initials: "AR"
                },
                {
                    text: "Very helpful sessions that provide both support and practical strategies. My therapist is a great listener and always offers valuable insights.",
                    company: "Fortune 50 Company",
                    initials: "LP"
                },
                {
                    text: "The flexibility to schedule sessions around my work hours has been a game-changer. I've seen significant improvements in my work-life balance and overall well-being.",
                    company: "Enterprise Client",
                    initials: "DC"
                }
            ]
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
        let currentSlide = 0;
        
        function updateTestimonials() {
            const testimonialWrapper = $('#testimonialWrapper');
            testimonialWrapper.empty();
            
            testimonials[currentSlide].forEach(testimonial => {
                testimonialWrapper.append(`
                    <div class="testimonial-card">
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="testimonial-text">
                            ${testimonial.text}
                        </div>
                        <div class="employee-info">
                            <div class="employee-icon">
                                ${testimonial.initials}
                            </div>
                            <div class="employee-details">
                                <h4>Employee</h4>
                                <p>${testimonial.company}</p>
                            </div>
                        </div>
                    </div>
                `);
            });
            
            // Update dots
            const sliderDots = $('#sliderDots');
            sliderDots.empty();
            testimonials.forEach((_, index) => {
                sliderDots.append(`
                    <div class="slider-dot ${index === currentSlide ? 'active' : ''}" 
                         data-index="${index}"></div>
                `);
            });
        }
        
        // Initialize testimonials
        updateTestimonials();
        
        // Testimonial navigation
        $('#nextTestimonial').click(function() {
            currentSlide = (currentSlide + 1) % testimonials.length;
            updateTestimonials();
        });
        
        $('#prevTestimonial').click(function() {
            currentSlide = (currentSlide - 1 + testimonials.length) % testimonials.length;
            updateTestimonials();
        });
        
        // Dot click
        $(document).on('click', '.slider-dot', function() {
            currentSlide = parseInt($(this).data('index'));
            updateTestimonials();
        });
        
        // Auto-advance testimonials
        setInterval(function() {
            currentSlide = (currentSlide + 1) % testimonials.length;
            updateTestimonials();
        }, 6000);
        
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
        
        // Animate percentage arcs
        function animateArcs() {
            $('.result-percentage').each(function() {
                const $this = $(this);
                const target = parseInt($this.text());
                let current = 0;
                
                const timer = setInterval(() => {
                    current += 1;
                    $this.text(current + '%');
                    
                    if (current >= target) {
                        clearInterval(timer);
                    }
                }, 30);
            });
        }
        
        // Trigger arc animation when in view
        function checkArcsVisibility() {
            const arcsSection = $('.clinical-results');
            const sectionTop = arcsSection.offset().top;
            const sectionBottom = sectionTop + arcsSection.outerHeight();
            const viewportTop = $(window).scrollTop();
            const viewportBottom = viewportTop + $(window).height();
            
            if (sectionBottom > viewportTop && sectionTop < viewportBottom) {
                if (!$('.result-percentage').hasClass('animated')) {
                    $('.result-percentage').addClass('animated');
                    animateArcs();
                }
            }
        }
        
        $(window).on('scroll', checkArcsVisibility);
        checkArcsVisibility(); // Initial check
    });
</script>
@endsection