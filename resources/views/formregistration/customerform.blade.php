@extends('ftemplate.newlayout')
@section('title') Customer Registration - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}  @endsection
@section('metadata')
<!-- <link href="{{ asset('public/assets/css/cust_registrationForm.css') }}" rel="stylesheet"> -->
<link href="{{ asset('public/assets/css/mkcust_registrationForm.css') }}" rel="stylesheet">
<style>
    .password-field {
    position: relative;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 70%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    cursor: pointer;
    color: #666;
    z-index: 10;
}

.password-field input {
    padding-right: 45px;
}

</style>
@endsection

@section('main')
<section class="registration-section">
    <div class="registration-container">
        <div class="registration-wrapper">

            <!-- Header -->
            <div class="registration-header">
                <h1><em>Customer</em> Registration</h1>
                <p>Complete the form below to create your account and start your therapy journey with us</p>
            </div>

            <!-- Progress Steps + Form Content -->
            <div class="registration-content">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Progress Steps -->
                <div class="progress-steps">
                    <div class="progress-bar" id="progressBar"></div>
                    <div class="step active" data-step="1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Basic Info</div>
                    </div>
                    <div class="step" data-step="2">
                        <div class="step-circle">2</div>
                        <div class="step-label">Therapy Details</div>
                    </div>
                    <div class="step" data-step="3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Emergency Info</div>
                    </div>
                    <div class="step" data-step="4">
                        <div class="step-circle">4</div>
                        <div class="step-label">Complete</div>
                    </div>
                </div>

                <!-- Form -->
                <form action="{{ route('register.customer') }}" method="POST" enctype="multipart/form-data" id="userForm">
                    @csrf
                    <input type="hidden" name="frontendForm" value="1">

                    <!-- ===================== STEP 1 ===================== -->
                    <div class="form-section active" data-step="1">
                        <h3 class="section-title">Basic Information</h3>

                        <!-- PHOTO + STUDENT CARD -->
                        <div class="photo-student-card">

                            <!-- Left: Photo Upload -->
                            <div class="photo-side">
                                <div class="photo-upload-container" onclick="document.getElementById('profilePhotoInput').click()">
                                    <div class="upload-icon">
                                        <i class="fas fa-user-circle"></i>
                                    </div>
                                    <img id="photoPreview" class="photo-preview" src="#" alt="Profile Preview">
                                    <div class="upload-text">
                                        <span id="uploadText">Click to upload<br>photo</span><br>
                                        <small>JPG, PNG up to 2MB</small>
                                    </div>
                                    <input type="file" name="profile_photo" id="profilePhotoInput"
                                           class="d-none" style="display: none;" accept="image/*" onchange="previewPhoto(event)">
                                </div>
                            </div>

                            <!-- Right: Student Checkbox -->
                            <div class="student-side">
                                <label class="student-question" for="is_student">Are you a student?</label>
                                <p class="student-subtext">Students may be eligible for subsidized session rates and community programs.</p>
                                <div class="student-check-row">
                                    <input type="checkbox" name="is_student" id="is_student" value="1"
                                        class="student-checkbox"
                                        {{ old('is_student', $customerdetails->is_student ?? 0) == 1 ? 'checked' : '' }}>
                                    <label for="is_student" class="student-label">Yes, I am a student</label>
                                </div>

                                <!-- University Dropdown (hidden by default) -->
                                <div id="university_group" style="display: none; margin-top: 12px;">
                                    <select name="university_id" id="university_id" class="form-control form-select">
                                        <option value="">-- Select University --</option>
                                        @if(isset($colleges))
                                            @foreach($colleges as $college)
                                                @php
                                                    $suffix = $college->email_suffix ?? '';
                                                @endphp
                                                <option value="{{ $college->id }}" data-suffix="{{ $suffix }}"
                                                    {{ old('university_id', $thdetails->university_id ?? '') == $college->id ? 'selected' : '' }}>
                                                    {{ $college->college_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                        <option value="-1" {{ old('university_id', $thdetails->university_id ?? '') == -1 ? 'selected' : '' }}>Other</option>
                                    </select>
                                    <small id="universityEmailSuffixInfo" style="color: #666; font-size: 0.85rem; display: block; margin-top: 5px;"></small>
                                </div>
                            </div>

                        </div><!-- /photo-student-card -->

                        <!-- Full Name + Username -->
                        <div class="form-row-2">
                            <div class="form-group">
                                <label class="form-label">Full Name <span class="required">*</span></label>
                                <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}"
                                       class="form-control" placeholder="John Doe" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Username <span class="required">*</span></label>
                                <input type="text" name="username" id="username" value="{{ old('username') }}"
                                       class="form-control" placeholder="johndoe_wellness" required>
                            </div>
                        </div>

                        <!-- Email + Phone -->
                        <div class="form-row-2">
                            <!-- Email + Verify -->
                            <div class="form-group email-verification">
                                <label class="form-label">Email Address <span class="required">*</span></label>
                                <div class="input-group">
                                    <input type="hidden" id="email_verified_status" value="0">
                                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                                           class="form-control" placeholder="john@example.com" required>
                                    <button type="button" class="btn btn-verify" id="sendOtpBtn" disabled>
                                        Verify Email
                                    </button>
                                </div>
                                <small id="emailFeedback" class="d-block mt-1"></small>
                                <!-- OTP Section -->
                                <div id="otpSection" class="mt-3" style="display:none;">
                                    <label class="form-label">Enter OTP <small id="otpFeedback" ></small></label>
                                    <div class="input-group">
                                        <input type="text" id="otpInput" class="form-control"
                                               placeholder="Enter 6-digit OTP" maxlength="6">
                                        <button type="button" class="btn btn-success" id="verifyOtpBtn">
                                            <i class="fas fa-check"></i> Verify OTP
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Phone Number -->
                            <div class="form-group">
                                <label class="form-label">Phone Number <span class="required">*</span></label>
                                <input type="tel" name="phone_number" class="form-control" maxlength="10"
                                       value="{{ old('phone_number') }}" placeholder="+1 (555) 000-0000" required>
                            </div>
                        </div>

                        <!-- Gender + Date of Birth -->
                        <div class="form-row-2">
                            <div class="form-group">
                                <label class="form-label">Gender <span class="required">*</span></label>
                                <select name="gender" class="form-control form-select" required>
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                    <option value="prefer_not_to_say" {{ old('gender') == 'prefer_not_to_say' ? 'selected' : '' }}>Prefer not to say</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Date of Birth <span class="required">*</span></label>
                                <input type="date" name="dob" id="dob" value="{{ old('dob') }}" class="form-control" required>
                                <span id="dobFeedback" style="color:red; font-size:0.85rem;"></span>
                            </div>
                        </div>

                        <!-- Country + State + City -->
                        <div class="form-row-3">
                            <div class="form-group">
                                <label class="form-label">Country <span class="required">*</span></label>
                                <select name="country" id="country" onchange="changeState(this)"
                                        class="form-control form-select" required>
                                    <option value="">-- Select Country --</option>
                                    @foreach($country as $cntry)
                                        <option value="{{ $cntry['iso2'] }}"
                                            {{ old('country', $thdetails->country ?? '') == $cntry['iso2'] ? 'selected' : '' }}>
                                            {{ $cntry['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">State <span class="required">*</span></label>
                                <select name="state" id="state" onchange="changeCity(this)"
                                        class="form-control form-select" required>
                                    <option value="">-- Select State --</option>
                                    @if(isset($states))
                                        @foreach($states as $state)
                                            <option value="{{ $state['iso2'] }}"
                                                {{ old('state', $thdetails->state ?? '') == $state['iso2'] ? 'selected' : '' }}>
                                                {{ $state['name'] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
							{{--
                              <div class="form-group">
                                <label class="form-label">City <span class="required">*</span></label>
                                <select name="city" id="city" class="form-control form-select" required>
                                    <option value="">-- Select City --</option>
                                    @if(isset($cities))
                                        @foreach($cities as $city)
                                            <option value="{{ $city['name'] }}"
                                                {{ old('city', $thdetails->city ?? '') == $city['name'] ? 'selected' : '' }}>
                                                {{ $city['name'] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            
                            --}}

                        </div>

                    </div><!-- /step 1 -->

                    <!-- ===================== STEP 2 ===================== -->
                    <div class="form-section" data-step="2">
                        <h3 class="section-title">Therapy Preferences</h3>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label class="form-label">Preferred Contact <span class="required">*</span></label>
                                <select name="preferred_contact" class="form-control form-select" required>
                                    <option value="">Select Contact Method</option>
                                    @foreach(['Call', 'Whatsapp', 'Email', 'App only'] as $contact)
                                        <option value="{{ $contact }}" {{ old('preferred_contact') == $contact ? 'selected' : '' }}>
                                            {{ $contact }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Looking For</label>
                                <select name="looking_for" class="form-control form-select">
                                    @foreach(['Individual','Couples','Child','Group therapy'] as $option)
                                        @php $value = strtolower(str_replace(' ', '_', $option)); @endphp
                                        <option value="{{ $value }}" {{ old('looking_for') == $value ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Session Mode</label>
                                <select name="preferred_session_mode" class="form-control form-select">
                                    <option value="">Select Mode</option>
                                    @foreach(['online','in_person','both'] as $mode)
                                        <option value="{{ $mode }}" {{ old('preferred_session_mode') == $mode ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_',' ', $mode)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label class="form-label">Therapist Gender</label>
                                <select name="therapist_gender" class="form-control form-select">
                                    <option value="">Select Preference</option>
                                    @foreach(['male','female','no_preference'] as $tg)
                                        <option value="{{ $tg }}" {{ old('therapist_gender') == $tg ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_',' ', $tg)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Budget</label>
                                <input type="number" name="budget" class="form-control" value="{{ old('budget') }}" placeholder="e.g. 500–2000">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Preferred Time Slot</label>
                                <select name="time_slot" class="form-control form-select">
                                    @foreach(['Morning','Afternoon','Evening','Flexible'] as $slot)
                                        <option value="{{ strtolower($slot) }}" {{ old('time_slot') == $slot ? 'selected' : '' }}>
                                            {{ $slot }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="multiselect-group">
                                <label class="multiselect-label">Concerns (Select all that apply) <span class="required">*</span></label>
                                <div class="checkbox-grid">
                                    @foreach(['Depression','Anxiety','Stress','Relationship issues','Sleep problems','Self-esteem'] as $concern)
                                        <div class="checkbox-item">
                                            <input type="checkbox" name="concerns[]" value="{{ $concern }}"
                                                id="concern_{{ $loop->index }}"
                                                {{ in_array($concern, old('concerns', [])) ? 'checked' : '' }} required>
                                            <label for="concern_{{ $loop->index }}">{{ $concern }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="multiselect-group">
                                <label class="multiselect-label">Preferred Days</label>
                                <div class="checkbox-grid">
                                    @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                        <div class="checkbox-item">
                                            <input type="checkbox" name="preferred_days[]" value="{{ $day }}"
                                                id="day_{{ $loop->index }}"
                                                {{ in_array($day, old('preferred_days', [])) ? 'checked' : '' }}>
                                            <label for="day_{{ $loop->index }}">{{ $day }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="multiselect-group">
                                <label class="multiselect-label">Therapist Languages</label>
                                <div class="checkbox-grid">
                                    @foreach(['English','Hindi','Regional'] as $lang)
                                        <div class="checkbox-item">
                                            <input type="checkbox" name="therapist_lang[]" value="{{ $lang }}"
                                                id="lang_{{ $loop->index }}"
                                                {{ in_array($lang, old('therapist_lang', [])) ? 'checked' : '' }}>
                                            <label for="lang_{{ $loop->index }}">{{ $lang }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label class="form-label">Current Medications (if any)</label>
                                <input type="text" name="current_medications" class="form-control" placeholder="List any current medications">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Previous Therapy Experience</label>
                                <select name="prev_therapy_experience" class="form-control form-select">
                                    @foreach(['yes','no'] as $ans)
                                        <option value="{{ $ans }}" {{ old('prev_therapy_experience') == $ans ? 'selected' : '' }}>{{ ucfirst($ans) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Previous Therapy Details</label>
                                <textarea name="prev_therapy_details" class="form-control" rows="2"
                                          placeholder="Share your previous therapy experience">{{ old('prev_therapy_details') }}</textarea>
                            </div>
                        </div>
                    </div><!-- /step 2 -->

                    <!-- ===================== STEP 3 ===================== -->
                    <div class="form-section" data-step="3">
                        <h3 class="section-title">Emergency Contact & Security</h3>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label class="form-label">Emergency Contact Name</label>
                                <input type="text" name="emergency_name" class="form-control" value="{{ old('emergency_name') }}"
                                       placeholder="Enter emergency contact name">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Emergency Phone</label>
                                <input type="tel" name="emergency_phone" class="form-control" value="{{ old('emergency_phone') }}"
                                       placeholder="Emergency contact phone number">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Relation</label>
                                <input type="text" name="emergency_relation" class="form-control" value="{{ old('emergency_relation') }}"
                                       placeholder="Relationship to you">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="multiselect-group">
                                <label class="multiselect-label">Notification Preferences</label>
                                <div class="checkbox-grid">
                                    @foreach(['Email','SMS','App Notification'] as $notif)
                                        <div class="checkbox-item">
                                            <input type="checkbox" name="notifications[]" value="{{ $notif }}"
                                                id="notif_{{ $loop->index }}"
                                                {{ in_array($notif, old('notifications', [])) ? 'checked' : '' }}>
                                            <label for="notif_{{ $loop->index }}">{{ $notif }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group password-field">
                                <label class="form-label">Password <span class="required">*</span></label>
                                <input type="password" name="password" id="password"
                                       class="form-control" placeholder="Create a strong password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-group password-field">
                                <label class="form-label">Confirm Password <span class="required">*</span></label>
                                <input type="password" name="password_confirmation" id="confirm_password"
                                       class="form-control" placeholder="Confirm your password" required>
                                <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div><!-- /step 3 -->

                    <!-- ===================== STEP 4 ===================== -->
                    <div class="form-section" data-step="4">
                        <h3 class="section-title">Review & Submit</h3>

                        <div class="submit-wrapper">
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h4>Ready to Submit</h4>
                            <p>Please review all your information before submitting. Once submitted, you'll be able to start your therapy journey with us.</p>
                            <div class="terms">
                                <input type="checkbox" id="termsCheck" required>
                                <label for="termsCheck">
                                    I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                                </label>
                            </div>
                        </div>
                    </div><!-- /step 4 -->

                    <!-- Navigation Buttons -->
                    <div class="form-navigation">
                        <!-- <button type="button" class="form-nav-btn btn-prev" onclick="prevStep()"> -->
                            <button type="button" class="form-nav-btn btn-prev">
                            <i class="fas fa-arrow-left"></i> Cancel
                        </button>
                        <!-- <button type="button" class="form-nav-btn btn-next" onclick="nextStep()"> -->
                            <button type="button" class="form-nav-btn btn-next">
                    
                            Next Step <i class="fas fa-arrow-right"></i>
                        </button>
                        <button type="submit" class="form-nav-btn btn-submit" style="display: none;">
                            <i class="fas fa-paper-plane"></i> Submit Registration
                        </button>
                    </div>

                </form> 
            </div><!-- /registration-content -->
        </div><!-- /registration-wrapper -->
    </div><!-- /registration-container -->
</section>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
document.addEventListener('DOMContentLoaded', function () {
    const isStudentCheckbox = document.getElementById('is_student');
    const universitySelect = document.getElementById('university_id');
    const universityGroup = document.getElementById('university_group');
    const emailInput = document.getElementById('email');
    const emailFeedback = document.getElementById('emailFeedback');

    isStudentCheckbox.addEventListener('change', function () {
        if (this.checked) {
            universityGroup.style.display = 'block';
            emailInput.disabled = true;
            emailInput.value = '';
        } else {
            universityGroup.style.display = 'none';
            emailInput.disabled = false;
            emailFeedback.innerText = '';
        }
    });

    universitySelect.addEventListener('change', function () {
        if (this.value) {
            emailInput.disabled = false;
            emailFeedback.innerText = '';
        }
    });

    emailInput.addEventListener('focus', function () {
        if (isStudentCheckbox.checked && !universitySelect.value) {
            emailFeedback.innerText = '⚠️ Please select your university first';
            emailFeedback.style.color = 'red';
            universitySelect.focus();
            emailInput.blur();
        }
    });
});
</script>
<script>
function togglePassword(fieldId) {

    const input = document.getElementById(fieldId);

    if (!input) return;

    // nearest parent
    const parent = input.closest('.password-field');

    // button inside same parent
    const button = parent.querySelector('.toggle-password i');

    if (input.type === "password") {
        input.type = "text";

        if (button) {
            button.classList.remove("fa-eye");
            button.classList.add("fa-eye-slash");
        }

    } else {

        input.type = "password";

        if (button) {
            button.classList.remove("fa-eye-slash");
            button.classList.add("fa-eye");
        }
    }
}
</script>
<script>
    const csrfToken = "{{ csrf_token() }}";
    const checkEmailRoute = "{{ route('check.email') }}";
    const checkUniversityEmailRoute = "{{ route('check.university.email') }}";
    const sendOtpRoute = "{{ route('send.otp') }}";
    const verifyOtpRoute = "{{ route('verify.otp') }}";
    const loginUrl = "{{ route('login') }}";
</script>
<script src="{{ asset('public/assets/js/customerregister.js') }}"></script>
@endsection