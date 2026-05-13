@extends('homenew.template.layout')

@section('title') Terms & Conditions - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection
@section('metadata')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    :root {
        /* --primary-blue: #2563eb; 
         --primary-blue-light: #3b82f6;
        --primary-blue-dark: #1d4ed8;
        --secondary-indigo: #4f46e5; */


        --primary-blue: #035c59;          /* main teal */
        --primary-blue-light: #0a7f7b;    /* lighter shade */
        --primary-blue-dark: #024b48;     /* darker shade */
        --secondary-indigo: #047857;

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
        --shadow-xl: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
    }

    /* Reset and Base */
    .terms-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        box-sizing: border-box;
    }

    /* Hero Section */
    .terms-hero {
        min-height: 50vh;
       /* background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(79, 70, 229, 0.9) 100%),
                    url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); */
         background: linear-gradient(135deg, #69c5ca 0%, #caabd5 100%),
                    url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
		background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
        padding: 120px 0 60px;
        overflow: hidden;
    }

    .terms-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: white;
        clip-path: polygon(0 100%, 100% 0, 100% 100%);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        width: 100%;
        padding: 0 20px;
        box-sizing: border-box;
    }

    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        background: linear-gradient(to right, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
    }

    .hero-subtitle {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto 30px;
        text-align: center;
    }

    .acceptance-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 12px 25px;
        border-radius: 50px;
        margin-top: 20px;
        font-size: 0.95rem;
        text-align: center;
        justify-content: center;
    }

    /* Terms Content */
    .terms-content {
        padding: 80px 0;
        background: white;
        width: 100%;
        box-sizing: border-box;
    }

    .main-content-wrapper {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    @media (min-width: 992px) {
        .main-content-wrapper {
            grid-template-columns: 300px 1fr;
        }
    }

    /* Welcome Section */
    .welcome-section {
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 50px;
        border-left: 5px solid var(--primary-blue);
        box-shadow: var(--shadow-lg);
        width: 100%;
        box-sizing: border-box;
    }

    .welcome-icon {
        width: 70px;
        height: 70px;
        background: var(--gradient-primary);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .welcome-text {
        font-size: 1.1rem;
        line-height: 1.7;
        color: var(--text-dark);
        margin-bottom: 20px;
        width: 100%;
    }

    .important-note {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border-left: 4px solid var(--accent-yellow);
        margin-top: 25px;
        width: 100%;
        box-sizing: border-box;
    }

    .important-note p {
        margin: 0;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: var(--text-dark);
        font-weight: 500;
        width: 100%;
    }

    /* Terms Sections Grid */
    .terms-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin: 40px 0;
        width: 100%;
        box-sizing: border-box;
    }

    @media (max-width: 768px) {
        .terms-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }

    .terms-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
        margin-top: 20px;
    }

    .terms-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        border-color: var(--primary-blue);
    }

    .terms-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
    }

    .card-header {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 20px;
        width: 100%;
    }

    .card-number {
        width: 50px;
        height: 50px;
        background: var(--gradient-primary);
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.4rem;
        flex-shrink: 0;
        min-width: 50px;
    }

    .card-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
        line-height: 1.3;
        width: 100%;
    }

    .card-content {
        color: var(--text-dark);
        line-height: 1.7;
        width: 100%;
        flex-grow: 1;
    }

    .card-content ul {
        list-style: none;
        padding-left: 0;
        margin: 15px 0;
        width: 100%;
    }

    .card-content li {
        padding: 8px 0;
        padding-left: 28px;
        position: relative;
        color: var(--text-dark);
        line-height: 1.6;
        width: 100%;
        box-sizing: border-box;
    }

    .card-content li::before {
        content: '•';
        position: absolute;
        left: 10px;
        color: var(--primary-blue);
        font-size: 1.2rem;
        font-weight: bold;
    }

    /* Special Cards */
    .emergency-card {
        background: linear-gradient(135deg, #fef2f2, #fee);
        border-color: #fecaca;
    }

    .emergency-card::before {
        background: #ef4444;
    }

    .confidentiality-card {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-color: #a7f3d0;
    }

    .confidentiality-card::before {
        background: var(--accent-emerald);
    }

    .payment-card {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border-color: #fbbf24;
    }

    .payment-card::before {
        background: var(--accent-yellow);
    }

    /* Important Points */
    .important-points {
        margin: 50px 0;
        width: 100%;
    }

    .points-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
        width: 100%;
    }

    @media (max-width: 768px) {
        .points-grid {
            grid-template-columns: 1fr;
        }
    }

    .point-item {
        background: white;
        border-radius: 12px;
        padding: 25px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        width: 100%;
        box-sizing: border-box;
    }

    .point-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        flex-shrink: 0;
        min-width: 50px;
    }

    .point-icon.blue {
        background: var(--primary-blue);
    }

    .point-icon.green {
        background: var(--accent-emerald);
    }

    .point-icon.purple {
        background: var(--secondary-indigo);
    }

    .point-icon.yellow {
        background: var(--accent-yellow);
    }

    .point-content {
        flex-grow: 1;
        min-width: 0; /* Prevents overflow */
    }

    .point-content h4 {
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 1.1rem;
        word-wrap: break-word;
    }

    .point-content p {
        color: var(--text-light);
        font-size: 0.95rem;
        line-height: 1.5;
        margin: 0;
        word-wrap: break-word;
    }

    /* Section Styling */
    .section-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 40px 0 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--border-light);
        width: 100%;
        box-sizing: border-box;
    }

    .section-icon {
        width: 50px;
        height: 50px;
        background: var(--gradient-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
        line-height: 1.2;
    }

    /* Disclaimer Box */
    .disclaimer-box {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-radius: 15px;
        padding: 30px;
        margin: 40px 0;
        border: 2px solid #e2e8f0;
        position: relative;
        overflow: hidden;
        width: 100%;
        box-sizing: border-box;
    }

    .disclaimer-box::before {
        content: '⚠️';
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 2rem;
        opacity: 0.1;
    }

    .disclaimer-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
        width: 100%;
    }

    .disclaimer-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
        line-height: 1.2;
    }

    .disclaimer-content {
        color: var(--text-dark);
        line-height: 1.7;
        width: 100%;
    }

    /* Contact Section */
    .contact-section {
        background: var(--gradient-green);
        border-radius: 20px;
        padding: 50px 30px;
        text-align: center;
        color: white;
        margin-top: 60px;
        position: relative;
        overflow: hidden;
        width: 100%;
        box-sizing: border-box;
    }

    .contact-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 10px;
        background: linear-gradient(90deg, var(--accent-yellow), transparent);
    }

    .contact-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        opacity: 0.9;
        text-align: center;
    }

    .contact-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
        text-align: center;
        line-height: 1.2;
    }

    .contact-description {
        font-size: 1.1rem;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.6;
        text-align: center;
        width: 100%;
    }

    .contact-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        color: var(--accent-emerald);
        padding: 15px 30px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        text-align: center;
        justify-content: center;
        border: none;
        cursor: pointer;
    }

    .contact-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        text-decoration: none;
        color: var(--accent-emerald);
    }

    /* Agreement Footer */
    .agreement-footer {
        text-align: center;
        margin-top: 40px;
        padding: 30px;
        background: var(--light-bg);
        border-radius: 15px;
        border: 1px solid var(--border-light);
        width: 100%;
        box-sizing: border-box;
    }

    .agreement-text {
        font-size: 1.1rem;
        color: var(--text-dark);
        margin-bottom: 15px;
        line-height: 1.6;
        text-align: center;
        width: 100%;
    }

    .signature-line {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 25px;
        background: white;
        border-radius: 10px;
        margin-top: 15px;
        border: 1px solid var(--border-light);
        justify-content: center;
        text-align: center;
    }

    /* Table of Contents */
    .toc-sidebar {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        margin-bottom: 30px;
        width: 100%;
        box-sizing: border-box;
        position: sticky;
        top: 100px;
        max-height: calc(100vh - 120px);
        overflow-y: auto;
    }

    @media (max-width: 991px) {
        .toc-sidebar {
            position: relative;
            top: auto;
            max-height: none;
            margin-bottom: 40px;
        }
    }

    .toc-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
    }

    .toc-list {
        list-style: none;
        padding: 0;
        margin: 0;
        width: 100%;
    }

    .toc-item {
        margin-bottom: 10px;
        width: 100%;
    }

    .toc-link {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--text-light);
        text-decoration: none;
        padding: 8px 12px;
        border-radius: 8px;
        transition: all 0.3s ease;
        width: 100%;
        box-sizing: border-box;
    }

    .toc-link:hover {
        background: var(--light-bg);
        color: var(--primary-blue);
        text-decoration: none;
    }

    .toc-number {
        font-weight: 600;
        color: var(--primary-blue);
        font-size: 0.9rem;
        min-width: 25px;
    }

    /* Scroll behavior */
    [id] {
        scroll-margin-top: 100px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .terms-hero {
            padding: 80px 0 60px;
            min-height: 40vh;
        }
        
        .hero-content h1 {
            font-size: 2.5rem;
        }
        
        .hero-content {
            padding: 0 15px;
        }
        
        .acceptance-badge {
            flex-direction: row;
            flex-wrap: wrap;
            padding: 15px;
        }
        
        .welcome-section {
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .terms-card {
            padding: 20px;
        }
        
        .card-header {
            flex-direction: row;
            align-items: center;
        }
        
        .card-number {
            width: 45px;
            height: 45px;
            font-size: 1.2rem;
        }
        
        .contact-section {
            padding: 30px 20px;
        }
        
        .contact-title {
            font-size: 1.5rem;
        }
        
        .section-title {
            font-size: 1.5rem;
        }
        
        .disclaimer-box {
            padding: 20px;
        }
    }

    @media (max-width: 480px) {
        .hero-content h1 {
            font-size: 2rem;
        }
        
        .terms-hero {
            padding: 60px 0 40px;
        }
        
        .hero-subtitle {
            font-size: 1rem;
        }
        
        .acceptance-badge {
            flex-direction: column;
            gap: 8px;
            text-align: center;
            padding: 12px 20px;
        }
        
        .point-item {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 15px;
            padding: 20px;
        }
        
        .point-content h4,
        .point-content p {
            text-align: center;
        }
        
        .contact-link {
            width: 100%;
            justify-content: center;
            padding: 12px 20px;
        }
    }

    /* Animation */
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

    .terms-card,
    .point-item,
    .welcome-section,
    .contact-section,
    .agreement-footer {
        animation: fadeInUp 0.6s ease;
    }

    /* Ensure proper spacing */
    .content-section {
        width: 100%;
        box-sizing: border-box;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="terms-hero">
    <div class="terms-container">
        <div class="hero-content">
            <h1>Terms & Conditions</h1>
            <p class="hero-subtitle">Your guide to using Well Mindly's mental health services responsibly and effectively</p>
            <div class="acceptance-badge">
                <i class="fas fa-check-circle"></i>
                <span>By using our services, you agree to these Terms & Conditions</span>
            </div>
        </div>
    </div>
</section>

<!-- Terms Content -->
<section class="terms-content">
    <div class="terms-container">
        <div class="main-content-wrapper">
            <!-- Table of Contents -->
            <aside class="toc-sidebar">
                <h3 class="toc-title"><i class="fas fa-list-ol"></i> Quick Navigation</h3>
                <ul class="toc-list">
                    <li class="toc-item"><a href="#about" class="toc-link"><span class="toc-number">1.</span> About Well Mindly</a></li>
                    <li class="toc-item"><a href="#eligibility" class="toc-link"><span class="toc-number">2.</span> Eligibility</a></li>
                    <li class="toc-item"><a href="#services" class="toc-link"><span class="toc-number">3.</span> Nature of Services</a></li>
                    <li class="toc-item"><a href="#appointments" class="toc-link"><span class="toc-number">4.</span> Appointments & Payments</a></li>
                    <li class="toc-item"><a href="#cancellation" class="toc-link"><span class="toc-number">5.</span> Cancellation Policy</a></li>
                    <li class="toc-item"><a href="#responsibilities" class="toc-link"><span class="toc-number">6.</span> User Responsibilities</a></li>
                    <li class="toc-item"><a href="#confidentiality" class="toc-link"><span class="toc-number">7.</span> Confidentiality</a></li>
                    <li class="toc-item"><a href="#online" class="toc-link"><span class="toc-number">8.</span> Online Therapy</a></li>
                    <li class="toc-item"><a href="#liability" class="toc-link"><span class="toc-number">9.</span> Liability</a></li>
                    <li class="toc-item"><a href="#contact" class="toc-link"><span class="toc-number">10.</span> Contact Us</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <div class="content-section">
                <!-- Welcome Section -->
                <div class="welcome-section">
                    <div class="welcome-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="welcome-text">
                        <p><strong>Welcome to Well Mindly.</strong> These Terms & Conditions govern your access to and use of our website, services, and therapy programs. By accessing or using our website or services, you agree to be bound by these Terms & Conditions.</p>
                        <p>These terms outline the legal agreement between you and Well Mindly regarding your use of our mental health services.</p>
                    </div>
                    <div class="important-note">
                        <p><i class="fas fa-exclamation-triangle" style="color: var(--accent-yellow);"></i> If you do not agree with any part of these terms, please do not use our services.</p>
                    </div>
                </div>

                <!-- Terms Grid -->
                <div class="terms-grid">
                    <!-- About Well Mindly -->
                    <div class="terms-card" id="about">
                        <div class="card-header">
                            <div class="card-number">1</div>
                            <h3 class="card-title">About Well Mindly</h3>
                        </div>
                        <div class="card-content">
                            <p>Well Mindly is a mental health and therapy platform that provides professional counselling, therapy sessions, and mental wellness support through online and/or offline modes.</p>
                            <p>Our services are designed to support emotional well-being and personal growth in a safe, confidential environment.</p>
                        </div>
                    </div>

                    <!-- Eligibility -->
                    <div class="terms-card" id="eligibility">
                        <div class="card-header">
                            <div class="card-number">2</div>
                            <h3 class="card-title">Eligibility</h3>
                        </div>
                        <div class="card-content">
                            <p>By using our services, you confirm that:</p>
                            <ul>
                                <li>You are at least 18 years of age, or</li>
                                <li>You are using the services with the consent and supervision of a parent or legal guardian</li>
                            </ul>
                            <p>You agree to provide accurate, complete, and up-to-date information when booking sessions or using our services.</p>
                        </div>
                    </div>

                    <!-- Nature of Services -->
                    <div class="terms-card" id="services">
                        <div class="card-header">
                            <div class="card-number">3</div>
                            <h3 class="card-title">Nature of Services</h3>
                        </div>
                        <div class="card-content">
                            <p>Therapy services provided by Well Mindly are supportive and therapeutic in nature.</p>
                            <div style="background: #f0f9ff; padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid var(--primary-blue);">
                                <p style="margin: 0; font-size: 0.95rem;"><strong>Important:</strong> Our services do not replace medical treatment, psychiatric care, or emergency services.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Services Card -->
                    <div class="terms-card emergency-card" id="emergency">
                        <div class="card-header">
                            <div style="width: 50px; height: 50px; background: #ef4444; color: white; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <h3 class="card-title">Emergency Notice</h3>
                        </div>
                        <div class="card-content">
                            <p><strong>Well Mindly does not provide crisis intervention services.</strong> If you are experiencing a mental health emergency or are at risk of harm, please:</p>
                            <ul>
                                <li>Contact local emergency services immediately</li>
                                <li>Call a crisis helpline in your country</li>
                                <li>Go to the nearest emergency room</li>
                            </ul>
                            <p style="font-size: 0.9rem; color: #dc2626; margin-top: 10px;"><i class="fas fa-phone-alt"></i> India: Call 112 or visit the nearest hospital</p>
                        </div>
                    </div>

                    <!-- Appointments and Payments -->
                    <div class="terms-card payment-card" id="appointments">
                        <div class="card-header">
                            <div class="card-number">4</div>
                            <h3 class="card-title">Appointments & Payments</h3>
                        </div>
                        <div class="card-content">
                            <ul>
                                <li>Therapy sessions are provided on an appointment basis</li>
                                <li>Payment terms, session fees, and packages will be clearly communicated before booking</li>
                                <li>All payments must be made in advance unless otherwise stated</li>
                                <li>Fees once paid are non-refundable, except where explicitly mentioned</li>
                                <li>Well Mindly reserves the right to modify pricing at any time</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Cancellation and Rescheduling -->
                    <div class="terms-card" id="cancellation">
                        <div class="card-header">
                            <div class="card-number">5</div>
                            <h3 class="card-title">Cancellation & Rescheduling</h3>
                        </div>
                        <div class="card-content">
                            <ul>
                                <li>Appointments can be rescheduled or canceled within the allowed time frame mentioned at the time of booking</li>
                                <li>Late cancellations or no-shows may result in forfeiture of the session fee</li>
                                <li>Repeated cancellations may lead to suspension of services</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- User Responsibilities Section -->
                <div class="section-header" id="responsibilities">
                    <div class="section-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h2 class="section-title">User Responsibilities</h2>
                </div>

                <div class="terms-card">
                    <div class="card-header">
                        <div class="card-number">6</div>
                        <h3 class="card-title">Your Responsibilities</h3>
                    </div>
                    <div class="card-content">
                        <p>By using Well Mindly services, you agree to:</p>
                        <ul>
                            <li>Use the services respectfully and ethically</li>
                            <li>Not misuse the platform or engage in abusive, harmful, or illegal behavior</li>
                            <li>Maintain confidentiality of any login credentials or communication</li>
                            <li>Provide truthful information relevant to therapy</li>
                        </ul>
                        <p style="margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 10px; font-size: 0.95rem;">
                            <i class="fas fa-shield-alt" style="color: var(--primary-blue); margin-right: 8px;"></i>
                            <strong>Well Mindly reserves the right to suspend or terminate access if misuse is detected.</strong>
                        </p>
                    </div>
                </div>

                <!-- Confidentiality -->
                <div class="terms-card confidentiality-card" id="confidentiality">
                    <div class="card-header">
                        <div class="card-number">7</div>
                        <h3 class="card-title">Confidentiality</h3>
                    </div>
                    <div class="card-content">
                        <p>All therapy sessions and personal information shared are treated as confidential, in accordance with our Privacy Policy.</p>
                        <div style="background: rgba(255, 255, 255, 0.9); padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid #059669;">
                            <p style="margin: 0; font-size: 0.95rem;"><strong>Note:</strong> Confidentiality may be breached if required by law or if there is a risk of harm to the user or others.</p>
                        </div>
                    </div>
                </div>

                <!-- Online Therapy -->
                <div class="terms-card" id="online">
                    <div class="card-header">
                        <div class="card-number">8</div>
                        <h3 class="card-title">Online Therapy</h3>
                    </div>
                    <div class="card-content">
                        <p>Online therapy may involve limitations such as technical issues or communication delays.</p>
                        <ul>
                            <li>Users are responsible for ensuring a private and secure environment during sessions</li>
                            <li>Well Mindly is not responsible for issues caused by internet connectivity or third-party platforms</li>
                        </ul>
                    </div>
                </div>

                <!-- Important Points Grid -->
                <div class="important-points">
                    <h3 style="font-size: 1.8rem; color: var(--text-dark); margin-bottom: 25px; text-align: center;">Key Points to Remember</h3>
                    <div class="points-grid">
                        <div class="point-item">
                            <div class="point-icon blue">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <div class="point-content">
                                <h4>Intellectual Property</h4>
                                <p>All content on Well Mindly is protected and may not be copied without written permission.</p>
                            </div>
                        </div>

                        <div class="point-item">
                            <div class="point-icon green">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="point-content">
                                <h4>Limitation of Liability</h4>
                                <p>We're not liable for outcomes based on personal decisions or technical issues beyond our control.</p>
                            </div>
                        </div>

                        <div class="point-item">
                            <div class="point-icon purple">
                                <i class="fas fa-power-off"></i>
                            </div>
                            <div class="point-content">
                                <h4>Service Termination</h4>
                                <p>We reserve the right to terminate access if Terms & Conditions are violated.</p>
                            </div>
                        </div>

                        <div class="point-item">
                            <div class="point-icon yellow">
                                <i class="fas fa-sync-alt"></i>
                            </div>
                            <div class="point-content">
                                <h4>Policy Updates</h4>
                                <p>Terms may be updated at any time. Continued use means acceptance of changes.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Disclaimer Box -->
                <div class="disclaimer-box" id="liability">
                    <div class="disclaimer-header">
                        <i class="fas fa-info-circle" style="color: var(--primary-blue); font-size: 1.5rem;"></i>
                        <h3 class="disclaimer-title">Governing Law & Jurisdiction</h3>
                    </div>
                    <div class="disclaimer-content">
                        <p>These Terms & Conditions shall be governed by and interpreted in accordance with the laws applicable in India, without regard to conflict of law principles.</p>
                        <p style="margin-top: 10px; font-size: 0.95rem; color: var(--text-light);"><i class="fas fa-gavel"></i> Any legal disputes shall be subject to the jurisdiction of courts in India.</p>
                    </div>
                </div>

                <!-- Contact Section -->
                <div class="contact-section" id="contact">
                    <div class="contact-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h3 class="contact-title">Need Clarification?</h3>
                    <p class="contact-description">
                        If you have any questions regarding these Terms & Conditions, or need help understanding any section, our support team is here to assist you.
                    </p>
                    <a href="{{ route('contact') }}" class="contact-link">
                        <i class="fas fa-envelope"></i> Contact Our Legal Team
                    </a>
                </div>

                <!-- Agreement Footer -->
                <div class="agreement-footer">
                    <p class="agreement-text">
                        <i class="fas fa-check-circle" style="color: var(--accent-emerald); margin-right: 10px;"></i>
                        By using Well Mindly, you acknowledge that you have read, understood, and agreed to these Terms & Conditions.
                    </p>
                    <div class="signature-line">
                        <i class="fas fa-signature"></i>
                        <span>Your acceptance constitutes a binding agreement</span>
                    </div>
                    <p style="margin-top: 20px; color: var(--text-light); font-size: 0.9rem;">
                        <i class="fas fa-calendar-alt"></i>
                        Last updated: {{ date('F d, Y') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add smooth scroll for table of contents links
        document.querySelectorAll('.toc-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    const headerOffset = 100;
                    const elementPosition = targetElement.getBoundingClientRect().top;
                    const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                    window.scrollTo({
                        top: offsetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Highlight the target section
                    targetElement.style.backgroundColor = '#f0f9ff';
                    targetElement.style.transition = 'background-color 0.3s ease';
                    
                    setTimeout(() => {
                        targetElement.style.backgroundColor = '';
                    }, 2000);
                }
            });
        });

        // Add animation to cards
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all interactive elements
        document.querySelectorAll('.terms-card, .point-item, .welcome-section, .contact-section, .agreement-footer').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Highlight current section in TOC
        const sections = document.querySelectorAll('[id]');
        const tocLinks = document.querySelectorAll('.toc-link');
        
        function highlightCurrentSection() {
            let currentSection = '';
            let maxVisibleSection = '';
            let maxVisibility = 0;
            
            sections.forEach(section => {
                const rect = section.getBoundingClientRect();
                const visibility = Math.min(rect.height, window.innerHeight - rect.top, rect.bottom) / rect.height;
                
                if (visibility > maxVisibility) {
                    maxVisibility = visibility;
                    maxVisibleSection = '#' + section.id;
                }
                
                if (rect.top <= 150 && rect.bottom >= 150) {
                    currentSection = '#' + section.id;
                }
            });
            
            tocLinks.forEach(link => {
                link.style.background = '';
                link.style.color = '';
                
                if (link.getAttribute('href') === currentSection || link.getAttribute('href') === maxVisibleSection) {
                    link.style.background = 'var(--primary-blue)';
                    link.style.color = 'white';
                }
            });
        }
        
        window.addEventListener('scroll', highlightCurrentSection);
        highlightCurrentSection();

        // Emergency notice emphasis
        const emergencyCard = document.querySelector('.emergency-card');
        if (emergencyCard) {
            setInterval(() => {
                emergencyCard.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.3)';
                setTimeout(() => {
                    emergencyCard.style.boxShadow = '';
                }, 1000);
            }, 5000);
        }

        // Mobile menu toggle for TOC
        const tocSidebar = document.querySelector('.toc-sidebar');
        if (window.innerWidth < 992) {
            const tocTitle = document.querySelector('.toc-title');
            tocTitle.style.cursor = 'pointer';
            tocTitle.addEventListener('click', function() {
                const isExpanded = tocSidebar.style.maxHeight === '300px';
                tocSidebar.style.maxHeight = isExpanded ? '50px' : '300px';
                tocSidebar.style.overflow = isExpanded ? 'hidden' : 'auto';
                tocSidebar.style.transition = 'max-height 0.3s ease';
            });
            
            // Collapse initially on mobile
            tocSidebar.style.maxHeight = '50px';
            tocSidebar.style.overflow = 'hidden';
        }
    });
</script>
@endsection