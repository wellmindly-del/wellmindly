@extends('homenew.template.newlayout')

@section('hero')

<!-- Hero Section -->
<section class="hero-section" style="padding: 170px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="hero-title">
                    Mindfulness Check-in
                    <svg class="hero-title-vector" width="180" height="50" viewBox="0 0 211 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M208.755 24.9357C205.465 26.4953 198.056 30.5981 191.755 32.5065C179.923 36.9642 165.32 39.0716 154.32 36.2691C150.791 35.2042 147.852 33.4329 145.437 31.1336C147.03 28.6557 148.451 26.0863 149.533 23.3371C150.242 21.4204 150.982 19.4683 151.144 17.4194C151.267 14.9799 150.759 12.5447 150.205 10.1902C149.597 7.77449 148.864 5.27763 147.241 3.33463C144.318 -0.00648799 141.066 -0.434053 137.66 2.53013C129.531 9.42427 134.619 23.6578 140.217 30.7515C140.493 31.117 140.774 31.4582 141.065 31.8041C140.429 32.734 139.786 33.6309 139.142 34.5121C135.678 39.4003 131.333 44.6786 127.77 47.7499C117.998 56.6156 105.411 62.2012 96.0973 53.4983C89.4276 48.2814 87.9258 39.9909 86.933 30.3663C86.3262 21.569 84.0779 8.18709 72.7432 8.54293C62.677 10.0683 55.0057 17.3728 47.1847 23.293C39.4541 29.1712 32.0739 35.2675 23.437 38.4681C18.1139 40.3704 11.5387 40.7241 5.90087 40.3161C4.50501 40.2071 3.12736 39.9095 1.76361 39.5944C1.47907 39.5533 1.17002 39.6282 0.931806 39.8022C0.144928 40.3523 0.443131 41.7336 1.44264 41.848C4.60766 42.7123 7.8947 42.8004 11.1548 42.7388C14.8731 42.7104 18.6037 42.3709 22.2036 41.3894C27.4177 40.0811 32.0955 37.2876 36.567 34.3907C43.5981 29.8128 50.0486 24.4238 56.7701 19.4287C62.1442 15.2718 68.9024 11.4356 73.8397 11.4609C84.4363 12.4495 82.7999 28.2685 85.0878 39.5757C86.0444 44.3853 87.7681 49.2385 90.9555 53.0358C96.1209 58.6384 102.479 62.3068 110.296 60.7775C123.171 58.5572 133.38 47.9328 140.81 37.8096C141.676 36.6272 142.551 35.4379 143.397 34.226C148.017 38.4537 153.95 40.7356 160.38 41.0613C169.244 42.1082 178.129 40.7907 186.658 38.3487C193.687 36.292 200.608 33.8047 206.968 30.143C208.162 29.354 209.72 28.8967 210.6 27.7545C211.398 26.5144 210.245 24.7282 208.755 24.9357Z" fill="#7C4DFF"/>
                    </svg>
                </h1>
                <p class="hero-subtitle">Take a short pause and reconnect with how you feel right now. This quick check-in helps your mind slow down and find a little more clarity.</p>
            </div>
        </div>
    </div>
</section>

