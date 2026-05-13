@extends('customer.template.newlayout')

@section('title')
Emotional Check-In - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}
@endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    :root {
      /*  --primary-orange: #E85D2C; */
        --primary-orange: #caabd5;
        --light-peach: #F9DDD4;
        --dark-gray: #333;
        --light-gray: #f5f5f5;
        --white: #fff;
        --text-dark: #2c2c2c;
        --text-gray: #666;
        --border-color: #e0e0e0;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #fff 0%, #FFF5F2 100%);
        min-height: 100vh;
        overflow-x: hidden;
    }

    .assessment-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 20px;
    }

    .assessment-header {
        text-align: center;
        margin-bottom: 40px;
     /*   margin-top: 80px; */
        padding: 30px 20px;
        background: var(--white);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(232, 93, 44, 0.1);
    }

    .assessment-header h1 {
       /* color: var(--primary-orange); */
        color: var(--primary-orange);
        font-size: 2.5em;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .assessment-header p {
        color: var(--text-gray);
        font-size: 1.1em;
        font-weight: 300;
    }

    /* Step Cards */
    .step-card {
        background: var(--white);
        border-radius: 20px;
        padding: 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        opacity: 0;
        transform: translateY(30px);
        animation: fadeInUp 0.6s ease forwards;
        display: none;
    }

    .step-card.active {
        display: block;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .step-number {
        display: inline-block;
        background: var(--primary-orange);
        color: var(--white);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        text-align: center;
        line-height: 40px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .step-title {
        font-size: 1.8em;
        color: var(--text-dark);
        margin-bottom: 20px;
        font-weight: 600;
    }

    .step-description {
        color: var(--text-gray);
        line-height: 1.8;
        margin-bottom: 25px;
        font-size: 1.05em;
    }

    .disclaimer {
        background: #FFF5F2;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid var(--primary-orange);
        margin: 25px 0;
        font-size: 0.95em;
        color: var(--text-gray);
    }

    /* Buttons */
    .btn {
        padding: 16px 40px;
        border: none;
        border-radius: 50px;
        font-size: 1.05em;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
        display: inline-block;
        text-decoration: none;
    }

    .btn-primary {
        background: var(--primary-orange);
        color: var(--white);
       /* box-shadow: 0 8px 25px rgba(232, 93, 44, 0.3); */
    }

    .btn-primary:hover {
       /* background: #d54d1c; */
        background: #69c5ca;
        transform: translateY(-2px);
      /*  box-shadow: 0 12px 35px rgba(232, 93, 44, 0.4); */
    }

    .btn-secondary {
        background: transparent;
        color: var(--primary-orange);
        border: 2px solid var(--primary-orange);
    }

    .btn-secondary:hover {
      /*  background: var(--light-peach); */
        background: #69c5ca;
        transform: translateY(-2px);
    }

    .btn-group {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 30px;
    }

    /* Assessment Table */
    .assessment-table {
        width: 100%;
        overflow-x: auto;
        margin: 30px 0;
    }

    .assessment-table table {
        width: 100%;
        border-collapse: collapse;
        background: var(--white);
        border: 1px solid var(--border-color);
    }

    .assessment-table th {
        background: var(--primary-orange);
        color: var(--white);
        padding: 12px 8px;
        font-size: 0.85em;
        font-weight: 600;
        text-align: center;
        border: 1px solid var(--primary-orange);
    }

    .assessment-table td {
        padding: 15px 10px;
        border: 1px solid var(--border-color);
        font-size: 0.9em;
        text-align: center;
    }

    .assessment-table td:first-child {
        text-align: left;
    }

    .assessment-table input[type="radio"] {
        width: 20px;
        height: 20px;
        cursor: pointer;
       /* accent-color: var(--primary-orange); */
        accent-color: #69c5ca;
    }

    .question-text {
        color: var(--text-dark);
        font-weight: 500;
    }

    /* Radio Options */
    .radio-group {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin: 20px 0;
    }

    .radio-option {
        display: flex;
        align-items: center;
        padding: 15px 20px;
        background: var(--light-gray);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .radio-option:hover {
        background: var(--light-peach);
        border-color: var(--primary-orange);
    }

    .radio-option.selected {
        background: var(--light-peach);
        border-color: var(--primary-orange);
    }

    .radio-option input[type="radio"],
    .radio-option input[type="checkbox"] {
        margin-right: 15px;
        width: 22px;
        height: 22px;
        cursor: pointer;
        accent-color: var(--primary-orange);
        flex-shrink: 0;
    }

    .radio-option label {
        cursor: pointer;
        font-size: 1.05em;
        color: var(--text-dark);
        flex: 1;
    }

    /* Progress Bar */
    .progress-container {
        background: var(--light-gray);
        height: 8px;
        border-radius: 10px;
        margin-bottom: 30px;
        overflow: hidden;
    }

    .progress-bar {
        background: linear-gradient(90deg, var(--primary-orange), #ff7f50);
        height: 100%;
        border-radius: 10px;
        transition: width 0.5s ease;
    }

    .progress-text {
        text-align: center;
        color: var(--text-gray);
        font-size: 0.9em;
        margin-bottom: 10px;
    }

    /* Loading Animation */
    .loading-screen {
        text-align: center;
        padding: 60px 20px;
    }

    .spinner {
        width: 60px;
        height: 60px;
        border: 5px solid var(--light-peach);
        border-top: 5px solid var(--primary-orange);
        border-radius: 50%;
        margin: 0 auto 30px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Helper Text */
    .helper-text {
        color: var(--text-gray);
        font-size: 0.95em;
        font-style: italic;
        margin-top: 15px;
    }

    /* Grounding Exercise */
    .breathing-circle {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-orange), #ff7f50);
        margin: 40px auto;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.2em;
        font-weight: 600;
        animation: breathe 4s ease-in-out infinite;
        box-shadow: 0 15px 40px rgba(232, 93, 44, 0.3);
    }

    @keyframes breathe {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.2); }
    }

    /* Risk Alert */
    .risk-alert {
        background: linear-gradient(135deg, #ff6b6b, #ff8787);
        color: var(--white);
        padding: 30px;
        border-radius: 15px;
        margin: 25px 0;
        box-shadow: 0 10px 30px rgba(255, 107, 107, 0.3);
    }

    .risk-alert h3 {
        margin-bottom: 15px;
        font-size: 1.5em;
    }

    .support-options {
        background: var(--white);
        padding: 25px;
        border-radius: 12px;
        margin: 20px 0;
    }

    .support-item {
        padding: 15px;
        border-left: 4px solid var(--primary-orange);
        background: var(--light-peach);
        margin: 15px 0;
        border-radius: 8px;
    }

    .support-item h4 {
        color: var(--primary-orange);
        margin-bottom: 8px;
    }

    /* Columbia Scale */
    .columbia-question {
        background: var(--light-gray);
        padding: 20px;
        border-radius: 12px;
        margin: 20px 0;
        border-left: 4px solid var(--primary-orange);
    }

    .columbia-question.low-risk {
        border-left-color: #ffd93d;
    }

    .columbia-question.high-risk {
        border-left-color: #ff6b6b;
    }

    .columbia-question h4 {
        color: var(--text-dark);
        margin-bottom: 15px;
        font-size: 1.1em;
    }

    .yes-no-buttons {
        display: flex;
        gap: 15px;
        margin-top: 15px;
    }

    .yes-no-buttons button {
        flex: 1;
        padding: 12px;
        border: 2px solid var(--border-color);
        background: var(--white);
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        font-size: 1em;
        transition: all 0.3s ease;
    }

    .yes-no-buttons button:hover {
       /* background: var(--light-peach); */
        background: #69c5ca;
        border-color: var(--primary-orange);
    }

    .yes-no-buttons button.selected {
        background: var(--primary-orange);
        color: var(--white);
        border-color: var(--primary-orange);
    }

    /* Counseling Info Box */
    .counseling-info-box {
        background: var(--white);
        border: 2px solid var(--primary-orange);
        border-radius: 15px;
        padding: 30px;
        margin: 30px 0;
    }

    .counseling-info-box h3 {
        color: var(--primary-orange);
        margin-bottom: 20px;
    }

    .counseling-info-box h4 {
        margin-top: 20px;
        margin-bottom: 10px;
        color: var(--text-dark);
    }

    .counseling-info-box ul {
        line-height: 2;
        color: var(--text-gray);
        margin-left: 20px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .assessment-header {
            margin-top: 40px;
        }

        .assessment-header h1 {
            font-size: 2em;
        }

        .step-card {
            padding: 25px;
        }

        .step-title {
            font-size: 1.5em;
        }

        .btn {
            padding: 14px 30px;
            font-size: 1em;
        }

        .btn-group {
            flex-direction: column;
        }

        .btn-group .btn {
            width: 100%;
        }

        .assessment-table {
            font-size: 0.85em;
        }

        .assessment-table th,
        .assessment-table td {
            padding: 8px 5px;
        }
    }

.table-section td {
    background: linear-gradient(135deg, #f8fafc 0%, #eef4ff 100%);
    color: #1e293b;
    font-size: 17px;
    font-weight: 700;
    letter-spacing: 0.3px;
    padding: 16px 20px;
    border: none;
    border-left: 5px solid #69c5ca;
    border-top: 1px solid #13b9dd;
    position: relative;
    overflow: hidden;
    text-transform: capitalize;
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
}

/* Small glowing accent */
.table-section td::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 2px;
    background: linear-gradient(
        90deg,
        #6366f1,
        #8b5cf6,
        #06b6d4
    );
}

/* Optional icon style */
.table-section td strong {
    display: flex;
    align-items: center;
    gap: 10px;
}

/* Question row styling */
.question-text {
    font-size: 15px;
    font-weight: 500;
    color: #334155;
    line-height: 1.6;
    padding: 14px 18px;
}

/* Table row hover effect */
tbody tr:not(.table-section):hover {
    background: #f8fbff;
    transition: all 0.25s ease;
}

/* Premium radio buttons */
input[type="radio"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #6366f1;
    transform: scale(1.05);
    transition: all 0.2s ease;
}

input[type="radio"]:hover {
    transform: scale(1.18);
}

/* Required note */
.required-note {
    color: #ef4444;
    font-weight: 700;
    margin-left: 4px;
    font-size: 15px;
}

/* Better table look */
table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    background: #ffffff;
    border-radius: 18px;
    overflow: hidden;
    box-shadow:
        0 4px 20px rgba(15, 23, 42, 0.06),
        0 2px 6px rgba(15, 23, 42, 0.04);
}

/* Normal cells */
td {
    border-bottom: 1px solid #edf2f7;
    padding: 14px;
    text-align: center;
}

/* First column left align */
td:first-child {
    text-align: left;
}

/* Smooth animations */
tbody tr {
    transition: all 0.2s ease-in-out;
}
</style>
@endsection

@section('main')
<div class="assessment-container">
    <div class="assessment-header">
        <h1>Mental Health Assessment</h1>
        <p>Understanding Your Wellbeing Journey</p>
    </div>

    <!-- Step 1: Pre-Assessment Introduction -->
    <div class="step-card active" id="step1">
        <div class="step-number">1</div>
        <h2 class="step-title">Let's Understand Your Mental Health</h2>
        <p class="step-description">
            Answering a few simple questions can tell you a lot about yourself. Taking a quick mental health screening gives you a snapshot of your current state of mind, along with recommendations for next steps.
        </p>
        <p class="step-description">
            The screening is a combined version of the DSM-5-TR and Columbia Suicide Severity Screening Rating Scale.
        </p>
        
        <div class="disclaimer">
            <strong>Important:</strong> This screening is not a substitute for care by a physician or other health care provider and is only available for those 18 years and older.
        </div>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="navigateToStep(2)">Yes, I'd like to continue</button>
            <button class="btn btn-secondary" onclick="navigateToDashboard()">No, take me to resources</button>
        </div>
    </div>

    <!-- Step 2: DSM-5-TR Assessment -->
    <div class="step-card" id="step2">
        <div class="step-number">2</div>
        <h2 class="step-title">DSM-5-TR Symptom Measure</h2>
        
        <div class="progress-text">Step 2 of 4</div>
        <div class="progress-container">
            <div class="progress-bar" style="width: 25%"></div>
        </div>

        <p class="step-description">
            The questions below ask about things that might have bothered you. For each question, select the option that best describes how much (or how often) you have been bothered by each problem during the <strong>past TWO (2) WEEKS</strong>.
        </p>

        <div class="assessment-table">
            <table>
                <thead>
                    <tr>
                        <th style="text-align: left; width: 45%;">During the past TWO (2) WEEKS, how much have you been bothered by:</th>
                        <!-- <th>Not at all<br>(0)</th>
                        <th>Rare<br>(1)</th>
                        <th>Mild<br>(2)</th>
                        <th>Moderate<br>(3)</th>
                        <th>Severe<br>(4)</th> -->
                        <th>Not at all<br>(0)</th>
                        <th>Several days<br>(1)</th>
                        <th>More than half the days<br>(2)</th>
                        <th>Nearly every day<br>(3)</th>
                        <th>Daily<br>(4)</th>

                    </tr>
                </thead>
                <tbody>
                    <tr>

                      <tr class="table-section">
                        <td colspan="6"><strong>Interest & Mood</strong></td>
                      </tr>

                        <td class="question-text">1. Little interest or pleasure in doing things?</td>
                        <td><input type="radio" name="q1" value="0"></td>
                        <td><input type="radio" name="q1" value="1"></td>
                        <td><input type="radio" name="q1" value="2"></td>
                        <td><input type="radio" name="q1" value="3"></td>
                        <td><input type="radio" name="q1" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">2. Feeling down, depressed, or hopeless?</td>
                        <td><input type="radio" name="q2" value="0"></td>
                        <td><input type="radio" name="q2" value="1"></td>
                        <td><input type="radio" name="q2" value="2"></td>
                        <td><input type="radio" name="q2" value="3"></td>
                        <td><input type="radio" name="q2" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">3. Feeling more irritated, grouchy, or angry than usual?</td>
                        <td><input type="radio" name="q3" value="0"></td>
                        <td><input type="radio" name="q3" value="1"></td>
                        <td><input type="radio" name="q3" value="2"></td>
                        <td><input type="radio" name="q3" value="3"></td>
                        <td><input type="radio" name="q3" value="4"></td>
                    </tr>

                        <tr class="table-section">
                            <td colspan="6"><strong>Activity & Energy</strong></td>
                        </tr>

                    <tr>
                        <td class="question-text">4. Sleeping less than usual, but still have a lot of energy?</td>
                        <td><input type="radio" name="q4" value="0"></td>
                        <td><input type="radio" name="q4" value="1"></td>
                        <td><input type="radio" name="q4" value="2"></td>
                        <td><input type="radio" name="q4" value="3"></td>
                        <td><input type="radio" name="q4" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">5. Starting lots more projects than usual or doing more risky things?</td>
                        <td><input type="radio" name="q5" value="0"></td>
                        <td><input type="radio" name="q5" value="1"></td>
                        <td><input type="radio" name="q5" value="2"></td>
                        <td><input type="radio" name="q5" value="3"></td>
                        <td><input type="radio" name="q5" value="4"></td>
                    </tr>

                        <tr class="table-section">
                            <td colspan="6"><strong>Stress & Anxiety</strong></td>
                        </tr>

                    <tr>
                        <td class="question-text">6. Feeling nervous, anxious, frightened, worried, or on edge?</td>
                        <td><input type="radio" name="q6" value="0"></td>
                        <td><input type="radio" name="q6" value="1"></td>
                        <td><input type="radio" name="q6" value="2"></td>
                        <td><input type="radio" name="q6" value="3"></td>
                        <td><input type="radio" name="q6" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">7. Feeling panic or being frightened?</td>
                        <td><input type="radio" name="q7" value="0"></td>
                        <td><input type="radio" name="q7" value="1"></td>
                        <td><input type="radio" name="q7" value="2"></td>
                        <td><input type="radio" name="q7" value="3"></td>
                        <td><input type="radio" name="q7" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">8. Avoiding situations that make you anxious?</td>
                        <td><input type="radio" name="q8" value="0"></td>
                        <td><input type="radio" name="q8" value="1"></td>
                        <td><input type="radio" name="q8" value="2"></td>
                        <td><input type="radio" name="q8" value="3"></td>
                        <td><input type="radio" name="q8" value="4"></td>
                    </tr>

                       <tr class="table-section">
                            <td colspan="6"><strong>Physical Health</strong></td>
                        </tr>

                    <tr>
                        <td class="question-text">9. Unexplained aches and pains (head, back, joints, abdomen, legs)?</td>
                        <td><input type="radio" name="q9" value="0"></td>
                        <td><input type="radio" name="q9" value="1"></td>
                        <td><input type="radio" name="q9" value="2"></td>
                        <td><input type="radio" name="q9" value="3"></td>
                        <td><input type="radio" name="q9" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">10. Feeling that your illnesses are not being taken seriously enough?</td>
                        <td><input type="radio" name="q10" value="0"></td>
                        <td><input type="radio" name="q10" value="1"></td>
                        <td><input type="radio" name="q10" value="2"></td>
                        <td><input type="radio" name="q10" value="3"></td>
                        <td><input type="radio" name="q10" value="4"></td>
                    </tr>

                    <tr class="table-section">
                        <td colspan="6"><strong>Safety & Thoughts</strong></td>
                    </tr>


                    <tr>
                        <td class="question-text">11. Thoughts of actually hurting yourself?</td>
                        <td><input type="radio" name="q11" value="0"></td>
                        <td><input type="radio" name="q11" value="1"></td>
                        <td><input type="radio" name="q11" value="2"></td>
                        <td><input type="radio" name="q11" value="3"></td>
                        <td><input type="radio" name="q11" value="4"></td>
                    </tr>

                      <tr class="table-section">
                        <td colspan="6"><strong>Perception & Reality</strong></td>
                    </tr>


                    <tr>
                        <td class="question-text">12. Hearing things other people couldn't hear, such as voices?</td>
                        <td><input type="radio" name="q12" value="0"></td>
                        <td><input type="radio" name="q12" value="1"></td>
                        <td><input type="radio" name="q12" value="2"></td>
                        <td><input type="radio" name="q12" value="3"></td>
                        <td><input type="radio" name="q12" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">13. Feeling that someone could hear your thoughts?</td>
                        <td><input type="radio" name="q13" value="0"></td>
                        <td><input type="radio" name="q13" value="1"></td>
                        <td><input type="radio" name="q13" value="2"></td>
                        <td><input type="radio" name="q13" value="3"></td>
                        <td><input type="radio" name="q13" value="4"></td>
                    </tr>

                     <tr class="table-section">
                        <td colspan="6"><strong>Sleep & Memory</strong></td>
                    </tr>


                    <tr>
                        <td class="question-text">14. Problems with sleep that affected your sleep quality?</td>
                        <td><input type="radio" name="q14" value="0"></td>
                        <td><input type="radio" name="q14" value="1"></td>
                        <td><input type="radio" name="q14" value="2"></td>
                        <td><input type="radio" name="q14" value="3"></td>
                        <td><input type="radio" name="q14" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">15. Problems with memory or finding your way home?</td>
                        <td><input type="radio" name="q15" value="0"></td>
                        <td><input type="radio" name="q15" value="1"></td>
                        <td><input type="radio" name="q15" value="2"></td>
                        <td><input type="radio" name="q15" value="3"></td>
                        <td><input type="radio" name="q15" value="4"></td>
                    </tr>

                     <tr class="table-section">
                        <td colspan="6"><strong>Repetitive Thoughts & Behaviors</strong></td>
                    </tr>

                    <tr>
                        <td class="question-text">16. Unpleasant thoughts, urges, or images that repeatedly enter your mind?</td>
                        <td><input type="radio" name="q16" value="0"></td>
                        <td><input type="radio" name="q16" value="1"></td>
                        <td><input type="radio" name="q16" value="2"></td>
                        <td><input type="radio" name="q16" value="3"></td>
                        <td><input type="radio" name="q16" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">17. Feeling driven to perform certain behaviors or mental acts?</td>
                        <td><input type="radio" name="q17" value="0"></td>
                        <td><input type="radio" name="q17" value="1"></td>
                        <td><input type="radio" name="q17" value="2"></td>
                        <td><input type="radio" name="q17" value="3"></td>
                        <td><input type="radio" name="q17" value="4"></td>
                    </tr>

                    <tr class="table-section">
                        <td colspan="6"><strong>Identity & Relationships</strong></td>
                    </tr>


                    <tr>
                        <td class="question-text">18. Feeling detached or distant from yourself or your body?</td>
                        <td><input type="radio" name="q18" value="0"></td>
                        <td><input type="radio" name="q18" value="1"></td>
                        <td><input type="radio" name="q18" value="2"></td>
                        <td><input type="radio" name="q18" value="3"></td>
                        <td><input type="radio" name="q18" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">19. Not knowing who you really are or what you want?</td>
                        <td><input type="radio" name="q19" value="0"></td>
                        <td><input type="radio" name="q19" value="1"></td>
                        <td><input type="radio" name="q19" value="2"></td>
                        <td><input type="radio" name="q19" value="3"></td>
                        <td><input type="radio" name="q19" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">20. Not feeling close to other people?</td>
                        <td><input type="radio" name="q20" value="0"></td>
                        <td><input type="radio" name="q20" value="1"></td>
                        <td><input type="radio" name="q20" value="2"></td>
                        <td><input type="radio" name="q20" value="3"></td>
                        <td><input type="radio" name="q20" value="4"></td>
                    </tr>

                        <tr class="table-section">
                            <td colspan="6"><strong>Substance Use</strong></td>
                        </tr>


                    <tr>
                        <td class="question-text">21. Drinking at least 4 drinks of any kind of alcohol in a single day?</td>
                        <td><input type="radio" name="q21" value="0"></td>
                        <td><input type="radio" name="q21" value="1"></td>
                        <td><input type="radio" name="q21" value="2"></td>
                        <td><input type="radio" name="q21" value="3"></td>
                        <td><input type="radio" name="q21" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">22. Smoking any cigarettes, cigars, or using tobacco?</td>
                        <td><input type="radio" name="q22" value="0"></td>
                        <td><input type="radio" name="q22" value="1"></td>
                        <td><input type="radio" name="q22" value="2"></td>
                        <td><input type="radio" name="q22" value="3"></td>
                        <td><input type="radio" name="q22" value="4"></td>
                    </tr>
                    <tr>
                        <td class="question-text">23. Using medicines on your own, without a doctor's prescription?</td>
                        <td><input type="radio" name="q23" value="0"></td>
                        <td><input type="radio" name="q23" value="1"></td>
                        <td><input type="radio" name="q23" value="2"></td>
                        <td><input type="radio" name="q23" value="3"></td>
                        <td><input type="radio" name="q23" value="4"></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="navigateToStep(3)">Continue to Next Assessment</button>
        </div>
    </div>

    <!-- Step 3: Columbia Suicide Severity Scale -->
    <div class="step-card" id="step3">
        <div class="step-number">3</div>
        <h2 class="step-title">Columbia Suicide Severity Rating Scale</h2>
        
        <div class="progress-text">Step 3 of 4</div>
        <div class="progress-container">
            <div class="progress-bar" style="width: 50%"></div>
        </div>

        <p class="step-description">
            Please answer the following questions honestly. These questions help us understand if you need immediate support.
        </p>

        <div class="columbia-question low-risk">
            <h4>1) Have you wished you were dead or wished you could go to sleep and not wake up?</h4>
            <div class="yes-no-buttons">
                <button onclick="selectAnswer('c1', 'yes', this)">YES</button>
                <button onclick="selectAnswer('c1', 'no', this)">NO</button>
            </div>
        </div>

        <div class="columbia-question low-risk">
            <h4>2) Have you actually had any thoughts of killing yourself?</h4>
            <div class="yes-no-buttons">
                <button onclick="selectAnswer('c2', 'yes', this)">YES</button>
                <button onclick="selectAnswer('c2', 'no', this)">NO</button>
            </div>
        </div>

        <div class="columbia-question" id="c3-container" style="display: none;">
            <h4>3) Have you been thinking about how you might do this?</h4>
            <p style="color: #666; font-size: 0.9em; margin: 10px 0;">
                E.g., "I thought about taking an overdose but I never made a specific plan as to when, where or how I would actually do it...and I would never go through with it."
            </p>
            <div class="yes-no-buttons">
                <button onclick="selectAnswer('c3', 'yes', this)">YES</button>
                <button onclick="selectAnswer('c3', 'no', this)">NO</button>
            </div>
        </div>

        <div class="columbia-question high-risk" id="c4-container" style="display: none;">
            <h4>4) Have you had these thoughts and had some intention of acting on them?</h4>
            <p style="color: #666; font-size: 0.9em; margin: 10px 0;">
                As opposed to "I have the thoughts but I definitely will not do anything about them."
            </p>
            <div class="yes-no-buttons">
                <button onclick="selectAnswer('c4', 'yes', this)">YES</button>
                <button onclick="selectAnswer('c4', 'no', this)">NO</button>
            </div>
        </div>

        <div class="columbia-question high-risk" id="c5-container" style="display: none;">
            <h4>5) Have you started to work out or worked out the details of how to kill yourself?</h4>
            <p style="color: #666; font-size: 0.9em; margin: 10px 0;">
                Do you intend to carry out this plan?
            </p>
            <div class="yes-no-buttons">
                <button onclick="selectAnswer('c5', 'yes', this)">YES</button>
                <button onclick="selectAnswer('c5', 'no', this)">NO</button>
            </div>
        </div>

        <div class="columbia-question high-risk">
            <h4>6) Have you ever done anything, started to do anything, or prepared to do anything to end your life?</h4>
            <p style="color: #666; font-size: 0.9em; margin: 10px 0;">
                Examples: Collected pills, obtained a gun, gave away valuables, wrote a will or suicide note, took out pills but didn't swallow any, held a gun but changed your mind or it was grabbed from your hand, went to the roof but didn't jump; or actually took pills, tried to shoot yourself, cut yourself, tried to hang yourself, etc.
            </p>
            <div class="yes-no-buttons">
                <button onclick="selectAnswer('c6', 'yes', this)">YES</button>
                <button onclick="selectAnswer('c6', 'no', this)">NO</button>
            </div>
            <div id="c6-followup" style="display: none; margin-top: 15px;">
                <p style="font-weight: 600; color: #ff6b6b;">Was this within the past three months?</p>
                <div class="yes-no-buttons">
                    <button onclick="selectAnswer('c6f', 'yes', this)">YES</button>
                    <button onclick="selectAnswer('c6f', 'no', this)">NO</button>
                </div>
            </div>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="submitAssessment()">Save & Continue</button>
        </div>
    </div>

    <!-- Step 4: Processing -->
    <div class="step-card" id="step4">
        <div class="loading-screen">
            <div class="spinner"></div>
            <h2 class="step-title">Your Wellness Report is Under Process</h2>
            <p class="step-description">
                You will receive a copy on your email.
            </p>
            <p class="step-description">
                If any risks to your safety are identified, the report may be shared with your college administration so support can be arranged.
            </p>
            
            <div style="margin-top: 40px;">
                <div class="breathing-circle">Breathe</div>
                <p style="text-align: center; color: var(--text-gray); font-size: 1.1em;">
                    Stay with us for a moment. Take a slow, deep breath.
                </p>
            </div>
        </div>
    </div>

    <!-- Step 5: Post-Assessment Check-in -->
    <div class="step-card" id="step5">
        <div class="step-number">4</div>
        <h2 class="step-title">How do you feel after completing the questions?</h2>
        
        <div class="progress-text">Step 4 of 4</div>
        <div class="progress-container">
            <div class="progress-bar" style="width: 75%"></div>
        </div>

        <p class="helper-text">There's no right or wrong response here.</p>

        <div class="radio-group">
            <div class="radio-option" onclick="selectRadioOption(this, 'feeling', 'relieved')">
                <input type="radio" name="feeling" id="relieved" value="relieved">
                <label for="relieved">Relieved</label>
            </div>
            <div class="radio-option" onclick="selectRadioOption(this, 'feeling', 'thoughtful')">
                <input type="radio" name="feeling" id="thoughtful" value="thoughtful">
                <label for="thoughtful">Thoughtful</label>
            </div>
            <div class="radio-option" onclick="selectRadioOption(this, 'feeling', 'unsettled')">
                <input type="radio" name="feeling" id="unsettled" value="unsettled">
                <label for="unsettled">A bit unsettled</label>
            </div>
            <div class="radio-option" onclick="selectRadioOption(this, 'feeling', 'same')">
                <input type="radio" name="feeling" id="same" value="same">
                <label for="same">About the same as before</label>
            </div>
            <div class="radio-option" onclick="selectRadioOption(this, 'feeling', 'notsure')">
                <input type="radio" name="feeling" id="notsure" value="notsure">
                <label for="notsure">Not sure yet</label>
            </div>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="navigateToStep(6)">Continue</button>
        </div>
    </div>

    <!-- Step 6: Meaning Making -->
    <div class="step-card" id="step6">
        <h2 class="step-title">Understanding Your Assessment</h2>

        <p class="step-description">
            These questionnaires are tools for understanding patterns and areas where support might be helpful.
        </p>
        
        <div class="disclaimer">
            <strong>Important:</strong> They are not diagnoses and do not define you.
        </div>

        <p class="step-description">
            Your responses help guide what kind of wellbeing support or resources may be useful right now.
        </p>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="navigateToStep(7)">Continue</button>
        </div>
    </div>

    <!-- Step 7: Grounding Exercise -->
    <div class="step-card" id="step7">
        <h2 class="step-title">A Brief Grounding Exercise</h2>

        <p class="step-description">
            You've done something meaningful just now. Some questions can bring up strong feelings. A brief grounding exercise may help you feel steadier.
        </p>

        <div style="background: var(--light-peach); padding: 30px; border-radius: 15px; margin: 30px 0; text-align: center;">
            <p style="font-size: 1.2em; margin: 10px 0; color: var(--text-dark);">Take a slow breath in.</p>
            <p style="font-size: 1.2em; margin: 10px 0; color: var(--text-dark);">Let it out gently.</p>
            <p style="font-size: 1.2em; margin: 10px 0; color: var(--text-dark);">Notice where you're sitting and feel your feet on the ground.</p>
        </div>

        <p class="step-description" style="text-align: center; font-style: italic;">
            Duration: 30–45 seconds
        </p>

        <h3 style="margin-top: 40px; color: var(--text-dark);">How do you feel now?</h3>
        
        <div class="radio-group">
            <div class="radio-option" onclick="selectRadioOption(this, 'grounding', 'settled')">
                <input type="radio" name="grounding" id="settled" value="settled">
                <label for="settled">A bit more settled</label>
            </div>
            <div class="radio-option" onclick="selectRadioOption(this, 'grounding', 'aboutsame')">
                <input type="radio" name="grounding" id="aboutsame" value="aboutsame">
                <label for="aboutsame">About the same</label>
            </div>
            <div class="radio-option" onclick="selectRadioOption(this, 'grounding', 'stillunsure')">
                <input type="radio" name="grounding" id="stillunsure" value="stillunsure">
                <label for="stillunsure">Still unsure</label>
            </div>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="showResults()">View My Results</button>
        </div>
    </div>

    <!-- Step 8: Results - High Risk -->
    <div class="step-card" id="step-high-risk">
        <h2 class="step-title">Your Wellbeing Matters</h2>

        <div class="risk-alert">
            <h3>Important Information About Your Assessment</h3>
            <p>
                Thank you for taking the time to read the participation information and consent form. Based on what you've shared, and as outlined in the consent information, we're unfortunately unable to continue with you in this Digital Mental Health Intervention at this time because there may be risks involved.
            </p>
            <p style="margin-top: 15px;">
                <strong>This decision isn't about you doing anything wrong.</strong> It's about making sure you have the right kind of support.
            </p>
        </div>

        <div class="support-options">
            <h3 style="color: var(--primary-orange); margin-bottom: 20px;">We Strongly Encourage You to Reach Out</h3>
            <p style="margin-bottom: 20px;">
                Some situations need more immediate or personalized care than this intervention can offer. Your wellbeing and safety are important, and you deserve support that fits your needs.
            </p>

            <div class="support-item">
                <h4>Emergency Services</h4>
                <p>If you are in immediate danger or feel at risk of harming yourself or others, please contact emergency services right now.</p>
                <p style="font-weight: 600; margin-top: 10px;">Call: 112 (India Emergency)</p>
            </div>

            <div class="support-item">
                <h4>Mental Health Helpline</h4>
                <p>KIRAN Mental Health Helpline (24/7)</p>
                <p style="font-weight: 600; margin-top: 10px;">Call: 1800-599-0019</p>
            </div>

            <div class="support-item">
                <h4>University Counseling Services</h4>
                <p>Contact your university's student counseling center for immediate support and guidance.</p>
            </div>

            <div class="support-item">
                <h4>Trusted Person</h4>
                <p>Reach out to a family member, friend, or trusted individual who can provide support.</p>
            </div>
        </div>

        <div class="disclaimer">
            To help keep you safe, a copy of your report will be shared with your university so they can offer appropriate support.
        </div>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="viewResources()">View Additional Resources</button>
            <button class="btn btn-secondary" onclick="contactSupport()">Contact Support Services</button>
        </div>

        <p style="text-align: center; margin-top: 30px; color: var(--text-gray); font-style: italic;">
            Thank you for engaging with us and for taking this step toward your wellbeing.
        </p>
    </div>

    <!-- Step 9: Results - Low/Moderate Risk -->
    <div class="step-card" id="step-low-risk">
        <h2 class="step-title">Your Next Steps</h2>

        <div class="progress-text">Assessment Complete</div>
        <div class="progress-container">
            <div class="progress-bar" style="width: 100%"></div>
        </div>

        <p class="step-description">
            Thank you for completing the assessment. Based on your responses, here are some options for continuing your wellbeing journey:
        </p>

        <h3 style="margin-top: 30px; margin-bottom: 20px; color: var(--text-dark);">What would you like to do next?</h3>

        <div class="radio-group">
            <div class="radio-option" onclick="selectRadioOption(this, 'nextstep', 'tools')">
                <input type="radio" name="nextstep" id="tools" value="tools">
                <label for="tools">Continue with wellbeing tools and resources</label>
            </div>
            <div class="radio-option" onclick="selectRadioOption(this, 'nextstep', 'counseling')">
                <input type="radio" name="nextstep" id="counseling" value="counseling">
                <label for="counseling">Schedule a non-clinical counseling service</label>
            </div>
            <div class="radio-option" onclick="selectRadioOption(this, 'nextstep', 'pause')">
                <input type="radio" name="nextstep" id="pause" value="pause">
                <label for="pause">Pause and return later</label>
            </div>
        </div>

        <p class="helper-text">You're in control of how you continue.</p>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="processContinue()">Continue</button>
        </div>
    </div>

    <!-- Step 10: Counseling Consent -->
    <div class="step-card" id="step-counseling">
        <h2 class="step-title">Schedule Counseling Service</h2>

        <p class="step-description">
            You're taking a step toward support. Let's help you connect with a counselor.
        </p>

        <div class="disclaimer">
            <strong>Before scheduling your session, please review the consent form.</strong>
            <p style="margin-top: 10px;">
                This explains how online counseling works, your rights, confidentiality, and how we keep you safe.
            </p>
        </div>

        <div class="counseling-info-box">
            <h3>Counseling Service Information</h3>
            
            <h4>What to Expect:</h4>
            <ul>
                <li>Confidential one-on-one sessions with trained counselors</li>
                <li>Flexible scheduling to fit your routine</li>
                <li>Safe, non-judgmental space to explore your concerns</li>
                <li>Evidence-based approaches tailored to your needs</li>
            </ul>

            <h4>Your Rights:</h4>
            <ul>
                <li>All sessions are confidential (with legal exceptions)</li>
                <li>You can pause or end counseling at any time</li>
                <li>You have the right to request a different counselor</li>
                <li>Your information is protected and secure</li>
            </ul>

            <h4>Confidentiality Exceptions:</h4>
            <ul>
                <li>If there's immediate risk of harm to yourself or others</li>
                <li>If there's suspected abuse or neglect of a minor</li>
                <li>If required by law or court order</li>
            </ul>
        </div>

        <div class="radio-group">
            <div class="radio-option" onclick="toggleConsentCheckbox(this)">
                <input type="checkbox" id="consent-agree">
                <label for="consent-agree" style="font-weight: 600;">I have read and understood the counseling service information and consent to proceed</label>
            </div>
        </div>

        <div class="btn-group">
            <button class="btn btn-primary" onclick="scheduleCounseling()">Schedule My First Session</button>
            <button class="btn btn-secondary" onclick="navigateToStep('step-low-risk')">Go Back</button>
        </div>
    </div>

