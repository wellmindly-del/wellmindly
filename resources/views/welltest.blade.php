@extends('homenew.template.layout')
@section('title', 'Wellbeing Check-In - Well Mindly')

@section('metadata')

<style>
*, ::after, ::before { box-sizing: border-box; }

body {
    margin: 0;
    font-family: 'Segoe UI', 'Inter', sans-serif;
    background: linear-gradient(135deg, #f0fdfa 0%, #e0f2fe 50%, #f5f3ff 100%);
    min-height: 100vh;
}

/* ===== PAGE WRAPPER ===== */
.checkin-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 1rem;
}

/* ===== MAIN CARD ===== */
.checkin-card {
    background: #ffffff;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.12);
    width: 100%;
    max-width: 580px;
    overflow: hidden;
}

/* ===== CARD HEADER ===== */
.checkin-card-header {
  /*  background: linear-gradient(135deg, #14b8a6, #0d9488); */
    background: linear-gradient(135deg, #69c5ca, #13b9dd);
    padding: 1.5rem 1.75rem;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.checkin-header-icon {
    width: 48px;
    height: 48px;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.checkin-header-icon svg {
    width: 24px;
    height: 24px;
    color: white;
    stroke: white;
}

.checkin-header-title {
    font-size: 1.2rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 0.2rem 0;
}

.checkin-header-subtitle {
    font-size: 0.85rem;
    color: rgba(255,255,255,0.8);
    margin: 0;
}

/* ===== PROGRESS STEPS ===== */
.checkin-progress {
    padding: 1rem 1.75rem 0.5rem;
    background: #fff;
    border-bottom: 1px solid #f1f5f9;
}

.checkin-steps-row {
    display: flex;
    align-items: center;
    gap: 0;
    margin-bottom: 0.4rem;
}

.checkin-step-dot {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #e5e7eb;
    color: #9ca3af;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.checkin-step-dot.active {
   /* background: #14b8a6; */
    background: #69c5ca;
    color: #fff;
    box-shadow: 0 0 0 4px rgba(20,184,166,0.2);
}

.checkin-step-dot.done {
    background: #0d9488;
    color: #fff;
}

.checkin-step-line {
    flex: 1;
    height: 3px;
    background: #e5e7eb;
    transition: background 0.3s ease;
}

.checkin-step-line.done {
    background: #0d9488;
}

.checkin-steps-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.68rem;
    color: #9ca3af;
    padding: 0 2px;
}

/* ===== CARD BODY ===== */
.checkin-card-body {
    padding: 1.75rem;
    min-height: 280px;
}

/* ===== MESSAGE AREA ===== */
.checkin-message {
    display: none;
    text-align: center;
    padding: 1.5rem 1rem;
    background: #f0f9ff;
    border-radius: 0.5rem;
    border: 1px solid #0ea5e9;
    color: #0c4a6e;
    margin-bottom: 1rem;
}

/* ===== STEP TITLES ===== */
.step-title {
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 0.25rem;
    font-size: 1rem;
}

.step-subtitle {
    font-size: 0.85rem;
    color: #6b7280;
    margin-bottom: 1.25rem;
}

/* ===== MOOD SLIDER ===== */
.mood-emoji-box {
    text-align: center;
    margin-bottom: 1rem;
}

.mood-emoji {
    font-size: 3rem;
    display: block;
    margin-bottom: 0.5rem;
    transition: all 0.2s;
}

.mood-label-text {
    font-size: 1rem;
    font-weight: 600;
    color: #374151;
}

.mood-slider {
    width: 100%;
    accent-color: #14b8a6;
    cursor: pointer;
    margin-bottom: 0.5rem;
}

.mood-range-labels {
    display: flex;
    justify-content: space-between;
    font-size: 0.75rem;
    color: #9ca3af;
}

.mood-tip {
    margin-top: 1rem;
    font-size: 0.8rem;
    color: #0d9488;
    text-align: center;
}

/* ===== EMOTION OPTIONS ===== */
.emotional-options {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
    margin-top: 0.5rem;
}

.emotional-option {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 0.75rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s ease;
    background: white;
}

.emotional-option:hover {
    border-color: #14b8a6;
    background: #f0fdfa;
}

.emotional-option.selected {
    border-color: #14b8a6;
    background: #f0fdfa;
}

.emotional-option input[type="radio"] {
    display: none;
}

.option-icon {
    font-size: 1.4rem;
    flex-shrink: 0;
}

.emotional-option span {
    font-size: 0.85rem;
    font-weight: 500;
    color: #374151;
    word-break: break-word;
    white-space: normal;
}

/* ===== CONCERN OPTIONS ===== */
.concern-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.6rem;
}

.concern-option {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.65rem 0.75rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s;
    background: #fff;
}

.concern-option:hover {
    border-color: #14b8a6;
    background: #f0fdfa;
}

.concern-option.selected {
    border-color: #14b8a6;
    background: #f0fdfa;
}

.concern-option input[type="radio"] {
    display: none;
}

.concern-emoji {
    font-size: 1.1rem;
}

.concern-label {
    font-size: 0.85rem;
    font-weight: 500;
    color: #374151;
}

/* ===== IMPACT OPTIONS ===== */
.impact-options {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.impact-option {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: all 0.2s;
    background: #fff;
}

.impact-option:hover {
    border-color: #14b8a6;
    background: #f0fdfa;
}

.impact-option.selected {
    border-color: #14b8a6;
    background: #f0fdfa;
}

.impact-option input[type="radio"] {
    display: none;
}

.impact-emoji {
    font-size: 1.3rem;
    flex-shrink: 0;
}

.impact-title {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1f2937;
}

.impact-desc {
    font-size: 0.78rem;
    color: #6b7280;
}

/* ===== REFLECTION TEXTAREA ===== */
.reflection-textarea {
    width: 100%;
    min-height: 110px;
    padding: 0.85rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.5rem;
    font-size: 0.9rem;
    color: #374151;
    resize: vertical;
    outline: none;
    transition: border 0.2s;
    font-family: inherit;
}

.reflection-textarea:focus {
    border-color: #14b8a6;
}

.reflection-tip {
    font-size: 0.78rem;
    color: #0d9488;
    margin-top: 0.5rem;
}

/* ===== CARD FOOTER ===== */
.checkin-card-footer {
    padding: 1.25rem 1.75rem;
    background: #f9fafb;
    border-top: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
}

/* ===== BUTTONS ===== */
.btn-checkin-primary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    font-size: 0.9rem;
    font-weight: 600;
    border: none;
    border-radius: 10px;
   /* background: linear-gradient(135deg, #14b8a6, #0d9488); */
    background: linear-gradient(135deg, #caabd5, #caabd5);
    color: #fff;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 4px 14px rgba(20,184,166,0.3);
    font-family: inherit;
}

.btn-checkin-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(20,184,166,0.4);
}

.btn-checkin-primary svg {
    width: 16px;
    height: 16px;
    stroke: white;
}

.btn-checkin-secondary {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    font-size: 0.9rem;
    font-weight: 600;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    background: #fff;
    color: #6b7280;
    cursor: pointer;
    transition: all 0.25s ease;
    font-family: inherit;
}

.btn-checkin-secondary:hover {
    border-color: #14b8a6;
    color: #0d9488;
}

.btn-checkin-secondary svg {
    width: 16px;
    height: 16px;
}

/* ===== LOADING STATE ===== */
.checkin-loading {
    display: none;
    text-align: center;
    padding: 2rem 1rem;
}

.checkin-loading-emoji {
    font-size: 2.5rem;
    margin-bottom: 0.75rem;
}

.checkin-loading-title {
    font-weight: 600;
    color: #0c4a6e;
    margin-bottom: 0.4rem;
}

.checkin-loading-sub {
    font-size: 0.85rem;
    color: #075985;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 640px) {
    .checkin-card {
        border-radius: 16px;
        margin: 0 0.5rem;
    }
    .checkin-card-body {
        padding: 1.25rem;
    }
    .checkin-card-footer {
        padding: 1rem 1.25rem;
        flex-wrap: wrap;
    }
    .emotional-options {
        grid-template-columns: 1fr 1fr;
    }
    .concern-grid {
        grid-template-columns: 1fr 1fr;
    }
    .btn-checkin-primary {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection
@section('hero')
<div class="checkin-page">
    <div class="checkin-card">

        {{-- HEADER --}}
        <div class="checkin-card-header">
            <div class="checkin-header-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
            </div>
            <div>
                <p class="checkin-header-title" id="checkinPageTitle">How are you feeling right now?</p>
                <p class="checkin-header-subtitle">Private. Judgment-free. Takes about two minutes.</p>
            </div>
        </div>

        {{-- PROGRESS --}}
        <div class="checkin-progress">
            <div class="checkin-steps-row">
                <div class="checkin-step-dot active" id="dot1">1</div>
                <div class="checkin-step-line" id="line1"></div>
                <div class="checkin-step-dot" id="dot2">2</div>
                <div class="checkin-step-line" id="line2"></div>
                <div class="checkin-step-dot" id="dot3">3</div>
                <div class="checkin-step-line" id="line3"></div>
                <div class="checkin-step-dot" id="dot4">4</div>
                <div class="checkin-step-line" id="line4"></div>
                <div class="checkin-step-dot" id="dot5">5</div>
            </div>
            <div class="checkin-steps-labels">
                <span>Mood</span>
                <span>Feeling</span>
                <span>Concern</span>
                <span>Impact</span>
                <span>Reflect</span>
            </div>
        </div>

        {{-- BODY --}}
        <div class="checkin-card-body">

            {{-- Message/Error area --}}
            <div class="checkin-message" id="checkinMessage">
                <p id="checkinMessageText"></p>
            </div>

            {{-- Loading state --}}
            <div class="checkin-loading" id="checkinLoading">
                <div class="checkin-loading-emoji">🌿</div>
                <p class="checkin-loading-title">Looking at your responses and preparing the right support.</p>
                <p class="checkin-loading-sub">Finding the next step that may help you feel a little better.</p>
            </div>

            <form id="checkinForm" action="{{ route('customer.emotional-state') }}" method="POST">
                @csrf
                <input type="hidden" name="mood_score"      id="f_mood_score">
                <input type="hidden" name="emotional_state" id="f_emotion">
                <input type="hidden" name="primary_concern" id="f_concern">
                <input type="hidden" name="impact_level"    id="f_impact">
                <input type="hidden" name="reflection"      id="f_reflection">

                {{-- STEP 1: Mood Slider --}}
                <div id="checkin_step1">
                    <p class="step-title">How are you feeling right now?</p>
                    <p class="step-subtitle">There are no right or wrong answers here.</p>

                    <div class="mood-emoji-box">
                        <span class="mood-emoji" id="moodEmoji">😐</span>
                        <span class="mood-label-text" id="moodLabel">Neutral</span>
                    </div>

                    <input type="range" class="mood-slider" id="moodSlider" min="1" max="10" value="5">
                    <div class="mood-range-labels">
                        <span>1 — Very Low</span>
                        <span>10 — Very Good</span>
                    </div>
                    <p class="mood-tip">Many students feel this way at times.</p>
                </div>

                {{-- STEP 2: Emotion --}}
                <div id="checkin_step2" style="display:none;">
                    <p class="step-title">Which of these feels closest to what you are experiencing?</p>
                    <p class="step-subtitle">Thank you for sharing that.</p>
                    <div class="emotional-options">
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="anxious">
                            <div class="option-icon">😟</div><span>Anxious</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="overwhelmed">
                            <div class="option-icon">😵</div><span>Overwhelmed</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="tired">
                            <div class="option-icon">😴</div><span>Tired</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="stressed">
                            <div class="option-icon">😰</div><span>Stressed</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="low_motivation">
                            <div class="option-icon">😔</div><span>Low Motivation</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="confused">
                            <div class="option-icon">🌀</div><span>Confused</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="calm_distracted">
                            <div class="option-icon">😌</div><span>Calm but Distracted</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="angry">
                            <div class="option-icon">😠</div><span>Angry</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="sad">
                            <div class="option-icon">😢</div><span>Sad</span>
                        </label>
                        <label class="emotional-option">
                            <input type="radio" name="s2_emotion" value="calm">
                            <div class="option-icon">🧘</div><span>Calm</span>
                        </label>
                    </div>
                </div>

                {{-- STEP 3: Concern --}}
                <div id="checkin_step3" style="display:none;">
                    <p class="step-title">What is affecting you most today?</p>
                    <p class="step-subtitle">You are doing great. Just a couple more questions.</p>
                    <div class="concern-grid">
                        @php
                            $concerns = [
                                ['value'=>'academics',       'emoji'=>'📚', 'label'=>'Academics'],
                                ['value'=>'relationships',   'emoji'=>'💛', 'label'=>'Relationships'],
                                ['value'=>'career_concerns', 'emoji'=>'💼', 'label'=>'Career Concerns'],
                                ['value'=>'family_pressure', 'emoji'=>'🏠', 'label'=>'Family Pressure'],
                                ['value'=>'self_confidence', 'emoji'=>'🌱', 'label'=>'Self Confidence'],
                                ['value'=>'general_stress',  'emoji'=>'🌊', 'label'=>'General Stress'],
                                ['value'=>'not_sure',        'emoji'=>'🤔', 'label'=>'Not Sure'],
                            ];
                        @endphp
                        @foreach($concerns as $c)
                        <label class="concern-option">
                            <input type="radio" name="s3_concern" value="{{ $c['value'] }}">
                            <span class="concern-emoji">{{ $c['emoji'] }}</span>
                            <span class="concern-label">{{ $c['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- STEP 4: Impact --}}
                <div id="checkin_step4" style="display:none;">
                    <p class="step-title">How much is this affecting your day?</p>
                    <p class="step-subtitle">We are here to help you make sense of it.</p>
                    <div class="impact-options">
                        @php
                            $impacts = [
                                ['value'=>'hard_to_function',      'emoji'=>'🔴', 'label'=>'Hard to function',          'desc'=>'Finding it very difficult to get through the day'],
                                ['value'=>'noticeable_manageable', 'emoji'=>'🟡', 'label'=>'Noticeable but manageable', 'desc'=>'Aware of it but still getting through things'],
                                ['value'=>'mild_distraction',      'emoji'=>'🟢', 'label'=>'Mild distraction',           'desc'=>'A small background feeling'],
                            ];
                        @endphp
                        @foreach($impacts as $i)
                        <label class="impact-option">
                            <input type="radio" name="s4_impact" value="{{ $i['value'] }}">
                            <span class="impact-emoji">{{ $i['emoji'] }}</span>
                            <div>
                                <div class="impact-title">{{ $i['label'] }}</div>
                                <div class="impact-desc">{{ $i['desc'] }}</div>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- STEP 5: Reflection --}}
                <div id="checkin_step5" style="display:none;">
                    <p class="step-title">Would you like to share anything about what feels difficult right now?</p>
                    <p class="step-subtitle">This is optional. This moment is for you.</p>
                    <textarea
                        class="reflection-textarea"
                        id="s5_reflection"
                        placeholder="You can write anything here. No one will judge you for it."
                    ></textarea>
                    <p class="reflection-tip">You are not alone in feeling this way.</p>
                </div>

            </form>
        </div>

        {{-- FOOTER --}}
        <div class="checkin-card-footer" id="checkinFooter">
            <button class="btn-checkin-secondary" id="checkinBackBtn" onclick="checkinBack()" style="display:none;">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back
            </button>
            <button class="btn-checkin-secondary" id="checkinSkipBtn" onclick="window.location.href='{{ route('customer.dashboard') }}'">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Skip for Now
            </button>
            <button class="btn-checkin-primary" id="checkinNextBtn" onclick="checkinNext()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                Continue
            </button>
        </div>

    </div>
</div>

<script>
let currentStep = 1;
const totalSteps = 5;

const stepTitles = {
    1: 'How are you feeling right now?',
    2: 'Which feeling is closest?',
    3: 'What is affecting you most?',
    4: 'How much is this affecting your day?',
    5: 'Would you like to share more?',
};

const moodLabels = (value) => {
    if (value >= 1 && value <= 3) return { label: 'Not great',       emoji: '😞' };
    if (value >= 4 && value <= 6) return { label: 'Okay / neutral',  emoji: '😐' };
    if (value >= 7 && value <= 8) return { label: 'Fairly good',     emoji: '😊' };
    if (value >= 9 && value <= 10) return { label: 'Calm / settled', emoji: '😌' };
};

/* ── Mood slider ── */
document.getElementById('moodSlider').addEventListener('input', function () {
    const mood = moodLabels(parseInt(this.value));
    document.getElementById('moodEmoji').textContent = mood.emoji;
    document.getElementById('moodLabel').textContent  = mood.label;
});

/* ── Option click highlight ── */
document.querySelectorAll('.emotional-option').forEach(label => {
    label.addEventListener('click', function () {
        document.querySelectorAll('.emotional-option').forEach(l => l.classList.remove('selected'));
        this.classList.add('selected');
    });
});

document.querySelectorAll('.concern-option').forEach(label => {
    label.addEventListener('click', function () {
        document.querySelectorAll('.concern-option').forEach(l => l.classList.remove('selected'));
        this.classList.add('selected');
    });
});

document.querySelectorAll('.impact-option').forEach(label => {
    label.addEventListener('click', function () {
        document.querySelectorAll('.impact-option').forEach(l => l.classList.remove('selected'));
        this.classList.add('selected');
    });
});

/* ── Render step ── */
function renderStep(step) {
    for (let i = 1; i <= totalSteps; i++) {
        const el = document.getElementById('checkin_step' + i);
        if (el) el.style.display = (i === step) ? 'block' : 'none';
    }

    for (let i = 1; i <= totalSteps; i++) {
        const dot  = document.getElementById('dot'  + i);
        const line = document.getElementById('line' + i);
        if (dot) {
            dot.classList.remove('active', 'done');
            if (i < step)  dot.classList.add('done');
            if (i === step) dot.classList.add('active');
        }
        if (line) {
            line.classList.toggle('done', i < step);
        }
    }

    document.getElementById('checkinPageTitle').textContent = stepTitles[step];

    const backBtn = document.getElementById('checkinBackBtn');
    const skipBtn = document.getElementById('checkinSkipBtn');
    backBtn.style.display = (step > 1) ? 'inline-flex' : 'none';
    skipBtn.style.display = (step === 1) ? 'inline-flex' : 'none';

    const nextBtn = document.getElementById('checkinNextBtn');
    if (step === totalSteps) {
        nextBtn.innerHTML = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px;stroke:white;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> See What Helps Next`;
    } else {
        nextBtn.innerHTML = `<svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:16px;height:16px;stroke:white;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg> Continue`;
    }

    document.getElementById('checkinMessage').style.display = 'none';
}

/* ── Back ── */
function checkinBack() {
    if (currentStep > 1) {
        currentStep--;
        renderStep(currentStep);
    }
}

/* ── Show error ── */
function showError(msg) {
    const msgEl = document.getElementById('checkinMessage');
    document.getElementById('checkinMessageText').textContent = msg;
    msgEl.style.display = 'block';
    msgEl.style.background   = '#fff7ed';
    msgEl.style.borderColor  = '#fb923c';
    msgEl.style.color        = '#9a3412';
    setTimeout(() => { msgEl.style.display = 'none'; }, 3000);
}

/* ── Next / Submit ── */
function checkinNext() {

    if (currentStep === 1) {
        const val = parseInt(document.getElementById('moodSlider').value);
        document.getElementById('f_mood_score').value = val;
        currentStep = 2;
        renderStep(2);
        return;
    }

    if (currentStep === 2) {
        const sel = document.querySelector('input[name="s2_emotion"]:checked');
        if (!sel) { showError('Please select how you are feeling to continue.'); return; }
        document.getElementById('f_emotion').value = sel.value;
        currentStep = 3;
        renderStep(3);
        return;
    }

    if (currentStep === 3) {
        const sel = document.querySelector('input[name="s3_concern"]:checked');
        if (!sel) { showError('Please select what is affecting you most today.'); return; }
        document.getElementById('f_concern').value = sel.value;
        currentStep = 4;
        renderStep(4);
        return;
    }

    if (currentStep === 4) {
        const sel = document.querySelector('input[name="s4_impact"]:checked');
        if (!sel) { showError('Please let us know how much this is affecting your day.'); return; }
        document.getElementById('f_impact').value = sel.value;
        currentStep = 5;
        renderStep(5);
        return;
    }

    if (currentStep === 5) {
        const reflection = document.getElementById('s5_reflection').value.trim();
        document.getElementById('f_reflection').value = reflection;
        submitCheckin();
        return;
    }
}

/* ── Submit ── */
function submitCheckin() {
    for (let i = 1; i <= totalSteps; i++) {
        const el = document.getElementById('checkin_step' + i);
        if (el) el.style.display = 'none';
    }
    document.getElementById('checkinMessage').style.display = 'none';
    document.getElementById('checkinLoading').style.display = 'block';
    document.getElementById('checkinFooter').style.display  = 'none';

    setTimeout(() => {
        document.getElementById('checkinForm').submit();
    }, 900);
}
</script>

@endsection