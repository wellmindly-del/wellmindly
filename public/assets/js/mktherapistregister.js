$(document).ready(function () {
    let emailExists = false;
    let otpSent = false;
    let otpVerified = false;
    let currentStep = 1;
    const totalSteps = 4;

    // ===== EMAIL CHECK =====
    $(document).on('change', '#email', function () {
        const email = $(this).val().trim();
        const feedback = $('#emailFeedback');
        const input = $(this);

        

        feedback.text('').css({ color: '', fontSize: '' });
        input.css({ border: '', color: '' });

        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!regex.test(email)) {
            feedback.text('Please enter a valid email address.').css({ color: 'red', fontSize: 'medium' });
            input.css('border', '2px solid red');
            emailExists = true;
            return;
        }


        $.ajax({
            url: checkEmailRoute,
            type: 'POST',
            data: { email: email, _token: csrfToken },
            success: function (response) {
                if (response.exists) {
                    feedback.text('Email is already registered.').css({ color: 'white', fontSize: '16px' });
                    input.css('border', '4px solid red');
                    emailExists = true;
                    $('#sendOtpBtn').prop('disabled', true);
                } else {
                    emailExists = false;
                    $('#sendOtpBtn').prop('disabled', false);
                }
            },
            error: function () {
                feedback.text('Error checking email. Try again later.').css({ color: 'orange' });
                input.css('border', '2px solid orange');
                emailExists = true;
            },
        });
    });

    // ===== SEND OTP =====
    $('#sendOtpBtn').on('click', function () {
        const email = $('#email').val().trim();
        if (email === '' || emailExists) return;

        const btn = $(this);
        btn.text('Sending...').prop('disabled', true);

        $.ajax({
            url: sendOtpRoute,
            type: 'POST',
            data: { email: email, _token: csrfToken },
            success: function (response) {
                if (response.status === 'success') {
                    $('#otpSection').show();
                    otpSent = true;
                } else {
                    $('#otpFeedback').text('Failed to send OTP.').css('color', 'red');
                }
                btn.text('Resend OTP').prop('disabled', false);
            },
            error: function () {
                $('#otpFeedback').text('Error sending OTP.').css('color', 'orange');
                btn.text('Send OTP').prop('disabled', false);
            },
        });
    });

    // ===== VERIFY OTP =====
    $('#verifyOtpBtn').on('click', function () {
        const email = $('#email').val().trim();
        const otp = $('#otpInput').val().trim();

        if (otp === '') {
            $('#otpFeedback').text('Please enter the OTP.').css('color', 'red');
            return;
        }

        $.ajax({
            url: verifyOtpRoute,
            type: 'POST',
            data: { email: email, otp: otp, _token: csrfToken },
            success: function (response) {
                if (response.status === 'verified') {
                    $('#email_verified').val('1');
                    $('#otpFeedback').text('Email verified successfully!').css({ color: 'green', fontSize: '18px', fontWeight: '600' });
                    otpVerified = true;
                    $('#email').prop('readonly', true).css('background-color', '#e9ecef');
                    $('#otpInput, #verifyOtpBtn, #sendOtpBtn').prop('disabled', true);
                    $('#otpSection').slideUp();
                } else {
                    $('#otpFeedback').text('Invalid OTP. Try again.').css('color', 'red');
                    otpVerified = false;
                }
            },
            error: function () {
                $('#otpFeedback').text('Error verifying OTP.').css('color', 'orange');
            },
        });
    });

    // ===== HELPER FUNCTIONS =====
    function isValidURL(string) {
        try {
            const url = new URL(string);
            return url.protocol === "http:" || url.protocol === "https:";
        } catch (_) {
            return false;
        }
    }

    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    function isValidPhone(phone) {
        const regex = /^[\d\s\-\+\(\)]+$/;
        return regex.test(phone) && phone.replace(/\D/g, '').length >= 10;
    }
    // ===== STEP VALIDATION FUNCTIONS =====
    function validateStep1() {
        let isValid = true;
        const errors = [];

        // Basic Info Fields
        const firstName = $('input[name="first_name"]').val().trim();
        const middleName = $('input[name="middle_name"]').val().trim();
        const lastName = $('input[name="last_name"]').val().trim();
        const gender = $('select[name="gender"]').val();
        const profilePhoto = $('#profilePhotoInput')[0].files[0];
        const dob = $('input[name="dob"]').val();
        const email = $('#email').val().trim();
        const phone = $('input[name="phone_number"]').val().trim();
        const onlineMethod = $('select[name="online_method"]').val();
        const website = $('input[name="websitelink"]').val().trim();
        const country = $('select[name="country"]').val();
        const state = $('select[name="state"]').val();
       // const city = $('select[name="city"]').val();

        // Validate each field
        if (!firstName) {
            errors.push('First Name is required');
            $('input[name="first_name"]').css('border', '2px solid red');
        } else {
            $('input[name="first_name"]').css('border', '');
        }

        // if (!middleName) {
        //     errors.push('Middle Name is required');
        //     $('input[name="middle_name"]').css('border', '2px solid red');
        // } else {
        //     $('input[name="middle_name"]').css('border', '');
        // }

        if (!lastName) {
            errors.push('Last Name is required');
            $('input[name="last_name"]').css('border', '2px solid red');
        } else {
            $('input[name="last_name"]').css('border', '');
        }

        if (!gender) {
            errors.push('Gender is required');
            $('select[name="gender"]').css('border', '2px solid red');
        } else {
            $('select[name="gender"]').css('border', '');
        }

        // Profile Photo Validation
if (!profilePhoto) {
    errors.push('Profile Photo is required');

    $('#profile-upload-container').css({
        border: '2px solid red',
        background: '#fff5f5'
    });

} else {
    $('#profile-upload-container').css({
        border: '',
        background: ''
    });
}

        // if (!dob) {
        //     errors.push('Date of Birth is required');
        //     $('input[name="dob"]').css('border', '2px solid red');
        // } else {
        //     $('input[name="dob"]').css('border', '');
        // }

        if (!dob) {
    errors.push('Date of Birth is required');
    $('input[name="dob"]').css('border', '2px solid red');

} else {

    const today = new Date();
    const birthDate = new Date(dob);

    let age = today.getFullYear() - birthDate.getFullYear();

    const monthDiff = today.getMonth() - birthDate.getMonth();

    // Exact age calculate
    if (
        monthDiff < 0 ||
        (monthDiff === 0 && today.getDate() < birthDate.getDate())
    ) {
        age--;
    }

    if (age < 18) {

        errors.push('Therapist must be at least 18 years old');

        $('input[name="dob"]').css({
            border: '2px solid red'
        });

    } else {

        $('input[name="dob"]').css('border', '');
    }
}

        if (!email) {
            errors.push('Email is required');
            $('#email').css('border', '2px solid red');
        } else if (!isValidEmail(email)) {
            errors.push('Please enter a valid email address');
            $('#email').css('border', '2px solid red');
        } else if (emailExists) {
            errors.push('Email is already registered');
            $('#email').css('border', '2px solid red');
        // } else if (!otpVerified) {
        } else if ($('#email_verified').val() != '1') {
            errors.push('Please verify your email with OTP');
            $('#email').css('border', '2px solid red');
            $('#emailFeedback').text('Please verify your email before proceeding').css('color', 'red');
        } else {
            $('#email').css('border', '');
        }

        if (!phone) {
            errors.push('Phone Number is required');
            $('input[name="phone_number"]').css('border', '2px solid red');
        } else if (!isValidPhone(phone)) {
            errors.push('Please enter a valid phone number');
            $('input[name="phone_number"]').css('border', '2px solid red');
        } else {
            $('input[name="phone_number"]').css('border', '');
        }

        if (!onlineMethod) {
            errors.push('Online Therapy availability is required');
            $('select[name="online_method"]').css('border', '2px solid red');
        } else {
            $('select[name="online_method"]').css('border', '');
        }

        if (!website) {
            errors.push('Website/Portfolio Link is required');
            $('input[name="websitelink"]').css('border', '2px solid red');
        } else if (!isValidURL(website)) {
            errors.push('Please enter a valid URL (must start with http:// or https://)');
            $('input[name="websitelink"]').css('border', '2px solid red');
        } else {
            $('input[name="websitelink"]').css('border', '');
        }

        if (!country) {
            errors.push('Country is required');
            $('select[name="country"]').css('border', '2px solid red');
        } else {
            $('select[name="country"]').css('border', '');
        }

        if (!state) {
            errors.push('State is required');
            $('select[name="state"]').css('border', '2px solid red');
        } else {
            $('select[name="state"]').css('border', '');
        }

        // if (!city) {
        //     errors.push('City is required');
        //     $('select[name="city"]').css('border', '2px solid red');
        // } else {
        //     $('select[name="city"]').css('border', '');
        // }

        if (errors.length > 0) {
            showNotification(errors.join('<br>'), 'error');
            isValid = false;
        }

        return isValid;
    }

    function validateStep2() {
        let isValid = true;
        const errors = [];

        // Professional Details
        const specialization = $('select[name="specialization"]').val();
        const qualification = $('select[name="qualification"]').val();
        const regNo = $('input[name="reg_no"]').val().trim();
        const experience = $('input[name="experience"]').val();
        const languages = $('input[name="language[]"]:checked').length;
        const bio = $('textarea[name="bio"]').val().trim();
        const therapyStyle = $('select[name="therapy_style"]').val();

        if (!specialization) {
            errors.push('Specialization is required');
            $('select[name="specialization"]').css('border', '2px solid red');
        } else {
            $('select[name="specialization"]').css('border', '');
        }

        if (!qualification) {
            errors.push('Qualification is required');
            $('select[name="qualification"]').css('border', '2px solid red');
        } else {
            $('select[name="qualification"]').css('border', '');
        }

        if (!regNo) {
            errors.push('License/Registration Number is required');
            $('input[name="reg_no"]').css('border', '2px solid red');
        } else {
            $('input[name="reg_no"]').css('border', '');
        }

        if (!experience) {
            errors.push('Years of Experience is required');
            $('input[name="experience"]').css('border', '2px solid red');
        } else {
            $('input[name="experience"]').css('border', '');
        }

        if (languages === 0) {
            errors.push('Please select at least one language');
            $('.checkbox-grid').css('border', '2px solid red');
        } else {
            $('.checkbox-grid').css('border', '');
        }

        // if (!bio) {
        //     errors.push('Bio is required');
        //     $('textarea[name="bio"]').css('border', '2px solid red');
        // } else {
        //     $('textarea[name="bio"]').css('border', '');
        // }

        if (!bio) {

    errors.push('Bio is required');

    $('textarea[name="bio"]').css('border', '2px solid red');

} else if (bio.length < 50) {

    errors.push('Bio must be at least 50 characters long');

    $('textarea[name="bio"]').css('border', '2px solid red');

} else {

    $('textarea[name="bio"]').css('border', '');

}



        if (!therapyStyle) {
            errors.push('Therapy Style is required');
            $('select[name="therapy_style"]').css('border', '2px solid red');
        } else {
            $('select[name="therapy_style"]').css('border', '');
        }

        if (errors.length > 0) {
            showNotification(errors.join('<br>'), 'error');
            isValid = false;
        }

        return isValid;
    }

    function validateStep3() {
        let isValid = true;
        const errors = [];

        // Session Details
        const modeSession = $('select[name="mode_session"]').val();
        const sessionDuration = $('select[name="session_duration"]').val();
        const fee = $('input[name="fee"]').val();
        const freeSession = $('select[name="free_session"]').val();
        const linkedin = $('input[name="linkedin"]').val().trim();
        const instagram = $('input[name="instagram"]').val().trim();
        const facebook = $('input[name="facebook"]').val().trim();

        if (!modeSession) {
            errors.push('Mode of Session is required');
            $('select[name="mode_session"]').css('border', '2px solid red');
        } else {
            $('select[name="mode_session"]').css('border', '');
        }

        if (!sessionDuration) {
            errors.push('Session Duration is required');
            $('select[name="session_duration"]').css('border', '2px solid red');
        } else {
            $('select[name="session_duration"]').css('border', '');
        }

        if (!fee) {
            errors.push('Consultation Fee is required');
            $('input[name="fee"]').css('border', '2px solid red');
        } else if (fee <= 0) {
            errors.push('Consultation Fee must be greater than 0');
            $('input[name="fee"]').css('border', '2px solid red');
        } else {
            $('input[name="fee"]').css('border', '');
        }

        if (!freeSession) {
            errors.push('Free First Session option is required');
            $('select[name="free_session"]').css('border', '2px solid red');
        } else {
            $('select[name="free_session"]').css('border', '');
        }

        if (!linkedin) {
            errors.push('LinkedIn URL is required');
            $('input[name="linkedin"]').css('border', '2px solid red');
        } else if (!isValidURL(linkedin)) {
            errors.push('Please enter a valid LinkedIn URL');
            $('input[name="linkedin"]').css('border', '2px solid red');
        } else {
            $('input[name="linkedin"]').css('border', '');
        }

        if (!instagram) {
            errors.push('Instagram URL is required');
            $('input[name="instagram"]').css('border', '2px solid red');
        } else if (!isValidURL(instagram)) {
            errors.push('Please enter a valid Instagram URL');
            $('input[name="instagram"]').css('border', '2px solid red');
        } else {
            $('input[name="instagram"]').css('border', '');
        }

        if (!facebook) {
            errors.push('Facebook URL is required');
            $('input[name="facebook"]').css('border', '2px solid red');
        } else if (!isValidURL(facebook)) {
            errors.push('Please enter a valid Facebook URL');
            $('input[name="facebook"]').css('border', '2px solid red');
        } else {
            $('input[name="facebook"]').css('border', '');
        }

        if (errors.length > 0) {
            showNotification(errors.join('<br>'), 'error');
            isValid = false;
        }

        return isValid;
    }

    function validateStep4() {
        const termsChecked = $('#termsCheck').is(':checked');

        if (!termsChecked) {
            showNotification('Please accept the Terms of Service and Privacy Policy', 'error');
            return false;
        }

        return true;
    }

    // ===== NOTIFICATION HELPER =====
    function showNotification(message, type) {
        // Remove existing notifications
        $('.custom-notification').remove();

        const bgColor = type === 'error' ? '#ef4444' : '#10b981';
        const icon = type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle';

        const notification = $(`
            <div class="custom-notification" style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${bgColor};
                color: white;
                padding: 16px 24px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000;
                max-width: 400px;
                animation: slideIn 0.3s ease;
            ">
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <i class="fas ${icon}" style="font-size: 20px; margin-top: 2px;"></i>
                    <div style="flex: 1;">
                        <div style="font-weight: 600; margin-bottom: 4px;">
                            ${type === 'error' ? 'Validation Error' : 'Success'}
                        </div>
                        <div style="font-size: 14px; line-height: 1.5;">
                            ${message}
                        </div>
                    </div>
                    <button onclick="$(this).closest('.custom-notification').remove()" 
                            style="background: none; border: none; color: white; cursor: pointer; font-size: 20px; padding: 0; line-height: 1;">
                        ×
                    </button>
                </div>
            </div>
        `);

        $('body').append(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.fadeOut(300, function () {
                $(this).remove();
            });
        }, 5000);
    }

    // ===== MULTI-STEP NAVIGATION WITH VALIDATION =====
    function updateProgress() {
        // const progressPercent = ((currentStep - 1) / (totalSteps - 1)) * 100;
        		const stepProgress = {
    1: 6,
    2: 30,
    3: 55,
    4: 82,
   
};
 
const progressPercent = stepProgress[currentStep];
        $('.progress-bar').css('width', progressPercent + '%');

        $('.step').each(function (index) {
            const stepNum = index + 1;
            $(this).removeClass('active completed');

            if (stepNum === currentStep) {
                $(this).addClass('active');
            } else if (stepNum < currentStep) {
                $(this).addClass('completed');
            }
        });




        // Disable validation for hidden steps
        $('.form-section').each(function () {
            const section = $(this);
            const stepNum = parseInt(section.data('step'));

            if (stepNum === currentStep) {
                section.addClass('active');
                // Enable validation for visible step
                section.find('input, select, textarea').each(function () {
                    const $input = $(this);
                    if ($input.data('originally-required')) {
                        $input.prop('required', true);
                    }
                });
            } else {
                section.removeClass('active');
                // Disable validation for hidden steps
                section.find('input[required], select[required], textarea[required]').each(function () {
                    const $input = $(this);
                    if (!$input.data('originally-required')) {
                        $input.data('originally-required', true);
                    }
                    $input.prop('required', false);
                });
            }
        });

        // ===== AUTO LOCK VERIFIED EMAIL =====
if ($('#email_verified').val() == '1') {

    $('#email')
        .prop('readonly', true)
        .css({
            backgroundColor: '#e9ecef',
            cursor: 'not-allowed'
        });

    $('#otpInput').prop('disabled', true);
    $('#verifyOtpBtn').prop('disabled', true);
    $('#sendOtpBtn').prop('disabled', true);

    otpVerified = true;
}

        const prevBtn = $('.btn-prev');
        const nextBtn = $('.btn-next');
        const submitBtn = $('.btn-submit');

        prevBtn.css('display', currentStep === 1 ? 'none' : 'flex');
        nextBtn.css('display', currentStep === totalSteps ? 'none' : 'flex');
        submitBtn.css('display', currentStep === totalSteps ? 'flex' : 'none');

        // Scroll to top of form
        $('html, body').animate({
            scrollTop: $('.registration-section').offset().top - 100
        }, 500);
    }

    window.nextStep = function () {
        let isValid = false;

        // Validate current step
        switch (currentStep) {
            case 1:
                isValid = validateStep1();
                break;
            case 2:
                isValid = validateStep2();
                break;
            case 3:
                isValid = validateStep3();
                break;
            case 4:
                isValid = validateStep4();
                break;
            default:
                isValid = true;
        }

        // Only proceed if validation passes
        if (isValid && currentStep < totalSteps) {
            currentStep++;
            updateProgress();
        }
    };

    window.prevStep = function () {
        if (currentStep > 1) {
            currentStep--;
            updateProgress();
        }
    };

    // ===== STEP CLICK NAVIGATION (Only to completed steps) =====
    $(document).on('click', '.step', function () {
        const stepNum = parseInt($(this).data('step'));

        // Only allow navigation to previous steps or current step
        if (stepNum < currentStep) {
            currentStep = stepNum;
            updateProgress();
        }
    });

    // ===== FORM SUBMIT =====
    $('#therapistForm').on('submit', function (e) {
        e.preventDefault();

        // Validate final step
        if (!validateStep4()) {
            return;
        }

        const form = this;
        const formData = new FormData(form);
        const submitBtn = $(form).find('button[type="submit"]');
        formData.append('ajaxrequest', 1);

        submitBtn.prop('disabled', true).text('Submitting...');

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                Accept: 'application/json',
            },
            body: formData,
        })
            .then(async (res) => {
                let data = await res.json();
                if (res.ok && (data.success || data.status === 'success')) {
                    showNotification('Form submitted successfully! Welcome Therapist! Thank you for your registration.', 'success');
                    submitBtn.prop('disabled', false).text('Submit Application');
                    form.reset();
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showNotification(data.message || 'Error submitting form.', 'error');
                    submitBtn.prop('disabled', false).text('Submit Application');
                }
            })
            .catch(() => {
                showNotification('Error submitting form. Please try again.', 'error');
                submitBtn.prop('disabled', false).text('Submit Application');
            });
    });

    // ===== INITIALIZE =====
    // Disable browser's native validation
    $('#therapistForm').attr('novalidate', 'novalidate');

    // Store original required state and disable validation for hidden steps
    $('.form-section').each(function () {
        const section = $(this);
        const stepNum = parseInt(section.data('step'));

        section.find('input[required], select[required], textarea[required]').each(function () {
            $(this).data('originally-required', true);

            // Disable required for non-active steps on load
            if (stepNum !== currentStep) {
                $(this).prop('required', false);
            }
        });
    });

    updateProgress();

    // ===== FILE UPLOAD PREVIEWS =====
    $('#profilePhotoInput').on('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            if (!file.type.match('image.*')) {
                showNotification('Please select an image file (JPG, PNG, GIF)', 'error');
                $(this).val('');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                showNotification('File size should be less than 2MB', 'error');
                $(this).val('');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                const uploadContainer = $('#profilePhotoInput').closest('.file-upload-container');

                // Remove existing preview if any
                uploadContainer.find('.photo-preview-wrapper').remove();

                // Create preview
                const previewWrapper = $(`
                    <div class="photo-preview-wrapper" style="
                        position: relative;
                        width: 120px;
                        height: 120px;
                        margin: 10px auto;
                        border-radius: 50%;
                        overflow: hidden;
                        border: 3px solid #2563eb;
                        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
                    ">
                        <img src="${e.target.result}" class="photo-preview" style="
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                        " />
                        <button type="button" class="remove-photo-btn" style="
                            position: absolute;
                            top: 5px;
                            right: 5px;
                            background: #ef4444;
                            color: white;
                            border: none;
                            border-radius: 50%;
                            width: 28px;
                            height: 28px;
                            cursor: pointer;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 16px;
                            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                            transition: background 0.2s;
                        ">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `);

                // Add click handler for remove button
                previewWrapper.find('.remove-photo-btn').on('click', function (e) {
                    e.stopPropagation();
                    $('#profilePhotoInput').val('');
                    previewWrapper.remove();
                    uploadContainer.find('.upload-text').html(`
                        Click to upload photo<br>
                        <small>JPG, PNG up to 2MB</small>
                    `);
                });

                // Update upload text
                const uploadText = uploadContainer.find('.upload-text');
                uploadText.html(`
                    <div style="color: #10b981; font-weight: 500;">Photo Selected</div>
                    <small>Click to change photo</small>
                `);

                // Insert preview after upload icon
                uploadContainer.find('.upload-icon').after(previewWrapper);
            };
            reader.readAsDataURL(file);
        }
    });

    $('#certificatesInput').on('change', function (e) {
        const files = Array.from(e.target.files);
        const certificatesContainer = $(this).closest('.file-upload-container');

        // Remove existing previews
        certificatesContainer.find('.file-preview').remove();
        certificatesContainer.find('.certificates-preview-container').remove();

        if (files.length === 0) {
            const uploadText = certificatesContainer.find('.upload-text');
            uploadText.html(`
                Click to upload documents<br>
                <small>PDF, JPG, PNG up to 5MB each</small>
            `);
            return;
        }

        const validFiles = [];
        const invalidFiles = [];

        files.forEach(file => {
            const validTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                invalidFiles.push(file.name);
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                invalidFiles.push(`${file.name} (too large)`);
                return;
            }

            validFiles.push(file);
        });

        if (invalidFiles.length > 0) {
            showNotification(`Invalid files: ${invalidFiles.join(', ')}`, 'error');
        }

        if (validFiles.length === 0) return;

        // Create container for previews
        const previewsContainer = $('<div class="certificates-preview-container" style="margin-top: 15px; display: flex; flex-direction: column; gap: 8px;"></div>');

        validFiles.forEach((file, index) => {
            const previewContainer = $('<div>', {
                class: 'file-preview',
                css: {
                    display: 'flex',
                    alignItems: 'center',
                    gap: '12px',
                    padding: '10px 12px',
                    background: 'white',
                    borderRadius: '8px',
                    border: '1px solid #e2e8f0',
                    animation: 'fadeIn 0.3s ease',
                    transition: 'all 0.2s'
                }
            });

            // Create thumbnail or icon
            if (file.type.match('image.*')) {
                // For images, show thumbnail
                const reader = new FileReader();
                reader.onload = function (e) {
                    const thumbnail = $('<img>', {
                        src: e.target.result,
                        css: {
                            width: '50px',
                            height: '50px',
                            objectFit: 'cover',
                            borderRadius: '6px',
                            border: '2px solid #e2e8f0',
                            boxShadow: '0 2px 4px rgba(0,0,0,0.1)'
                        }
                    });
                    previewContainer.prepend(thumbnail);
                };
                reader.readAsDataURL(file);
            } else {
                // For PDFs, show icon
                const icon = $('<div style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; background: #fee2e2; border-radius: 6px;"><i class="fas fa-file-pdf" style="font-size: 24px; color: #ef4444;"></i></div>');
                previewContainer.append(icon);
            }

            // File info
            const fileInfo = $('<div>').css({ flex: '1', minWidth: '0' });
            const fileName = $('<div>').css({
                fontWeight: '500',
                color: '#1e293b',
                fontSize: '0.95rem',
                marginBottom: '3px',
                overflow: 'hidden',
                textOverflow: 'ellipsis',
                whiteSpace: 'nowrap'
            }).text(file.name);

            const fileSize = $('<div>').css({
                fontSize: '0.85rem',
                color: '#64748b'
            }).text(formatFileSize(file.size));

            fileInfo.append(fileName, fileSize);
            previewContainer.append(fileInfo);

            // Remove button
            const removeBtn = $('<button>', {
                type: 'button',
                class: 'remove-file-btn',
                html: '<i class="fas fa-times"></i>',
                css: {
                    background: '#fee2e2',
                    border: 'none',
                    color: '#ef4444',
                    cursor: 'pointer',
                    padding: '8px 10px',
                    borderRadius: '6px',
                    transition: 'all 0.2s',
                    fontSize: '14px'
                }
            }).on('click', function (e) {
                e.stopPropagation();

                // Remove from preview
                previewContainer.fadeOut(200, function () {
                    $(this).remove();

                    // Check if any previews left
                    if ($('.file-preview').length === 0) {
                        $('.certificates-preview-container').remove();
                        const uploadText = certificatesContainer.find('.upload-text');
                        uploadText.html(`
                            Click to upload documents<br>
                            <small>PDF, JPG, PNG up to 5MB each</small>
                        `);
                    } else {
                        updateCertificatesCount();
                    }
                });

                // Remove from file input
                const dt = new DataTransfer();
                const currentFiles = Array.from($('#certificatesInput')[0].files);
                currentFiles.splice(index, 1);
                currentFiles.forEach(f => dt.items.add(f));
                $('#certificatesInput')[0].files = dt.files;
            }).hover(
                function () { $(this).css({ 'background': '#ef4444', 'color': 'white' }); },
                function () { $(this).css({ 'background': '#fee2e2', 'color': '#ef4444' }); }
            );

            previewContainer.append(removeBtn);
            previewsContainer.append(previewContainer);
        });

        certificatesContainer.append(previewsContainer);

        // Update upload text
        const uploadText = certificatesContainer.find('.upload-text');
        const fileCount = validFiles.length;
        uploadText.html(`
            <div style="color: #10b981; font-weight: 500;">
                ${fileCount} file${fileCount !== 1 ? 's' : ''} selected
            </div>
            <small>Click to add more files</small>
        `);
    });

    function updateCertificatesCount() {
        const certificatesContainer = $('#certificatesInput').closest('.file-upload-container');
        const uploadText = certificatesContainer.find('.upload-text');
        const fileCount = $('#certificatesInput')[0].files.length;

        uploadText.html(`
            <div style="color: #10b981; font-weight: 500;">
                ${fileCount} file${fileCount !== 1 ? 's' : ''} selected
            </div>
            <small>Click to add more files</small>
        `);
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    }
});

