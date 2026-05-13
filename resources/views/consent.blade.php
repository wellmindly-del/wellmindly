@extends('homenew.template.layout')

@section('metadata')

<style>

/* ===== BASE ===== */
*, ::after, ::before {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: 'Segoe UI', 'Inter', sans-serif;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: #212529;
    background: linear-gradient(135deg, #e9ecf8, #f8e9f3);
    overflow-x: hidden; 
}

/* ===== MAIN CARD ===== */
.main-card {
    max-width: 900px;
    margin: 116px auto 60px auto;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    background: #fff;
    padding: 2rem;
}

/* ===== TOP SECTION ===== */
.top-section {
    text-align: center;
    margin-bottom: 1.5rem;
}

.badge-soft {
    background-color: #e6f4ff;
    color: #0d6efd;
    font-weight: 500;
    display: inline-block;
    padding: 0.25em 0.65em;
    border-radius: 0.375rem;
    font-size: 0.875em;
    margin-bottom: 0.5rem;
}

.header-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0.5rem 0;
    color: #1e293b;
}

.header-subtitle {
    color: #6c757d;
    font-size: 0.95rem;
    margin-bottom: 0.5rem;
}

.badges-row {
    display: flex;
    justify-content: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    margin-top: 0.75rem;
}

.badge-green {
    background: #035c59;
    color: #fff;
    padding: 0.25em 0.65em;
    border-radius: 0.375rem;
    font-size: 0.82rem;
    font-weight: 500;
}

/* ===== ACCORDION ===== */
.info-accordion {
    margin-bottom: 1.5rem;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    overflow: hidden; 
}

.info-accordion-btn {
    width: 100%;
    padding: 1rem 1.25rem;
    background: #e8eaf6;
    border: none;
    text-align: left;
    font-size: 1rem;
    font-family: inherit;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #212529;
    transition: background 0.2s ease;
}

.info-accordion-btn:hover {
    background: #dde0f5;
}

.info-accordion-body {
    padding: 1rem 1.25rem;
    border-top: 1px solid #dee2e6;
    background: #fff;
    display: none;
}

.info-accordion-body.open {
    display: block;
}

.info-accordion-body ul {
    margin: 0;
    padding-left: 1.5rem;
}

.info-accordion-body ul li {
    margin-bottom: 0.4rem;
    color: #333;
}

/* ===== DISCLAIMER & HIGHLIGHT BOX ===== */
.disclaimer-box {
    background: #fdecea;
    border-left: 5px solid #dc3545;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
}

.highlight-box {
    background: #fff3cd;
    border-left: 5px solid #ffc107;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    margin-bottom: 1rem;
}

/* ===== CONSENT HEADING ===== */
.consent-heading {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: #1e293b;
}

/* ===== DOCUMENT CARD ===== */
.cd-document {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 28px;
    padding: 2.5rem;
    margin-bottom: 2rem;
    box-shadow:
        0 0 0 1px rgba(255, 255, 255, 0.8),
        0 4px 8px rgba(0, 0, 0, 0.02),
        0 8px 16px rgba(99, 102, 241, 0.04),
        0 16px 32px rgba(99, 102, 241, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.6);
    position: relative;
    max-height: 550px;
    overflow-y: auto; 
    overflow-x: hidden; 
}

.cd-document::-webkit-scrollbar { width: 10px; }
.cd-document::-webkit-scrollbar-track {
    background: rgba(241, 245, 249, 0.8);
    border-radius: 10px;
    margin: 10px 0;
}
.cd-document::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #6366f1, #8b5cf6);
    border-radius: 10px;
    border: 2px solid rgba(241, 245, 249, 0.8);
}
.cd-document::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #4f46e5, #7c3aed);
}

.cd-document__header {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    margin-bottom: 2rem;
    padding-bottom: 1.75rem;
    border-bottom: 2px solid rgba(99, 102, 241, 0.08);
    position: relative;
}

.cd-document__header::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    width: 80px;
    height: 2px;
    background: linear-gradient(90deg, #6366f1, #8b5cf6);
    border-radius: 2px;
}

.cd-document__icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #035c59 0%, #69c5ca 50%, #caabd5 100%);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.75rem;
    box-shadow: 0 4px 16px rgba(99, 102, 241, 0.3), inset 0 1px 0 rgba(255,255,255,0.2);
    flex-shrink: 0;
}

