@extends('homenew.template.newlayout')

@section('hero')

<!-- Hero Section -->
<section class="hero-section" style="padding: 170px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="hero-title">
                    Clarity Tool
                    <svg class="hero-title-vector" width="180" height="50" viewBox="0 0 211 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M208.755 24.9357C205.465 26.4953 198.056 30.5981 191.755 32.5065C179.923 36.9642 165.32 39.0716 154.32 36.2691C150.791 35.2042 147.852 33.4329 145.437 31.1336C147.03 28.6557 148.451 26.0863 149.533 23.3371C150.242 21.4204 150.982 19.4683 151.144 17.4194C151.267 14.9799 150.759 12.5447 150.205 10.1902C149.597 7.77449 148.864 5.27763 147.241 3.33463C144.318 -0.00648799 141.066 -0.434053 137.66 2.53013C129.531 9.42427 134.619 23.6578 140.217 30.7515C140.493 31.117 140.774 31.4582 141.065 31.8041C140.429 32.734 139.786 33.6309 139.142 34.5121C135.678 39.4003 131.333 44.6786 127.77 47.7499C117.998 56.6156 105.411 62.2012 96.0973 53.4983C89.4276 48.2814 87.9258 39.9909 86.933 30.3663C86.3262 21.569 84.0779 8.18709 72.7432 8.54293C62.677 10.0683 55.0057 17.3728 47.1847 23.293C39.4541 29.1712 32.0739 35.2675 23.437 38.4681C18.1139 40.3704 11.5387 40.7241 5.90087 40.3161C4.50501 40.2071 3.12736 39.9095 1.76361 39.5944C1.47907 39.5533 1.17002 39.6282 0.931806 39.8022C0.144928 40.3523 0.443131 41.7336 1.44264 41.848C4.60766 42.7123 7.8947 42.8004 11.1548 42.7388C14.8731 42.7104 18.6037 42.3709 22.2036 41.3894C27.4177 40.0811 32.0955 37.2876 36.567 34.3907C43.5981 29.8128 50.0486 24.4238 56.7701 19.4287C62.1442 15.2718 68.9024 11.4356 73.8397 11.4609C84.4363 12.4495 82.7999 28.2685 85.0878 39.5757C86.0444 44.3853 87.7681 49.2385 90.9555 53.0358C96.1209 58.6384 102.479 62.3068 110.296 60.7775C123.171 58.5572 133.38 47.9328 140.81 37.8096C141.676 36.6272 142.551 35.4379 143.397 34.226C148.017 38.4537 153.95 40.7356 160.38 41.0613C169.244 42.1082 178.129 40.7907 186.658 38.3487C193.687 36.292 200.608 33.8047 206.968 30.143C208.162 29.354 209.72 28.8967 210.6 27.7545C211.398 26.5144 210.245 24.7282 208.755 24.9357Z" fill="#2196F3"/>
                    </svg>
                </h1>
                <p class="hero-subtitle">When everything feels unclear, writing things down can help bring things into focus. Let's work through your thoughts one step at a time.</p>
            </div>
        </div>
    </div>
</section>

<!-- Clarity Tool Section -->
<section class="therapy-cards-section" style="padding: 20px 0 80px;">
    <div class="container">
        <form method="POST" action="{{ route('complete.tool.exercise', $tool) }}" id="clarityForm">
            @csrf
            <input type="hidden" name="words_written" id="wordsWrittenInput" value="0">
            <input type="hidden" name="time_spent" id="timeSpentInput" value="0">

            <!-- STEP 1: Brain Dump -->
            <div id="step1" class="step-section">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge">
                            <span class="badge-number">1</span>
                            <span class="badge-text">Step 1</span>
                        </div>
                        <h2 class="section-title">Write Everything On Your Mind</h2>
                        <p class="section-subtitle">There are no right or wrong answers. Just write what feels heavy right now.</p>
                    </div>
                </div>

                <!-- Timer Option -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="timer-option-card">
                            <div class="timer-toggle">
                                <label class="toggle-switch">
                                    <input type="checkbox" id="useTimer" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                                <span class="toggle-label">Use 3-minute writing timer</span>
                            </div>
                            <p class="timer-hint">A timer helps you write freely without overthinking</p>
                        </div>
                    </div>
                </div>

                <!-- Writing Area -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="writing-card" id="writingCard">
                            <!-- Timer Display -->
                            <div class="writing-timer" id="writingTimer">
                                <div class="timer-circle-mini">
                                    <svg viewBox="0 0 100 100">
                                        <circle class="timer-bg" cx="50" cy="50" r="45"/>
                                        <circle class="timer-progress" id="timerProgress" cx="50" cy="50" r="45"/>
                                    </svg>
                                    <div class="timer-text">
                                        <span id="timerMinutes">03</span>:<span id="timerSeconds">00</span>
                                    </div>
                                </div>
                                <div class="timer-controls-mini">
                                    <button type="button" class="timer-btn start" id="startTimerBtn">
                                        <i class="fas fa-play"></i> Start
                                    </button>
                                    <button type="button" class="timer-btn pause" id="pauseTimerBtn" style="display: none;">
                                        <i class="fas fa-pause"></i>
                                    </button>
                                    <button type="button" class="timer-btn reset" id="resetTimerBtn" style="display: none;">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Writing Stats -->
                            <div class="writing-stats">
                                <div class="stat-pill">
                                    <i class="fas fa-font"></i>
                                    <span id="wordCount">0</span> words
                                </div>
                                <div class="stat-pill">
                                    <i class="fas fa-clock"></i>
                                    <span id="writeTime">0:00</span>
                                </div>
                            </div>

                            <!-- Textarea -->
                            <textarea
                                name="brain_dump"
                                id="brainDumpText"
                                rows="8"
                                class="clarity-textarea"
                                placeholder="Start writing here... 

