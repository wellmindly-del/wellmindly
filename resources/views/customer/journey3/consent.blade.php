@extends('customer.template.newlayout')
@section('title', 'Counseling Consent - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.cs-wrap {
    max-width: 580px;
    margin: 0 auto;
    padding: 1.5rem 1rem 3rem;
}

.cs-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
    margin-bottom: 1.25rem;
}
.cs-back:hover { color: #374151; }

/* Counselor strip */
.cs-counselor-strip {
    display: flex;
    align-items: center;
    gap: 1rem;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.1rem 1.4rem;
    margin-bottom: 1.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.cs-strip-photo {
    width: 50px; height: 50px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e5e7eb;
    flex-shrink: 0;
}
.cs-strip-name { font-size: 0.95rem; font-weight: 700; color: #1f2937; margin: 0 0 2px; }
.cs-strip-spec { font-size: 0.78rem; color: #6b7280; }
.cs-strip-badge {
    margin-left: auto;
    background: #ecfdf5;
    color: #047857;
    border: 1px solid #a7f3d0;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    flex-shrink: 0;
}

/* Consent card */
.cs-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.05);
    margin-bottom: 1.25rem;
    animation: cs-fadein 0.3s ease;
}
@keyframes cs-fadein {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.cs-card-header {
    background: linear-gradient(135deg, #0d1b2a, #1a2f4a);
    padding: 1.5rem;
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}
.cs-card-header-icon {
    width: 44px; height: 44px;
    background: rgba(13,148,136,0.2);
    border: 1px solid rgba(13,148,136,0.4);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
    margin-top: 2px;
}
.cs-card-header h2 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #fff;
    margin: 0 0 0.3rem;
}
.cs-card-header p {
    font-size: 0.82rem;
    color: rgba(255,255,255,0.6);
    margin: 0;
    line-height: 1.5;
}

.cs-card-body { padding: 1.5rem; }

.cs-points { display: flex; flex-direction: column; gap: 0.85rem; margin-bottom: 1.25rem; }
.cs-point {
    display: flex;
    gap: 0.85rem;
    align-items: flex-start;
    padding: 0.85rem 1rem;
    background: #f9fafb;
    border: 1px solid #f3f4f6;
    border-radius: 0.625rem;
}
.cs-point-icon {
    width: 32px; height: 32px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
}
.cs-point-title { font-size: 0.88rem; font-weight: 700; color: #1f2937; margin: 0 0 2px; }
.cs-point-text  { font-size: 0.8rem; color: #6b7280; margin: 0; line-height: 1.5; }

.cs-agree-check {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.85rem 1rem;
    background: #f0fdfa;
    border: 1.5px solid #a7f3d0;
    border-radius: 0.625rem;
    cursor: pointer;
    margin-bottom: 0.25rem;
}
.cs-agree-check input[type="checkbox"] {
    margin-top: 2px;
    width: 18px; height: 18px;
    accent-color: #0d9488;
    flex-shrink: 0;
    cursor: pointer;
}
.cs-agree-check label {
    font-size: 0.85rem;
    color: #065f46;
    font-weight: 500;
    cursor: pointer;
    line-height: 1.5;
    margin: 0;
}

/* Buttons */
.cs-btn-row {
    display: flex;
    gap: 0.75rem;
    margin-top: 1.25rem;
}
.cs-btn-agree {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.9rem;
    background: linear-gradient(135deg, #0d9488, #0891b2);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 0.92rem;
    font-weight: 700;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.22s;
    box-shadow: 0 6px 18px rgba(13,148,136,0.3);
    text-decoration: none;
    text-align: center;
}
.cs-btn-agree:disabled { opacity: 0.4; cursor: not-allowed; transform: none; }
.cs-btn-agree:not(:disabled):hover { transform: translateY(-2px); opacity: 0.92; color: #fff; }
.cs-btn-decline {
    padding: 0.9rem 1.25rem;
    background: #f3f4f6;
    color: #374151;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.18s;
    white-space: nowrap;
}
.cs-btn-decline:hover { background: #fee2e2; color: #dc2626; border-color: #fca5a5; }
</style>
@endsection

@section('main')
@php
    $firstName = ucfirst($therapist->first_name ?? 'Your Counselor');
    $lastName  = ucfirst($therapist->last_name  ?? '');
    $fullName  = trim("$firstName $therapist->middle_name $lastName");
    $photo     = !empty($therapist->profile_photo)
                    ? asset('public/' . $therapist->profile_photo)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($firstName) . '&background=0d9488&color=fff&size=200';
    $spec      = $therapist->specialization ?? 'General Counseling';
@endphp

<div class="cs-wrap">

{{--  <a href="{{ route('customer.counseling.results') }}" class="cs-back"> --}}
    <a href="{{ route('customer.counseling.services', $therapist->id) }}" class="cs-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back to Matches
    </a>

    {{-- Counselor strip --}}
    <div class="cs-counselor-strip">
        <img src="{{ $photo }}" alt="{{ $fullName }}" class="cs-strip-photo">
        <div>
            <div class="cs-strip-name">{{ $fullName }}</div>
            <div class="cs-strip-spec">{{ Str::limit($spec, 50) }}</div>
        </div>
        <div class="cs-strip-badge">✅ Verified</div>
    </div>

    {{-- Consent card --}}
    <div class="cs-card">

        <div class="cs-card-header">
            <div class="cs-card-header-icon">📋</div>
            <div>
                <h2>Before you book — please read this</h2>
                <p>Your wellbeing matters. Please take a moment to understand how counseling works here.</p>
            </div>
        </div>

        <div class="cs-card-body">

            <div class="cs-points">
                <div class="cs-point">
                    <div class="cs-point-icon" style="background:#f0fdfa;">🔒</div>
                    <div>
                        <div class="cs-point-title">Full Confidentiality</div>
                        <div class="cs-point-text">Everything shared in sessions remains private and is not shared with third parties without your consent.</div>
                    </div>
                </div>
                <div class="cs-point">
                    <div class="cs-point-icon" style="background:#eff6ff;">👤</div>
                    <div>
                        <div class="cs-point-title">Your Rights</div>
                        <div class="cs-point-text">You can stop or reschedule sessions at any time. You are in control of your counseling journey.</div>
                    </div>
                </div>
                <div class="cs-point">
                    <div class="cs-point-icon" style="background:#faf5ff;">⚕️</div>
                    <div>
                        <div class="cs-point-title">Scope of Support</div>
                        <div class="cs-point-text">Counseling provides emotional support and guidance. It is not a substitute for emergency psychiatric or medical care.</div>
                    </div>
                </div>
                <div class="cs-point">
                    <div class="cs-point-icon" style="background:#fff7ed;">🛡️</div>
                    <div>
                        <div class="cs-point-title">Safety Exceptions</div>
                        <div class="cs-point-text">Confidentiality may be limited if there is risk of harm to yourself or others, as required by professional ethics.</div>
                    </div>
                </div>
            </div>

            <form action="{{ route('customer.counseling.consent.submit', $therapist->id) }}" method="POST">
                @csrf
                <div class="cs-agree-check">
                    <input type="checkbox" id="consentCheck" onchange="toggleAgreeBtn(this)">
                    <label for="consentCheck">
                        I have read and understood the above. I agree to proceed with counseling on these terms.
                    </label>
                </div>

                <div class="cs-btn-row">
                    <button type="submit" name="action" value="decline" class="cs-btn-decline">
                        Not Now
                    </button>
                    <button type="submit" name="action" value="agree" class="cs-btn-agree" id="agreeBtn" disabled>
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:17px;height:17px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        I Agree — Book Session
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<script>
function toggleAgreeBtn(checkbox) {
    const btn = document.getElementById('agreeBtn');
    btn.disabled = !checkbox.checked;
}

$(document).on('click', '.book-btn', function () {

    let card = $(this).closest('.service-card');

    let therapist_id = card.data('therapist');
    let service_id   = card.data('service');

    // 👉 existing booking flow trigger
    window.location.href = `/schedule/${therapist_id}?service=${service_id}`;
});
</script>
@endsection