@extends('homenew.template.newlayout')

@section('hero')

<!-- Hero Section -->
<section class="hero-section" style="padding: 170px 0 80px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="hero-title">
                    Gratitude Reflection
                    <svg class="hero-title-vector" width="180" height="50" viewBox="0 0 211 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M208.755 24.9357C205.465 26.4953 198.056 30.5981 191.755 32.5065C179.923 36.9642 165.32 39.0716 154.32 36.2691C150.791 35.2042 147.852 33.4329 145.437 31.1336C147.03 28.6557 148.451 26.0863 149.533 23.3371C150.242 21.4204 150.982 19.4683 151.144 17.4194C151.267 14.9799 150.759 12.5447 150.205 10.1902C149.597 7.77449 148.864 5.27763 147.241 3.33463C144.318 -0.00648799 141.066 -0.434053 137.66 2.53013C129.531 9.42427 134.619 23.6578 140.217 30.7515C140.493 31.117 140.774 31.4582 141.065 31.8041C140.429 32.734 139.786 33.6309 139.142 34.5121C135.678 39.4003 131.333 44.6786 127.77 47.7499C117.998 56.6156 105.411 62.2012 96.0973 53.4983C89.4276 48.2814 87.9258 39.9909 86.933 30.3663C86.3262 21.569 84.0779 8.18709 72.7432 8.54293C62.677 10.0683 55.0057 17.3728 47.1847 23.293C39.4541 29.1712 32.0739 35.2675 23.437 38.4681C18.1139 40.3704 11.5387 40.7241 5.90087 40.3161C4.50501 40.2071 3.12736 39.9095 1.76361 39.5944C1.47907 39.5533 1.17002 39.6282 0.931806 39.8022C0.144928 40.3523 0.443131 41.7336 1.44264 41.848C4.60766 42.7123 7.8947 42.8004 11.1548 42.7388C14.8731 42.7104 18.6037 42.3709 22.2036 41.3894C27.4177 40.0811 32.0955 37.2876 36.567 34.3907C43.5981 29.8128 50.0486 24.4238 56.7701 19.4287C62.1442 15.2718 68.9024 11.4356 73.8397 11.4609C84.4363 12.4495 82.7999 28.2685 85.0878 39.5757C86.0444 44.3853 87.7681 49.2385 90.9555 53.0358C96.1209 58.6384 102.479 62.3068 110.296 60.7775C123.171 58.5572 133.38 47.9328 140.81 37.8096C141.676 36.6272 142.551 35.4379 143.397 34.226C148.017 38.4537 153.95 40.7356 160.38 41.0613C169.244 42.1082 178.129 40.7907 186.658 38.3487C193.687 36.292 200.608 33.8047 206.968 30.143C208.162 29.354 209.72 28.8967 210.6 27.7545C211.398 26.5144 210.245 24.7282 208.755 24.9357Z" fill="#FF9800"/>
                    </svg>
                </h1>
                <p class="hero-subtitle">Taking a moment to notice what is good in your life can help shift your perspective gently. Let's reflect on a few things together.</p>
            </div>
        </div>
    </div>
</section>

