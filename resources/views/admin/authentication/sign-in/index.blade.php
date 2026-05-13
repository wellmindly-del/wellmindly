<!DOCTYPE html>
<html lang="en">

<head>
    @include('template.admin.metadata')
    <title>@yield('title', 'Mindly - Admin Login')</title>
    @yield('metadata')

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #e8f5f0 0%, #f0f4ff 40%, #f5eeff 70%, #e8f5f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        /* ========== LOADER ========== */
        body.loading .login-container {
            opacity: 0;
            transform: translateY(20px);
        }

        #pageLoader {
            position: fixed;
            inset: 0;
            background: linear-gradient(135deg, #ffffff 0%, #f0fdfa 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 99999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #pageLoader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .connection-loader {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .person {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f9a826, #0d9488);
            box-shadow: 0 8px 32px rgba(13, 148, 136, 0.3);
            animation: breathe 1.8s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }

        .person.right {
            animation-delay: 0.25s;
        }

        .pulse {
            width: 50px;
            height: 6px;
            border-radius: 3px;
            background: linear-gradient(90deg, transparent, #0d9488, transparent);
            animation: pulse 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        }

        .loader-text {
            margin-top: 30px;
            color: #0d9488;
            font-size: 14px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.2; transform: scaleX(0.8); }
            50% { opacity: 1; transform: scaleX(1); }
        }

        @keyframes breathe {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* ========== MAIN CARD ========== */
        .login-container {
            width: 100%;
            max-width: 900px;
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .login-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08), 0 0 0 1px rgba(0,0,0,0.03);
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            min-height: 560px;
        }

        /* ========== LEFT PANEL ========== */
        .left-panel {
            background: #f8fffe;
            padding: 52px 44px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border-right: 1px solid #f0f4f8;
        }

        .left-tagline h2 {
            font-size: 1.85rem;
            font-weight: 700;
            color: #111827;
            line-height: 1.35;
			font-family: 'Newsreader', serif;
            margin-bottom: 14px;
        }

        .left-tagline h2 em {
            font-style: italic;
            font-weight: 600;
			font-family: 'Newsreader', serif;
            color: #227d80;
        }

        .left-tagline p {
            font-size: 0.92rem;
            color: #6b7280;
            line-height: 1.6;
            max-width: 280px;
        }

        .left-illustration {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 0 0;
        }

        .illustration-box {
            width: 100%;
            max-width: 300px;
            aspect-ratio: 1;
          /*  background: linear-gradient(135deg, #e9d5ff 0%, #d8b4fe 100%); */
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* If logo/illustration image is available */
        .illustration-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px;
        }

        /* SVG illustration placeholder */
        .illustration-svg {
            width: 80%;
            height: 80%;
            opacity: 0.85;
        }

        /* ========== RIGHT PANEL (FORM) ========== */
        .right-panel {
            padding: 52px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-header {
            margin-bottom: 32px;
        }

        .form-header h1 {
            font-size: 1.9rem;
            font-weight: 600;
            color: #111827;
			font-family: 'Newsreader', serif;
            margin-bottom: 8px;
            line-height: 1.2;
        }

        .form-header h1 em {
            font-style: italic;
            font-weight: 600;
			font-family: 'Newsreader', serif;
            color: #caabd5;
        }

        .form-header p {
            font-size: 0.9rem;
            color: #6b7280;
            line-height: 1.5;
        }

        /* ========== ALERTS ========== */
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-icon {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
        }

        .alert ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .alert li {
            margin-bottom: 3px;
        }

        .alert li:last-child { margin-bottom: 0; }

        /* ========== FORM ========== */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 13px 16px;
            font-size: 14px;
            border: 1.5px solid #e5e7eb;
            border-radius: 50px;
            background: #f9fafb;
            color: #111827;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #c4b5fd;
            background: white;
            box-shadow: 0 0 0 3px rgba(167,139,250,0.12);
        }

        .form-input.error {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .form-input.error:focus {
            box-shadow: 0 0 0 3px rgba(239,68,68,0.1);
        }

        .form-input.success {
            border-color: #10b981;
        }

        .form-input::placeholder {
            color: #9ca3af;
            font-size: 13px;
        }

        /* ========== PASSWORD TOGGLE ========== */
        .password-input {
            padding-right: 48px;
        }

        .password-toggle {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            color: #9ca3af;
            transition: color 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover { color: #7c3aed; }

        .password-toggle svg {
            width: 20px;
            height: 20px;
        }

        /* ========== ERROR MESSAGE ========== */
        .error-message {
            display: none;
            font-size: 11px;
            color: #ef4444;
            margin-top: 5px;
            padding-left: 8px;
        }

        .error-message.show {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-message svg {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        /* ========== REMEMBER & FORGOT ========== */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .checkbox-input {
            width: 16px;
            height: 16px;
            accent-color: #7c3aed;
            cursor: pointer;
            border-radius: 50%;
        }

        .checkbox-label {
            font-size: 13px;
            color: #374151;
            cursor: pointer;
            user-select: none;
        }

        .forgot-link {
            font-size: 13px;
            color: #7c3aed;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #6d28d9;
            text-decoration: underline;
        }

        /* ========== SUBMIT BUTTON ========== */
        .submit-btn {
            width: 100%;
            padding: 14px 24px;
            font-size: 15px;
            font-weight: 600;
            color: #374151;
            background: linear-gradient(135deg, #e9d5ff 0%, #c4b5fd 100%);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.2px;
        }  
		

        .submit-btn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(167,139,250,0.4);
            background: linear-gradient(135deg, #ddd6fe 0%, #a78bfa 100%);
        } 
		

        .submit-btn:active:not(:disabled) {
            transform: translateY(0);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .submit-btn .btn-text {
            transition: opacity 0.2s;
        }

        .submit-btn .btn-loader {
            display: none;
        }

        .submit-btn.loading .btn-text {
            opacity: 0;
        }

        .submit-btn.loading .btn-loader {
            display: block;
            position: absolute;
            width: 22px;
            height: 22px;
            border: 3px solid rgba(55,65,81,0.3);
            border-top-color: #374151;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ========== FOOTER LINK ========== */
        .form-footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #6b7280;
        }

        .form-footer-link a {
            color: #7c3aed;
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer-link a:hover {
            text-decoration: underline;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .login-card {
                grid-template-columns: 1fr;
            }

            .left-panel {
                padding: 36px 32px 28px;
                border-right: none;
                border-bottom: 1px solid #f0f4f8;
            }

            .left-illustration {
                padding-top: 20px;
            }

            .illustration-box {
                max-width: 200px;
                aspect-ratio: 1;
            }

            .right-panel {
                padding: 36px 32px 40px;
            }
        }

        @media (max-width: 480px) {
            body { padding: 20px 12px; }

            .left-panel, .right-panel {
                padding: 28px 24px;
            }

            .left-tagline h2 { font-size: 1.5rem; }
            .form-header h1 { font-size: 1.6rem; }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>
</head>

<body class="loading">

    <!-- ========== LOADER ========== -->
    <div id="pageLoader">
        <div class="connection-loader">
            <div class="person left"></div>
            <div class="pulse"></div>
            <div class="person right"></div>
        </div>
        <p class="loader-text">{{ env('LOADER_TEXT', 'Connecting minds...') }}</p>
    </div>

    <!-- ========== LOGIN CONTAINER ========== -->
    <div class="login-container">
        <div class="login-card">

            <!-- ===== LEFT PANEL ===== -->
            <div class="left-panel">
                <div class="left-tagline">
                    <h2>
                        Change your <em>thoughts</em> and<br>
                        you change your <em>world.</em>
                    </h2>
                    <p>Join thousands finding peace through mindfulness and guided wellness journeys.</p>
                </div>

                <div class="left-illustration">
                    <div class="illustration-box">
                        
                         <!--   Agar tumhare paas illustration image hai toh yahan use karo: -->
                           <!-- <img src="{{ asset('public/assets/img/login_illustration.png') }}" alt="Mindly Illustration">-->
                            <img src="{{ asset('public/assets/wellmindly/icons/alogin.jpeg') }}" alt="Mindly Illustration">
								{{--
                            Nahi hai toh SVG placeholder show hoga:
                        
                        <svg class="illustration-svg" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Person sitting -->
                            <circle cx="100" cy="70" r="22" stroke="#7c3aed" stroke-width="2.5" fill="white" fill-opacity="0.6"/>
                            <path d="M78 100 Q100 120 122 100" stroke="#7c3aed" stroke-width="2.5" stroke-linecap="round" fill="none"/>
                            <!-- Phone/device -->
                            <rect x="82" y="108" width="36" height="48" rx="6" stroke="#7c3aed" stroke-width="2" fill="white" fill-opacity="0.5"/>
                            <rect x="87" y="114" width="26" height="28" rx="3" fill="#e9d5ff" fill-opacity="0.8"/>
                            <!-- Floating icons -->
                            <circle cx="148" cy="65" r="10" fill="white" fill-opacity="0.6" stroke="#7c3aed" stroke-width="1.5"/>
                            <path d="M144 65l3 3 5-5" stroke="#0d9488" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <circle cx="52" cy="88" r="10" fill="white" fill-opacity="0.6" stroke="#7c3aed" stroke-width="1.5"/>
                            <path d="M52 84v4l3 2" stroke="#7c3aed" stroke-width="1.5" stroke-linecap="round"/>
                            <circle cx="155" cy="110" r="8" fill="white" fill-opacity="0.6" stroke="#7c3aed" stroke-width="1.5"/>
                            <path d="M152 110l2 2 4-4" stroke="#f9a826" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <!-- Stars/sparkles -->
                            <circle cx="70" cy="55" r="3" fill="#7c3aed" fill-opacity="0.5"/>
                            <circle cx="140" cy="140" r="3" fill="#0d9488" fill-opacity="0.5"/>
                            <circle cx="60" cy="130" r="2" fill="#f9a826" fill-opacity="0.6"/>
                        </svg>
								--}}
                    </div>
                </div>
            </div>

            <!-- ===== RIGHT PANEL (FORM) ===== -->
            <div class="right-panel">

                <!-- Logo -->
               <!-- <div style="margin-bottom: 28px;">
                    <img src="{{asset('public/assets/img/mindly_logo.png')}}" alt="Mindly Logo" style="height: 40px;">
                </div>-->

                <!-- Heading -->
                <div class="form-header">
                    <h1>Welcome <em>Back</em></h1>
                    <p>Enter your credentials to access your sanctuary.</p>
                </div>

                <!-- Alerts -->
                @if($errors->any())
                <div class="alert alert-error">
                    <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <ul>
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if (session('success'))
                <div class="alert alert-success">
                    <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if (session('error'))
                <div class="alert alert-error">
                    <svg class="alert-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                <!-- Login Form — JS/Logic unchanged -->
                <form id="loginForm" action="{{route('admin.postlogin')}}" method="post" novalidate>
                    @csrf
                    <input type="hidden" name="type" value="admin">

                    <!-- Email Field -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-wrapper">
                            <input 
                                type="email" 
                                name="email" 
                                id="email" 
                                class="form-input"
                                placeholder="admin@example.com"
                                autocomplete="email"
                            >
                        </div>
                        <div class="error-message" id="emailError">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span></span>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                name="password" 
                                id="password" 
                                class="form-input password-input"
                                placeholder="••••••••"
                                autocomplete="current-password"
                            >
                            <button type="button" class="password-toggle" id="passwordToggle" aria-label="Toggle password visibility">
                                <svg class="eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg class="eye-closed" style="display: none;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        <div class="error-message" id="passwordError">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span></span>
                        </div>
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="form-options">
                        <label class="checkbox-wrapper">
                            <input type="checkbox" name="remember" id="remember" class="checkbox-input">
                            <span class="checkbox-label">Remember me</span>
                        </label>
                        <a href="#" class="forgot-link">Forgot Password?</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span class="btn-text">Sign In</span>
                        <div class="btn-loader"></div>
                    </button>
                </form>

                <!-- Footer link -->
                <div class="form-footer-link">
                    New to Mindly? <a href="#">Create Account</a>
                </div>

            </div>
            <!-- end right-panel -->

        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ========== LOADER ==========
        const loader = document.getElementById('pageLoader');
        setTimeout(() => {
            loader.classList.add('hidden');
            document.body.classList.remove('loading');
            setTimeout(() => loader.remove(), 500);
        }, 1200);

        // ========== ELEMENTS ==========
        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');
        const submitBtn = document.getElementById('submitBtn');
        const emailError = document.getElementById('emailError');
        const passwordError = document.getElementById('passwordError');

        // ========== PASSWORD TOGGLE ==========
        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            
            const eyeOpen = this.querySelector('.eye-open');
            const eyeClosed = this.querySelector('.eye-closed');
            
            if (type === 'text') {
                eyeOpen.style.display = 'none';
                eyeClosed.style.display = 'block';
            } else {
                eyeOpen.style.display = 'block';
                eyeClosed.style.display = 'none';
            }
        });

        // ========== VALIDATION FUNCTIONS ==========
        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email) {
                return { valid: false, message: 'Email address is required' };
            }
            if (!emailRegex.test(email)) {
                return { valid: false, message: 'Please enter a valid email address' };
            }
            return { valid: true, message: '' };
        }

        function validatePassword(password) {
            if (!password) {
                return { valid: false, message: 'Password is required' };
            }
            if (password.length < 6) {
                return { valid: false, message: 'Password must be at least 6 characters' };
            }
            return { valid: true, message: '' };
        }

        function showError(input, errorElement, message) {
            input.classList.add('error');
            input.classList.remove('success');
            errorElement.querySelector('span').textContent = message;
            errorElement.classList.add('show');
        }

        function showSuccess(input, errorElement) {
            input.classList.remove('error');
            input.classList.add('success');
            errorElement.classList.remove('show');
        }

        // ========== REAL-TIME VALIDATION ==========
        emailInput.addEventListener('blur', function() {
            const result = validateEmail(this.value.trim());
            if (!result.valid) {
                showError(this, emailError, result.message);
            } else {
                showSuccess(this, emailError);
            }
        });

        emailInput.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                const result = validateEmail(this.value.trim());
                if (result.valid) {
                    showSuccess(this, emailError);
                }
            }
        });

        passwordInput.addEventListener('blur', function() {
            const result = validatePassword(this.value);
            if (!result.valid) {
                showError(this, passwordError, result.message);
            } else {
                showSuccess(this, passwordError);
            }
        });

        passwordInput.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                const result = validatePassword(this.value);
                if (result.valid) {
                    showSuccess(this, passwordError);
                }
            }
        });

        // ========== FORM SUBMISSION ==========
        form.addEventListener('submit', function(e) {
            let isValid = true;

            const emailResult = validateEmail(emailInput.value.trim());
            if (!emailResult.valid) {
                showError(emailInput, emailError, emailResult.message);
                isValid = false;
            } else {
                showSuccess(emailInput, emailError);
            }

            const passwordResult = validatePassword(passwordInput.value);
            if (!passwordResult.valid) {
                showError(passwordInput, passwordError, passwordResult.message);
                isValid = false;
            } else {
                showSuccess(passwordInput, passwordError);
            }

            if (!isValid) {
                e.preventDefault();
                const firstError = form.querySelector('.form-input.error');
                if (firstError) firstError.focus();
                return;
            }

            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
        });

        // ========== ENTER KEY ==========
        emailInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                passwordInput.focus();
                e.preventDefault();
            }
        });
    });
    </script>
</body>

</html>