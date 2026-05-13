@extends('ftemplate.newlayout')

@section('title') International Suicide Hotlines - {{ get_website_data('websitetitle','text')->data ?? 'Well Mindly' }} @endsection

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
        --accent-red: #ef4444;
        --accent-orange: #f97316;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        --gradient-crisis: linear-gradient(135deg, #dc2626 0%, #9333ea 100%);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --shadow-xl: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
    }

    body {
    background: linear-gradient(180deg, #eef6fb 0%, #fdfcff 100%) !important;
    min-height: 100vh;
    background-attachment: fixed;
    }

    /* Reset and Base */
    .hotlines-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
        box-sizing: border-box;
    }

    /* Hero Section */
    /* .hotlines-hero {
        min-height: 50vh;
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.9) 0%, rgba(147, 51, 234, 0.9) 100%),
                    url('https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
        padding: 120px 0 60px;
        overflow: hidden;
    } */

    /* .hotlines-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: white;
        clip-path: polygon(0 100%, 100% 0, 100% 100%);
    } */

.hotlines-hero {
    min-height: 50vh;
    background: linear-gradient(135deg, #c4e7ed 0%, #e7b8d2 100%);
    display: flex;
    align-items: center;
    position: relative;
    padding: 100px 0 60px;
    overflow: hidden;
}

/* .hotlines-hero::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: white;
    clip-path: polygon(0 100%, 100% 0, 100% 100%);
} */

    /* .hotlines-hero-content {
        position: relative;
        z-index: 2;
        color: white;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        width: 100%;
        padding: 0 20px;
        box-sizing: border-box;
    } */

        .hotlines-hero-content {
    position: relative;
    z-index: 2;
    color: #0f172a;
    text-align: center;
    max-width: 1150px;
    margin: 0 auto;
    width: 100%;
    padding: 40px 30px;
     background: rgba(255, 255, 255, 0.56); 
    border-radius: 30px;
    box-shadow: 0 30px 70px rgba(15, 23, 42, 0.08);
    border: 1px solid rgba(15, 23, 42, 0.08);
    backdrop-filter: blur(10px);
}

    .hotlines-hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        /* background: linear-gradient(to right, #ffffff, #fecaca); */
        -webkit-background-clip: text;
        /* -webkit-text-fill-color: transparent; */
        background-clip: text;
        text-align: center;
    }

    .hotlines-subtitle {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.95;
        max-width: 650px;
        margin: 0 auto 30px;
        text-align: center;
    }

    /* .emergency-badge {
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
    } */

        .emergency-badge {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(90deg, rgba(254, 226, 226, 0.96), rgba(254, 202, 202, 0.96));
    border: 1px solid rgba(248, 113, 113, 0.45);
    color: #991b1b;
    padding: 5px 28px;
    border-radius: 999px;
    margin-top: 20px;
    font-size: 0.95rem;
    font-weight: 600;
    text-align: center;
    justify-content: center;
    box-shadow: 0 12px 24px rgba(239, 68, 68, 0.12);
    max-width: fit-content;
}
.emergency-badge i {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(239, 68, 68, 0.12);
    color: #dc2626;
    border-radius: 50%;
    font-size: 0.9rem;
}
.emergency-badge span {
    color: #7f1d1d;
    line-height: 1.3;
}

.emergency-cards {
    display: flex;
    gap: 24px;
    flex-wrap: wrap;
    /* margin: 40px 0; */
    margin: 0px 0 50px 0px;
}

.emergency-card {
    flex: 1;
    min-width: 260px;
    display: flex;
    align-items: center;
    gap: 18px;
    padding: 24px 30px;
    border-radius: 28px;
    background: #d6ecec;
    box-shadow: 0 4px 10px rgba(0,0,0,0.03);
}

.emergency-card .icon {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2d6f6d;
    font-size: 22px;
}

.emergency-card .label {
    display: block;
    font-size: 13px;
    letter-spacing: 1.5px;
    font-weight: 700;
    color: #5d7777;
    margin-bottom: 6px;
}

.emergency-card h2 {
    margin: 0;
    font-size: 42px;
    line-height: 1;
    color: #1d4f4f;
    font-weight: 700;
}

/* Different card colors */
.emergency-card.uk {
    background: #eadff0;
}

.emergency-card.intl {
    background: #dceaea;
}

