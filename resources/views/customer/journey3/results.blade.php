@extends('customer.template.newlayout')
@section('title', 'Your Matched Counselors - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.mr-wrap {
    max-width: 680px;
    margin: 0 auto;
    padding: 1.5rem 1rem 3rem;
}

.mr-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
    margin-bottom: 1.25rem;
}
.mr-back:hover { color: #374151; }

/* Header */
.mr-header {
    margin-bottom: 1.75rem;
}
.mr-header-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f0fdfa;
    border: 1px solid #a7f3d0;
    color: #0d9488;
    padding: 5px 14px;
    border-radius: 30px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    margin-bottom: 0.75rem;
}
.mr-header h1 {
    font-size: 1.45rem;
    font-weight: 800;
    color: #1f2937;
    margin: 0 0 0.4rem;
    line-height: 1.3;
}
.mr-header p {
    font-size: 0.88rem;
    color: #6b7280;
    margin: 0;
}

/* Match summary pill */
.mr-match-pill {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
}
.mr-pill-item {
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    border-radius: 999px;
    padding: 4px 14px;
    font-size: 0.75rem;
    font-weight: 600;
    color: #6b7280;
}
.mr-pill-item span { color: #1f2937; }

/* Counselor card */
.mr-card {
    background: #fff;
    border: 1.5px solid #e5e7eb;
    border-radius: 1rem;
    padding: 0;
    overflow: hidden;
    margin-bottom: 1rem;
    transition: all 0.22s;
    animation: mr-fadein 0.35s ease backwards;
}
@keyframes mr-fadein {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}
.mr-card:hover {
    border-color: #0d9488;
    box-shadow: 0 8px 28px rgba(13,148,136,0.12);
    transform: translateY(-2px);
}

.mr-card-top {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.4rem;
}

.mr-photo-wrap {
    position: relative;
    flex-shrink: 0;
}
.mr-photo {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #e5e7eb;
}
.mr-online-dot {
    position: absolute;
    bottom: 2px; right: 2px;
    width: 14px; height: 14px;
    border-radius: 50%;
    border: 2px solid #fff;
}
.mr-online-dot.online  { background: #22c55e; box-shadow: 0 0 0 3px rgba(34,197,94,.25); }
.mr-online-dot.offline { background: #ef4444; }

.mr-info { flex: 1; }
.mr-name {
    font-size: 1rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 0.25rem;
}
.mr-spec {
    font-size: 0.78rem;
    color: #6b7280;
    margin: 0 0 0.35rem;
}
.mr-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
}
.mr-tag {
    padding: 2px 9px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 600;
}
.mr-tag.exp  { background: #eff6ff; color: #1d4ed8; }
.mr-tag.lang { background: #fef3c7; color: #92400e; }
.mr-tag.mode { background: #ecfdf5; color: #047857; }

.mr-fit-box {
    background: linear-gradient(135deg, #f0fdfa, #ecfdf5);
    border-top: 1px solid #a7f3d033;
    padding: 0.75rem 1.4rem;
    display: flex;
    align-items: flex-start;
    gap: 0.6rem;
}
.mr-fit-icon {
    font-size: 1rem;
    margin-top: 1px;
    flex-shrink: 0;
}
.mr-fit-text {
    font-size: 0.82rem;
    color: #065f46;
    font-weight: 500;
    line-height: 1.5;
}
.mr-fit-label {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #0d9488;
    display: block;
    margin-bottom: 2px;
}

.mr-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.85rem 1.4rem;
    border-top: 1px solid #f3f4f6;
    background: #fafafa;
}
.mr-fee {
    font-size: 0.88rem;
    color: #374151;
    font-weight: 700;
}
.mr-fee span {
    font-size: 0.72rem;
    color: #9ca3af;
    font-weight: 500;
}
.mr-select-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.6rem 1.3rem;
    background: linear-gradient(135deg, #0d9488, #0891b2);
    color: #fff;
    border: none;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(13,148,136,0.3);
}
.mr-select-btn:hover {
    color: #fff;
    opacity: 0.9;
    transform: translateY(-1px);
    text-decoration: none;
}

/* Empty state */
.mr-empty {
    text-align: center;
    padding: 3rem 1.5rem;
    background: #fff;
    border-radius: 1rem;
    border: 1px dashed #e5e7eb;
}
.mr-empty p { color: #6b7280; font-size: 0.9rem; }

/* Browse all link */
.mr-browse-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.85rem;
    border: 1.5px dashed #e5e7eb;
    border-radius: 0.75rem;
    color: #6b7280;
    font-size: 0.88rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s;
    margin-top: 0.25rem;
}
.mr-browse-link:hover { border-color: #0d9488; color: #0d9488; text-decoration: none; }

.mr-note {
    text-align: center;
    font-size: 0.75rem;
    color: #9ca3af;
    line-height: 1.6;
    padding: 1rem;
    background: #f9fafb;
    border-radius: 0.75rem;
    border: 1px solid #f3f4f6;
    margin-top: 1rem;
}
</style>
@endsection

@section('main')
@php
    $issueLabels = [
        'anxiety'           => 'Anxiety / Stress',
        'stress'            => 'Stress',
        'relationships'     => 'Relationships',
        'feeling_low'       => 'Feeling Low',
        'confusion_clarity' => 'Clarity / Direction',
        'academic_pressure' => 'Academic Pressure',
        'not_sure'          => 'Not Sure',
    ];
    $urgencyLabels = [
        'soon'      => 'Urgent',
        'few_days'  => 'In a Few Days',
        'exploring' => 'Just Exploring',
    ];
    $issueLabel   = $issueLabels[$match['issue_type'] ?? ''] ?? 'General';
    $urgencyLabel = $urgencyLabels[$match['urgency'] ?? ''] ?? '';
@endphp

<div class="mr-wrap">

    <a href="{{ route('customer.counseling.questions') }}" class="mr-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Refine My Preferences
    </a>

    {{-- Header --}}
    <div class="mr-header">
        <div class="mr-header-badge">
            ✨ Your Matches
        </div>
        <h1>We found counselors for you.</h1>
        <p>Based on your answers, here are the best matches. Select one to continue.</p>
    </div>

    {{-- Match summary --}}
    <div class="mr-match-pill">
        <div class="mr-pill-item">Topic: <span>{{ $issueLabel }}</span></div>
        @if($urgencyLabel)
        <div class="mr-pill-item">Urgency: <span>{{ $urgencyLabel }}</span></div>
        @endif
        <div class="mr-pill-item">Type: <span>{{ ucfirst($recommendedType) }}</span></div>
    </div>

    {{-- Counselor Cards --}}
    @forelse($matchedCounselors as $index => $t)
    @php
        $firstName = ucfirst($t->first_name ?? 'N/A');
        $lastName  = ucfirst($t->last_name  ?? '');
        $fullName  = trim("$firstName $t->middle_name $lastName");
        $photo     = !empty($t->profile_photo)
                        ? asset('public/' . $t->profile_photo)
                        : 'https://ui-avatars.com/api/?name=' . urlencode($firstName) . '&background=0d9488&color=fff&size=200';
        $spec      = $t->specialization ?? 'General Counseling';
        $exp       = $t->experience ?? null;
        $fee       = $t->fee ?? null;
        $currency  = $t->currency ?? 'AED';
        $langsArr  = json_decode($t->language ?? '[]', true);
        $langs     = is_array($langsArr) ? implode(', ', array_slice($langsArr, 0, 2)) : ($t->language ?? '');
        $mode      = $t->mode_session ?? '';
        $therapistId = $t->user_id ?? $t->id;
        $slug      = 'dr-' . Str::slug("$firstName $lastName");
    @endphp
    <div class="mr-card" style="animation-delay:{{ $index * 0.07 }}s">

        <div class="mr-card-top">
             <a href="{{ route('therapist.detail', [$therapistId, $slug]) }}">
            <div class="mr-photo-wrap">
                <img src="{{ $photo }}" alt="{{ $fullName }}" class="mr-photo">
                <div class="mr-online-dot {{ $t->status == 1 ? 'online' : 'offline' }}"></div>
            </div>
            </a>
            <div class="mr-info">
                <a href="{{ route('therapist.detail', [$therapistId, $slug]) }}">
                <div class="mr-name" style="cursor: pointer;">{{ $fullName }}</div>
            </a>
                <div class="mr-spec">{{ Str::limit($spec, 55) }}</div>
                <div class="mr-tags">
                    @if($exp) <span class="mr-tag exp">{{ $exp }} yrs exp</span> @endif
                    @if($langs) <span class="mr-tag lang">{{ $langs }}</span> @endif
                    @if($mode) <span class="mr-tag mode">{{ ucfirst($mode) }}</span> @endif
                </div>
            </div>
        </div>

        {{-- Good fit reason --}}
        <div class="mr-fit-box">
            <span class="mr-fit-icon">✅</span>
            <div class="mr-fit-text">
                <span class="mr-fit-label">Good fit for you</span>
                {{ $fitReason }}
            </div>
        </div>

        <div class="mr-card-footer">
            <div class="mr-fee">
                @if($fee)
                    {{ $currency }} {{ number_format((float)$fee, 0) }} <span>/ session</span>
                @else
                    <span>Fee on request</span>
                @endif
            </div>
			{{--  <a href="{{ route('customer.counseling.consent', $t->id) }}" class="mr-select-btn"> --}}
            <a href="{{ route('customer.counseling.services', $t->id) }}" class="mr-select-btn">
                Select
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
                </svg>
            </a>
        </div>

    </div>
    @empty
    <div class="mr-empty">
        <p>We couldn't find a specific match right now — but our full team is here for you.</p>
    </div>
    @endforelse

    {{-- Browse all --}}
    <a href="{{ route('therapists.all') }}" class="mr-browse-link">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
        </svg>
        Browse all counselors instead
    </a>

    <div class="mr-note">
        All sessions are private and confidential. Counselors are verified professionals.<br>
        If you are in crisis, please <a href="{{ route('emergency-helplines') }}" style="color:#0d9488;font-weight:600;">contact emergency helplines</a>.
    </div>

</div>
@endsection