</div>

<script>
    // Store assessment data
    let assessmentData = {
        dsm5: {},
        columbia: {},
        feeling: null,
        grounding: null,
        next_step: null,
        riskLevel: 'low'
    };

    // Navigation functions
    function navigateToStep(stepId) {
        // Hide all steps
        document.querySelectorAll('.step-card').forEach(card => {
            card.classList.remove('active');
            card.style.display = 'none';
        });

        // Show target step
        const targetStep = typeof stepId === 'number' ? 
            document.getElementById('step' + stepId) : 
            document.getElementById(stepId);
        
        if (targetStep) {
            targetStep.style.display = 'block';
            setTimeout(() => targetStep.classList.add('active'), 10);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function navigateToDashboard() {
        window.location.href = 'customer/dashboard';
    }

    // Columbia scale logic
    function selectAnswer(questionId, answer, button) {
        // Store answer
        assessmentData.columbia[questionId] = answer;

        // Update button states
        const buttons = button.parentElement.querySelectorAll('button');
        buttons.forEach(btn => btn.classList.remove('selected'));
        button.classList.add('selected');

        // Show follow-up questions based on answers
        if (questionId === 'c2' && answer === 'yes') {
            document.getElementById('c3-container').style.display = 'block';
        }

        if (questionId === 'c3' && answer === 'yes') {
            document.getElementById('c4-container').style.display = 'block';
        }

        if (questionId === 'c4' && answer === 'yes') {
            document.getElementById('c5-container').style.display = 'block';
        }

        if (questionId === 'c6' && answer === 'yes') {
            document.getElementById('c6-followup').style.display = 'block';
        }

        // Check for high risk indicators
        if ((questionId === 'c4' || questionId === 'c5' || questionId === 'c6f') && answer === 'yes') {
            assessmentData.riskLevel = 'high';
        }
    }

    // Radio option selection
    function selectRadioOption(element, name, value) {
        // Remove selected class from all options in this group
        const group = element.closest('.radio-group');
        group.querySelectorAll('.radio-option').forEach(opt => {
            opt.classList.remove('selected');
        });
        
        // Add selected class to clicked option
        element.classList.add('selected');
        
        // Check the radio input
        const radio = element.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
        }
    }

    // Checkbox toggle
    function toggleConsentCheckbox(element) {
        const checkbox = element.querySelector('input[type="checkbox"]');
        if (checkbox) {
            checkbox.checked = !checkbox.checked;
        }
    }

    // Submit assessment
    function submitAssessment() {
        // Collect DSM-5 answers
       // Calculate DSM risk counts
   // Collect DSM-5 answers
let severeCount = 0;
let rareCount   = 0;
let zeroCount   = 0;

// Count DSM answers
for (let i = 1; i <= 23; i++) {
    const selected = document.querySelector('input[name="q' + i + '"]:checked');
    if (selected) {
        const value = parseInt(selected.value);
        assessmentData.dsm5['q' + i] = value;

        if (value === 4) severeCount++;
        if (value === 1) rareCount++;
        if (value === 0) zeroCount++;
    }
}

// Columbia override rule
if (
    (assessmentData.columbia['c1'] || '').trim().toLowerCase() === 'yes' ||
    (assessmentData.columbia['c2'] || '').trim().toLowerCase() === 'yes'
) {
    assessmentData.riskLevel = 'high';
} else {
    if (severeCount >= 15) {
        assessmentData.riskLevel = 'high';
    } else if (rareCount >= 15) {
        assessmentData.riskLevel = 'low';
    } else if (zeroCount >= 15) {
        assessmentData.riskLevel = 'well';
    } else {
        assessmentData.riskLevel = 'moderate';
    }
}

        // Show processing screen
        navigateToStep(4);

        // Send data to server
        fetch('/save-assessment', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                ...assessmentData.dsm5,
                ...assessmentData.columbia,
                feeling: assessmentData.feeling,
                grounding: assessmentData.grounding,
                next_step: assessmentData.next_step,
                risk_level: assessmentData.riskLevel
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // After 3 seconds, redirect to report page
                setTimeout(() => {
                    window.location.href = '/assessment/report/' + data.assessment_id;
                }, 3000);
            } else {
                alert('Error saving assessment. Please try again.');
            }
        }) 
        .catch(error => {
            console.error('Error saving assessment:', error);
            alert('An error occurred while saving your assessment.');
        });
    }

    // Show results based on risk level