/* Responsive */
@media (max-width: 768px) {
    .emergency-cards {
        flex-direction: column;
    }
}

    .emergency-badge i {
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }

    /* Main Content */
    .hotlines-content {
        padding: 80px 0;
        background: white;
        width: 100%;
        box-sizing: border-box;
    }

    .hotlines-main-wrapper {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    @media (min-width: 992px) {
        .hotlines-main-wrapper {
            grid-template-columns: 280px 1fr;
        }
    }

    /* Notice Box */
    .notice-box {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 40px;
        border-left: 5px solid var(--accent-orange);
        box-shadow: var(--shadow-lg);
        width: 100%;
        box-sizing: border-box;
    }
	
	    .note-box {
        background: linear-gradient(135deg, #d11a35, #e71d2a);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 40px;
        border-left: 5px solid var(--accent-orange);
        box-shadow: var(--shadow-lg);
        width: 100%;
        box-sizing: border-box;
    }

    .notice-box-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }
	
	    .note-box-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }
	
	    .note-box h3 {
        color: khaki;
        font-size: 1.2rem;
        margin: 0;
    }

    .note-box p {
        color: #ffffff;
        line-height: 1.6;
        margin: 0;
    }

    .notice-icon {
        width: 45px;
        height: 45px;
        background: var(--accent-orange);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .notice-box h3 {
        color: #92400e;
        font-size: 1.2rem;
        margin: 0;
    }

    .notice-box p {
        color: #78350f;
        line-height: 1.6;
        margin: 0;
    }

    .notice-box a {
        color: #92400e;
        font-weight: 600;
        text-decoration: underline;
    }

    /* Alphabet Sidebar */
    .alphabet-sidebar {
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
        .alphabet-sidebar {
            position: relative;
            top: auto;
            max-height: none;
            margin-bottom: 40px;
        }
    }

    .alphabet-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        width: 100%;
    }

    .alphabet-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
    }

    .alphabet-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 40px;
        background: var(--light-bg);
        color: var(--text-dark);
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        border: 1px solid var(--border-light);
    }

    .alphabet-link:hover {
        background: var(--gradient-crisis);
        color: white;
        transform: scale(1.05);
        text-decoration: none;
    }

    .alphabet-link.active {
        background: var(--gradient-crisis);
        color: white;
    }

    /* Search Box */
    .search-box {
        margin-bottom: 20px;
        position: relative;
    }

    .search-box input {
        width: 100%;
        padding: 12px 15px 12px 45px;
        border: 2px solid var(--border-light);
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-sizing: border-box;
    }

    .search-box input:focus {
        outline: none;
        border-color: var(--accent-purple);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    .search-box i {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }

    /* Quick Stats */
    .quick-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid var(--border-light);
    }

    .stat-item {
        text-align: center;
        padding: 15px 10px;
        background: var(--light-bg);
        border-radius: 10px;
    }

    .stat-number {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--accent-purple);
        display: block;
    }

    .stat-label {
        font-size: 0.8rem;
        color: var(--text-light);
    }

    /* Letter Section */
    .letter-section {
        margin-bottom: 40px;
        scroll-margin-top: 100px;
    }

    .letter-heading {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background: var(--gradient-crisis);
        color: white;
        padding: 10px 25px;
        border-radius: 50px;
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 25px;
        box-shadow: var(--shadow-lg);
    }

    .letter-heading i {
        font-size: 1rem;
    }

    /* Country Card */
    .country-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: var(--shadow-lg);
        border: 1px solid var(--border-light);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .country-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    .country-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-crisis);
    }

    .country-header {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 18px;
    }

    .flag-container {
        width: 50px;
        height: 36px;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        flex-shrink: 0;
        background: var(--light-bg);
    }

    .country-info-header {
        flex: 1;
        min-width: 0;
    }

    .country-name {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0 0 4px 0;
        line-height: 1.3;
    }

    .org-name {
        font-size: 0.9rem;
        color: var(--text-light);
        font-weight: 400;
    }

    /* Hotline Items */
    .hotline-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .hotline-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px;
        background: var(--light-bg);
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .hotline-item:hover {
        background: #f1f5f9;
    }

    .hotline-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .hotline-icon.crisis {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
    }

    .hotline-icon.text {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
    }

    .hotline-icon.chat {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .hotline-icon.phone {
        background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    }

    .hotline-details {
        flex: 1;
        min-width: 0;
    }

    .hotline-number {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .hotline-label {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .hotline-label.crisis {
        background: #fef2f2;
        color: #dc2626;
    }

    .hotline-label.text {
        background: #eff6ff;
        color: #2563eb;
    }

    .hotline-label.chat {
        background: #ecfdf5;
        color: #059669;
    }

    .hotline-label.free {
        background: #f0fdf4;
        color: #16a34a;
    }

    .hotline-desc {
        font-size: 0.9rem;
        color: var(--text-light);
        margin-bottom: 3px;
    }

    .hotline-hours {
        font-size: 0.85rem;
        color: var(--accent-emerald);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .hotline-hours i {
        font-size: 0.75rem;
    }

    /* Featured Country (US, UK, etc.) */
    .country-card.featured {
        background: linear-gradient(135deg, #faf5ff, #f3e8ff);
        border-color: #ddd6fe;
    }

    .country-card.featured::before {
        background: linear-gradient(90deg, var(--accent-purple), var(--accent-pink));
    }

    /* Emergency CTA */
    .emergency-cta {
        background: linear-gradient(135deg, #dc2626, #9333ea);
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
        color: white;
        margin: 50px 0;
        position: relative;
        overflow: hidden;
    }

    .emergency-cta::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }

    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .emergency-cta-content {
        position: relative;
        z-index: 2;
    }

    .emergency-cta h3 {
        font-size: 1.8rem;
        margin-bottom: 15px;
    }

    .emergency-cta p {
        font-size: 1.1rem;
        opacity: 0.95;
        max-width: 500px;
        margin: 0 auto 25px;
        line-height: 1.6;
    }

    .emergency-numbers {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .emergency-number-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    /* Resources Section */
    .resources-section {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-radius: 20px;
        padding: 40px;
        margin: 50px 0;
    }

    .resources-section h3 {
        font-size: 1.5rem;
        color: var(--text-dark);
        margin-bottom: 25px;
        text-align: center;
    }

    .resources-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .resource-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        box-shadow: var(--shadow-lg);
        transition: all 0.3s ease;
    }

    .resource-card:hover {
        transform: translateY(-5px);
    }

    .resource-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-primary);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        margin: 0 auto 15px;
    }

    .resource-card h4 {
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .resource-card p {
        color: var(--text-light);
        font-size: 0.9rem;
        line-height: 1.5;
        margin: 0;
    }

    /* Footer Note */
    .footer-note {
        text-align: center;
        margin-top: 50px;
        padding: 30px;
        background: var(--light-bg);
        border-radius: 15px;
        border: 1px solid var(--border-light);
    }

    .footer-note-icon {
        font-size: 2.5rem;
        margin-bottom: 15px;
        color: var(--accent-emerald);
    }

    .footer-note p {
        color: var(--text-dark);
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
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

    .country-card,
    .resource-card,
    .notice-box,
    .emergency-cta {
        animation: fadeInUp 0.6s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hotlines-hero {
            padding: 80px 0 60px;
            min-height: 40vh;
        }
        
        .hotlines-hero-content h1 {
            font-size: 2.2rem;
        }
        
        .hotlines-subtitle {
            font-size: 1rem;
        }
        
        .country-card {
            padding: 20px;
        }
        
        .country-header {
            flex-direction: row;
        }
        
        .hotline-item {
            flex-direction: column;
            text-align: center;
        }
        
        .hotline-icon {
            margin: 0 auto;
        }
        
        .hotline-hours {
            justify-content: center;
        }
        
        .alphabet-grid {
            grid-template-columns: repeat(6, 1fr);
        }
        
        .emergency-numbers {
            flex-direction: column;
            align-items: center;
        }
    }

    @media (max-width: 480px) {
        .hotlines-hero-content h1 {
            font-size: 1.8rem;
        }
        
        .alphabet-grid {
            grid-template-columns: repeat(5, 1fr);
        }
        
        .letter-heading {
            font-size: 1.1rem;
            padding: 8px 20px;
        }
        
        .country-name {
            font-size: 1.1rem;
        }
    }

    /* Scroll behavior */
    [id] {
        scroll-margin-top: 100px;
    }
	
	
.custom-btn {
    background-color: #13b9dd;
    color: white;
    padding: 8px 20px;
    border: none;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
</style>


<style>
.wm-float-pill {
    position: fixed;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 99999;
    animation: wm-slideUp 0.5s ease 1.5s both;
}
@keyframes wm-slideUp {
    from { opacity: 0; transform: translateX(-50%) translateY(30px); }
    to   { opacity: 1; transform: translateX(-50%) translateY(0); }
}
.wm-float-inner {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    background: linear-gradient(135deg, #1e1b4b, #312e81);
    border: 1px solid rgba(255,255,255,0.15);
    border-radius: 999px;
    padding: 0.6rem 1.1rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.4), 0 0 0 1px rgba(255,255,255,0.05);
    flex-wrap: wrap;
    justify-content: center;
    max-width: 90vw;
}
.wm-float-pulse {
    width: 10px;
    height: 10px;
    background: #ef4444;
    border-radius: 50%;
    flex-shrink: 0;
    animation: wm-pulse 1.5s infinite;
}
@keyframes wm-pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(239,68,68,0.6); }
    50%      { box-shadow: 0 0 0 6px rgba(239,68,68,0); }
}
.wm-float-text {
    font-size: 0.75rem;
    font-weight: 700;
    color: rgba(255,255,255,0.8);
    white-space: nowrap;
}
.wm-float-numbers { display: flex; gap: 0.4rem; flex-wrap: wrap; }
.wm-float-num {
    font-size: 0.78rem;
    font-weight: 700;
    padding: 0.3rem 0.75rem;
    border-radius: 999px;
    text-decoration: none;
    transition: all 0.2s;
    white-space: nowrap;
}
.wm-fn-red    { background: #dc2626; color: #fff; }
.wm-fn-blue   { background: #2563eb; color: #fff; }
.wm-fn-orange { background: #ea580c; color: #fff; }
.wm-float-num:hover { opacity: 0.85; transform: scale(1.05); color: #fff; }
.wm-float-close {
    background: rgba(255,255,255,0.12);
    border: none;
    color: rgba(255,255,255,0.6);
    font-size: 1rem;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    line-height: 1;
    flex-shrink: 0;
}
.wm-float-close:hover { background: rgba(255,255,255,0.22); color: #fff; }
@media (max-width: 480px) {
    .wm-float-text { display: none; }
    .wm-float-pill { bottom: 12px; width: max-content; }
    
}
</style>


<style>
.wm-breathe-card {
    background: linear-gradient(135deg, #ecfdf5, #d1fae5);
    border: 1px solid #6ee7b7;
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    margin-bottom: 2rem;
    box-shadow: 0 4px 16px rgba(16,185,129,0.12);
}
.wm-breathe-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    flex-wrap: wrap;
}
.wm-breathe-icon { font-size: 1.75rem; flex-shrink: 0; }
.wm-breathe-title {
    font-size: 0.95rem;
    font-weight: 700;
    color: #064e3b;
    margin: 0 0 0.15rem;
}
.wm-breathe-sub {
    font-size: 0.8rem;
    color: #047857;
   /* margin: 0; */
   margin-bottom: 5px;
}
.wm-breathe-toggle {
    margin-left: auto;
    padding: 0.5rem 1.25rem;
    background: linear-gradient(135deg, #059669, #047857);
    color: #fff;
    font-size: 0.85rem;
    font-weight: 600;
    border: none;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.2s;
    white-space: nowrap;
    flex-shrink: 0;
}
.wm-breathe-toggle:hover { transform: scale(1.05); }
 
.wm-breathe-body {
    margin-top: 1.25rem;
    text-align: center;
}
.wm-breathe-circle-wrap {
    position: relative;
    width: 120px;
    height: 120px;
    margin: 0 auto 2rem;
}
.wm-breathe-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: linear-gradient(135deg, #34d399, #10b981);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.85rem;
    font-weight: 700;
    color: #fff;
    position: relative;
    z-index: 2;
    transition: transform 4s ease-in-out;
    box-shadow: 0 0 0 0 rgba(52,211,153,0.5);
}
.wm-breathe-ring {
    position: absolute;
    inset: -8px;
    border-radius: 50%;
    border: 3px solid rgba(52,211,153,0.4);
    z-index: 1;
    transition: transform 4s ease-in-out;
}
.wm-breathe-instruction {
    font-size: 0.88rem;
    color: #065f46;
    font-weight: 500;
    margin-bottom: 1rem;
}
.wm-breathe-progress {
    height: 4px;
    background: rgba(0,0,0,0.1);
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 0.75rem;
}
.wm-breathe-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #10b981, #059669);
    border-radius: 999px;
    transition: width 0.5s linear;
}
.wm-breathe-tip {
    font-size: 0.78rem;
    color: #047857;
    font-style: italic;
    margin: 0;
}
</style>


<style>
.wm-connect-banner {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #0c4a6e 100%);
    border-radius: 20px;
    padding: 2.5rem;
    margin: 2.5rem 0;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.wm-connect-glow {
    position: absolute;
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, rgba(20,184,166,0.2) 0%, transparent 70%);
    top: -100px; right: -100px;
    animation: wm-glow-spin 12s linear infinite;
    pointer-events: none;
}
@keyframes wm-glow-spin {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}
.wm-connect-content {
    position: relative;
    z-index: 2;
    display: flex;
    gap: 2rem;
    align-items: center;
    flex-wrap: wrap;
}
.wm-connect-left { flex: 1; min-width: 260px; }
.wm-connect-right {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    flex-shrink: 0;
    min-width: 200px;
}
.wm-connect-badge {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #5eead4;
    background: rgba(20,184,166,0.15);
    border: 1px solid rgba(20,184,166,0.3);
    padding: 0.3rem 0.85rem;
    border-radius: 999px;
    margin-bottom: 0.75rem;
}
.wm-connect-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 0.6rem;
    line-height: 1.4;
}
.wm-connect-sub {
    font-size: 0.88rem;
    color: rgba(255,255,255,0.7);
    line-height: 1.6;
    margin: 0 0 1rem;
}
.wm-connect-chips { display: flex; gap: 0.5rem; flex-wrap: wrap; }
.wm-chip {
    font-size: 0.72rem;
    font-weight: 600;
    color: #99f6e4;
    background: rgba(20,184,166,0.12);
    border: 1px solid rgba(20,184,166,0.25);
    padding: 0.25rem 0.65rem;
    border-radius: 999px;
}
.wm-connect-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0.85rem 2rem;
    background: linear-gradient(135deg, #14b8a6, #0d9488);
    color: #fff;
    font-size: 0.95rem;
    font-weight: 700;
    border-radius: 12px;
    text-decoration: none;
    transition: all 0.25s;
    box-shadow: 0 8px 24px rgba(20,184,166,0.35);
    width: 100%;
    text-align: center;
}
.wm-connect-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 32px rgba(20,184,166,0.5); color:#fff; }
.wm-connect-btn-sec {
    font-size: 0.82rem;
    color: rgba(255,255,255,0.55);
    text-decoration: none;
    text-align: center;
    transition: color 0.2s;
}
.wm-connect-btn-sec:hover { color: rgba(255,255,255,0.9); }
.wm-connect-disclaimer {
    font-size: 0.68rem;
    color: rgba(255,255,255,0.35);
    text-align: center;
    line-height: 1.5;
    margin: 0;
    max-width: 220px;
}
</style>
 
 
<style>
.wm-share-row {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    margin-top: 1rem;
    flex-wrap: wrap;
    position: relative;
}

/* =========================
   MAIN BUTTON (UPGRADED)
========================= */
.wm-share-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;

    padding: 0.65rem 1.5rem;

    background: linear-gradient(135deg, #13b9dd, #035c59);
    border: 1px solid rgba(255,255,255,0.25);

    border-radius: 999px;

    color: #fff;
    font-size: 0.85rem;
    font-weight: 700;

    cursor: pointer;
    position: relative;
    overflow: hidden;

    transition: all 0.3s ease;

    box-shadow: 0 6px 20px rgba(19,185,221,0.25);
}

/* hover effect */
.wm-share-btn:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 10px 28px rgba(19,185,221,0.4);
}

/* =========================
   SHINE EFFECT (CLEAN)
========================= */
.wm-share-btn::before {
    content: "";
    position: absolute;
    top: 0;
    left: -80%;
    width: 50%;
    height: 100%;
    background: rgba(255,255,255,0.25);
    transform: skewX(-25deg);
    animation: wm-shine 3.5s infinite;
}

@keyframes wm-shine {
    0% { left: -80%; }
    100% { left: 130%; }
}

/* =========================
   ICON + TEXT GLOW
========================= */
.wm-share-btn svg {
    width: 16px;
    height: 16px;
    filter: drop-shadow(0 0 6px rgba(255,255,255,0.6));
    transition: 0.3s;
}

.wm-share-btn:hover svg {
    filter: drop-shadow(0 0 12px rgba(255,255,255,0.9));
}

/* =========================
   SUBTLE FLOAT EFFECT
========================= */
.wm-share-btn {
    animation: wm-float 3s ease-in-out infinite;
}

@keyframes wm-float {
    0%,100% { transform: translateY(0); }
    50% { transform: translateY(-2px); }
}

/* =========================
   SUCCESS MESSAGE
========================= */
.wm-share-confirm {
    font-size: 0.82rem;
    color: #86efac;
    font-weight: 600;
    display: none;
    animation: wm-fadeIn 0.3s ease;
}

@keyframes wm-fadeIn {
    from { opacity: 0; transform: translateY(4px); }
    to   { opacity: 1; transform: translateY(0); }
}

/* =========================
   CLICK PRESS EFFECT
========================= */
.wm-share-btn:active {
    transform: scale(0.96);
}
</style>
 
 
@endsection

@section('main')
<!-- Hero Section -->
<section class="hotlines-hero">
    <div class="hotlines-container">
        <div class="hotlines-hero-content">
             <!--<i class="fas fa-heart"></i> --> 
             <img src="{{ asset('public/assets/wellmindly/icons/emer.png')}}" style="margin: 2px auto;">
             <h1 style="color:#caabd5;">International Suicide</h1> <h1 style="color:#69c5ca;"> Hotlines</h1> 
            <p class="hotlines-subtitle">If you or someone you know is in crisis, please reach out. Help is available 24/7. You are not alone, and your life matters.</p>
            <div class="emergency-badge">
                <i class="fas fa-exclamation-triangle"></i>
                <span>In immediate danger? Call your local emergency number: 911 • 999 • 112</span>
            </div>
			
			
<div class="wm-share-row">
    <button class="wm-share-btn" onclick="wmSharePage()">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
        </svg>
        Share with someone who might need this
    </button>
    <span class="wm-share-confirm" id="wmShareConfirm">✓ Link copied!</span>
</div>
 
        </div>
    </div>
</section>

	<div id="floatingEmergency" class="wm-float-pill">
    <div class="wm-float-inner">
        <span class="wm-float-pulse"></span>
        <span class="wm-float-text">Crisis? Call now →</span>
        <div class="wm-float-numbers">
            <a href="tel:988" class="wm-float-num wm-fn-red">🇺🇸 988</a>
            <a href="tel:116123" class="wm-float-num wm-fn-blue">🇬🇧 116 123</a>
            <a href="tel:9152987821" class="wm-float-num wm-fn-orange">🇮🇳 iCall</a>
        </div>
        <button class="wm-float-close" onclick="this.parentElement.parentElement.style.display='none'" title="Close">×</button>
    </div>
</div>

<!-- Main Content -->
<section class="hotlines-content">
    <div class="hotlines-container">
        <!-- Emergency CTA -->
        <!-- <div class="emergency-cta">
            <div class="emergency-cta-content">
                <h3><i class="fas fa-phone-alt"></i> Need Help Right Now?</h3>
                <p>If you're in immediate danger or having thoughts of suicide, please call emergency services or a crisis line immediately.</p>
                <div class="emergency-numbers">
                    <div class="emergency-number-badge">
                        <i class="fas fa-flag-usa"></i> USA: 988
                    </div>
                    <div class="emergency-number-badge">
                        <i class="fas fa-globe-europe"></i> UK: 116 123
                    </div>
                    <div class="emergency-number-badge">
                        <i class="fas fa-globe"></i> International: 112
                    </div>
                </div> 
            </div>
        </div> -->

        <div class="emergency-cards">
    <div class="emergency-card usa">
        <div class="icon">
            <i class="fas fa-phone-alt"></i>
        </div>
        <div class="info">
            <span class="label">UNITED STATES</span>
            <h2>988</h2>
        </div>
    </div>

    <div class="emergency-card uk">
        <div class="icon">
            <i class="fas fa-phone-alt"></i>
        </div>
        <div class="info">
            <span class="label">UNITED KINGDOM</span>
            <h2>111 123</h2>
        </div>
    </div>

    <div class="emergency-card intl">
        <div class="icon">
            <i class="fas fa-globe"></i>
        </div>
        <div class="info">
            <span class="label">INTERNATIONAL</span>
            <h2>112</h2>
        </div>
    </div>
</div>
		
		
<div class="hotline-list">

    {{-- WellMindly counsellor prompt — India only --}}
    @auth
    @if(Auth::user()->userDetail?->is_student == 1)
    <div style="margin-bottom:2rem; padding:0.85rem 1rem; background:linear-gradient(135deg,#f0fdfa,#e0f2fe); border:1px solid #a7f3d0; border-radius:0.625rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;">
        <div>
            <div style="font-size:0.82rem;font-weight:700;color:#134e4a;">Prefer to speak with a counsellor?</div>
            <div style="font-size:0.75rem;color:#0d9488;">WellMindly connects you with qualified support.</div>
        </div>
        <a href="{{ route('emergency-helplines') ?? '#' }}"
           style="padding:0.4rem 1rem;background:#14b8a6;color:#fff;font-size:0.78rem;font-weight:700;border-radius:999px;text-decoration:none;white-space:nowrap;">
           Connect →
        </a>
    </div>
    @endif
    @endauth
</div>

			<!-- important note -->
			                <div class="note-box">
                    <div class="notice-box-header">
                        <div class="notice-icon">
                           <i class="fas fa-file-alt"></i>
                        </div>
                        <h3>Important Note</h3>
                    </div>
                    <p>The services listed on this page are third-party helplines or emergency resources. Availability, eligibility, and response models may differ by country and provider. WellMindly provides these links and numbers to support fast access to help, but does not operate these services. </p>
                </div>
 

        <div class="hotlines-main-wrapper">
            <!-- Alphabet Sidebar -->
            <aside class="alphabet-sidebar">
                <h3 class="alphabet-title"><i class="fas fa-globe-americas"></i> Jump to Country</h3>
                
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="countrySearch" placeholder="Search country...">
                </div>
                
                <div class="alphabet-grid">
                    <a href="#A" class="alphabet-link">A</a>
                    <a href="#B" class="alphabet-link">B</a>
                    <a href="#C" class="alphabet-link">C</a>
                    <a href="#D" class="alphabet-link">D</a>
                    <a href="#E" class="alphabet-link">E</a>
                    <a href="#F" class="alphabet-link">F</a>
                    <a href="#G" class="alphabet-link">G</a>
                    <a href="#H" class="alphabet-link">H</a>
                    <a href="#I" class="alphabet-link">I</a>
                    <a href="#J" class="alphabet-link">J</a>
                    <a href="#K" class="alphabet-link">K</a>
                    <a href="#L" class="alphabet-link">L</a>
                    <a href="#M" class="alphabet-link">M</a>
                    <a href="#N" class="alphabet-link">N</a>
                    <a href="#O" class="alphabet-link">O</a>
                    <a href="#P" class="alphabet-link">P</a>
                    <a href="#R" class="alphabet-link">R</a>
                    <a href="#S" class="alphabet-link">S</a>
                    <a href="#T" class="alphabet-link">T</a>
                    <a href="#U" class="alphabet-link">U</a>
                    <a href="#V" class="alphabet-link">V</a>
                    <a href="#Z" class="alphabet-link">Z</a>
                </div>
                
                <div class="quick-stats">
                    <div class="stat-item">
                        <span class="stat-number">60+</span>
                        <span class="stat-label">Countries</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Available</span>
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="hotlines-content-section">
				
                <!-- Notice Box -->
                <div class="notice-box">
                    <div class="notice-box-header">
                        <div class="notice-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <h3>Important Information</h3>
                    </div>
                    <p>This list is maintained for informational purposes. Phone numbers and availability may change. If a number doesn't connect, please search for your country's current crisis line or visit <a href="https://www.iasp.info/resources/Crisis_Centres/" target="_blank">IASP</a> (International Association for Suicide Prevention) for updated resources.</p>
                </div>
				
				<div class="wm-breathe-card">
    <div class="wm-breathe-header">
        <div class="wm-breathe-icon">🌬️</div>
        <div>
            <h4 class="wm-breathe-title">Feeling overwhelmed right now?</h4>
            <p class="wm-breathe-sub">Try this 30-second breathing exercise before reaching out.</p>
        </div>
        <button class="wm-breathe-toggle" id="wmBreathToggle" onclick="toggleBreathe()">
            Start
        </button>
    </div>
 
    <div class="wm-breathe-body" id="wmBreathBody" style="display:none;">
        <div class="wm-breathe-circle-wrap">
            <div class="wm-breathe-circle" id="wmBreathCircle">
                <span id="wmBreathLabel">Breathe In</span>
            </div>
            <div class="wm-breathe-ring" id="wmBreathRing"></div>
        </div>
        <p class="wm-breathe-instruction" id="wmBreathInstruction">
            Breathe in slowly through your nose...
        </p>
        <div class="wm-breathe-progress">
            <div class="wm-breathe-progress-fill" id="wmBreathProgress" style="width:0%"></div>
        </div>
        <p class="wm-breathe-tip">
            You don't have to be okay right now. This moment will pass. 💚
        </p>
    </div>
</div>

                <!-- Section A -->
                <div class="letter-section" id="A">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> A
                    </div>

                    <!-- United States (Featured) -->
                    <div class="country-card featured" data-country="united states usa america">
                        <div class="country-header">
                            <div class="flag-container">🇺🇸</div>
                            <div class="country-info-header">
                                <h3 class="country-name">United States</h3>
                                <span class="org-name">988 Suicide & Crisis Lifeline</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        988
                                        <span class="hotline-label crisis">Crisis</span>
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-desc">Call or text 988 for immediate support</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon text">
                                    <i class="fas fa-comment-dots"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        Text HOME to 741741
                                        <span class="hotline-label text">Text</span>
                                    </div>
                                    <div class="hotline-desc">Crisis Text Line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon chat">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        988lifeline.org/chat
                                        <span class="hotline-label chat">Chat</span>
                                    </div>
                                    <div class="hotline-desc">Online chat available</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Afghanistan -->
                    <div class="country-card" data-country="afghanistan">
                        <div class="country-header">
                            <div class="flag-container">🇦🇫</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Afghanistan</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">+93 (0) 202 210 082</div>
                                    <div class="hotline-desc">Emergency mental health line</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Albania -->
                    <div class="country-card" data-country="albania">
                        <div class="country-header">
                            <div class="flag-container">🇦🇱</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Albania</h3>
                                <span class="org-name">Befrienders Albania</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">116 123</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Argentina -->
                    <div class="country-card" data-country="argentina">
                        <div class="country-header">
                            <div class="flag-container">🇦🇷</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Argentina</h3>
                                <span class="org-name">Centro de Asistencia al Suicida</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        135
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-desc">Free, confidential</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> 24 hours, 7 days</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Armenia -->
                    <div class="country-card" data-country="armenia">
                        <div class="country-header">
                            <div class="flag-container">🇦🇲</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Armenia</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">+374 10 538 194</div>
                                    <div class="hotline-desc">Psychological crisis support</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Australia -->
                    <div class="country-card featured" data-country="australia">
                        <div class="country-header">
                            <div class="flag-container">🇦🇺</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Australia</h3>
                                <span class="org-name">Lifeline Australia</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        13 11 14
                                        <span class="hotline-label crisis">Crisis</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon text">
                                    <i class="fas fa-comment-dots"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        Text 0477 13 11 14
                                        <span class="hotline-label text">Text</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> 6pm–midnight AEDT</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1300 22 4636</div>
                                    <div class="hotline-desc">Beyond Blue</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Austria -->
                    <div class="country-card" data-country="austria">
                        <div class="country-header">
                            <div class="flag-container">🇦🇹</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Austria</h3>
                                <span class="org-name">Telefonseelsorge</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        142
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-desc">Free, confidential</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Azerbaijan -->
                    <div class="country-card" data-country="azerbaijan">
                        <div class="country-header">
                            <div class="flag-container">🇦🇿</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Azerbaijan</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">+994 12 554 61 71</div>
                                    <div class="hotline-desc">Mental health crisis line</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section B -->
                <div class="letter-section" id="B">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> B
                    </div>

                    <!-- Bahrain -->
                    <div class="country-card" data-country="bahrain">
                        <div class="country-header">
                            <div class="flag-container">🇧🇭</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Bahrain</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">+973 17 244 44</div>
                                    <div class="hotline-desc">Mental health helpline</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Belgium -->
                    <div class="country-card" data-country="belgium">
                        <div class="country-header">
                            <div class="flag-container">🇧🇪</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Belgium</h3>
                                <span class="org-name">Centre de Prévention du Suicide</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        0800 32 123
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1813</div>
                                    <div class="hotline-desc">Zelfmoordlijn (Dutch)</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bosnia and Herzegovina -->
                    <div class="country-card" data-country="bosnia herzegovina">
                        <div class="country-header">
                            <div class="flag-container">🇧🇦</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Bosnia and Herzegovina</h3>
                                <span class="org-name">Plavi Telefon</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">080 05 03 05</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Mon–Fri, 8am–8pm</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Brazil -->
                    <div class="country-card featured" data-country="brazil brasil">
                        <div class="country-header">
                            <div class="flag-container">🇧🇷</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Brazil</h3>
                                <span class="org-name">CVV – Centro de Valorização da Vida</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        188
                                        <span class="hotline-label crisis">Crisis</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon chat">
                                    <i class="fas fa-comments"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        cvv.org.br
                                        <span class="hotline-label chat">Chat</span>
                                    </div>
                                    <div class="hotline-desc">Online chat available</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bulgaria -->
                    <div class="country-card" data-country="bulgaria">
                        <div class="country-header">
                            <div class="flag-container">🇧🇬</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Bulgaria</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        0800 18 448
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-desc">BG Crisis Line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section C -->
                <div class="letter-section" id="C">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> C
                    </div>

                    <!-- Canada -->
                    <div class="country-card featured" data-country="canada">
                        <div class="country-header">
                            <div class="flag-container">🇨🇦</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Canada</h3>
                                <span class="org-name">Talk Suicide Canada</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        988
                                        <span class="hotline-label crisis">Crisis</span>
                                    </div>
                                    <div class="hotline-desc">Call or text</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1-833-456-4566</div>
                                    <div class="hotline-desc">Toll-free</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chile -->
                    <div class="country-card" data-country="chile">
                        <div class="country-header">
                            <div class="flag-container">🇨🇱</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Chile</h3>
                                <span class="org-name">ACHS / Saludable Mente</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">600 360 7777</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- China -->
                    <div class="country-card" data-country="china">
                        <div class="country-header">
                            <div class="flag-container">🇨🇳</div>
                            <div class="country-info-header">
                                <h3 class="country-name">China</h3>
                                <span class="org-name">Beijing Crisis Research & Intervention Centre</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">010-82951332</div>
                                    <div class="hotline-desc">Beijing</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">400-161-9995</div>
                                    <div class="hotline-desc">National mental health hotline</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Colombia -->
                    <div class="country-card" data-country="colombia">
                        <div class="country-header">
                            <div class="flag-container">🇨🇴</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Colombia</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">106</div>
                                    <div class="hotline-desc">Emergency mental health</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Croatia -->
                    <div class="country-card" data-country="croatia">
                        <div class="country-header">
                            <div class="flag-container">🇭🇷</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Croatia</h3>
                                <span class="org-name">Befrienders Croatia</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">116 123</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">01 4833 888</div>
                                    <div class="hotline-desc">Crisis line Zagreb</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Czech Republic -->
                    <div class="country-card" data-country="czech republic czechia">
                        <div class="country-header">
                            <div class="flag-container">🇨🇿</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Czech Republic</h3>
                                <span class="org-name">Linka bezpečí</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        116 123
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section D -->
                <div class="letter-section" id="D">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> D
                    </div>

                    <!-- Denmark -->
                    <div class="country-card" data-country="denmark">
                        <div class="country-header">
                            <div class="flag-container">🇩🇰</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Denmark</h3>
                                <span class="org-name">Livslinien</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">70 201 201</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Daily, 11am–5am</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section E -->
                <div class="letter-section" id="E">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> E
                    </div>

                    <!-- Egypt -->
                    <div class="country-card" data-country="egypt">
                        <div class="country-header">
                            <div class="flag-container">🇪🇬</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Egypt</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">08008880700</div>
                                    <div class="hotline-desc">Egyptian mental health line</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Estonia -->
                    <div class="country-card" data-country="estonia">
                        <div class="country-header">
                            <div class="flag-container">🇪🇪</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Estonia</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">116 123</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section F -->
                <div class="letter-section" id="F">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> F
                    </div>

                    <!-- Finland -->
                    <div class="country-card" data-country="finland">
                        <div class="country-header">
                            <div class="flag-container">🇫🇮</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Finland</h3>
                                <span class="org-name">Mieli Suomen mielenterveys</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">09 2525 0111</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- France -->
                    <div class="country-card featured" data-country="france">
                        <div class="country-header">
                            <div class="flag-container">🇫🇷</div>
                            <div class="country-info-header">
                                <h3 class="country-name">France</h3>
                                <span class="org-name">Numéro National de Prévention du Suicide</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        3114
                                        <span class="hotline-label crisis">Crisis</span>
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section G -->
                <div class="letter-section" id="G">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> G
                    </div>

                    <!-- Germany -->
                    <div class="country-card featured" data-country="germany deutschland">
                        <div class="country-header">
                            <div class="flag-container">🇩🇪</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Germany</h3>
                                <span class="org-name">Telefonseelsorge</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        0800 111 0 111
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        0800 111 0 222
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Greece -->
                    <div class="country-card" data-country="greece">
                        <div class="country-header">
                            <div class="flag-container">🇬🇷</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Greece</h3>
                                <span class="org-name">KLIMAKA</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1018</div>
                                    <div class="hotline-desc">Suicide prevention line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">10306</div>
                                    <div class="hotline-desc">Mental health helpline</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section H -->
                <div class="letter-section" id="H">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> H
                    </div>

                    <!-- Hong Kong -->
                    <div class="country-card" data-country="hong kong">
                        <div class="country-header">
                            <div class="flag-container">🇭🇰</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Hong Kong</h3>
                                <span class="org-name">Samaritans</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">2382 0000</div>
                                    <div class="hotline-desc">Multilingual (Cantonese, English, Mandarin)</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hungary -->
                    <div class="country-card" data-country="hungary">
                        <div class="country-header">
                            <div class="flag-container">🇭🇺</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Hungary</h3>
                                <span class="org-name">Lelkisegély-vonal</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        116 123
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">06 80 820 111</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section I -->
                <div class="letter-section" id="I">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> I
                    </div>

                    <!-- India -->
                    <div class="country-card featured" data-country="india">
                        <div class="country-header">
                            <div class="flag-container">🇮🇳</div>
                            <div class="country-info-header">
                                <h3 class="country-name">India</h3>
                                <span class="org-name">iCall / Vandrevala Foundation</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        9152987821
                                        <span class="hotline-label crisis">Crisis</span>
                                    </div>
                                    <div class="hotline-desc">iCall</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Mon–Sat, 8am–10pm</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1860-2662-345</div>
                                    <div class="hotline-desc">Vandrevala Foundation</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">044-24640050</div>
                                    <div class="hotline-desc">Snehi (Tamil Nadu)</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Indonesia -->
                    <div class="country-card" data-country="indonesia">
                        <div class="country-header">
                            <div class="flag-container">🇮🇩</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Indonesia</h3>
                                <span class="org-name">Into The Light</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">119 ext 8</div>
                                    <div class="hotline-desc">National crisis line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ireland -->
                    <div class="country-card" data-country="ireland">
                        <div class="country-header">
                            <div class="flag-container">🇮🇪</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Ireland</h3>
                                <span class="org-name">Samaritans Ireland</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        116 123
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1800 247 247</div>
                                    <div class="hotline-desc">Console Crisis Line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Israel -->
                    <div class="country-card" data-country="israel">
                        <div class="country-header">
                            <div class="flag-container">🇮🇱</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Israel</h3>
                                <span class="org-name">ERAN</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        1201
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-desc">Multilingual</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Italy -->
                    <div class="country-card" data-country="italy italia">
                        <div class="country-header">
                            <div class="flag-container">🇮🇹</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Italy</h3>
                                <span class="org-name">Telefono Amico / Telefono Azzurro</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">02 2327 2327</div>
                                    <div class="hotline-desc">Telefono Amico</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">19696</div>
                                    <div class="hotline-desc">Telefono Azzurro (youth)</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section J -->
                <div class="letter-section" id="J">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> J
                    </div>

                    <!-- Japan -->
                    <div class="country-card featured" data-country="japan">
                        <div class="country-header">
                            <div class="flag-container">🇯🇵</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Japan</h3>
                                <span class="org-name">Inochi no Denwa</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        0120-783-556
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">0120-279-338</div>
                                    <div class="hotline-desc">Befrienders Japan</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section K -->
                <div class="letter-section" id="K">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> K
                    </div>

                    <!-- Korea (South) -->
                    <div class="country-card" data-country="korea south korean">
                        <div class="country-header">
                            <div class="flag-container">🇰🇷</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Korea (South)</h3>
                                <span class="org-name">Korea Suicide Prevention Hotline</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1393</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1577-0199</div>
                                    <div class="hotline-desc">Hope Line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section L -->
                <div class="letter-section" id="L">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> L
                    </div>

                    <!-- Latvia -->
                    <div class="country-card" data-country="latvia">
                        <div class="country-header">
                            <div class="flag-container">🇱🇻</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Latvia</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        116 123
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lithuania -->
                    <div class="country-card" data-country="lithuania">
                        <div class="country-header">
                            <div class="flag-container">🇱🇹</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Lithuania</h3>
                                <span class="org-name">Jaunimo linija</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        8 800 28888
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Luxembourg -->
                    <div class="country-card" data-country="luxembourg">
                        <div class="country-header">
                            <div class="flag-container">🇱🇺</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Luxembourg</h3>
                                <span class="org-name">SOS Détresse</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">45 45 45</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section M -->
                <div class="letter-section" id="M">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> M
                    </div>

                    <!-- Malaysia -->
                    <div class="country-card" data-country="malaysia">
                        <div class="country-header">
                            <div class="flag-container">🇲🇾</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Malaysia</h3>
                                <span class="org-name">Befrienders KL</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">03-76272929</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">15999</div>
                                    <div class="hotline-desc">Mental health helpline</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mexico -->
                    <div class="country-card" data-country="mexico">
                        <div class="country-header">
                            <div class="flag-container">🇲🇽</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Mexico</h3>
                                <span class="org-name">SAPTEL</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">55 5259-8121</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section N -->
                <div class="letter-section" id="N">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> N
                    </div>

                    <!-- Netherlands -->
                    <div class="country-card featured" data-country="netherlands holland dutch">
                        <div class="country-header">
                            <div class="flag-container">🇳🇱</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Netherlands</h3>
                                <span class="org-name">113 Zelfmoordpreventie</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        113
                                        <span class="hotline-label crisis">Crisis</span>
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        0800-0113
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- New Zealand -->
                    <div class="country-card" data-country="new zealand">
                        <div class="country-header">
                            <div class="flag-container">🇳🇿</div>
                            <div class="country-info-header">
                                <h3 class="country-name">New Zealand</h3>
                                <span class="org-name">Lifeline NZ</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">0800 543 354</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1737</div>
                                    <div class="hotline-desc">Text or call</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Nigeria -->
                    <div class="country-card" data-country="nigeria">
                        <div class="country-header">
                            <div class="flag-container">🇳🇬</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Nigeria</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">08000737800</div>
                                    <div class="hotline-desc">Mental health helpline (FMOH)</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Norway -->
                    <div class="country-card" data-country="norway">
                        <div class="country-header">
                            <div class="flag-container">🇳🇴</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Norway</h3>
                                <span class="org-name">Mental Helse</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        116 123
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section P -->
                <div class="letter-section" id="P">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> P
                    </div>

                    <!-- Pakistan -->
                    <div class="country-card" data-country="pakistan">
                        <div class="country-header">
                            <div class="flag-container">🇵🇰</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Pakistan</h3>
                                <span class="org-name">Umang</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">0317-4288665</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Mon–Sat, 12pm–12am</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Philippines -->
                    <div class="country-card" data-country="philippines">
                        <div class="country-header">
                            <div class="flag-container">🇵🇭</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Philippines</h3>
                                <span class="org-name">Hopeline</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">2919</div>
                                    <div class="hotline-desc">Globe/TM subscribers</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">0917-558-4673</div>
                                    <div class="hotline-desc">HOPELINE mobile</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Poland -->
                    <div class="country-card" data-country="poland polska">
                        <div class="country-header">
                            <div class="flag-container">🇵🇱</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Poland</h3>
                                <span class="org-name">Telefon Zaufania dla Dorosłych</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        116 123
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Portugal -->
                    <div class="country-card" data-country="portugal">
                        <div class="country-header">
                            <div class="flag-container">🇵🇹</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Portugal</h3>
                                <span class="org-name">SOS Voz Amiga</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">213 544 545</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Daily, 4pm–midnight</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">912 802 669</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section R -->
                <div class="letter-section" id="R">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> R
                    </div>

                    <!-- Romania -->
                    <div class="country-card" data-country="romania">
                        <div class="country-header">
                            <div class="flag-container">🇷🇴</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Romania</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        116 123
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Russia -->
                    <div class="country-card" data-country="russia russian">
                        <div class="country-header">
                            <div class="flag-container">🇷🇺</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Russia</h3>
                                <span class="org-name">Телефон доверия</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        8-800-2000-122
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section S -->
                <div class="letter-section" id="S">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> S
                    </div>

                    <!-- Saudi Arabia -->
                    <div class="country-card" data-country="saudi arabia">
                        <div class="country-header">
                            <div class="flag-container">🇸🇦</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Saudi Arabia</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">920033360</div>
                                    <div class="hotline-desc">Mental health helpline</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Serbia -->
                    <div class="country-card" data-country="serbia">
                        <div class="country-header">
                            <div class="flag-container">🇷🇸</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Serbia</h3>
                                <span class="org-name">Centar Srce</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        0800 300 303
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Singapore -->
                    <div class="country-card featured" data-country="singapore">
                        <div class="country-header">
                            <div class="flag-container">🇸🇬</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Singapore</h3>
                                <span class="org-name">Samaritans of Singapore</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        1-767
                                        <span class="hotline-label crisis">Crisis</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon text">
                                    <i class="fas fa-comment-dots"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        9151 1767
                                        <span class="hotline-label text">Text</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- South Africa -->
                    <div class="country-card" data-country="south africa">
                        <div class="country-header">
                            <div class="flag-container">🇿🇦</div>
                            <div class="country-info-header">
                                <h3 class="country-name">South Africa</h3>
                                <span class="org-name">SADAG</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        0800 21 22 23
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">0800 456 789</div>
                                    <div class="hotline-desc">Suicide crisis line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Spain -->
                    <div class="country-card featured" data-country="spain espana">
                        <div class="country-header">
                            <div class="flag-container">🇪🇸</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Spain</h3>
                                <span class="org-name">Teléfono de la Esperanza</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        024
                                        <span class="hotline-label crisis">Crisis</span>
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-desc">National suicide prevention line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">717 003 717</div>
                                    <div class="hotline-desc">Teléfono de la Esperanza</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sweden -->
                    <div class="country-card" data-country="sweden">
                        <div class="country-header">
                            <div class="flag-container">🇸🇪</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Sweden</h3>
                                <span class="org-name">Mind Självmordslinjen</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        90101
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Switzerland -->
                    <div class="country-card" data-country="switzerland swiss">
                        <div class="country-header">
                            <div class="flag-container">🇨🇭</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Switzerland</h3>
                                <span class="org-name">Die Dargebotene Hand</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        143
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section T -->
                <div class="letter-section" id="T">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> T
                    </div>

                    <!-- Taiwan -->
                    <div class="country-card" data-country="taiwan">
                        <div class="country-header">
                            <div class="flag-container">🇹🇼</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Taiwan</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1925</div>
                                    <div class="hotline-desc">Safe/Mental health line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thailand -->
                    <div class="country-card" data-country="thailand">
                        <div class="country-header">
                            <div class="flag-container">🇹🇭</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Thailand</h3>
                                <span class="org-name">Samaritans of Thailand</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">02-713-6793</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Daily, 12pm–10pm</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">1323</div>
                                    <div class="hotline-desc">Mental health hotline</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Trinidad and Tobago -->
                    <div class="country-card" data-country="trinidad tobago">
                        <div class="country-header">
                            <div class="flag-container">🇹🇹</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Trinidad and Tobago</h3>
                                <span class="org-name">Lifeline</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">800-4673</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Turkey -->
                    <div class="country-card" data-country="turkey turkish">
                        <div class="country-header">
                            <div class="flag-container">🇹🇷</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Turkey</h3>
                                <span class="org-name">İntihar Önleme Hattı</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">182</div>
                                    <div class="hotline-desc">ALO Psikiyatri</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section U -->
                <div class="letter-section" id="U">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> U
                    </div>

                    <!-- Ukraine -->
                    <div class="country-card" data-country="ukraine">
                        <div class="country-header">
                            <div class="flag-container">🇺🇦</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Ukraine</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">7333</div>
                                    <div class="hotline-desc">Mental health crisis line</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- United Kingdom -->
                    <div class="country-card featured" data-country="united kingdom uk britain england scotland wales">
                        <div class="country-header">
                            <div class="flag-container">🇬🇧</div>
                            <div class="country-info-header">
                                <h3 class="country-name">United Kingdom</h3>
                                <span class="org-name">Samaritans UK</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon crisis">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        116 123
                                        <span class="hotline-label crisis">Crisis</span>
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                            <div class="hotline-item">
                                <div class="hotline-icon text">
                                    <i class="fas fa-comment-dots"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        Text SHOUT to 85258
                                        <span class="hotline-label text">Text</span>
                                    </div>
                                    <div class="hotline-desc">Crisis Text Line UK</div>
                                    <div class="hotline-hours"><i class="fas fa-clock"></i> Available 24/7</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section V -->
                <div class="letter-section" id="V">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> V
                    </div>

                    <!-- Vietnam -->
                    <div class="country-card" data-country="vietnam">
                        <div class="country-header">
                            <div class="flag-container">🇻🇳</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Vietnam</h3>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">
                                        1800 599 920
                                        <span class="hotline-label free">Free</span>
                                    </div>
                                    <div class="hotline-desc">Mental health support</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Z -->
                <div class="letter-section" id="Z">
                    <div class="letter-heading">
                        <i class="fas fa-map-marker-alt"></i> Z
                    </div>

                    <!-- Zimbabwe -->
                    <div class="country-card" data-country="zimbabwe">
                        <div class="country-header">
                            <div class="flag-container">🇿🇼</div>
                            <div class="country-info-header">
                                <h3 class="country-name">Zimbabwe</h3>
                                <span class="org-name">Befrienders Zimbabwe</span>
                            </div>
                        </div>
                        <div class="hotline-list">
                            <div class="hotline-item">
                                <div class="hotline-icon phone">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="hotline-details">
                                    <div class="hotline-number">+263-9-68878</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
				
				
<div class="wm-connect-banner">
    <div class="wm-connect-glow"></div>
    <div class="wm-connect-content">
        <div class="wm-connect-left">
            <div class="wm-connect-badge">🧑‍⚕️ WellMindly</div>
            <h3 class="wm-connect-title">
                Would you prefer speaking with someone one-to-one?
            </h3>
            <p class="wm-connect-sub">
                WellMindly connects you with qualified counsellors for confidential,
                online sessions. Support is available when you feel ready — on your terms.
            </p>
            <div class="wm-connect-chips">
                <span class="wm-chip">✅ Qualified counsellors</span>
                <span class="wm-chip">🔒 Confidential</span>
                <span class="wm-chip">💻 Online sessions</span>
                <span class="wm-chip">🕐 Flexible timing</span>
            </div>
        </div>
        <div class="wm-connect-right">
            @auth
            <a href="{{ route('therapists.all') ?? '#' }}" class="wm-connect-btn">
                Book a Session
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px;display:inline-block;margin-left:0.35rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </a>
            <a href="{{ route('customer.dashboard') }}" class="wm-connect-btn-sec">
                Go to Dashboard
            </a>
            @else
            <a href="{{ route('login') }}" class="wm-connect-btn">
                Get Support
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px;display:inline-block;margin-left:0.35rem;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8m13 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </a>
            @endauth
            <p class="wm-connect-disclaimer">
                WellMindly is not a crisis service. If you are in immediate danger,
                please use the numbers above.
            </p>
        </div>
    </div>
</div>
 

                <!-- Resources Section -->
                <div class="resources-section">
                    <h3><i class="fas fa-hands-helping"></i> Additional Resources</h3>
                    <div class="resources-grid">
                        <div class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-globe"></i>
                            </div>
                            <h4>IASP</h4>
                            <p>International Association for Suicide Prevention - Global directory of crisis centers</p>
                        </div>
                        <div class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h4>Befrienders Worldwide</h4>
                            <p>Emotional support to prevent suicide in over 30 countries</p>
                        </div>
                        <div class="resource-card">
                            <div class="resource-icon">
                                <i class="fas fa-comment-medical"></i>
                            </div>
                            <h4>Crisis Text Line</h4>
                            <p>Free, 24/7 support via text message in multiple countries</p>
                        </div>
                    </div>
                </div>

                <!-- Footer Note -->
                <div class="footer-note">
                    <div class="footer-note-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <p><strong>Your life matters.</strong> If you're struggling, please reach out. There are people who want to help. Recovery is possible, and hope is always within reach. 💚</p>
                    <div style="display: inline-flex; align-items: center; gap: 10px; padding: 12px 25px; background: white; border-radius: 10px; margin-top: 15px; border: 1px solid var(--border-light);">
                        <i class="fas fa-sync-alt" style="color: var(--accent-purple);"></i>
                        <span>Last updated: {{ date('F d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll for alphabet links
        document.querySelectorAll('.alphabet-link').forEach(link => {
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
                    
                    // Update active link
                    document.querySelectorAll('.alphabet-link').forEach(l => l.classList.remove('active'));
                    this.classList.add('active');
                }
            });
        });

        // Country search functionality
        const searchInput = document.getElementById('countrySearch');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                const countryCards = document.querySelectorAll('.country-card');
                const letterSections = document.querySelectorAll('.letter-section');
                
                if (searchTerm === '') {
                    // Show all
                    countryCards.forEach(card => card.style.display = 'block');
                    letterSections.forEach(section => section.style.display = 'block');
                } else {
                    // Filter
                    letterSections.forEach(section => {
                        const cards = section.querySelectorAll('.country-card');
                        let hasVisibleCard = false;
                        
                        cards.forEach(card => {
                            const countryData = card.getAttribute('data-country') || '';
                            const countryName = card.querySelector('.country-name')?.textContent.toLowerCase() || '';
                            
                            if (countryData.includes(searchTerm) || countryName.includes(searchTerm)) {
                                card.style.display = 'block';
                                hasVisibleCard = true;
                            } else {
                                card.style.display = 'none';
                            }
                        });
                        
                        section.style.display = hasVisibleCard ? 'block' : 'none';
                    });
                }
            });
        }

        // Highlight current section
        const sections = document.querySelectorAll('.letter-section');
        const alphabetLinks = document.querySelectorAll('.alphabet-link');
        
        function updateActiveLink() {
            let current = '';
            
            sections.forEach(section => {
                const rect = section.getBoundingClientRect();
                if (rect.top <= 150 && rect.bottom >= 150) {
                    current = '#' + section.id;
                }
            });
            
            alphabetLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === current) {
                    link.classList.add('active');
                }
            });
        }
        
        window.addEventListener('scroll', updateActiveLink);
        updateActiveLink();

        // Animation observer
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

        document.querySelectorAll('.country-card, .resource-card, .notice-box, .emergency-cta').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(el);
        });

        // Mobile sidebar toggle
        const alphabetSidebar = document.querySelector('.alphabet-sidebar');
        const alphabetTitle = document.querySelector('.alphabet-title');
        
        if (window.innerWidth < 992 && alphabetTitle) {
            alphabetTitle.style.cursor = 'pointer';
            const alphabetContent = alphabetSidebar.querySelector('.alphabet-grid');
            const searchBox = alphabetSidebar.querySelector('.search-box');
            const quickStats = alphabetSidebar.querySelector('.quick-stats');
            
            // Collapse by default on mobile
            if (alphabetContent) alphabetContent.style.display = 'none';
            if (searchBox) searchBox.style.display = 'none';
            if (quickStats) quickStats.style.display = 'none';
            
            alphabetTitle.addEventListener('click', function() {
                const isVisible = alphabetContent && alphabetContent.style.display !== 'none';
                
                if (alphabetContent) alphabetContent.style.display = isVisible ? 'none' : 'grid';
                if (searchBox) searchBox.style.display = isVisible ? 'none' : 'block';
                if (quickStats) quickStats.style.display = isVisible ? 'none' : 'grid';
            });
        }
    });