Example thoughts:
• Work deadline coming up
• Need to reply to messages
• Feeling tired and overwhelmed
• Too many things to do
• Haven't exercised in days
• Worried about finances..."
                                required
                            ></textarea>

                            <!-- Quick Prompts -->
                            <div class="quick-prompts">
                                <span class="prompts-label">Quick prompts:</span>
                                <button type="button" class="prompt-chip" data-prompt="I'm feeling overwhelmed because...">Overwhelmed</button>
                                <button type="button" class="prompt-chip" data-prompt="The things on my mind right now are...">On my mind</button>
                                <button type="button" class="prompt-chip" data-prompt="I'm worried about...">Worried</button>
                                <button type="button" class="prompt-chip" data-prompt="I need to...">Need to</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg continue-btn" id="toStep2Btn" disabled>
                            <i class="fas fa-arrow-right me-2"></i>
                            Continue to Next Step
                        </button>
                        <p class="btn-hint" id="step1Hint">Write at least a few words to continue</p>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Pick One Step -->
            <div id="step2" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge active">
                            <span class="badge-number">2</span>
                            <span class="badge-text">Step 2</span>
                        </div>
                        <h2 class="section-title">Pick One Small Step</h2>
                        <p class="section-subtitle">From everything you wrote, choose ONE small next step you can take today.</p>
                    </div>
                </div>

                <!-- Brain Dump Summary -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="summary-card">
                            <div class="summary-header">
                                <i class="fas fa-list-ul"></i>
                                <span>Your Brain Dump</span>
                                <button type="button" class="toggle-summary" id="toggleSummary">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="summary-content" id="summaryContent">
                                <p id="brainDumpSummary"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Priority Selection -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="priority-card">
                            <h4 class="priority-title">
                                <i class="fas fa-bullseye me-2"></i>
                                What's the most manageable next step?
                            </h4>
                            <p class="priority-hint">Think small. What can you do in the next 5-15 minutes?</p>

                            <!-- Suggested Actions -->
                            <div class="suggested-actions mb-4">
                                <span class="suggestions-label">Quick suggestions:</span>
                                <div class="suggestion-chips">
                                    <button type="button" class="suggestion-chip" data-action="Reply to one message">
                                        <i class="fas fa-envelope"></i> Reply to one message
                                    </button>
                                    <button type="button" class="suggestion-chip" data-action="Make a short to-do list">
                                        <i class="fas fa-list"></i> Make a to-do list
                                    </button>
                                    <button type="button" class="suggestion-chip" data-action="Take a 5-minute break">
                                        <i class="fas fa-coffee"></i> Take a 5-min break
                                    </button>
                                    <button type="button" class="suggestion-chip" data-action="Organize one small area">
                                        <i class="fas fa-box"></i> Organize one area
                                    </button>
                                </div>
                            </div>

                            <input
                                type="text"
                                name="priority_step"
                                id="priorityStepInput"
                                class="priority-input"
                                placeholder="Type your one small step here..."
                                required
                            >

                            <!-- Why Section -->
                            <div class="why-section mt-4">
                                <h5 class="why-title">
                                    <i class="fas fa-heart me-2"></i>
                                    Why does this step matter?
                                </h5>
                                <p class="why-hint">Connecting to your "why" increases motivation</p>
                                <textarea
                                    name="why_step"
                                    id="whyStepText"
                                    rows="3"
                                    class="why-textarea"
                                    placeholder="Example: It will help me feel less stressed and more in control..."
                                ></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Time Estimate -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="time-estimate-card">
                            <h5 class="time-title">
                                <i class="fas fa-hourglass-half me-2"></i>
                                How long will this take?
                            </h5>
                            <div class="time-options">
                                <label class="time-option">
                                    <input type="radio" name="time_estimate" value="5" checked>
                                    <div class="time-chip">
                                        <span class="time-value">5</span>
                                        <span class="time-unit">min</span>
                                    </div>
                                </label>
                                <label class="time-option">
                                    <input type="radio" name="time_estimate" value="15">
                                    <div class="time-chip">
                                        <span class="time-value">15</span>
                                        <span class="time-unit">min</span>
                                    </div>
                                </label>
                                <label class="time-option">
                                    <input type="radio" name="time_estimate" value="30">
                                    <div class="time-chip">
                                        <span class="time-value">30</span>
                                        <span class="time-unit">min</span>
                                    </div>
                                </label>
                                <label class="time-option">
                                    <input type="radio" name="time_estimate" value="60">
                                    <div class="time-chip">
                                        <span class="time-value">1</span>
                                        <span class="time-unit">hour</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg continue-btn" id="toStep3Btn" disabled>
                            <i class="fas fa-arrow-right me-2"></i>
                            Continue
                        </button>
                        <p class="btn-hint" id="step2Hint">Enter your priority step to continue</p>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Reflect -->
            <div id="step3" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge completed">
                            <span class="badge-number"><i class="fas fa-check"></i></span>
                            <span class="badge-text">Complete</span>
                        </div>
                        <h2 class="section-title">Sometimes clarity begins with one honest moment.</h2>
                        <p class="section-subtitle">You are doing something good for yourself.</p>
                    </div>
                </div>

                <!-- Completion Summary -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="completion-card clarity-completion">
                            <div class="completion-icon clarity-icon">
                                <i class="fas fa-brain"></i>
                            </div>
                            <h3>Taking a step is already progress.</h3>
                            <p>We are here to help you make sense of it.</p>

                            <div class="clarity-summary">
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-pencil-alt"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Words written</span>
                                        <span class="summary-value" id="finalWordCount">0</span>
                                    </div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-bullseye"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Your next step</span>
                                        <span class="summary-value priority" id="finalPriorityStep">-</span>
                                    </div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Time estimate</span>
                                        <span class="summary-value" id="finalTimeEstimate">5 min</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Reminder -->
                            <div class="action-reminder">
                                <div class="reminder-icon">
                                    <i class="fas fa-bell"></i>
                                </div>
                                <div class="reminder-content">
                                    <strong>Your Next Step:</strong>
                                    <p id="reminderStep">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feeling Selector -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="reflection-card">
                            <h4 class="reflection-title">
                                <i class="fas fa-smile me-2"></i>
                                How do you feel now?
                            </h4>

                            <div class="feeling-selector mb-4">
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="much_clearer">
                                    <div class="feeling-chip better">
                                        <span>😌</span> Much Clearer
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="slightly_clearer">
                                    <div class="feeling-chip slightly">
                                        <span>🙂</span> Slightly Clearer
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="same">
                                    <div class="feeling-chip same">
                                        <span>😐</span> About Same
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="still_overwhelmed">
                                    <div class="feeling-chip unsure">
                                        <span>😟</span> Still Overwhelmed
                                    </div>
                                </label>
                            </div>

                            <h4 class="reflection-title mt-4">
                                <i class="fas fa-pen me-2"></i>
                                Any thoughts after this exercise?
                            </h4>
                            <textarea
                                name="reflection"
                                rows="4"
                                class="reflection-textarea"
                                placeholder="What did you notice? How does it feel to have a clear next step?"
                            ></textarea>
                        </div>
                    </div>
                </div>

                <!-- Commitment Section -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="commitment-card">
                            <div class="commitment-checkbox">
                                <label class="custom-checkbox">
                                    <input type="checkbox" name="commit_to_step" value="yes">
                                    <span class="checkmark"></span>
                                    <span class="checkbox-text">I commit to doing my next step today</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="submit" class="btn btn-primary btn-lg finish-btn clarity-finish">
                            <i class="fas fa-check-circle me-2"></i>
                            Let's Look at What Might Help Next
                        </button>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-bar-container">
                <div class="progress-steps">
                    <div class="progress-step-item active" data-step="1">
                        <div class="step-dot">1</div>
                        <span>Brain Dump</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-step-item" data-step="2">
                        <div class="step-dot">2</div>
                        <span>Prioritize</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill2"></div>
                    </div>
                    <div class="progress-step-item" data-step="3">
                        <div class="step-dot">3</div>
                        <span>Reflect</span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<style>
    :root {
        --clarity-color: #2196F3;
        --clarity-light: #E3F2FD;
        --clarity-dark: #1565C0;
    }

    /* Step Badge */
    .step-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
        padding: 8px 16px;
        border-radius: 50px;
        margin-bottom: 15px;
    }

    .step-badge.active {
        background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
    }

    .step-badge.completed {
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
    }

    .badge-number {
        width: 24px;
        height: 24px;
        background: var(--clarity-color);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
    }

    .step-badge.completed .badge-number {
        background: #4CAF50;
    }

    .badge-text {
        font-size: 14px;
        font-weight: 600;
        color: #666;
    }

    /* Timer Option Card */
    .timer-option-card {
        background: #fff;
        border-radius: 15px;
        padding: 20px 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        text-align: center;
    }

    .timer-toggle {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .toggle-switch {
        position: relative;
        width: 50px;
        height: 26px;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 26px;
    }

    .toggle-slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: 0.4s;
        border-radius: 50%;
    }

    .toggle-switch input:checked + .toggle-slider {
        background: var(--clarity-color);
    }

    .toggle-switch input:checked + .toggle-slider:before {
        transform: translateX(24px);
    }

    .toggle-label {
        font-weight: 600;
        color: var(--dark);
    }

    .timer-hint {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    /* Writing Card */
    .writing-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    /* Writing Timer */
    .writing-timer {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }

    .timer-circle-mini {
        position: relative;
        width: 80px;
        height: 80px;
    }

    .timer-circle-mini svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .timer-bg {
        fill: none;
        stroke: #e8e8e8;
        stroke-width: 6;
    }

    .timer-progress {
        fill: none;
        stroke: var(--clarity-color);
        stroke-width: 6;
        stroke-linecap: round;
        stroke-dasharray: 283;
        stroke-dashoffset: 0;
        transition: stroke-dashoffset 1s linear;
    }

    .timer-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 16px;
        font-weight: 700;
        color: var(--dark);
        font-family: monospace;
    }

    .timer-controls-mini {
        display: flex;
        gap: 10px;
    }

    .timer-btn {
        padding: 10px 20px;
        border-radius: 50px;
        border: 2px solid;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .timer-btn.start {
        background: var(--clarity-color);
        border-color: var(--clarity-color);
        color: #fff;
    }

    .timer-btn.start:hover {
        background: var(--clarity-dark);
        border-color: var(--clarity-dark);
    }

    .timer-btn.pause {
        background: #FF9800;
        border-color: #FF9800;
        color: #fff;
    }

    .timer-btn.reset {
        background: #fff;
        border-color: #9E9E9E;
        color: #666;
    }

    /* Writing Stats */
    .writing-stats {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }

    .stat-pill {
        background: var(--clarity-light);
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 13px;
        color: var(--clarity-dark);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .stat-pill i {
        font-size: 12px;
    }

    /* Clarity Textarea */
    .clarity-textarea {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 20px;
        font-size: 16px;
        line-height: 1.6;
        transition: all 0.3s ease;
        resize: none;
        min-height: 200px;
    }

    .clarity-textarea:focus {
        outline: none;
        border-color: var(--clarity-color);
        box-shadow: 0 0 0 4px rgba(33, 150, 243, 0.1);
    }

    .clarity-textarea.writing-active {
        border-color: var(--clarity-color);
        background: linear-gradient(135deg, #fff 0%, #f8fbff 100%);
    }

    /* Quick Prompts */
    .quick-prompts {
        margin-top: 15px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .prompts-label {
        font-size: 13px;
        color: #888;
    }

    .prompt-chip {
        background: #f5f5f5;
        border: 1px solid #e0e0e0;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 13px;
        color: #666;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .prompt-chip:hover {
        background: var(--clarity-light);
        border-color: var(--clarity-color);
        color: var(--clarity-dark);
    }

    /* Continue Button */
    .continue-btn {
        padding: 16px 50px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: linear-gradient(135deg, var(--clarity-color) 0%, var(--clarity-dark) 100%);
        border: none;
        box-shadow: 0 4px 20px rgba(33, 150, 243, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .continue-btn:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(33, 150, 243, 0.5);
    }

    .continue-btn:disabled {
        background: #ccc;
        box-shadow: none;
        cursor: not-allowed;
    }

    .btn-hint {
        color: #888;
        font-size: 13px;
        margin-top: 10px;
    }

    .btn-hint.ready {
        color: var(--clarity-color);
        font-weight: 500;
    }

    /* Summary Card */
    .summary-card {
        background: #f8f9fa;
        border-radius: 15px;
        overflow: hidden;
    }

    .summary-header {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 15px 20px;
        background: #e9ecef;
        cursor: pointer;
    }

    .summary-header i {
        color: var(--clarity-color);
    }

    .summary-header span {
        font-weight: 600;
        color: var(--dark);
        flex-grow: 1;
    }

    .toggle-summary {
        background: none;
        border: none;
        color: #666;
        cursor: pointer;
        padding: 5px;
        transition: transform 0.3s ease;
    }

    .toggle-summary.collapsed i {
        transform: rotate(-90deg);
    }

    .summary-content {
        padding: 15px 20px;
        max-height: 150px;
        overflow-y: auto;
    }

    .summary-content p {
        margin: 0;
        color: #555;
        font-size: 14px;
        line-height: 1.6;
        white-space: pre-wrap;
    }

    /* Priority Card */
    .priority-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .priority-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 8px;
    }

    .priority-hint {
        color: #888;
        font-size: 14px;
        margin-bottom: 20px;
    }

    /* Suggested Actions */
    .suggestions-label {
        display: block;
        font-size: 13px;
        color: #888;
        margin-bottom: 10px;
    }

    .suggestion-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .suggestion-chip {
        background: #fff;
        border: 2px solid #e0e0e0;
        padding: 10px 18px;
        border-radius: 50px;
        font-size: 14px;
        color: #555;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .suggestion-chip:hover {
        border-color: var(--clarity-color);
        background: var(--clarity-light);
        color: var(--clarity-dark);
    }

    .suggestion-chip i {
        font-size: 12px;
    }

    /* Priority Input */
    .priority-input {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 18px 20px;
        font-size: 18px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .priority-input:focus {
        outline: none;
        border-color: var(--clarity-color);
        box-shadow: 0 0 0 4px rgba(33, 150, 243, 0.1);
    }

    /* Why Section */
    .why-section {
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
    }

    .why-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 5px;
    }

    .why-hint {
        color: #888;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .why-textarea {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 15px;
        font-size: 15px;
        transition: all 0.3s ease;
        resize: none;
    }

    .why-textarea:focus {
        outline: none;
        border-color: var(--clarity-color);
        box-shadow: 0 0 0 4px rgba(33, 150, 243, 0.1);
    }

    /* Time Estimate Card */
    .time-estimate-card {
        background: #fff;
        border-radius: 20px;
        padding: 25px 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        text-align: center;
    }

    .time-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 20px;
    }

    .time-options {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .time-option {
        cursor: pointer;
    }

    .time-option input {
        display: none;
    }

    .time-chip {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px 25px;
        border-radius: 15px;
        border: 2px solid #e0e0e0;
        background: #fff;
        transition: all 0.3s ease;
        min-width: 80px;
    }

    .time-chip:hover {
        border-color: var(--clarity-color);
    }

    .time-option input:checked + .time-chip {
        border-color: var(--clarity-color);
        background: var(--clarity-light);
        box-shadow: 0 4px 15px rgba(33, 150, 243, 0.2);
    }

    .time-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--dark);
    }

    .time-unit {
        font-size: 12px;
        color: #888;
        text-transform: uppercase;
    }

    /* Completion Card */
    .completion-card {
        background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
        border-radius: 25px;
        padding: 40px;
        text-align: center;
        border: 2px solid #90CAF9;
    }

    .completion-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--clarity-color) 0%, var(--clarity-dark) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 36px;
        color: #fff;
        animation: bounceIn 0.6s ease;
    }

    @keyframes bounceIn {
        0% { transform: scale(0); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }

    .completion-card h3 {
        color: var(--clarity-dark);
        font-size: 28px;
        margin-bottom: 10px;
    }

    .completion-card > p {
        color: #555;
        font-size: 16px;
        margin-bottom: 30px;
    }

    /* Clarity Summary */
    .clarity-summary {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-bottom: 25px;
    }

    .summary-item {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff;
        padding: 15px 20px;
        border-radius: 12px;
        text-align: left;
    }

    .summary-icon {
        width: 45px;
        height: 45px;
        background: var(--clarity-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--clarity-color);
        font-size: 18px;
    }

    .summary-details {
        flex-grow: 1;
    }

    .summary-label {
        display: block;
        font-size: 12px;
        color: #888;
        text-transform: uppercase;
        margin-bottom: 3px;
    }

    .summary-value {
        font-size: 16px;
        font-weight: 600;
        color: var(--dark);
    }

    .summary-value.priority {
        color: var(--clarity-dark);
    }

    /* Action Reminder */
    .action-reminder {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        border: 2px dashed var(--clarity-color);
    }

    .reminder-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FF9800;
        font-size: 20px;
    }

    .reminder-content {
        text-align: left;
    }

    .reminder-content strong {
        color: var(--dark);
        font-size: 14px;
    }

    .reminder-content p {
        margin: 5px 0 0;
        color: var(--clarity-dark);
        font-size: 16px;
        font-weight: 600;
    }

    /* Reflection Card */
    .reflection-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .reflection-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 15px;
    }

    .feeling-selector {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .feeling-option {
        cursor: pointer;
    }

    .feeling-option input {
        display: none;
    }

    .feeling-chip {
        padding: 12px 20px;
        border-radius: 50px;
        border: 2px solid #e0e0e0;
        background: #fff;
        font-size: 14px;
        font-weight: 500;
        color: #555;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .feeling-chip:hover {
        border-color: #bbb;
        transform: translateY(-2px);
    }

    .feeling-option input:checked + .feeling-chip.better {
        background: #E8F5E9;
        border-color: #4CAF50;
        color: #2E7D32;
    }

    .feeling-option input:checked + .feeling-chip.slightly {
        background: #E3F2FD;
        border-color: #2196F3;
        color: #1565C0;
    }

    .feeling-option input:checked + .feeling-chip.same {
        background: #FFF3E0;
        border-color: #FF9800;
        color: #E65100;
    }

    .feeling-option input:checked + .feeling-chip.unsure {
        background: #FFEBEE;
        border-color: #F44336;
        color: #C62828;
    }

    .reflection-textarea {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 15px 20px;
        font-size: 16px;
        transition: all 0.3s ease;
        resize: none;
    }

    .reflection-textarea:focus {
        outline: none;
        border-color: var(--clarity-color);
        box-shadow: 0 0 0 4px rgba(33, 150, 243, 0.1);
    }

    /* Commitment Card */
    .commitment-card {
        background: linear-gradient(135deg, #FFF8E1 0%, #FFECB3 100%);
        border-radius: 15px;
        padding: 25px 30px;
        border: 2px solid #FFE082;
    }

    .custom-checkbox {
        display: flex;
        align-items: center;
        gap: 15px;
        cursor: pointer;
    }

    .custom-checkbox input {
        display: none;
    }

    .checkmark {
        width: 28px;
        height: 28px;
        border: 3px solid #FFB300;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        background: #fff;
    }

    .custom-checkbox input:checked + .checkmark {
        background: #FFB300;
    }

    .custom-checkbox input:checked + .checkmark::after {
        content: '✓';
        color: #fff;
        font-weight: 700;
        font-size: 16px;
    }

    .checkbox-text {
        font-size: 16px;
        font-weight: 600;
        color: var(--dark);
    }

    /* Finish Button */
    .clarity-finish {
        padding: 18px 60px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: linear-gradient(135deg, var(--clarity-color) 0%, var(--clarity-dark) 100%);
        border: none;
        box-shadow: 0 4px 20px rgba(33, 150, 243, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .clarity-finish:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(33, 150, 243, 0.5);
    }

    /* Progress Bar */
    .progress-bar-container {
        position: relative;
        top: 35px;
        background: #fff;
        padding: 20px;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.05);
        border-radius: 20px 20px 0 0;
        margin-top: 40px;
    }

    .progress-steps {
        display: flex;
        align-items: center;
        justify-content: center;
        max-width: 500px;
        margin: 0 auto;
    }

    .progress-step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
    }

    .step-dot {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #e0e0e0;
        color: #999;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .progress-step-item.active .step-dot {
        background: linear-gradient(135deg, var(--clarity-color) 0%, var(--clarity-dark) 100%);
        color: #fff;
        box-shadow: 0 4px 15px rgba(33, 150, 243, 0.4);
    }

    .progress-step-item.completed .step-dot {
        background: linear-gradient(135deg, #4CAF50 0%, #43A047 100%);
        color: #fff;
    }

    .progress-step-item span {
        font-size: 11px;
        color: #888;
        font-weight: 500;
    }

    .progress-line-bar {
        flex: 1;
        height: 4px;
        background: #e0e0e0;
        margin: 0 10px;
        margin-bottom: 20px;
        border-radius: 2px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(135deg, var(--clarity-color) 0%, var(--clarity-dark) 100%);
        transition: width 0.5s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .writing-timer {
            flex-direction: column;
        }

        .timer-circle-mini {
            width: 100px;
            height: 100px;
        }

        .suggestion-chips {
            justify-content: center;
        }

        .time-options {
            gap: 10px;
        }

        .time-chip {
            min-width: 70px;
            padding: 12px 18px;
        }

        .time-value {
            font-size: 22px;
        }

        .feeling-selector {
            justify-content: center;
        }

        .summary-item {
            flex-direction: column;
            text-align: center;
        }

        .action-reminder {
            flex-direction: column;
            text-align: center;
        }

        .reminder-content {
            text-align: center;
        }
    }

    .therapy-cards-section {
        padding-bottom: 40px !important;
    }
</style>

<script>
    // Variables
    let timerInterval = null;
    let totalSeconds = 180; // 3 minutes
    let remainingSeconds = 180;
    let isTimerRunning = false;
    let writeStartTime = null;
    let totalWriteTime = 0;

    // DOM Elements
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const brainDumpText = document.getElementById('brainDumpText');
    const priorityStepInput = document.getElementById('priorityStepInput');
    const toStep2Btn = document.getElementById('toStep2Btn');
    const toStep3Btn = document.getElementById('toStep3Btn');
    const wordCountEl = document.getElementById('wordCount');
    const writeTimeEl = document.getElementById('writeTime');
    const timerMinutes = document.getElementById('timerMinutes');
    const timerSeconds = document.getElementById('timerSeconds');
    const timerProgress = document.getElementById('timerProgress');
    const startTimerBtn = document.getElementById('startTimerBtn');
    const pauseTimerBtn = document.getElementById('pauseTimerBtn');
    const resetTimerBtn = document.getElementById('resetTimerBtn');
    const useTimerCheckbox = document.getElementById('useTimer');
    const writingCard = document.getElementById('writingCard');
    const progressFill = document.getElementById('progressFill');
    const progressFill2 = document.getElementById('progressFill2');

    // Timer circumference
    const circumference = 2 * Math.PI * 45;
    timerProgress.style.strokeDasharray = circumference;

    // Word counter
    brainDumpText.addEventListener('input', function() {
        const text = this.value.trim();
        const wordCount = text ? text.split(/\s+/).length : 0;
        wordCountEl.textContent = wordCount;
        document.getElementById('wordsWrittenInput').value = wordCount;

        // Enable continue button if words written
        if (wordCount >= 3) {
            toStep2Btn.disabled = false;
            document.getElementById('step1Hint').textContent = 'Ready to continue!';
            document.getElementById('step1Hint').classList.add('ready');
        } else {
            toStep2Btn.disabled = true;
            document.getElementById('step1Hint').textContent = 'Write at least a few words to continue';
            document.getElementById('step1Hint').classList.remove('ready');
        }

        // Track writing time
        if (!writeStartTime && text.length > 0) {
            writeStartTime = Date.now();
            updateWriteTime();
        }
    });

    // Update write time display
    function updateWriteTime() {
        if (writeStartTime) {
            setInterval(() => {
                if (writeStartTime) {
                    const elapsed = Math.floor((Date.now() - writeStartTime) / 1000);
                    totalWriteTime = elapsed;
                    const mins = Math.floor(elapsed / 60);
                    const secs = elapsed % 60;
                    writeTimeEl.textContent = `${mins}:${secs.toString().padStart(2, '0')}`;
                    document.getElementById('timeSpentInput').value = elapsed;
                }
            }, 1000);
        }
    }

    // Timer functions
    startTimerBtn.addEventListener('click', function() {
        startTimer();
        this.style.display = 'none';
        pauseTimerBtn.style.display = 'inline-flex';
        resetTimerBtn.style.display = 'inline-flex';
        brainDumpText.classList.add('writing-active');
        brainDumpText.focus();
    });

    pauseTimerBtn.addEventListener('click', function() {
        if (isTimerRunning) {
            pauseTimer();
            this.innerHTML = '<i class="fas fa-play"></i>';
        } else {
            resumeTimer();
            this.innerHTML = '<i class="fas fa-pause"></i>';
        }
    });

    resetTimerBtn.addEventListener('click', function() {
        resetTimer();
    });

    function startTimer() {
        isTimerRunning = true;
        timerInterval = setInterval(timerTick, 1000);
    }

    function pauseTimer() {
        isTimerRunning = false;
        clearInterval(timerInterval);
    }

    function resumeTimer() {
        isTimerRunning = true;
        timerInterval = setInterval(timerTick, 1000);
    }

    function resetTimer() {
        clearInterval(timerInterval);
        isTimerRunning = false;
        remainingSeconds = totalSeconds;
        updateTimerDisplay();
        timerProgress.style.strokeDashoffset = 0;
        startTimerBtn.style.display = 'inline-flex';
        pauseTimerBtn.style.display = 'none';
        resetTimerBtn.style.display = 'none';
        pauseTimerBtn.innerHTML = '<i class="fas fa-pause"></i>';
    }

    function timerTick() {
        remainingSeconds--;
        updateTimerDisplay();
        updateTimerProgress();

        if (remainingSeconds <= 0) {
            clearInterval(timerInterval);
            isTimerRunning = false;
            showTimerComplete();
        }
    }

    function updateTimerDisplay() {
        const mins = Math.floor(remainingSeconds / 60);
        const secs = remainingSeconds % 60;
        timerMinutes.textContent = mins.toString().padStart(2, '0');
        timerSeconds.textContent = secs.toString().padStart(2, '0');
    }

    function updateTimerProgress() {
        const progress = (totalSeconds - remainingSeconds) / totalSeconds;
        const offset = circumference * (1 - progress);
        timerProgress.style.strokeDashoffset = offset;
    }

    function showTimerComplete() {
        startTimerBtn.innerHTML = '<i class="fas fa-check"></i> Done!';
        startTimerBtn.style.display = 'inline-flex';
        startTimerBtn.disabled = true;
        startTimerBtn.style.background = '#4CAF50';
        pauseTimerBtn.style.display = 'none';
        resetTimerBtn.style.display = 'none';
        brainDumpText.classList.remove('writing-active');
    }

    // Quick prompts
    document.querySelectorAll('.prompt-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            const prompt = this.dataset.prompt;
            if (brainDumpText.value) {
                brainDumpText.value += '\n' + prompt + ' ';
            } else {
                brainDumpText.value = prompt + ' ';
            }
            brainDumpText.focus();
            brainDumpText.dispatchEvent(new Event('input'));
        });
    });

    // Suggestion chips
    document.querySelectorAll('.suggestion-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            priorityStepInput.value = this.dataset.action;
            priorityStepInput.dispatchEvent(new Event('input'));
        });
    });

    // Priority input validation
    priorityStepInput.addEventListener('input', function() {
        if (this.value.trim().length >= 3) {
            toStep3Btn.disabled = false;
            document.getElementById('step2Hint').textContent = 'Ready to continue!';
            document.getElementById('step2Hint').classList.add('ready');
        } else {
            toStep3Btn.disabled = true;
            document.getElementById('step2Hint').textContent = 'Enter your priority step to continue';
            document.getElementById('step2Hint').classList.remove('ready');
        }
    });

    // Toggle summary
    document.getElementById('toggleSummary').addEventListener('click', function() {
        const content = document.getElementById('summaryContent');
        this.classList.toggle('collapsed');
        if (content.style.display === 'none') {
            content.style.display = 'block';
        } else {
            content.style.display = 'none';
        }
    });

    // Step navigation
    toStep2Btn.addEventListener('click', function() {
        // Show brain dump in summary
        document.getElementById('brainDumpSummary').textContent = brainDumpText.value;

        // Switch steps
        step1.style.display = 'none';
        step2.style.display = 'block';

        // Update progress
        document.querySelector('[data-step="1"]').classList.remove('active');
        document.querySelector('[data-step="1"]').classList.add('completed');
        document.querySelector('[data-step="2"]').classList.add('active');
        progressFill.style.width = '100%';

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    toStep3Btn.addEventListener('click', function() {
        // Update completion summary
        document.getElementById('finalWordCount').textContent = wordCountEl.textContent;
        document.getElementById('finalPriorityStep').textContent = priorityStepInput.value;
        document.getElementById('reminderStep').textContent = priorityStepInput.value;

        // Get time estimate
        const timeEstimate = document.querySelector('input[name="time_estimate"]:checked');
        if (timeEstimate) {
            const val = timeEstimate.value;
            document.getElementById('finalTimeEstimate').textContent = val === '60' ? '1 hour' : val + ' min';
        }

        // Switch steps
        step2.style.display = 'none';
        step3.style.display = 'block';

        // Update progress
        document.querySelector('[data-step="2"]').classList.remove('active');
        document.querySelector('[data-step="2"]').classList.add('completed');
        document.querySelector('[data-step="3"]').classList.add('active');
        progressFill2.style.width = '100%';

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Timer toggle
    useTimerCheckbox.addEventListener('change', function() {
        const timerSection = document.getElementById('writingTimer');
        if (this.checked) {
            timerSection.style.display = 'flex';
        } else {
            timerSection.style.display = 'none';
            resetTimer();
        }
    });
</script>

@endsection