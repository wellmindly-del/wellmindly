@extends('ftemplate.layout')

@section('title') About Us - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }} @endsection

@section('metadata')
@endsection

@section('main')
<style>
    :root {
        --primary-blue: #2563eb;
        --primary-blue-light: #3b82f6;
        --primary-blue-dark: #1d4ed8;
        --secondary-indigo: #4f46e5;
        --accent-teal: #0d9488;
        --accent-emerald: #10b981;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        --gradient-success: linear-gradient(135deg, var(--accent-emerald) 0%, var(--accent-teal) 100%);
    }

    /* About Section */
    .about-section {
        min-height: 100vh;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 100px 20px 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .about-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 400px;
        background: var(--gradient-primary);
        clip-path: polygon(0 0, 100% 0, 100% 60%, 0 100%);
        z-index: 1;
    }

    .about-container {
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    /* Content Wrapper */
    .about-wrapper {
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    /* Hero Header */
    .about-header {
        background: var(--gradient-primary);
        padding: 70px 40px;
        color: white;
        text-align: center;
    }

    .about-header h1 {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.25;
    }

    .about-header .subtitle {
        font-size: 1.2rem;
        opacity: 0.9;
        max-width: 750px;
        margin: 0 auto 30px;
        font-weight: 400;
        line-height: 1.7;
    }

    .hero-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        color: var(--primary-blue);
        padding: 14px 32px;
        border-radius: 12px;
        font-size: 1.05rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        margin-bottom: 20px;
    }

    .hero-cta:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        color: var(--primary-blue-dark);
    }

    .trust-line {
        font-size: 0.9rem;
        opacity: 0.75;
        letter-spacing: 0.5px;
    }

    /* Content */
    .about-content {
        padding: 50px;
    }

    /* Section Styles */
    .section-block {
        margin-bottom: 50px;
        animation: fadeInUp 0.6s ease;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 25px;
        padding-bottom: 15px;
        position: relative;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .section-title::after {
        content: '';
        flex: 1;
        height: 2px;
        background: linear-gradient(to right, var(--primary-blue), transparent);
        border-radius: 1px;
    }

    .section-title i {
        color: var(--primary-blue);
        font-size: 1.8rem;
    }

    .content-text {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--text-light);
        margin-bottom: 20px;
    }

    .highlight-box {
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(79, 70, 229, 0.05) 100%);
        border-left: 4px solid var(--primary-blue);
        padding: 25px;
        border-radius: 0 12px 12px 0;
        margin: 30px 0;
        animation: slideInLeft 0.6s ease;
    }

    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(-20px); }
        to { opacity: 1; transform: translateX(0); }
    }

    /* Mission & Vision */
    .mission-vision-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
        margin-top: 40px;
        margin-bottom: 50px;
    }

    .mission-box, .vision-box {
        background: var(--card-bg);
        border-radius: 15px;
        padding: 30px;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-light);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .mission-box:hover, .vision-box:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .mission-box { border-top: 4px solid var(--accent-emerald); }
    .vision-box  { border-top: 4px solid var(--accent-teal); }

    .box-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .box-title i { font-size: 1.3rem; }

    .box-content {
        color: var(--text-light);
        line-height: 1.7;
    }

    /* Benefits / Cards Grid */
    .benefits-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .benefit-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 20px;
        background: var(--light-bg);
        border-radius: 12px;
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
    }

    .benefit-item:hover {
        background: white;
        border-color: var(--primary-blue);
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
    }

    .benefit-icon {
        width: 50px;
        height: 50px;
        background: var(--gradient-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .benefit-icon i { color: white; font-size: 1.3rem; }

    .benefit-content h4 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .benefit-content p {
        font-size: 0.95rem;
        color: var(--text-light);
        line-height: 1.6;
    }

    /* Approach Two-col */
    .approach-highlight {
        display: flex;
        gap: 15px;
        align-items: center;
        background: linear-gradient(135deg, rgba(13,148,136,0.07) 0%, rgba(16,185,129,0.07) 100%);
        border-radius: 12px;
        padding: 20px 25px;
        margin-top: 20px;
        border: 1px solid rgba(16,185,129,0.2);
    }

    .approach-highlight i {
        color: var(--accent-teal);
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .approach-highlight p {
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
        line-height: 1.5;
    }

    /* Impact Statement */
    .impact-block {
        background: var(--gradient-primary);
        border-radius: 16px;
        padding: 40px;
        color: white;
        text-align: center;
        margin: 50px 0;
    }

    .impact-block p {
        font-size: 1.1rem;
        line-height: 1.9;
        opacity: 0.9;
        margin-bottom: 15px;
    }

    .impact-block .impact-bold {
        font-size: 1.3rem;
        font-weight: 700;
        opacity: 1;
        margin-top: 10px;
    }

    /* CTA Section */
    .cta-section {
        text-align: center;
        padding: 60px 40px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(79, 70, 229, 0.05) 100%);
        border-radius: 20px;
        margin-top: 50px;
        border: 2px solid rgba(37, 99, 235, 0.1);
        animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

    .cta-title {
        font-size: 2.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 15px;
    }

    .cta-subtitle {
        font-size: 1.2rem;
        color: var(--text-light);
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.6;
    }

    .cta-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--gradient-primary);
        color: white;
        padding: 16px 35px;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .cta-button:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        background: linear-gradient(135deg, var(--primary-blue-dark) 0%, #4338ca 100%);
    }

    .leaf-icon {
        color: var(--accent-emerald);
        font-size: 1.5rem;
        animation: float 2s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .mission-vision-grid { grid-template-columns: 1fr; gap: 25px; }
        .about-content { padding: 40px 30px; }
        .about-header { padding: 50px 30px; }
        .about-header h1 { font-size: 2.5rem; }
    }

    @media (max-width: 768px) {
        .about-section { padding: 80px 15px 40px; }
        .about-header { padding: 40px 20px; }
        .about-header h1 { font-size: 2.2rem; }
        .about-header .subtitle { font-size: 1.05rem; }
        .about-content { padding: 30px 20px; }
        .section-title { font-size: 1.7rem; }
        .content-text { font-size: 1rem; }
        .benefits-grid { grid-template-columns: 1fr; }
        .cta-section { padding: 40px 25px; }
        .cta-title { font-size: 1.8rem; }
        .impact-block { padding: 30px 20px; }
    }

    @media (max-width: 576px) {
        .about-header h1 { font-size: 1.9rem; }
        .section-title { font-size: 1.5rem; flex-direction: column; align-items: flex-start; gap: 10px; }
        .section-title::after { width: 100%; }
        .mission-box, .vision-box { padding: 25px 20px; }
        .box-title { font-size: 1.3rem; }
        .cta-title { font-size: 1.6rem; }
        .cta-button { padding: 14px 25px; font-size: 1rem; }
    }

    @media (max-width: 400px) {
        .about-section { padding: 70px 12px 30px; }
        .about-content { padding: 25px 15px; }
        .section-title { font-size: 1.4rem; }
        .content-text { font-size: 0.95rem; }
        .benefit-item { flex-direction: column; text-align: center; }
        .benefit-icon { margin: 0 auto; }
    }
</style>

<section class="about-section">
    <div class="about-container">
        <div class="about-wrapper">

            <!-- ===== HERO HEADER ===== -->
            <div class="about-header">
                <h1>You're carrying more than anyone can see.<br>You don't have to carry it alone.</h1>
                <p class="subtitle">
                    WellMindly is an AI enabled, human led mental wellness platform created for college and university students.
                    It offers structured emotional support, simple tools, and access to qualified counsellors so students can find
                    clarity, stability, and support in the moments they need it most.
                </p>
                <a href="{{ route('contact') }}" class="hero-cta">
                    <i class="fas fa-check-circle"></i>
                    Start your 2 minute check in
                </a>
                <div class="trust-line">Private. Ethical. Non medical. Built for real student lives.</div>
            </div>

            <!-- ===== CONTENT ===== -->
            <div class="about-content">

                <!-- About Well Mindly -->
                <div class="section-block">
                    <div class="section-title">
                        <i class="fas fa-heart"></i>
                        <span>We understand what students are carrying</span>
                    </div>
                    <div class="content-text">
                        Students today are not just studying. They are navigating pressure, expectations, uncertainty, comparison, and constant mental noise. Much of it goes unseen. Most of it goes unspoken.
                    </div>
                    <div class="content-text">
                        We built WellMindly from within this reality. With years of experience in education, research, and human development, we have seen how often students are expected to cope without structure, clarity, or timely support. We have also seen how early awareness and the right kind of guidance can change everything.
                    </div>
                    <div class="highlight-box">
                        <div class="content-text" style="color: var(--text-dark); font-weight: 500; margin-bottom: 10px;">
                            WellMindly is not built to replace therapy. It is not built to label or diagnose.
                        </div>
                        <div class="content-text">
                            It is built to create a space where students can pause, understand what they are feeling, and take the next step with support — a space that is intelligent, responsible, and deeply human.
                        </div>
                    </div>
                </div>

                <!-- Vision & Mission -->
                <div class="mission-vision-grid">
                    <div class="vision-box">
                        <div class="box-title">
                            <i class="fas fa-eye"></i>
                            <span>Our Vision</span>
                        </div>
                        <div class="box-content">
                            <strong style="display:block; margin-bottom:12px; color:var(--text-dark);">A future where emotional clarity is part of education</strong>
                            We envision a world where students are not left alone with their inner struggles — where emotional awareness is normal, support is accessible, and seeking help feels natural and safe.
                            <div style="margin-top: 15px; padding: 15px; background: rgba(16, 185, 129, 0.05); border-radius: 8px; border-left: 3px solid var(--accent-emerald);">
                                We believe that wellbeing should not begin at crisis. It should be built into the everyday student experience.
                            </div>
                        </div>
                    </div>

                    <div class="mission-box">
                        <div class="box-title">
                            <i class="fas fa-bullseye"></i>
                            <span>Our Mission</span>
                        </div>
                        <div class="box-content">
                            <strong style="display:block; margin-bottom:12px; color:var(--text-dark);">Impact before everything else</strong>
                            Our mission is to build a responsible and research driven ecosystem that supports students in real and practical ways. We aim to:
                            <ul style="padding-left: 20px; line-height: 1.9; margin-top: 12px;">
                                <li>Help students recognise and understand their emotional state early</li>
                                <li>Reduce anxiety and overwhelm through structured tools and guided support</li>
                                <li>Provide access to qualified counsellors for meaningful human conversations</li>
                                <li>Enable universities to build ethical and preventive wellbeing systems</li>
                                <li>Protect student privacy, dignity, and choice at every step</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Our Approach -->
                <div class="section-block">
                    <div class="section-title">
                        <i class="fas fa-hands-helping"></i>
                        <span>Intelligent support guided by human understanding</span>
                    </div>
                    <div class="content-text">
                        WellMindly brings together technology and human care in a thoughtful way. Our AI enabled system helps identify patterns, reduce overwhelm, and guide students toward the right kind of support — making the first step easier and less intimidating.
                    </div>
                    <div class="content-text">
                        At the same time, real human counsellors are always part of the ecosystem. Students can choose to speak to a qualified counsellor for support across academic stress, relationships, uncertainty, emotional struggles, or simply when they need to be heard.
                    </div>
                    <div class="approach-highlight">
                        <i class="fas fa-link"></i>
                        <p>Technology supports the journey. Human connection completes it.</p>
                    </div>
                </div>

                <!-- What Students Can Do + For Universities + For Counsellors -->
                <div class="section-block">
                    <div class="section-title">
                        <i class="fas fa-star"></i>
                        <span>What WellMindly Offers</span>
                    </div>
                    <div class="benefits-grid">

                        <!-- Students -->
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Simple steps for students</h4>
                                <p>Complete a quick emotional check in, use guided tools for anxiety and focus, reflect through structured prompts, and access personal dashboards to understand yourself better over time.</p>
                            </div>
                        </div>

                        <!-- Universities -->
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>For universities</h4>
                                <p>Research based assessment frameworks, early identification of emotional strain, aggregate insights that protect individual privacy, and preventive wellbeing strategies aligned with student realities.</p>
                            </div>
                        </div>

                        <!-- Counsellors -->
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>For counsellors</h4>
                                <p>We collaborate with qualified counsellors who understand the emotional and developmental needs of students — designed for meaningful engagement, not rushed interactions.</p>
                            </div>
                        </div>

                        <!-- Confidential -->
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>100% Confidential & Ethical</h4>
                                <p>Every experience is built on consent, privacy, ethical boundaries, and respect for the individual. We do not diagnose or provide psychiatric treatment.</p>
                            </div>
                        </div>

                        <!-- Personalized -->
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Personalized Support Plans</h4>
                                <p>We create customized pathways tailored to each student's unique needs, goals, and circumstances — focused on long-term wellness, not quick fixes.</p>
                            </div>
                        </div>

                        <!-- Online -->
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-laptop-house"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Accessible Anywhere</h4>
                                <p>Receive support from the comfort of your home or campus. Every step is designed to feel simple, safe, and manageable — wherever you are.</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Impact Statement -->
                <div class="impact-block">
                    <p>Not every student will say they are struggling.</p>
                    <p>Many continue showing up, performing, and coping on the outside while feeling overwhelmed on the inside. These are the moments that often go unnoticed until they become too heavy to carry.</p>
                    <p>WellMindly exists for these moments — to offer support earlier, bring clarity before confusion grows, and make sure no student feels like they have to figure everything out alone.</p>
                    <p class="impact-bold">Because emotional wellbeing is not optional. It is essential.</p>
                </div>

                <!-- Safety & Ethics -->
                <div class="section-block">
                    <div class="section-title">
                        <i class="fas fa-certificate"></i>
                        <span>Built with responsibility at the core</span>
                    </div>
                    <div class="content-text">
                        WellMindly is a non medical mental wellness platform. We do not diagnose or provide psychiatric treatment. We do not replace emergency services.
                    </div>
                    <div class="highlight-box">
                        <div class="content-text" style="color: var(--text-dark); font-weight: 500; margin-bottom: 0;">
                            We provide structured emotional support with clear pathways when additional care may be needed — always built on consent, privacy, ethical boundaries, and deep respect for every individual.
                        </div>
                    </div>
                </div>

                <!-- Final CTA -->
                <div class="cta-section">
                    <div class="cta-title">You do not need to have everything figured out</div>
                    <div class="cta-subtitle">
                        Just take the first step. WellMindly is here to guide and support you — with intelligence, care, and real human connection.
                    </div>
                    <div style="margin: 25px 0; font-size: 1.5rem; color: var(--accent-emerald); font-weight: 600;">
                        <span class="leaf-icon">🌿</span>
                        A healthy mind creates a better life
                        <span class="leaf-icon">🌿</span>
                    </div>
                    @auth
                        @if((auth()->user()->role == 'admin') || (auth()->user()->role == 'user') )
                            @if(auth()->user()->role == 'admin')
                                <a href="{{ url('adminarea') }}" class="cta-button">
                                    <i class="fas fa-check-circle"></i>
                                    Start your check in
                                </a>
                            @else
                                <a href="{{ url('customer') }}" class="cta-button">
                                    <i class="fas fa-check-circle"></i>
                                    Start your check in
                                </a>
                            @endif
                        @else
                        <a href="{{ url('university/dashboard') }}" class="cta-button">
                            <i class="fas fa-check-circle"></i>
                            Start your check in
                        </a>
                        @endif
                    @else
                    <a href="{{ route('login') }}" class="cta-button">
                        <i class="fas fa-check-circle"></i>
                        Start your check in
                    </a>
                    @endauth
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    document.addEventListener('DOMContentLoaded', function () {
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

        document.querySelectorAll('.section-block, .highlight-box, .mission-box, .vision-box, .benefit-item, .impact-block').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        const ctaSection = document.querySelector('.cta-section');
        if (ctaSection) {
            ctaSection.style.opacity = '0';
            setTimeout(() => {
                ctaSection.style.transition = 'opacity 0.8s ease';
                ctaSection.style.opacity = '1';
            }, 1000);
        }
    });
</script>

@endsection