<!-- Mindfulness Tool Section -->
<section class="therapy-cards-section" style="padding: 20px 0 80px;">
    <div class="container">
        <form method="POST" action="{{ route('complete.tool.exercise', $tool) }}" id="mindfulnessForm">
            @csrf
            <input type="hidden" name="time_spent" id="timeSpentInput" value="0">
            <input type="hidden" name="breaths_completed" id="breathsCompletedInput" value="0">

            <!-- STEP 1: Pause and Breathe -->
            <div id="step1" class="step-section">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge">
                            <span class="badge-number">1</span>
                            <span class="badge-text">Step 1</span>
                        </div>
                        <h2 class="section-title">Pause and Breathe</h2>
                        <p class="section-subtitle">Follow this calming breathing pattern at your own pace</p>
                    </div>
                </div>

                <!-- Current State Check -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="state-card">
                            <h4 class="state-title">
                                <i class="fas fa-heart-pulse me-2"></i>
                                How are you feeling right now?
                            </h4>
                            <div class="state-options">
                                <label class="state-option">
                                    <input type="radio" name="feeling_before" value="anxious">
                                    <div class="state-chip">
                                        <span class="state-emoji">😰</span>
                                        <span class="state-label">Anxious</span>
                                    </div>
                                </label>
                                <label class="state-option">
                                    <input type="radio" name="feeling_before" value="stressed">
                                    <div class="state-chip">
                                        <span class="state-emoji">😓</span>
                                        <span class="state-label">Stressed</span>
                                    </div>
                                </label>
                                <label class="state-option">
                                    <input type="radio" name="feeling_before" value="scattered">
                                    <div class="state-chip">
                                        <span class="state-emoji">🌀</span>
                                        <span class="state-label">Scattered</span>
                                    </div>
                                </label>
                                <label class="state-option">
                                    <input type="radio" name="feeling_before" value="tired">
                                    <div class="state-chip">
                                        <span class="state-emoji">😴</span>
                                        <span class="state-label">Tired</span>
                                    </div>
                                </label>
                                <label class="state-option">
                                    <input type="radio" name="feeling_before" value="okay">
                                    <div class="state-chip">
                                        <span class="state-emoji">😊</span>
                                        <span class="state-label">Okay</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Breathing Exercise -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="breathing-card">
                            <h4 class="breathing-title">
                                <i class="fas fa-wind me-2"></i>
                                4-2-6 Breathing Exercise
                            </h4>
                            <p class="breathing-hint">Follow 5 breath cycles to help your body settle</p>

                            <!-- Breathing Animation -->
                            <div class="breathing-container">
                                <div class="breathing-circle" id="breathingCircle">
                                    <div class="breathing-inner">
                                        <div class="breath-phase" id="breathPhase">Ready</div>
                                        <div class="breath-timer" id="breathTimer">0</div>
                                    </div>
                                    <div class="breathing-ring"></div>
                                </div>

                                <div class="breathing-progress">
                                    <div class="breath-dots">
                                        <span class="breath-dot" data-breath="1"></span>
                                        <span class="breath-dot" data-breath="2"></span>
                                        <span class="breath-dot" data-breath="3"></span>
                                        <span class="breath-dot" data-breath="4"></span>
                                        <span class="breath-dot" data-breath="5"></span>
                                    </div>
                                    <div class="breath-count-text">
                                        <span id="currentBreath">0</span> of 5 breaths
                                    </div>
                                </div>

                                <div class="breathing-controls">
                                    <button type="button" class="breathing-start-btn" id="startBreathingBtn">
                                        <i class="fas fa-play"></i>
                                        <span>Start Breathing</span>
                                    </button>
                                    <button type="button" class="breathing-pause-btn" id="pauseBreathingBtn" style="display: none;">
                                        <i class="fas fa-pause"></i>
                                    </button>
                                    <button type="button" class="breathing-reset-btn" id="resetBreathingBtn" style="display: none;">
                                        <i class="fas fa-redo"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Breathing Instructions -->
                            <div class="breathing-instructions">
                                <div class="instruction-item">
                                    <div class="instruction-icon inhale">
                                        <i class="fas fa-arrow-down"></i>
                                    </div>
                                    <div class="instruction-text">
                                        <strong>Inhale</strong>
                                        <span>4 seconds through nose</span>
                                    </div>
                                </div>
                                <div class="instruction-item">
                                    <div class="instruction-icon hold">
                                        <i class="fas fa-pause"></i>
                                    </div>
                                    <div class="instruction-text">
                                        <strong>Hold</strong>
                                        <span>2 seconds</span>
                                    </div>
                                </div>
                                <div class="instruction-item">
                                    <div class="instruction-icon exhale">
                                        <i class="fas fa-arrow-up"></i>
                                    </div>
                                    <div class="instruction-text">
                                        <strong>Exhale</strong>
                                        <span>6 seconds through mouth</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg continue-btn" id="toStep2Btn" disabled>
                            <i class="fas fa-arrow-right me-2"></i>
                            Continue to Grounding
                        </button>
                        <p class="btn-hint" id="step1Hint">Complete at least 3 breaths to continue</p>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Notice Your Surroundings -->
            <div id="step2" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge active">
                            <span class="badge-number">2</span>
                            <span class="badge-text">Step 2</span>
                        </div>
                        <h2 class="section-title">Notice Your Surroundings</h2>
                        <p class="section-subtitle">Ground yourself in the present moment using your senses</p>
                    </div>
                </div>

                <!-- Grounding Exercise -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="grounding-card">
                            <h4 class="grounding-title">
                                <i class="fas fa-eye me-2"></i>
                                3-2-1 Grounding Exercise
                            </h4>
                            <p class="grounding-hint">Take a moment to observe what's around you right now</p>

                            <!-- SEE - 3 Things -->
                            <div class="sense-section">
                                <div class="sense-header">
                                    <div class="sense-icon see">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <div class="sense-info">
                                        <h5>Name 3 things you can SEE</h5>
                                        <p>Look around and notice objects, colors, or movements</p>
                                    </div>
                                    <div class="sense-count">
                                        <span id="seeCount">0</span>/3
                                    </div>
                                </div>
                                <div class="sense-inputs">
                                    <input type="text" name="see_1" class="sense-input see-input" placeholder="I see...">
                                    <input type="text" name="see_2" class="sense-input see-input" placeholder="I see...">
                                    <input type="text" name="see_3" class="sense-input see-input" placeholder="I see...">
                                </div>
                            </div>

                            <!-- HEAR - 2 Things -->
                            <div class="sense-section">
                                <div class="sense-header">
                                    <div class="sense-icon hear">
                                        <i class="fas fa-volume-up"></i>
                                    </div>
                                    <div class="sense-info">
                                        <h5>Notice 2 sounds you can HEAR</h5>
                                        <p>Close your eyes briefly and listen</p>
                                    </div>
                                    <div class="sense-count">
                                        <span id="hearCount">0</span>/2
                                    </div>
                                </div>
                                <div class="sense-inputs">
                                    <input type="text" name="hear_1" class="sense-input hear-input" placeholder="I hear...">
                                    <input type="text" name="hear_2" class="sense-input hear-input" placeholder="I hear...">
                                </div>
                            </div>

                            <!-- FEEL - 1 Thing -->
                            <div class="sense-section">
                                <div class="sense-header">
                                    <div class="sense-icon feel">
                                        <i class="fas fa-hand-paper"></i>
                                    </div>
                                    <div class="sense-info">
                                        <h5>Focus on 1 physical SENSATION</h5>
                                        <p>Notice something in your body right now</p>
                                    </div>
                                    <div class="sense-count">
                                        <span id="feelCount">0</span>/1
                                    </div>
                                </div>
                                <div class="sense-inputs">
                                    <input type="text" name="feel_1" class="sense-input feel-input" placeholder="I feel...">
                                </div>
                                <div class="sense-suggestions">
                                    <span class="suggestion-label">Suggestions:</span>
                                    <button type="button" class="suggestion-chip" data-target="feel" data-text="my feet on the floor">Feet on floor</button>
                                    <button type="button" class="suggestion-chip" data-target="feel" data-text="the chair supporting me">Chair support</button>
                                    <button type="button" class="suggestion-chip" data-target="feel" data-text="my hands in my lap">Hands in lap</button>
                                    <button type="button" class="suggestion-chip" data-target="feel" data-text="air on my skin">Air on skin</button>
                                </div>
                            </div>

                            <!-- Grounding Progress -->
                            <div class="grounding-progress">
                                <div class="progress-info">
                                    <span id="groundingCompleted">0</span> of 6 senses noted
                                </div>
                                <div class="progress-bar-mini">
                                    <div class="progress-fill-mini" id="groundingProgress"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg continue-btn" id="toStep3Btn" disabled>
                            <i class="fas fa-arrow-right me-2"></i>
                            Continue to Intention
                        </button>
                        <p class="btn-hint" id="step2Hint">Complete at least 3 observations to continue</p>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Set an Intention -->
            <div id="step3" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge active">
                            <span class="badge-number">3</span>
                            <span class="badge-text">Step 3</span>
                        </div>
                        <h2 class="section-title">Set a Small Intention</h2>
                        <p class="section-subtitle">Before moving on, choose one mindful intention for the next hour</p>
                    </div>
                </div>

                <!-- Intention Setting -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="intention-card">
                            <h4 class="intention-title">
                                <i class="fas fa-seedling me-2"></i>
                                What's your intention?
                            </h4>
                            <p class="intention-hint">A simple, achievable focus for the near future</p>

                            <!-- Intention Suggestions -->
                            <div class="intention-suggestions mb-4">
                                <span class="suggestions-label">Quick intentions:</span>
                                <div class="intention-chips">
                                    <button type="button" class="intention-chip" data-intention="I will focus on one task at a time">
                                        <i class="fas fa-bullseye"></i> One task at a time
                                    </button>
                                    <button type="button" class="intention-chip" data-intention="I will take a mindful pause before reacting">
                                        <i class="fas fa-pause"></i> Pause before reacting
                                    </button>
                                    <button type="button" class="intention-chip" data-intention="I will be kind to myself today">
                                        <i class="fas fa-heart"></i> Be kind to myself
                                    </button>
                                    <button type="button" class="intention-chip" data-intention="I will stay present in conversations">
                                        <i class="fas fa-comments"></i> Stay present
                                    </button>
                                    <button type="button" class="intention-chip" data-intention="I will notice moments of calm">
                                        <i class="fas fa-peace"></i> Notice calm moments
                                    </button>
                                    <button type="button" class="intention-chip" data-intention="I will take breaks when I need them">
                                        <i class="fas fa-coffee"></i> Take breaks
                                    </button>
                                </div>
                            </div>

                            <textarea
                                name="intention"
                                id="intentionText"
                                rows="4"
                                class="intention-textarea"
                                placeholder="Write your intention here...

