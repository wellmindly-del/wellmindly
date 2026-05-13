@extends('customer.template.layout')

@section('main')

<style>
.cs-wrap { max-width: 600px; margin: auto; padding: 1.5rem; }

.cs-progress {
    height: 6px;
    background: #e5e7eb;
    border-radius: 999px;
    overflow: hidden;
    margin-bottom: 1.5rem;
}
.cs-bar {
    height: 100%;
    background: #7c3aed;
    width: {{ $progress }}%;
    transition: width .4s;
}

.cs-card {
    background: #fff;
    border-radius: 16px;
    padding: 2rem;
    border: 1px solid #eee;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    animation: fadeIn .3s ease;
}

@keyframes fadeIn {
    from { opacity:0; transform: translateY(10px);}
    to { opacity:1; transform: translateY(0);}
}

.cs-title { font-size: 1.2rem; font-weight: 800; margin-bottom: .5rem; }
.cs-sub { font-size: .9rem; color: #6b7280; margin-bottom: 1rem; }

.cs-options button {
    width: 100%;
    margin-bottom: .6rem;
    padding: .85rem;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    background: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
}
.cs-options button:hover {
    border-color: #7c3aed;
    background: #f5f3ff;
}

.cs-btn {
    width: 100%;
    padding: 0.9rem;
    border-radius: 12px;
    background: #7c3aed;
    color: #fff;
    font-weight: 700;
    border: none;
    cursor: pointer;
}

.cs-btn:disabled {
    opacity: .5;
    cursor: not-allowed;
}
</style>

<div class="cs-wrap">

<div class="cs-progress">
    <div class="cs-bar"></div>
</div>

<form id="counselForm" method="POST" action="{{ route('customer.counselor.submit', $session->id) }}">
@csrf

<input type="hidden" name="step" value="{{ $step }}">
<input type="hidden" name="response" id="res">

<div class="cs-card">

{{-- INTRO --}}
@if($step === 'intro')
<div class="cs-title">You don’t have to handle this alone.</div>
<div class="cs-sub">Let’s help you find someone who can support you.</div>

<button type="button" class="cs-btn" onclick="go('start')">Continue</button>

{{-- ISSUE --}}
@elseif($step === 'issue_type')
<div class="cs-title">What would you like help with?</div>

<div class="cs-options">
<button type="button" onclick="go('anxiety')">Anxiety / Stress</button>
<button type="button" onclick="go('relationships')">Relationships</button>
<button type="button" onclick="go('low')">Feeling Low</button>
<button type="button" onclick="go('clarity')">Clarity</button>
<button type="button" onclick="go('academic')">Academic Pressure</button>
<button type="button" onclick="go('unsure')">Not Sure</button>
</div>

{{-- SUPPORT --}}
@elseif($step === 'support_type')
<div class="cs-title">What kind of support?</div>

<div class="cs-options">
<button type="button" onclick="go('counselor')">Emotional Support</button>
<button type="button" onclick="go('coach')">Guidance</button>
<button type="button" onclick="go('unsure')">Not Sure</button>
</div>

{{-- URGENCY --}}
@elseif($step === 'urgency')
<div class="cs-title">How urgent does this feel?</div>

<div class="cs-options">
<button type="button" onclick="go('soon')">I need help soon</button>
<button type="button" onclick="go('days')">Few days</button>
<button type="button" onclick="go('explore')">Just exploring</button>
</div>

{{-- MATCHING --}}
@elseif($step === 'matching')
<div class="cs-title">Finding your best match...</div>
<div class="cs-sub">This will take a moment</div>

<script>
setTimeout(() => {
    document.getElementById('res').value = 'auto';
    document.getElementById('counselForm').submit();
}, 1500);
</script>

{{-- PROVIDERS --}}
@elseif($step === 'providers')
<div class="cs-title">Recommended for you</div>

<div class="cs-options">

@if(!empty($therapists) && count($therapists))

    @foreach($therapists as $t)
    <button type="button" onclick="go('therapist_{{ $t->user_id }}')">

        {{ $t->name ?? 'Therapist' }}
        • {{ $t->specialization ?? 'General Support' }} <br>

        <small>
            {{ $t->experience ?? 'Experienced' }} years experience
        </small>

    </button>
    @endforeach

@else
    <div>No therapists found</div>
@endif

</div>

{{-- CONSENT --}}
@elseif($step === 'consent')
<div class="cs-title">Before booking</div>
<div class="cs-sub">Please agree to counseling terms</div>

<div class="cs-options">
<button type="button" onclick="go('agree')">Agree</button>
<button type="button" onclick="go('decline')">Decline</button>
</div>

{{-- SLOTS --}}
@elseif($step === 'slots')
<div class="cs-title">Pick a time</div>

<div class="cs-options">

@if(!empty($slots))

    @foreach($slots as $slot)
        <button type="button" onclick="go('{{ $slot['time'] }}')">
            {{ $slot['label'] }}
        </button>
    @endforeach

@else
    <div>No slots available</div>
@endif

</div>

{{-- CONFIRM --}}
@elseif($step === 'confirm')
<div class="cs-title">Your session is booked 🎉</div>
<div class="cs-sub">We’re here with you</div>

<button type="button" class="cs-btn" onclick="go('done')">Continue</button>

@endif

</div>
</form>
</div>

<script>
let submitting = false;

function go(val){
    if(submitting) return; // prevent double submit
    submitting = true;

    document.getElementById('res').value = val;

    document.getElementById('counselForm').submit();
}
</script>

@endsection