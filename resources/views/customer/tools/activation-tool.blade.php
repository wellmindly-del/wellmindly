@extends('homenew.template.newlayout')

@section('hero')

<!-- Hero Section -->
<section class="hero-section" style="padding: 170px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="hero-title">
                    Activation Exercise
                    <svg class="hero-title-vector" width="180" height="50" viewBox="0 0 211 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M208.755 24.9357C205.465 26.4953 198.056 30.5981 191.755 32.5065C179.923 36.9642 165.32 39.0716 154.32 36.2691C150.791 35.2042 147.852 33.4329 145.437 31.1336C147.03 28.6557 148.451 26.0863 149.533 23.3371C150.242 21.4204 150.982 19.4683 151.144 17.4194C151.267 14.9799 150.759 12.5447 150.205 10.1902C149.597 7.77449 148.864 5.27763 147.241 3.33463C144.318 -0.00648799 141.066 -0.434053 137.66 2.53013C129.531 9.42427 134.619 23.6578 140.217 30.7515C140.493 31.117 140.774 31.4582 141.065 31.8041C140.429 32.734 139.786 33.6309 139.142 34.5121C135.678 39.4003 131.333 44.6786 127.77 47.7499C117.998 56.6156 105.411 62.2012 96.0973 53.4983C89.4276 48.2814 87.9258 39.9909 86.933 30.3663C86.3262 21.569 84.0779 8.18709 72.7432 8.54293C62.677 10.0683 55.0057 17.3728 47.1847 23.293C39.4541 29.1712 32.0739 35.2675 23.437 38.4681C18.1139 40.3704 11.5387 40.7241 5.90087 40.3161C4.50501 40.2071 3.12736 39.9095 1.76361 39.5944C1.47907 39.5533 1.17002 39.6282 0.931806 39.8022C0.144928 40.3523 0.443131 41.7336 1.44264 41.848C4.60766 42.7123 7.8947 42.8004 11.1548 42.7388C14.8731 42.7104 18.6037 42.3709 22.2036 41.3894C27.4177 40.0811 32.0955 37.2876 36.567 34.3907C43.5981 29.8128 50.0486 24.4238 56.7701 19.4287C62.1442 15.2718 68.9024 11.4356 73.8397 11.4609C84.4363 12.4495 82.7999 28.2685 85.0878 39.5757C86.0444 44.3853 87.7681 49.2385 90.9555 53.0358C96.1209 58.6384 102.479 62.3068 110.296 60.7775C123.171 58.5572 133.38 47.9328 140.81 37.8096C141.676 36.6272 142.551 35.4379 143.397 34.226C148.017 38.4537 153.95 40.7356 160.38 41.0613C169.244 42.1082 178.129 40.7907 186.658 38.3487C193.687 36.292 200.608 33.8047 206.968 30.143C208.162 29.354 209.72 28.8967 210.6 27.7545C211.398 26.5144 210.245 24.7282 208.755 24.9357Z" fill="#F9A825"/>
                    </svg>
                </h1>
                <p class="hero-subtitle">When energy feels low, one small action can help. Pick something simple and try it for a few minutes. You do not have to do everything at once.</p>
            </div>
        </div>
    </div>
</section>

