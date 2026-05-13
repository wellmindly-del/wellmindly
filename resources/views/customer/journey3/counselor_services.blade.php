@extends('customer.template.newlayout')
@section('title', 'Select Service - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.csvc-wrap {
    max-width: 620px;
    margin: 0 auto;
    padding: 1.5rem 1rem 3rem;
}

.csvc-back {
    display: inline-flex; align-items: center; gap: 0.4rem;
    color: #6b7280; font-size: 0.85rem; text-decoration: none;
    margin-bottom: 1.25rem;
}
.csvc-back:hover { color: #374151; }

/* Counselor identity strip */
.csvc-counselor {
    display: flex;
    align-items: center;
    gap: 1rem;
    background: linear-gradient(135deg, #0d1b2a, #1a2f4a);
    border-radius: 1rem;
    padding: 1.25rem 1.4rem;
    margin-bottom: 1.5rem;
}
.csvc-photo {
    width: 60px; height: 60px;
    border-radius: 50%; object-fit: cover;
    border: 3px solid rgba(255,255,255,0.15);
    flex-shrink: 0;
}
.csvc-name {
    font-size: 1rem; font-weight: 700; color: #fff;
    margin: 0 0 0.2rem;
}
.csvc-spec { font-size: 0.78rem; color: rgba(255,255,255,0.55); margin: 0; }
.csvc-verified {
    margin-left: auto;
    background: rgba(13,148,136,0.2);
    border: 1px solid rgba(13,148,136,0.4);
    color: #5eead4;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.7rem;
    font-weight: 700;
    flex-shrink: 0;
}

/* Section heading */
.csvc-heading {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.75rem;
}

/* Service cards */
.csvc-services { display: flex; flex-direction: column; gap: 0.75rem; margin-bottom: 1.25rem; }

.csvc-service-card {
    background: #fff;
    border: 1.5px solid #e5e7eb;
    border-radius: 0.875rem;
    padding: 1.1rem 1.3rem;
    cursor: pointer;
    transition: all 0.2s;
    position: relative;
    overflow: hidden;
}
.csvc-service-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 4px; height: 100%;
    background: #0d9488;
    transform: scaleY(0);
    transition: transform 0.2s;
    border-radius: 4px 0 0 4px;
}
.csvc-service-card:hover {
    border-color: #0d9488;
    box-shadow: 0 6px 20px rgba(13,148,136,0.1);
    transform: translateX(3px);
}
.csvc-service-card:hover::before { transform: scaleY(1); }
.csvc-service-card.selected {
    border-color: #0d9488;
    background: #f0fdfa;
}
.csvc-service-card.selected::before { transform: scaleY(1); }

.csvc-svc-top {
    display: flex;
    align-items: flex-start;
    gap: 0.85rem;
}
.csvc-svc-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
    overflow: hidden;
    background: #ecfeff;
}
.csvc-svc-icon img {
    width: 100%; height: 100%; object-fit: cover;
}
.csvc-svc-body { flex: 1; }
.csvc-svc-name {
    font-size: 0.95rem; font-weight: 700; color: #1f2937;
    margin: 0 0 0.2rem;
}
.csvc-svc-desc {
    font-size: 0.8rem; color: #6b7280; margin: 0 0 0.5rem;
    line-height: 1.5;
}
.csvc-svc-meta {
    display: flex; flex-wrap: wrap; gap: 0.5rem; align-items: center;
}
.csvc-svc-duration {
    display: inline-flex; align-items: center; gap: 0.3rem;
    font-size: 0.72rem; font-weight: 600; color: #0d9488;
    background: #f0fdfa; border: 1px solid #a7f3d0;
    padding: 2px 10px; border-radius: 999px;
}
.csvc-svc-price {
    font-size: 0.82rem; font-weight: 700; color: #1f2937;
    margin-left: auto;
}

/* Select indicator */
.csvc-select-indicator {
    position: absolute;
    top: 1rem; right: 1rem;
    width: 22px; height: 22px;
    border-radius: 50%;
    border: 2px solid #d1d5db;
    display: flex; align-items: center; justify-content: center;
    transition: all 0.2s;
}
.csvc-service-card.selected .csvc-select-indicator {
    background: #0d9488;
    border-color: #0d9488;
}
.csvc-select-indicator svg {
    width: 12px; height: 12px;
    color: #fff;
    opacity: 0;
    transition: opacity 0.2s;
}
.csvc-service-card.selected .csvc-select-indicator svg { opacity: 1; }

/* CTA button */
.csvc-cta {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    padding: 0.95rem;
    background: linear-gradient(135deg, #0d9488, #0891b2);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.22s;
    box-shadow: 0 6px 20px rgba(13,148,136,0.3);
}
.csvc-cta:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(13,148,136,0.4);
}
.csvc-cta:disabled {
    opacity: 0.4;
    cursor: not-allowed;
    transform: none;
}

