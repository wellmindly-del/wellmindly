@extends('ftemplate.layout')

@section('title') Cookie Policy - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection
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
    .policy-hero {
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

    .policy-hero::after {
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
    }

    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        background: linear-gradient(to right, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto 30px;
    }

    /* Policy Content Section */
    .policy-content {
        padding: 80px 0;
        background: white;
    }

    .policy-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Introduction Card */
    .intro-card {
        background: var(--light-bg);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 50px;
        border-left: 5px solid var(--primary-blue);
        box-shadow: var(--shadow-lg);
    }

    .intro-icon {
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

    .intro-text {
        font-size: 1.1rem;
        line-height: 1.7;
        color: var(--text-dark);
    }

    /* Cookie Categories */
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }

    .category-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        border-color: var(--primary-blue);
    }

    .category-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
    }

    .category-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .category-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .category-icon.essential {
        background: #ef4444;
    }

    .category-icon.performance {
        background: #3b82f6;
    }

    .category-icon.functionality {
        background: #10b981;
    }

    .category-icon.third-party {
        background: #8b5cf6;
    }

    .category-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }

    .category-description {
        color: var(--text-light);
        line-height: 1.6;
        font-size: 0.95rem;
    }

    /* Cookie Control Section */
    .control-section {
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        border-radius: 20px;
        padding: 40px;
        margin: 50px 0;
        border: 2px solid #dbeafe;
    }

    .control-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .control-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-primary);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
    }

    .control-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }

    .control-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
    }

    .control-step {
        background: white;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .step-number {
        width: 40px;
        height: 40px;
        background: var(--gradient-primary);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .step-content h4 {
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 1.1rem;
    }

    .step-content p {
        color: var(--text-light);
        font-size: 0.95rem;
        line-height: 1.5;
        margin: 0;
    }

    /* Section Styling */
    .policy-section {
        margin: 60px 0;
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--border-light);
    }

    .section-number {
        width: 40px;
        height: 40px;
        background: var(--gradient-primary);
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.2rem;
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }

    .content-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: var(--shadow-lg);
        margin-bottom: 30px;
        border: 1px solid var(--border-light);
    }

    .content-card h3 {
        color: var(--text-dark);
        font-size: 1.4rem;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .content-card h3 i {
        color: var(--primary-blue);
    }

    .content-card p {
        color: var(--text-dark);
        line-height: 1.7;
        margin-bottom: 15px;
        font-size: 1.05rem;
    }

    .content-card ul {
        list-style: none;
        padding-left: 0;
        margin: 20px 0;
    }

    .content-card li {
        padding: 10px 0;
        padding-left: 30px;
        position: relative;
        color: var(--text-dark);
        line-height: 1.6;
    }

    .content-card li::before {
        content: '✓';
        position: absolute;
        left: 0;
        color: var(--accent-emerald);
        font-weight: bold;
    }

    /* Contact Section */
    .contact-section {
        background: var(--gradient-green);
        border-radius: 20px;
        padding: 50px;
        text-align: center;
        color: white;
        margin-top: 60px;
        position: relative;
        overflow: hidden;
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
    }

    .contact-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .contact-description {
        font-size: 1.1rem;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.6;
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
    }

    .contact-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .policy-hero {
            padding: 100px 0 40px;
        }
        
        .hero-content h1 {
            font-size: 2.5rem;
        }
        
        .category-grid {
            grid-template-columns: 1fr;
        }
        
        .control-steps {
            grid-template-columns: 1fr;
        }
        
        .content-card {
            padding: 20px;
        }
        
        .contact-section {
            padding: 30px 20px;
        }
        
        .section-title {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .hero-content h1 {
            font-size: 2rem;
        }
        
        .intro-card {
            padding: 25px;
        }
        
        .category-card {
            padding: 20px;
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

    .category-card,
    .content-card,
    .control-step {
        animation: fadeInUp 0.6s ease;
    }
</style>
@endsection

@section('main')
<!-- Hero Section -->
<section class="policy-hero">
    <div class="container">
        <div class="hero-content">
            <h1>Cookie Policy</h1>
            <p class="hero-subtitle">Transparency in how we use cookies and similar technologies to enhance your experience</p>
            <div style="margin-top: 20px; font-size: 0.9rem; opacity: 0.8;">
                <i class="fas fa-shield-alt"></i> Last updated: {{ date('F d, Y') }}
            </div>
        </div>
    </div>
</section>

<!-- Policy Content -->
<section class="policy-content">
    <div class="policy-container">
        <!-- Introduction Card -->
        <div class="intro-card">
            <div class="intro-icon">
                <i class="fas fa-cookie-bite"></i>
            </div>
            <p class="intro-text">
                This Cookie Policy explains how <strong>Well Mindly</strong> uses cookies and similar technologies when you visit our website. 
                It explains what cookies are, how we use them, and your choices regarding their use.
            </p>
            <p class="intro-text" style="margin-top: 15px; font-style: italic;">
                By continuing to browse or use our website, you agree to our use of cookies in accordance with this Cookie Policy.
            </p>
        </div>

        <!-- What Are Cookies? -->
        <div class="policy-section">
            <div class="section-header">
                <div class="section-number">1</div>
                <h2 class="section-title">What Are Cookies?</h2>
            </div>
            <div class="content-card">
                <div style="display: flex; align-items: flex-start; gap: 20px; margin-bottom: 20px;">
                    <div style="flex-shrink: 0;">
                        <div style="width: 60px; height: 60px; background: var(--gradient-primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem;">
                            <i class="fas fa-info-circle"></i>
                        </div>
                    </div>
                    <div>
                        <p>Cookies are small text files that are placed on your device (computer, mobile, or tablet) when you visit a website. They help websites function properly, improve user experience, and provide information to website owners about how their site is used.</p>
                        <p style="margin-top: 15px;">Cookies do not typically contain personal information, but they may be linked to personal data you have shared with us.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- How We Use Cookies -->
        <div class="policy-section">
            <div class="section-header">
                <div class="section-number">2</div>
                <h2 class="section-title">How We Use Cookies</h2>
            </div>
            <div class="content-card">
                <h3><i class="fas fa-bullseye"></i> Purpose of Cookies</h3>
                <p>Well Mindly uses cookies for the following purposes:</p>
                <ul>
                    <li>To ensure the website functions correctly</li>
                    <li>To improve website performance and user experience</li>
                    <li>To understand how visitors interact with our website</li>
                    <li>To remember user preferences and settings</li>
                    <li>To analyze traffic and usage patterns</li>
                </ul>
                <p style="margin-top: 20px; padding: 15px; background: #f0f9ff; border-radius: 10px; border-left: 4px solid var(--primary-blue);">
                    <i class="fas fa-lightbulb" style="color: var(--accent-yellow); margin-right: 10px;"></i>
                    Cookies help us make our website more user-friendly and effective for your mental wellness journey.
                </p>
            </div>
        </div>

        <!-- Types of Cookies -->
        <div class="policy-section">
            <div class="section-header">
                <div class="section-number">3</div>
                <h2 class="section-title">Types of Cookies We Use</h2>
            </div>
            
            <div class="category-grid">
                <!-- Essential Cookies -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-icon essential">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="category-title">Essential Cookies</h3>
                    </div>
                    <p class="category-description">
                        These cookies are necessary for the basic functioning of the website. They enable core features such as page navigation, form submissions, and secure access. Without these cookies, the website may not work properly.
                    </p>
                </div>

                <!-- Performance & Analytics Cookies -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-icon performance">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="category-title">Performance & Analytics Cookies</h3>
                    </div>
                    <p class="category-description">
                        These cookies help us understand how visitors use our website by collecting information such as pages visited, time spent on the site, and error messages. This data is used only for improving website performance and user experience.
                    </p>
                </div>

                <!-- Functionality Cookies -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-icon functionality">
                            <i class="fas fa-cogs"></i>
                        </div>
                        <h3 class="category-title">Functionality Cookies</h3>
                    </div>
                    <p class="category-description">
                        These cookies allow the website to remember choices you make, such as language preferences or form details, to provide a more personalized experience during your visits.
                    </p>
                </div>

                <!-- Third-Party Cookies -->
                <div class="category-card">
                    <div class="category-header">
                        <div class="category-icon third-party">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3 class="category-title">Third-Party Cookies</h3>
                    </div>
                    <p class="category-description">
                        In some cases, we may use trusted third-party services (such as analytics or embedded tools) that set cookies on our behalf. These third parties have their own privacy and cookie policies.
                    </p>
                </div>
            </div>
        </div>

        <!-- Cookies and Therapy Services -->
        <div class="policy-section">
            <div class="section-header">
                <div class="section-number">4</div>
                <h2 class="section-title">Cookies and Therapy Services</h2>
            </div>
            <div class="content-card">
                <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 20px;">
                    <div style="flex-shrink: 0;">
                        <div style="width: 70px; height: 70px; background: var(--gradient-green); border-radius: 15px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2rem;">
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                    <div>
                        <h3 style="color: var(--text-dark); margin-bottom: 10px;">Your Privacy is Our Priority</h3>
                        <p>Cookies used on the Well Mindly website do not record or store confidential therapy session content. Any sensitive personal or mental health information shared during therapy sessions is handled separately and protected under our Privacy Policy.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Your Cookie Choices -->
        <div class="policy-section">
            <div class="section-header">
                <div class="section-number">5</div>
                <h2 class="section-title">Your Cookie Choices</h2>
            </div>
            
            <div class="control-section">
                <div class="control-header">
                    <div class="control-icon">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <h3 class="control-title">Manage Your Cookie Preferences</h3>
                </div>
                
                <p style="color: var(--text-dark); line-height: 1.7; margin-bottom: 25px;">
                    You have the right to choose whether to accept or reject cookies. Most browsers allow you to control cookies through their settings.
                </p>
                
                <div class="control-steps">
                    <div class="control-step">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <h4>Browser Settings</h4>
                            <p>You can manage or disable cookies through your browser settings (Chrome, Firefox, Safari, Edge, etc.)</p>
                        </div>
                    </div>
                    
                    <div class="control-step">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <h4>Delete Cookies</h4>
                            <p>You may delete cookies already stored on your device at any time through browser settings</p>
                        </div>
                    </div>
                    
                    <div class="control-step">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <h4>Impact of Disabling</h4>
                            <p>Please note that disabling certain cookies may affect website functionality and user experience</p>
                        </div>
                    </div>
                </div>
                
                <div style="margin-top: 30px; padding: 15px; background: rgba(255, 255, 255, 0.9); border-radius: 10px;">
                    <p style="margin: 0; color: var(--text-dark); font-size: 0.95rem;">
                        <i class="fas fa-exclamation-triangle" style="color: var(--accent-yellow); margin-right: 10px;"></i>
                        Most browsers allow you to control cookies through their settings.
                    </p>
                </div>
            </div>
        </div>

        <!-- Policy Updates -->
        <div class="policy-section">
            <div class="section-header">
                <div class="section-number">6</div>
                <h2 class="section-title">Updates to This Cookie Policy</h2>
            </div>
            <div class="content-card">
                <div style="display: flex; align-items: flex-start; gap: 20px;">
                    <div style="flex-shrink: 0;">
                        <div style="width: 60px; height: 60px; background: var(--gradient-primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.8rem;">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                    </div>
                    <div>
                        <p>Well Mindly may update this Cookie Policy from time to time to reflect changes in technology, legal requirements, or website functionality.</p>
                        <p style="margin-top: 15px; padding: 15px; background: #f8fafc; border-radius: 10px;">
                            <i class="fas fa-bell" style="color: var(--primary-blue); margin-right: 10px;"></i>
                            Any updates will be posted on this page with an updated effective date. We encourage you to review this policy periodically.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <div class="contact-section">
            <div class="contact-icon">
                <i class="fas fa-headset"></i>
            </div>
            <h3 class="contact-title">Questions About Our Cookie Policy?</h3>
            <p class="contact-description">
                We're here to help you understand how we use cookies and protect your privacy. If you have any questions or concerns, please reach out to us.
            </p>
            <a href="{{ route('contact') }}" class="contact-link">
                <i class="fas fa-envelope"></i> Contact Our Support Team
            </a>
        </div>

        <!-- Final Note -->
        <div style="text-align: center; margin-top: 40px; padding: 20px; border-top: 1px solid var(--border-light);">
            <p style="color: var(--text-light); font-size: 0.95rem;">
                <i class="fas fa-heart" style="color: var(--accent-emerald); margin-right: 8px;"></i>
                At Well Mindly, we respect your privacy and are committed to transparency in how we use cookies and data. 🌿
            </p>
            <p style="color: var(--text-light); font-size: 0.9rem; margin-top: 10px;">
                Last updated: {{ date('F d, Y') }}
            </p>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to elements as they come into view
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

        // Observe all cards and sections
        document.querySelectorAll('.category-card, .content-card, .control-step').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Add smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>
@endsection