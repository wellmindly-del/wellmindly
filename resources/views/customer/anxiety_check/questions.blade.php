@extends('customer.template.newlayout')
@section('title', 'Anxiety Check - Well Mindly')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.ac-wrap { max-width: 620px; margin: 0rem auto 8rem; padding: 0 1rem; }

.ac-progress-bar {
    height: 5px;
    background: #e5e7eb;
    border-radius: 999px;
    margin-bottom: 2rem;
    overflow: hidden;
}
.ac-progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #4f46e5, #6366f1);
    border-radius: 999px;
    transition: width 0.4s ease;
}

.ac-question-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.75rem;
    box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    margin-bottom: 1.25rem;
    display: none;
    animation: fadeSlide 0.3s ease;
}
.ac-question-card.active { display: block; }

@keyframes fadeSlide {
    from { opacity: 0; transform: translateY(10px); }
    to   { opacity: 1; transform: translateY(0); }
}

.ac-q-counter {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #6366f1;
    margin-bottom: 0.4rem;
}
.ac-q-text {
    font-size: 1.05rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 1.25rem;
    line-height: 1.5;
}
.ac-options { display: flex; flex-direction: column; gap: 0.6rem; }
.ac-option {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 0.75rem 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.625rem;
    cursor: pointer;
    transition: all 0.18s;
    background: #fff;
}
.ac-option:hover { border-color: #6366f1; background: #eef2ff; }
.ac-option.selected { border-color: #4f46e5; background: #eef2ff; }
.ac-option input[type="radio"] { display: none; }
.ac-option-dot {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid #d1d5db;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.18s;
}
.ac-option.selected .ac-option-dot {
    border-color: #4f46e5;
    background: #4f46e5;
}
.ac-option.selected .ac-option-dot::after {
    content: '';
    width: 8px;
    height: 8px;
    background: #fff;
    border-radius: 50%;
}
.ac-option-label { font-size: 0.9rem; color: #374151; font-weight: 500; }
.ac-option.selected .ac-option-label { color: #3730a3; font-weight: 600; }

.ac-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 1.5rem;
}
.ac-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.65rem 1.2rem;
    background: #fff;
    border: 1.5px solid #d1d5db;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 600;
    color: #6b7280;
    cursor: pointer;
    transition: all 0.2s;
}
.ac-btn-back:hover { border-color: #9ca3af; color: #374151; }
.ac-btn-next {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.65rem 1.5rem;
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    color: #fff;
    font-size: 0.875rem;
    font-weight: 600;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 12px rgba(79,70,229,0.3);
}
.ac-btn-next:hover { transform: translateY(-1px); box-shadow: 0 6px 16px rgba(79,70,229,0.4); }
.ac-btn-next:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

.ac-error {
    font-size: 0.82rem;
    color: #ef4444;
    margin-top: 0.75rem;
    display: none;
}

.ac-week-note {
    font-size: 0.78rem;
    color: #9ca3af;
    text-align: center;
    margin-bottom: 1.25rem;
    font-style: italic;
}
</style>
@endsection

@section('main')
<div class="ac-wrap">

    <p class="ac-week-note">
        📅 Think about how you've been feeling over the <strong>last two weeks</strong>.
    </p>

    <!-- Progress Bar -->
    <div class="ac-progress-bar">
        <div class="ac-progress-fill" id="progressFill" style="width: 0%;"></div>
    </div>

    <form id="anxietyForm" action="{{ route('dashboard.anxiety-check.submit') }}" method="POST">
        @csrf

        @foreach($questions as $num => $questionText)
        <div class="ac-question-card {{ $num === 1 ? 'active' : '' }}" id="q{{ $num }}">

            <div class="ac-q-counter">Question {{ $num }} of {{ count($questions) }}</div>
            <div class="ac-q-text">{{ $questionText }}</div>

            <div class="ac-options">
                @foreach($options as $value => $label)
                <label class="ac-option" id="opt_{{ $num }}_{{ $value }}">
                    <input type="radio"
                           name="answers[{{ $num }}]"
                           value="{{ $value }}"
                           onchange="selectOption({{ $num }}, {{ $value }})">
                    <div class="ac-option-dot"></div>
                    <span class="ac-option-label">{{ $label }}</span>
                </label>
                @endforeach
            </div>

            <p class="ac-error" id="err{{ $num }}">Please select an option to continue.</p>

            <div class="ac-nav">
                @if($num > 1)
                <button type="button" class="ac-btn-back" onclick="goTo({{ $num - 1 }})">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back
                </button>
                @else
                <a href="{{ route('dashboard.deeper-anxiety-check.start') }}" class="ac-btn-back">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back
                </a>
                @endif

                @if($num < count($questions))
                <button type="button" class="ac-btn-next" onclick="goTo({{ $num + 1 }}, {{ $num }})">
                    Continue
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
                @else
                <button type="button" class="ac-btn-next" onclick="submitForm({{ $num }})">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:15px;height:15px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    See My Results
                </button>
                @endif
            </div>
        </div>
        @endforeach

    </form>
</div>

<script>
const totalQ = {{ count($questions) }};
const answers = {};

function selectOption(qNum, val) {
    answers[qNum] = val;
    // Highlight selected
    for (let v = 0; v <= 3; v++) {
        const el = document.getElementById(`opt_${qNum}_${v}`);
        if (el) el.classList.toggle('selected', v === val);
    }
    // Hide error
    document.getElementById(`err${qNum}`).style.display = 'none';
}

function goTo(target, validateFrom = null) {
    // Validate if moving forward
    if (validateFrom !== null && answers[validateFrom] === undefined) {
        document.getElementById(`err${validateFrom}`).style.display = 'block';
        return;
    }
    // Hide all, show target
    document.querySelectorAll('.ac-question-card').forEach(c => c.classList.remove('active'));
    document.getElementById(`q${target}`).classList.add('active');
    // Update progress
    const pct = ((target - 1) / totalQ) * 100;
    document.getElementById('progressFill').style.width = pct + '%';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function submitForm(lastQ) {
    if (answers[lastQ] === undefined) {
        document.getElementById(`err${lastQ}`).style.display = 'block';
        return;
    }
    // Final progress
    document.getElementById('progressFill').style.width = '100%';
    document.getElementById('anxietyForm').submit();
}
</script>
@endsection