.cd-document__meta { flex: 1; }

.cd-document__label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #035c59;
    margin-bottom: 0.375rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.cd-document__label::before {
    content: '';
    width: 6px;
    height: 6px;
    background: linear-gradient(135deg, #caabd5, #caabd5);
    border-radius: 50%;
}

.cd-document__title {
    font-size: 1.375rem;
    font-weight: 700;
    color: #1e293b;
    letter-spacing: -0.02em;
}

/* ===== DOCUMENT CONTENT ===== */
.cd-content {
    line-height: 1.85;
    color: #475569;
}

.cd-content h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin: 2.5rem 0 1.25rem 0;
    padding-top: 1.5rem;
    border-top: 1px solid rgba(99, 102, 241, 0.08);
    letter-spacing: -0.02em;
}

.cd-content h3:first-child {
    margin-top: 0;
    padding-top: 0;
    border-top: none;
}

.cd-content h4 {
    font-size: 1.125rem;
    font-weight: 600;
    color: #334155;
    margin: 1.75rem 0 0.875rem 0;
    display: flex;
    align-items: center;
    gap: 0.625rem;
}

.cd-content h4::before {
    content: '';
    width: 4px;
    height: 20px;
    background: linear-gradient(180deg, #caabd5, #caabd5);
    border-radius: 2px;
    flex-shrink: 0;
}

.cd-content p {
    margin-bottom: 1.125rem;
    font-size: 0.9375rem;
}

.cd-content ul,
.cd-content ol {
    margin: 1.25rem 0 1.25rem 1.5rem;
    list-style: none;
    padding: 0;
}

.cd-content ul li,
.cd-content ol li {
    margin-bottom: 0.625rem;
    font-size: 0.9375rem;
    position: relative;
    padding-left: 1.5rem;
}

.cd-content ul li::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0.5em;
    width: 6px;
    height: 6px;
    background: linear-gradient(135deg, #69c5ca, #69c5ca);
    border-radius: 50%;
}

.cd-content ol { counter-reset: list-counter; }
.cd-content ol li { counter-increment: list-counter; }
.cd-content ol li::before {
    content: counter(list-counter);
    position: absolute;
    left: 0;
    top: 0;
    width: 20px;
    height: 20px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border-radius: 50%;
    color: white;
    font-size: 0.6875rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cd-content strong {
    font-weight: 600;
    color: #1e293b;
}

/* ===== ALERT BOXES ===== */
.cd-alert {
    padding: 1.25rem 1.5rem;
    border-radius: 16px;
    margin: 1.75rem 0;
    position: relative;
    overflow: hidden;
}

.cd-alert::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    width: 4px;
}

.cd-alert--warning {
    background: linear-gradient(135deg, rgba(254,226,226,0.9), rgba(254,202,202,0.7));
    border: 1px solid rgba(239,68,68,0.15);
}

.cd-alert--warning::before {
    background: linear-gradient(180deg, #ef4444, #dc2626);
}

.cd-alert--info {
    background: linear-gradient(135deg, rgba(219,234,254,0.9), rgba(191,219,254,0.7));
    border: 1px solid rgba(59,130,246,0.15);
}

.cd-alert--info::before {
    background: linear-gradient(180deg, #3b82f6, #2563eb);
}

.cd-alert p {
    margin-bottom: 0.75rem;
    color: #1e293b;
}

.cd-alert p:last-child { margin-bottom: 0; }

.cd-alert ul { margin: 0.75rem 0 0 1rem; }

/* ===== WB CONSENT BOX ===== */
.wb-consent-wrapper {
    margin-top: 1.8rem;
    margin-bottom: 1.5rem;
}

.wb-consent-box {
    display: flex;
    align-items: flex-start;
    gap: 0.9rem;
    padding: 1.2rem 1.3rem;
    background: #f0fdfa;
    border-left: 5px solid #14b8a6;
    border-radius: 14px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.05);
    transition: all 0.25s ease;
}

.wb-consent-box:hover {
    background: #e6fffa;
    transform: translateY(-2px);
}

.wb-consent-checkbox {
    width: 20px;
    height: 20px;
    margin-top: 4px;
    accent-color: #14b8a6;
    cursor: pointer;
    flex-shrink: 0;
}

.wb-consent-label {
    font-size: 0.92rem;
    line-height: 1.7;
    color: #1e293b;
    font-weight: 500;
    cursor: pointer;
}

/* ===== PROFILE INFO CARDS ===== */
.profile-info-wrapper {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1.2rem;
    margin-bottom: 1.5rem;
}

.profile-info-card {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.2rem;
    border-radius: 14px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    transition: all 0.25s ease;
}

.profile-info-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
}

.profile-info-icon {
    font-size: 1.4rem;
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: #fff;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    flex-shrink: 0;
}

.profile-info-label {
    font-size: 0.75rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.profile-info-value {
    font-size: 1rem;
    font-weight: 600;
    color: #1e293b;
}

/* ===== ACTION SECTION ===== */
.cd-action {
    text-align: center;
    margin-top: 0.5rem;
}

.consent-primary-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    padding: 0.85rem 2rem;
    font-size: 0.95rem;
    font-weight: 600;
    border: none;
    border-radius: 12px;
   /* background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); */
    background: linear-gradient(135deg, #69c5ca 0%, #69c5ca 100%);
    color: #fff;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 6px 18px rgba(6,182,212,0.25);
    font-family: inherit;
}

.consent-primary-btn:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(6,182,212,0.35);
}

.consent-btn-arrow {
    transition: transform 0.25s ease;
}

.consent-primary-btn:hover:not(:disabled) .consent-btn-arrow {
    transform: translateX(4px);
}

.consent-primary-btn:disabled {
    background: #cbd5e1;
    cursor: not-allowed;
    box-shadow: none;
}

.cd-secondary-btn {
    display: inline-block;
    margin-top: 1rem;
    padding: 0.9rem 2rem;
    font-weight: 600;
    font-size: 0.95rem;
    border-radius: 14px;
    border: 2px solid #cbd5e1;
    background: rgba(255,255,255,0.7);
    color: #475569;
    cursor: pointer;
    transition: all 0.3s ease;
    font-family: inherit;
}

.cd-secondary-btn:hover {
    border-color: #6366f1;
    color: #6366f1;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99,102,241,0.15);
}

/* ===== FOOTER NOTE ===== */
.footer-note {
    text-align: center;
    margin-top: 1rem;
    color: #6c757d;
    font-size: 0.82rem;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .profile-info-wrapper {
        grid-template-columns: 1fr;
    }
    .consent-primary-btn {
        width: 100%;
        font-size: 0.9rem;
        padding: 0.8rem 1.2rem;
    }
    .wb-consent-box {
        padding: 1rem;
    }
    .wb-consent-label {
        font-size: 0.85rem;
    }
    .main-card {
        margin: 20px 12px;
        padding: 1.25rem;
    }
    .header-title {
        font-size: 1.75rem;
    }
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

.custom-btn:hover {
    background-color: #6ac5ca;
}

.btn-getstarted {
    padding: 7px clamp(16px, 2vw, 35px);
 }
 
 /* wrapper spacing */
.wb-support-link-wrapper {
    margin-top: 10px;
    text-align: left;
}

/* link button style */
.wb-support-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    font-size: 0.85rem;
    font-weight: 600;

    color: #13b9dd;
    text-decoration: none;

    padding: 6px 12px;

    border-radius: 20px;

    background: rgba(19,185,221,0.08);
    border: 1px solid rgba(19,185,221,0.25);

    transition: all 0.3s ease;

    position: relative;
    overflow: hidden;
}

/* hover effect */
.wb-support-link:hover {
    background: rgba(19,185,221,0.15);
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(19,185,221,0.25);
}

/* subtle shine */
.wb-support-link::before {
    content: "";
    position: absolute;
    top: 0;
    left: -70%;
    width: 40%;
    height: 100%;
    background: rgba(255,255,255,0.35);
    transform: skewX(-25deg);
    animation: wb-shine 4s infinite;
}

@keyframes wb-shine {
    0% { left: -70%; }
    100% { left: 130%; }
}

/* icon optional (future ready) */
.wb-support-link::after {
    content: "→";
    font-size: 0.9rem;
    transition: 0.3s;
}

.wb-support-link:hover::after {
    transform: translateX(3px);
}

</style>
@endsection
@section('content')
{{-- MAIN CARD --}}
<div class="main-card">

    {{-- TOP SECTION --}}
    <div class="top-section">
        <span class="badge-soft">Student Wellbeing Hub</span>
        <h2 class="header-title">Participation &amp; Consent</h2>
        <p class="header-subtitle">Your safe, private, non-clinical digital wellbeing support platform.</p>
        <div class="badges-row">
            <span class="badge-green">Your Own Pace</span>
            <span class="badge-green">100% Private</span>
            <span class="badge-green">Always Supportive</span>
        </div>
    </div>

    {{-- ACCORDION --}}
    <div class="info-accordion">
        <button class="info-accordion-btn" onclick="toggleAccordion(this)">
            Important Information (Click to Read)
            <span class="acc-arrow">▼</span>
        </button>
        <div class="info-accordion-body" id="infoAccBody">
            <ul>
                <li>What this platform is for</li>
                <li>What it is not</li>
                <li>How your privacy is protected</li>
                <li>How participation works</li>
            </ul>
        </div>
    </div>

    {{-- DISCLAIMER --}}
    <div class="disclaimer-box">
        <strong>Important:</strong> This programme does NOT replace professional mental health services.
    </div>

    {{-- HIGHLIGHT --}}
    <div class="highlight-box">
        <strong>Your Privacy Matters:</strong> Your information is confidential.
    </div>

    {{-- CONSENT HEADING --}}
    <h5 class="consent-heading">Consent Confirmation</h5>

    {{-- DOCUMENT CARD --}}
    <div class="cd-document">
        <div class="cd-document__header">
            <div class="cd-document__icon">📄</div>
            <div class="cd-document__meta">
                @php
                    $docLabel = $contents->where('section_key', 'document_label')->where('is_active', 1)->first();
                    $docTitle = $contents->where('section_key', 'document_title')->where('is_active', 1)->first();
                @endphp
                <div class="cd-document__label">{{ $docLabel->content_data ?? 'Digital Wellbeing Programme' }}</div>
                <div class="cd-document__title">{{ $docTitle->content_data ?? 'Informed Consent Document' }}</div>
            </div>
        </div>

        <div class="cd-content">
            @php
                $mainHeading = $contents->where('section_key', 'main_heading')->where('is_active', 1)->first();
                $sections = [
                    'purpose'   => 'Purpose',
                    'section_a' => 'Section A',
                    'section_b' => 'Section B',
                    'section_c' => 'Section C',
                    'section_d' => 'Section D',
                    'section_e' => 'Section E',
                    'section_f' => 'Section F',
                    'section_g' => 'Section G',
                    'section_h' => 'Section H',
                    'section_i' => 'Section I',
                ];
            @endphp

            @if($mainHeading)
                <h3>{{ $mainHeading->content_data }}</h3>
            @endif

            @foreach($sections as $sectionKey => $sectionName)
                @php
                    $sectionContents = $contents->where('parent_section', $sectionKey)
                                                ->where('is_active', 1)
                                                ->sortBy('position');
                @endphp

                @if($sectionContents->count() > 0)
                    @foreach($sectionContents as $item)
                        @if($item->content_type == 'heading')
                            <h4>{{ $item->content_data }}</h4>
                        @elseif($item->content_type == 'text')
                            <p>{!! $item->content_data !!}</p>
                        @elseif($item->content_type == 'list')
                            @php $listItems = explode('|', $item->content_data); @endphp
                            <ul>
                                @foreach($listItems as $listItem)
                                    <li>{{ trim($listItem) }}</li>
                                @endforeach
                            </ul>
                        @endif
                    @endforeach

                    @if($sectionKey == 'section_b')
                        <div class="cd-alert cd-alert--warning">
                            @foreach($sectionContents as $item)
                                @if($item->content_type == 'text')
                                    <p><strong>{{ $item->content_data }}</strong></p>
                                @elseif($item->content_type == 'list')
                                    @php $listItems = explode('|', $item->content_data); @endphp
                                    <ul>
                                        @foreach($listItems as $listItem)
                                            <li>{{ trim($listItem) }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if($sectionKey == 'section_c')
                        @php
                            $scopeText = $contents->where('section_key', 'section_c_scope_text')->where('is_active', 1)->first();
                            $scopeList = $contents->where('section_key', 'section_c_scope_list')->where('is_active', 1)->first();
                        @endphp
                        @if($scopeText || $scopeList)
                            <div class="cd-alert cd-alert--info">
                                @if($scopeText)
                                    <p><strong>{{ $scopeText->content_data }}</strong></p>
                                @endif
                                @if($scopeList)
                                    @php $listItems = explode('|', $scopeList->content_data); @endphp
                                    <ul>
                                        @foreach($listItems as $listItem)
                                            <li>{{ trim($listItem) }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endif
                    @endif

                    @if($sectionKey == 'section_f')
                        <div class="cd-alert cd-alert--warning">
                            @foreach($sectionContents as $item)
                                @if($item->content_type == 'text')
                                    <p><strong>{{ $item->content_data }}</strong></p>
                                @elseif($item->content_type == 'list')
                                    @php $listItems = explode('|', $item->content_data); @endphp
                                    <ul>
                                        @foreach($listItems as $listItem)
                                            <li>{{ trim($listItem) }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </div>
                    @endif
                @endif
            @endforeach
        </div>
    </div>

    {{-- FORM --}}
    <form id="consentForm">

        {{-- CONSENT CHECKBOX --}}
        <div class="wb-consent-wrapper">
            <div class="wb-consent-box">
                <input class="wb-consent-checkbox" type="checkbox" id="combinedConsent">
              <!--  <label class="wb-consent-label" for="combinedConsent">
                    I confirm that I understand this is a non-clinical digital wellbeing support programme,
                    acknowledge its limitations and exclusions, voluntarily agree to participate,
                    and have read and accepted all terms and conditions.
                </label> -->        
				<label class="wb-consent-label" for="combinedConsent">
                  I understand that WellMindly is a non-medical mental wellbeing platform. It does not provide diagnosis, treatment, psychiatric care, or emergency crisis intervention. If I need urgent or emergency help, I should use Immediate Support resources or contact local emergency services. 
                </label>
            </div>
			<div class="wb-support-link-wrapper">
    <a href="#" class="wb-support-link">
        View Immediate Support resources
    </a>
</div>
        </div>

        {{-- PROFILE CARDS --}}
        <div class="profile-info-wrapper">
            <div class="profile-info-card">
                <div class="profile-info-icon">👤</div>
                <div class="profile-info-content">
                    <div class="profile-info-label">Full Name</div>
                    <div class="profile-info-value">{{ Auth::user()->name ?? 'Student Name' }}</div>
                </div>
            </div>
            <div class="profile-info-card">
                <div class="profile-info-icon">📅</div>
                <div class="profile-info-content">
                    <div class="profile-info-label">Date</div>
                    <div class="profile-info-value" id="currentDate">{{ date('F d, Y') }}</div>
                </div>
            </div>
        </div>
		
			<div class="footer-note">
       <span style="color:red;"> Your responses are anonymous and used only in a combined way to improve student wellbeing support.  </span>
    </div>

        {{-- BUTTONS --}}
        <div class="cd-action">
            <button type="button"
                    class="consent-primary-btn"
                    id="consentBtn"
                    onclick="window.location.href='{{ route('onboarding.checkin') }}'"
                    disabled>
                <span class="consent-btn-text">Yes, I Consent and Want to Participate</span>
                <span class="consent-btn-arrow">→</span>
            </button>
            <div>
                <button type="button" class="cd-secondary-btn">
                    Do Not Want to Participate Now
                </button>
            </div>
        </div>

    </form>

    {{-- FOOTER --}}
  <!--  <div class="footer-note">
        100% Confidential | Withdraw Anytime
    </div>   -->
	<div class="footer-note">
        Let us know you better. | Don’t worry, it’s all safe with us. 
    </div>

</div>

<script>
function toggleAccordion(btn) {
    var body = document.getElementById('infoAccBody');
    var arrow = btn.querySelector('.acc-arrow');
    if (body.classList.contains('open')) {
        body.classList.remove('open');
        arrow.textContent = '▼';
        btn.style.background = '#e8eaf6';
    } else {
        body.classList.add('open');
        arrow.textContent = '▲';
        btn.style.background = '#dde0f5';
    }
}

document.getElementById('combinedConsent').addEventListener('change', function () {
    document.getElementById('consentBtn').disabled = !this.checked;
});
</script>

@endsection