<!-- Activation Exercise Section -->
<section class="therapy-cards-section" style="padding: 20px 0 80px;">
    <div class="container">
        <form method="POST" action="{{ route('complete.tool.exercise', $tool) }}" id="activationForm">
            @csrf

            <!-- Step 1: Choose Activity -->
            <div id="step1" class="step-section">
                <!-- Section Title -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge">
                            <span class="badge-number">1</span>
                            <span class="badge-text">Step 1</span>
                        </div>
                        <h2 class="section-title">Choose Your Activity</h2>
                        <p class="section-subtitle">Choose one small activity. That is enough.</p>
                    </div>
                </div>

                <!-- Activity Cards -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-10">
                        @php
                            $activities = [
                                'walk' => [
                                    'emoji' => '🚶',
                                    'title' => 'Take a Walk',
                                    'description' => 'Take a short 5-minute walk around your space',
                                    'color' => '#4CAF50'
                                ],
                                'stretch' => [
                                    'emoji' => '🧘',
                                    'title' => 'Stretch & Move',
                                    'description' => 'Stretch your body for a few minutes',
                                    'color' => '#9C27B0'
                                ],
                                'music' => [
                                    'emoji' => '🎧',
                                    'title' => 'Listen to Music',
                                    'description' => 'Play a favorite song that lifts your mood',
                                    'color' => '#2196F3'
                                ],
                                'tidy' => [
                                    'emoji' => '🧹',
                                    'title' => 'Tidy Up',
                                    'description' => 'Tidy a small space around you',
                                    'color' => '#FF9800'
                                ],
                                'message' => [
                                    'emoji' => '💬',
                                    'title' => 'Reach Out',
                                    'description' => 'Send a message to someone you trust',
                                    'color' => '#E91E63'
                                ]
                            ];
                        @endphp

                        <div class="activity-list">
                            @foreach($activities as $value => $activity)
                            <div class="animate-on-scroll">
                                <label class="activity-card-wrapper">
                                    <input type="radio" name="activity" value="{{ $value }}" class="activity-radio" required>
                                    <div class="activity-card" data-activity="{{ $activity['title'] }}">
                                        <div class="activity-icon-wrapper" style="background: {{ $activity['color'] }}20; color: {{ $activity['color'] }};">
                                            <span class="activity-emoji">{{ $activity['emoji'] }}</span>
                                        </div>
                                        <div class="activity-content">
                                            <h5 class="activity-title">{{ $activity['title'] }}</h5>
                                            <p class="activity-description">{{ $activity['description'] }}</p>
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

                <!-- Start Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg start-activity-btn" id="startActivityBtn" disabled>
                            <i class="fas fa-play me-2"></i>
                            Start Activity
                        </button>
                        <p class="start-hint mt-3" id="startHint">Select an activity to begin</p>
                    </div>
                </div>
            </div>

            <!-- Step 2: Timer Section -->
            <div id="step2" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge active">
                            <span class="badge-number">2</span>
                            <span class="badge-text">Step 2</span>
                        </div>
                        <h2 class="section-title">Do Your Activity</h2>
                        <p class="section-subtitle" id="selectedActivityText">Focus on your chosen activity</p>
                    </div>
                </div>

                <!-- Countdown Timer -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="timer-container animate-on-scroll">
                            <!-- Timer Circle -->
                            <div class="countdown-wrapper">
                                <div class="countdown-circle" id="countdownCircle">
                                    <svg class="progress-ring" width="280" height="280">
                                        <circle class="progress-ring-bg" cx="140" cy="140" r="130" />
                                        <circle class="progress-ring-circle" id="progressCircle" cx="140" cy="140" r="130" />
                                    </svg>
                                    <div class="countdown-inner">
                                        <div class="countdown-time">
                                            <span id="minutes">05</span>
                                            <span class="colon">:</span>
                                            <span id="seconds">00</span>
                                        </div>
                                        <div class="countdown-label" id="timerLabel">minutes remaining</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Timer Controls -->
                            <div class="timer-controls">
                                <button type="button" class="control-btn pause-btn" id="pauseBtn">
                                    <i class="fas fa-pause" id="pauseIcon"></i>
                                    <span id="pauseText">Pause</span>
                                </button>
                                <button type="button" class="control-btn reset-btn" id="resetBtn">
                                    <i class="fas fa-redo"></i>
                                    <span>Reset</span>
                                </button>
                                <button type="button" class="control-btn skip-btn" id="skipBtn">
                                    <i class="fas fa-forward"></i>
                                    <span>Skip</span>
                                </button>
                            </div>

                            <!-- Activity Reminder -->
                            <div class="activity-reminder" id="activityReminder">
                                <div class="reminder-emoji" id="reminderEmoji">🚶</div>
                                <div class="reminder-text">
                                    <strong id="reminderTitle">Take a Walk</strong>
                                    <p>Focus on this activity. Small steps make a big difference!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Encouragement Messages -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <div class="encouragement-card" id="encouragementCard">
                            <div class="encouragement-icon">💪</div>
                            <p class="encouragement-text" id="encouragementText">You're doing great! Keep going!</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Reflection Section -->
            <div id="step3" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge completed">
                            <span class="badge-number"><i class="fas fa-check"></i></span>
                            <span class="badge-text">Step 3</span>
                        </div>
                        <h2 class="section-title">Taking a step is already progress.</h2>
                        <p class="section-subtitle">You are doing something good for yourself.</p>
                    </div>
                </div>

                <!-- Completion Celebration -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8 animate-on-scroll">
                        <div class="completion-card">
                            <div class="completion-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <h3>Small pauses can change a lot.</h3>
                            <p>You spent <strong id="timeSpent">5 minutes</strong> on <strong id="completedActivity">your activity</strong></p>
                            <div class="completion-stats">
                                <div class="stat-item">
                                    <span class="stat-value" id="statMinutes">5</span>
                                    <span class="stat-label">Minutes</span>
                                </div>
                                <div class="stat-divider"></div>
                                <div class="stat-item">
                                    <span class="stat-value">1</span>
                                    <span class="stat-label">Activity</span>
                                </div>
                                <div class="stat-divider"></div>
                                <div class="stat-item">
                                    <span class="stat-value">✓</span>
                                    <span class="stat-label">Done</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Feeling Selector -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8 animate-on-scroll">
                        <div class="reflection-card">
                            <h4 class="reflection-title">
                                <i class="fas fa-smile me-2"></i>
                                How do you feel now?
                            </h4>
                            
                            <div class="feeling-selector mb-4">
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="much_better">
                                    <div class="feeling-chip better">
                                        <span>😊</span> Much Better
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
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="not_sure">
                                    <div class="feeling-chip unsure">
                                        <span>🤔</span> Not Sure
                                    </div>
                                </label>
                            </div>

                            <h4 class="reflection-title mt-4">
                                <i class="fas fa-pen me-2"></i>
                                Share your experience
                            </h4>
                            <textarea
                                name="reflection"
                                rows="4"
                                class="reflection-textarea"
                                placeholder="How did the activity make you feel? What did you notice?"
                            ></textarea>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="submit" class="btn btn-primary btn-lg finish-btn">
                            <i class="fas fa-flag-checkered me-2"></i>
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
                        <span>Activity</span>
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
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
    }

    .step-badge.completed {
        background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
    }

    .badge-number {
        width: 24px;
        height: 24px;
        background: var(--primary);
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
        border-color: var(--primary);
        background: linear-gradient(135deg, #fff9e6 0%, #fff 100%);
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
        color: var(--primary);
    }

    /* Start Button */
    .start-activity-btn {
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

    .start-activity-btn:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(76, 175, 80, 0.5);
    }

    .start-activity-btn:disabled {
        background: #ccc;
        box-shadow: none;
        cursor: not-allowed;
    }

    .start-hint {
        color: #888;
        font-size: 14px;
    }

    .start-hint.ready {
        color: #4CAF50;
        font-weight: 500;
    }

    /* Timer Container */
    .timer-container {
        background: #fff;
        border-radius: 30px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    /* Countdown Circle */
    .countdown-wrapper {
        display: flex;
        justify-content: center;
        margin-bottom: 30px;
    }

    .countdown-circle {
        position: relative;
        width: 280px;
        height: 280px;
    }

    .progress-ring {
        transform: rotate(-90deg);
    }

    .progress-ring-bg {
        fill: none;
        stroke: #e8e8e8;
        stroke-width: 12;
    }

    .progress-ring-circle {
        fill: none;
        stroke: url(#gradient);
        stroke-width: 12;
        stroke-linecap: round;
        stroke-dasharray: 816.81;
        stroke-dashoffset: 0;
        transition: stroke-dashoffset 1s linear;
    }

    .countdown-inner {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    .countdown-time {
        font-size: 64px;
        font-weight: 700;
        color: var(--dark);
        font-family: 'Courier New', monospace;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .countdown-time .colon {
        animation: blink 1s infinite;
    }

    @keyframes blink {
        0%, 50% { opacity: 1; }
        51%, 100% { opacity: 0; }
    }

    .countdown-label {
        font-size: 14px;
        color: #888;
        margin-top: 5px;
    }

    /* Timer Controls */
    .timer-controls {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-bottom: 30px;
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
    }

    .pause-btn {
        background: #fff;
        border-color: #FF9800;
        color: #FF9800;
    }

    .pause-btn:hover {
        background: #FF9800;
        color: #fff;
    }

    .pause-btn.paused {
        background: #4CAF50;
        border-color: #4CAF50;
        color: #fff;
    }

    .reset-btn {
        background: #fff;
        border-color: #9E9E9E;
        color: #666;
    }

    .reset-btn:hover {
        background: #9E9E9E;
        color: #fff;
    }

    .skip-btn {
        background: #fff;
        border-color: #2196F3;
        color: #2196F3;
    }

    .skip-btn:hover {
        background: #2196F3;
        color: #fff;
    }

    /* Activity Reminder */
    .activity-reminder {
        display: flex;
        align-items: center;
        gap: 20px;
        background: linear-gradient(135deg, #f5f5f5 0%, #eeeeee 100%);
        padding: 20px 30px;
        border-radius: 15px;
    }

    .reminder-emoji {
        font-size: 48px;
    }

    .reminder-text {
        text-align: left;
    }

    .reminder-text strong {
        font-size: 18px;
        color: var(--dark);
    }

    .reminder-text p {
        margin: 5px 0 0;
        color: #666;
        font-size: 14px;
    }

    /* Encouragement Card */
    .encouragement-card {
        background: linear-gradient(135deg, #fff8e1 0%, #ffecb3 100%);
        padding: 20px 30px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
        justify-content: center;
    }

    .encouragement-icon {
        font-size: 32px;
    }

    .encouragement-text {
        font-size: 16px;
        color: #666;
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
        margin-bottom: 25px;
    }

    .completion-stats {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 30px;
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
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(249, 168, 37, 0.1);
    }

    /* Finish Button */
    .finish-btn {
        padding: 18px 60px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
        border: none;
        box-shadow: 0 4px 20px rgba(255, 152, 0, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .finish-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(255, 152, 0, 0.5);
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
        background: linear-gradient(135deg, var(--primary) 0%, #e69100 100%);
        color: #fff;
        box-shadow: 0 4px 15px rgba(249, 168, 37, 0.4);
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
        background: linear-gradient(135deg, var(--primary) 0%, #e69100 100%);
        transition: width 0.5s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .timer-container {
            padding: 25px;
        }

        .countdown-circle {
            width: 220px;
            height: 220px;
        }

        .countdown-circle svg {
            width: 220px;
            height: 220px;
        }

        .countdown-time {
            font-size: 48px;
        }

        .timer-controls {
            flex-wrap: wrap;
        }

        .control-btn {
            padding: 10px 18px;
            font-size: 13px;
        }

        .activity-reminder {
            flex-direction: column;
            text-align: center;
        }

        .reminder-text {
            text-align: center;
        }

        .feeling-selector {
            justify-content: center;
        }

        .completion-stats {
            gap: 15px;
        }

        .stat-value {
            font-size: 24px;
        }
    }

    /* Add padding for fixed progress bar */
    .therapy-cards-section {
        padding-bottom: 120px !important;
    }
</style>

<!-- SVG Gradient Definition -->
<svg style="position: absolute; width: 0; height: 0;">
    <defs>
        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" style="stop-color:#FF9800"/>
            <stop offset="100%" style="stop-color:#F57C00"/>
        </linearGradient>
    </defs>
</svg>

<script>
    // Variables
    let selectedActivity = null;
    let timerInterval = null;
    let totalSeconds = 300; // 5 minutes
    let remainingSeconds = 300;
    let isPaused = false;
    let isCompleted = false;

    // Activity data
    const activityData = {
        'walk': { emoji: '🚶', title: 'Take a Walk' },
        'stretch': { emoji: '🧘', title: 'Stretch & Move' },
        'music': { emoji: '🎧', title: 'Listen to Music' },
        'tidy': { emoji: '🧹', title: 'Tidy Up' },
        'message': { emoji: '💬', title: 'Reach Out' }
    };

    // Encouragement messages
    const encouragements = [
        { icon: '💪', text: "You're doing great! Keep going!" },
        { icon: '🌟', text: "Every moment counts. Stay focused!" },
        { icon: '🎯', text: "Almost there! You've got this!" },
        { icon: '🌈', text: "Small steps lead to big changes!" },
        { icon: '⭐', text: "You're investing in yourself!" },
        { icon: '🔥', text: "Feel the energy flowing!" }
    ];

    // DOM Elements
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const startBtn = document.getElementById('startActivityBtn');
    const startHint = document.getElementById('startHint');
    const pauseBtn = document.getElementById('pauseBtn');
    const resetBtn = document.getElementById('resetBtn');
    const skipBtn = document.getElementById('skipBtn');
    const minutesDisplay = document.getElementById('minutes');
    const secondsDisplay = document.getElementById('seconds');
    const progressCircle = document.getElementById('progressCircle');
    const timerLabel = document.getElementById('timerLabel');
    const progressFill = document.getElementById('progressFill');
    const progressFill2 = document.getElementById('progressFill2');

    // Circle circumference
    const circumference = 2 * Math.PI * 130;
    progressCircle.style.strokeDasharray = circumference;

    // Activity selection
    document.querySelectorAll('.activity-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            selectedActivity = this.value;
            startBtn.disabled = false;
            startHint.textContent = `Ready to start "${activityData[selectedActivity].title}"`;
            startHint.classList.add('ready');
        });
    });

    // Start button
    startBtn.addEventListener('click', function() {
        if (!selectedActivity) return;

        // Update activity reminder
        document.getElementById('reminderEmoji').textContent = activityData[selectedActivity].emoji;
        document.getElementById('reminderTitle').textContent = activityData[selectedActivity].title;
        document.getElementById('selectedActivityText').textContent = `Doing: ${activityData[selectedActivity].title}`;

        // Switch to step 2
        step1.style.display = 'none';
        step2.style.display = 'block';
        
        // Update progress
        document.querySelector('[data-step="1"]').classList.remove('active');
        document.querySelector('[data-step="1"]').classList.add('completed');
        document.querySelector('[data-step="2"]').classList.add('active');
        progressFill.style.width = '100%';

        // Start timer
        startTimer();

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Timer functions
    function startTimer() {
        isPaused = false;
        updatePauseButton();
        
        timerInterval = setInterval(function() {
            if (!isPaused) {
                remainingSeconds--;
                updateTimerDisplay();
                updateProgress();
                
                // Random encouragement
                if (remainingSeconds % 30 === 0 && remainingSeconds > 0) {
                    showRandomEncouragement();
                }

                if (remainingSeconds <= 0) {
                    completeTimer();
                }
            }
        }, 1000);
    }

    function updateTimerDisplay() {
        const mins = Math.floor(remainingSeconds / 60);
        const secs = remainingSeconds % 60;
        minutesDisplay.textContent = mins.toString().padStart(2, '0');
        secondsDisplay.textContent = secs.toString().padStart(2, '0');

        // Update label
        if (remainingSeconds > 60) {
            timerLabel.textContent = 'minutes remaining';
        } else if (remainingSeconds > 0) {
            timerLabel.textContent = 'seconds remaining';
        } else {
            timerLabel.textContent = 'completed!';
        }
    }

    function updateProgress() {
        const progress = (totalSeconds - remainingSeconds) / totalSeconds;
        const offset = circumference * (1 - progress);
        progressCircle.style.strokeDashoffset = offset;
    }

    function updatePauseButton() {
        const pauseIcon = document.getElementById('pauseIcon');
        const pauseText = document.getElementById('pauseText');
        
        if (isPaused) {
            pauseIcon.className = 'fas fa-play';
            pauseText.textContent = 'Resume';
            pauseBtn.classList.add('paused');
        } else {
            pauseIcon.className = 'fas fa-pause';
            pauseText.textContent = 'Pause';
            pauseBtn.classList.remove('paused');
        }
    }

    function showRandomEncouragement() {
        const encouragement = encouragements[Math.floor(Math.random() * encouragements.length)];
        document.querySelector('.encouragement-icon').textContent = encouragement.icon;
        document.getElementById('encouragementText').textContent = encouragement.text;
        
        // Animate
        const card = document.getElementById('encouragementCard');
        card.style.transform = 'scale(1.05)';
        setTimeout(() => card.style.transform = 'scale(1)', 300);
    }

    function completeTimer() {
        clearInterval(timerInterval);
        isCompleted = true;
        showCompletionStep();
    }

    function showCompletionStep() {
        // Calculate time spent
        const timeSpent = totalSeconds - remainingSeconds;
        const minsSpent = Math.floor(timeSpent / 60);
        const secsSpent = timeSpent % 60;

        // Update completion stats
        document.getElementById('completedActivity').textContent = activityData[selectedActivity].title;
        document.getElementById('statMinutes').textContent = minsSpent > 0 ? minsSpent : '<1';
        document.getElementById('timeSpent').textContent = minsSpent > 0 ? `${minsSpent} minute${minsSpent > 1 ? 's' : ''}` : 'less than a minute';

        // Switch to step 3
        step2.style.display = 'none';
        step3.style.display = 'block';

        // Update progress
        document.querySelector('[data-step="2"]').classList.remove('active');
        document.querySelector('[data-step="2"]').classList.add('completed');
        document.querySelector('[data-step="3"]').classList.add('active');
        progressFill2.style.width = '100%';

        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Pause button
    pauseBtn.addEventListener('click', function() {
        isPaused = !isPaused;
        updatePauseButton();
    });

    // Reset button
    resetBtn.addEventListener('click', function() {
        clearInterval(timerInterval);
        remainingSeconds = totalSeconds;
        updateTimerDisplay();
        progressCircle.style.strokeDashoffset = 0;
        startTimer();
    });

    // Skip button
    skipBtn.addEventListener('click', function() {
        if (confirm('Are you sure you want to skip the timer?')) {
            clearInterval(timerInterval);
            showCompletionStep();
        }
    });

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