function showResults() {

    if (assessmentData.riskLevel === 'high') {
        navigateToStep('step-high-risk');
    }
    else if (assessmentData.riskLevel === 'moderate') {
        navigateToStep('step-low-risk');
    }
    else if (assessmentData.riskLevel === 'low') {
        navigateToStep('step-low-risk');
    }
    else if (assessmentData.riskLevel === 'well') {
        navigateToStep('step-low-risk');
    }
}

    // Process continue button
    function processContinue() {
        const selected = document.querySelector('input[name="nextstep"]:checked');
        if (!selected) {
            alert('Please select an option to continue');
            return;
        }

        if (selected.value === 'counseling') {
            navigateToStep('step-counseling');
        } else if (selected.value === 'tools') {
            window.location.href = '/resources';
        } else if (selected.value === 'pause') {
            alert('Your progress has been saved. You can return anytime.');
            window.location.href = '/dashboard';
        }
    }

    // Schedule counseling
    function scheduleCounseling() {
        const consentChecked = document.getElementById('consent-agree').checked;
        if (!consentChecked) {
            alert('Please review and agree to the counseling service information to continue');
            return;
        }
        window.location.href = '/counseling/schedule';
    }

    // Support functions
    function viewResources() {
        window.location.href = '/support/resources';
    }

    function contactSupport() {
        window.location.href = '/support/contact';
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
@endsection