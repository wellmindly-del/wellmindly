@extends('ftemplate.layout')
@section('title') Demographics Form @endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Bricolage+Grotesque:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        background: #ffffff;
    }

    .demographics-page {
        min-height: 100vh;
        background: linear-gradient(180deg, #fefefe 0%, #fafbfc 100%);
        padding: 2rem 1.5rem;
        margin-top: 80px;
        position: relative;
    }

    /* Subtle Background Pattern */
    .demographics-page::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(circle at 20% 30%, rgba(139, 92, 246, 0.03) 0%, transparent 50%),
            radial-gradient(circle at 80% 70%, rgba(59, 130, 246, 0.03) 0%, transparent 50%);
        pointer-events: none;
    }

    /* Decorative Elements */
    .bg-decoration {
        position: absolute;
        border-radius: 50%;
        opacity: 0.5;
        filter: blur(80px);
        pointer-events: none;
    }

    .decoration-1 {
        width: 450px;
        height: 450px;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.08), rgba(59, 130, 246, 0.05));
        top: 10%;
        right: -120px;
        animation: float 12s ease-in-out infinite;
    }

    .decoration-2 {
        width: 400px;
        height: 400px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.06), rgba(16, 185, 129, 0.04));
        bottom: 10%;
        left: -100px;
        animation: float 15s ease-in-out infinite reverse;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -40px) rotate(5deg); }
        66% { transform: translate(-30px, 30px) rotate(-5deg); }
    }

    .demographics-container {
        max-width: 1100px;
        margin: 0 auto;
        position: relative;
        z-index: 10;
        animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Progress bar */
    .progress-header {
        position: sticky;
        top: 90px; /* Below the navbar */
        background: #ffffff;
        border-radius: 20px;
        padding: 0.5rem 1rem;
        margin-bottom: 1rem;
        box-shadow: 
            0 1px 3px rgba(0, 0, 0, 0.05),
            0 10px 30px -10px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.04);
        z-index: 100;
        transition: all 0.3s ease;
    }

    /* Add shadow when scrolling */
    .progress-header.scrolled {
        box-shadow: 
            0 4px 6px rgba(0, 0, 0, 0.07),
            0 15px 40px -10px rgba(0, 0, 0, 0.12);
    }

    .progress-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .progress-title {
        font-size: 0.875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
    }

    .progress-percentage {
        font-size: 1.25rem;
        font-weight: 800;
        color: #3b82f6;
        transition: all 0.3s ease;
    }

    .progress-bar-container {
        height: 8px;
        background: #e2e8f0;
        border-radius: 50px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #3b82f6 0%, #8b5cf6 100%);
        border-radius: 50px;
        width: 0%;
        transition: width 0.5s ease;
    }

    .progress-details {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 0.75rem;
        font-size: 0.8125rem;
        color: #64748b;
    }

    .progress-fields {
        font-weight: 600;
    }

    .progress-status {
        font-weight: 500;
    }

    /* Main form card */
    .form-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 1rem 2rem;
        box-shadow: 
            0 1px 3px rgba(0, 0, 0, 0.05),
            0 20px 60px -15px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.04);
    }

    /* Form header */
    .form-header {
        text-align: center;
        margin-bottom: 1rem;
        border-bottom: 2px solid #f1f5f9;
    }

    .form-title {
        font-family: 'Bricolage Grotesque', 'Inter', sans-serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        letter-spacing: -0.03em;
    }

    .form-subtitle {
        font-size: 1rem;
        color: #64748b;
    }

    /* Section styling */


    .section-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.75rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f1f5f9;
    }

    .section-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
        flex-shrink: 0;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    /* Form fields */
    .field-group {
        margin-bottom: 1.5rem;
    }

    .field-label {
        display: block;
        font-size: 0.8125rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.625rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .field-label.required::after {
        content: ' *';
        color: #ef4444;
    }

    .form-input,
    .form-select {
        width: 100%;
        padding: 0.875rem 1rem;
        font-size: 0.9375rem;
        font-family: 'Inter', sans-serif;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        color: #1e293b;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .form-input:focus,
    .form-select:focus {
        outline: none;
        background: #ffffff;
        border-color: #3b82f6;
        box-shadow: 
            0 0 0 4px rgba(59, 130, 246, 0.1),
            0 4px 12px rgba(59, 130, 246, 0.15);
    }

    .form-input:read-only {
        background: #f1f5f9;
        cursor: not-allowed;
        color: #64748b;
    }

    .form-input::placeholder {
        color: #94a3b8;
    }

    .form-input.error,
    .form-select.error {
        border-color: #ef4444;
        background: #fef2f2;
    }

    .form-input.error:focus,
    .form-select.error:focus {
        border-color: #dc2626;
        box-shadow: 
            0 0 0 4px rgba(239, 68, 68, 0.1),
            0 4px 12px rgba(239, 68, 68, 0.15);
    }

    textarea.form-input {
        resize: vertical;
        min-height: 100px;
        font-family: 'Inter', sans-serif;
    }

    /* Error message */
    .error-message {
        display: none;
        margin-top: 0.5rem;
        font-size: 0.8125rem;
        color: #dc2626;
        font-weight: 500;
    }

    .error-message.show {
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .error-icon {
        font-size: 0.875rem;
    }

    /* Grid layout for fields */
    .field-row {
        display: grid;
        gap: 1.5rem;
        }

    .field-row.row-1 { grid-template-columns: 1fr; }
    .field-row.row-2 { grid-template-columns: repeat(2, 1fr); }
    .field-row.row-3 { grid-template-columns: repeat(3, 1fr); }

    /* Help text */
    .field-help {
        font-size: 0.8125rem;
        color: #64748b;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
    }

    .help-icon {
        font-size: 0.875rem;
    }

    /* Submit section */
    .submit-section {
        text-align: center;
        padding-top: 2rem;
        border-top: 2px solid #f1f5f9;
    }

    .submit-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        padding: 1.125rem 3rem;
        font-size: 1.0625rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        color: #ffffff;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 
            0 4px 12px rgba(16, 185, 129, 0.25),
            0 2px 6px rgba(16, 185, 129, 0.15);
        position: relative;
        overflow: hidden;
    }

    .submit-button::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), transparent);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .submit-button:hover::before {
        opacity: 1;
    }

    .submit-button:hover {
        transform: translateY(-2px);
        box-shadow: 
            0 8px 24px rgba(16, 185, 129, 0.3),
            0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .submit-button:active {
        transform: translateY(0);
    }

    .submit-icon {
        font-size: 1.25rem;
    }

    /* Privacy note */
    .privacy-footer {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        margin-top: 1.5rem;
        padding: 1rem 1.5rem;
        background: linear-gradient(135deg, #f0f4ff 0%, #faf5ff 100%);
        border: 1px solid rgba(139, 92, 246, 0.15);
        border-radius: 12px;
    }

    .privacy-icon {
        font-size: 1.25rem;
    }

    .privacy-text {
        font-size: 0.875rem;
        color: #6d28d9;
        font-weight: 600;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .demographics-page {
            padding: 2rem 1rem;
            margin-top: 60px;
        }
        
        .progress-header {
            top: 70px; /* Adjusted for mobile navbar */
            padding: 1rem 1.25rem;
            border-radius: 16px;
        }
        
        .progress-percentage {
            font-size: 1.125rem;
        }
        
        .progress-details {
            font-size: 0.75rem;
        }
        
        .form-card {
            padding: 2rem 1.5rem;
        }
        
        .form-title {
            font-size: 2rem;
        }
        
        .field-row.row-2,
        .field-row.row-3 {
            grid-template-columns: 1fr;
        }
        
        .submit-button {
            width: 100%;
            padding: 1rem 2rem;
        }
        
        .decoration-1,
        .decoration-2 {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .progress-header {
            top: 65px;
            padding: 0.875rem 1rem;
        }
        
        .progress-title {
            font-size: 0.75rem;
        }
        
        .progress-percentage {
            font-size: 1rem;
        }
        
        .progress-details {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
        
        .form-card {
            padding: 1.5rem 1.25rem;
        }
        
        .form-title {
            font-size: 1.75rem;
        }
        
        .section-header {
            gap: 0.75rem;
        }
        
        .section-title {
            font-size: 1.125rem;
        }
    }
</style>
@endsection

@section('main')
<div class="demographics-page">
    <!-- Background Decorations -->
    <div class="bg-decoration decoration-1"></div>
    <div class="bg-decoration decoration-2"></div>
    
    <div class="demographics-container">
        <!-- Progress indicator -->
        <div class="progress-header">
            <div class="progress-info">
                <span class="progress-title">Profile Completion</span>
                <span class="progress-percentage" id="progressPercentage">0%</span>
            </div>
            <div class="progress-bar-container">
                <div class="progress-bar-fill" id="progressBar"></div>
            </div>
            <div class="progress-details">
                <span class="progress-fields" id="progressFields">0 of 12 fields completed</span>
                <span class="progress-status" id="progressStatus">Getting started...</span>
            </div>
        </div>
        
        <!-- Main form -->
        <div class="form-card">
            <div class="form-header">
                <h2 class="form-title">Profile Setup</h2>
                <p class="form-subtitle">Help us personalize your wellbeing journey</p>
            </div>
            
            <form method="POST" action="{{ route('onboarding.demographics.store') }}" id="demographicsForm">
                @csrf
                
                <!-- BASIC INFO -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">👤</div>
                        <h5 class="section-title">Basic Information</h5>
                    </div>
                    
                    <div class="field-row row-2">
                        <div class="field-group">
                            <label class="field-label required">Email Address</label>
                            <input type="email" name="email" class="form-input" 
                                  value="{{ old('email', $user->email) }}" readonly>
                        </div>
                        
                        <div class="field-group">
                            <label class="field-label required">College / University</label>
                            <input type="text" name="college" class="form-input" 
                                  value="{{ $college->college_name ?? '' }}" readonly>
                        </div>
                    </div>
                    
                    <div class="field-row row-3">
                        <div class="field-group">
                            <label class="field-label required">Age</label>
                            <input type="number" name="age" class="form-input" 
                                   placeholder="Enter your age" required min="16" max="100">
                            <div class="error-message" data-field="age">
                                <span class="error-icon">⚠️</span>
                                <span>Please enter a valid age (16-100)</span>
                            </div>
                        </div>
                        
                        <div class="field-group">
                            <label class="field-label">Gender</label>
                            <input type="text" name="gender" 
                                   value="{{ $detail->gender ?? '' }}" readonly class="form-input">
                        </div>
                        
                        <div class="field-group">
    <label class="field-label required">Nationality</label>

    <select name="nationality" class="form-select" required>
        <option value="">-- Select Nationality --</option>
        <option value="Afghan">Afghan</option>
        <option value="Albanian">Albanian</option>
        <option value="Algerian">Algerian</option>
        <option value="American">American</option>
        <option value="Andorran">Andorran</option>
        <option value="Angolan">Angolan</option>
        <option value="Argentine">Argentine</option>
        <option value="Armenian">Armenian</option>
        <option value="Australian">Australian</option>
        <option value="Austrian">Austrian</option>
        <option value="Bangladeshi">Bangladeshi</option>
        <option value="Belgian">Belgian</option>
        <option value="Bhutanese">Bhutanese</option>
        <option value="Brazilian">Brazilian</option>
        <option value="British">British</option>
        <option value="Canadian">Canadian</option>
        <option value="Chinese">Chinese</option>
        <option value="Colombian">Colombian</option>
        <option value="Danish">Danish</option>
        <option value="Egyptian">Egyptian</option>
        <option value="Finnish">Finnish</option>
        <option value="French">French</option>
        <option value="German">German</option>
        <option value="Greek">Greek</option>
        <option value="Hungarian">Hungarian</option>
        <option value="Indian">Indian</option>
        <option value="Indonesian">Indonesian</option>
        <option value="Iranian">Iranian</option>
        <option value="Iraqi">Iraqi</option>
        <option value="Irish">Irish</option>
        <option value="Israeli">Israeli</option>
        <option value="Italian">Italian</option>
        <option value="Japanese">Japanese</option>
        <option value="Kenyan">Kenyan</option>
        <option value="Malaysian">Malaysian</option>
        <option value="Mexican">Mexican</option>
        <option value="Nepali">Nepali</option>
        <option value="New Zealander">New Zealander</option>
        <option value="Nigerian">Nigerian</option>
        <option value="Norwegian">Norwegian</option>
        <option value="Pakistani">Pakistani</option>
        <option value="Philippine">Philippine</option>
        <option value="Polish">Polish</option>
        <option value="Portuguese">Portuguese</option>
        <option value="Qatari">Qatari</option>
        <option value="Russian">Russian</option>
        <option value="Saudi">Saudi</option>
        <option value="Singaporean">Singaporean</option>
        <option value="South African">South African</option>
        <option value="South Korean">South Korean</option>
        <option value="Spanish">Spanish</option>
        <option value="Sri Lankan">Sri Lankan</option>
        <option value="Swedish">Swedish</option>
        <option value="Swiss">Swiss</option>
        <option value="Thai">Thai</option>
        <option value="Turkish">Turkish</option>
        <option value="Ukrainian">Ukrainian</option>
        <option value="Emirati">Emirati</option>
        <option value="Vietnamese">Vietnamese</option>
    </select>

    <div class="error-message" data-field="nationality">
        <span class="error-icon">⚠️</span>
        <span>Please select your nationality</span>
    </div>
</div>

                    </div>
                </div>
                
                <!-- EDUCATION -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">🎓</div>
                        <h5 class="section-title">Education Details</h5>
                    </div>
                    
                    <div class="field-row row-3">
                        <div class="field-group">
                            <label class="field-label required">Student Status</label>
                            <select name="student_status" class="form-select" required>
                                <option value="">Select Status</option>
                                <option value="local">Local Student</option>
                                <option value="international">International Student</option>
                            </select>
                            <div class="error-message" data-field="student_status">
                                <span class="error-icon">⚠️</span>
                                <span>Please select your student status</span>
                            </div>
                        </div>
                        
                        <div class="field-group">
                            <label class="field-label required">Education Level</label>
                            <select name="education_level" class="form-select" required>
                                <option value="">Select Level</option>
                                <option value="UG">Undergraduate</option>
                                <option value="PG">Postgraduate</option>
                                <option value="Doctoral">Doctoral</option>
                            </select>
                            <div class="error-message" data-field="education_level">
                                <span class="error-icon">⚠️</span>
                                <span>Please select your education level</span>
                            </div>
                        </div>
                        
                        <div class="field-group">
    <label class="field-label required">Year of Study</label>

    <select name="year_of_study" class="form-select" required>
        <option value="">-- Select Year --</option>
        <option value="1">1st Year</option>
        <option value="2">2nd Year</option>
        <option value="3">3rd Year</option>
        <option value="4">4th Year</option>
        <option value="5">5th Year</option>
    </select>

    <div class="error-message" data-field="year_of_study">
        <span class="error-icon">⚠️</span>
        <span>Please select your year of study</span>
    </div>
</div>

                    </div>
                    
                    <div class="field-row row-2">
                      <div class="field-group">
    <label class="field-label required">Field of Study / Major</label>

    <select name="field_of_study" class="form-select" required>
        <option value="">-- Select Field of Study --</option>

        <!-- Engineering & Technology -->
        <option value="Computer Science">Computer Science</option>
        <option value="Information Technology">Information Technology</option>
        <option value="Software Engineering">Software Engineering</option>
        <option value="Artificial Intelligence">Artificial Intelligence</option>
        <option value="Data Science">Data Science</option>
        <option value="Cybersecurity">Cybersecurity</option>
        <option value="Mechanical Engineering">Mechanical Engineering</option>
        <option value="Civil Engineering">Civil Engineering</option>
        <option value="Electrical Engineering">Electrical Engineering</option>
        <option value="Electronics & Communication Engineering">Electronics & Communication Engineering</option>
        <option value="Chemical Engineering">Chemical Engineering</option>
        <option value="Aerospace Engineering">Aerospace Engineering</option>
        <option value="Biomedical Engineering">Biomedical Engineering</option>
        <option value="Industrial Engineering">Industrial Engineering</option>
        <option value="Robotics Engineering">Robotics Engineering</option>

        <!-- Medical & Health -->
        <option value="Medicine (MBBS)">Medicine (MBBS)</option>
        <option value="Dentistry">Dentistry</option>
        <option value="Pharmacy">Pharmacy</option>
        <option value="Nursing">Nursing</option>
        <option value="Public Health">Public Health</option>
        <option value="Physiotherapy">Physiotherapy</option>
        <option value="Biotechnology">Biotechnology</option>
        <option value="Microbiology">Microbiology</option>

        <!-- Business & Management -->
        <option value="Business Administration">Business Administration</option>
        <option value="MBA">MBA</option>
        <option value="Marketing">Marketing</option>
        <option value="Finance">Finance</option>
        <option value="Accounting">Accounting</option>
        <option value="Human Resource Management">Human Resource Management</option>
        <option value="International Business">International Business</option>
        <option value="Entrepreneurship">Entrepreneurship</option>
        <option value="Supply Chain Management">Supply Chain Management</option>

        <!-- Arts & Humanities -->
        <option value="English Literature">English Literature</option>
        <option value="History">History</option>
        <option value="Political Science">Political Science</option>
        <option value="Sociology">Sociology</option>
        <option value="Psychology">Psychology</option>
        <option value="Philosophy">Philosophy</option>
        <option value="Journalism & Mass Communication">Journalism & Mass Communication</option>
        <option value="Fine Arts">Fine Arts</option>
        <option value="Graphic Design">Graphic Design</option>

        <!-- Science -->
        <option value="Physics">Physics</option>
        <option value="Chemistry">Chemistry</option>
        <option value="Mathematics">Mathematics</option>
        <option value="Statistics">Statistics</option>
        <option value="Environmental Science">Environmental Science</option>
        <option value="Geology">Geology</option>

        <!-- Law & Education -->
        <option value="Law (LLB)">Law (LLB)</option>
        <option value="Criminology">Criminology</option>
        <option value="Education">Education</option>
        <option value="Special Education">Special Education</option>

        <!-- Others -->
        <option value="Architecture">Architecture</option>
        <option value="Agriculture">Agriculture</option>
        <option value="Hotel Management">Hotel Management</option>
        <option value="Tourism & Hospitality">Tourism & Hospitality</option>
        <option value="Animation & Multimedia">Animation & Multimedia</option>
        <option value="Fashion Design">Fashion Design</option>
        <option value="Other">Other</option>

    </select>

    <div class="error-message" data-field="field_of_study">
        <span class="error-icon">⚠️</span>
        <span>Please select your field of study</span>
    </div>
</div>

                        
                        <div class="field-group">
                            <label class="field-label required">Living Arrangement</label>
                            <select name="living_arrangement" class="form-select" required>
                                <option value="">Select Arrangement</option>
                                <option value="family">With Family</option>
                                <option value="hostel">Hostel / Dormitory</option>
                                <option value="shared">Shared Housing</option>
                                <option value="alone">Living Alone</option>
                            </select>
                            <div class="error-message" data-field="living_arrangement">
                                <span class="error-icon">⚠️</span>
                                <span>Please select your living arrangement</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- PREFERENCES -->
               <!-- <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">⚙️</div>
                        <h5 class="section-title">Preferences</h5>
                    </div>
                    
                    <div class="field-row row-2">
                        <div class="field-group">
                            <label class="field-label required">Language Preference</label>
                            <select name="language_preference" class="form-select" required>
                                <option value="">Select Language</option>
                                <option value="english">English</option>
                                <option value="arabic">Arabic</option>
                                <option value="bilingual">Bilingual</option>
                            </select>
                            <div class="error-message" data-field="language_preference">
                                <span class="error-icon">⚠️</span>
                                <span>Please select your language preference</span>
                            </div>
                        </div>
                    </div>
                </div>-->
                
                <!-- HEALTH HISTORY -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">💚</div>
                        <h5 class="section-title">Health History (Optional)</h5>
                    </div>
                    
                    <div class="field-row row-2">
                        <div class="field-group">
                            <label class="field-label">Physical Health History</label>
                            <textarea name="physical_history" class="form-input" 
                                      placeholder="Any relevant physical health information..."></textarea>
                            <div class="field-help">
                                <span class="help-icon">ℹ️</span>
                                <span>This information helps us provide better support</span>
                            </div>
                        </div>
                        
                        <div class="field-group">
                            <label class="field-label">Mental Health History</label>
                            <textarea name="mental_history" class="form-input" 
                                      placeholder="Any relevant mental health information..."></textarea>
                            <div class="field-help">
                                <span class="help-icon">🔒</span>
                                <span>All information is kept strictly confidential</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- EMERGENCY CONTACT -->
                <div class="form-section">
                    <div class="section-header">
                        <div class="section-icon">🆘</div>
                        <h5 class="section-title">Emergency Contact</h5>
                    </div>
                    
                    <div class="field-row row-3">
                        <div class="field-group">
                            <label class="field-label">Contact Name</label>
                            <input type="text" name="emergency_contact_name" class="form-input" 
                                  value="{{ $detail->emergency_name ?? '' }}" readonly>
                        </div>
                        
                        <div class="field-group">
    <label class="field-label required">Contact Location (Country)</label>

    <select name="emergency_contact_location" class="form-select" required>
        <option value="">-- Select Country --</option>

        @foreach($countries as $country)
            <option value="{{ $country->iso3 }}">
                {{ $country->name }}
            </option>
        @endforeach

    </select>

    <div class="error-message" data-field="emergency_contact_location">
        <span class="error-icon">⚠️</span>
        <span>Please select emergency contact country</span>
    </div>
</div>

                        
                        <div class="field-group">
                            <label class="field-label">Contact Phone</label>
                            <input type="tel" name="emergency_contact_number" class="form-input" 
                                    value="{{ $detail->emergency_phone ?? '' }}" readonly>
                        </div>
                    </div>
                </div>
                
                <!-- SUBMIT -->
                <div class="submit-section">
                    <button type="submit" class="submit-button">
                        <span class="submit-icon">✓</span>
                        <span>Save & Continue</span>
                    </button>
                    
                    <div class="privacy-footer">
                        <span class="privacy-icon">🔐</span>
                        <p class="privacy-text">Your data is encrypted and stored securely</p>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('demographicsForm');
    
    // Progress tracking elements
    const progressBar = document.getElementById('progressBar');
    const progressPercentage = document.getElementById('progressPercentage');
    const progressFields = document.getElementById('progressFields');
    const progressStatus = document.getElementById('progressStatus');
    const progressHeader = document.querySelector('.progress-header');
    
    // Add scroll effect to progress bar
    let lastScroll = 0;
    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;
        
        if (currentScroll > 50) {
            progressHeader.classList.add('scrolled');
        } else {
            progressHeader.classList.remove('scrolled');
        }
        
        lastScroll = currentScroll;
    });
    
    // Define required fields for progress tracking (exclude readonly fields)
    const requiredFields = [
        'age',
        'nationality',
        'student_status',
        'education_level',
        'year_of_study',
        'field_of_study',
        'living_arrangement',
        'emergency_contact_location'
    ];
    
    // Optional fields that count towards progress
    const optionalFields = [
        'physical_history',
        'mental_history'
    ];
    
    // Pre-filled readonly fields (these are counted if they have values)
    const prefilledFields = [
        'email',
        'college',
        'gender',
        'emergency_contact_name',
        'emergency_contact_number'
    ];
    
    const allTrackedFields = [...requiredFields, ...optionalFields, ...prefilledFields];
    const totalFields = allTrackedFields.length;
    
    // Calculate and update progress
    function updateProgress() {
        let completedCount = 0;
        
        allTrackedFields.forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field) {
                const value = field.value.trim();
                // Count if field has value (including pre-filled readonly fields)
                if (value !== '' && value !== null && value !== undefined) {
                    completedCount++;
                }
            }
        });
        
        const percentage = Math.round((completedCount / totalFields) * 100);
        
        // Update UI
        progressBar.style.width = percentage + '%';
        progressPercentage.textContent = percentage + '%';
        progressFields.textContent = `${completedCount} of ${totalFields} fields completed`;
        
        // Update status message
        if (percentage === 0) {
            progressStatus.textContent = 'Getting started...';
            progressPercentage.style.color = '#64748b';
        } else if (percentage < 30) {
            progressStatus.textContent = 'Just beginning';
            progressPercentage.style.color = '#ef4444';
        } else if (percentage < 60) {
            progressStatus.textContent = 'Making progress';
            progressPercentage.style.color = '#f59e0b';
        } else if (percentage < 90) {
            progressStatus.textContent = 'Almost there!';
            progressPercentage.style.color = '#3b82f6';
        } else if (percentage < 100) {
            progressStatus.textContent = 'Nearly complete';
            progressPercentage.style.color = '#8b5cf6';
        } else {
            progressStatus.textContent = '✓ All done!';
            progressPercentage.style.color = '#10b981';
        }
    }
    
    // Add event listeners to all tracked fields
    allTrackedFields.forEach(fieldName => {
        const field = form.querySelector(`[name="${fieldName}"]`);
        if (field) {
            // Add listeners even for readonly fields in case they get enabled later
            field.addEventListener('input', updateProgress);
            field.addEventListener('change', updateProgress);
        }
    });
    
    // Initial progress calculation on page load
    // This will count all pre-filled fields including readonly ones
    setTimeout(updateProgress, 100); // Small delay to ensure DOM is fully loaded
    
    // Validation patterns
    const validations = {
        age: (value) => {
            const age = parseInt(value);
            return age >= 16 && age <= 100;
        },
        nationality: (value) => value.trim().length >= 2,
        student_status: (value) => value !== '',
        education_level: (value) => value !== '',
        year_of_study: (value) => value.trim().length > 0,
        field_of_study: (value) => value.trim().length >= 2,
        living_arrangement: (value) => value !== '',
        language_preference: (value) => value !== '',
        emergency_contact_location: (value) => value.trim().length >= 2
    };
    
    // Real-time validation
    Object.keys(validations).forEach(fieldName => {
        const field = form.querySelector(`[name="${fieldName}"]`);
        if (!field) return;
        
        field.addEventListener('blur', () => validateField(field, fieldName));
        field.addEventListener('input', () => {
            if (field.classList.contains('error')) {
                validateField(field, fieldName);
            }
        });
    });
    
    // Validate individual field
    function validateField(field, fieldName) {
        const value = field.value;
        const isValid = validations[fieldName](value);
        const errorMsg = form.querySelector(`.error-message[data-field="${fieldName}"]`);
        
        if (!isValid) {
            field.classList.add('error');
            if (errorMsg) errorMsg.classList.add('show');
            return false;
        } else {
            field.classList.remove('error');
            if (errorMsg) errorMsg.classList.remove('show');
            return true;
        }
    }
    
    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        let isFormValid = true;
        
        // Validate all required fields
        Object.keys(validations).forEach(fieldName => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (field && field.hasAttribute('required')) {
                if (!validateField(field, fieldName)) {
                    isFormValid = false;
                }
            }
        });
        
        if (isFormValid) {
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
            
            // Submit form
            form.submit();
        } else {
            // Scroll to first error
            const firstError = form.querySelector('.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
    });
});
</script>
@endsection