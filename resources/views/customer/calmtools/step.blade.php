@extends('customer.template.newlayout')
@section('title', 'steps - calm & clarity')

@section('metadata')
<link rel="stylesheet" href="{{asset('public/assets/css/users/theme-components.css')}}">
<style>
.ts-wrap {
    max-width: 600px;
    margin: 0 auto;
    padding: 1.5rem 1rem 3rem;
}

/* Progress bar */
.ts-progress-outer {
    height: 5px;
    background: #e5e7eb;
    border-radius: 999px;
    margin-bottom: 1.75rem;
    overflow: hidden;
}
.ts-progress-fill {
    height: 100%;
    border-radius: 999px;
    background: v-bind; /* set inline */
    transition: width 0.5s ease;
}

/* Tool header strip */
.ts-tool-strip {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.85rem 1.1rem;
    border-radius: 0.75rem;
    margin-bottom: 1.5rem;
    border: 1px solid rgba(0,0,0,0.06);
}
.ts-tool-strip-icon { font-size: 1.5rem; }
.ts-tool-strip-name { font-size: 0.85rem; font-weight: 700; color: #1f2937; }
.ts-tool-strip-step { font-size: 0.72rem; color: #9ca3af; margin-top: 1px; }

/* Step card */
.ts-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.75rem;
    box-shadow: 0 4px 16px rgba(0,0,0,0.05);
    margin-bottom: 1.25rem;
    animation: ts-fadeIn 0.3s ease;
}
@keyframes ts-fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
}

.ts-step-label {
    font-size: 0.68rem;
    font-weight: 700;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.5rem;
}
.ts-question {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.5rem;
    line-height: 1.45;
}
.ts-sub {
    font-size: 0.85rem;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 1.25rem;
}

