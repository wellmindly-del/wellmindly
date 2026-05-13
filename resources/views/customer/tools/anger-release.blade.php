@extends('homenew.template.newlayout')

@section('hero')

<!-- Hero Section -->
<section class="hero-section" style="padding: 170px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="hero-title">
                    Anger Release Tool
                    <svg class="hero-title-vector" width="180" height="50" viewBox="0 0 211 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M208.755 24.9357C205.465 26.4953 198.056 30.5981 191.755 32.5065C179.923 36.9642 165.32 39.0716 154.32 36.2691C150.791 35.2042 147.852 33.4329 145.437 31.1336C147.03 28.6557 148.451 26.0863 149.533 23.3371C150.242 21.4204 150.982 19.4683 151.144 17.4194C151.267 14.9799 150.759 12.5447 150.205 10.1902C149.597 7.77449 148.864 5.27763 147.241 3.33463C144.318 -0.00648799 141.066 -0.434053 137.66 2.53013C129.531 9.42427 134.619 23.6578 140.217 30.7515C140.493 31.117 140.774 31.4582 141.065 31.8041C140.429 32.734 139.786 33.6309 139.142 34.5121C135.678 39.4003 131.333 44.6786 127.77 47.7499C117.998 56.6156 105.411 62.2012 96.0973 53.4983C89.4276 48.2814 87.9258 39.9909 86.933 30.3663C86.3262 21.569 84.0779 8.18709 72.7432 8.54293C62.677 10.0683 55.0057 17.3728 47.1847 23.293C39.4541 29.1712 32.0739 35.2675 23.437 38.4681C18.1139 40.3704 11.5387 40.7241 5.90087 40.3161C4.50501 40.2071 3.12736 39.9095 1.76361 39.5944C1.47907 39.5533 1.17002 39.6282 0.931806 39.8022C0.144928 40.3523 0.443131 41.7336 1.44264 41.848C4.60766 42.7123 7.8947 42.8004 11.1548 42.7388C14.8731 42.7104 18.6037 42.3709 22.2036 41.3894C27.4177 40.0811 32.0955 37.2876 36.567 34.3907C43.5981 29.8128 50.0486 24.4238 56.7701 19.4287C62.1442 15.2718 68.9024 11.4356 73.8397 11.4609C84.4363 12.4495 82.7999 28.2685 85.0878 39.5757C86.0444 44.3853 87.7681 49.2385 90.9555 53.0358C96.1209 58.6384 102.479 62.3068 110.296 60.7775C123.171 58.5572 133.38 47.9328 140.81 37.8096C141.676 36.6272 142.551 35.4379 143.397 34.226C148.017 38.4537 153.95 40.7356 160.38 41.0613C169.244 42.1082 178.129 40.7907 186.658 38.3487C193.687 36.292 200.608 33.8047 206.968 30.143C208.162 29.354 209.72 28.8967 210.6 27.7545C211.398 26.5144 210.245 24.7282 208.755 24.9357Z" fill="#E53935"/>
                    </svg>
                </h1>
                <p class="hero-subtitle">Feeling frustrated is natural. Let's help you work through that tension gently and find a little more calm.</p>
            </div>
        </div>
    </div>
</section>