Example: I will approach the next hour with patience and focus on what matters most right now."
                            ></textarea>

                            <!-- Intention Timer -->
                            <div class="intention-duration">
                                <h5 class="duration-title">
                                    <i class="fas fa-clock me-2"></i>
                                    How long will you hold this intention?
                                </h5>
                                <div class="duration-options">
                                    <label class="duration-option">
                                        <input type="radio" name="intention_duration" value="30" checked>
                                        <div class="duration-chip">
                                            <span class="duration-value">30</span>
                                            <span class="duration-unit">min</span>
                                        </div>
                                    </label>
                                    <label class="duration-option">
                                        <input type="radio" name="intention_duration" value="60">
                                        <div class="duration-chip">
                                            <span class="duration-value">1</span>
                                            <span class="duration-unit">hour</span>
                                        </div>
                                    </label>
                                    <label class="duration-option">
                                        <input type="radio" name="intention_duration" value="120">
                                        <div class="duration-chip">
                                            <span class="duration-value">2</span>
                                            <span class="duration-unit">hours</span>
                                        </div>
                                    </label>
                                    <label class="duration-option">
                                        <input type="radio" name="intention_duration" value="day">
                                        <div class="duration-chip">
                                            <span class="duration-value">All</span>
                                            <span class="duration-unit">day</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg continue-btn" id="toStep4Btn" disabled>
                            <i class="fas fa-arrow-right me-2"></i>
                            Complete Check-in
                        </button>
                        <p class="btn-hint" id="step3Hint">Set your intention to continue</p>
                    </div>
                </div>
            </div>

            <!-- STEP 4: Completion -->
            <div id="step4" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge completed">
                            <span class="badge-number"><i class="fas fa-check"></i></span>
                            <span class="badge-text">Complete</span>
                        </div>
                        <h2 class="section-title">You have taken an important step.</h2>
                        <p class="section-subtitle">Taking a moment to understand how you feel is meaningful.</p>
                    </div>
                </div>

                <!-- Completion Summary -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="completion-card mindful-completion">
                            <div class="completion-icon mindful-icon">
                                <i class="fas fa-spa"></i>
                            </div>
                            <h3>Small pauses can change a lot.</h3>
                            <p>You are doing something good for yourself.</p>

                            <div class="mindful-summary">
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-wind"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Breaths taken</span>
                                        <span class="summary-value" id="finalBreathCount">0</span>
                                    </div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Senses grounded</span>
                                        <span class="summary-value" id="finalGroundingCount">0</span>
                                    </div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Time spent</span>
                                        <span class="summary-value" id="finalTimeSpent">0:00</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Intention Reminder -->
                            <div class="intention-reminder">
                                <div class="reminder-icon">
                                    <i class="fas fa-seedling"></i>
                                </div>
                                <div class="reminder-content">
                                    <strong>Your Intention:</strong>
                                    <p id="reminderIntention">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feeling After -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="reflection-card">
                            <h4 class="reflection-title">
                                <i class="fas fa-smile me-2"></i>
                                How do you feel now?
                            </h4>

                            <div class="feeling-selector mb-4">
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="calm">
                                    <div class="feeling-chip calm">
                                        <span>😌</span> Calm
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="centered">
                                    <div class="feeling-chip centered">
                                        <span>🧘</span> Centered
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="refreshed">
                                    <div class="feeling-chip refreshed">
                                        <span>✨</span> Refreshed
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="slightly_better">
                                    <div class="feeling-chip slightly">
                                        <span>🙂</span> Slightly Better
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="same">
                                    <div class="feeling-chip same">
                                        <span>😐</span> About Same
                                    </div>
                                </label>
                            </div>

                            <h4 class="reflection-title mt-4">
                                <i class="fas fa-pen me-2"></i>
                                Any thoughts about this moment?
                            </h4>
                            <textarea
                                name="reflection"
                                rows="4"
                                class="reflection-textarea"
                                placeholder="What did you notice? How does it feel to pause and be present?"
                            ></textarea>
                        </div>
                    </div>
                </div>

                <!-- Mindfulness Reminder -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="reminder-card">
                            <div class="reminder-checkbox">
                                <label class="custom-checkbox">
                                    <input type="checkbox" name="set_reminder" value="yes">
                                    <span class="checkmark"></span>
                                    <span class="checkbox-text">Remind me to check in again later</span>
                                </label>
                            </div>
                            <p class="reminder-hint">You are not alone in feeling this way. We are here to help you make sense of it.</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="submit" class="btn btn-primary btn-lg finish-btn mindful-finish">
                            <i class="fas fa-check-circle me-2"></i>
                            See What Might Help Next
                        </button>
                        <p class="mt-3">
                            <a href="{{ route('customer.dashboard') }}" class="text-muted">
                                <i class="fas fa-home me-1"></i> Return to Dashboard
                            </a>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-bar-container">
                <div class="progress-steps">
                    <div class="progress-step-item active" data-step="1">
                        <div class="step-dot">1</div>
                        <span>Breathe</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-step-item" data-step="2">
                        <div class="step-dot">2</div>
                        <span>Ground</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill2"></div>
                    </div>
                    <div class="progress-step-item" data-step="3">
                        <div class="step-dot">3</div>
                        <span>Intend</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill3"></div>
                    </div>
                    <div class="progress-step-item" data-step="4">
                        <div class="step-dot">4</div>
                        <span>Complete</span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<style>
    :root {
        --mindful-color: #7C4DFF;
        --mindful-light: #EDE7F6;
        --mindful-dark: #5E35B1;
        --mindful-gradient: linear-gradient(135deg, #7C4DFF 0%, #651FFF 100%);
        --calm-green: #4CAF50;
        --calm-green-light: #E8F5E9;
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
        background: linear-gradient(135deg, #EDE7F6 0%, #D1C4E9 100%);
    }

    .step-badge.completed {
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
    }

    .badge-number {
        width: 24px;
        height: 24px;
        background: var(--mindful-color);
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

    /* State Card */
    .state-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .state-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 20px;
    }

    .state-options {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .state-option {
        cursor: pointer;
    }

    .state-option input {
        display: none;
    }

    .state-chip {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px 20px;
        border-radius: 15px;
        border: 2px solid #e0e0e0;
        background: #fff;
        transition: all 0.3s ease;
        min-width: 90px;
    }

    .state-chip:hover {
        border-color: var(--mindful-color);
        transform: translateY(-3px);
    }

    .state-option input:checked + .state-chip {
        background: var(--mindful-light);
        border-color: var(--mindful-color);
        box-shadow: 0 4px 15px rgba(124, 77, 255, 0.2);
    }

    .state-emoji {
        font-size: 28px;
        margin-bottom: 5px;
    }

    .state-label {
        font-size: 13px;
        color: #666;
        font-weight: 500;
    }

    /* Breathing Card */
    .breathing-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .breathing-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 5px;
        text-align: center;
    }

    .breathing-hint {
        color: #888;
        font-size: 14px;
        margin-bottom: 30px;
        text-align: center;
    }

    /* Breathing Container */
    .breathing-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 30px 0;
    }

    /* Breathing Circle */
    .breathing-circle {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: linear-gradient(135deg, #EDE7F6 0%, #D1C4E9 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        transition: transform 4s ease-in-out;
    }

    .breathing-circle.inhale {
        transform: scale(1.3);
        background: linear-gradient(135deg, #D1C4E9 0%, #B39DDB 100%);
    }

    .breathing-circle.hold {
        transform: scale(1.3);
    }

    .breathing-circle.exhale {
        transform: scale(1);
        background: linear-gradient(135deg, #EDE7F6 0%, #D1C4E9 100%);
    }

    .breathing-inner {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        background: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .breath-phase {
        font-size: 18px;
        font-weight: 600;
        color: var(--mindful-dark);
        margin-bottom: 5px;
    }

    .breath-timer {
        font-size: 36px;
        font-weight: 700;
        color: var(--mindful-color);
        font-family: monospace;
    }

    .breathing-ring {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 4px solid var(--mindful-color);
        opacity: 0.3;
    }

    /* Breathing Progress */
    .breathing-progress {
        margin-top: 40px;
        text-align: center;
    }

    .breath-dots {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-bottom: 10px;
    }

    .breath-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #e0e0e0;
        transition: all 0.3s ease;
    }

    .breath-dot.completed {
        background: var(--mindful-color);
        box-shadow: 0 2px 8px rgba(124, 77, 255, 0.4);
    }

    .breath-dot.active {
        background: var(--mindful-color);
        animation: pulse 1s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }

    .breath-count-text {
        font-size: 14px;
        color: #888;
    }

    /* Breathing Controls */
    .breathing-controls {
        margin-top: 25px;
        display: flex;
        gap: 12px;
    }

    .breathing-start-btn {
        background: var(--mindful-gradient);
        border: none;
        color: #fff;
        padding: 14px 30px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(124, 77, 255, 0.3);
    }

    .breathing-start-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(124, 77, 255, 0.4);
    }

    .breathing-pause-btn,
    .breathing-reset-btn {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        border: 2px solid;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 18px;
    }

    .breathing-pause-btn {
        background: #FFF3E0;
        border-color: #FF9800;
        color: #FF9800;
    }

    .breathing-reset-btn {
        background: #f5f5f5;
        border-color: #9E9E9E;
        color: #666;
    }

    /* Breathing Instructions */
    .breathing-instructions {
        display: flex;
        justify-content: center;
        gap: 30px;
        margin-top: 30px;
        padding-top: 25px;
        border-top: 2px solid #f0f0f0;
        flex-wrap: wrap;
    }

    .instruction-item {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .instruction-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .instruction-icon.inhale {
        background: #E3F2FD;
        color: #2196F3;
    }

    .instruction-icon.hold {
        background: #FFF3E0;
        color: #FF9800;
    }

    .instruction-icon.exhale {
        background: #E8F5E9;
        color: #4CAF50;
    }

    .instruction-text {
        text-align: left;
    }

    .instruction-text strong {
        display: block;
        font-size: 14px;
        color: var(--dark);
    }

    .instruction-text span {
        font-size: 12px;
        color: #888;
    }

    /* Continue Button */
    .continue-btn {
        padding: 16px 50px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: var(--mindful-gradient);
        border: none;
        box-shadow: 0 4px 20px rgba(124, 77, 255, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .continue-btn:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(124, 77, 255, 0.5);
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
        color: var(--mindful-color);
        font-weight: 500;
    }

    /* Grounding Card */
    .grounding-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .grounding-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 5px;
    }

    .grounding-hint {
        color: #888;
        font-size: 14px;
        margin-bottom: 25px;
    }

    /* Sense Section */
    .sense-section {
        margin-bottom: 25px;
        padding: 20px;
        border-radius: 15px;
        background: #f9f9f9;
        transition: all 0.3s ease;
    }

    .sense-section.completed {
        background: var(--calm-green-light);
        border: 2px solid var(--calm-green);
    }

    .sense-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .sense-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .sense-icon.see {
        background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
        color: #1976D2;
    }

    .sense-icon.hear {
        background: linear-gradient(135deg, #F3E5F5 0%, #E1BEE7 100%);
        color: #7B1FA2;
    }

    .sense-icon.feel {
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
        color: #388E3C;
    }

    .sense-info {
        flex-grow: 1;
    }

    .sense-info h5 {
        margin: 0 0 3px 0;
        color: var(--dark);
        font-size: 16px;
    }

    .sense-info p {
        margin: 0;
        color: #888;
        font-size: 13px;
    }

    .sense-count {
        background: var(--mindful-light);
        color: var(--mindful-dark);
        padding: 8px 15px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
    }

    .sense-inputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .sense-input {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #fff;
    }

    .sense-input:focus {
        outline: none;
        border-color: var(--mindful-color);
        box-shadow: 0 0 0 4px rgba(124, 77, 255, 0.1);
    }

    .sense-input.filled {
        border-color: var(--calm-green);
        background: #fafff9;
    }

    /* Sense Suggestions */
    .sense-suggestions {
        margin-top: 12px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }

    .suggestion-label {
        font-size: 12px;
        color: #888;
    }

    .suggestion-chip {
        background: #fff;
        border: 1px solid #e0e0e0;
        padding: 6px 12px;
        border-radius: 50px;
        font-size: 12px;
        color: #666;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .suggestion-chip:hover {
        background: var(--mindful-light);
        border-color: var(--mindful-color);
        color: var(--mindful-dark);
    }

    /* Grounding Progress */
    .grounding-progress {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
    }

    .progress-info {
        font-size: 14px;
        color: #666;
        margin-bottom: 10px;
    }

    .progress-bar-mini {
        height: 8px;
        background: #e0e0e0;
        border-radius: 4px;
        overflow: hidden;
    }

    .progress-fill-mini {
        height: 100%;
        width: 0%;
        background: var(--mindful-gradient);
        transition: width 0.5s ease;
        border-radius: 4px;
    }

    /* Intention Card */
    .intention-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .intention-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 5px;
    }

    .intention-hint {
        color: #888;
        font-size: 14px;
        margin-bottom: 20px;
    }

    /* Intention Suggestions */
    .suggestions-label {
        display: block;
        font-size: 13px;
        color: #888;
        margin-bottom: 10px;
    }

    .intention-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .intention-chip {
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

    .intention-chip:hover {
        border-color: var(--mindful-color);
        background: var(--mindful-light);
        color: var(--mindful-dark);
    }

    .intention-chip i {
        font-size: 12px;
    }

    .intention-textarea {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 18px 20px;
        font-size: 16px;
        line-height: 1.6;
        transition: all 0.3s ease;
        resize: none;
    }

    .intention-textarea:focus {
        outline: none;
        border-color: var(--mindful-color);
        box-shadow: 0 0 0 4px rgba(124, 77, 255, 0.1);
    }

    /* Intention Duration */
    .intention-duration {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
    }

    .duration-title {
        color: #555;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .duration-options {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .duration-option {
        cursor: pointer;
    }

    .duration-option input {
        display: none;
    }

    .duration-chip {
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

    .duration-chip:hover {
        border-color: var(--mindful-color);
    }

    .duration-option input:checked + .duration-chip {
        border-color: var(--mindful-color);
        background: var(--mindful-light);
        box-shadow: 0 4px 15px rgba(124, 77, 255, 0.2);
    }

    .duration-value {
        font-size: 24px;
        font-weight: 700;
        color: var(--dark);
    }

    .duration-unit {
        font-size: 12px;
        color: #888;
        text-transform: uppercase;
    }

    /* Completion Card */
    .completion-card {
        background: linear-gradient(135deg, #EDE7F6 0%, #D1C4E9 100%);
        border-radius: 25px;
        padding: 40px;
        text-align: center;
        border: 2px solid #B39DDB;
    }

    .completion-icon {
        width: 80px;
        height: 80px;
        background: var(--mindful-gradient);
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
        color: var(--mindful-dark);
        font-size: 28px;
        margin-bottom: 10px;
    }

    .completion-card > p {
        color: #555;
        font-size: 16px;
        margin-bottom: 30px;
    }

    /* Mindful Summary */
    .mindful-summary {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .summary-item {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #fff;
        padding: 15px 25px;
        border-radius: 15px;
    }

    .summary-icon {
        width: 45px;
        height: 45px;
        background: var(--mindful-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--mindful-color);
        font-size: 18px;
    }

    .summary-details {
        display: flex;
        flex-direction: column;
        text-align: left;
    }

    .summary-label {
        font-size: 12px;
        color: #888;
        text-transform: uppercase;
    }

    .summary-value {
        font-size: 18px;
        font-weight: 700;
        color: var(--dark);
    }

    /* Intention Reminder */
    .intention-reminder {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        border: 2px dashed var(--mindful-color);
    }

    .reminder-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4CAF50;
        font-size: 20px;
        flex-shrink: 0;
    }

    .reminder-content {
        text-align: left;
        flex-grow: 1;
    }

    .reminder-content strong {
        color: var(--dark);
        font-size: 14px;
    }

    .reminder-content p {
        margin: 5px 0 0;
        color: var(--mindful-dark);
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

    /* Feeling Selector */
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

    .feeling-option input:checked + .feeling-chip.calm {
        background: #E8F5E9;
        border-color: #4CAF50;
        color: #2E7D32;
    }

    .feeling-option input:checked + .feeling-chip.centered {
        background: #EDE7F6;
        border-color: #7C4DFF;
        color: #5E35B1;
    }

    .feeling-option input:checked + .feeling-chip.refreshed {
        background: #E3F2FD;
        border-color: #2196F3;
        color: #1565C0;
    }

    .feeling-option input:checked + .feeling-chip.slightly {
        background: #FFF3E0;
        border-color: #FF9800;
        color: #E65100;
    }

    .feeling-option input:checked + .feeling-chip.same {
        background: #ECEFF1;
        border-color: #607D8B;
        color: #455A64;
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
        border-color: var(--mindful-color);
        box-shadow: 0 0 0 4px rgba(124, 77, 255, 0.1);
    }

    /* Reminder Card */
    .reminder-card {
        background: linear-gradient(135deg, #FFF8E1 0%, #FFECB3 100%);
        border-radius: 15px;
        padding: 25px 30px;
        border: 2px solid #FFE082;
        text-align: center;
    }

    .reminder-checkbox {
        margin-bottom: 10px;
    }

    .custom-checkbox {
        display: inline-flex;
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
        border: 3px solid var(--mindful-color);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        background: #fff;
    }

    .custom-checkbox input:checked + .checkmark {
        background: var(--mindful-color);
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

    .reminder-hint {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    /* Finish Button */
    .mindful-finish {
        padding: 18px 60px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);
        border: none;
        box-shadow: 0 4px 20px rgba(76, 175, 80, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .mindful-finish:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(76, 175, 80, 0.5);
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
        max-width: 600px;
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
        background: var(--mindful-gradient);
        color: #fff;
        box-shadow: 0 4px 15px rgba(124, 77, 255, 0.4);
    }

    .progress-step-item.completed .step-dot {
        background: linear-gradient(135deg, #4CAF50 0%, #43A047 100%);
        color: #fff;
    }

    .progress-step-item span {
        font-size: 10px;
        color: #888;
        font-weight: 500;
    }

    .progress-line-bar {
        flex: 1;
        height: 4px;
        background: #e0e0e0;
        margin: 0 8px;
        margin-bottom: 20px;
        border-radius: 2px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        width: 0%;
        background: var(--mindful-gradient);
        transition: width 0.5s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .breathing-circle {
            width: 160px;
            height: 160px;
        }

        .breathing-inner {
            width: 110px;
            height: 110px;
        }

        .breath-timer {
            font-size: 28px;
        }

        .breathing-instructions {
            flex-direction: column;
            gap: 15px;
        }

        .state-options {
            gap: 8px;
        }

        .state-chip {
            min-width: 70px;
            padding: 12px 15px;
        }

        .sense-header {
            flex-wrap: wrap;
        }

        .intention-chips {
            justify-content: center;
        }

        .duration-options {
            gap: 10px;
        }

        .mindful-summary {
            flex-direction: column;
            align-items: center;
        }

        .summary-item {
            width: 100%;
            justify-content: center;
        }

        .intention-reminder {
            flex-direction: column;
            text-align: center;
        }

        .reminder-content {
            text-align: center;
        }

        .feeling-selector {
            justify-content: center;
        }
    }

    .therapy-cards-section {
        padding-bottom: 40px !important;
    }
</style>

<script>
    // Variables
    let startTime = Date.now();
    let breathsCompleted = 0;
    let groundingCompleted = 0;
    let breathingInterval = null;
    let isBreathing = false;
    let currentPhase = 'ready';

    // DOM Elements
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const step4 = document.getElementById('step4');
    const toStep2Btn = document.getElementById('toStep2Btn');
    const toStep3Btn = document.getElementById('toStep3Btn');
    const toStep4Btn = document.getElementById('toStep4Btn');
    const progressFill = document.getElementById('progressFill');
    const progressFill2 = document.getElementById('progressFill2');
    const progressFill3 = document.getElementById('progressFill3');

    const breathingCircle = document.getElementById('breathingCircle');
    const breathPhase = document.getElementById('breathPhase');
    const breathTimer = document.getElementById('breathTimer');
    const startBreathingBtn = document.getElementById('startBreathingBtn');
    const pauseBreathingBtn = document.getElementById('pauseBreathingBtn');
    const resetBreathingBtn = document.getElementById('resetBreathingBtn');

    const intentionText = document.getElementById('intentionText');

    // Track time
    setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        document.getElementById('timeSpentInput').value = elapsed;
    }, 1000);

    // Breathing Exercise
    startBreathingBtn.addEventListener('click', startBreathing);
    pauseBreathingBtn.addEventListener('click', togglePauseBreathing);
    resetBreathingBtn.addEventListener('click', resetBreathing);

    function startBreathing() {
        isBreathing = true;
        startBreathingBtn.style.display = 'none';
        pauseBreathingBtn.style.display = 'flex';
        resetBreathingBtn.style.display = 'flex';
        
        runBreathCycle();
    }

    function runBreathCycle() {
        if (!isBreathing || breathsCompleted >= 5) return;

        // Mark current breath as active
        const currentDot = document.querySelector(`.breath-dot[data-breath="${breathsCompleted + 1}"]`);
        if (currentDot) currentDot.classList.add('active');

        // Inhale phase (4 seconds)
        inhale();
    }

    function inhale() {
        if (!isBreathing) return;
        
        currentPhase = 'inhale';
        breathPhase.textContent = 'Inhale';
        breathingCircle.className = 'breathing-circle inhale';
        
        let count = 4;
        breathTimer.textContent = count;
        
        breathingInterval = setInterval(() => {
            count--;
            breathTimer.textContent = count;
            
            if (count <= 0) {
                clearInterval(breathingInterval);
                hold();
            }
        }, 1000);
    }

    function hold() {
        if (!isBreathing) return;
        
        currentPhase = 'hold';
        breathPhase.textContent = 'Hold';
        breathingCircle.className = 'breathing-circle hold';
        
        let count = 2;
        breathTimer.textContent = count;
        
        breathingInterval = setInterval(() => {
            count--;
            breathTimer.textContent = count;
            
            if (count <= 0) {
                clearInterval(breathingInterval);
                exhale();
            }
        }, 1000);
    }

    function exhale() {
        if (!isBreathing) return;
        
        currentPhase = 'exhale';
        breathPhase.textContent = 'Exhale';
        breathingCircle.className = 'breathing-circle exhale';
        
        let count = 6;
        breathTimer.textContent = count;
        
        breathingInterval = setInterval(() => {
            count--;
            breathTimer.textContent = count;
            
            if (count <= 0) {
                clearInterval(breathingInterval);
                completeBreath();
            }
        }, 1000);
    }

    function completeBreath() {
        breathsCompleted++;
        document.getElementById('currentBreath').textContent = breathsCompleted;
        document.getElementById('breathsCompletedInput').value = breathsCompleted;
        
        // Mark breath as completed
        const completedDot = document.querySelector(`.breath-dot[data-breath="${breathsCompleted}"]`);
        if (completedDot) {
            completedDot.classList.remove('active');
            completedDot.classList.add('completed');
        }

        // Check if we can continue
        if (breathsCompleted >= 3) {
            toStep2Btn.disabled = false;
            document.getElementById('step1Hint').textContent = 'Ready to continue!';
            document.getElementById('step1Hint').classList.add('ready');
        }

        // Continue or finish
        if (breathsCompleted < 5) {
            setTimeout(runBreathCycle, 1000);
        } else {
            finishBreathing();
        }
    }

    function finishBreathing() {
        isBreathing = false;
        breathPhase.textContent = 'Complete';
        breathTimer.textContent = '✓';
        breathingCircle.className = 'breathing-circle';
        pauseBreathingBtn.style.display = 'none';
        startBreathingBtn.innerHTML = '<i class="fas fa-check"></i> <span>Completed!</span>';
        startBreathingBtn.style.display = 'flex';
        startBreathingBtn.style.background = 'linear-gradient(135deg, #4CAF50 0%, #388E3C 100%)';
        startBreathingBtn.disabled = true;
    }

    function togglePauseBreathing() {
        if (isBreathing) {
            isBreathing = false;
            clearInterval(breathingInterval);
            pauseBreathingBtn.innerHTML = '<i class="fas fa-play"></i>';
        } else {
            isBreathing = true;
            pauseBreathingBtn.innerHTML = '<i class="fas fa-pause"></i>';
            
            // Resume from current phase
            if (currentPhase === 'inhale') inhale();
            else if (currentPhase === 'hold') hold();
            else if (currentPhase === 'exhale') exhale();
            else runBreathCycle();
        }
    }

    function resetBreathing() {
        isBreathing = false;
        clearInterval(breathingInterval);
        breathsCompleted = 0;
        currentPhase = 'ready';
        
        document.getElementById('currentBreath').textContent = '0';
        breathPhase.textContent = 'Ready';
        breathTimer.textContent = '0';
        breathingCircle.className = 'breathing-circle';
        
        document.querySelectorAll('.breath-dot').forEach(dot => {
            dot.classList.remove('active', 'completed');
        });
        
        startBreathingBtn.innerHTML = '<i class="fas fa-play"></i> <span>Start Breathing</span>';
        startBreathingBtn.style.display = 'flex';
        startBreathingBtn.style.background = '';
        startBreathingBtn.disabled = false;
        pauseBreathingBtn.style.display = 'none';
        resetBreathingBtn.style.display = 'none';
        pauseBreathingBtn.innerHTML = '<i class="fas fa-pause"></i>';
    }

    // Grounding Exercise
    document.querySelectorAll('.sense-input').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim().length > 0) {
                this.classList.add('filled');
            } else {
                this.classList.remove('filled');
            }
            updateGroundingProgress();
        });
    });

    function updateGroundingProgress() {
        const seeInputs = document.querySelectorAll('.see-input');
        const hearInputs = document.querySelectorAll('.hear-input');
        const feelInputs = document.querySelectorAll('.feel-input');
        
        let seeCount = 0, hearCount = 0, feelCount = 0;
        
        seeInputs.forEach(input => { if (input.value.trim()) seeCount++; });
        hearInputs.forEach(input => { if (input.value.trim()) hearCount++; });
        feelInputs.forEach(input => { if (input.value.trim()) feelCount++; });
        
        document.getElementById('seeCount').textContent = seeCount;
        document.getElementById('hearCount').textContent = hearCount;
        document.getElementById('feelCount').textContent = feelCount;
        
        groundingCompleted = seeCount + hearCount + feelCount;
        document.getElementById('groundingCompleted').textContent = groundingCompleted;
        document.getElementById('groundingProgress').style.width = (groundingCompleted / 6 * 100) + '%';

        // Update section completed states
        if (seeCount === 3) {
            seeInputs[0].closest('.sense-section').classList.add('completed');
        }
        if (hearCount === 2) {
            hearInputs[0].closest('.sense-section').classList.add('completed');
        }
        if (feelCount === 1) {
            feelInputs[0].closest('.sense-section').classList.add('completed');
        }

        // Enable continue button
        if (groundingCompleted >= 3) {
            toStep3Btn.disabled = false;
            document.getElementById('step2Hint').textContent = 'Ready to continue!';
            document.getElementById('step2Hint').classList.add('ready');
        } else {
            toStep3Btn.disabled = true;
            document.getElementById('step2Hint').textContent = 'Complete at least 3 observations to continue';
            document.getElementById('step2Hint').classList.remove('ready');
        }
    }

    // Suggestions
    document.querySelectorAll('.suggestion-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            const target = this.dataset.target;
            const text = this.dataset.text;
            const input = document.querySelector(`.${target}-input:not(.filled)`);
            if (input) {
                input.value = text;
                input.classList.add('filled');
                updateGroundingProgress();
            }
        });
    });

    // Intention chips
    document.querySelectorAll('.intention-chip').forEach(chip => {
        chip.addEventListener('click', function() {
            intentionText.value = this.dataset.intention;
            intentionText.dispatchEvent(new Event('input'));
        });
    });

    // Intention validation
    intentionText.addEventListener('input', function() {
        if (this.value.trim().length >= 5) {
            toStep4Btn.disabled = false;
            document.getElementById('step3Hint').textContent = 'Ready to continue!';
            document.getElementById('step3Hint').classList.add('ready');
        } else {
            toStep4Btn.disabled = true;
            document.getElementById('step3Hint').textContent = 'Set your intention to continue';
            document.getElementById('step3Hint').classList.remove('ready');
        }
    });

    // Format time
    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    // Step Navigation
    toStep2Btn.addEventListener('click', function() {
        step1.style.display = 'none';
        step2.style.display = 'block';

        document.querySelector('[data-step="1"]').classList.remove('active');
        document.querySelector('[data-step="1"]').classList.add('completed');
        document.querySelector('[data-step="2"]').classList.add('active');
        progressFill.style.width = '100%';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    toStep3Btn.addEventListener('click', function() {
        step2.style.display = 'none';
        step3.style.display = 'block';

        document.querySelector('[data-step="2"]').classList.remove('active');
        document.querySelector('[data-step="2"]').classList.add('completed');
        document.querySelector('[data-step="3"]').classList.add('active');
        progressFill2.style.width = '100%';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    toStep4Btn.addEventListener('click', function() {
        // Update completion summary
        document.getElementById('finalBreathCount').textContent = breathsCompleted;
        document.getElementById('finalGroundingCount').textContent = groundingCompleted;

        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        document.getElementById('finalTimeSpent').textContent = formatTime(elapsed);

        document.getElementById('reminderIntention').textContent = intentionText.value || '-';

        step3.style.display = 'none';
        step4.style.display = 'block';

        document.querySelector('[data-step="3"]').classList.remove('active');
        document.querySelector('[data-step="3"]').classList.add('completed');
        document.querySelector('[data-step="4"]').classList.add('active');
        progressFill3.style.width = '100%';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

@endsection