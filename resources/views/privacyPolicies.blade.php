@extends('homenew.template.layout')

@section('title') Privacy Policy - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection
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
        /* --accent-purple: #8b5cf6; */
        --accent-purple: #035c59;
        --accent-pink: #ec4899;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        --gradient-privacy: linear-gradient(135deg, var(--accent-purple) 0%, var(--primary-blue) 100%);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --shadow-xl: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
    }

    /* Reset and Base */
    .privacy-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        box-sizing: border-box;
    }

    /* Hero Section */
    .privacy-hero {
        min-height: 50vh;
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

    .privacy-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: white;
        clip-path: polygon(0 100%, 100% 0, 100% 100%);
    }

    .privacy-hero-content {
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

    .privacy-hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        background: linear-gradient(to right, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
    }

    .privacy-subtitle {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto 30px;
        text-align: center;
    }

    .trust-badge {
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

    /* Privacy Content */
    .privacy-content {
        padding: 80px 0;
        background: white;
        width: 100%;
        box-sizing: border-box;
    }

    .privacy-main-wrapper {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    @media (min-width: 992px) {
        .privacy-main-wrapper {
            grid-template-columns: 300px 1fr;
        }
    }

    /* Commitment Section */
    .commitment-section {
        background: linear-gradient(135deg, #f5f3ff, #ede9fe);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 50px;
        border-left: 5px solid var(--accent-purple);
        box-shadow: var(--shadow-lg);
        width: 100%;
        box-sizing: border-box;
    }

    .commitment-icon {
        width: 70px;
        height: 70px;
        background: var(--gradient-privacy);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .commitment-text {
        font-size: 1.1rem;
        line-height: 1.7;
        color: var(--text-dark);
        margin-bottom: 20px;
        width: 100%;
    }

    .privacy-pledge {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border-left: 4px solid var(--accent-emerald);
        margin-top: 25px;
        width: 100%;
        box-sizing: border-box;
    }

    .privacy-pledge p {
        margin: 0;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: var(--text-dark);
        font-weight: 500;
        width: 100%;
    }

    /* Privacy Sections Grid */
    .privacy-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin: 40px 0;
        width: 100%;
        box-sizing: border-box;
    }

    @media (max-width: 768px) {
        .privacy-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }

    .privacy-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        height: 100%;
        box-sizing: border-box;
        display: flex;
        flex-direction: column;
    }

    .privacy-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .privacy-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-privacy);
    }

    .privacy-card-header {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 20px;
        width: 100%;
    }

    .privacy-card-number {
        width: 50px;
        height: 50px;
        background: var(--gradient-privacy);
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

    .privacy-card-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
        line-height: 1.3;
        width: 100%;
    }

    .privacy-card-content {
        color: var(--text-dark);
        line-height: 1.7;
        width: 100%;
        flex-grow: 1;
    }

    .privacy-card-content ul {
        list-style: none;
        padding-left: 0;
        margin: 15px 0;
        width: 100%;
    }

    .privacy-card-content li {
        padding: 8px 0;
        padding-left: 28px;
        position: relative;
        color: var(--text-dark);
        line-height: 1.6;
        width: 100%;
        box-sizing: border-box;
    }

    .privacy-card-content li::before {
        content: '•';
        position: absolute;
        left: 10px;
        color: var(--accent-purple);
        font-size: 1.2rem;
        font-weight: bold;
    }

    /* Special Cards */
    .sensitive-info-card {
        background: linear-gradient(135deg, #fdf4ff, #fae8ff);
        border-color: #f5d0fe;
    }

    .sensitive-info-card::before {
        background: var(--accent-pink);
    }

    .confidentiality-card {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-color: #a7f3d0;
    }

    .confidentiality-card::before {
        background: var(--accent-emerald);
    }

    .security-card {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border-color: #93c5fd;
    }

    .security-card::before {
        background: var(--primary-blue);
    }

    .rights-card {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border-color: #fbbf24;
    }

    .rights-card::before {
        background: #f59e0b;
    }

    /* Data Collection Visual */
    .data-collection-visual {
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-radius: 15px;
        padding: 30px;
        margin: 40px 0;
        width: 100%;
        box-sizing: border-box;
    }

    .data-categories {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .data-category {
        background: white;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        transition: transform 0.3s ease;
    }

    .data-category:hover {
        transform: translateY(-5px);
    }

    .data-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin: 0 auto 15px;
    }

    .data-icon.personal {
        background: var(--primary-blue);
    }

    .data-icon.sensitive {
        background: var(--accent-pink);
    }

    .data-icon.technical {
        background: var(--accent-teal);
    }

    .data-category h4 {
        color: var(--text-dark);
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    .data-category p {
        color: var(--text-light);
        font-size: 0.9rem;
        line-height: 1.5;
        margin: 0;
    }

    /* How We Use Info */
    .usage-section {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-radius: 20px;
        padding: 40px;
        margin: 50px 0;
        width: 100%;
        box-sizing: border-box;
    }

    .usage-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .usage-item {
        background: white;
        border-radius: 12px;
        padding: 25px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
    }

    .usage-icon {
        width: 50px;
        height: 50px;
        background: var(--gradient-privacy);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    .usage-content h4 {
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 1.1rem;
    }

    .usage-content p {
        color: var(--text-light);
        font-size: 0.95rem;
        line-height: 1.5;
        margin: 0;
    }

    /* Non-Sharing Promise */
    .non-sharing-promise {
        background: linear-gradient(135deg, #fef2f2, #fee);
        border-radius: 15px;
        padding: 30px;
        margin: 40px 0;
        border: 2px solid #fecaca;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .non-sharing-promise::before {
        content: '🔒';
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 2rem;
        opacity: 0.1;
    }

    .promise-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #dc2626;
        margin-bottom: 15px;
    }

    /* Security Measures */
    .security-measures {
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        border-radius: 15px;
        padding: 30px;
        margin: 40px 0;
        width: 100%;
        box-sizing: border-box;
    }

    .security-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .security-item {
        background: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
    }

    .security-icon {
        font-size: 1.8rem;
        color: var(--primary-blue);
        margin-bottom: 10px;
    }

    /* Table of Contents */
    .privacy-toc-sidebar {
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
        .privacy-toc-sidebar {
            position: relative;
            top: auto;
            max-height: none;
            margin-bottom: 40px;
        }
    }

    .privacy-toc-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
    }

    .privacy-toc-list {
        list-style: none;
        padding: 0;
        margin: 0;
        width: 100%;
    }

    .privacy-toc-item {
        margin-bottom: 10px;
        width: 100%;
    }

    .privacy-toc-link {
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

    .privacy-toc-link:hover {
        background: var(--light-bg);
        color: var(--accent-purple);
        text-decoration: none;
    }

    .privacy-toc-number {
        font-weight: 600;
        color: var(--accent-purple);
        font-size: 0.9rem;
        min-width: 25px;
    }

    /* Contact Section */
    .privacy-contact-section {
        background: linear-gradient(135deg, var(--accent-purple), var(--primary-blue));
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

    .privacy-contact-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 10px;
        background: linear-gradient(90deg, var(--accent-emerald), transparent);
    }

    .privacy-contact-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        opacity: 0.9;
        text-align: center;
    }

    .privacy-contact-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
        text-align: center;
        line-height: 1.2;
    }

    .privacy-contact-description {
        font-size: 1.1rem;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.6;
        text-align: center;
        width: 100%;
    }

    .privacy-contact-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        color: var(--accent-purple);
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

    .privacy-contact-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        text-decoration: none;
        color: var(--accent-purple);
    }

    /* Agreement Footer */
    .privacy-agreement-footer {
        text-align: center;
        margin-top: 40px;
        padding: 30px;
        background: var(--light-bg);
        border-radius: 15px;
        border: 1px solid var(--border-light);
        width: 100%;
        box-sizing: border-box;
    }

    .privacy-agreement-text {
        font-size: 1.1rem;
        color: var(--text-dark);
        margin-bottom: 15px;
        line-height: 1.6;
        text-align: center;
        width: 100%;
    }

    .leaf-icon {
        color: var(--accent-emerald);
        font-size: 2rem;
        margin-bottom: 15px;
        display: block;
    }

    /* Scroll behavior */
    [id] {
        scroll-margin-top: 100px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .privacy-hero {
            padding: 80px 0 60px;
            min-height: 40vh;
        }
        
        .privacy-hero-content h1 {
            font-size: 2.5rem;
        }
        
        .privacy-hero-content {
            padding: 0 15px;
        }
        
        .trust-badge {
            flex-direction: row;
            flex-wrap: wrap;
            padding: 15px;
        }
        
        .commitment-section {
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .privacy-card {
            padding: 20px;
        }
        
        .privacy-card-header {
            flex-direction: row;
            align-items: center;
        }
        
        .privacy-card-number {
            width: 45px;
            height: 45px;
            font-size: 1.2rem;
        }
        
        .privacy-contact-section {
            padding: 30px 20px;
        }
        
        .privacy-contact-title {
            font-size: 1.5rem;
        }
        
        .data-categories,
        .usage-grid,
        .security-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .privacy-hero-content h1 {
            font-size: 2rem;
        }
        
        .privacy-hero {
            padding: 60px 0 40px;
        }
        
        .privacy-subtitle {
            font-size: 1rem;
        }
        
        .trust-badge {
            flex-direction: column;
            gap: 8px;
            text-align: center;
            padding: 12px 20px;
        }
        
        .usage-item {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 15px;
            padding: 20px;
        }
        
        .privacy-contact-link {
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

    .privacy-card,
    .usage-item,
    .data-category,
    .security-item,
    .commitment-section,
    .privacy-contact-section,
    .privacy-agreement-footer {
        animation: fadeInUp 0.6s ease;
    }

    /* Ensure proper spacing */
    .privacy-content-section {
        width: 100%;
        box-sizing: border-box;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="privacy-hero">
    <div class="privacy-container">
        <div class="privacy-hero-content">
            <h1>Privacy Policy</h1>
            <p class="privacy-subtitle">Your privacy is our priority. Learn how we protect and handle your personal information with care and confidentiality.</p>
            <div class="trust-badge">
                <i class="fas fa-shield-alt"></i>
                <span>Trust and transparency are at the heart of everything we do</span>
            </div>
        </div>
    </div>
</section>

<!-- Privacy Content -->
<section class="privacy-content">
    <div class="privacy-container">
        <div class="privacy-main-wrapper">
            <!-- Table of Contents -->
            <aside class="privacy-toc-sidebar">
                <h3 class="privacy-toc-title"><i class="fas fa-list-ol"></i> Quick Navigation</h3>
                <ul class="privacy-toc-list">
                    <li class="privacy-toc-item"><a href="#introduction" class="privacy-toc-link"><span class="privacy-toc-number">1.</span> Our Commitment</a></li>
                    <li class="privacy-toc-item"><a href="#information-collected" class="privacy-toc-link"><span class="privacy-toc-number">2.</span> Information We Collect</a></li>
                    <li class="privacy-toc-item"><a href="#information-use" class="privacy-toc-link"><span class="privacy-toc-number">3.</span> How We Use Your Information</a></li>
                    <li class="privacy-toc-item"><a href="#confidentiality" class="privacy-toc-link"><span class="privacy-toc-number">4.</span> Confidentiality</a></li>
                    <li class="privacy-toc-item"><a href="#information-sharing" class="privacy-toc-link"><span class="privacy-toc-number">5.</span> Information Sharing</a></li>
                    <li class="privacy-toc-item"><a href="#data-security" class="privacy-toc-link"><span class="privacy-toc-number">6.</span> Data Security</a></li>
                    <li class="privacy-toc-item"><a href="#your-rights" class="privacy-toc-link"><span class="privacy-toc-number">7.</span> Your Rights</a></li>
                    <li class="privacy-toc-item"><a href="#cookies" class="privacy-toc-link"><span class="privacy-toc-number">8.</span> Cookies & Tracking</a></li>
                    <li class="privacy-toc-item"><a href="#changes" class="privacy-toc-link"><span class="privacy-toc-number">9.</span> Policy Changes</a></li>
                    <li class="privacy-toc-item"><a href="#contact" class="privacy-toc-link"><span class="privacy-toc-number">10.</span> Contact Us</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <div class="privacy-content-section">
                <!-- Commitment Section -->
                <div class="commitment-section" id="introduction">
                    <div class="commitment-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="commitment-text">
                        <p><strong>At Well Mindly,</strong> we value your privacy and are committed to protecting your personal and sensitive information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website or use our therapy and mental wellness services.</p>
                        <p>By accessing or using our website and services, you agree to the terms of this Privacy Policy.</p>
                    </div>
                    <div class="privacy-pledge">
                        <p><i class="fas fa-heart" style="color: var(--accent-pink);"></i> Your privacy and trust are extremely important to us. At Well Mindly, we are committed to providing a safe, secure, and confidential mental wellness experience. 🌿</p>
                    </div>
                </div>

                <!-- Information We Collect -->
                <div class="section-header" id="information-collected">
                    <div class="section-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h2 class="section-title">Information We Collect</h2>
                </div>

                <div class="data-collection-visual">
                    <p>We may collect the following types of information:</p>
                    <div class="data-categories">
                        <div class="data-category">
                            <div class="data-icon personal">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            <h4>Personal Information</h4>
                            <p>Name, email, phone number, age, and information you voluntarily provide through forms or communication.</p>
                        </div>
                        
                        <div class="data-category">
                            <div class="data-icon sensitive">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <h4>Sensitive Information</h4>
                            <p>Mental health, emotional well-being, or personal experiences shared during therapy sessions with your consent.</p>
                        </div>
                        
                        <div class="data-category">
                            <div class="data-icon technical">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <h4>Technical Information</h4>
                            <p>IP address, browser type, device information, and website usage data to improve your experience.</p>
                        </div>
                    </div>
                </div>

                <!-- How We Use Your Information -->
                <div class="usage-section" id="information-use">
                    <h3 style="font-size: 1.8rem; color: var(--text-dark); margin-bottom: 25px; text-align: center;">How We Use Your Information</h3>
                    <p style="text-align: center; color: var(--text-light); margin-bottom: 30px;">Well Mindly uses the collected information for the following purposes:</p>
                    
                    <div class="usage-grid">
                        <div class="usage-item">
                            <div class="usage-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <div class="usage-content">
                                <h4>Provide Therapy Services</h4>
                                <p>To deliver personalized mental health services and therapy sessions.</p>
                            </div>
                        </div>
                        
                        <div class="usage-item">
                            <div class="usage-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="usage-content">
                                <h4>Schedule Appointments</h4>
                                <p>To manage your sessions and communicate appointment details.</p>
                            </div>
                        </div>
                        
                        <div class="usage-item">
                            <div class="usage-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="usage-content">
                                <h4>Improve Services</h4>
                                <p>To enhance our website, services, and overall user experience.</p>
                            </div>
                        </div>
                        
                        <div class="usage-item">
                            <div class="usage-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div class="usage-content">
                                <h4>Support & Response</h4>
                                <p>To respond to your inquiries, requests, and support needs.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Non-Sharing Promise -->
                <div class="non-sharing-promise">
                    <h3 class="promise-title">
                        <i class="fas fa-handshake"></i> We Do Not Sell Your Data
                    </h3>
                    <p style="color: var(--text-dark); font-size: 1.1rem; line-height: 1.6;">
                        <strong>We do not sell, rent, or trade your personal information to third parties.</strong> Your data is used exclusively to provide and improve our services to you.
                    </p>
                </div>

                <!-- Privacy Grid -->
                <div class="privacy-grid">
                    <!-- Confidentiality -->
                    <div class="privacy-card confidentiality-card" id="confidentiality">
                        <div class="privacy-card-header">
                            <div class="privacy-card-number">3</div>
                            <h3 class="privacy-card-title">Confidentiality of Therapy Sessions</h3>
                        </div>
                        <div class="privacy-card-content">
                            <p>Your therapy sessions, conversations, and shared information are treated as strictly confidential.</p>
                            <div style="background: rgba(255, 255, 255, 0.9); padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid var(--accent-emerald);">
                                <p style="margin: 0; font-size: 0.95rem;">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    <strong>Important:</strong> We follow ethical standards and professional practices to ensure your privacy, except where disclosure is required by law (such as risk of harm to self or others).
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Information Sharing -->
                    <div class="privacy-card" id="information-sharing">
                        <div class="privacy-card-header">
                            <div class="privacy-card-number">4</div>
                            <h3 class="privacy-card-title">Information Sharing & Disclosure</h3>
                        </div>
                        <div class="privacy-card-content">
                            <p>We may share your information only in the following situations:</p>
                            <ul>
                                <li>With therapists or professionals directly involved in your care</li>
                                <li>When required by law, court order, or legal process</li>
                                <li>To protect the rights, safety, or property of Well Mindly, our clients, or others</li>
                            </ul>
                            <p style="margin-top: 15px; font-size: 0.95rem;">
                                We ensure that any third party involved follows appropriate data protection standards.
                            </p>
                        </div>
                    </div>

                    <!-- Data Security -->
                    <div class="privacy-card security-card" id="data-security">
                        <div class="privacy-card-header">
                            <div class="privacy-card-number">5</div>
                            <h3 class="privacy-card-title">Data Security</h3>
                        </div>
                        <div class="privacy-card-content">
                            <p>We implement appropriate technical and organizational security measures to protect your personal and sensitive data.</p>
                            
                            <div class="security-measures" style="margin: 20px 0; padding: 20px; background: #f8fafc; border-radius: 10px;">
                                <p style="margin: 0 0 15px 0; font-weight: 600; color: var(--text-dark);">Our Security Measures Include:</p>
                                <div class="security-grid" style="margin-top: 15px;">
                                    <div class="security-item">
                                        <div class="security-icon"><i class="fas fa-lock"></i></div>
                                        <p style="font-size: 0.9rem;">Encryption</p>
                                    </div>
                                    <div class="security-item">
                                        <div class="security-icon"><i class="fas fa-shield-alt"></i></div>
                                        <p style="font-size: 0.9rem;">Access Controls</p>
                                    </div>
                                    <div class="security-item">
                                        <div class="security-icon"><i class="fas fa-user-check"></i></div>
                                        <p style="font-size: 0.9rem;">Authentication</p>
                                    </div>
                                </div>
                            </div>
                            
                            <p style="font-size: 0.95rem; color: var(--text-light);">
                                <i class="fas fa-info-circle"></i> While no online platform is 100% secure, we strive to use commercially acceptable means to safeguard your information.
                            </p>
                        </div>
                    </div>

                    <!-- Online Therapy -->
                    <div class="privacy-card">
                        <div class="privacy-card-header">
                            <div class="privacy-card-number">6</div>
                            <h3 class="privacy-card-title">Online Therapy & Communication</h3>
                        </div>
                        <div class="privacy-card-content">
                            <p>Online therapy sessions and digital communication are conducted through secure platforms.</p>
                            <div style="background: #f0f9ff; padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid var(--primary-blue);">
                                <p style="margin: 0; font-size: 0.95rem;">
                                    <i class="fas fa-user-secret"></i> 
                                    <strong>Your Responsibility:</strong> Users are advised to ensure they access sessions from a private and secure environment to maintain confidentiality on their end.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Cookies -->
                    <div class="privacy-card">
                        <div class="privacy-card-header">
                            <div class="privacy-card-number">7</div>
                            <h3 class="privacy-card-title">Cookies & Tracking Technologies</h3>
                        </div>
                        <div class="privacy-card-content">
                            <p>Our website may use cookies and similar technologies to:</p>
                            <ul>
                                <li>Enhance user experience</li>
                                <li>Analyze website traffic</li>
                                <li>Improve website functionality</li>
                            </ul>
                            <p style="margin-top: 15px; padding: 12px; background: #f8fafc; border-radius: 8px; font-size: 0.95rem;">
                                <i class="fas fa-cookie-bite"></i> 
                                You may choose to disable cookies through your browser settings; however, some features may not function properly.
                            </p>
                        </div>
                    </div>

                    <!-- Your Rights -->
                    <div class="privacy-card rights-card" id="your-rights">
                        <div class="privacy-card-header">
                            <div class="privacy-card-number">8</div>
                            <h3 class="privacy-card-title">Your Privacy Rights</h3>
                        </div>
                        <div class="privacy-card-content">
                            <p>You have the right to:</p>
                            <ul>
                                <li>Access the personal information we hold about you</li>
                                <li>Request correction or update of your information</li>
                                <li>Request deletion of your personal data (subject to legal obligations)</li>
                                <li>Withdraw consent for data collection, where applicable</li>
                            </ul>
                            <div style="background: white; padding: 15px; border-radius: 10px; margin: 15px 0; border: 1px solid var(--border-light);">
                                <p style="margin: 0; font-size: 0.95rem;">
                                    <i class="fas fa-envelope"></i> 
                                    <strong>To exercise these rights,</strong> please contact us using the details provided on our website.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Third-Party Links -->
                    <div class="privacy-card">
                        <div class="privacy-card-header">
                            <div class="privacy-card-number">9</div>
                            <h3 class="privacy-card-title">Third-Party Links</h3>
                        </div>
                        <div class="privacy-card-content">
                            <p>Our website may contain links to third-party websites.</p>
                            <div style="background: #fef3c7; padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid #f59e0b;">
                                <p style="margin: 0; font-size: 0.95rem;">
                                    <i class="fas fa-external-link-alt"></i> 
                                    <strong>Important:</strong> Well Mindly is not responsible for the privacy practices or content of external websites. We encourage users to review the privacy policies of any third-party sites they visit.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Policy Changes -->
                    <div class="privacy-card" id="changes">
                        <div class="privacy-card-header">
                            <div class="privacy-card-number">10</div>
                            <h3 class="privacy-card-title">Changes to This Privacy Policy</h3>
                        </div>
                        <div class="privacy-card-content">
                            <p>Well Mindly reserves the right to update or modify this Privacy Policy at any time.</p>
                            <div style="background: #f0f9ff; padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid var(--primary-blue);">
                                <p style="margin: 0; font-size: 0.95rem;">
                                    <i class="fas fa-bell"></i> 
                                    Any changes will be posted on this page with an updated effective date. <strong>Continued use of our services indicates acceptance of the revised policy.</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Section -->
                <div class="privacy-contact-section" id="contact">
                    <div class="privacy-contact-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <h3 class="privacy-contact-title">Questions About Your Privacy?</h3>
                    <p class="privacy-contact-description">
                        If you have any questions or concerns regarding this Privacy Policy or how your information is handled, our privacy team is here to help.
                    </p>
                    <a href="{{ route('contact') }}" class="privacy-contact-link">
                        <i class="fas fa-envelope"></i> Contact Our Privacy Team
                    </a>
                </div>

                <!-- Agreement Footer -->
                <div class="privacy-agreement-footer">
                    <div class="leaf-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <p class="privacy-agreement-text">
                        <strong>Your trust is our foundation.</strong> We are committed to maintaining the highest standards of privacy and confidentiality in all our interactions.
                    </p>
                    <div style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 25px; background: white; border-radius: 10px; margin-top: 15px; border: 1px solid var(--border-light);">
                        <i class="fas fa-check-circle" style="color: var(--accent-emerald);"></i>
                        <span>Last updated: {{ date('F d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add smooth scroll for table of contents links
        document.querySelectorAll('.privacy-toc-link').forEach(link => {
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
                    targetElement.style.backgroundColor = '#f5f3ff';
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
        document.querySelectorAll('.privacy-card, .usage-item, .data-category, .security-item, .commitment-section, .privacy-contact-section, .privacy-agreement-footer').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Highlight current section in TOC
        const sections = document.querySelectorAll('[id]');
        const tocLinks = document.querySelectorAll('.privacy-toc-link');
        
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
                    link.style.background = 'var(--accent-purple)';
                    link.style.color = 'white';
                }
            });
        }
        
        window.addEventListener('scroll', highlightCurrentSection);
        highlightCurrentSection();

        // Mobile menu toggle for TOC
        const tocSidebar = document.querySelector('.privacy-toc-sidebar');
        if (window.innerWidth < 992) {
            const tocTitle = document.querySelector('.privacy-toc-title');
            tocTitle.style.cursor = 'pointer';
            tocTitle.addEventListener('click', function() {
                const isExpanded = tocSidebar.style.maxHeight === '300px' || tocSidebar.style.maxHeight === '';
                tocSidebar.style.maxHeight = isExpanded ? '50px' : '300px';
                tocSidebar.style.overflow = isExpanded ? 'hidden' : 'auto';
                tocSidebar.style.transition = 'max-height 0.3s ease';
            });
            
            // Collapse initially on mobile
            tocSidebar.style.maxHeight = '50px';
            tocSidebar.style.overflow = 'hidden';
        }

        // Add visual effects to security items
        document.querySelectorAll('.security-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });
    });
</script>
@endsection