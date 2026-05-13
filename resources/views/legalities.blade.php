@extends('ftemplate.layout')

@section('title') Disclaimer - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection
@section('metadata')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    :root {
        --primary-blue: #2563eb;
        --primary-blue-light: #3b82f6;
        --primary-blue-dark: #1d4ed8;
        --secondary-indigo: #4f46e5;
        --accent-teal: #0d9488;
        --accent-emerald: #10b981;
        --accent-purple: #8b5cf6;
        --accent-pink: #ec4899;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        --gradient-privacy: linear-gradient(135deg, var(--accent-purple) 0%, var(--primary-blue) 100%);
        --gradient-warning: linear-gradient(135deg, var(--accent-pink) 0%, var(--primary-blue) 100%);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --shadow-xl: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
    }

    /* Reset and Base */
    .disclaimer-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        box-sizing: border-box;
    }

    /* Hero Section */
    .disclaimer-hero {
        min-height: 50vh;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(79, 70, 229, 0.9) 100%),
                    url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
        padding: 120px 0 60px;
        overflow: hidden;
    }

    .disclaimer-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: white;
        clip-path: polygon(0 100%, 100% 0, 100% 100%);
    }

    .disclaimer-hero-content {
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

    .disclaimer-hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        background: linear-gradient(to right, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
    }

    .disclaimer-subtitle {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto 30px;
        text-align: center;
    }

    .warning-badge {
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

    /* Disclaimer Content */
    .disclaimer-content {
        padding: 80px 0;
        background: white;
        width: 100%;
        box-sizing: border-box;
    }

    .disclaimer-main-wrapper {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    @media (min-width: 992px) {
        .disclaimer-main-wrapper {
            grid-template-columns: 300px 1fr;
        }
    }

    /* Critical Notice Section */
    .critical-notice-section {
        background: linear-gradient(135deg, #fef2f2, #fee);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 50px;
        border-left: 5px solid var(--accent-pink);
        box-shadow: var(--shadow-lg);
        width: 100%;
        box-sizing: border-box;
        position: relative;
        overflow: hidden;
    }

    .critical-notice-section::before {
        content: '⚠️';
        position: absolute;
        top: 20px;
        right: 20px;
        font-size: 3rem;
        opacity: 0.1;
    }

    .critical-icon {
        width: 70px;
        height: 70px;
        background: var(--gradient-warning);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .critical-text {
        font-size: 1.1rem;
        line-height: 1.7;
        color: var(--text-dark);
        margin-bottom: 20px;
        width: 100%;
    }

    .emergency-notice {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border: 2px solid var(--accent-pink);
        margin-top: 25px;
        width: 100%;
        box-sizing: border-box;
    }

    .emergency-notice p {
        margin: 0;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: var(--accent-pink);
        font-weight: 600;
        width: 100%;
    }

    /* Emergency Hotline */
    .emergency-hotline {
        background: linear-gradient(135deg, var(--accent-pink), var(--primary-blue));
        border-radius: 15px;
        padding: 30px;
        margin: 40px 0;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .emergency-hotline::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 10px;
        background: linear-gradient(90deg, #ffffff, transparent);
    }

    .emergency-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .emergency-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .emergency-number {
        font-size: 2.5rem;
        font-weight: 800;
        margin: 15px 0;
        letter-spacing: 2px;
    }

    .emergency-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 20px;
    }

    /* Disclaimer Sections Grid */
    .disclaimer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin: 40px 0;
        width: 100%;
        box-sizing: border-box;
    }

    @media (max-width: 768px) {
        .disclaimer-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }

    .disclaimer-card {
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

    .disclaimer-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .disclaimer-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-warning);
    }

    .disclaimer-card-header {
        display: flex;
        align-items: flex-start;
        gap: 20px;
        margin-bottom: 20px;
        width: 100%;
    }

    .disclaimer-card-number {
        width: 50px;
        height: 50px;
        background: var(--gradient-warning);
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

    .disclaimer-card-title {
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
        line-height: 1.3;
        width: 100%;
    }

    .disclaimer-card-content {
        color: var(--text-dark);
        line-height: 1.7;
        width: 100%;
        flex-grow: 1;
    }

    .disclaimer-card-content ul {
        list-style: none;
        padding-left: 0;
        margin: 15px 0;
        width: 100%;
    }

    .disclaimer-card-content li {
        padding: 8px 0;
        padding-left: 28px;
        position: relative;
        color: var(--text-dark);
        line-height: 1.6;
        width: 100%;
        box-sizing: border-box;
    }

    .disclaimer-card-content li::before {
        content: '•';
        position: absolute;
        left: 10px;
        color: var(--accent-purple);
        font-size: 1.2rem;
        font-weight: bold;
    }

    /* Special Cards */
    .medical-advice-card {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border-color: #fbbf24;
    }

    .medical-advice-card::before {
        background: #f59e0b;
    }

    .limitation-card {
        background: linear-gradient(135deg, #fef2f2, #fee);
        border-color: #fecaca;
    }

    .limitation-card::before {
        background: var(--accent-pink);
    }

    .responsibility-card {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-color: #a7f3d0;
    }

    .responsibility-card::before {
        background: var(--accent-emerald);
    }

    .liability-card {
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-color: #d1d5db;
    }

    .liability-card::before {
        background: #6b7280;
    }

    /* Important Limitations */
    .limitations-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 40px 0;
    }

    .limitation-item {
        background: white;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        transition: transform 0.3s ease;
    }

    .limitation-item:hover {
        transform: translateY(-5px);
    }

    .limitation-icon {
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

    .limitation-icon.medical {
        background: var(--accent-pink);
    }

    .limitation-icon.emergency {
        background: var(--primary-blue);
    }

    .limitation-icon.outcome {
        background: var(--accent-purple);
    }

    .limitation-icon.online {
        background: var(--secondary-indigo);
    }

    .limitation-item h4 {
        color: var(--text-dark);
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    .limitation-item p {
        color: var(--text-light);
        font-size: 0.9rem;
        line-height: 1.5;
        margin: 0;
    }

    /* Table of Contents */
    .disclaimer-toc-sidebar {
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
        .disclaimer-toc-sidebar {
            position: relative;
            top: auto;
            max-height: none;
            margin-bottom: 40px;
        }
    }

    .disclaimer-toc-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
    }

    .disclaimer-toc-list {
        list-style: none;
        padding: 0;
        margin: 0;
        width: 100%;
    }

    .disclaimer-toc-item {
        margin-bottom: 10px;
        width: 100%;
    }

    .disclaimer-toc-link {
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

    .disclaimer-toc-link:hover {
        background: #f0f9ff;
        color: var(--primary-blue);
        text-decoration: none;
    }

    .disclaimer-toc-number {
        font-weight: 600;
        color: var(--primary-blue);
        font-size: 0.9rem;
        min-width: 25px;
    }

    /* Acknowledgement Section */
    .acknowledgement-section {
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        border-radius: 20px;
        padding: 50px 30px;
        text-align: center;
        margin-top: 60px;
        position: relative;
        overflow: hidden;
        width: 100%;
        box-sizing: border-box;
    }

    .acknowledgement-icon {
        font-size: 3rem;
        margin-bottom: 20px;
        color: var(--primary-blue);
        text-align: center;
    }

    .acknowledgement-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
        text-align: center;
        line-height: 1.2;
        color: var(--text-dark);
    }

    .acknowledgement-description {
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.6;
        text-align: center;
        width: 100%;
        color: var(--text-dark);
    }

    .acknowledgement-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--primary-blue);
        color: white;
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

    .acknowledgement-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        text-decoration: none;
        color: white;
        background: var(--primary-blue-dark);
    }

    /* Agreement Footer */
    .disclaimer-agreement-footer {
        text-align: center;
        margin-top: 40px;
        padding: 30px;
        background: #f0f9ff;
        border-radius: 15px;
        border: 2px solid var(--border-light);
        width: 100%;
        box-sizing: border-box;
    }

    .disclaimer-agreement-text {
        font-size: 1.1rem;
        color: var(--text-dark);
        margin-bottom: 15px;
        line-height: 1.6;
        text-align: center;
        width: 100%;
    }

    .disclaimer-signature {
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

    /* Scroll behavior */
    [id] {
        scroll-margin-top: 100px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .disclaimer-hero {
            padding: 80px 0 60px;
            min-height: 40vh;
        }
        
        .disclaimer-hero-content h1 {
            font-size: 2.5rem;
        }
        
        .disclaimer-hero-content {
            padding: 0 15px;
        }
        
        .warning-badge {
            flex-direction: row;
            flex-wrap: wrap;
            padding: 15px;
        }
        
        .critical-notice-section {
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .disclaimer-card {
            padding: 20px;
        }
        
        .disclaimer-card-header {
            flex-direction: row;
            align-items: center;
        }
        
        .disclaimer-card-number {
            width: 45px;
            height: 45px;
            font-size: 1.2rem;
        }
        
        .emergency-number {
            font-size: 2rem;
        }
        
        .limitations-grid {
            grid-template-columns: 1fr;
        }
        
        .acknowledgement-section {
            padding: 30px 20px;
        }
        
        .acknowledgement-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .disclaimer-hero-content h1 {
            font-size: 2rem;
        }
        
        .disclaimer-hero {
            padding: 60px 0 40px;
        }
        
        .disclaimer-subtitle {
            font-size: 1rem;
        }
        
        .warning-badge {
            flex-direction: column;
            gap: 8px;
            text-align: center;
            padding: 12px 20px;
        }
        
        .emergency-hotline {
            padding: 20px 15px;
        }
        
        .acknowledgement-button {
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

    .disclaimer-card,
    .limitation-item,
    .critical-notice-section,
    .acknowledgement-section,
    .disclaimer-agreement-footer {
        animation: fadeInUp 0.6s ease;
    }

    /* Ensure proper spacing */
    .disclaimer-content-section {
        width: 100%;
        box-sizing: border-box;
    }

    /* Section Header */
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
</style>
@endsection

@section('main')
<!-- Hero Section -->
<section class="disclaimer-hero">
    <div class="disclaimer-container">
        <div class="disclaimer-hero-content">
            <h1>Disclaimer</h1>
            <p class="disclaimer-subtitle">Important limitations and clarifications about our mental wellness services and content</p>
            <div class="warning-badge">
                <i class="fas fa-exclamation-triangle"></i>
                <span>Please read carefully before using our services</span>
            </div>
        </div>
    </div>
</section>

<!-- Disclaimer Content -->
<section class="disclaimer-content">
    <div class="disclaimer-container">
        <div class="disclaimer-main-wrapper">
            <!-- Table of Contents -->
            <aside class="disclaimer-toc-sidebar">
                <h3 class="disclaimer-toc-title"><i class="fas fa-list-ol"></i> Quick Navigation</h3>
                <ul class="disclaimer-toc-list">
                    <li class="disclaimer-toc-item"><a href="#critical-notice" class="disclaimer-toc-link"><span class="disclaimer-toc-number">!</span> Critical Notice</a></li>
                    <li class="disclaimer-toc-item"><a href="#not-medical-advice" class="disclaimer-toc-link"><span class="disclaimer-toc-number">1.</span> Not Medical Advice</a></li>
                    <li class="disclaimer-toc-item"><a href="#emergency-services" class="disclaimer-toc-link"><span class="disclaimer-toc-number">2.</span> Emergency Services</a></li>
                    <li class="disclaimer-toc-item"><a href="#therapy-outcomes" class="disclaimer-toc-link"><span class="disclaimer-toc-number">3.</span> Therapy Outcomes</a></li>
                    <li class="disclaimer-toc-item"><a href="#online-limitations" class="disclaimer-toc-link"><span class="disclaimer-toc-number">4.</span> Online Limitations</a></li>
                    <li class="disclaimer-toc-item"><a href="#personal-responsibility" class="disclaimer-toc-link"><span class="disclaimer-toc-number">5.</span> Personal Responsibility</a></li>
                    <li class="disclaimer-toc-item"><a href="#limitation-liability" class="disclaimer-toc-link"><span class="disclaimer-toc-number">6.</span> Limitation of Liability</a></li>
                    <li class="disclaimer-toc-item"><a href="#acknowledgement" class="disclaimer-toc-link"><span class="disclaimer-toc-number">7.</span> Your Acknowledgement</a></li>
                </ul>
            </aside>

            <!-- Main Content -->
            <div class="disclaimer-content-section">
                <!-- Critical Notice Section -->
                <div class="critical-notice-section" id="critical-notice">
                    <div class="critical-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="critical-text">
                        <p><strong>Important Legal Notice:</strong> The information, services, and content provided by Well Mindly are intended for general mental wellness and therapeutic support purposes only. This disclaimer is designed to clarify the limitations of our services and protect both users and service providers.</p>
                        <p><strong>Please read this entire disclaimer carefully before using our services.</strong></p>
                    </div>
                    <div class="emergency-notice">
                        <p><i class="fas fa-heartbeat"></i> If you are experiencing a mental health emergency, please scroll down to the Emergency Services section immediately.</p>
                    </div>
                </div>

                <!-- Emergency Hotline -->
                <div class="emergency-hotline" id="emergency-services">
                    <div class="emergency-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3 class="emergency-title">In Case of Emergency</h3>
                    <div class="emergency-number">112 / 108</div>
                    <p class="emergency-subtitle">India's National Emergency Numbers</p>
                    <p style="font-size: 1rem; opacity: 0.9;">Or go to the nearest hospital emergency room</p>
                </div>

                <!-- Important Limitations -->
                <div class="section-header">
                    <div class="section-icon">
                        <i class="fas fa-ban"></i>
                    </div>
                    <h2 class="section-title">Important Limitations</h2>
                </div>

                <div class="limitations-grid">
                    <div class="limitation-item">
                        <div class="limitation-icon medical">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <h4>Not Medical Advice</h4>
                        <p>Our services are not a substitute for professional medical care or psychiatric treatment.</p>
                    </div>
                    
                    <div class="limitation-item">
                        <div class="limitation-icon emergency">
                            <i class="fas fa-ambulance"></i>
                        </div>
                        <h4>No Crisis Services</h4>
                        <p>We do not provide emergency or immediate mental health support.</p>
                    </div>
                    
                    <div class="limitation-item">
                        <div class="limitation-icon outcome">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Outcomes Vary</h4>
                        <p>Therapy results depend on individual factors and commitment.</p>
                    </div>
                    
                    <div class="limitation-item">
                        <div class="limitation-icon online">
                            <i class="fas fa-wifi"></i>
                        </div>
                        <h4>Online Limitations</h4>
                        <p>Technical issues and communication delays may occur in online sessions.</p>
                    </div>
                </div>

                <!-- Disclaimer Grid -->
                <div class="disclaimer-grid">
                    <!-- Not Medical Advice -->
                    <div class="disclaimer-card medical-advice-card" id="not-medical-advice">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">1</div>
                            <h3 class="disclaimer-card-title">Not a Substitute for Medical Advice</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>The therapy, counselling, content, and services provided by Well Mindly do not constitute medical advice, diagnosis, or treatment.</p>
                            <div style="background: rgba(255, 255, 255, 0.9); padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid var(--disclaimer-amber);">
                                <p style="margin: 0; font-size: 0.95rem; font-weight: 600;">
                                    <i class="fas fa-user-md"></i> 
                                    <strong>Always seek the advice of a qualified physician, psychiatrist, or licensed medical professional regarding any medical or mental health condition.</strong>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Emergency Services -->
                    <div class="disclaimer-card limitation-card">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">2</div>
                            <h3 class="disclaimer-card-title">No Emergency or Crisis Services</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>Well Mindly does not provide emergency, crisis intervention, or immediate mental health support.</p>
                            <p><strong>If you are experiencing:</strong></p>
                            <ul>
                                <li>Suicidal thoughts</li>
                                <li>Thoughts of self-harm or harm to others</li>
                                <li>A mental health crisis or emergency</li>
                            </ul>
                            <div style="background: #fef2f2; padding: 15px; border-radius: 10px; margin: 15px 0; border: 2px solid #fecaca;">
                                <p style="margin: 0; font-size: 0.95rem; color: #dc2626; font-weight: 600;">
                                    <i class="fas fa-phone-alt"></i> 
                                    Please contact your local emergency services or a qualified crisis helpline immediately.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Therapy Outcomes -->
                    <div class="disclaimer-card" id="therapy-outcomes">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">3</div>
                            <h3 class="disclaimer-card-title">Therapy Outcomes May Vary</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>Therapy and counselling outcomes vary from person to person. While Well Mindly strives to provide professional, ethical, and effective support, we do not guarantee specific results or outcomes from therapy sessions or mental wellness programs.</p>
                            <div style="background: #f8fafc; padding: 15px; border-radius: 10px; margin: 15px 0;">
                                <p style="margin: 0; font-size: 0.95rem; color: var(--text-dark);">
                                    <i class="fas fa-lightbulb"></i> 
                                    <strong>Important:</strong> Progress depends on many factors, including individual commitment, personal circumstances, and consistency.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Online Therapy Limitations -->
                    <div class="disclaimer-card" id="online-limitations">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">4</div>
                            <h3 class="disclaimer-card-title">Online Therapy Limitations</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>Online therapy may have inherent limitations, including:</p>
                            <ul>
                                <li>Technical issues (internet connectivity, platform interruptions)</li>
                                <li>Communication delays or misunderstandings</li>
                                <li>Reduced non-verbal cues compared to in-person sessions</li>
                            </ul>
                            <div style="background: #f0f9ff; padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid #3b82f6;">
                                <p style="margin: 0; font-size: 0.95rem;">
                                    <i class="fas fa-check-circle"></i> 
                                    By using online therapy services, you acknowledge and accept these limitations.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Personal Responsibility -->
                    <div class="disclaimer-card responsibility-card" id="personal-responsibility">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">5</div>
                            <h3 class="disclaimer-card-title">Personal Responsibility</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>By using Well Mindly services, you acknowledge that:</p>
                            <ul>
                                <li>You are responsible for your own mental, emotional, and physical well-being</li>
                                <li>Decisions, actions, or changes made as a result of therapy are your personal responsibility</li>
                                <li>Well Mindly is not liable for outcomes resulting from personal decisions</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Content Disclaimer -->
                    <div class="disclaimer-card">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">6</div>
                            <h3 class="disclaimer-card-title">Content Disclaimer</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>Any articles, blog posts, resources, or informational content provided on the Well Mindly website are for educational and informational purposes only.</p>
                            <div style="background: #fef3c7; padding: 15px; border-radius: 10px; margin: 15px 0; border-left: 4px solid #f59e0b;">
                                <p style="margin: 0; font-size: 0.95rem; font-weight: 600;">
                                    <i class="fas fa-book"></i> 
                                    Such content should not be considered professional medical or mental health advice.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Limitation of Liability -->
                    <div class="disclaimer-card liability-card" id="limitation-liability">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">7</div>
                            <h3 class="disclaimer-card-title">Limitation of Liability</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>Well Mindly, its therapists, employees, affiliates, and partners shall not be held liable for any direct, indirect, incidental, or consequential damages arising from the use of our website, services, or therapy sessions, to the fullest extent permitted by law.</p>
                        </div>
                    </div>

                    <!-- Consent to Therapy -->
                    <div class="disclaimer-card">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">8</div>
                            <h3 class="disclaimer-card-title">Consent to Therapy</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>By accessing Well Mindly services, you confirm that:</p>
                            <ul>
                                <li>You understand the nature and limitations of therapy</li>
                                <li>You voluntarily consent to participate in therapy sessions</li>
                                <li>You have read and agreed to this Disclaimer, along with our Privacy Policy and Terms & Conditions</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Updates to Disclaimer -->
                    <div class="disclaimer-card">
                        <div class="disclaimer-card-header">
                            <div class="disclaimer-card-number">9</div>
                            <h3 class="disclaimer-card-title">Updates to This Disclaimer</h3>
                        </div>
                        <div class="disclaimer-card-content">
                            <p>Well Mindly reserves the right to update or modify this Disclaimer at any time. Any changes will be effective immediately upon posting on the website.</p>
                            <div style="background: #f8fafc; padding: 15px; border-radius: 10px; margin: 15px 0;">
                                <p style="margin: 0; font-size: 0.95rem;">
                                    <i class="fas fa-sync-alt"></i> 
                                    <strong>Continued use of our services after changes constitutes acceptance of the updated disclaimer.</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acknowledgement Section -->
                <div class="acknowledgement-section" id="acknowledgement">
                    <div class="acknowledgement-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="acknowledgement-title">Your Acknowledgement</h3>
                    <p class="acknowledgement-description">
                        By using Well Mindly's website and services, you acknowledge that you have read, understood, and agreed to this Medical & Therapy Disclaimer.
                    </p>
                    <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
                        <a href="{{ route('term-services') }}" class="acknowledgement-button" style="background: #3b82f6;">
                            <i class="fas fa-file-contract"></i> View Terms & Conditions
                        </a>
                        <a href="{{ route('privacy-policies') }}" class="acknowledgement-button" style="background: #8b5cf6;">
                            <i class="fas fa-user-shield"></i> View Privacy Policy
                        </a>
                    </div>
                </div>

                <!-- Agreement Footer -->
                <div class="disclaimer-agreement-footer">
                    <p class="disclaimer-agreement-text">
                        <i class="fas fa-check-circle" style="color: var(--primary-blue); margin-right: 10px;"></i>
                        <strong>Your safety and well-being are our primary concern.</strong> Please use our services responsibly and seek appropriate professional help when needed.
                    </p>
                    <div class="disclaimer-signature">
                        <i class="fas fa-signature"></i>
                        <span>Your understanding and agreement are essential for safe therapy</span>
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
        document.querySelectorAll('.disclaimer-toc-link').forEach(link => {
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
                    if (targetId !== '#critical-notice') {
                        targetElement.style.backgroundColor = '#fef2f2';
                        targetElement.style.transition = 'background-color 0.3s ease';
                        
                        setTimeout(() => {
                            targetElement.style.backgroundColor = '';
                        }, 2000);
                    }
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
        document.querySelectorAll('.disclaimer-card, .limitation-item, .critical-notice-section, .acknowledgement-section, .disclaimer-agreement-footer').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Highlight current section in TOC
        const sections = document.querySelectorAll('[id]');
        const tocLinks = document.querySelectorAll('.disclaimer-toc-link');
        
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

        // Emergency notice flashing effect
        const emergencyHotline = document.querySelector('.emergency-hotline');
        if (emergencyHotline) {
            setInterval(() => {
                emergencyHotline.style.boxShadow = '0 0 0 4px rgba(220, 38, 38, 0.5)';
                setTimeout(() => {
                    emergencyHotline.style.boxShadow = '';
                }, 500);
            }, 3000);
        }

        // Mobile menu toggle for TOC
        const tocSidebar = document.querySelector('.disclaimer-toc-sidebar');
        if (window.innerWidth < 992) {
            const tocTitle = document.querySelector('.disclaimer-toc-title');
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

        // Add visual effects to limitation items
        document.querySelectorAll('.limitation-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.boxShadow = '0 15px 30px rgba(0, 0, 0, 0.15)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.boxShadow = 'var(--shadow-lg)';
            });
        });

        // Critical notice attention effect
        const criticalNotice = document.querySelector('.critical-notice-section');
        if (criticalNotice) {
            setTimeout(() => {
                criticalNotice.style.borderLeftColor = '#dc2626';
                criticalNotice.style.boxShadow = '0 0 0 2px rgba(220, 38, 38, 0.2)';
                
                setTimeout(() => {
                    criticalNotice.style.borderLeftColor = 'var(--disclaimer-red)';
                    criticalNotice.style.boxShadow = 'var(--shadow-lg)';
                }, 1000);
            }, 1000);
        }
    });
</script>
@endsection