$(document).ready(function () {

    // =============================================
    //  STATE VARIABLES
    // =============================================
    let emailExists  = false;
    let otpVerified  = false;
    let otpSent      = false;
    let currentStep  = 1;
    const totalSteps = 4;

    // =============================================
    //  BORDER HELPERS
    // =============================================
    function borderError(selector) {
        $(selector).each(function () {
            this.style.setProperty('border', '2px solid #ef4444', 'important');
        });
    }

    function borderSuccess(selector) {
        $(selector).each(function () {
            this.style.setProperty('border', '2px solid #10b981', 'important');
        });
    }

    function borderReset(selector) {
        $(selector).each(function () {
            this.style.removeProperty('border');
        });
    }

    // =============================================
    //  SHOW NOTIFICATION
    // =============================================
    function showNotification(message, type) {
        type = type || 'info';
        $('.custom-notification').remove();

        var bgColor = { success: '#10b981', error: '#ef4444', info: '#3b82f6' }[type] || '#3b82f6';
        var icon    = { success: 'fa-check-circle', error: 'fa-exclamation-circle', info: 'fa-info-circle' }[type];
        var title   = { success: 'Success', error: 'Validation Error', info: 'Info' }[type];

        var notification = $(`
            <div class="custom-notification" style="
                position:fixed;top:20px;right:20px;
                background:${bgColor};color:white;
                padding:16px 24px;border-radius:8px;
                box-shadow:0 4px 12px rgba(0,0,0,.15);
                z-index:10000;max-width:420px;
                animation:slideIn .3s ease;
            ">
                <div style="display:flex;align-items:flex-start;gap:12px;">
                    <i class="fas ${icon}" style="font-size:20px;margin-top:2px;"></i>
                    <div style="flex:1;">
                        <div style="font-weight:600;margin-bottom:4px;">${title}</div>
                        <div style="font-size:14px;line-height:1.5;">${message}</div>
                    </div>
                    <button onclick="$(this).closest('.custom-notification').remove()"
                        style="background:none;border:none;color:white;cursor:pointer;font-size:20px;line-height:1;">×</button>
                </div>
            </div>
        `);

        $('body').append(notification);
        setTimeout(function () {
            notification.fadeOut(300, function () { $(this).remove(); });
        }, 5000);
    }

    // =============================================
    //  VALIDATORS
    // =============================================
    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function isValidPhone(phone) {
        return /^[\d\s\-\+\(\)]+$/.test(phone) && phone.replace(/\D/g, '').length >= 10;
    }

    // =============================================
    //  NAME to USERNAME AUTO-FILL
    // =============================================
    $(document).on('input', '#full_name', function () {
        $('#username').val($(this).val().trim().toLowerCase().replace(/\s+/g, '_'));
    });

    // =============================================
    //  EMAIL: REAL-TIME AVAILABILITY CHECK
    // =============================================
    $(document).on('keyup', '#email', function () {
        // if (otpVerified) return;

        if (
            otpVerified ||
            $('#email_verified_status').val() === '1'
        ) {
            borderSuccess('#email');
            return;
        }

        var email    = $(this).val().trim();
        var feedback = $('#emailFeedback');
        var self     = this;

        feedback.text('').css('color', '');
        borderReset(self);
        $('#sendOtpBtn').prop('disabled', true);
        emailExists = true;

        if (!email) return;

        // ✅ CHECK UNIVERSITY SUFFIX FIRST
        var isStudent = $('#is_student').is(':checked');
        if (isStudent) {
            var selectedUni = $('#university_id').val();
            var selectedOption = $('#university_id').find('option:selected');
            var suffix = selectedOption.data('suffix');
            
            if (suffix && selectedUni !== '-1') {
                // Email must end with university suffix
                if (!email.endsWith(suffix)) {
                    feedback.text('❌ Email must end with ' + suffix).css('color', '#ef4444');
                    borderError(self);
                    return;
                }
            }
        }

        if (!isValidEmail(email)) {
            feedback.text('Please enter a valid email address.').css('color', 'red');
            borderError(self);
            return;
        }

        feedback.text('Checking availability...').css('color', '#3b82f6');

        $.ajax({
            url: checkEmailRoute,
            type: 'POST',
            data: { email: email, _token: csrfToken },
            success: function (res) {
                if (res.exists) {
                    feedback.text('Email is already registered.').css('color', 'red');
                    borderError(self);
                    emailExists = true;
                    $('#sendOtpBtn').prop('disabled', true);
                } else {
                    feedback.text('✅ Email is available.').css('color', 'green');
                    borderSuccess(self);
                    emailExists = false;
                    $('#sendOtpBtn').prop('disabled', false);
                }
            },
            error: function () {
                feedback.text('Error checking email. Try again.').css('color', 'orange');
                self.style.setProperty('border', '2px solid orange', 'important');
                emailExists = true;
                $('#sendOtpBtn').prop('disabled', true);
            }
        });
    });

    // =============================================
//  AGE VALIDATION (18+)
// =============================================
function is18Plus(dob) {

    if (!dob) return false;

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

    return age >= 18;
}

    // =============================================
    //  SEND OTP
    // =============================================
    $('#sendOtpBtn').on('click', function () {
        var email = $('#email').val().trim();
        if (!email || emailExists) return;

        var btn = $(this);
        btn.text('Sending...').prop('disabled', true);

        $.ajax({
            url: sendOtpRoute,
            type: 'POST',
            data: { email: email, _token: csrfToken },
            success: function (res) {
                if (res.status === 'success') {
                    $('#otpSection').show();
                    $('#otpFeedback').text('OTP sent successfully!').css('color', 'green');
                    otpSent = true;
                    btn.text('Resend OTP').prop('disabled', false);
                } else {
                    $('#otpFeedback').text('Failed to send OTP.').css('color', 'red');
                    btn.text('Send OTP').prop('disabled', false);
                }
            },
            error: function () {
                $('#otpFeedback').text('Error sending OTP. Try again.').css('color', 'orange');
                btn.text('Send OTP').prop('disabled', false);
            }
        });
    });

    // =============================================
    //  VERIFY OTP
    // =============================================
    $('#verifyOtpBtn').on('click', function () {
        var email = $('#email').val().trim();
        var otp   = $('#otpInput').val().trim();

        if (!otp) {
            $('#otpFeedback').text('Please enter the OTP.').css('color', 'red');
            return;
        }

        var btn = $(this);
        btn.text('Verifying...').prop('disabled', true);

        $.ajax({
            url: verifyOtpRoute,
            type: 'POST',
            data: { email: email, otp: otp, _token: csrfToken },
            success: function (res) {
                if (res.status === 'verified') {
                    showNotification('Email verified successfully!', 'success');
                    $('#otpFeedback').text('');

                    otpVerified = true;
                    $('#email_verified_status').val('1');
                    $('#email').prop('readonly', true).css('background-color', '#f0f9ff');
                    borderSuccess('#email');

                    $('#otpInput, #verifyOtpBtn').prop('disabled', true);
                    $('#sendOtpBtn').prop('disabled', true).text('Verified').css('background', '#10b981');

                    $('#otpSection').slideUp();

                } else {
                    $('#otpFeedback').text('Invalid OTP. Try again.').css('color', 'red');
                    otpVerified = false;
                    btn.text('Verify OTP').prop('disabled', false);
                }
            },
            error: function () {
                $('#otpFeedback').text('Verification failed. Try again.').css('color', 'orange');
                btn.text('Verify OTP').prop('disabled', false);
            }
        });
    });

    // =============================================
    //  PROFILE PHOTO PREVIEW
    // =============================================
    window.previewPhoto = function (e) {
        var file = e.target.files[0];
        if (!file) return;

        if (!file.type.match('image.*')) {
            showNotification('Please select an image file (JPG, PNG, GIF)', 'error');
            e.target.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            showNotification('File size should be less than 2MB', 'error');
            e.target.value = '';
            return;
        }

        var reader = new FileReader();
        reader.onload = function (ev) {
            var img = $('#photoPreview');
            if (img.length) {
                img.attr('src', ev.target.result).show();
            }
            $('#uploadText').text('Photo Selected');
        };
        reader.readAsDataURL(file);
    };

    // =============================================
    //  UNIVERSITY EMAIL SUFFIX MAPPING
    // =============================================
    var universitySuffixes = {};
    
    // Extract suffixes from data attributes in the select options
    function initializeUniversitySuffixes() {
        $('#university_id option').each(function () {
            var value = $(this).val();
            var suffix = $(this).data('suffix');
            if (value && suffix) {
                universitySuffixes[value] = suffix;
            }
        });
    }

    // =============================================
    //  STUDENT / UNIVERSITY TOGGLE
    // =============================================
    function toggleUniversity() {
        var isStudent  = $('#is_student').is(':checked');
        var uniGroup   = $('#university_group');
        var uniSelect  = $('#university_id');
        var emailInput = $('#email');
        var feedback   = $('#emailFeedback');

        if (isStudent) {
            uniGroup.show();
            uniSelect.prop('required', true);
            if (!uniSelect.val()) {
                emailInput.prop('disabled', true).val('');
                feedback.text('Please select your university first.').css('color', 'orange');
                borderError('#email');
            } else {
                emailInput.prop('disabled', false);
                feedback.text('').css('color', '');
                borderReset('#email');
            }
        } else {
            uniGroup.hide();
            uniSelect.val('').prop('required', false);
            emailInput.prop('disabled', false);
            feedback.text('').css('color', '');
            borderReset('#email');
        }
    }

    $(document).on('change', '#is_student', toggleUniversity);

    $(document).on('change', '#university_id', function () {
        var selectedValue = $(this).val();
        var selectedOption = $(this).find('option:selected');
        var emailInput = $('#email');
        var feedback = $('#emailFeedback');
        var suffixInfo = $('#universityEmailSuffixInfo');
        
        if (selectedValue && selectedValue !== '-1') {
            emailInput.prop('disabled', false);
            feedback.text('').css('color', '');
            borderReset('#email');
            
            // Get suffix from data attribute
            var suffix = selectedOption.data('suffix');
            universitySuffixes[selectedValue] = suffix;
            
            if (suffix) {
                suffixInfo.text('📧 Email must end with: ' + suffix).css('color', '#2563eb');
                var currentEmail = emailInput.val().trim();
                
                // Re-validate email if it already has a value
                if (currentEmail) {
                    if (!currentEmail.endsWith(suffix)) {
                        feedback.text('❌ Email must end with ' + suffix).css('color', '#ef4444');
                        borderError('#email');
                        $('#sendOtpBtn').prop('disabled', true);
                    } else {
                        // Trigger email availability check
                        emailInput.trigger('keyup');
                    }
                }
            } else {
                suffixInfo.text('');
                feedback.text('').css('color', '');
                borderReset('#email');
            }
        } else if (selectedValue === '-1') {
            emailInput.prop('disabled', false);
            feedback.text('').css('color', '');
            borderReset('#email');
            suffixInfo.text('');
            $('#sendOtpBtn').prop('disabled', true);
        } else {
            suffixInfo.text('');
            feedback.text('').css('color', '');
            borderReset('#email');
            $('#sendOtpBtn').prop('disabled', true);
        }
    });

    initializeUniversitySuffixes();
    toggleUniversity();

    // =============================================
    //  REAL-TIME BORDER RESET — fires as user types/selects
    // =============================================
    $(document).on('input', 'input:not([type="checkbox"]):not([type="radio"]), textarea', function () {
        borderReset(this);

        if ($(this).attr('id') === 'email') {
            $('#emailFeedback').text('');
        }
        if ($(this).attr('id') === 'otpInput') {
            $('#otpFeedback').text('');
        }
    });

    $(document).on('change', 'select', function () {
        borderReset(this);
    });

    

    // =============================================
//  DOB REALTIME VALIDATION
// =============================================
$(document).on('change input', 'input[name="dob"]', function () {

    const dob = $(this).val();

    if (!dob) {
        borderError(this);
        return;
    }

    if (!is18Plus(dob)) {

        borderError(this);

        showNotification(
            'You must be at least 18 years old to register.',
            'error'
        );

    } else {

        borderSuccess(this);

    }

});

    // =============================================
    //  STEP 1 VALIDATION - SIRF BORDER RED AUR NOTIFICATION
    // =============================================
    function validateStep1() {
        var errors = [];

        var fullName = $('#full_name').val().trim();
        if (!fullName) { errors.push('Full Name is required'); borderError('#full_name'); }
        else { borderReset('#full_name'); }

        var username = $('#username').val().trim();
        if (!username) { errors.push('Username is required'); borderError('#username'); }
        else { borderReset('#username'); }

        var email = $('#email').val().trim();
        if (!email) {
            errors.push('Email is required');
            borderError('#email');
        } else if (!isValidEmail(email)) {
            errors.push('Please enter a valid email address');
            borderError('#email');
        } else if (emailExists) {
            errors.push('Email is already registered');
            borderError('#email');
        } else if (!otpVerified &&
    $('#email_verified_status').val() !== '1' ) {
            errors.push('Please verify your email with OTP before proceeding');
            borderError('#email');
            $('#emailFeedback').text('Please verify your email before proceeding').css('color', 'red');
        } else {
            // Check university email suffix if student is selected
            var isStudent = $('#is_student').is(':checked');
            if (isStudent) {
                var selectedUni = $('#university_id').val();
                var selectedOption = $('#university_id').find('option:selected');
                var suffix = selectedOption.data('suffix');
                
                if (suffix && !email.endsWith(suffix)) {
                    errors.push('Email must end with ' + suffix + ' (as per selected university)');
                    borderError('#email');
                }
            }
            if (errors.length === 0) { borderReset('#email'); }
        }

        var phone = $('input[name="phone_number"]').val().trim();
        if (!phone) {
            errors.push('Phone Number is required');  
            borderError('input[name="phone_number"]');
        } else if (!isValidPhone(phone)) {
            errors.push('Please enter a valid phone number (min 10 digits)');
            borderError('input[name="phone_number"]');
        } else { borderReset('input[name="phone_number"]'); }

        var gender = $('select[name="gender"]').val();
        if (!gender) { errors.push('Gender is required'); borderError('select[name="gender"]'); }
        else { borderReset('select[name="gender"]'); }

        // var dob = $('input[name="dob"]').val();
        // if (!dob) { errors.push('Date of Birth is required'); borderError('input[name="dob"]'); }
        // else { borderReset('input[name="dob"]'); }

        var dob = $('input[name="dob"]').val();

        if (!dob) {

            errors.push('Date of Birth is required');
            borderError('input[name="dob"]');

        } else if (!is18Plus(dob)) {

            errors.push('You must be at least 18 years old to register');
            borderError('input[name="dob"]');

        } else {

            borderSuccess('input[name="dob"]');

        }

        var country = $('select[name="country"]').val();
        if (!country) { errors.push('Country is required'); borderError('select[name="country"]'); }
        else { borderReset('select[name="country"]'); }

        var state = $('select[name="state"]').val();
        if (!state) { errors.push('State is required'); borderError('select[name="state"]'); }
        else { borderReset('select[name="state"]'); }

        if (errors.length > 0) { 
            showNotification(errors.join('<br>'), 'error'); 
            return false; 
        }
        return true;
    }

    // =============================================
    //  STEP 2 VALIDATION
    // =============================================
    function validateStep2() {
        var errors = [];

        var prefContact = $('select[name="preferred_contact"]').val();
        if (!prefContact) {
            errors.push('Preferred Contact method is required');
            borderError('select[name="preferred_contact"]');
        } else { borderReset('select[name="preferred_contact"]'); }

        var concernsChecked = $('input[name="concerns[]"]:checked').length;
        var concernGrid     = $('input[name="concerns[]"]').closest('.checkbox-grid');
        if (concernsChecked === 0) {
            errors.push('Please select at least one Concern');
            if (concernGrid.length) {
                concernGrid[0].style.setProperty('border', '2px solid #ef4444', 'important');
            }
        } else {
            if (concernGrid.length) { concernGrid[0].style.removeProperty('border'); }
        }

        if (errors.length > 0) { 
            showNotification(errors.join('<br>'), 'error'); 
            return false; 
        }
        return true;
    }

    // =============================================
    //  STEP 3 VALIDATION
    // =============================================
    function validateStep3() {
        var errors = [];

        var password = $('#password').val().trim();
        if (!password) {
            errors.push('Password is required');
            borderError('#password');
        } else if (password.length < 6) {
            errors.push('Password must be at least 6 characters');
            borderError('#password');
        } else { borderReset('#password'); }

        var confirm = $('#confirm_password').val().trim();
        if (!confirm) {
            errors.push('Please confirm your password');
            borderError('#confirm_password');
        } else if (confirm !== password) {
            errors.push('Passwords do not match');
            borderError('#confirm_password');
        } else { borderReset('#confirm_password'); }

        if (errors.length > 0) { 
            showNotification(errors.join('<br>'), 'error'); 
            return false; 
        }
        return true;
    }

    // =============================================
    //  STEP 4 VALIDATION
    // =============================================
    function validateStep4() {
        if (!$('#termsCheck').is(':checked')) {
            showNotification('Please accept the Terms of Service and Privacy Policy', 'error');
            return false;
        }
        return true;
    }

    // =============================================
    //  PROGRESS BAR + SECTION VISIBILITY
    // =============================================
    function updateProgress() {
        var stepProgress = { 1: 6, 2: 30, 3: 55, 4: 82 };
        $('.progress-bar').css('width', stepProgress[currentStep] + '%');

        $('.step').each(function (i) {
            var n = i + 1;
            $(this).removeClass('active completed');
            if (n === currentStep)    $(this).addClass('active');
            else if (n < currentStep) $(this).addClass('completed');
        });

        $('.form-section').each(function () {
            var section = $(this);
            var stepNum = parseInt(section.data('step'));

            if (stepNum === currentStep) {
                section.addClass('active');
                section.find('input, select, textarea').each(function () {
                    if ($(this).data('originally-required')) {
                        $(this).prop('required', true);
                    }
                });
            } else {
                section.removeClass('active');
                section.find('input[required], select[required], textarea[required]').each(function () {
                    if (!$(this).data('originally-required')) {
                        $(this).data('originally-required', true);
                    }
                    $(this).prop('required', false);
                });
            }
        });

        $('.btn-prev').css('display', currentStep === 1 ? 'none' : 'flex');
        $('.btn-next').css('display', currentStep === totalSteps ? 'none' : 'flex');
        $('.btn-submit').css('display', currentStep === totalSteps ? 'flex' : 'none');

        var offset = $('.registration-section').offset();
        if (offset) {
            $('html, body').animate({ scrollTop: offset.top - 100 }, 400);
        }
    }

    // =============================================
    //  NAVIGATION - VALIDATES CURRENT STEP BEFORE MOVING
    // =============================================
    window.nextStep = function () {
        var isValid = false;
        
        switch (currentStep) {
            case 1: isValid = validateStep1(); break;
            case 2: isValid = validateStep2(); break;
            case 3: isValid = validateStep3(); break;
            case 4: isValid = validateStep4(); break;
            default: isValid = true;
        }
        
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

    $(document).on('click', '.step', function () {
        var n = parseInt($(this).data('step'));
        if (n < currentStep) { 
            currentStep = n; 
            updateProgress(); 
        }
    });

    $('.btn-next').on('click', window.nextStep);
    $('.btn-prev').on('click', window.prevStep);

    // =============================================
    //  PASSWORD TOGGLE
    // =============================================
    window.togglePassword = function (fieldId) {
        var field = $('#' + fieldId);
        var icon  = field.siblings('.toggle-password').find('i');
        if (field.attr('type') === 'password') {
            field.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            field.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    };

    $(document).on('click', '.toggle-password', function () {
        var fieldId = $(this).closest('.password-field').find('input').attr('id');
        if (fieldId) window.togglePassword(fieldId);
    });

    // =============================================
    //  FORM SUBMIT
    // =============================================
    $('#userForm').on('submit', function (e) {
        var s1 = validateStep1();
        var s2 = validateStep2();
        var s3 = validateStep3();
        var s4 = validateStep4();

        if (!s1) { currentStep = 1; updateProgress(); e.preventDefault(); return false; }
        if (!s2) { currentStep = 2; updateProgress(); e.preventDefault(); return false; }
        if (!s3) { currentStep = 3; updateProgress(); e.preventDefault(); return false; }
        if (!s4) { currentStep = 4; updateProgress(); e.preventDefault(); return false; }

        if (!otpVerified) {
            e.preventDefault();
            showNotification('Please verify your email with OTP before submitting.', 'error');
            currentStep = 1;
            updateProgress();
            return false;
        }

        $('.btn-submit').html('<i class="fas fa-spinner fa-spin"></i> Submitting...').prop('disabled', true);
        return true;
    });

    // =============================================
    //  INITIALIZE
    // =============================================
    $('#userForm').attr('novalidate', 'novalidate');

    $('.form-section').each(function () {
        var stepNum = parseInt($(this).data('step'));
        $(this).find('input[required], select[required], textarea[required]').each(function () {
            $(this).data('originally-required', true);
            if (stepNum !== currentStep) {
                $(this).prop('required', false);
            }
        });
    });

    // CSS animations
    $('<style>').text(`
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }
        .custom-notification { animation: slideIn .3s ease; }
        .btn-submit:disabled  { cursor: not-allowed; opacity: .7; }
    `).appendTo('head');

    updateProgress();

});