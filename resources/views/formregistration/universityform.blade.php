@extends('homenew.template.layout')
@section('title') University Registration Request - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }} @endsection
@section('metadata')
<link href="{{ asset('public/assets/css/cust_registrationForm.css') }}" rel="stylesheet">
<style>
    /* ========== UNIVERSITY FORM SPECIFIC STYLES ========== */
    .university-registration-section {
        min-height: 100vh;
        background: linear-gradient(135deg, #f0fdfa 0%, #e0f2fe 50%, #faf5ff 100%);
        padding: 120px 20px;
    }

    .university-registration-container {
        max-width: 950px;
        margin: 0 auto;
    }

    .university-registration-wrapper {
        background: white;
        border-radius: 24px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .university-header {
        background: linear-gradient(135deg, #0d9488 0%, #0891b2 100%);
        padding: 40px;
        text-align: center;
        color: white;
    }

    .university-header .icon {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    .university-header .icon i {
        font-size: 36px;
        color: white;
    }

    .university-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 10px;
    }

    .university-header p {
        font-size: 15px;
        opacity: 0.9;
        margin: 0 auto;
        max-width: 500px;
        line-height: 1.6;
    }

    .university-form-content {
        padding: 40px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #111827;
        margin-bottom: 24px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: #0d9488;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 8px;
    }

    .form-label .required {
        color: #ef4444;
    }

    .form-control {
        width: 100%;
        padding: 12px 16px;
        font-size: 14px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        transition: all 0.2s;
        background: #f9fafb;
    }

    .form-control:focus {
        outline: none;
        border-color: #0d9488;
        background: white;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
    }

    .form-control::placeholder {
        color: #9ca3af;
    }

    .form-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 12px center;
        background-repeat: no-repeat;
        background-size: 16px;
        padding-right: 40px;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    /* Logo Upload */
    .logo-upload-container {
        border: 2px dashed #d1d5db;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: #f9fafb;
        position: relative;
    }

    .logo-upload-container:hover {
        border-color: #0d9488;
        background: #f0fdfa;
    }

    .logo-upload-container .upload-icon {
        font-size: 48px;
        color: #9ca3af;
        margin-bottom: 12px;
    }

    .logo-upload-container .upload-text {
        color: #6b7280;
        font-size: 14px;
    }

    .logo-upload-container .upload-text span {
        color: #0d9488;
        font-weight: 500;
    }

    .logo-preview {
        max-width: 150px;
        max-height: 150px;
        border-radius: 12px;
        display: none;
        margin: 0 auto;
    }

    .logo-upload-container.has-image .upload-icon,
    .logo-upload-container.has-image .upload-text {
        display: none;
    }

    .logo-upload-container.has-image .logo-preview {
        display: block;
    }

    /* Info Box */
    .info-box {
        background: linear-gradient(135deg, #f0fdfa 0%, #e0f7fa 100%);
        border: 1px solid #99f6e4;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .info-box i {
        color: #0d9488;
        font-size: 20px;
        margin-top: 2px;
    }

    .info-box-content h4 {
        font-size: 15px;
        font-weight: 600;
        color: #0f766e;
        margin: 0 0 5px;
    }

    .info-box-content p {
        font-size: 13px;
        color: #115e59;
        margin: 0;
        line-height: 1.5;
    }

    /* Submit Button */
    .submit-btn {
        width: 100%;
        padding: 16px 32px;
        font-size: 16px;
        font-weight: 600;
        color: white;
        background: linear-gradient(135deg, #0d9488 0%, #0891b2 100%);
        border: none;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 20px;
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(13, 148, 136, 0.3);
    }

    .submit-btn:active {
        transform: translateY(0);
    }

    .submit-btn i {
        font-size: 18px;
    }

    /* Terms Checkbox */
    .terms-checkbox {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-top: 24px;
        padding: 16px;
        background: #f9fafb;
        border-radius: 12px;
    }

    .terms-checkbox input[type="checkbox"] {
        width: 20px;
        height: 20px;
        margin-top: 2px;
        accent-color: #0d9488;
        cursor: pointer;
    }

    .terms-checkbox label {
        font-size: 13px;
        color: #4b5563;
        line-height: 1.5;
        cursor: pointer;
    }

    .terms-checkbox label a {
        color: #0d9488;
        text-decoration: none;
        font-weight: 500;
    }

    .terms-checkbox label a:hover {
        text-decoration: underline;
    }

    /* Alert Styles */
    .alert {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .alert-danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .alert-success {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #166534;
    }

    .alert ul {
        margin: 0;
        padding-left: 20px;
    }

    .alert ul li {
        margin-bottom: 4px;
    }

    /* Divider */
    .form-divider {
        height: 1px;
        background: #e5e7eb;
        margin: 30px 0;
    }

    /* University Type Cards */
    .university-type-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 12px;
    }

    .university-type-card {
        position: relative;
    }

    .university-type-card input[type="radio"] {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }

    .university-type-card label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px 15px;
        background: #f9fafb;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
    }

    .university-type-card label i {
        font-size: 24px;
        color: #6b7280;
        margin-bottom: 8px;
        transition: all 0.2s;
    }

    .university-type-card label span {
        font-size: 13px;
        font-weight: 500;
        color: #374151;
    }

    .university-type-card input[type="radio"]:checked + label {
        border-color: #0d9488;
        background: #f0fdfa;
    }

    .university-type-card input[type="radio"]:checked + label i {
        color: #0d9488;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .university-header {
            padding: 30px 20px;
        }
        
        .university-header h1 {
            font-size: 24px;
        }
        
        .university-form-content {
            padding: 24px 20px;
        }
        
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<section class="university-registration-section">
    <div class="university-registration-container">
        <div class="university-registration-wrapper">
            <!-- Header -->
            <div class="university-header">
                <div class="icon">
                    <i class="fas fa-university"></i>
                </div>
                <h1>University Registration Request</h1>
                <p>Submit your university details for partnership. Our admin team will review and create your university profile.</p>
            </div>

            <!-- Form Content -->
            <div class="university-form-content">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <!-- Info Box -->
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <div class="info-box-content">
                        <h4>How it works</h4>
                        <p>Fill in your university details below. Our team will review your request and contact you within 2-3 business days to complete the registration process.</p>
                    </div>
                </div>

                {{-- novalidate: browser native validation band, JS handle karega --}}
                <form action="{{ route('create.university') }}" method="POST" enctype="multipart/form-data" id="universityForm" novalidate>
                    @csrf

                    <!-- University Information -->
                    <h3 class="section-title">
                        <i class="fas fa-building"></i>
                        University Information
                    </h3>

                    <!-- University Logo -->
                    <div class="form-group">
                        <label class="form-label">University Logo</label>
                        <div class="logo-upload-container" id="logoUploadContainer" onclick="document.getElementById('universityLogo').click()">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <img id="logoPreview" class="logo-preview" src="#" alt="Logo Preview">
                            <div class="upload-text">
                                <span>Click to upload logo</span><br>
                                <small>PNG, JPG up to 2MB (Recommended: 200x200px)</small>
                            </div>
                            <input type="file" name="logo" id="universityLogo" class="d-none" accept="image/*" onchange="previewLogo(event)">
                        </div>
                    </div>

                    <div class="form-row">
                        <!-- University Name -->
                        <div class="form-group">
                            <label class="form-label">University/College Name <span class="required">*</span></label>
                            <input type="text" name="college_name" id="college_name" value="{{ old('college_name') }}"
                                   class="form-control" placeholder="Enter university name">
                        </div>

                        <!-- Short Name/Abbreviation -->
                        <div class="form-group">
                            <label class="form-label">Short Name / Abbreviation</label>
                            <input type="text" name="short_name" id="short_name" value="{{ old('short_name') }}"
                                   class="form-control" placeholder="e.g., MIT, IIT, UCLA">
                        </div>
                    </div>

                    <!-- University Type -->
                    <div class="form-group">
                        <label class="form-label">University Type <span class="required">*</span></label>
                        <div class="university-type-grid">
                            <div class="university-type-card">
                                <input type="radio" name="university_type" id="type_public" value="public" 
                                       {{ old('university_type') == 'public' ? 'checked' : '' }}>
                                <label for="type_public">
                                    <i class="fas fa-landmark"></i>
                                    <span>Public</span>
                                </label>
                            </div>
                            <div class="university-type-card">
                                <input type="radio" name="university_type" id="type_private" value="private"
                                       {{ old('university_type') == 'private' ? 'checked' : '' }}>
                                <label for="type_private">
                                    <i class="fas fa-building"></i>
                                    <span>Private</span>
                                </label>
                            </div>
                            <div class="university-type-card">
                                <input type="radio" name="university_type" id="type_deemed" value="deemed"
                                       {{ old('university_type') == 'deemed' ? 'checked' : '' }}>
                                <label for="type_deemed">
                                    <i class="fas fa-graduation-cap"></i>
                                    <span>Deemed</span>
                                </label>
                            </div>
                            <div class="university-type-card">
                                <input type="radio" name="university_type" id="type_autonomous" value="autonomous"
                                       {{ old('university_type') == 'autonomous' ? 'checked' : '' }}>
                                <label for="type_autonomous">
                                    <i class="fas fa-school"></i>
                                    <span>Autonomous</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <!-- Website -->
                        <div class="form-group">
                            <label class="form-label">Website URL</label>
                            <input type="text" name="website" id="website" value="{{ old('website') }}"
                                   class="form-control" placeholder="https://www.university.edu">
                        </div>

                        <!-- Established Year -->
                        <div class="form-group">
                            <label class="form-label">Established Year</label>
                            <input type="number" name="established_year" id="established_year" value="{{ old('established_year') }}"
                                   class="form-control" placeholder="e.g., 1990" min="1800" max="{{ date('Y') }}">
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    <!-- Contact Person Information -->
                    <h3 class="section-title">
                        <i class="fas fa-user-tie"></i>
                        Contact Person Details
                    </h3>

                    <div class="form-row">
                        <!-- Contact Person Name -->
                        <div class="form-group">
                            <label class="form-label">Contact Person Name <span class="required">*</span></label>
                            <input type="text" name="contact_person_name" id="contact_person_name" value="{{ old('contact_person_name') }}"
                                   class="form-control" placeholder="Enter contact person name">
                        </div>

                        <!-- Contact Person Designation -->
                        <div class="form-group">
                            <label class="form-label">Designation <span class="required">*</span></label>
                            <input type="text" name="contact_person_designation" id="contact_person_designation" value="{{ old('contact_person_designation') }}"
                                   class="form-control" placeholder="e.g., Director, Dean, Coordinator">
                        </div>
                    </div>

                    <div class="form-row">
                        <!-- Contact Email -->
                        <div class="form-group">
                            <label class="form-label">Contact Email <span class="required">*</span></label>
                            <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email') }}"
                                   class="form-control" placeholder="contact@university.edu">
                        </div>

                        <!-- Contact Phone -->
                        <div class="form-group">
                            <label class="form-label">Contact Phone <span class="required">*</span></label>
                            <input type="tel" name="contact_phone" id="contact_phone" value="{{ old('contact_phone') }}"
                                   class="form-control" placeholder="Enter phone number">
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    <!-- Location Information -->
                    <h3 class="section-title">
                        <i class="fas fa-map-marker-alt"></i>
                        Location Details
                    </h3>

                    <div class="form-row">
                        <!-- Country -->
                        <div class="form-group">
                            <label class="form-label">Country <span class="required">*</span></label>
                            <select name="country" id="country" onchange="changeState(this)" 
                                    class="form-control form-select">
                                <option value="">-- Select Country --</option>
                                @foreach($country as $cntry)
                                    <option value="{{ $cntry['iso2'] }}" 
                                        {{ old('country') == $cntry['iso2'] ? 'selected' : '' }}>
                                        {{ $cntry['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- State -->
                        <div class="form-group">
                            <label class="form-label">State <span class="required">*</span></label>
                            <select name="state" id="state" onchange="changeCity(this)" 
                                    class="form-control form-select">
                                <option value="">-- Select State --</option>
                                @if(isset($states))
                                    @foreach($states as $state)
                                        <option value="{{ $state['iso2'] }}" 
                                            {{ old('state') == $state['iso2'] ? 'selected' : '' }}>
                                            {{ $state['name'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <!-- City -->
                      {{--  <div class="form-group">
                            <label class="form-label">City <span class="required">*</span></label>
                            <select name="city" id="city" class="form-control form-select">
                                <option value="">-- Select City --</option>
                                @if(isset($cities))
                                    @foreach($cities as $city)
                                        <option value="{{ $city['name'] }}" 
                                            {{ old('city') == $city['name'] ? 'selected' : '' }}>
                                            {{ $city['name'] }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div> --}}
                    </div>

                    <!-- Full Address -->
                    <div class="form-group">
                        <label class="form-label">Full Address</label>
                        <textarea name="address" id="address" class="form-control" rows="2" 
                                  placeholder="Enter complete university address">{{ old('address') }}</textarea>
                    </div>

                    <div class="form-row">
                        <!-- Pincode -->
                        <div class="form-group">
                            <label class="form-label">Pincode / ZIP Code</label>
                            <input type="text" name="pincode" id="pincode" value="{{ old('pincode') }}"
                                   class="form-control" placeholder="Enter pincode">
                        </div>

                        <!-- Approximate Student Count -->
                        <div class="form-group">
                            <label class="form-label">Approximate Student Count</label>
                            <select name="student_count" id="student_count" class="form-control form-select">
                                <option value="">-- Select Range --</option>
                                <option value="less_than_1000" {{ old('student_count') == 'less_than_1000' ? 'selected' : '' }}>Less than 1,000</option>
                                <option value="1000_5000" {{ old('student_count') == '1000_5000' ? 'selected' : '' }}>1,000 - 5,000</option>
                                <option value="5000_10000" {{ old('student_count') == '5000_10000' ? 'selected' : '' }}>5,000 - 10,000</option>
                                <option value="10000_25000" {{ old('student_count') == '10000_25000' ? 'selected' : '' }}>10,000 - 25,000</option>
                                <option value="more_than_25000" {{ old('student_count') == 'more_than_25000' ? 'selected' : '' }}>More than 25,000</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-divider"></div>

                    <!-- Additional Information -->
                    <h3 class="section-title">
                        <i class="fas fa-comment-alt"></i>
                        Additional Information
                    </h3>

                    <!-- Message/Notes -->
                    <div class="form-group">
                        <label class="form-label">Message / Additional Notes</label>
                        <textarea name="message" id="message" class="form-control" rows="3" 
                                  placeholder="Any additional information you'd like to share...">{{ old('message') }}</textarea>
                    </div>

                    <!-- Terms Checkbox -->
                    <div class="terms-checkbox">
                        <input type="checkbox" id="termsCheck" name="terms">
                        <label for="termsCheck">
                            I confirm that the information provided is accurate and I am authorized to submit this registration request on behalf of the university. I agree to the 
                            <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i>
                        Submit Registration Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
// ===== Logo Preview =====
function previewLogo(event) {
    const file = event.target.files[0];
    const container = document.getElementById('logoUploadContainer');
    const preview = document.getElementById('logoPreview');

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.add('has-image');
        }
        reader.readAsDataURL(file);
    }
}

// ===== Country → State =====
async function changeState(selectElement) {
    const countryCode = selectElement.value;
    const stateSelect = document.getElementById('state');
    const citySelect = document.getElementById('city');
    
    stateSelect.innerHTML = '<option value="">-- Select State --</option>';
    citySelect.innerHTML = '<option value="">-- Select City --</option>';
    
    if (!countryCode) return;
    
    try {
        const response = await fetch(`{{ url('get-states') }}/${countryCode}`);
        const states = await response.json();
        
        states.forEach(state => {
            const option = document.createElement('option');
            option.value = state.iso2;
            option.textContent = state.name;
            stateSelect.appendChild(option);
        });
    } catch (error) {
        console.error('Error fetching states:', error);
    }
}

// ===== State → City =====
async function changeCity(selectElement) {
    const countryCode = document.getElementById('country').value;
    const stateCode = selectElement.value;
    const citySelect = document.getElementById('city');
    
    citySelect.innerHTML = '<option value="">-- Select City --</option>';
    
    if (!stateCode) return;
    
    try {
        const response = await fetch(`{{ url('get-cities') }}/${countryCode}/${stateCode}`);
        const cities = await response.json();
        
        cities.forEach(city => {
            const option = document.createElement('option');
            option.value = city.name;
            option.textContent = city.name;
            citySelect.appendChild(option);
        });
    } catch (error) {
        console.error('Error fetching cities:', error);
    }
}
</script>

{{-- University form JS validation (same style as therapist form) --}}
<script src="{{ asset('public/assets/js/university_form.js') }}"></script>
@endsection