<!-- Gratitude Tool Section -->
<section class="therapy-cards-section" style="padding: 20px 0 80px;">
    <div class="container">
        <form method="POST" action="{{ route('complete.tool.exercise', $tool) }}" id="gratitudeForm">
            @csrf
            <input type="hidden" name="time_spent" id="timeSpentInput" value="0">

            <!-- STEP 1: Three Good Things -->
            <div id="step1" class="step-section">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge">
                            <span class="badge-number">1</span>
                            <span class="badge-text">Step 1</span>
                        </div>
                        <h2 class="section-title">Think of Three Good Things</h2>
                        <p class="section-subtitle">They can be big or small — any moment that brought you joy or peace.</p>
                    </div>
                </div>

                <!-- Gratitude Entries -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="gratitude-card">
                            <!-- Entry 1 -->
                            <div class="gratitude-entry">
                                <div class="entry-header">
                                    <div class="entry-number">
                                        <i class="fas fa-star"></i>
                                        <span>1</span>
                                    </div>
                                    <span class="entry-label">First gratitude</span>
                                </div>
                                <input 
                                    type="text" 
                                    name="gratitude_1" 
                                    id="gratitude1"
                                    class="gratitude-input" 
                                    placeholder="Something you appreciated today..."
                                    required
                                >
                                <div class="quick-prompts">
                                    <button type="button" class="prompt-chip" data-target="gratitude1" data-prompt="I'm grateful for">I'm grateful for...</button>
                                    <button type="button" class="prompt-chip" data-target="gratitude1" data-prompt="Today I enjoyed">Today I enjoyed...</button>
                                    <button type="button" class="prompt-chip" data-target="gratitude1" data-prompt="I felt happy when">I felt happy when...</button>
                                </div>
                            </div>

                            <!-- Entry 2 -->
                            <div class="gratitude-entry">
                                <div class="entry-header">
                                    <div class="entry-number">
                                        <i class="fas fa-star"></i>
                                        <span>2</span>
                                    </div>
                                    <span class="entry-label">Second gratitude</span>
                                </div>
                                <input 
                                    type="text" 
                                    name="gratitude_2" 
                                    id="gratitude2"
                                    class="gratitude-input" 
                                    placeholder="Another good moment..."
                                >
                                <div class="quick-prompts">
                                    <button type="button" class="prompt-chip" data-target="gratitude2" data-prompt="Someone who helped me">Someone who helped me...</button>
                                    <button type="button" class="prompt-chip" data-target="gratitude2" data-prompt="A small joy was">A small joy was...</button>
                                </div>
                            </div>

                            <!-- Entry 3 -->
                            <div class="gratitude-entry">
                                <div class="entry-header">
                                    <div class="entry-number">
                                        <i class="fas fa-star"></i>
                                        <span>3</span>
                                    </div>
                                    <span class="entry-label">Third gratitude</span>
                                </div>
                                <input 
                                    type="text" 
                                    name="gratitude_3" 
                                    id="gratitude3"
                                    class="gratitude-input" 
                                    placeholder="One more thing you're thankful for..."
                                >
                                <div class="quick-prompts">
                                    <button type="button" class="prompt-chip" data-target="gratitude3" data-prompt="I appreciate">I appreciate...</button>
                                    <button type="button" class="prompt-chip" data-target="gratitude3" data-prompt="Something beautiful I noticed">Something beautiful...</button>
                                </div>
                            </div>

                            <!-- Category Tags -->
                            <div class="category-section">
                                <h5 class="category-title">
                                    <i class="fas fa-tags me-2"></i>
                                    What area of life? (optional)
                                </h5>
                                <div class="category-chips">
                                    <label class="category-chip">
                                        <input type="checkbox" name="categories[]" value="relationships">
                                        <span><i class="fas fa-heart"></i> Relationships</span>
                                    </label>
                                    <label class="category-chip">
                                        <input type="checkbox" name="categories[]" value="health">
                                        <span><i class="fas fa-heartbeat"></i> Health</span>
                                    </label>
                                    <label class="category-chip">
                                        <input type="checkbox" name="categories[]" value="work">
                                        <span><i class="fas fa-briefcase"></i> Work</span>
                                    </label>
                                    <label class="category-chip">
                                        <input type="checkbox" name="categories[]" value="nature">
                                        <span><i class="fas fa-leaf"></i> Nature</span>
                                    </label>
                                    <label class="category-chip">
                                        <input type="checkbox" name="categories[]" value="self">
                                        <span><i class="fas fa-user"></i> Self</span>
                                    </label>
                                    <label class="category-chip">
                                        <input type="checkbox" name="categories[]" value="simple">
                                        <span><i class="fas fa-coffee"></i> Simple Pleasures</span>
                                    </label>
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
                            Continue to Reflect
                        </button>
                        <p class="btn-hint" id="step1Hint">Enter at least one gratitude to continue</p>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Deeper Reflection -->
            <div id="step2" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge active">
                            <span class="badge-number">2</span>
                            <span class="badge-text">Step 2</span>
                        </div>
                        <h2 class="section-title">Why Did These Moments Matter?</h2>
                        <p class="section-subtitle">Reflect a little deeper on what made these moments special</p>
                    </div>
                </div>

                <!-- Gratitude Summary -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="summary-card">
                            <div class="summary-header">
                                <i class="fas fa-star"></i>
                                <span>Your Gratitudes</span>
                                <button type="button" class="toggle-summary" id="toggleSummary">
                                    <i class="fas fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="summary-content" id="summaryContent">
                                <ul class="gratitude-list" id="gratitudeList">
                                    <!-- Filled dynamically -->
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Deeper Reflection -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="reflection-card">
                            <h4 class="reflection-title">
                                <i class="fas fa-heart me-2"></i>
                                What made these moments meaningful?
                            </h4>
                            <p class="reflection-hint">Think about why these things matter to you</p>

                            <textarea
                                name="gratitude_reason"
                                id="gratitudeReason"
                                rows="5"
                                class="gratitude-textarea"
                                placeholder="Example: These moments reminded me that I have people who care about me, and that there's beauty in everyday life..."
                            ></textarea>

                            <!-- Reflection Prompts -->
                            <div class="reflection-prompts">
                                <span class="prompts-label">Reflection prompts:</span>
                                <button type="button" class="prompt-chip reflection-prompt" data-prompt="These moments made me feel...">How I felt</button>
                                <button type="button" class="prompt-chip reflection-prompt" data-prompt="I often take for granted...">What I overlook</button>
                                <button type="button" class="prompt-chip reflection-prompt" data-prompt="This reminds me that...">What it reminds me</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Who to Thank -->
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-8">
                        <div class="thank-card">
                            <h5 class="thank-title">
                                <i class="fas fa-user-friends me-2"></i>
                                Is there someone you'd like to thank? (optional)
                            </h5>
                            <input 
                                type="text" 
                                name="person_to_thank" 
                                class="thank-input" 
                                placeholder="Name or relationship (e.g., 'my friend Sarah', 'my mom')"
                            >
                        </div>
                    </div>
                </div>

                <!-- Continue Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="button" class="btn btn-primary btn-lg continue-btn" id="toStep3Btn">
                            <i class="fas fa-arrow-right me-2"></i>
                            Continue
                        </button>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Completion -->
            <div id="step3" class="step-section" style="display: none;">
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        <div class="step-badge completed">
                            <span class="badge-number"><i class="fas fa-check"></i></span>
                            <span class="badge-text">Complete</span>
                        </div>
                        <h2 class="section-title">You are not alone in feeling this way.</h2>
                        <p class="section-subtitle">You are doing something good for yourself.</p>
                    </div>
                </div>

                <!-- Completion Summary -->
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8">
                        <div class="completion-card gratitude-completion">
                            <div class="completion-icon gratitude-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h3>Small pauses can change a lot.</h3>
                            <p>Taking a step is already progress.</p>

                            <div class="gratitude-summary">
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Gratitudes written</span>
                                        <span class="summary-value" id="finalGratitudeCount">0</span>
                                    </div>
                                </div>
                                <div class="summary-item">
                                    <div class="summary-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div class="summary-details">
                                        <span class="summary-label">Time spent reflecting</span>
                                        <span class="summary-value" id="finalTimeSpent">0:00</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Gratitude Display -->
                            <div class="gratitude-display">
                                <div class="display-header">
                                    <i class="fas fa-quote-left"></i>
                                    <span>Your gratitudes today</span>
                                </div>
                                <ul class="display-list" id="finalGratitudeList">
                                    <!-- Filled dynamically -->
                                </ul>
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
                                    <input type="radio" name="feeling_after" value="more_positive">
                                    <div class="feeling-chip better">
                                        <span>😊</span> More Positive
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="calm">
                                    <div class="feeling-chip slightly">
                                        <span>😌</span> Calm & Peaceful
                                    </div>
                                </label>
                                <label class="feeling-option">
                                    <input type="radio" name="feeling_after" value="grateful">
                                    <div class="feeling-chip grateful">
                                        <span>🙏</span> Grateful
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
                                Any thoughts about this exercise?
                            </h4>
                            <textarea
                                name="reflection"
                                rows="4"
                                class="reflection-textarea"
                                placeholder="What did you notice? Any insights from this reflection?"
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
                                    <input type="checkbox" name="daily_practice" value="yes">
                                    <span class="checkmark"></span>
                                    <span class="checkbox-text">I want to practice gratitude daily</span>
                                </label>
                            </div>
                            <p class="commitment-hint">Daily gratitude practice can improve wellbeing over time</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="row justify-content-center">
                    <div class="col-lg-6 text-center">
                        <button type="submit" class="btn btn-primary btn-lg finish-btn gratitude-finish">
                            <i class="fas fa-check-circle me-2"></i>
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
                        <span>Gratitudes</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill"></div>
                    </div>
                    <div class="progress-step-item" data-step="2">
                        <div class="step-dot">2</div>
                        <span>Reflect</span>
                    </div>
                    <div class="progress-line-bar">
                        <div class="progress-fill" id="progressFill2"></div>
                    </div>
                    <div class="progress-step-item" data-step="3">
                        <div class="step-dot">3</div>
                        <span>Complete</span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<style>
    :root {
        --gratitude-color: #FF9800;
        --gratitude-light: #FFF3E0;
        --gratitude-dark: #E65100;
        --gratitude-gradient: linear-gradient(135deg, #FF9800 0%, #F57C00 100%);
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
        background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
    }

    .step-badge.completed {
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
    }

    .badge-number {
        width: 24px;
        height: 24px;
        background: var(--gratitude-color);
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

    /* Gratitude Card */
    .gratitude-card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
    }

    /* Gratitude Entry */
    .gratitude-entry {
        margin-bottom: 25px;
        padding-bottom: 25px;
        border-bottom: 2px solid #f5f5f5;
    }

    .gratitude-entry:last-of-type {
        margin-bottom: 20px;
        padding-bottom: 20px;
    }

    .entry-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .entry-number {
        width: 36px;
        height: 36px;
        background: var(--gratitude-gradient);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .entry-number i {
        color: #fff;
        font-size: 14px;
    }

    .entry-number span {
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 16px;
        height: 16px;
        background: #fff;
        border-radius: 50%;
        font-size: 10px;
        font-weight: 700;
        color: var(--gratitude-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .entry-label {
        font-weight: 600;
        color: #555;
        font-size: 14px;
    }

    /* Gratitude Input */
    .gratitude-input {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 16px 20px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #fafafa;
    }

    .gratitude-input:focus {
        outline: none;
        border-color: var(--gratitude-color);
        box-shadow: 0 0 0 4px rgba(255, 152, 0, 0.1);
        background: #fff;
    }

    .gratitude-input.filled {
        border-color: var(--gratitude-color);
        background: linear-gradient(135deg, #fff 0%, #fffaf5 100%);
    }

    /* Quick Prompts */
    .quick-prompts {
        margin-top: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .prompts-label {
        font-size: 13px;
        color: #888;
        margin-right: 5px;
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
        background: var(--gratitude-light);
        border-color: var(--gratitude-color);
        color: var(--gratitude-dark);
    }

    /* Category Section */
    .category-section {
        margin-top: 25px;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
    }

    .category-title {
        color: #666;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .category-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .category-chip {
        cursor: pointer;
    }

    .category-chip input {
        display: none;
    }

    .category-chip span {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 50px;
        border: 2px solid #e0e0e0;
        background: #fff;
        font-size: 13px;
        color: #666;
        transition: all 0.3s ease;
    }

    .category-chip span i {
        font-size: 12px;
    }

    .category-chip:hover span {
        border-color: var(--gratitude-color);
    }

    .category-chip input:checked + span {
        background: var(--gratitude-light);
        border-color: var(--gratitude-color);
        color: var(--gratitude-dark);
    }

    /* Continue Button */
    .continue-btn {
        padding: 16px 50px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: var(--gratitude-gradient);
        border: none;
        box-shadow: 0 4px 20px rgba(255, 152, 0, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .continue-btn:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(255, 152, 0, 0.5);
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
        color: var(--gratitude-color);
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
        background: var(--gratitude-light);
        cursor: pointer;
    }

    .summary-header i {
        color: var(--gratitude-color);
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
    }

    .gratitude-list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .gratitude-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 8px 0;
        color: #555;
        font-size: 14px;
    }

    .gratitude-list li::before {
        content: '⭐';
        font-size: 12px;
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
        margin-bottom: 8px;
    }

    .reflection-hint {
        color: #888;
        font-size: 14px;
        margin-bottom: 15px;
    }

    .gratitude-textarea {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 18px 20px;
        font-size: 16px;
        line-height: 1.6;
        transition: all 0.3s ease;
        resize: none;
    }

    .gratitude-textarea:focus {
        outline: none;
        border-color: var(--gratitude-color);
        box-shadow: 0 0 0 4px rgba(255, 152, 0, 0.1);
    }

    .reflection-prompts {
        margin-top: 15px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    /* Thank Card */
    .thank-card {
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
    }

    .thank-title {
        color: #555;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .thank-input {
        width: 100%;
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 15px;
        transition: all 0.3s ease;
    }

    .thank-input:focus {
        outline: none;
        border-color: var(--gratitude-color);
        box-shadow: 0 0 0 4px rgba(255, 152, 0, 0.1);
    }

    /* Completion Card */
    .completion-card {
        background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
        border-radius: 25px;
        padding: 40px;
        text-align: center;
        border: 2px solid #FFB74D;
    }

    .completion-icon {
        width: 80px;
        height: 80px;
        background: var(--gratitude-gradient);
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
        color: var(--gratitude-dark);
        font-size: 28px;
        margin-bottom: 10px;
    }

    .completion-card > p {
        color: #555;
        font-size: 16px;
        margin-bottom: 30px;
    }

    /* Gratitude Summary in Completion */
    .gratitude-summary {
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
        text-align: left;
    }

    .summary-icon {
        width: 45px;
        height: 45px;
        background: var(--gratitude-light);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gratitude-color);
        font-size: 18px;
    }

    .summary-details {
        display: flex;
        flex-direction: column;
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

    /* Gratitude Display */
    .gratitude-display {
        background: #fff;
        padding: 20px;
        border-radius: 15px;
        text-align: left;
    }

    .display-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        color: var(--gratitude-color);
        font-weight: 600;
    }

    .display-list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .display-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #f0f0f0;
        color: #444;
    }

    .display-list li:last-child {
        border-bottom: none;
    }

    .display-list li::before {
        content: '🌟';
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

    .feeling-option input:checked + .feeling-chip.grateful {
        background: #FFF3E0;
        border-color: #FF9800;
        color: #E65100;
    }

    .feeling-option input:checked + .feeling-chip.same {
        background: #ECEFF1;
        border-color: #607D8B;
        color: #455A64;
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
        border-color: var(--gratitude-color);
        box-shadow: 0 0 0 4px rgba(255, 152, 0, 0.1);
    }

    /* Commitment Card */
    .commitment-card {
        background: linear-gradient(135deg, #FFF8E1 0%, #FFECB3 100%);
        border-radius: 15px;
        padding: 25px 30px;
        border: 2px solid #FFE082;
        text-align: center;
    }

    .commitment-checkbox {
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
        border: 3px solid var(--gratitude-color);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        background: #fff;
    }

    .custom-checkbox input:checked + .checkmark {
        background: var(--gratitude-color);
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

    .commitment-hint {
        color: #888;
        font-size: 13px;
        margin: 0;
    }

    /* Finish Button */
    .gratitude-finish {
        padding: 18px 60px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 18px;
        background: var(--gratitude-gradient);
        border: none;
        box-shadow: 0 4px 20px rgba(255, 152, 0, 0.4);
        transition: all 0.3s ease;
        color: #fff;
    }

    .gratitude-finish:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 30px rgba(255, 152, 0, 0.5);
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
        background: var(--gratitude-gradient);
        color: #fff;
        box-shadow: 0 4px 15px rgba(255, 152, 0, 0.4);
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
        background: var(--gratitude-gradient);
        transition: width 0.5s ease;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .gratitude-card {
            padding: 20px;
        }

        .category-chips {
            justify-content: center;
        }

        .gratitude-summary {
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

        .feeling-chip {
            font-size: 13px;
            padding: 10px 16px;
        }
    }

    .therapy-cards-section {
        padding-bottom: 40px !important;
    }
</style>

<script>
    // Variables
    let startTime = Date.now();
    let timeInterval = null;

    // DOM Elements
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    const gratitude1 = document.getElementById('gratitude1');
    const gratitude2 = document.getElementById('gratitude2');
    const gratitude3 = document.getElementById('gratitude3');
    const toStep2Btn = document.getElementById('toStep2Btn');
    const toStep3Btn = document.getElementById('toStep3Btn');
    const progressFill = document.getElementById('progressFill');
    const progressFill2 = document.getElementById('progressFill2');
    const gratitudeReason = document.getElementById('gratitudeReason');

    // Track time
    timeInterval = setInterval(() => {
        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        document.getElementById('timeSpentInput').value = elapsed;
    }, 1000);

    // Validate gratitude inputs
    function validateStep1() {
        const hasContent = gratitude1.value.trim().length >= 3;
        if (hasContent) {
            toStep2Btn.disabled = false;
            document.getElementById('step1Hint').textContent = 'Ready to continue!';
            document.getElementById('step1Hint').classList.add('ready');
        } else {
            toStep2Btn.disabled = true;
            document.getElementById('step1Hint').textContent = 'Enter at least one gratitude to continue';
            document.getElementById('step1Hint').classList.remove('ready');
        }
    }

    // Add filled class to inputs
    function checkInputFilled(input) {
        if (input.value.trim().length > 0) {
            input.classList.add('filled');
        } else {
            input.classList.remove('filled');
        }
    }

    gratitude1.addEventListener('input', function() {
        validateStep1();
        checkInputFilled(this);
    });

    gratitude2.addEventListener('input', function() {
        checkInputFilled(this);
    });

    gratitude3.addEventListener('input', function() {
        checkInputFilled(this);
    });

    // Quick prompts
    document.querySelectorAll('.prompt-chip[data-target]').forEach(chip => {
        chip.addEventListener('click', function() {
            const targetId = this.dataset.target;
            const prompt = this.dataset.prompt;
            const input = document.getElementById(targetId);
            if (input) {
                input.value = prompt + ' ';
                input.focus();
                input.dispatchEvent(new Event('input'));
            }
        });
    });

    // Reflection prompts
    document.querySelectorAll('.reflection-prompt').forEach(chip => {
        chip.addEventListener('click', function() {
            const prompt = this.dataset.prompt;
            if (gratitudeReason.value) {
                gratitudeReason.value += '\n' + prompt + ' ';
            } else {
                gratitudeReason.value = prompt + ' ';
            }
            gratitudeReason.focus();
        });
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

    // Get gratitude count
    function getGratitudeCount() {
        let count = 0;
        if (gratitude1.value.trim()) count++;
        if (gratitude2.value.trim()) count++;
        if (gratitude3.value.trim()) count++;
        return count;
    }

    // Build gratitude list
    function buildGratitudeList() {
        const list = document.getElementById('gratitudeList');
        const finalList = document.getElementById('finalGratitudeList');
        list.innerHTML = '';
        finalList.innerHTML = '';

        [gratitude1, gratitude2, gratitude3].forEach(input => {
            if (input.value.trim()) {
                const li = document.createElement('li');
                li.textContent = input.value.trim();
                list.appendChild(li.cloneNode(true));
                finalList.appendChild(li);
            }
        });
    }

    // Format time
    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${mins}:${secs.toString().padStart(2, '0')}`;
    }

    // Step 1 to Step 2
    toStep2Btn.addEventListener('click', function() {
        buildGratitudeList();

        step1.style.display = 'none';
        step2.style.display = 'block';

        // Update progress
        document.querySelector('[data-step="1"]').classList.remove('active');
        document.querySelector('[data-step="1"]').classList.add('completed');
        document.querySelector('[data-step="2"]').classList.add('active');
        progressFill.style.width = '100%';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    // Step 2 to Step 3
    toStep3Btn.addEventListener('click', function() {
        // Update completion summary
        document.getElementById('finalGratitudeCount').textContent = getGratitudeCount();

        const elapsed = Math.floor((Date.now() - startTime) / 1000);
        document.getElementById('finalTimeSpent').textContent = formatTime(elapsed);

        buildGratitudeList();

        step2.style.display = 'none';
        step3.style.display = 'block';

        // Update progress
        document.querySelector('[data-step="2"]').classList.remove('active');
        document.querySelector('[data-step="2"]').classList.add('completed');
        document.querySelector('[data-step="3"]').classList.add('active');
        progressFill2.style.width = '100%';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>

@endsection