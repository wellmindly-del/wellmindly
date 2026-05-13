@extends('homenew.template.newlayout')

@section('hero')

<!-- Hero Section -->
<section class="hero-section" style="padding: 170px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="hero-title">
                    Grounding Breath
                    <svg class="hero-title-vector" width="180" height="50" viewBox="0 0 211 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M208.755 24.9357C205.465 26.4953 198.056 30.5981 191.755 32.5065C179.923 36.9642 165.32 39.0716 154.32 36.2691C150.791 35.2042 147.852 33.4329 145.437 31.1336C147.03 28.6557 148.451 26.0863 149.533 23.3371C150.242 21.4204 150.982 19.4683 151.144 17.4194C151.267 14.9799 150.759 12.5447 150.205 10.1902C149.597 7.77449 148.864 5.27763 147.241 3.33463C144.318 -0.00648799 141.066 -0.434053 137.66 2.53013C129.531 9.42427 134.619 23.6578 140.217 30.7515C140.493 31.117 140.774 31.4582 141.065 31.8041C140.429 32.734 139.786 33.6309 139.142 34.5121C135.678 39.4003 131.333 44.6786 127.77 47.7499C117.998 56.6156 105.411 62.2012 96.0973 53.4983C89.4276 48.2814 87.9258 39.9909 86.933 30.3663C86.3262 21.569 84.0779 8.18709 72.7432 8.54293C62.677 10.0683 55.0057 17.3728 47.1847 23.293C39.4541 29.1712 32.0739 35.2675 23.437 38.4681C18.1139 40.3704 11.5387 40.7241 5.90087 40.3161C4.50501 40.2071 3.12736 39.9095 1.76361 39.5944C1.47907 39.5533 1.17002 39.6282 0.931806 39.8022C0.144928 40.3523 0.443131 41.7336 1.44264 41.848C4.60766 42.7123 7.8947 42.8004 11.1548 42.7388C14.8731 42.7104 18.6037 42.3709 22.2036 41.3894C27.4177 40.0811 32.0955 37.2876 36.567 34.3907C43.5981 29.8128 50.0486 24.4238 56.7701 19.4287C62.1442 15.2718 68.9024 11.4356 73.8397 11.4609C84.4363 12.4495 82.7999 28.2685 85.0878 39.5757C86.0444 44.3853 87.7681 49.2385 90.9555 53.0358C96.1209 58.6384 102.479 62.3068 110.296 60.7775C123.171 58.5572 133.38 47.9328 140.81 37.8096C141.676 36.6272 142.551 35.4379 143.397 34.226C148.017 38.4537 153.95 40.7356 160.38 41.0613C169.244 42.1082 178.129 40.7907 186.658 38.3487C193.687 36.292 200.608 33.8047 206.968 30.143C208.162 29.354 209.72 28.8967 210.6 27.7545C211.398 26.5144 210.245 24.7282 208.755 24.9357Z" fill="#4CAF50"/>
                    </svg>
                </h1>
                <p class="hero-subtitle">When things feel tense, breathing slowly can help your body find its way back to calm. Choose a breathing pattern and follow the rhythm.</p>
            </div>
        </div>
    </div>
</section>