/* Options */
.ts-options { display: flex; flex-direction: column; gap: 0.6rem; }
.ts-option {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    padding: 0.85rem 1rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.625rem;
    cursor: pointer;
    transition: all 0.18s;
    background: #fff;
    text-align: left;
    width: 100%;
    font-family: inherit;
}
.ts-option:hover {
    border-color: var(--tool-c);
    background: var(--tool-bg-light);
}
.ts-option.selected {
    border-color: var(--tool-c);
    background: var(--tool-bg-light);
}
.ts-option-emoji { font-size: 1.25rem; flex-shrink: 0; }
.ts-option-text { font-size: 0.9rem; font-weight: 600; color: #374151; }
.ts-option.selected .ts-option-text { color: var(--tool-c); }

/* Breathe animation */
.ts-breathe-wrap { text-align: center; padding: 1rem 0; }
.ts-breathe-circle {
    width: 100px; height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, #34d399, #0d9488);
    margin: 0 auto 1rem;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem; font-weight: 700; color: #fff;
    animation: ts-breathe 8s ease-in-out infinite;
    box-shadow: 0 0 0 0 rgba(20,184,166,0.4);
}
@keyframes ts-breathe {
    0%,100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(20,184,166,0.4); }
    40%      { transform: scale(1.18); box-shadow: 0 0 0 16px rgba(20,184,166,0); }
    60%      { transform: scale(1.18); }
}
.ts-breathe-label { font-size: 0.82rem; color: #0d9488; font-weight: 600; }

/* Text area */
.ts-textarea {
    width: 100%;
    min-height: 100px;
    padding: 0.85rem;
    border: 2px solid #e5e7eb;
    border-radius: 0.5rem;
    font-size: 0.9rem;
    color: #374151;
    resize: vertical;
    font-family: inherit;
    outline: none;
    transition: border 0.2s;
    box-sizing: border-box;
}
.ts-textarea:focus { border-color: var(--tool-c); }

/* Continue button */
.ts-btn-continue {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    width: 100%;
    padding: 0.9rem;
    border: none;
    border-radius: 12px;
    font-size: 0.95rem;
    font-weight: 700;
    color: #fff;
    cursor: pointer;
    transition: all 0.22s;
    background: var(--tool-c);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    font-family: inherit;
}
.ts-btn-continue:hover { transform: translateY(-2px); opacity: 0.92; }
.ts-btn-continue:disabled { opacity: 0.45; cursor: not-allowed; transform: none; }

/* Reassurance box */
.ts-reassurance {
    padding: 1.1rem 1.25rem;
    border-radius: 0.75rem;
    border-left: 3px solid var(--tool-c);
    background: var(--tool-bg-light);
    font-size: 0.9rem;
    color: #374151;
    line-height: 1.6;
    font-style: italic;
    margin-bottom: 1.25rem;
}

/* 5-4-3-2-1 grounding */
.ts-grounding-items { display: flex; flex-direction: column; gap: 0.6rem; }
.ts-grounding-item {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    padding: 0.75rem 1rem;
    border: 1.5px solid #e5e7eb;
    border-radius: 0.5rem;
    background: #fff;
    transition: border 0.2s, background 0.2s;
    cursor: pointer;
}
.ts-grounding-item.done {
    border-color: var(--tool-c);
    background: var(--tool-bg-light);
    text-decoration: line-through;
    opacity: 0.7;
}
.ts-grounding-num {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--tool-c);
    color: #fff;
    font-size: 0.75rem;
    font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.ts-grounding-text { font-size: 0.85rem; color: #374151; line-height: 1.5; }
</style>
@endsection

@section('main')
@php
    $toolColor   = $tool['color'];
    $toolBgLight = $tool['bg'];
    $totalSteps  = count($steps);
    $stepNum     = $stepIndex + 1;
@endphp

<div class="ts-wrap"
     style="--tool-c: {{ $toolColor }}; --tool-bg-light: {{ $toolBgLight }};">

    {{-- Progress bar --}}
    <div class="ts-progress-outer">
        <div class="ts-progress-fill"
             style="width: {{ $progress }}%; background: {{ $toolColor }};"></div>
    </div>

    {{-- Tool strip --}}
    <div class="ts-tool-strip" style="background: {{ $toolBgLight }}; border-color: {{ $toolColor }}22;">
        <span class="ts-tool-strip-icon">{{ $tool['emoji'] }}</span>
        <div>
            <div class="ts-tool-strip-name">{{ $tool['title'] }}</div>
            <div class="ts-tool-strip-step">Step {{ $stepNum }} of {{ $totalSteps }}</div>
        </div>
    </div>

    <form action="{{ route('customer.tool.submit', $session->id) }}" method="POST" id="stepForm">
        @csrf
        <input type="hidden" name="step_id" value="{{ $stepId }}">
        <input type="hidden" name="response" id="responseVal" value="">

        <div class="ts-card">

            {{-- ══ STEP: tool_intro ══ --}}
            @if($stepId === 'tool_intro')
                <div class="ts-step-label">Welcome</div>
                <div class="ts-question">{{ $tool['title'] }}</div>
                <div class="ts-sub">{{ $tool['description'] }}<br><br>
                    This takes about {{ $tool['duration'] }} minutes. You can stop at any time.
                </div>
                <button type="button" class="ts-btn-continue"
                        onclick="setAndSubmit('started')">
                    Start
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:17px;height:17px">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 9l3 3m0 0l-3 3m3-3H8"/>
                    </svg>
                </button>

            {{-- ══ STEP: pre_intensity ══ --}}
            @elseif($stepId === 'pre_intensity')
                <div class="ts-step-label">Before we start</div>
                <div class="ts-question">How intense does your anxiety feel right now?</div>
                <div class="ts-sub">There are no right answers. Just notice.</div>
                <div class="ts-options">
                    @foreach(['mild'=>['😌','Mild — slight unease'],'moderate'=>['😟','Moderate — noticeably uncomfortable'],'high'=>['😰','High — hard to focus or breathe']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: breathing_exercise ══ --}}
            @elseif($stepId === 'breathing_exercise')
                <div class="ts-step-label">Breathing exercise</div>
                <div class="ts-question">Let's slow your breathing down.</div>
                <div class="ts-sub">Follow the circle — breathe in as it expands, out as it contracts.</div>
                <div class="ts-breathe-wrap">
                    <div class="ts-breathe-circle" id="breatheCircle">Breathe</div>
                    <p class="ts-breathe-label" id="breatheLabel">Breathe in... hold... breathe out...</p>
                </div>
                <button type="button" class="ts-btn-continue" id="breatheBtn"
                        onclick="setAndSubmit('done')" disabled>
                    I Feel a Little Calmer →
                </button>

            {{-- ══ STEP: grounding_prompt (5-4-3-2-1) ══ --}}
            @elseif($stepId === 'grounding_prompt')
                <div class="ts-step-label">Grounding</div>
                <div class="ts-question">Let's bring you back to this moment.</div>
                <div class="ts-sub">Tap each item as you notice it around you.</div>
                <div class="ts-grounding-items" id="groundingList">
                    @foreach(['5 things you can see','4 things you can touch','3 things you can hear','2 things you can smell','1 thing you can taste'] as $i => $item)
                    <div class="ts-grounding-item" onclick="tickGrounding(this, {{ $i + 1 }})">
                        <div class="ts-grounding-num">{{ $i + 1 }}</div>
                        <div class="ts-grounding-text">{{ $item }}</div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="ts-btn-continue" id="groundingBtn"
                        onclick="setAndSubmit('done')" disabled style="margin-top:1rem;">
                    Done →
                </button>

            {{-- ══ STEP: reassurance_line ══ --}}
            @elseif($stepId === 'reassurance_line')
                <div class="ts-step-label">A moment for you</div>
                <div class="ts-question">You are doing really well.</div>
                <div class="ts-reassurance">
                    Anxiety is your body trying to protect you. It doesn't mean something is wrong with you.
                    You took a moment to slow down — that takes courage.
                </div>
                <button type="button" class="ts-btn-continue" onclick="setAndSubmit('read')">
                    Continue →
                </button>

            {{-- ══ STEP: overwhelm_source ══ --}}
            @elseif($stepId === 'overwhelm_source')
                <div class="ts-step-label">What's going on</div>
                <div class="ts-question">What feels like too much right now?</div>
                <div class="ts-sub">Pick the one that feels most true.</div>
                <div class="ts-options">
                    @foreach(['too_many_tasks'=>['📋','Too many things to do'],'dont_know_where_to_start'=>['😵','Don\'t know where to start'],'emotional_weight'=>['💔','Emotional weight'],'everything_at_once'=>['🌊','Everything at once']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: simplify_prompt ══ --}}
            @elseif($stepId === 'simplify_prompt')
                <div class="ts-step-label">Simplify</div>
                <div class="ts-question">If you could only do one thing today, what would it be?</div>
                <div class="ts-sub">Don't overthink it. First instinct is usually right.</div>
                <textarea class="ts-textarea" id="textInput"
                          placeholder="Write anything — even one word is enough..."></textarea>
                <button type="button" class="ts-btn-continue" onclick="submitText()" style="margin-top:0.85rem;">
                    Continue →
                </button>

            {{-- ══ STEP: next_action_pick ══ --}}
            @elseif($stepId === 'next_action_pick')
                <div class="ts-step-label">Choose your next step</div>
                <div class="ts-question">What feels most doable right now?</div>
                <div class="ts-options">
                    @foreach(['start_smallest'=>['🟢','Start with the smallest task'],'take_a_break'=>['☕','Take a short break first'],'write_it_out'=>['📝','Write everything out'],'ask_for_help'=>['🤝','Ask someone for help']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: mini_plan ══ --}}
            @elseif($stepId === 'mini_plan')
                <div class="ts-step-label">Your mini plan</div>
                <div class="ts-question">Write down your one next step.</div>
                <div class="ts-sub">Keep it small. One sentence. Something you can actually do.</div>

                {{-- One-line compact input --}}
                <input type="text" id="textInput"
                       placeholder="My one next step is..."
                       style="width:100%;padding:0.75rem 0.85rem;border:2px solid #e5e7eb;
                              border-radius:0.5rem;font-size:0.9rem;color:#374151;
                              font-family:inherit;outline:none;transition:border 0.2s;
                              box-sizing:border-box;"
                       onfocus="this.style.borderColor='var(--tool-c)'"
                       onblur="this.style.borderColor='#e5e7eb'">

                {{-- Tappable suggestion chips --}}
                <div style="display:flex;flex-wrap:wrap;gap:0.45rem;margin-top:0.65rem;">
                    @foreach(['Take a 5-minute break','Email one person','Drink a glass of water','Write one task down','Step outside for 60 sec','Close one browser tab'] as $chip)
                    <button type="button"
                            onclick="document.getElementById('textInput').value='{{ $chip }}'; this.parentElement.querySelectorAll('button').forEach(b=>b.style.background=''); this.style.background='var(--tool-c)'; this.style.color='#fff'; this.style.borderColor='var(--tool-c)';"
                            style="padding:0.35rem 0.75rem;border:1.5px solid #d1d5db;
                                   border-radius:999px;font-size:0.75rem;font-weight:600;
                                   color:#374151;background:#f9fafb;cursor:pointer;
                                   transition:all 0.18s;font-family:inherit;">
                        {{ $chip }}
                    </button>
                    @endforeach
                </div>

                <button type="button" class="ts-btn-continue" onclick="submitMiniPlan()" style="margin-top:0.85rem;">
                    Save My Step →
                </button>

            {{-- ══ STEP: low_energy_blocker ══ --}}
            @elseif($stepId === 'low_energy_blocker')
                <div class="ts-step-label">What's in the way</div>
                <div class="ts-question">What feels hardest right now?</div>
                <div class="ts-options">
                    @foreach(['no_motivation'=>['😔','No motivation to start'],'tired_body'=>['😴','Physically tired'],'feeling_heavy'=>['🪨','Feeling emotionally heavy'],'dont_know_why'=>['🤷','Not sure — just stuck']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: micro_actions ══ --}}
            @elseif($stepId === 'micro_actions')
                <div class="ts-step-label">Three small options</div>
                <div class="ts-question">Pick one micro-action you can do right now.</div>
                <div class="ts-sub">These take less than 5 minutes.</div>
                <div class="ts-options">
                    @foreach(['drink_water'=>['💧','Drink a glass of water'],'stretch_2min'=>['🧘','Stretch for 2 minutes'],'step_outside'=>['🌤️','Step outside for 60 seconds'],'write_one_thing'=>['📝','Write one thing you\'re grateful for']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: micro_action_choice (confirmation) ══ --}}
            @elseif($stepId === 'micro_action_choice')
                @php $chosen = $session->data['micro_actions'] ?? 'something small'; @endphp
                <div class="ts-step-label">Go do it</div>
                <div class="ts-question">Take a moment to do your chosen action.</div>
                <div class="ts-reassurance">
                    Come back when you're done. Even one small action breaks the spell of being stuck. 💪
                </div>
                <button type="button" class="ts-btn-continue" onclick="setAndSubmit('done')">
                    I Did It →
                </button>

            {{-- ══ STEP: encouragement ══ --}}
            @elseif($stepId === 'encouragement')
                <div class="ts-step-label">Well done</div>
                <div class="ts-question">You just proved something important.</div>
                <div class="ts-reassurance">
                    Getting started is the hardest part. You did it. Even when energy is low,
                    small movements create momentum. Be proud of yourself.
                </div>
                <button type="button" class="ts-btn-continue" onclick="setAndSubmit('read')">
                    Continue →
                </button>

            {{-- ══ STEP: sensory_grounding ══ --}}
            @elseif($stepId === 'sensory_grounding')
                <div class="ts-step-label">5-4-3-2-1 Grounding</div>
                <div class="ts-question">Let's anchor you to this moment.</div>
                <div class="ts-sub">Tap each sense as you notice it.</div>
                <div class="ts-grounding-items" id="groundingList">
                    @foreach(['Name 5 things you can see right now','Feel 4 textures around or on you','Listen for 3 sounds you can hear','Notice 2 smells in the air','Find 1 taste in your mouth'] as $i => $item)
                    <div class="ts-grounding-item" onclick="tickGrounding(this, {{ $i + 1 }})">
                        <div class="ts-grounding-num">{{ $i + 1 }}</div>
                        <div class="ts-grounding-text">{{ $item }}</div>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="ts-btn-continue" id="groundingBtn"
                        onclick="setAndSubmit('done')" disabled style="margin-top:1rem;">
                    I Feel More Present →
                </button>

            {{-- ══ STEP: orientation_prompt ══ --}}
            @elseif($stepId === 'orientation_prompt')
                <div class="ts-step-label">Orient yourself</div>
                <div class="ts-question">Look around the room slowly.</div>
                <div class="ts-reassurance">
                    Name 3 things you can see. Say them aloud if you can.
                    You are here. You are safe. This moment is real.
                </div>
                <button type="button" class="ts-btn-continue" onclick="setAndSubmit('done')">
                    I Feel Grounded →
                </button>

            {{-- ══ STEP: anger_type ══ --}}
            @elseif($stepId === 'anger_type')
                <div class="ts-step-label">What's present</div>
                <div class="ts-question">What feels strongest right now?</div>
                <div class="ts-options">
                    @foreach(['frustration'=>['😤','Frustration — things aren\'t going right'],'irritation'=>['😠','Irritation — someone or something annoyed me'],'rage'=>['🔥','Rage — I feel explosive or out of control'],'hurt_anger'=>['💔','Hurt — anger that comes from pain']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: pause_release ══ --}}
            @elseif($stepId === 'pause_release')
                <div class="ts-step-label">Release</div>
                <div class="ts-question">Pause and let it move through you.</div>
                <div class="ts-reassurance">
                    Anger is energy. It doesn't need to be acted on right now —
                    it just needs to move. Take 3 deep breaths. Let your shoulders drop.
                    You don't have to react right now.
                </div>
                <div class="ts-breathe-wrap" style="padding:0.5rem 0;">
                    <div class="ts-breathe-circle" style="background:linear-gradient(135deg,#ef4444,#dc2626);">Breathe</div>
                </div>
                <button type="button" class="ts-btn-continue" onclick="setAndSubmit('done')">
                    I Feel a Little Calmer →
                </button>

            {{-- ══ STEP: help_choice ══ --}}
            @elseif($stepId === 'help_choice')
                <div class="ts-step-label">What would help</div>
                <div class="ts-question">What do you need most right now?</div>
                <div class="ts-options">
                    @foreach(['calm_down'=>['😮‍💨','Help calming down'],'understand_it'=>['🧠','Understand why I feel this way'],'write_it_out'=>['📝','Write out what happened'],'talk_to_someone'=>['💬','Talk to someone']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: route_choice ══ --}}
            @elseif($stepId === 'route_choice')
                <div class="ts-step-label">A small next step</div>
                <div class="ts-reassurance">
                    You paused when things felt charged. That is a sign of real strength.
                    Anger often carries something important underneath it — a need, a value, or a hurt.
                    You don't have to figure it all out right now.
                </div>
                <button type="button" class="ts-btn-continue" onclick="setAndSubmit('acknowledged')">
                    I Understand →
                </button>

            {{-- ══ STEP: screen_state ══ --}}
            @elseif($stepId === 'screen_state')
                <div class="ts-step-label">Right now</div>
                <div class="ts-question">What feels most true right now?</div>
                <div class="ts-options">
                    @foreach(['mindless_scrolling'=>['📱','I\'ve been mindlessly scrolling'],'cant_focus'=>['😵‍💫','I can\'t focus or concentrate'],'comparing_myself'=>['😔','I\'ve been comparing myself to others'],'time_disappeared'=>['⏳','Time disappeared and I feel worse']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: reset_action ══ --}}
            @elseif($stepId === 'reset_action')
                <div class="ts-step-label">Your reset</div>

                {{-- Before start --}}
                <div id="resetStart">
                    <div class="ts-question">Put the screen down for 60 seconds.</div>
                    <div class="ts-reassurance">
                        Look up. Look around the room. Notice the light, the temperature, the sounds.
                        You exist beyond this screen. That world is still there.
                    </div>
                    <button type="button" class="ts-btn-continue" onclick="startCountdown()" id="resetBtn">
                        Start 60-Second Reset
                    </button>
                </div>

                {{-- Countdown (phone rakho — sirf timer dikhega) --}}
                <div id="countdownDisplay" style="display:none; text-align:center; padding: 1.5rem 0;">
                    <div style="font-size:4rem;font-weight:800;color:var(--tool-c);line-height:1;" id="countdownNum">60</div>
                    <div style="font-size:0.85rem;color:#6b7280;margin-top:0.35rem;">Put your phone down. We'll beep when done.</div>
                </div>

                {{-- Done state — minimalist, no text box --}}
                <div id="resetDone" style="display:none; text-align:center; padding: 1rem 0;">
                    <div style="font-size:3rem;margin-bottom:0.75rem;">✅</div>
                    <div style="font-size:1.1rem;font-weight:800;color:#1f2937;margin-bottom:0.3rem;">Well done!</div>
                    <div style="font-size:0.85rem;color:#6b7280;margin-bottom:1.25rem;">You spent 60 seconds off-screen.</div>
                    <button type="button" class="ts-btn-continue" onclick="setAndSubmit('done')">
                        Continue →
                    </button>
                </div>

            {{-- ══ STEP: return_intention ══ --}}
            @elseif($stepId === 'return_intention')
                <div class="ts-step-label">Coming back</div>
                <div class="ts-question">What do you want to come back to instead?</div>
                <div class="ts-sub">Tap one — or type your own.</div>

                {{-- Tappable quick options --}}
                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;margin-bottom:0.75rem;">
                    @foreach(['My assignment 📚','A walk outside 🚶','Call a friend 📞','Cook something 🍳','Read a book 📖','Just rest 😴'] as $chip)
                    <button type="button"
                            onclick="document.getElementById('intentionInput').value='{{ $chip }}'; document.querySelectorAll('.intention-chip').forEach(b=>{b.style.background='#f9fafb';b.style.color='#374151';b.style.borderColor='#d1d5db';}); this.style.background='var(--tool-c)'; this.style.color='#fff'; this.style.borderColor='var(--tool-c)';"
                            class="intention-chip"
                            style="padding:0.45rem 0.85rem;border:1.5px solid #d1d5db;
                                   border-radius:999px;font-size:0.8rem;font-weight:600;
                                   color:#374151;background:#f9fafb;cursor:pointer;
                                   transition:all 0.18s;font-family:inherit;">
                        {{ $chip }}
                    </button>
                    @endforeach
                </div>

                {{-- Small single-line input for custom --}}
                <input type="text" id="intentionInput"
                       placeholder="Or type something else..."
                       style="width:100%;padding:0.7rem 0.85rem;border:2px solid #e5e7eb;
                              border-radius:0.5rem;font-size:0.88rem;color:#374151;
                              font-family:inherit;outline:none;transition:border 0.2s;
                              box-sizing:border-box;"
                       onfocus="this.style.borderColor='var(--tool-c)'"
                       onblur="this.style.borderColor='#e5e7eb'">

                <button type="button" class="ts-btn-continue" onclick="submitIntention()" style="margin-top:0.85rem;">
                    Let's go →
                </button>

            {{-- ══ STEP: post_feedback ══ --}}
            @elseif($stepId === 'post_feedback')
                <div class="ts-step-label">Check in</div>
                <div class="ts-question">How do you feel now?</div>
                <div class="ts-sub">Be honest — there's no wrong answer.</div>
                <div class="ts-options">
                    @foreach(['better'=>['😊','Better — I feel some relief'],'about_the_same'=>['😐','About the same — not much change'],'still_struggling'=>['😔','Still struggling — I need more support']] as $val => $opt)
                    <button type="button" class="ts-option" onclick="selectOpt(this, '{{ $val }}')">
                        <span class="ts-option-emoji">{{ $opt[0] }}</span>
                        <span class="ts-option-text">{{ $opt[1] }}</span>
                    </button>
                    @endforeach
                </div>

            {{-- ══ STEP: next_step_choice (handled by complete controller) ══ --}}
            @elseif($stepId === 'next_step_choice')
                <div class="ts-step-label">Almost done</div>
                <div class="ts-question">You completed this tool.</div>
                <div class="ts-sub">Your session is being saved to your dashboard.</div>
                <button type="button" class="ts-btn-continue" onclick="setAndSubmit('done')">
                    See My Results →
                </button>

            @endif

        </div>{{-- /.ts-card --}}
    </form>

</div>

<script>
// ── Generic helpers ────────────────────────────────────────────
function setAndSubmit(val) {
    document.getElementById('responseVal').value = val;
    document.getElementById('stepForm').submit();
}

function selectOpt(btn, val) {
    document.querySelectorAll('.ts-option').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    document.getElementById('responseVal').value = val;
    // Auto-submit after short delay for smooth UX
    setTimeout(() => document.getElementById('stepForm').submit(), 350);
}

function submitText() {
    const t = document.getElementById('textInput');
    document.getElementById('responseVal').value = (t ? t.value.trim() : '') || 'skipped';
    document.getElementById('stepForm').submit();
}

function submitMiniPlan() {
    const t = document.getElementById('textInput');
    document.getElementById('responseVal').value = (t ? t.value.trim() : '') || 'skipped';
    document.getElementById('stepForm').submit();
}

function submitIntention() {
    const t = document.getElementById('intentionInput');
    document.getElementById('responseVal').value = (t ? t.value.trim() : '') || 'skipped';
    document.getElementById('stepForm').submit();
}

// ── Breathing exercise — enable button after 1 cycle (8s) ─────
@if($stepId === 'breathing_exercise')
setTimeout(() => {
    const btn = document.getElementById('breatheBtn');
    if (btn) {
        btn.disabled = false;
        btn.style.opacity = '1';
    }
}, 8000);
@endif

// ── Grounding tick ────────────────────────────────────────────
let groundedCount = 0;
function tickGrounding(el, num) {
    if (el.classList.contains('done')) return;
    el.classList.add('done');
    groundedCount++;
    if (groundedCount >= 5) {
        const btn = document.getElementById('groundingBtn');
        if (btn) btn.disabled = false;
    }
}

// ── Screen reset countdown ────────────────────────────────────
@if($stepId === 'reset_action')
function playAlarm() {
    try {
        const ctx = new (window.AudioContext || window.webkitAudioContext)();
        // 3 short beeps
        [0, 0.35, 0.7].forEach(offset => {
            const osc  = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.type      = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime + offset);
            gain.gain.setValueAtTime(0.6, ctx.currentTime + offset);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + offset + 0.28);
            osc.start(ctx.currentTime + offset);
            osc.stop(ctx.currentTime + offset + 0.3);
        });
    } catch(e) { /* audio blocked — silent fallback */ }
}

function startCountdown() {
    document.getElementById('resetStart').style.display    = 'none';
    document.getElementById('countdownDisplay').style.display = 'block';
    let secs = 60;
    const el = document.getElementById('countdownNum');
    const interval = setInterval(() => {
        secs--;
        el.textContent = secs;
        if (secs <= 0) {
            clearInterval(interval);
            playAlarm();
            document.getElementById('countdownDisplay').style.display = 'none';
            document.getElementById('resetDone').style.display        = 'block';
        }
    }, 1000);
}
@endif
</script>
@endsection