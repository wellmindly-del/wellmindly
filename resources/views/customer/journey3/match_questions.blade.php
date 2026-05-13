@extends('customer.template.newlayout')
@section('title', 'Find Your Counselor - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.mq-wrap {
    max-width: 600px;
    margin: 0 auto;
    padding: 1.5rem 1rem 3rem;
}

/* Progress */
.mq-progress-outer {
    height: 5px;
    background: #e5e7eb;
    border-radius: 999px;
    margin-bottom: 1.75rem;
    overflow: hidden;
}
.mq-progress-fill {
    height: 100%;
    width: 30%;
    border-radius: 999px;
    background: linear-gradient(90deg, #0d9488, #0891b2);
    transition: width 0.5s ease;
}

.mq-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: #6b7280;
    font-size: 0.85rem;
    text-decoration: none;
    margin-bottom: 1.25rem;
}
.mq-back:hover { color: #374151; }

/* Strip */
.mq-strip {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1.1rem;
    background: #f0fdfa;
    border: 1px solid #a7f3d022;
    border-radius: 0.75rem;
    margin-bottom: 1.5rem;
}
.mq-strip-icon { font-size: 1.4rem; }
.mq-strip-name { font-size: 0.85rem; font-weight: 700; color: #1f2937; }
.mq-strip-sub  { font-size: 0.72rem; color: #9ca3af; margin-top: 1px; }

/* Card */
.mq-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.75rem;
    box-shadow: 0 4px 16px rgba(0,0,0,0.05);
    margin-bottom: 1.25rem;
    animation: mq-fadein 0.3s ease;
}
@keyframes mq-fadein {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.mq-step-label {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.5rem;
}
.mq-question {
    font-size: 1.05rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.4rem;
    line-height: 1.45;
}
.mq-sub {
    font-size: 0.85rem;
    color: #6b7280;
    margin-bottom: 1.1rem;
}

/* Options */
.mq-options { display: flex; flex-direction: column; gap: 0.55rem; }
.mq-option {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 0.8rem 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.625rem;
    cursor: pointer;
    transition: all 0.18s;
    background: #fff;
    text-align: left;
    width: 100%;
    font-family: inherit;
}
.mq-option:hover, .mq-option.sel {
    border-color: #0d9488;
    background: #f0fdfa;
}
.mq-option-emoji { font-size: 1.2rem; flex-shrink: 0; }
.mq-option-text  { font-size: 0.88rem; font-weight: 600; color: #374151; }
.mq-option.sel .mq-option-text { color: #0d9488; }

/* Step nav buttons */
.mq-nav {
    display: flex;
    gap: 0.75rem;
}
.mq-btn-next {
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
}
.mq-btn-next:hover { transform: translateY(-2px); opacity: 0.92; }
.mq-btn-next:disabled { opacity: 0.4; cursor: not-allowed; transform: none; }
.mq-btn-prev {
    padding: 0.9rem 1.1rem;
    background: #f3f4f6;
    color: #374151;
    border: none;
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    cursor: pointer;
    font-family: inherit;
    transition: all 0.18s;
}
.mq-btn-prev:hover { background: #e5e7eb; }
</style>
@endsection

@section('main')
<div class="mq-wrap">

    <a href="{{ route('customer.counseling.start') }}" class="mq-back">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Back
    </a>

    {{-- Progress --}}
    <div class="mq-progress-outer">
        <div class="mq-progress-fill" id="progressBar"></div>
    </div>

    {{-- Strip --}}
    <div class="mq-strip">
        <span class="mq-strip-icon">🧑‍⚕️</span>
        <div>
            <div class="mq-strip-name">Find My Counselor</div>
            <div class="mq-strip-sub">Step <span id="stepNum">1</span> of 3</div>
        </div>
    </div>

    <form action="{{ route('customer.counseling.match.submit') }}" method="POST" id="matchForm">
        @csrf
        <input type="hidden" name="issue_type"   id="issue_type_val"   value="">
        <input type="hidden" name="support_type" id="support_type_val" value="">
        <input type="hidden" name="urgency"      id="urgency_val"      value="">

        {{-- Step 1 --}}
        <div class="mq-card" id="step1">
            <div class="mq-step-label">Question 1 of 3</div>
            <div class="mq-question">What would you like help with?</div>
            <div class="mq-sub">Pick the one that feels most true right now.</div>
            <div class="mq-options">
                @foreach([
                    'anxiety'           => ['😟', 'Anxiety or stress'],
                    'relationships'     => ['💔', 'Relationships'],
                    'feeling_low'       => ['😔', 'Feeling low or down'],
                    'confusion_clarity' => ['🌀', 'Confusion or needing clarity'],
                    'academic_pressure' => ['📚', 'Academic or work pressure'],
                    'not_sure'          => ['🤷', 'Not sure — just need someone to talk to'],
                ] as $val => [$emoji, $label])
                <button type="button" class="mq-option" data-step="1" data-val="{{ $val }}">
                    <span class="mq-option-emoji">{{ $emoji }}</span>
                    <span class="mq-option-text">{{ $label }}</span>
                </button>
                @endforeach
            </div>
            <div class="mq-nav" style="margin-top:1.1rem;">
                <button type="button" class="mq-btn-next" id="next1" onclick="goStep(2)" disabled>
                    Next
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Step 2 --}}
        <div class="mq-card" id="step2" style="display:none;">
            <div class="mq-step-label">Question 2 of 3</div>
            <div class="mq-question">What kind of support do you prefer?</div>
            <div class="mq-sub">Both are available — choose what feels right.</div>
            <div class="mq-options">
                @foreach([
                    'counselor' => ['💬', 'Emotional support — I want someone to listen and help me process'],
                    'coach'     => ['🎯', 'Guidance or action — I want structure, direction, and tools'],
                    'not_sure'  => ['🤔', 'Not sure — help me decide'],
                ] as $val => [$emoji, $label])
                <button type="button" class="mq-option" data-step="2" data-val="{{ $val }}">
                    <span class="mq-option-emoji">{{ $emoji }}</span>
                    <span class="mq-option-text">{{ $label }}</span>
                </button>
                @endforeach
            </div>
            <div class="mq-nav" style="margin-top:1.1rem;">
                <button type="button" class="mq-btn-prev" onclick="goStep(1)">← Back</button>
                <button type="button" class="mq-btn-next" id="next2" onclick="goStep(3)" disabled>
                    Next
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Step 3 --}}
        <div class="mq-card" id="step3" style="display:none;">
            <div class="mq-step-label">Question 3 of 3</div>
            <div class="mq-question">How urgent does this feel?</div>
            <div class="mq-sub">This helps us prioritize your match.</div>
            <div class="mq-options">
                @foreach([
                    'soon'      => ['🔴', 'I need help soon — this feels urgent'],
                    'few_days'  => ['🟡', 'I can wait a few days'],
                    'exploring' => ['🟢', 'Just exploring — no rush'],
                ] as $val => [$emoji, $label])
                <button type="button" class="mq-option" data-step="3" data-val="{{ $val }}">
                    <span class="mq-option-emoji">{{ $emoji }}</span>
                    <span class="mq-option-text">{{ $label }}</span>
                </button>
                @endforeach
            </div>
            <div class="mq-nav" style="margin-top:1.1rem;">
                <button type="button" class="mq-btn-prev" onclick="goStep(2)">← Back</button>
                <button type="button" class="mq-btn-next" id="next3" onclick="submitForm()" disabled>
                    Find My Counselor
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </div>
        </div>

    </form>
</div>

<script>
const progressWidths = { 1: '30%', 2: '65%', 3: '95%' };

function goStep(n) {
    document.querySelectorAll('.mq-card').forEach(c => c.style.display = 'none');
    document.getElementById('step' + n).style.display = 'block';
    document.getElementById('stepNum').textContent = n;
    document.getElementById('progressBar').style.width = progressWidths[n];
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Option selection
document.querySelectorAll('.mq-option').forEach(btn => {
    btn.addEventListener('click', function () {
        const step = this.dataset.step;
        const val  = this.dataset.val;
        document.querySelectorAll(`.mq-option[data-step="${step}"]`).forEach(b => b.classList.remove('sel'));
        this.classList.add('sel');

        if (step == '1') {
            document.getElementById('issue_type_val').value = val;
            document.getElementById('next1').disabled = false;
        } else if (step == '2') {
            document.getElementById('support_type_val').value = val;
            document.getElementById('next2').disabled = false;
        } else if (step == '3') {
            document.getElementById('urgency_val').value = val;
            document.getElementById('next3').disabled = false;
        }
    });
});

function submitForm() {
    document.getElementById('matchForm').submit();
}
</script>
@endsection