<!-- Breathing Exercise Section -->
<section class="therapy-cards-section" style="padding: 20px 0 80px;">
    <div class="container">
        <form method="POST" action="{{ route('complete.tool.exercise', $tool) }}" id="breathingForm">
            @csrf
            <input type="hidden" name="pattern" id="patternInput" value="">
            <input type="hidden" name="cycles_completed" id="cyclesInput" value="0">

            <!-- STEP 1: Choose Pattern -->
            <div id="step1" class="step-section">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge">
                            <span class="badge-number">1</span>
                            <span class="badge-text">Step 1</span>
                        </div>
                        <h2 class="section-title">Choose a Breathing Pattern</h2>
                        <p class="section-subtitle">Select a calming breathing technique that suits you</p>
                    </div>
                </div>

                @php
                    $patterns = [
                        'box' => [
                            'emoji' => '🧘',
                            'title' => 'Box Breathing',
                            'description' => 'Inhale 4s → Hold 4s → Exhale 4s → Hold 4s',
                            'color' => '#4CAF50',
                            'phases' => [
                                ['name' => 'Inhale', 'duration' => 4],
                                ['name' => 'Hold', 'duration' => 4],
                                ['name' => 'Exhale', 'duration' => 4],
                                ['name' => 'Hold', 'duration' => 4]
                            ]
                        ],
                        '478' => [
                            'emoji' => '🌿',
                            'title' => '4-7-8 Breathing',
                            'description' => 'Inhale 4s → Hold 7s → Exhale 8s',
                            'color' => '#2196F3',
                            'phases' => [
                                ['name' => 'Inhale', 'duration' => 4],
                                ['name' => 'Hold', 'duration' => 7],
                                ['name' => 'Exhale', 'duration' => 8]
                            ]
                        ],
                        'slow' => [
                            'emoji' => '🌊',
                            'title' => 'Slow Calm Breath',
                            'description' => 'Inhale 5s → Exhale 5s',
                            'color' => '#9C27B0',
                            'phases' => [
                                ['name' => 'Inhale', 'duration' => 5],
                                ['name' => 'Exhale', 'duration' => 5]
                            ]
                        ]
                    ];
                @endphp

                <div class="row justify-content-center mb-5">
                    <div class="col-lg-10">
                        <div class="activity-list">
                            @foreach($patterns as $value => $pattern)
                            <div class="animate-on-scroll">
                                <label class="activity-card-wrapper">
                                    <input type="radio" name="pattern_select" value="{{ $value }}" class="activity-radio" required>
                                    <div class="activity-card" data-pattern="{{ $value }}" data-color="{{ $pattern['color'] }}">
                                        <div class="activity-icon-wrapper" style="background: {{ $pattern['color'] }}20; color: {{ $pattern['color'] }};">
                                            <span class="activity-emoji">{{ $pattern['emoji'] }}</span>
                                        </div>
                                        <div class="activity-content">
                                            <h5 class="activity-title">{{ $pattern['title'] }}</h5>
                                            <p class="activity-description">{{ $pattern['description'] }}</p>
                                        </div>
                                        <div class="activity-check">
                                            <i class="fas fa-check-circle"></i>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Cycle Duration Selector -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="duration-selector-card">
                            <h5 class="duration-title">
                                <i class="fas fa-clock me-2"></i>
                                How many cycles?
                            </h5>
                            <p class="duration-hint">Each cycle includes one full breathing round</p>
                            <div class="cycle-options">
                                <label class="cycle-option">
                                    <input type="radio" name="cycles" value="3" checked>
                                    <div class="cycle-chip">
                                        <span class="cycle-number">3</span>
                                        <span class="cycle-label">cycles</span>
                                        <span class="cycle-time">~1 min</span>
                                    </div>
                                </label>
                                <label class="cycle-option">
                                    <input type="radio" name="cycles" value="5">
                                    <div class="cycle-chip">
                                        <span class="cycle-number">5</span>
                                        <span class="cycle-label">cycles</span>
                                        <span class="cycle-time">~2 min</span>
                                    </div>
                                </label>
                                <label class="cycle-option">
                                    <input type="radio" name="cycles" value="10">
                                    <div class="cycle-chip">
                                        <span class="cycle-number">10</span>
                                        <span class="cycle-label">cycles</span>
                                        <span class="cycle-time">~4 min</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Start Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg start-breathing-btn" id="startBreathingBtn" disabled>
                            <i class="fas fa-wind me-2"></i>
                            Start Breathing
                        </button>
                        <p class="start-hint mt-3" id="startHint">Select a breathing pattern to begin</p>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Breathing Exercise -->
            <div id="step2" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge active">
                            <span class="badge-number">2</span>
                            <span class="badge-text">Step 2</span>
                        </div>
                        <h2 class="section-title">Follow the Breath</h2>
                        <p class="section-subtitle" id="patternTitle">Breathe with the circle</p>
                    </div>
                </div>

                <!-- Main Breathing Circle -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="breathing-container">
                            <!-- Breathing Circle -->
                            <div class="breathing-circle-wrapper">
                                <div class="breathing-outer-ring" id="outerRing">
                                    <svg class="breathing-progress-ring" viewBox="0 0 300 300">
                                        <circle class="progress-bg" cx="150" cy="150" r="140"/>
                                        <circle class="progress-bar" id="breathProgressBar" cx="150" cy="150" r="140"/>
                                    </svg>
                                </div>
                                <div class="breathing-circle" id="breathingCircle">
                                    <div class="breathing-inner">
                                        <div class="breath-phase" id="breathPhase">Ready</div>
                                        <div class="breath-countdown" id="breathCountdown">-</div>
                                        <div class="breath-instruction" id="breathInstruction">Press start to begin</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cycle Counter -->
                            <div class="cycle-counter">
                                <div class="cycle-info">
                                    <span class="current-cycle" id="currentCycle">0</span>
                                    <span class="cycle-separator">/</span>
                                    <span class="total-cycles" id="totalCycles">3</span>
                                </div>
                                <span class="cycle-text">cycles completed</span>
                            </div>

                            <!-- Phase Indicator -->
                            <div class="phase-indicator" id="phaseIndicator">
                                <div class="phase-dot active" data-phase="inhale">
                                    <span class="phase-icon">↑</span>
                                    <span>Inhale</span>
                                </div>
                                <div class="phase-line"></div>
                                <div class="phase-dot" data-phase="hold1">
                                    <span class="phase-icon">•</span>
                                    <span>Hold</span>
                                </div>
                                <div class="phase-line"></div>
                                <div class="phase-dot" data-phase="exhale">
                                    <span class="phase-icon">↓</span>
                                    <span>Exhale</span>
                                </div>
                                <div class="phase-line" id="holdLine2"></div>
                                <div class="phase-dot" data-phase="hold2" id="holdPhase2">
                                    <span class="phase-icon">•</span>
                                    <span>Hold</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Controls -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-6">
                        <div class="breathing-controls">
                            <button type="button" class="control-btn pause-btn" id="pauseBtn">
                                <i class="fas fa-pause" id="pauseIcon"></i>
                                <span id="pauseText">Pause</span>
                            </button>
                            <button type="button" class="control-btn stop-btn" id="stopBtn">
                                <i class="fas fa-stop"></i>
                                <span>Stop</span>
                            </button>
                            <button type="button" class="control-btn skip-btn" id="skipBtn">
                                <i class="fas fa-forward"></i>
                                <span>Finish Early</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Encouragement -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <div class="encouragement-card" id="encouragementCard">
                            <span class="encouragement-emoji">🌿</span>
                            <p class="encouragement-text" id="encouragementText">Focus on your breath. Let everything else fade away.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Reflection -->
            <div id="step3" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge completed">
                            <span class="badge-number"><i class="fas fa-check"></i></span>
                            <span class="badge-text">Complete</span>
                        </div>
                        <h2 class="section-title">You are doing something good for yourself.</h2>
                        <p class="section-subtitle">Small pauses can change a lot.</p>
                    </div>
                </div>

                <!-- Completion Stats -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="completion-card breathing-completion">
                            <div class="completion-icon breathing-icon">
                                <i class="fas fa-lungs"></i>
                            </div>
                            <h3>Taking a step is already progress.</h3>
                            <p>You practiced <strong id="completedPatternName">Box Breathing</strong></p>
                            
                            <div class="completion-stats">
                                <div class="stat-item">
                                    <span class="stat-value" id="statCycles">3</span>
                                    <span class="stat-label">Cycles</span>
                                </div>
                                <div class="stat-divider"></div>
                                <div class="stat-item">
                                    <span class="stat-value" id="statBreaths">12</span>
                                    <span class="stat-label">Breaths</span>
                                </div>
                                <div class="stat-divider"></div>
                                <div class="stat-item">
                                    <span class="stat-value" id="statTime">~2</span>
                                    <span class="stat-label">Minutes</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reflection -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="reflection-card">
                            <h4 class="reflection-title">
                                <i class="fas fa-smile me-2"></i>
                                How do you feel now?
                            </h4>
                            
                            <div class="feeling-selector mb-4">
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="much_calmer">
                                    <div class="feeling-chip better">
                                        <span>😌</span> Much Calmer
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="slightly_calmer">
                                    <div class="feeling-chip slightly">
                                        <span>🙂</span> A Bit Calmer
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="same">
                                    <div class="feeling-chip same">
                                        <span>😐</span> About Same
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="not_sure">
                                    <div class="feeling-chip unsure">
                                        <span>🤔</span> Not Sure
                                    </div>
                                </label>
                            </div>

                            <h4 class="reflection-title mt-4">
                                <i class="fas fa-pen me-2"></i>
                                What did you notice?
                            </h4>
                            <textarea
                                name="reflection"
                                rows="4"
                                class="reflection-textarea"
                                placeholder="How did your body feel? Did your mind become calmer?"
                            ></textarea>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="submit" class="btn btn-primary btn-lg finish-btn breathing-finish">
                            <i class="fas fa-leaf me-2"></i>
                            See What Might Help Next
                        </button>
                    </div>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-bar-container">
                <div class="progress-steps">
                    <div class="progress-step-item active" data-step="1">
                        <div class="step-dot">1</div>
                        <span>Choose</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-step-item" data-step="2">
                        <div class="step-dot">2</div>
                        <span>Breathe</span>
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
        --breath-color: #4CAF50;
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
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    }

    .step-badge.completed {
        background: linear-gradient(135deg, #e8f5e9 0%, #a5d6a7 100%);
    }

    .badge-number {
        width: 24px;
        height: 24px;
        background: var(--breath-color);
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-text {
        font-size: 14px;
        font-weight: 600;
        color: #666;
    }

    /* Activity Cards */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .activity-card-wrapper {
        cursor: pointer;
        display: block;
    }

    .activity-radio {
        display: none;
    }

    .activity-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        border: 3px solid transparent;
    }

    .activity-card:hover {
        transform: translateX(10px);
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
    }

    .activity-radio:checked + .activity-card {
        border-color: var(--breath-color);
        background: linear-gradient(135deg, #f1f8e9 0%, #fff 100%);
        transform: translateX(10px);
    }

    .activity-icon-wrapper {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .activity-emoji {
        font-size: 28px;
    }

    .activity-content {
        flex-grow: 1;
    }

    .activity-title {
        font-size: 18px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 5px;
    }

    .activity-description {
        font-size: 14px;
        color: #666;
        margin: 0;
    }

    .activity-check {
        font-size: 24px;
        color: #ddd;
        transition: all 0.3s ease;
    }

    .activity-radio:checked + .activity-card .activity-check {
        color: var(--breath-color);
    }

    /* Duration Selector */
    .duration-selector-card {
        background: #fff;
        border-radius: 20px;
        padding: 25px 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        text-align: center;
    }

    .duration-title {
        color: var(--dark);
        font-weight: 600;
        margin-bottom: 5px;
    }

    .duration-hint {
        color: #888;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .cycle-options {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .cycle-option {
        cursor: pointer;
    }

    .cycle-option input {
        display: none;
    }

    .cycle-chip {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 15px 25px;
        border-radius: 15px;
        border: 2px solid #e0e0e0;
        background: #fff;
        transition: all 0.3s ease;
        min-width: 100px;
    }

    .cycle-chip:hover {
        border-color: var(--breath-color);
    }

    .cycle-option input:checked + .cycle-chip {
        border-color: var(--breath-color);
        background: linear-gradient(135deg, #e8f5e9 0%, #fff 100%);
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.2);
    }

    .cycle-number {
        font-size: 28px;
        font-weight: 700;
        color: var(--dark);
    }

    .cycle-label {
        font-size: 12px;
        color: #888;
        text-transform: uppercase;
    }

    .cycle-time {
        font-size: 11px;
        color: var(--breath-color);
        font-weight: 600;
        margin-top: 5px;
    }

    /* Start Button */
    .start-breathing-btn {
        padding: 18px 60px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 20px;
        background: linear-gradient(135deg, #4CAF50 0%, #43A047 100%);
        border: none;
        box-shadow: 0 4px 20px rgba(76, 175, 80, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .start-breathing-btn:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(76, 175, 80, 0.5);
    }

    .start-breathing-btn:disabled {
        background: #ccc;
        box-shadow: none;
        cursor: not-allowed;
    }

    .start-hint {
        color: #888;
        font-size: 14px;
    }

    .start-hint.ready {
        color: var(--breath-color);
        font-weight: 500;
    }

    /* Breathing Container */
    .breathing-container {
        background: #fff;
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        text-align: center;
    }

    /* Breathing Circle */
    .breathing-circle-wrapper {
        position: relative;
        width: 280px;
        height: 280px;
        margin: 0 auto 30px;
    }

    .breathing-outer-ring {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .breathing-progress-ring {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .progress-bg {
        fill: none;
        stroke: #e8e8e8;
        stroke-width: 8;
    }

    .progress-bar {
        fill: none;
        stroke: var(--breath-color);
        stroke-width: 8;
        stroke-linecap: round;
        stroke-dasharray: 879.65;
        stroke-dashoffset: 879.65;
        transition: stroke-dashoffset 0.5s ease;
    }

    .breathing-circle {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--breath-color) 0%, #81C784 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.5s ease-out, background 0.5s ease;
        box-shadow: 0 10px 40px rgba(76, 175, 80, 0.3);
    }

    .breathing-circle.inhale {
        transform: translate(-50%, -50%) scale(1.3);
    }

    .breathing-circle.hold {
        transform: translate(-50%, -50%) scale(1.3);
    }

    .breathing-circle.exhale {
        transform: translate(-50%, -50%) scale(0.9);
    }

    .breathing-inner {
        text-align: center;
        color: #fff;
    }

    .breath-phase {
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 2px;
        opacity: 0.9;
        margin-bottom: 5px;
    }

    .breath-countdown {
        font-size: 56px;
        font-weight: 700;
        line-height: 1;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }

    .breath-instruction {
        font-size: 12px;
        opacity: 0.8;
        margin-top: 5px;
    }

    /* Cycle Counter */
    .cycle-counter {
        margin-bottom: 25px;
    }

    .cycle-info {
        font-size: 24px;
        font-weight: 600;
        color: var(--dark);
    }

    .current-cycle {
        color: var(--breath-color);
    }

    .cycle-separator {
        margin: 0 5px;
        color: #ccc;
    }

    .total-cycles {
        color: #888;
    }

    .cycle-text {
        display: block;
        font-size: 13px;
        color: #888;
        margin-top: 5px;
    }

    /* Phase Indicator */
    .phase-indicator {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .phase-dot {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
        opacity: 0.4;
        transition: all 0.3s ease;
    }

    .phase-dot.active {
        opacity: 1;
    }

    .phase-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e8e8e8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #666;
        transition: all 0.3s ease;
    }

    .phase-dot.active .phase-icon {
        background: var(--breath-color);
        color: #fff;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4);
    }

    .phase-dot span:last-child {
        font-size: 11px;
        color: #666;
        font-weight: 500;
    }

    .phase-line {
        width: 30px;
        height: 2px;
        background: #e0e0e0;
        margin-bottom: 20px;
    }

    /* Breathing Controls */
    .breathing-controls {
        display: flex;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .control-btn {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        border: 2px solid;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fff;
    }

    .pause-btn {
        border-color: #FF9800;
        color: #FF9800;
    }

    .pause-btn:hover {
        background: #FF9800;
        color: #fff;
    }

    .pause-btn.paused {
        background: var(--breath-color);
        border-color: var(--breath-color);
        color: #fff;
    }

    .stop-btn {
        border-color: #f44336;
        color: #f44336;
    }

    .stop-btn:hover {
        background: #f44336;
        color: #fff;
    }

    .skip-btn {
        border-color: #9E9E9E;
        color: #666;
    }

    .skip-btn:hover {
        background: #9E9E9E;
        color: #fff;
    }

    /* Encouragement */
    .encouragement-card {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        padding: 20px 30px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .encouragement-emoji {
        font-size: 28px;
    }

    .encouragement-text {
        font-size: 15px;
        color: #2E7D32;
        margin: 0;
        font-weight: 500;
    }

    /* Completion Card */
    .completion-card {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
        border-radius: 25px;
        padding: 40px;
        text-align: center;
        border: 2px solid #a5d6a7;
    }

    .completion-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #4CAF50 0%, #43A047 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 36px;
        color: #fff;
        animation: breathPulse 2s infinite;
    }

    @keyframes breathPulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .completion-card h3 {
        color: #2E7D32;
        font-size: 28px;
        margin-bottom: 10px;
    }

    .completion-card > p {
        color: #555;
        font-size: 16px;
        margin-bottom: 25px;
    }

    .completion-stats {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 30px;
        flex-wrap: wrap;
    }

    .stat-item {
        text-align: center;
    }

    .stat-value {
        display: block;
        font-size: 32px;
        font-weight: 700;
        color: #2E7D32;
    }

    .stat-label {
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
    }

    .stat-divider {
        width: 2px;
        height: 40px;
        background: #a5d6a7;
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
        background: #F3E5F5;
        border-color: #9C27B0;
        color: #7B1FA2;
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
        border-color: var(--breath-color);
        box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
    }

    /* Finish Button */
    .breathing-finish {
        padding: 18px 60px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: linear-gradient(135deg, #4CAF50 0%, #43A047 100%);
        border: none;
        box-shadow: 0 4px 20px rgba(76, 175, 80, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .breathing-finish:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(76, 175, 80, 0.5);
    }

    /* Progress Bar */
    .progress-bar-container {
        position: relative;
        bottom: 0;
        top: 35px;
        left: 0;
        right: 0;
        background: #fff;
        padding: 15px 20px;
        box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
        z-index: 100;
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
        background: linear-gradient(135deg, var(--breath-color) 0%, #43A047 100%);
        color: #fff;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4);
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
        background: linear-gradient(135deg, var(--breath-color) 0%, #43A047 100%);
        transition: width 0.5s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .breathing-container {
            padding: 25px;
        }

        .breathing-circle-wrapper {
            width: 220px;
            height: 220px;
        }

        .breathing-circle {
            width: 160px;
            height: 160px;
        }

        .breath-countdown {
            font-size: 42px;
        }

        .phase-indicator {
            gap: 5px;
        }

        .phase-line {
            width: 15px;
        }

        .phase-icon {
            width: 32px;
            height: 32px;
            font-size: 14px;
        }

        .breathing-controls {
            gap: 8px;
        }

        .control-btn {
            padding: 10px 18px;
            font-size: 12px;
        }

        .completion-stats {
            gap: 15px;
        }

        .stat-value {
            font-size: 24px;
        }
    }

    .therapy-cards-section {
        padding-bottom: 120px !important;
    }
</style>

<script>
    // Breathing Patterns Configuration
    const breathingPatterns = {
        'box': {
            name: 'Box Breathing',
            emoji: '🧘',
            color: '#4CAF50',
            phases: [
                { name: 'Inhale', duration: 4, action: 'inhale' },
                { name: 'Hold', duration: 4, action: 'hold' },
                { name: 'Exhale', duration: 4, action: 'exhale' },
                { name: 'Hold', duration: 4, action: 'hold' }
            ],
            hasSecondHold: true
        },
        '478': {
            name: '4-7-8 Breathing',
            emoji: '🌿',
            color: '#2196F3',
            phases: [
                { name: 'Inhale', duration: 4, action: 'inhale' },
                { name: 'Hold', duration: 7, action: 'hold' },
                { name: 'Exhale', duration: 8, action: 'exhale' }
            ],
            hasSecondHold: false
        },
        'slow': {
            name: 'Slow Calm Breath',
            emoji: '🌊',
            color: '#9C27B0',
            phases: [
                { name: 'Inhale', duration: 5, action: 'inhale' },
                { name: 'Exhale', duration: 5, action: 'exhale' }
            ],
            hasSecondHold: false
        }
    };

    // Encouragement Messages
    const encouragements = [
        { emoji: '🌿', text: 'Focus on your breath. Let everything else fade away.' },
        { emoji: '🌊', text: 'Like waves, let your breath flow naturally.' },
        { emoji: '✨', text: 'With each breath, you become more calm.' },
        { emoji: '🍃', text: 'Breathe in peace, breathe out tension.' },
        { emoji: '💫', text: 'You are doing wonderfully. Keep going.' },
        { emoji: '🌸', text: 'Each breath is a gift of calm.' },
        { emoji: '☁️', text: 'Let your thoughts drift like clouds.' },
        { emoji: '🌙', text: 'Find your center with each breath.' }
    ];

    // Variables
    let selectedPattern = null;
    let selectedCycles = 3;
    let currentCycle = 0;
    let currentPhaseIndex = 0;
    let phaseTimeRemaining = 0;
    let breathInterval = null;
    let isPaused = false;
    let totalBreaths = 0;

    // DOM Elements
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const startBtn = document.getElementById('startBreathingBtn');
    const startHint = document.getElementById('startHint');
    const pauseBtn = document.getElementById('pauseBtn');
    const stopBtn = document.getElementById('stopBtn');
    const skipBtn = document.getElementById('skipBtn');
    const breathingCircle = document.getElementById('breathingCircle');
    const breathPhase = document.getElementById('breathPhase');
    const breathCountdown = document.getElementById('breathCountdown');
    const breathInstruction = document.getElementById('breathInstruction');
    const currentCycleEl = document.getElementById('currentCycle');
    const totalCyclesEl = document.getElementById('totalCycles');
    const progressFill = document.getElementById('progressFill');
    const progressFill2 = document.getElementById('progressFill2');
    const breathProgressBar = document.getElementById('breathProgressBar');
    const holdPhase2 = document.getElementById('holdPhase2');
    const holdLine2 = document.getElementById('holdLine2');

    // Circle circumference for progress
    const circumference = 2 * Math.PI * 140;
    breathProgressBar.style.strokeDasharray = circumference;

    // Pattern Selection
    document.querySelectorAll('.activity-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            selectedPattern = this.value;
            startBtn.disabled = false;
            startHint.textContent = `Ready: ${breathingPatterns[selectedPattern].name}`;
            startHint.classList.add('ready');
            
            // Update CSS color variable
            document.documentElement.style.setProperty('--breath-color', breathingPatterns[selectedPattern].color);
        });
    });

    // Cycle Selection
    document.querySelectorAll('input[name="cycles"]').forEach(radio => {
        radio.addEventListener('change', function() {
            selectedCycles = parseInt(this.value);
        });
    });

    // Start Button
    startBtn.addEventListener('click', function() {
        if (!selectedPattern) return;

        const pattern = breathingPatterns[selectedPattern];

        // Update UI for step 2
        document.getElementById('patternTitle').textContent = pattern.name;
        totalCyclesEl.textContent = selectedCycles;

        // Show/hide second hold phase based on pattern
        if (pattern.hasSecondHold) {
            holdPhase2.style.display = 'flex';
            holdLine2.style.display = 'block';
        } else {
            holdPhase2.style.display = 'none';
            holdLine2.style.display = 'none';
        }

        // Store pattern in hidden input
        document.getElementById('patternInput').value = selectedPattern;

        // Switch to step 2
        step1.style.display = 'none';
        step2.style.display = 'block';

        // Update progress bar
        document.querySelector('[data-step="1"]').classList.remove('active');
        document.querySelector('[data-step="1"]').classList.add('completed');
        document.querySelector('[data-step="2"]').classList.add('active');
        progressFill.style.width = '100%';

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Start breathing exercise after a short delay
        setTimeout(startBreathing, 1000);
    });

    // Start Breathing
    function startBreathing() {
        const pattern = breathingPatterns[selectedPattern];
        currentPhaseIndex = 0;
        phaseTimeRemaining = pattern.phases[0].duration;
        
        updatePhaseDisplay();
        
        breathInterval = setInterval(breathTick, 1000);
    }

    // Breath Tick
    function breathTick() {
        if (isPaused) return;

        const pattern = breathingPatterns[selectedPattern];
        
        phaseTimeRemaining--;
        breathCountdown.textContent = phaseTimeRemaining;

        // Update progress ring
        const currentPhase = pattern.phases[currentPhaseIndex];
        const progress = 1 - (phaseTimeRemaining / currentPhase.duration);
        const offset = circumference * (1 - progress);
        breathProgressBar.style.strokeDashoffset = offset;

        if (phaseTimeRemaining <= 0) {
            // Move to next phase
            currentPhaseIndex++;

            // Count breaths (inhale counts as a breath)
            if (currentPhase.action === 'inhale') {
                totalBreaths++;
            }

            if (currentPhaseIndex >= pattern.phases.length) {
                // Completed one cycle
                currentCycle++;
                currentCycleEl.textContent = currentCycle;
                currentPhaseIndex = 0;

                // Show random encouragement
                if (currentCycle < selectedCycles) {
                    showEncouragement();
                }

                if (currentCycle >= selectedCycles) {
                    // Exercise complete
                    completeExercise();
                    return;
                }
            }

            // Start next phase
            phaseTimeRemaining = pattern.phases[currentPhaseIndex].duration;
            updatePhaseDisplay();
        }
    }

    // Update Phase Display
    function updatePhaseDisplay() {
        const pattern = breathingPatterns[selectedPattern];
        const phase = pattern.phases[currentPhaseIndex];

        breathPhase.textContent = phase.name;
        breathCountdown.textContent = phaseTimeRemaining;
        breathProgressBar.style.strokeDashoffset = circumference;

        // Update instructions
        switch (phase.action) {
            case 'inhale':
                breathInstruction.textContent = 'Breathe in slowly through your nose';
                break;
            case 'hold':
                breathInstruction.textContent = 'Hold your breath gently';
                break;
            case 'exhale':
                breathInstruction.textContent = 'Breathe out slowly through your mouth';
                break;
        }

        // Animate circle
        breathingCircle.className = 'breathing-circle ' + phase.action;

        // Update phase indicators
        updatePhaseIndicators(phase.action, currentPhaseIndex);
    }

    // Update Phase Indicators
    function updatePhaseIndicators(action, index) {
        const pattern = breathingPatterns[selectedPattern];
        const phaseDots = document.querySelectorAll('.phase-dot');
        
        phaseDots.forEach((dot, i) => {
            dot.classList.remove('active');
        });

        // Map phase index to indicator
        let indicatorIndex = 0;
        if (pattern.phases.length === 4) {
            // Box breathing: inhale, hold, exhale, hold
            indicatorIndex = index;
        } else if (pattern.phases.length === 3) {
            // 4-7-8: inhale, hold, exhale
            indicatorIndex = index;
        } else {
            // Slow: inhale, exhale
            indicatorIndex = index === 0 ? 0 : 2;
        }

        if (phaseDots[indicatorIndex]) {
            phaseDots[indicatorIndex].classList.add('active');
        }
    }

    // Show Encouragement
    function showEncouragement() {
        const encouragement = encouragements[Math.floor(Math.random() * encouragements.length)];
        document.querySelector('.encouragement-emoji').textContent = encouragement.emoji;
        document.getElementById('encouragementText').textContent = encouragement.text;
        
        const card = document.getElementById('encouragementCard');
        card.style.transform = 'scale(1.05)';
        setTimeout(() => card.style.transform = 'scale(1)', 300);
    }

    // Pause Button
    pauseBtn.addEventListener('click', function() {
        isPaused = !isPaused;
        updatePauseButton();
    });

    function updatePauseButton() {
        const pauseIcon = document.getElementById('pauseIcon');
        const pauseText = document.getElementById('pauseText');
        
        if (isPaused) {
            pauseIcon.className = 'fas fa-play';
            pauseText.textContent = 'Resume';
            pauseBtn.classList.add('paused');
            breathingCircle.style.animationPlayState = 'paused';
        } else {
            pauseIcon.className = 'fas fa-pause';
            pauseText.textContent = 'Pause';
            pauseBtn.classList.remove('paused');
            breathingCircle.style.animationPlayState = 'running';
        }
    }

    // Stop Button
    stopBtn.addEventListener('click', function() {
        if (confirm('Are you sure you want to stop the exercise?')) {
            clearInterval(breathInterval);
            // Go back to step 1
            step2.style.display = 'none';
            step1.style.display = 'block';
            resetExercise();
            
            // Update progress bar
            document.querySelector('[data-step="1"]').classList.add('active');
            document.querySelector('[data-step="1"]').classList.remove('completed');
            document.querySelector('[data-step="2"]').classList.remove('active');
            progressFill.style.width = '0%';
        }
    });

    // Skip Button
    skipBtn.addEventListener('click', function() {
        if (confirm('Are you sure you want to finish early?')) {
            clearInterval(breathInterval);
            completeExercise();
        }
    });

    // Reset Exercise
    function resetExercise() {
        currentCycle = 0;
        currentPhaseIndex = 0;
        totalBreaths = 0;
        isPaused = false;
        currentCycleEl.textContent = '0';
        breathPhase.textContent = 'Ready';
        breathCountdown.textContent = '-';
        breathInstruction.textContent = 'Press start to begin';
        breathingCircle.className = 'breathing-circle';
        breathProgressBar.style.strokeDashoffset = circumference;
    }

    // Complete Exercise
    function completeExercise() {
        clearInterval(breathInterval);

        const pattern = breathingPatterns[selectedPattern];
        const cyclesCompleted = currentCycle > 0 ? currentCycle : 1;
        const estimatedTime = Math.round((cyclesCompleted * pattern.phases.reduce((a, b) => a + b.duration, 0)) / 60);

        // Update completion stats
        document.getElementById('completedPatternName').textContent = pattern.name;
        document.getElementById('statCycles').textContent = cyclesCompleted;
        document.getElementById('statBreaths').textContent = totalBreaths || cyclesCompleted * 2;
        document.getElementById('statTime').textContent = estimatedTime > 0 ? `~${estimatedTime}` : '<1';
        document.getElementById('cyclesInput').value = cyclesCompleted;

        // Switch to step 3
        step2.style.display = 'none';
        step3.style.display = 'block';

        // Update progress bar
        document.querySelector('[data-step="2"]').classList.remove('active');
        document.querySelector('[data-step="2"]').classList.add('completed');
        document.querySelector('[data-step="3"]').classList.add('active');
        progressFill2.style.width = '100%';

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Scroll animation
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.animate-on-scroll').forEach(el => {
        observer.observe(el);
    });
</script>

@endsection