</script>


<script>
let breatheActive = false;
let breatheInterval = null;
let breatheCycle = 0;
const TOTAL_CYCLES = 3;
 
const breatheSteps = [
    { label: 'Breathe In',  instruction: 'Breathe in slowly through your nose...', duration: 4000, scale: 1.15 },
    { label: 'Hold',        instruction: 'Hold gently...', duration: 2000, scale: 1.15 },
    { label: 'Breathe Out', instruction: 'Breathe out slowly through your mouth...', duration: 6000, scale: 1 },
    { label: 'Rest',        instruction: 'Rest for a moment...', duration: 2000, scale: 1 },
];
 
function toggleBreathe() {
    const btn  = document.getElementById('wmBreathToggle');
    const body = document.getElementById('wmBreathBody');
 
    if (!breatheActive) {
        breatheActive = true;
        btn.textContent = 'Stop';
        body.style.display = 'block';
        breatheCycle = 0;
        runBreatheStep(0);
    } else {
        stopBreathe();
    }
}
 
function runBreatheStep(stepIdx) {
    if (!breatheActive) return;
 
    const step     = breatheSteps[stepIdx];
    const circle   = document.getElementById('wmBreathCircle');
    const ring     = document.getElementById('wmBreathRing');
    const labelEl  = document.getElementById('wmBreathLabel');
    const instrEl  = document.getElementById('wmBreathInstruction');
    const progress = document.getElementById('wmBreathProgress');
 
    labelEl.textContent  = step.label;
    instrEl.textContent  = step.instruction;
    circle.style.transform = `scale(${step.scale})`;
    ring.style.transform   = `scale(${step.scale + 0.08})`;
 
    // Progress bar over full 3 cycles
    const totalDuration = breatheSteps.reduce((s,x) => s + x.duration, 0) * TOTAL_CYCLES;
    const elapsed = breatheSteps.slice(0, stepIdx % breatheSteps.length).reduce((s,x) => s + x.duration, 0)
                  + Math.floor(breatheCycle) * breatheSteps.reduce((s,x) => s + x.duration, 0);
    const pct = Math.min((elapsed / totalDuration) * 100, 100);
    progress.style.width = pct + '%';
 
    breatheInterval = setTimeout(() => {
        const next = (stepIdx + 1) % breatheSteps.length;
        if (next === 0) breatheCycle++;
        if (breatheCycle >= TOTAL_CYCLES) {
            progress.style.width = '100%';
            labelEl.textContent  = '✓ Done';
            instrEl.textContent  = 'You did it. Take your time before you call. 💚';
            setTimeout(stopBreathe, 2500);
            return;
        }
        runBreatheStep(next);
    }, step.duration);
}
 
function stopBreathe() {
    breatheActive = false;
    clearTimeout(breatheInterval);
    const btn = document.getElementById('wmBreathToggle');
    if (btn) btn.textContent = 'Start Again';
}
</script>


<script>
function wmSharePage() {
    const url  = window.location.href;
    const text = 'Crisis support helplines from around the world — Well Mindly';
    
    if (navigator.share) {
        navigator.share({ title: text, url: url });
    } else {
        navigator.clipboard.writeText(url).then(() => {
            const el = document.getElementById('wmShareConfirm');
            el.style.display = 'inline-block';
            setTimeout(() => { el.style.display = 'none'; }, 2500);
        });
    }
}
</script>
@endsection