<!-- Anger Release Tool Section -->
<section class="therapy-cards-section" style="padding: 20px 0 80px;">
    <div class="container">
        <form method="POST" action="{{ route('complete.tool.exercise', $tool) }}" id="angerForm">
            @csrf
            <input type="hidden" name="time_spent" id="timeSpentInput" value="0">
            <input type="hidden" name="exercises_completed" id="exercisesCompletedInput" value="0">

            <!-- STEP 1: Physical Release -->
            <div id="step1" class="step-section">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge">
                            <span class="badge-number">1</span>
                            <span class="badge-text">Step 1</span>
                        </div>
                        <h2 class="section-title">Release Physical Tension</h2>
                        <p class="section-subtitle">Anger lives in your body. Let's release that built-up energy safely.</p>
                    </div>
                </div>

                <!-- Anger Level Check -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="anger-level-card">
                            <h4 class="level-title">
                                <i class="fas fa-fire-alt me-2"></i>
                                How intense is your anger right now?
                            </h4>
                            <div class="anger-scale">
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_before" value="1">
                                    <div class="scale-chip level-1">
                                        <span class="level-number">1</span>
                                        <span class="level-label">Mild</span>
                                    </div>
                                </label>
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_before" value="2">
                                    <div class="scale-chip level-2">
                                        <span class="level-number">2</span>
                                        <span class="level-label">Annoyed</span>
                                    </div>
                                </label>
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_before" value="3">
                                    <div class="scale-chip level-3">
                                        <span class="level-number">3</span>
                                        <span class="level-label">Frustrated</span>
                                    </div>
                                </label>
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_before" value="4">
                                    <div class="scale-chip level-4">
                                        <span class="level-number">4</span>
                                        <span class="level-label">Angry</span>
                                    </div>
                                </label>
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_before" value="5">
                                    <div class="scale-chip level-5">
                                        <span class="level-number">5</span>
                                        <span class="level-label">Furious</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Physical Exercises -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="exercises-card">
                            <h4 class="exercises-title">
                                <i class="fas fa-dumbbell me-2"></i>
                                Complete these tension release exercises
                            </h4>
                            <p class="exercises-hint">Check each one as you complete it</p>

                            <!-- Exercise 1: Fist Clench -->
                            <div class="exercise-item" id="exercise1">
                                <div class="exercise-checkbox">
                                    <label class="custom-checkbox">
                                        <input type="checkbox" name="exercise_1" value="completed" class="exercise-check">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="exercise-content">
                                    <div class="exercise-header">
                                        <div class="exercise-icon">
                                            <i class="fas fa-fist-raised"></i>
                                        </div>
                                        <div class="exercise-info">
                                            <h5>Fist Clench & Release</h5>
                                            <p>Clench your fists as tight as possible, hold for 5 seconds, then release</p>
                                        </div>
                                    </div>
                                    <button type="button" class="exercise-timer-btn" data-duration="5" data-exercise="1">
                                        <i class="fas fa-play"></i>
                                        <span>Start 5s Timer</span>
                                    </button>
                                    <div class="exercise-timer" id="timer1" style="display: none;">
                                        <div class="timer-countdown">
                                            <span class="countdown-number">5</span>
                                            <span class="countdown-label">seconds</span>
                                        </div>
                                        <div class="timer-message">Clench tight! 💪</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Exercise 2: Deep Breaths -->
                            <div class="exercise-item" id="exercise2">
                                <div class="exercise-checkbox">
                                    <label class="custom-checkbox">
                                        <input type="checkbox" name="exercise_2" value="completed" class="exercise-check">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="exercise-content">
                                    <div class="exercise-header">
                                        <div class="exercise-icon breath">
                                            <i class="fas fa-wind"></i>
                                        </div>
                                        <div class="exercise-info">
                                            <h5>Deep Breathing</h5>
                                            <p>Take 3 slow, deep breaths — inhale 4 seconds, exhale 6 seconds</p>
                                        </div>
                                    </div>
                                    <button type="button" class="exercise-timer-btn breath-btn" data-duration="30" data-exercise="2">
                                        <i class="fas fa-play"></i>
                                        <span>Start Breathing Guide</span>
                                    </button>
                                    <div class="breath-guide" id="breathGuide" style="display: none;">
                                        <div class="breath-circle">
                                            <div class="breath-inner">
                                                <span class="breath-text">Inhale</span>
                                            </div>
                                        </div>
                                        <div class="breath-count">Breath <span id="breathCount">1</span> of 3</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Exercise 3: Shoulder Rolls -->
                            <div class="exercise-item" id="exercise3">
                                <div class="exercise-checkbox">
                                    <label class="custom-checkbox">
                                        <input type="checkbox" name="exercise_3" value="completed" class="exercise-check">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="exercise-content">
                                    <div class="exercise-header">
                                        <div class="exercise-icon shoulders">
                                            <i class="fas fa-sync-alt"></i>
                                        </div>
                                        <div class="exercise-info">
                                            <h5>Shoulder Rolls</h5>
                                            <p>Roll your shoulders slowly forward, then backward for 10 seconds each</p>
                                        </div>
                                    </div>
                                    <button type="button" class="exercise-timer-btn shoulder-btn" data-duration="20" data-exercise="3">
                                        <i class="fas fa-play"></i>
                                        <span>Start 20s Timer</span>
                                    </button>
                                    <div class="exercise-timer" id="timer3" style="display: none;">
                                        <div class="timer-countdown">
                                            <span class="countdown-number">20</span>
                                            <span class="countdown-label">seconds</span>
                                        </div>
                                        <div class="timer-message" id="shoulderMessage">Roll forward ↻</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Exercise 4: Shake It Out -->
                            <div class="exercise-item" id="exercise4">
                                <div class="exercise-checkbox">
                                    <label class="custom-checkbox">
                                        <input type="checkbox" name="exercise_4" value="completed" class="exercise-check">
                                        <span class="checkmark"></span>
                                    </label>
                                </div>
                                <div class="exercise-content">
                                    <div class="exercise-header">
                                        <div class="exercise-icon shake">
                                            <i class="fas fa-hand-sparkles"></i>
                                        </div>
                                        <div class="exercise-info">
                                            <h5>Shake It Out</h5>
                                            <p>Shake your hands, arms, and whole body vigorously for 10 seconds</p>
                                        </div>
                                    </div>
                                    <button type="button" class="exercise-timer-btn shake-btn" data-duration="10" data-exercise="4">
                                        <i class="fas fa-play"></i>
                                        <span>Start 10s Timer</span>
                                    </button>
                                    <div class="exercise-timer" id="timer4" style="display: none;">
                                        <div class="timer-countdown">
                                            <span class="countdown-number">10</span>
                                            <span class="countdown-label">seconds</span>
                                        </div>
                                        <div class="timer-message">Shake everything! 🙌</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress -->
                            <div class="exercises-progress">
                                <div class="progress-info">
                                    <span id="completedCount">0</span> of 4 exercises completed
                                </div>
                                <div class="progress-bar-mini">
                                    <div class="progress-fill-mini" id="exerciseProgress"></div>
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
                            Continue to Express
                        </button>
                        <p class="btn-hint" id="step1Hint">Complete at least 2 exercises to continue</p>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Express & Release -->
            <div id="step2" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge active">
                            <span class="badge-number">2</span>
                            <span class="badge-text">Step 2</span>
                        </div>
                        <h2 class="section-title">Express What You're Feeling</h2>
                        <p class="section-subtitle">Write it all out. This moment is for you.</p>
                    </div>
                </div>

                <!-- Writing Section -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="writing-card">
                            <div class="writing-header">
                                <div class="writing-icon">
                                    <i class="fas fa-pen-fancy"></i>
                                </div>
                                <div class="writing-info">
                                    <h4>Let it all out</h4>
                                    <p>Write whatever comes to mind about your anger</p>
                                </div>
                            </div>

                            <!-- Quick Prompts -->
                            <div class="anger-prompts mb-3">
                                <span class="prompts-label">Start with:</span>
                                <button type="button" class="prompt-chip anger-prompt" data-prompt="I feel angry because...">I feel angry because...</button>
                                <button type="button" class="prompt-chip anger-prompt" data-prompt="What frustrates me is...">What frustrates me...</button>
                                <button type="button" class="prompt-chip anger-prompt" data-prompt="I'm upset that...">I'm upset that...</button>
                                <button type="button" class="prompt-chip anger-prompt" data-prompt="I wish...">I wish...</button>
                            </div>

                            <textarea
                                name="anger_expression"
                                id="angerText"
                                rows="8"
                                class="anger-textarea"
                                placeholder="Write freely here. Let your feelings flow without judgment...