/* Empty state */
.csvc-empty {
    text-align: center;
    padding: 2.5rem 1.5rem;
    background: #f9fafb;
    border: 1.5px dashed #e5e7eb;
    border-radius: 1rem;
    color: #9ca3af;
    font-size: 0.88rem;
}

/* Note */
.csvc-note {
    text-align: center;
    font-size: 0.75rem;
    color: #9ca3af;
    line-height: 1.6;
    margin-top: 0.85rem;
}
</style>
@endsection

@section('main')
@php
    $firstName = ucfirst($therapist->first_name ?? '');
    $lastName  = ucfirst($therapist->last_name  ?? '');
    $fullName  = trim("$firstName $therapist->middle_name $lastName");
    $photo     = !empty($therapist->profile_photo)
                    ? asset('public/' . $therapist->profile_photo)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($firstName) . '&background=0d9488&color=fff&size=200';
    $spec      = $therapist->specialization ?? 'General Counseling';
@endphp

<div class="csvc-wrap">

    <a href="{{ route('customer.counseling.results') }}" class="csvc-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Matches
    </a>

    {{-- Counselor strip --}}
    <div class="csvc-counselor">
        <img src="{{ $photo }}" alt="{{ $fullName }}" class="csvc-photo">
        <div>
            <div class="csvc-name">{{ $fullName }}</div>
            <div class="csvc-spec">{{ \Illuminate\Support\Str::limit($spec, 55) }}</div>
        </div>
        <div class="csvc-verified">✅ Verified</div>
    </div>

    {{-- Services --}}
    <div class="csvc-heading">Choose a Service</div>

    @if($services->isNotEmpty())

    <form action="{{ route('customer.counseling.services.submit', $therapist->id) }}" method="POST" id="svcForm">
        @csrf
        <input type="hidden" name="service_id" id="selectedServiceId" value="">

        <div class="csvc-services">
            @foreach($services as $service)
            @php
                $price    = $service->price ?? null;
                $currency = $service->currency ?? 'AED';
                $duration = $service->service_duration ?? null;
                $image    = $service->service_image ? asset('public/' . $service->service_image) : null;
                $details  = $service->service_details ?? '';
            @endphp

            <div class="csvc-service-card"
                 onclick="selectService(this, '{{ $service->id }}')">

                {{-- Select indicator --}}
                <div class="csvc-select-indicator">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>

                <div class="csvc-svc-top">
                    {{-- Icon --}}
                    <div class="csvc-svc-icon">
                        @if($image)
                            <img src="{{ $image }}" alt="{{ $service->service_name }}">
                        @else
                            💬
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="csvc-svc-body">
                        <div class="csvc-svc-name">{{ ucfirst($service->service_name ?? 'Service') }}</div>

                        @if($details)
                        <p class="csvc-svc-desc">
                            {{ \Illuminate\Support\Str::limit($details, 90) }}
                        </p>
                        @endif

                        <div class="csvc-svc-meta">
                            @if($duration)
                            <span class="csvc-svc-duration">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:10px;height:10px">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $duration }}
                            </span>
                            @endif

                            @if($price)
                            <span class="csvc-svc-price">
                                {{ $currency }} {{ number_format((float)$price, 0) }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
            @endforeach
        </div>

        {{-- CTA --}}
        <button type="button"
                class="csvc-cta"
                id="proceedBtn"
                onclick="proceedToConsent()"
                disabled>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:18px;height:18px">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
            </svg>
            Continue to Consent
        </button>

    </form>

    @else

    <div class="csvc-empty">
        <div style="font-size:2.5rem;margin-bottom:0.75rem;">😔</div>
        <p>No services are currently listed for this counselor.<br>
           Please choose a different counselor.</p>
        <a href="{{ route('customer.counseling.results') }}"
           style="display:inline-block;margin-top:1rem;color:#0d9488;font-weight:600;font-size:0.85rem;">
            ← Back to Matches
        </a>
    </div>

    @endif

    <p class="csvc-note">
        All sessions are private and confidential.<br>
        If you are in crisis, please <a href="{{ route('emergency-helplines') }}" style="color:#0d9488;font-weight:600;">contact emergency helplines</a>.
    </p>

</div>

<script>
let selectedServiceId = null;

function selectService(card, serviceId) {
    // Deselect all
    document.querySelectorAll('.csvc-service-card').forEach(c => c.classList.remove('selected'));

    // Select this one
    card.classList.add('selected');
    selectedServiceId = serviceId;

    // Enable button
    document.getElementById('proceedBtn').disabled = false;
}

function proceedToConsent() {
    if (!selectedServiceId) return;

    // Set hidden input value
    document.getElementById('selectedServiceId').value = selectedServiceId;

    // Store in localStorage so booking page (customer-therapist.js) can pick it up
    localStorage.setItem('service', selectedServiceId);
    localStorage.setItem('therapist', '{{ $therapist->user_id }}');

    // Submit form → goes to consent page with service stored in session
    document.getElementById('svcForm').submit();
}
</script>
@endsection