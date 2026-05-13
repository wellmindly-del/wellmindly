@extends('ftemplate.newlayout')
@section('title') Therapist Registration - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }} @endsection
@section('metadata')
<!-- <link href="{{ asset('public/assets/css/therapist_registrationFrom.css') }}" rel="stylesheet"> -->
<link href="{{ asset('public/assets/css/mktherapist_registrationFrom.css') }}" rel="stylesheet">
<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:wght@500;600&display=swap"
    rel="stylesheet">

<style>
    .row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px;
    }

    .row>[class*="col-"] {
        padding: 0 10px;
        flex: 1 0 auto;
    }

    .col-md-6 {
        flex: 0 0 calc(50% - 20px);
        max-width: calc(50% - 20px);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: 10px;
        background: transparent;
        padding: 0;
        margin: 0;
    }

    .form-check-input {
        margin-top: 0;
    }

    /* Fix for progress bar */
    .progress-steps {
        position: relative;
    }

    .progress-bar-fill {
        
        position: absolute;
        top: 17px;
        left: 28px;
        height: 2px;
        background: linear-gradient(90deg, #c4b5fd 0%, #00696d 100%);
        z-index: 2;
        transition: width 0.3s ease;
        border-radius: 2px;
    }

    /* Verified email styling */
    .verification-btn.verified {
        background: #00696d;
        color: white;
    }

    /* Small adjustments */
    .form-section[data-step="4"] {
        text-align: center;
    }

    .input-group {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .input-group .form-control {
        flex: 1;
    }

    .btn {
        border-radius: 50px;
        padding: 0 20px;
        height: 48px;
        font-weight: 600;
        border: none;
        cursor: pointer;
    }

    .btn-success {
        background: #10b981;
        color: white;
    }

    .btn-success:hover {
        background: #059669;
    }

    .file-upload-container {
        transition: all 0.2s;
    }

    .file-upload-container.has-preview {
        border-color: #00696d;
        background: rgba(0, 105, 109, 0.04);
    }

    @media (max-width: 768px) {
        .col-md-6 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .progress-steps {
            padding: 0 10px;
        }

        .progress-bar-fill,
        .progress-steps::before {
            left: 10px;
            right: 10px;
        }
    }
</style>
@endsection
@section('main')
<section class="registration-section">
    <div class="registration-container">
        <div class="registration-wrapper">
            <!-- Header -->
            <div class="registration-header">
                <h1><span style="font-family: 'Newsreader', serif; color:#00696d;">Therapist</span> Registration</h1>
                <p>Join our network of professional therapists and help make a difference in people's lives</p>
            </div>

            <!-- Progress Steps -->
            <div class="registration-content">
                <div class="progress-steps">
                    <div class="progress-bar" style="width: 12.5% !important"></div>
                    <div class="step active" data-step="1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Basic Info</div>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-circle">2</div>
                        <div class="step-label">Professional</div>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Session Details</div>
                    </div>
                    <div class="step" data-step="4">
                        <div class="step-circle">4</div>
                        <div class="step-label">Complete</div>
                    </div>

                </div>

                <!-- Form -->
                <form id="therapistForm" action="{{ route('register.threpist') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <!-- Step 1: Basic Information -->
                    <div class="form-section active" data-step="1">
                        <h3 class="section-title">Basic Information</h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">First Name <span class="required">*</span></label>
                                <input type="text" name="first_name" class="form-control"
                                    placeholder="Enter your first name" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Middle Name </label>
                                <input type="text" name="middle_name" class="form-control"
                                    placeholder="Enter your middle name">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Last Name <span class="required">*</span></label>
                                <input type="text" name="last_name" class="form-control"
                                    placeholder="Enter your last name" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Profile Photo <span class="required">*</span></label>
                                <div class="file-upload-container" id="profile-upload-container"
                                    onclick="document.getElementById('profilePhotoInput').click()">
                                    <div class="upload-icon">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <div class="upload-text">
                                        Click to upload photo<br>
                                        <small>JPG, PNG up to 2MB</small>
                                    </div>
                                    <input type="file" name="profile_photo" id="profilePhotoInput" class="d-none" required
                                        accept="image/*">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Gender <span class="required">*</span></label>
                                <select name="gender" class="form-control form-select" required>
                                    <option value="">-- Select Gender --</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                    <option value="prefer_not_to_say">Prefer not to say</option>
                                </select>
                            </div>


                            <div class="form-group">
                                <label class="form-label">Date of Birth <span class="required">*</span></label>
                                <input type="date" name="dob" class="form-control" required>
                            </div>
                        </div>

                        <h4 class="section-title mt-4">Contact Information</h4>

                        <div class="container-fluid p-0">
                            <!-- Email & Phone -->
                            <div class="row g-3">
                                <!-- <div class="col-md-6">
                                    <div class="form-group position-relative email-verification">
                                        <label class="form-label">Email Address <span class="required">*</span></label>
                                        <input type="email" name="email" id="email" class="form-control" placeholder="jane.doe@example.com" required>
                                        <button type="button" class="verification-btn" id="sendOtpBtn" disabled>Verify Email</button>
                                        <small id="emailFeedback" class="d-block mt-2"></small>
                                    </div>
                                </div> -->
                                <div class="col-md-6">
                                    <div class="form-group email-verification">
                                        <label class="form-label">Email Address <span class="required">*</span></label>
                                        <div class="input-wrapper">
                                            <input type="hidden" id="email_verified" name="email_verified" value="0">
                                            <input type="email" name="email" id="email" class="form-control"
                                                placeholder="jane.doe@example.com" required>
                                            <button type="button" class="verification-btn" id="sendOtpBtn"
                                                disabled>Verify Email</button>
                                        </div>
                                        <small id="emailFeedback" class="d-block mt-2"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Phone Number <span class="required">*</span></label>
                                        <input type="tel" name="phone_number" class="form-control" maxlength="10"
                                            placeholder="+1 (555) 000-0000" required>
                                    </div>
                                </div>
                            </div>
 
                            <!-- OTP Section -->
                            <div id="otpSection" class="my-3" style="display:none;">
                                <label class="form-label">Enter OTP <small id="otpFeedback"></small></label>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <input type="text" id="otpInput" class="form-control"
                                                placeholder="Enter 6-digit OTP" maxlength="6">
                                            <button type="button" class="btn btn-success" id="verifyOtpBtn"><i
                                                    class="fas fa-check"></i> Verify OTP</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Online Therapy & Website -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Available for Online Therapy? <span
                                                class="required">*</span></label>
                                        <select name="online_method" class="form-control form-select" required>
                                            <option value="">-- Select Option --</option>
                                            <option value="Yes">Yes, I am available online</option>
                                            <option value="No">No</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Website / Portfolio Link <span
                                                class="required">*</span></label>
                                        <input type="url" name="websitelink" class="form-control"
                                            placeholder="https://yourwebsite.com" required>
                                    </div>
                                </div>
                            </div>

                            <!-- Location -->
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Country <span class="required">*</span></label>
                                        <select name="country" id="country" onchange="changeState(this)"
                                            class="form-control form-select" required>
                                            <option value="">-- Select Country --</option>
                                            @foreach($country as $cntry)
                                            <option value="{{ $cntry['iso2'] }}">{{ $cntry['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">State / Province <span
                                                class="required">*</span></label>
                                        <select name="state" id="state" onchange="changeCity(this)"
                                            class="form-control form-select" required>
                                            <option value="">-- Select State --</option>
                                            @if(isset($states))
                                            @foreach($states as $state)
                                            <option value="{{ $state['iso2'] }}">{{ $state['name'] }}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">City <span class="required">*</span></label>
                                        <select name="city" id="city" class="form-control form-select" required>
                                            <option value="">-- Select City --</option>
                                            @if(isset($cities))
                                            @foreach($cities as $city)
                                            <option value="{{ $city['name'] }}">{{ $city['name'] }}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                    </div>

                    <!-- Step 2: Professional Details -->
                    <div class="form-section" data-step="2">
                        <h3 class="section-title">Professional Details</h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Specialization / Expertise <span
                                        class="required">*</span></label>
                                <select name="specialization" class="form-control form-select" required>
                                    <option value="">-- Select Specialization --</option>
                                    @foreach(['Depression', 'Anxiety', 'Marriage Counseling', 'Trauma', 'Child Therapy']
                                    as $specialization)
                                    <option value="{{ $specialization }}">
                                        {{ $specialization }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Degrees & Qualifications <span
                                        class="required">*</span></label>
                                <select name="qualification" class="form-control form-select" required>
                                    <option value="">-- Select Qualification --</option>
                                    @foreach(['MA Psychology', 'PhD'] as $qualification)
                                    <option value="{{ $qualification }}">
                                        {{ $qualification }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">License / Registration Number <span
                                        class="required">*</span></label>
                                <input type="text" name="reg_no" class="form-control" minlength="3"
                                  maxlength="20" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    placeholder="Enter License/Registration Number" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Years of Experience <span class="required">*</span></label>
                                <input type="number" name="experience" class="form-control"
                                    placeholder="Enter Years of Experience" min="0" required>
                            </div>
                        </div>

                        <!-- Languages Spoken -->
                        <div class="form-group">
                            <div class="checkbox-group">
                                <label class="form-label">Languages Spoken <span class="required">*</span></label>
                                <div class="checkbox-grid">
                                    @php
                                    $languages = ['English', 'Hindi', 'Regional'];
                                    @endphp
                                    @foreach($languages as $language)
                                    <div class="checkbox-item">
                                        <input type="checkbox" name="language[]" value="{{ $language }}"
                                            id="lang_{{ $loop->index }}">
                                        <label for="lang_{{ $loop->index }}">{{ $language }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <h4 class="section-title" style="margin-top: 40px;">Additional Information</h4>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Short Bio / About Me <span class="required">*</span></label>
                                <textarea name="bio" class="form-control" rows="3"
                                    placeholder="Write a short bio about yourself and your approach..."
                                    required></textarea>

                                    <small id="bioCount" style="display:block; margin-top:5px; color:#666;">
                                        0 / 50 characters
                                    </small>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Achievements / Awards</label>
                                <textarea name="achievements" class="form-control" rows="3"
                                    placeholder="List your professional achievements, awards, or recognitions..."></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Approach / Therapy Style <span
                                        class="required">*</span></label>
                                <select name="therapy_style" class="form-control form-select" required>
                                    <option value="">-- Select Therapy Style --</option>
                                    @foreach(['Cognitive Behavioral Therapy (CBT)', 'Dialectical Behavioral Therapy
                                    (DBT)', 'Psychoanalysis', 'Gestalt Therapy', 'Humanistic'] as $therapy_style)
                                    <option value="{{ $therapy_style }}">
                                        {{ $therapy_style }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Upload Certificates / Documents</label>
                                <div class="file-upload-container"
                                    onclick="document.getElementById('certificatesInput').click()">
                                    <div class="upload-icon">
                                        <i class="fas fa-file-upload"></i>
                                    </div>
                                    <div class="upload-text">
                                        Click to upload documents<br>
                                        <small>PDF, JPG, PNG up to 5MB each</small>
                                    </div>
                                    <input type="file" name="certificates[]" id="certificatesInput" class="d-none"
                                        accept=".pdf,.jpg,.jpeg,.png" multiple>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Session Details -->
                    <div class="form-section" data-step="3">
                        <h3 class="section-title">Session Details</h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Mode of Session <span class="required">*</span></label>
                                <select name="mode_session" class="form-control form-select" required>
                                    <option value="">-- Select Mode --</option>
                                    <option value="Online">Online</option>
                                    <option value="In-Person">In-Person</option>
                                    <option value="Both">Both</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Session Duration <span class="required">*</span></label>
                                <select name="session_duration" class="form-control form-select" required>
                                    <option value="">-- Select Duration --</option>
                                    <option value="30 Minute">30 Minute</option>
                                    <option value="45 Minute">45 Minute</option>
                                    <option value="60 Minute">60 Minute</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Consultation Fee (per session) <span
                                        class="required">*</span></label>
                                <input type="number" name="fee" class="form-control" placeholder="Enter Fee in INR"
                                    min="0" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Free First Session? <span class="required">*</span></label>
                                <select name="free_session" class="form-control form-select" required>
                                    <option value="">-- Select Option --</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>
                        </div>

                        <!-- Social Media Section -->
                        <div class="social-section">
                            <h5><i class="fas fa-share-alt"></i> Social Media Links</h5>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">LinkedIn <span class="required">*</span></label>
                                    <input type="url" name="linkedin" class="form-control"
                                        placeholder="https://linkedin.com/in/username" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Instagram <span class="required">*</span></label>
                                    <input type="url" name="instagram" class="form-control"
                                        placeholder="https://instagram.com/username" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Facebook <span class="required">*</span></label>
                                    <input type="url" name="facebook" class="form-control"
                                        placeholder="https://facebook.com/username" required>
                                </div>
                            </div>
                        </div>
                        {{-- Billing Information --}}
                        <div class="section-card"
                            style="margin-top: 2rem; padding: 1.5rem; border: 1px solid #e2e8f0; border-radius: 12px;">
                            <h4 class="section-title" style="margin-bottom: 1.5rem;">
                                <svg style="width:20px;height:20px;vertical-align:middle;margin-right:8px;" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                Billing Information
                            </h4>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Full Name <span class="required">*</span></label>
                                    <input type="text" name="full_name" class="form-control"
                                        placeholder="Enter full name" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone Number <span class="required">*</span></label>
                                    <input type="tel" name="phone" class="form-control" placeholder="Enter phone number"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email Address <span class="required">*</span></label>
                                    <input type="email" name="billing_email" class="form-control"
                                        placeholder="Enter email address" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Address Line 1 <span class="required">*</span></label>
                                    <input type="text" name="address_line1" class="form-control"
                                        placeholder="Enter address line 1" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Address Line 2</label>
                                    <input type="text" name="address_line2" class="form-control"
                                        placeholder="Enter address line 2 (optional)">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Country <span class="required">*</span></label>
                                    <select name="billing_country" id="billing_country"
                                        onchange="changeBillingState(this)" class="form-control form-select" required>
                                        <option value="">-- Select Country --</option>
                                        @foreach($country as $cntry)
                                        <option value="{{ $cntry['iso2'] }}">{{ $cntry['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">State <span class="required">*</span></label>
                                    <select name="billing_state" id="billing_state" onchange="changeBillingCity(this)"
                                        class="form-control form-select" required>
                                        <option value="">-- Select State --</option>
                                    </select>
                                </div>
                                <!-- <div class="form-group">
                                    <label class="form-label">City <span class="required">*</span></label>
                                    <select name="billing_city" id="billing_city" class="form-control form-select"
                                        required>
                                        <option value="">-- Select City --</option>
                                    </select>
                                </div> -->
                            </div> 

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Postal Code <span class="required">*</span></label>
                                    <input type="number" name="postal_code" class="form-control"
                                        placeholder="Enter postal code" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Review & Submit -->
                    <div class="form-section" data-step="4">
                        <h3 class="section-title">Review & Submit</h3>

                        <div style="text-align: center; padding: 40px 20px;">
                            <div class="mb-4" style="font-size: 4rem; color: var(--accent-emerald);">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h4 class="mb-3" style="color: var(--text-dark);">Ready to Join Our Network</h4>
                            <p class="mb-4" style="color: var(--text-light); max-width: 600px; margin: 0 auto;">
                                Please review all your information before submitting. Our team will review your
                                application and contact you within 2-3 business days.
                            </p>
                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-chec" type="checkbox" id="termsCheck" required>
                                    <label class="form-check-label" for="termsCheck">
                                        I agree to the <a href="#" style="color: var(--primary-blue);">Terms of
                                            Service</a> and
                                        <a href="#" style="color: var(--primary-blue);">Privacy Policy</a>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="form-navigation">
                        <button type="button" class="form-nav-btn btn-prev" onclick="prevStep()">
                            <i class="fas fa-arrow-left"></i> Previous
                        </button>
                        <button type="button" class="form-nav-btn btn-next" onclick="nextStep()">
                            Next Step <i class="fas fa-arrow-right"></i>
                        </button>
                        <!-- <button type="button" class="form-nav-btn btn-next" onclick="nextStep()">
                            Next   <i class="fas fa-arrow-right"></i>
                        </button> -->
                        <button type="submit" class="form-nav-btn btn-submit" style="display: none;">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Add Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    const csrfToken = "{{ csrf_token() }}";
    const checkEmailRoute = "{{ route('check.email') }}";
    const sendOtpRoute = "{{ route('send.otp') }}";
    const verifyOtpRoute = "{{ route('verify.otp') }}";
    const loginUrl = "{{ route('login') }}";
</script>

<script>
    function changeBillingState(countrySelect) {
        if (!countrySelect.value) return;

        var formData = new FormData();
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            document.querySelector('input[name="_token"]')?.value;
        if (csrfToken) formData.append('_token', csrfToken);

        formData.append('type', 'state');
        formData.append('iso', countrySelect.value);

        fetch("{{ route('getajaxdataregistration') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.data.states) {
                    let stateSelect = document.getElementById("billing_state");
                    stateSelect.innerHTML = '<option value="">-- Select State --</option>';
                    data.data.states.forEach(state => {
                        let option = document.createElement("option");
                        option.value = state.iso2;
                        option.textContent = state.name;
                        stateSelect.appendChild(option);
                    });
                    document.getElementById("billing_city").innerHTML = '<option value="">-- Select City --</option>';
                }
            })
            .catch(err => console.error(err));
    }

    function changeBillingCity(stateSelect) {
        if (!stateSelect.value) return;

        var formData = new FormData();
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
            document.querySelector('input[name="_token"]')?.value;
        if (csrfToken) formData.append('_token', csrfToken);

        formData.append('type', 'city');
        formData.append('iso', stateSelect.value);

        fetch("{{ route('getajaxdataregistration') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success && data.data.cities) {
                    let citySelect = document.getElementById("billing_city");
                    citySelect.innerHTML = '<option value="">-- Select City --</option>';
                    data.data.cities.forEach(city => {
                        let option = document.createElement("option");
                        option.value = city.name;
                        option.textContent = city.name;
                        citySelect.appendChild(option);
                    });
                }
            })
            .catch(err => console.error(err));
    }
</script>

<!-- Copy the same JavaScript from customer registration -->
<!-- <script src="{{ asset('public/assets/js/mktherapistregister.js') }}"></script> -->
<script src="{{ asset('public/assets/js/mktherapistregister.js') }}"></script>

@endsection