// ===== LIVE BIO CHARACTER COUNT =====
$(document).on('input', 'textarea[name="bio"]', function () {

    const bio = $(this).val().trim();
    const count = bio.length;

    $('#bioCount').text(count + ' / 50 characters');

    if (count > 0 && count < 50) {

        $('#bioCount').css({
            color: 'red',
            fontWeight: '600'
        });

    } else {

        $('#bioCount').css({
            color: '#666',
            fontWeight: ''
        });
    }
});
// Ad MV
// ===== REAL-TIME ERROR REMOVE (IMPORTANT) =====
$(document).on('input change', 'input, select, textarea', function () {
    $(this).css('border', '');

    // Special case: checkbox group (languages)
    if ($(this).attr('name') === 'language[]') {
        $('.checkbox-grid').css('border', '');
    }

    // Profile photo border remove
if ($(this).attr('id') === 'profilePhotoInput') {
    $('#profile-upload-container').css({
        border: '',
        background: ''
    });
}

// ===== BIO REAL-TIME VALIDATION =====
if ($(this).attr('name') === 'bio') {

    const bio = $(this).val().trim();

    $('#bioError').remove();

    if (bio.length > 0 && bio.length < 50) {

        $(this).css('border', '2px solid red');

        $(this).after(`
            <small id="bioError" style="color:red; display:block; margin-top:6px;">
                Bio must be at least 50 characters long.
            </small>
        `);

    } else {

        $(this).css('border', '');

        $('#bioError').remove();
    }
}

    // ===== DOB REAL-TIME VALIDATION =====
    if ($(this).attr('name') === 'dob') {

        const dob = $(this).val();

        if (dob) {

            const birthDate = new Date(dob);
            const today = new Date();

            let age = today.getFullYear() - birthDate.getFullYear();

            const monthDiff = today.getMonth() - birthDate.getMonth();

            if (
                monthDiff < 0 ||
                (monthDiff === 0 && today.getDate() < birthDate.getDate())
            ) {
                age--;
            }

            if (age < 18) {

                $(this).css('border', '2px solid red');

                $('#dobError').remove();

                $(this).after(`
                    <small id="dobError" style="color:red; display:block; margin-top:6px;">
                        You must be at least 18 years old.
                    </small>
                `);

            } else {

                $(this).css('border', '');

                $('#dobError').remove();
            }

        } else {
            $('#dobError').remove();
        }
    }

    // Email feedback clear
    if ($(this).attr('id') === 'email') {
        $('#emailFeedback').text('');
    }

    // OTP feedback clear
    if ($(this).attr('id') === 'otpInput') {
        $('#otpFeedback').text('');
    }
});