
@extends('template.layout')

@section('title') Therapist Registration - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}  @endsection
@section('metadata')
<style>
    /* Base styles (desktop-first, adapt downwards) */
    .nav-link {
        color: white !important;
    }

    .navbar.scrolled {
        background-color: #03222D !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
    }

    @media (max-width: 480px) {
        .navbar-collapse {
            background: #063446;
            padding-bottom: 20px;
        }
    }
	.contact-form-container {

 max-width:unset;
	}
	.form-section-title
	{
		color:white;
		font-weight: bold;
    font-size: 22px;
	}
	.contact-us-section {
		  padding: 0px;
    padding-bottom: 50px;
	}
</style>

@endsection

@section('main')

<section class="space-section"></section>

<section class="contact-us-section">
    <div class="container">
        <div class="contact-form-container">
            <h2>Therapist Registration Form</h2>

<form id="therapistForm" action="" method="POST" enctype="multipart/form-data">
    @csrf

    {{-- BASIC INFORMATION --}}
    <div class="form-section-title">Basic Information</div>
    <input type="hidden" name="ajaxrequest" value="1">
    <div class="row">
        <div class="mb-3 col-sm-4">
            <label class="form-label">First Name <span style="color:red">*</span></label>
            <input type="text" name="first_name" class="form-control" placeholder="Enter your first name" required>
        </div>
        <div class="mb-3 col-sm-4">
            <label class="form-label">Middle Name<span style="color:red">*</span></label>
            <input type="text" name="middle_name" class="form-control" placeholder="Enter your middle name " required>
        </div>
        <div class="mb-3 col-sm-4">
            <label class="form-label">Last Name <span style="color:red">*</span></label>
            <input type="text" name="last_name" class="form-control" placeholder="Enter your last name" required>
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-sm-4">
            <label class="form-label">Profile Photo</label>
            <input type="file" name="profile_photo" class="form-control">
        </div>
        <div class="mb-3 col-sm-4">
            <label class="form-label">Gender <span style="color:red">*</span></label>
            <select name="gender" class="form-control" required>
                <option value="">-- Select Gender --</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
                <option value="prefer_not_to_say">Prefer not to say</option>
            </select>
        </div> 

        <div class="mb-3 col-sm-4">
            <label class="form-label">Date of Birth <span style="color:red">*</span></label>
            <input type="date" name="dob" class="form-control" required>
        </div>
    </div>

    {{-- CONTACT INFORMATION --}}
    <div class="form-section-title">Contact Information</div>

    <div class="row">
        <div class="mb-3 col-sm-6">
            <label class="form-label">Email Address <span style="color:red">*</span></label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email address" required>
        </div>
        <div class="mb-3 col-sm-6">
            <label class="form-label">Phone Number <span style="color:red">*</span></label>
            <input type="tel" name="phone_number" class="form-control" placeholder="Enter your phone or WhatsApp number" required>
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-sm-6">
            <label class="form-label">Available for Online Therapy? <span style="color:red">*</span></label>
            <select name="online_method" class="form-control" required>
                <option value="">-- Select Option --</option>
                <option value="Yes">Yes</option>
                <option value="No">No</option>
            </select>
        </div>
        <div class="mb-3 col-sm-6">
            <label class="form-label">Website / Portfolio Link<span style="color:red">*</span></label>
            <input type="url" name="websitelink" class="form-control" placeholder="https://yourwebsite.com" required>
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-sm-4">
            <label class="form-label">Country <span style="color:red">*</span></label>
            <select name="country" id="country" onchange="changeState(this)" class="form-control" required>
                <option value="">-- Select Country --</option>
                @foreach($country as $cntry)
                    <option value="{{ $cntry['iso2'] }}" 
                        {{ old('country', $thdetails->country ?? '') == $cntry['iso2'] ? 'selected' : '' }}>
                        {{ $cntry['name'] }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3 col-sm-4">
            <label class="form-label">State <span style="color:red">*</span></label>
            <select name="state" id="state" onchange="changeCity(this)" class="form-control" required>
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
        <div class="mb-3 col-sm-4">
            <label class="form-label">City <span style="color:red">*</span></label>
            <select name="city" id="city" class="form-control" required>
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
    </div>

    {{-- PROFESSIONAL DETAILS --}}
    <div class="form-section-title">Professional Details</div>

    <div class="row">
        <div class="mb-3 col-sm-4">
            <label class="form-label">Specialization / Expertise <span style="color:red">*</span></label>
            <select name="specialization" class="form-control" required>
                <option value="">-- Select Specialization --</option>
                @foreach(['Depression', 'Anxiety', 'Marriage Counseling', 'Trauma', 'Child Therapy'] as $specialization)
                    <option value="{{ $specialization }}" 
                        {{ old('specialization', $thdetails->specialization ?? '') == $specialization ? 'selected' : '' }}>
                        {{ $specialization }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 col-sm-4">
            <label class="form-label">Degrees & Qualifications <span style="color:red">*</span></label>
            <select name="qualification" class="form-control" required>
                <option value="">-- Select Qualification --</option>
                @foreach(['MA Psychology', 'PhD'] as $qualification)
                    <option value="{{ $qualification }}" 
                        {{ old('qualification', $thdetails->qualification ?? '') == $qualification ? 'selected' : '' }}>
                        {{ $qualification }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 col-sm-4">
            <label class="form-label">License / Registration Number<span style="color:red">*</span></label>
            <input type="text" name="reg_no" class="form-control" placeholder="Enter License/Registration Number" required>
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-sm-6">
            <label class="form-label">Years of Experience<span style="color:red">*</span></label>
            <input type="number" name="experience" class="form-control" placeholder="Enter Years of Experience" required>
        </div>
@php


    $languages = ['English', 'Hindi', 'Regional'];
@endphp
        <div class="mt-4 col-sm-6">
            <label class="form-label">Languages Spoken<span style="color:red">*</span></label>
            <div class="d-flex align-items-center flex-wrap">
                @foreach($languages as $language)
                    <div class="form-check me-3">
                        <input class="form-check-input" type="checkbox" name="language[]" value="{{ $language }}" id="lang_{{ $loop->index }}" required>
                        <label class="form-check-label" for="lang_{{ $loop->index }}" style="color: white;">{{ $language }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- SESSION DETAILS --}}
    <div class="form-section-title">Session Details</div>

    <div class="row">
        <div class="mb-3 col-sm-6">
            <label class="form-label">Mode of Session <span style="color:red">*</span></label>
            <select name="mode_session" class="form-control" required>
                <option value="">-- Select Mode --</option>
                @foreach(['Online', 'In-Person', 'Both'] as $session_mode)
                    <option value="{{ $session_mode }}" 
                        {{ old('session_mode', $thdetails->session_mode ?? '') == $session_mode ? 'selected' : '' }}>
                        {{ $session_mode }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 col-sm-6">
            <label class="form-label">Session Duration <span style="color:red">*</span></label>
            <select name="session_duration" class="form-control" required>
                <option value="">-- Select Duration --</option>
                @foreach(['30 Minute', '45 Minute', '60 Minute'] as $session_duration)
                    <option value="{{ $session_duration }}" 
                        {{ old('session_duration', $thdetails->session_duration ?? '') == $session_duration ? 'selected' : '' }}>
                        {{ $session_duration }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-sm-6">
            <label class="form-label">Availability Schedule<span style="color:red">*</span></label>
            <input type="text" name="availability" class="form-control" placeholder="e.g., Mon-Fri, 10am-5pm" required>
        </div>

        <div class="mb-3 col-sm-6">
            <label class="form-label">Consultation Fee (per session/hour)<span style="color:red">*</span></label>
            <input type="number" name="fee" class="form-control" placeholder="Enter Fee" required>
        </div>
    </div>

    <div class="row">
        <div class="mb-3 col-sm-6">
            <label class="form-label">Free First Session? <span style="color:red">*</span><span style="color:red">*</span></label>
            <select name="free_session" class="form-control" required>
                <option value="">-- Select Option --</option>
                <option value="yes">Yes</option>
                <option value="no">No</option>
            </select>
        </div>
    </div>

    {{-- ADDITIONAL INFORMATION --}}
    <div class="form-section-title">Additional Information</div>
    <div class="row">
        <div class="mb-3 col-sm-6">
            <label class="form-label">Short Bio / About Me<span style="color:red">*</span></label>
            <textarea name="bio" class="form-control" rows="3" placeholder="Write a short bio..." required></textarea>
        </div>
      <div class="mb-3 col-sm-6">
            <label class="form-label">Achievements / Awards<span style="color:red">*</span></label>
            <textarea name="achievements" class="form-control" rows="3" placeholder="List your achievements..." required></textarea>
        </div>
 
    </div>

    <div class="row">
        
       <div class="mb-3 col-sm-6">
            <label class="form-label">Approach / Therapy Style <span style="color:red">*</span></label>
            <select name="therapy_style" class="form-control" required>
                <option value="">-- Select Therapy Style --</option>
                @foreach(['Cognitive Behavioral Therapy (CBT)', 'Dialectical Behavioral Therapy (DBT)', 'Psychoanalysis', 'Gestalt Therapy', 'Humanistic'] as $therapy_style)
                    <option value="{{ $therapy_style }}" 
                        {{ old('therapy_style', $thdetails->therapy_style ?? '') == $therapy_style ? 'selected' : '' }}>
                        {{ $therapy_style }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3 col-sm-6">
            <label class="form-label">Upload Certificates / Documents (PDF/JPG)</label>
            <input type="file" name="certificates" class="form-control" accept=".pdf,.jpg,.jpeg,.png" multiple>
        </div>
    </div>

    <hr>
    <h5 style="color:white;">Social Media Links</h5>
    <div class="row">
        <div class="mb-3 col-sm-4">
            <label class="form-label">LinkedIn <span style="color:red">*</span></label>
            <input type="url" name="linkedin" class="form-control" placeholder="https://linkedin.com/in/username" required>
        </div>
        <div class="mb-3 col-sm-4">
            <label class="form-label">Instagram<span style="color:red">*</span></label>
            <input type="url" name="instagram" class="form-control" placeholder="https://instagram.com/username" required>
        </div>
        <div class="mb-3 col-sm-4">
            <label class="form-label">Facebook<span style="color:red">*</span></label>
            <input type="url" name="facebook" class="form-control" placeholder="https://facebook.com/username" required>
        </div>
    </div>

    <button type="submit" class="submit-btn">Submit</button>
</form>
 
<script>
document.getElementById('therapistForm').addEventListener('submit', function (e) {
    e.preventDefault();

    let form = this;
    let formData = new FormData(form);
    let submitBtn = form.querySelector('button[type="submit"]');
    // submitBtn.disabled = true;
    // submitBtn.innerText = 'Submitting...';

    // Basic JS validation
    let requiredFields = form.querySelectorAll('[required]');
    let valid = true;
    requiredFields.forEach(field => {
        if (!field.value) {
            field.style.borderColor = 'red';
            valid = false;
        } else {
            field.style.borderColor = '';
        }
    });

    if (!valid) {
        alert('Please fill all required fields.');
        submitBtn.disabled = false;
        submitBtn.innerText = 'Submit';
        return false;
    }

    // 🔹 Submit via AJAX
    fetch("{{ route('register.threpist') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(async res => {
        // 🔹 Check for 419 (CSRF expired)
        if (res.status === 419) {
            console.warn('CSRF token expired, refreshing...');
            await refreshCSRF(); // 👈 refresh token and retry
            return submitFormAgain(form); // 👈 retry the form
        }

        let data;
        try {
            data = await res.json();
        } catch (error) {
            throw new Error('Invalid JSON response');
        }

        if (res.ok && data.success) {
            alert('Form submitted successfully!');
            form.reset();
            setTimeout(() => { location.reload(); }, 1000);
        } else {
            alert(data.message || 'Error submitting form.');
            submitBtn.disabled = false;
            submitBtn.innerText = 'Submit';
        }
    })
    .catch(err => {
        console.error('Submission error:', err);
        alert('Error submitting form.');
    });
});

function submitFormAgain(form) {
    const event = new Event('submit', { bubbles: true, cancelable: true });
    form.dispatchEvent(event);
}
</script>



			
			
        </div>
    </div>
</section>

@endsection
<script>
function changeState(countrySelect) {
    if (!countrySelect.value) return;

    var formData = new FormData();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                    || document.querySelector('input[name="_token"]')?.value;
    if(csrfToken) formData.append('_token', csrfToken);

    formData.append('type', 'state');
    formData.append('iso', countrySelect.value);

    fetch("{{ route('getajaxdataregistration') }}", {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success && data.data.states){
            let stateSelect = document.getElementById("state");
            stateSelect.innerHTML = '<option value="">-- Select State --</option>';
            data.data.states.forEach(state => {
                let option = document.createElement("option");
                option.value = state.iso2;
                option.textContent = state.name;
                stateSelect.appendChild(option);
            });
            // Clear city dropdown
            document.getElementById("city").innerHTML = '<option value="">-- Select City --</option>';
        }
    })
    .catch(err => console.error(err));
}

function changeCity(stateSelect) {
    if (!stateSelect.value) return;

    var formData = new FormData();
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                    || document.querySelector('input[name="_token"]')?.value;
    if(csrfToken) formData.append('_token', csrfToken);

    formData.append('type', 'city');
    formData.append('iso', stateSelect.value);

    fetch("{{ route('getajaxdataregistration') }}", {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if(data.success && data.data.cities){
            let citySelect = document.getElementById("city");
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
