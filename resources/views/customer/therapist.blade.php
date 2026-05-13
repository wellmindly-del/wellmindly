@extends('homenew.template.layout')

@section('title') Select Therapist - Mindly @endsection
@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,400;0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"> -->
<link rel="stylesheet" href="{{asset('public/assets/css/customer-therapist.css')}}">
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
        --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    /* ══ HERO ══ */
    .service-hero {
        background: linear-gradient(170deg, #addfe1 0%, white 50%, #f0e0f8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 80px 20px;
        text-align: center;
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
        text-align: center;
        max-width: 900px;
        margin: 0 auto;
    }

    .hero-content h1 {
        font-size: 5rem;
        font-weight: 700;
        color: #005054;
        line-height: 1.2;
        margin-bottom: 10px;
        font-family: 'Newsreader', serif;
    }

    .hero-content h1 i {
        font-style: italic;
        font-weight: 500;
    }

    .hero-subtitle {
        font-size: 1rem;
        line-height: 1.6;
        max-width: 600px;
        margin: 0 auto;
        color: #3e4949;
    }

    /* ══ SERVICES SECTION ══ */
    .services-section {
        padding: 130px 0 190px;
        margin: 20px auto;
        background: var(--light-bg);
    }

    /* Outer Card Wrapper */
    .services-wrapper {
        background: #f5f5f5;
        padding: 60px 50px;
        border-radius: 50px;
        max-width: 950px;
        margin: auto;
    }

    .section-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #2c7a7b;
        font-family: 'Newsreader', serif;
        margin-bottom: 65px;
        position: relative;
        padding: 0px 5px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 6%;
        transform: translateX(-50%);
        width: 90px;
        height: 3px;
        background: #6bc6cb;
        border-radius: 2px;
    }  
	.section-titleth {
        font-size: 1.8rem;
        font-weight: 600;
        color: #2c7a7b;
        font-family: 'Newsreader', serif;
		text-align: center;
        margin-bottom: 65px;
        position: relative;
        padding: 0px 5px;
    }

    /* ══ SERVICE CARD — keeps JS-required class "service-card" ══ */
    /* Visually styled like new "service-item" design */
    .service-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        padding: 30px 20px;
        border-radius: 25px;
        margin-bottom: 15px;
        transition: all 0.25s ease;
        cursor: pointer;
        border: none;
        box-shadow: none;
        position: relative;
        overflow: visible;
    }

    /* Override any ::before from old CSS that adds a blue top bar */
    .service-card::before { display: none; }

    .service-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    /* Left Icon Box */
    .image-placeholder {
        width: 50px;
        height: 50px;
        background: #e6d9ec;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b21a8;
        font-size: 18px;
        flex-shrink: 0;
        overflow: hidden;
    }

    .image-placeholder img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Middle content — reusing .service-info class (JS safe) */
    .service-info {
        flex: 1;
        margin-left: 15px;
    }

    .service-title {
        font-size: 16px;
        font-family: 'Newsreader', serif;
        font-weight: 600;
        margin-bottom: 5px;
        color: #2d2d2d;
    }

    .service-desc {
        font-size: 13px;
        color: #6b7280;
        margin: 0;
        line-height: 1.5;
		padding: 0 50px 0 0;
    }

    .service-desc2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .duration {
        color: #0f766e;
        font-weight: 600;
        margin-left: 10px;
    }

    /* Right button — reusing .view-more-btn class (JS triggers on this) */
    .view-more-btn {
        border: 1.5px solid #0f766e;
        background: transparent;
        color: #0f766e;
        padding: 12px 22px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 600;
		cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .view-more-btn:hover {
        background: #0f766e;
        color: #fff;
        transform: translateY(-2px);
    }

    /* ══ THERAPISTS SECTION ══ */
    .therapists-section {
        padding: 100px 0;
        margin: 20px auto;
        background: white;
    }

    .therapists-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        margin-top: 50px;
		display: flex;
		flex-wrap: wrap;
		justify-content: center;
    }

    .therapist-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        text-align: center;
        box-shadow: var(--shadow-lg);
        border: 2px solid #caabd5;
        background-image: linear-gradient(white, white), linear-gradient(135deg, var(--primary-blue), var(--accent-teal));
        background-origin: border-box;
        background-clip: padding-box, border-box;
        transition: all 0.3s ease;
        cursor: pointer;
	    max-width: 300px;
        width: 100%;
        position: relative;
        overflow: hidden;
    }

    .therapist-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .therapist-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 5px;
      /*  background: var(--gradient-primary); */
        background: #69c5ca;
    }

    .therapist-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 20px;
        border: 5px solid white;
        box-shadow: var(--shadow-sm);
        position: relative;
        z-index: 1;
    }

    .therapist-card h5 {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 5px;
    }

    .therapy-style {
        color: var(--accent-teal);
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 0.9rem;
    }

    .therapy-duration {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-bottom: 20px;
    }

    .select-btn {
      /*  background: var(--gradient-primary); */
        background: #caabd5;
        color: white;
        border: none;
		cursor: pointer;
        padding: 10px 30px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        width: 100%;
    }

    .select-btn:hover {
        background: #69c5ca;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
    }

    .selected-badge {
        position: absolute;
        top: 20px; right: 20px;
        background: var(--accent-emerald);
        color: white;
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        transform: rotate(45deg);
        transform-origin: center;
    }

    /* ══ SELECTED THERAPIST DISPLAY ══ */
    .selected-therapist-display {
        margin-top: 50px;
        padding: 40px;
        background: var(--gradient-green);
        border-radius: 20px;
        color: white;
        text-align: center;
        box-shadow: var(--shadow-lg);
        position: relative;
        overflow: hidden;
    }

    .selected-therapist-display::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 10px;
        background: linear-gradient(90deg, var(--accent-yellow), transparent);
    }

    .selected-therapist-content { position: relative; z-index: 2; }

    .selected-therapist-content h3 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .selected-therapist-info {
        font-size: 1.1rem;
        opacity: 0.9;
        line-height: 1.6;
    }

    /* ══ NO THERAPISTS ══ */
    .no-therapists {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 20px;
        box-shadow: var(--shadow-lg);
    }

    .no-therapists h2 {
        font-size: 2.5rem;
        color: var(--text-dark);
        margin-bottom: 20px;
    }

    .no-therapists p {
        font-size: 1.1rem;
        color: var(--text-light);
        max-width: 600px;
        margin: 0 auto 30px;
        line-height: 1.6;
    }

    .connect-icon {
        font-size: 4rem;
        color: var(--primary-blue);
        margin-bottom: 20px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    /* ══ MODAL ══ */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0; top: 0;
        width: 100%; height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(5px);
    }

    .modal-content {
        background: white;
        margin: 10% auto;
        padding: 22px;
        border-radius: 20px;
        width: 100%;
        max-width: 710px;
        box-shadow: var(--shadow-lg);
        position: relative;
        animation: modalSlideIn 0.3s ease;
    }

    @keyframes modalSlideIn {
        from { opacity: 0; transform: translateY(-50px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .close {
        position: absolute;
        right: 20px; top: 20px;
        font-size: 28px;
        font-weight: bold;
        color: var(--text-light);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .close:hover { color: var(--primary-blue); transform: rotate(90deg); }

    .modal-title {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 20px;
        text-align: center;
    }

    .modal-image {
        width: -webkit-fill-available;
        border-radius: 15px;
        margin: 0 auto 30px;
        background: var(--gradient-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
        overflow: hidden;
    }

    .modal-image img {
        width: 100%;
        max-height: 350px;
        object-fit: cover;
    }

    .modal-details {
        background: var(--light-bg);
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .modal-detail-item {
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .modal-detail-item i { color: var(--primary-blue); margin-top: 3px; }

    .modal-detail-label {
        font-weight: 600;
        color: var(--text-dark);
        min-width: 150px;
    }

    .modal-detail-value { color: var(--text-light); flex: 1; }

    .modal-pricing {
        background: #035c59;
        color: white;
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        margin-bottom: 25px;
    }

    .modal-pricing h4 {
        font-size: 1.3rem;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .price-options {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 15px;
    }

    .price-option { text-align: center; }

    .price-amount {
        font-size: 2rem;
        font-weight: 700;
        color: var(--accent-yellow);
    }

    .price-location { font-size: 0.9rem; opacity: 0.9; }

    .modal-actions {
        display: flex;
        justify-content: center;
        gap: 15px;
    }

    .modal-btn {
        padding: 12px 35px;
        border-radius: 25px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modal-btn.primary { background: #69c5ca; color: white; }
    .modal-btn.primary:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(37,99,235,0.2); background: #035c59; }
    .modal-btn.secondary { background: white; color: var(--primary-blue); border: 2px solid var(--border-light); }
    .modal-btn.secondary:hover { border-color: var(--primary-blue); background: var(--light-bg); }

    /* ══ RESPONSIVE ══ */
    @media (max-width: 1024px) {
        .therapists-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .hero-content h1 { font-size: 2.5rem; }
        .section-title { font-size: 1.4rem; }
        .therapists-grid { grid-template-columns: 1fr; }
        .modal-content { padding: 20px; width: 95%; }
        .price-options { flex-direction: column; gap: 15px; }
        .modal-actions { flex-direction: column; }
        .services-wrapper { padding: 30px 20px; border-radius: 28px; }
        .service-card { flex-wrap: wrap; gap: 12px; }
        .view-more-btn { width: 100%; justify-content: center; }
    }

    @media (max-width: 576px) {
        .hero-content h1 { font-size: 2rem; }
        .image-placeholder { width: 42px; height: 42px; }
        .service-title { font-size: 0.95rem; }
    }
</style>
@endsection

@section('content')

<!-- ══ HERO ══ -->
<section class="service-hero">
    <div class="container">
        <div class="hero-content">
            @if($istheripist == 0)
                <h1>Choose <i>Your</i> Service</h1>
                <p class="hero-subtitle">Tailored paths to mental clarity and emotional resilience. Find the professional support that resonates with your personal journey.</p>
            @else
                <h1>Select <i>Your</i> Therapist</h1>
                <p class="hero-subtitle">Choose from our network of certified professionals who will guide you on your journey to better mental health.</p>
            @endif
        </div>
    </div>
</section>

<!-- ══ SERVICES / THERAPISTS ══ -->
@if($istheripist == 0)
<section class="services-section">
    <div class="container">
        <div class="services-wrapper">
            <h2 class="section-title text-start">Available Services</h2>

            {{--
                IMPORTANT: class="service-card" is required — customer-therapist.js listens 
                for clicks on .service-card and reads data-* attributes from it.
                class="view-more-btn" is also required — JS uses it to trigger the modal.
                DO NOT rename these classes.
            --}}
            @foreach($services as $service)
                <div class="service-card"
                     data-id="{{ $service->id }}"
                     data-currency="{{ $service->currency ?? '' }}"
                     data-priceindia="{{ $service->price ?? '' }}"
                     data-detail="{{ $service->service_details ?? '' }}"
                     data-duration="{{ $service->service_duration ?? '' }}"
                     data-title="{{ $service->service_name ?? '' }}"
                     data-src="{{ $service->service_image ? asset('public/'.$service->service_image) : '' }}">

                    {{-- Left icon --}}
                    <div class="image-placeholder">
                        @if($service->service_image)
                            <img src="{{ asset('public/'.$service->service_image) }}" alt="{{ $service->service_name }}">
                        @else
                            <i class="fas fa-heartbeat"></i>
                        @endif
                    </div>

                    {{-- Middle content --}}
                    <div class="service-info">
                        <h4 class="service-title">{{ ucfirst($service->service_name) }}</h4>
							{{--   <p class="service-desc">
                            {{ ucfirst(substr($service->service_details, 0, 80)) }}...
                            <span class="duration">{{ ucfirst($service->service_duration) }}</span>
                        </p> --}}
						<p class="service-desc">
                            {{ ucfirst($service->service_details) }}
                            <span class="duration">{{ ucfirst($service->service_duration) }}</span>
                        </p>
                    </div>

                    {{-- Right button — class="view-more-btn" required by JS --}}
                    <button class="view-more-btn">
                        <i class="fas fa-eye"></i> View Details
                    </button>

                </div>
            @endforeach

        </div>

        <form method="post" action="{{ route('offer-therapist') }}" id="serviceform">
            @csrf
            <input type="hidden" value="" id="services" name="services">
        </form>
    </div>
</section>

@elseif($istheripist == 1)
<section class="therapists-section">
    <div class="container">
        <h2 class="section-titleth">Available Therapists for {{ $services->service_name }}</h2>

        @if($therapists->count() > 0)
            <div class="therapists-grid">
                @foreach($therapists as $therapist)

                    @php
                        $slug = 'dr-' . Str::slug(
                            ($therapist->therapist->first_name ?? '') . ' ' . ($therapist->therapist->last_name ?? '')
                        );
                        $photoUrl = !empty($therapist->therapist->profile_photo)
                            ? asset('public/' . $therapist->therapist->profile_photo)
                            : 'https://ui-avatars.com/api/?name='
                                . urlencode($therapist->therapist->first_name ?? 'Doctor')
                                . '&background=14b8a6&color=fff&size=150';
                    @endphp

                    {{-- class="therapist-card" + onclick="selectTherapist(this)" required by JS --}}
                    <div class="therapist-card" onclick="selectTherapist(this)">

                        @if($therapist->therapist_id == session('selected_therapist_id'))
                            <div class="selected-badge">Selected</div>
                        @endif

                        <a href="{{ route('therapist.detail', [$therapist->therapist_id, $slug]) }}" style="text-decoration:none;" onclick="event.stopPropagation();">
                            <img src="{{ $photoUrl }}"
                                 alt="Dr. {{ ucfirst($therapist->therapist->first_name ?? 'N/A') }}"
                                 class="therapist-photo">
                            <h5>
                                {{ ucfirst($therapist->therapist->first_name ?? 'N/A') }}
                                {{ ucfirst($therapist->therapist->middle_name ?? '') }}
                                {{ ucfirst($therapist->therapist->last_name ?? '') }}
                            </h5>
                        </a>

                        <div class="therapy-style">
                            <i class="fas fa-graduation-cap"></i> {{ $therapist->therapist->therapy_style ?? '' }}
                        </div>
                        <div class="therapy-duration">
                            <i class="fas fa-clock"></i> {{ $services->service_duration }}
                        </div>

                        {{-- hidden input required by selectTherapist() JS function --}}
                        <input type="hidden" value="{{ $therapist->therapist_id }}">

                        <button class="select-btn">
                            <i class="fas fa-check-circle"></i> Select Therapist
                        </button>

                    </div>
                @endforeach
            </div>

            @if(session('selected_therapist_id'))
                <div class="selected-therapist-display">
                    <div class="selected-therapist-content">
                        <h3><i class="fas fa-check-circle"></i> Therapist Selected</h3>
                        <div class="selected-therapist-info">
                            Your appointment has been scheduled with your selected therapist.
                            You'll receive confirmation details shortly.
                        </div>
                    </div>
                </div>
            @endif

        @else
            <div class="no-therapists">
                <div class="connect-icon"><i class="fas fa-users"></i></div>
                <h2>We'll Connect You Soon</h2>
                <p>Our team is working to match you with the perfect therapist based on your needs and preferences. You'll receive a connection notification shortly.</p>
                <div style="margin-top: 30px;">
                    <button class="modal-btn primary" onclick="window.location.href='{{ route('wellmindly') }}'">
                        <i class="fas fa-home"></i> Return to Home
                    </button>
                </div>
            </div>
        @endif

    </div>
</section>
@endif

<!-- ══ SERVICE DETAILS MODAL ══ -->
<div id="modal-data" class="modal">
    <div class="modal-content">
        <span class="close" data-target="modal-data">&times;</span>
        <h4 class="modal-title">Service Details</h4>
        <div class="modal-image" id="modalImage"></div>
        <div class="modal-details">
            <div class="modal-detail-item">
                <i class="fas fa-tag"></i>
                <div class="modal-detail-label">Service:</div>
                <div class="modal-detail-value" id="servicename"></div>
            </div>
            <div class="modal-detail-item">
                <i class="fas fa-clock"></i>
                <div class="modal-detail-label">Duration:</div>
                <div class="modal-detail-value" id="serviceduration"></div>
            </div>
            <div class="modal-detail-item">
                <i class="fas fa-info-circle"></i>
                <div class="modal-detail-label">Description:</div>
                <div class="modal-detail-value" id="servicedetail"></div>
            </div>
        </div>
        <div class="modal-pricing">
            <h4><i class="fas fa-credit-card"></i> Service Pricing</h4>
            <div class="price-options">
                <div class="price-option">
                    <div class="price-amount"><span id="price_india"></span></div>
                </div>
            </div>
        </div>
        <div class="modal-actions">
            <button class="modal-btn secondary" onclick="closeModal()">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button class="modal-btn primary" onclick="submitService()">
                <i class="fas fa-check"></i> Select Service
            </button>
        </div>
    </div>
</div>

<input type="hidden" id="finalsubmiturl" value="{{ route('appointment.schedule') }}">
<script src="{{ asset('public/assets/js/customer-therapist.js') }}"></script>
@endsection