This is a safe space. Express everything you're feeling right now."
                            ></textarea>

                            <div class="writing-stats">
                                <div class="stat-pill">
                                    <i class="fas fa-font"></i>
                                    <span id="wordCount">0</span> words
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Release Button -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="release-card" id="releaseCard">
                            <div class="release-content">
                                <div class="release-icon">
                                    <i class="fas fa-fire"></i>
                                </div>
                                <div class="release-text">
                                    <h4>Ready to release?</h4>
                                    <p>Symbolically let go of these feelings</p>
                                </div>
                            </div>
                            <button type="button" class="release-btn" id="releaseBtn" disabled>
                                <i class="fas fa-fire-alt me-2"></i>
                                Release This Feeling
                            </button>
                        </div>

                        <!-- Released State -->
                        <div class="released-card" id="releasedCard" style="display: none;">
                            <div class="released-icon">
                                <i class="fas fa-check"></i>
                            </div>
                            <h4>Thank you for sharing that.</h4>
                            <p>You are doing great. We are here to help you make sense of it.</p>
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg continue-btn" id="toStep3Btn" disabled>
                            <i class="fas fa-arrow-right me-2"></i>
                            Continue to Reflect
                        </button>
                        <p class="btn-hint" id="step2Hint">Write and release your feelings to continue</p>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Perspective Reset -->
            <div id="step3" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge active">
                            <span class="badge-number">3</span>
                            <span class="badge-text">Step 3</span>
                        </div>
                        <h2 class="section-title">Perspective Reset</h2>
                        <p class="section-subtitle">Let's bring some clarity back with helpful questions</p>
                    </div>
                </div>

                <!-- Perspective Questions -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="perspective-card">
                            <h4 class="perspective-title">
                                <i class="fas fa-lightbulb me-2"></i>
                                Choose a question to reflect on
                            </h4>

                            <div class="perspective-questions">
                                <label class="question-option">
                                    <input type="radio" name="perspective_question" value="matter_week">
                                    <div class="question-card">
                                        <div class="question-icon">⏰</div>
                                        <div class="question-text">Will this matter in a week?</div>
                                    </div>
                                </label>

                                <label class="question-option">
                                    <input type="radio" name="perspective_question" value="control">
                                    <div class="question-card">
                                        <div class="question-icon">🎯</div>
                                        <div class="question-text">What part of this can I control?</div>
                                    </div>
                                </label>

                                <label class="question-option">
                                    <input type="radio" name="perspective_question" value="friend_advice">
                                    <div class="question-card">
                                        <div class="question-icon">💬</div>
                                        <div class="question-text">What would I say to a friend in this situation?</div>
                                    </div>
                                </label>

                                <label class="question-option">
                                    <input type="radio" name="perspective_question" value="need">
                                    <div class="question-card">
                                        <div class="question-icon">💭</div>
                                        <div class="question-text">What do I actually need right now?</div>
                                    </div>
                                </label>

                                <label class="question-option">
                                    <input type="radio" name="perspective_question" value="learn">
                                    <div class="question-card">
                                        <div class="question-icon">📖</div>
                                        <div class="question-text">What can I learn from this feeling?</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reflection Answer -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="reflection-card">
                            <h4 class="reflection-title">
                                <i class="fas fa-pen me-2"></i>
                                Your reflection
                            </h4>
                            <textarea
                                name="perspective_answer"
                                id="perspectiveAnswer"
                                rows="4"
                                class="reflection-textarea"
                                placeholder="Write your thoughts on the question you chose..."
                            ></textarea>
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg continue-btn" id="toStep4Btn">
                            <i class="fas fa-arrow-right me-2"></i>
                            Continue
                        </button>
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
                        <p class="section-subtitle">Acknowledging how you feel is the first step toward feeling better.</p>
                    </div>
                </div>

                <!-- Completion Summary -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="completion-card anger-completion">
                            <div class="completion-icon anger-icon">
                                <i class="fas fa-peace"></i>
                            </div>
                            <h3>Small pauses can change a lot.</h3>
                            <p>You are not alone in feeling this way.</p>

                            <div class="anger-summary">
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-dumbbell"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Exercises completed</span>
                                        <span class="summary-value" id="finalExerciseCount">0</span>
                                    </div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-pen"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Words written</span>
                                        <span class="summary-value" id="finalWordCount">0</span>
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
                        </div>
                    </div>
                </div>

                <!-- Anger Level After -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="reflection-card">
                            <h4 class="reflection-title">
                                <i class="fas fa-fire-alt me-2"></i>
                                How intense is your anger now?
                            </h4>

                            <div class="anger-scale after-scale">
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_after" value="1">
                                    <div class="scale-chip level-1">
                                        <span class="level-number">1</span>
                                        <span class="level-label">Calm</span>
                                    </div>
                                </label>
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_after" value="2">
                                    <div class="scale-chip level-2">
                                        <span class="level-number">2</span>
                                        <span class="level-label">Mild</span>
                                    </div>
                                </label>
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_after" value="3">
                                    <div class="scale-chip level-3">
                                        <span class="level-number">3</span>
                                        <span class="level-label">Some</span>
                                    </div>
                                </label>
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_after" value="4">
                                    <div class="scale-chip level-4">
                                        <span class="level-number">4</span>
                                        <span class="level-label">Still Angry</span>
                                    </div>
                                </label>
                                <label class="scale-option">
                                    <input type="radio" name="anger_level_after" value="5">
                                    <div class="scale-chip level-5">
                                        <span class="level-number">5</span>
                                        <span class="level-label">Very Angry</span>
                                    </div>
                                </label>
                            </div>

                            <h4 class="reflection-title mt-4">
                                <i class="fas fa-smile me-2"></i>
                                How do you feel overall?
                            </h4>

                            <div class="feeling-selector mb-4">
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="much_better">
                                    <div class="feeling-chip better">
                                        <span>😌</span> Much Better
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="somewhat_better">
                                    <div class="feeling-chip slightly">
                                        <span>🙂</span> Somewhat Better
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="same">
                                    <div class="feeling-chip same">
                                        <span>😐</span> About Same
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="need_more">
                                    <div class="feeling-chip unsure">
                                        <span>🤔</span> Need More Time
                                    </div>
                                </label>
                            </div>

                            <h4 class="reflection-title mt-4">
                                <i class="fas fa-pen me-2"></i>
                                Any final thoughts?
                            </h4>
                            <textarea
                                name="reflection"
                                rows="4"
                                class="reflection-textarea"
                                placeholder="What did you learn from this experience? What might you do differently next time?"
                            ></textarea>
                        </div>
                    </div>
                </div>

                <!-- Coping Strategy -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="strategy-card">
                            <h5 class="strategy-title">
                                <i class="fas fa-star me-2"></i>
                                Remember for next time
                            </h5>
                            <p class="strategy-text">Which technique helped most?</p>
                            <div class="strategy-options">
                                <label class="strategy-option">
                                    <input type="radio" name="helpful_technique" value="physical">
                                    <span><i class="fas fa-dumbbell"></i> Physical release</span>
                                </label>
                                <label class="strategy-option">
                                    <input type="radio" name="helpful_technique" value="writing">
                                    <span><i class="fas fa-pen"></i> Writing it out</span>
                                </label>
                                <label class="strategy-option">
                                    <input type="radio" name="helpful_technique" value="breathing">
                                    <span><i class="fas fa-wind"></i> Deep breathing</span>
                                </label>
                                <label class="strategy-option">
                                    <input type="radio" name="helpful_technique" value="perspective">
                                    <span><i class="fas fa-lightbulb"></i> Perspective questions</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="submit" class="btn btn-primary btn-lg finish-btn anger-finish">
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
                        <span>Release</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-step-item" data-step="2">
                        <div class="step-dot">2</div>
                        <span>Express</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill2"></div>
                    </div>
                    <div class="progress-step-item" data-step="3">
                        <div class="step-dot">3</div>
                        <span>Reflect</span>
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
        --anger-color: #E53935;
        --anger-light: #FFEBEE;
        --anger-dark: #B71C1C;
        --anger-gradient: linear-gradient(135deg, #E53935 0%, #C62828 100%);
        --calm-color: #4CAF50;
        --calm-light: #E8F5E9;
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
        background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%);
    }

    .step-badge.completed {
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
    }

    .badge-number {
        width: 24px;
        height: 24px;
        background: var(--anger-color);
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

    /* Anger Level Card */
    .anger-level-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    .level-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 20px;
    }

    .anger-scale {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .scale-option {
        cursor: pointer;
    }

    .scale-option input {
        display: none;
    }

    .scale-chip {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px 20px;
        border-radius: 15px;
        border: 2px solid #e0e0e0;
        background: #fff;
        transition: all 0.3s ease;
        min-width: 80px;
    }

    .scale-chip:hover {
        transform: translateY(-3px);
    }

    .level-number {
        font-size: 24px;
        font-weight: 700;
    }

    .level-label {
        font-size: 12px;
        color: #888;
        margin-top: 3px;
    }

    .scale-chip.level-1 { border-color: #4CAF50; }
    .scale-chip.level-1 .level-number { color: #4CAF50; }
    .scale-chip.level-2 { border-color: #8BC34A; }
    .scale-chip.level-2 .level-number { color: #8BC34A; }
    .scale-chip.level-3 { border-color: #FFC107; }
    .scale-chip.level-3 .level-number { color: #FFC107; }
    .scale-chip.level-4 { border-color: #FF9800; }
    .scale-chip.level-4 .level-number { color: #FF9800; }
    .scale-chip.level-5 { border-color: #E53935; }
    .scale-chip.level-5 .level-number { color: #E53935; }

    .scale-option input:checked + .scale-chip.level-1 { background: #E8F5E9; }
    .scale-option input:checked + .scale-chip.level-2 { background: #F1F8E9; }
    .scale-option input:checked + .scale-chip.level-3 { background: #FFF8E1; }
    .scale-option input:checked + .scale-chip.level-4 { background: #FFF3E0; }
    .scale-option input:checked + .scale-chip.level-5 { background: #FFEBEE; }

    .scale-option input:checked + .scale-chip {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        transform: translateY(-3px);
    }

    /* Exercises Card */
    .exercises-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .exercises-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 5px;
    }

    .exercises-hint {
        color: #888;
        font-size: 14px;
        margin-bottom: 25px;
    }

    /* Exercise Item */
    .exercise-item {
        display: flex;
        gap: 15px;
        padding: 20px;
        border-radius: 15px;
        background: #f9f9f9;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    .exercise-item.completed {
        background: var(--calm-light);
        border: 2px solid var(--calm-color);
    }

    .exercise-checkbox {
        flex-shrink: 0;
    }

    .custom-checkbox {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .custom-checkbox input {
        display: none;
    }

    .checkmark {
        width: 28px;
        height: 28px;
        border: 3px solid #ccc;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        background: #fff;
    }

    .custom-checkbox input:checked + .checkmark {
        background: var(--calm-color);
        border-color: var(--calm-color);
    }

    .custom-checkbox input:checked + .checkmark::after {
        content: '✓';
        color: #fff;
        font-weight: 700;
        font-size: 16px;
    }

    .exercise-content {
        flex-grow: 1;
    }

    .exercise-header {
        display: flex;
        gap: 15px;
        margin-bottom: 12px;
    }

    .exercise-icon {
        width: 50px;
        height: 50px;
        background: var(--anger-gradient);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 20px;
        flex-shrink: 0;
    }

    .exercise-icon.breath {
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
    }

    .exercise-icon.shoulders {
        background: linear-gradient(135deg, #9C27B0 0%, #7B1FA2 100%);
    }

    .exercise-icon.shake {
        background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
    }

    .exercise-info h5 {
        margin: 0 0 5px 0;
        color: var(--dark);
        font-weight: 600;
    }

    .exercise-info p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }

    /* Exercise Timer Button */
    .exercise-timer-btn {
        background: var(--anger-light);
        border: 2px solid var(--anger-color);
        color: var(--anger-color);
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .exercise-timer-btn:hover {
        background: var(--anger-color);
        color: #fff;
    }

    .exercise-timer-btn.breath-btn {
        background: #E3F2FD;
        border-color: #2196F3;
        color: #1976D2;
    }

    .exercise-timer-btn.breath-btn:hover {
        background: #2196F3;
        color: #fff;
    }

    .exercise-timer-btn.shoulder-btn {
        background: #F3E5F5;
        border-color: #9C27B0;
        color: #7B1FA2;
    }

    .exercise-timer-btn.shoulder-btn:hover {
        background: #9C27B0;
        color: #fff;
    }

    .exercise-timer-btn.shake-btn {
        background: #FFF3E0;
        border-color: #FF9800;
        color: #E65100;
    }

    .exercise-timer-btn.shake-btn:hover {
        background: #FF9800;
        color: #fff;
    }

    /* Exercise Timer */
    .exercise-timer {
        margin-top: 15px;
        padding: 20px;
        background: #fff;
        border-radius: 12px;
        text-align: center;
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .timer-countdown {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .countdown-number {
        font-size: 48px;
        font-weight: 700;
        color: var(--anger-color);
        line-height: 1;
    }

    .countdown-label {
        font-size: 14px;
        color: #888;
    }

    .timer-message {
        margin-top: 10px;
        font-size: 18px;
        font-weight: 600;
        color: #555;
    }

    /* Breath Guide */
    .breath-guide {
        margin-top: 15px;
        padding: 30px;
        background: linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%);
        border-radius: 15px;
        text-align: center;
    }

    .breath-circle {
        width: 120px;
        height: 120px;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: breathe 10s infinite;
    }

    @keyframes breathe {
        0%, 100% { transform: scale(1); }
        40% { transform: scale(1.3); }
        60% { transform: scale(1.3); }
    }

    .breath-inner {
        width: 80px;
        height: 80px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .breath-text {
        font-weight: 700;
        color: #1976D2;
        font-size: 14px;
    }

    .breath-count {
        font-size: 14px;
        color: #1976D2;
        font-weight: 500;
    }

    /* Exercises Progress */
    .exercises-progress {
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
        background: var(--calm-color);
        transition: width 0.5s ease;
        border-radius: 4px;
    }

    /* Continue Button */
    .continue-btn {
        padding: 16px 50px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: var(--anger-gradient);
        border: none;
        box-shadow: 0 4px 20px rgba(229, 57, 53, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .continue-btn:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(229, 57, 53, 0.5);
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
        color: var(--calm-color);
        font-weight: 500;
    }

    /* Writing Card */
    .writing-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .writing-header {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .writing-icon {
        width: 50px;
        height: 50px;
        background: var(--anger-gradient);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 20px;
    }

    .writing-info h4 {
        margin: 0 0 5px 0;
        color: var(--dark);
    }

    .writing-info p {
        margin: 0;
        color: #888;
        font-size: 14px;
    }

    /* Anger Prompts */
    .anger-prompts {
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
        font-size: 12px;
        color: #666;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .prompt-chip:hover {
        background: var(--anger-light);
        border-color: var(--anger-color);
        color: var(--anger-dark);
    }

    /* Anger Textarea */
    .anger-textarea {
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

    .anger-textarea:focus {
        outline: none;
        border-color: var(--anger-color);
        box-shadow: 0 0 0 4px rgba(229, 57, 53, 0.1);
    }

    /* Writing Stats */
    .writing-stats {
        display: flex;
        gap: 15px;
        margin-top: 15px;
    }

    .stat-pill {
        background: var(--anger-light);
        padding: 8px 15px;
        border-radius: 50px;
        font-size: 13px;
        color: var(--anger-dark);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Release Card */
    .release-card {
        background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%);
        border-radius: 20px;
        padding: 25px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 2px solid #EF9A9A;
    }

    .release-content {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .release-icon {
        width: 50px;
        height: 50px;
        background: var(--anger-gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 20px;
    }

    .release-text h4 {
        margin: 0 0 3px 0;
        color: var(--dark);
    }

    .release-text p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }

    .release-btn {
        background: var(--anger-gradient);
        border: none;
        color: #fff;
        padding: 14px 28px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(229, 57, 53, 0.3);
    }

    .release-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(229, 57, 53, 0.4);
    }

    .release-btn:disabled {
        background: #ccc;
        box-shadow: none;
        cursor: not-allowed;
    }

    /* Released Card */
    .released-card {
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
        border-radius: 20px;
        padding: 40px;
        text-align: center;
        border: 2px solid #81C784;
        animation: releaseAnimation 0.5s ease;
    }

    @keyframes releaseAnimation {
        0% { transform: scale(0.8); opacity: 0; }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); opacity: 1; }
    }

    .released-icon {
        width: 70px;
        height: 70px;
        background: var(--calm-color);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        color: #fff;
        font-size: 30px;
    }

    .released-card h4 {
        color: #2E7D32;
        margin-bottom: 5px;
    }

    .released-card p {
        color: #555;
        margin: 0;
    }

    /* Perspective Card */
    .perspective-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    .perspective-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 20px;
    }

    .perspective-questions {
        display: grid;
        gap: 12px;
    }

    .question-option {
        cursor: pointer;
    }

    .question-option input {
        display: none;
    }

    .question-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 18px 20px;
        border-radius: 12px;
        border: 2px solid #e0e0e0;
        background: #fff;
        transition: all 0.3s ease;
    }

    .question-card:hover {
        border-color: #bbb;
        transform: translateX(5px);
    }

    .question-option input:checked + .question-card {
        background: var(--anger-light);
        border-color: var(--anger-color);
        box-shadow: 0 4px 15px rgba(229, 57, 53, 0.15);
    }

    .question-icon {
        font-size: 24px;
    }

    .question-text {
        font-size: 16px;
        color: #444;
        font-weight: 500;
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
        border-color: var(--anger-color);
        box-shadow: 0 0 0 4px rgba(229, 57, 53, 0.1);
    }

    /* Completion Card */
    .completion-card {
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
        border-radius: 25px;
        padding: 40px;
        text-align: center;
        border: 2px solid #81C784;
    }

    .completion-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #4CAF50 0%, #388E3C 100%);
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
        color: #2E7D32;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .completion-card > p {
        color: #555;
        font-size: 16px;
        margin-bottom: 30px;
    }

    /* Anger Summary */
    .anger-summary {
        display: flex;
        justify-content: center;
        gap: 20px;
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
        background: var(--calm-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--calm-color);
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
        background: #F3E5F5;
        border-color: #9C27B0;
        color: #7B1FA2;
    }

    /* Strategy Card */
    .strategy-card {
        background: linear-gradient(135deg, #FFF8E1 0%, #FFECB3 100%);
        border-radius: 15px;
        padding: 25px 30px;
        border: 2px solid #FFE082;
        text-align: center;
    }

    .strategy-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 5px;
    }

    .strategy-text {
        color: #666;
        margin-bottom: 20px;
    }

    .strategy-options {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 10px;
    }

    .strategy-option {
        cursor: pointer;
    }

    .strategy-option input {
        display: none;
    }

    .strategy-option span {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 50px;
        border: 2px solid #e0e0e0;
        background: #fff;
        font-size: 14px;
        color: #555;
        transition: all 0.3s ease;
    }

    .strategy-option:hover span {
        border-color: #FFB300;
    }

    .strategy-option input:checked + span {
        background: #FFB300;
        border-color: #FFB300;
        color: #fff;
    }

    /* Finish Button */
    .anger-finish {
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

    .anger-finish:hover {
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
        background: var(--anger-gradient);
        color: #fff;
        box-shadow: 0 4px 15px rgba(229, 57, 53, 0.4);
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
        background: var(--anger-gradient);
        transition: width 0.5s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .anger-scale {
            gap: 8px;
        }

        .scale-chip {
            min-width: 60px;
            padding: 12px 15px;
        }

        .level-number {
            font-size: 20px;
        }

        .exercise-item {
            flex-direction: column;
        }

        .exercise-header {
            flex-direction: column;
            text-align: center;
        }

        .release-card {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }

        .release-content {
            flex-direction: column;
        }

        .anger-summary {
            flex-direction: column;
            align-items: center;
        }

        .summary-item {
            width: 100%;
            justify-content: center;
        }

        .feeling-selector {
            justify-content: center;
        }

        .strategy-options {
            flex-direction: column;
        }
    }

    .therapy-cards-section {
        padding-bottom: 40px !important;
    }
</style>

<script>
    // Variables
    let startTime = Date.now();
    let exercisesCompleted = 0;

    // DOM Elements
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const step4 = document.getElementById('step4');
    const toStep2Btn = document.getElementById('toStep2Btn');
    const toStep3Btn = document.getElementById('toStep3Btn');
    const toStep4Btn = document.getElementById('toStep4Btn');
    const angerText = document.getElementById('angerText');
    const releaseBtn = document.getElementById('releaseBtn');
    const releaseCard = document.getElementById('releaseCard');
    const releasedCard = document.getElementById('releasedCard');
    const progressFill = document.getElementById('progressFill');
    const progressFill2 = document.getElementById('progressFill2');
    const progressFill3 = document.getElementById('progressFill3');

    // Track time
    setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        document.getElementById('timeSpentInput').value = elapsed;
    }, 1000);

    // Exercise checkboxes
    document.querySelectorAll('.exercise-check').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const exerciseItem = this.closest('.exercise-item');
            if (this.checked) {
                exerciseItem.classList.add('completed');
                exercisesCompleted++;
            } else {
                exerciseItem.classList.remove('completed');
                exercisesCompleted--;
            }
            updateExerciseProgress();
        });
    });

    function updateExerciseProgress() {
        document.getElementById('completedCount').textContent = exercisesCompleted;
        document.getElementById('exerciseProgress').style.width = (exercisesCompleted / 4 * 100) + '%';
        document.getElementById('exercisesCompletedInput').value = exercisesCompleted;

        if (exercisesCompleted >= 2) {
            toStep2Btn.disabled = false;
            document.getElementById('step1Hint').textContent = 'Ready to continue!';
            document.getElementById('step1Hint').classList.add('ready');
        } else {
            toStep2Btn.disabled = true;
            document.getElementById('step1Hint').textContent = 'Complete at least 2 exercises to continue';
            document.getElementById('step1Hint').classList.remove('ready');
        }
    }

    // Exercise timers
    document.querySelectorAll('.exercise-timer-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const exercise = this.dataset.exercise;
            const duration = parseInt(this.dataset.duration);

            if (exercise === '2') {
                startBreathingGuide();
            } else {
                startExerciseTimer(exercise, duration);
            }

            this.style.display = 'none';
        });
    });

    function startExerciseTimer(exercise, duration) {
        const timerEl = document.getElementById('timer' + exercise);
        const countdownEl = timerEl.querySelector('.countdown-number');
        timerEl.style.display = 'block';

        let remaining = duration;
        countdownEl.textContent = remaining;

        const interval = setInterval(() => {
            remaining--;
            countdownEl.textContent = remaining;

            // For shoulder rolls, change direction at halfway
            if (exercise === '3' && remaining === 10) {
                document.getElementById('shoulderMessage').textContent = 'Now backward ↺';
            }

            if (remaining <= 0) {
                clearInterval(interval);
                timerEl.querySelector('.timer-message').textContent = '✓ Done!';
                countdownEl.textContent = '✓';

                // Auto-check the exercise
                const checkbox = document.querySelector(`#exercise${exercise} .exercise-check`);
                if (!checkbox.checked) {
                    checkbox.checked = true;
                    checkbox.dispatchEvent(new Event('change'));
                }
            }
        }, 1000);
    }

    function startBreathingGuide() {
        const guide = document.getElementById('breathGuide');
        const breathText = guide.querySelector('.breath-text');
        const breathCount = document.getElementById('breathCount');
        guide.style.display = 'block';

        let breath = 1;
        let phase = 'inhale';

        function updateBreath() {
            if (phase === 'inhale') {
                breathText.textContent = 'Inhale';
                setTimeout(() => {
                    phase = 'exhale';
                    updateBreath();
                }, 4000);
            } else {
                breathText.textContent = 'Exhale';
                setTimeout(() => {
                    if (breath < 3) {
                        breath++;
                        breathCount.textContent = breath;
                        phase = 'inhale';
                        updateBreath();
                    } else {
                        breathText.textContent = '✓ Done';
                        // Auto-check the exercise
                        const checkbox = document.querySelector('#exercise2 .exercise-check');
                        if (!checkbox.checked) {
                            checkbox.checked = true;
                            checkbox.dispatchEvent(new Event('change'));
                        }
                    }
                }, 6000);
            }
        }

        updateBreath();
    }

    // Anger prompts
    document.querySelectorAll('.anger-prompt').forEach(chip => {
        chip.addEventListener('click', function() {
            const prompt = this.dataset.prompt;
            if (angerText.value) {
                angerText.value += '\n' + prompt + ' ';
            } else {
                angerText.value = prompt + ' ';
            }
            angerText.focus();
            angerText.dispatchEvent(new Event('input'));
        });
    });

    // Word count and release button
    angerText.addEventListener('input', function() {
        const text = this.value.trim();
        const wordCount = text ? text.split(/\s+/).length : 0;
        document.getElementById('wordCount').textContent = wordCount;

        if (wordCount >= 5) {
            releaseBtn.disabled = false;
        } else {
            releaseBtn.disabled = true;
        }
    });

    // Release button
    let released = false;
    releaseBtn.addEventListener('click', function() {
        releaseCard.style.display = 'none';
        releasedCard.style.display = 'block';
        released = true;

        toStep3Btn.disabled = false;
        document.getElementById('step2Hint').textContent = 'Ready to continue!';
        document.getElementById('step2Hint').classList.add('ready');
    });

    // Format time
    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    // Step navigation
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
        document.getElementById('finalExerciseCount').textContent = exercisesCompleted;
        document.getElementById('finalWordCount').textContent = document.getElementById('wordCount').textContent;

        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        document.getElementById('finalTimeSpent').textContent = formatTime(elapsed);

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