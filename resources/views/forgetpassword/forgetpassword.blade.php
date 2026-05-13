@extends('ftemplate.layout')

@section('title') 
Forgot Password - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}  
@endsection

@section('metadata')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    :root {
        --primary-blue: #2563eb;
        --primary-blue-light: #3b82f6;
        --primary-blue-dark: #1d4ed8;
        --secondary-indigo: #4f46e5;
        --accent-teal: #0d9488;
        --accent-emerald: #10b981;
        --accent-yellow: #f59e0b;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        --gradient-green: linear-gradient(135deg, var(--accent-emerald) 0%, var(--accent-teal) 100%);
        --shadow-xl: 0 20px 40px -15px rgba(0, 0, 0, 0.15);
    }

    .forgot-hero {
        min-height: 100vh;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.92) 0%, rgba(79, 70, 229, 0.92) 100%),
                    url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        padding: 110px 0 60px;
        overflow: hidden;
    }

    .forgot-container {
        max-width: 520px;
        margin: 0 auto;
        width: 100%;
    }

    .forgot-card {
        background: white;
        border-radius: 24px;
        padding: 40px 36px;
        box-shadow: var(--shadow-xl);
        position: relative;
        overflow: hidden;
        animation: slideUp 0.5s ease;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .forgot-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 6px;
        background: var(--gradient-primary);
    }

    /* Header */
    .forgot-header {
        text-align: center;
        margin-bottom: 28px;
    }

    .forgot-icon {
        width: 76px;
        height: 76px;
        background: var(--gradient-primary);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        color: white;
        font-size: 1.9rem;
        animation: pulse 2.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37,99,235,0.3); }
        50%       { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(37,99,235,0); }
    }

    .forgot-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 8px;
        line-height: 1.2;
    }

    .forgot-subtitle {
        color: var(--text-light);
        font-size: 0.97rem;
        line-height: 1.6;
    }

    /* Alerts */
    .alert {
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 0.93rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 20px;
        animation: fadeSlide 0.3s ease;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .alert-error {
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        color: #dc2626;
    }

    .alert-success {
        background: #f0fdf4;
        border-left: 4px solid var(--accent-emerald);
        color: #15803d;
    }

    .alert i { margin-top: 2px; flex-shrink: 0; }

    /* Form */
    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        letter-spacing: 0.01em;
    }

    .form-label .required-star { color: #ef4444; }

    .input-wrap {
        position: relative;
    }

    .form-control {
        width: 100%;
        padding: 13px 16px;
        border: 2px solid var(--border-light);
        border-radius: 12px;
        font-size: 0.97rem;
        color: var(--text-dark);
        background: white;
        transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
        outline: none;
        box-sizing: border-box;
    }

    /* .form-control:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        background: #f8faff;
    } */

    .form-control::placeholder { color: #a0aec0; }

    .form-control.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .form-control.is-valid {
        border-color: var(--accent-emerald);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    /* Select custom arrow */
    .select-wrap { position: relative; }

    .select-wrap::after {
        content: '\f078';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        pointer-events: none;
        font-size: 0.75rem;
    }

    select.form-control {
        appearance: none;
        -webkit-appearance: none;
        padding-right: 40px;
        cursor: pointer;
    }

    /* Submit */
    .submit-btn {
        width: 100%;
        padding: 15px;
        background: var(--gradient-primary);
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s, opacity 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 8px;
        letter-spacing: 0.02em;
    }

    .submit-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    .submit-btn:active { transform: translateY(0); }

    .submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .submit-btn .spinner {
        width: 18px;
        height: 18px;
        border: 2px solid rgba(255,255,255,0.35);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: none;
    }

    .submit-btn.loading .spinner { display: block; }
    .submit-btn.loading .btn-text { display: none; }

    @keyframes spin { to { transform: rotate(360deg); } }

    /* Back link */
    .back-login {
        text-align: center;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid var(--border-light);
    }

    .back-text {
        color: var(--text-light);
        font-size: 0.93rem;
        margin-bottom: 6px;
    }

    .back-link {
        color: var(--primary-blue);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: color 0.2s, gap 0.2s;
    }
/* 
    .back-link:hover {
        color: var(--primary-blue-dark);
        gap: 11px;
    } */

    @media (max-width: 600px) {
        .forgot-card { padding: 30px 22px; }
        .forgot-title { font-size: 1.75rem; }
    }
</style>
@endsection

@section('main')
<section class="forgot-hero">
    <div class="container">
        <div class="forgot-container">
            <div class="forgot-card">

                <div class="forgot-header">
                    <div class="forgot-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <h1 class="forgot-title">Reset Your Password</h1>
                    <p class="forgot-subtitle">Enter your email and role to receive a one-time verification code.</p>
                </div>

                {{-- Error / Status messages --}}
                @if ($errors->any())
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                {{-- Form — plain POST, no AJAX so Laravel redirects work perfectly --}}
                <form method="POST" action="{{ route('forgetpassword.sendOtp') }}" id="forgotForm" novalidate>
                    @csrf

                    <div class="form-group">
                        <label for="role" class="form-label">
                            <i class="fas fa-user-tag"></i> Your Role
                            <span class="required-star">*</span>
                        </label>
                        <div class="select-wrap">
                            <select name="role" id="role"
                                class="form-control {{ $errors->has('role') ? 'is-invalid' : '' }}"
                                required>
                                <option value="" disabled {{ old('role') ? '' : 'selected' }}>Choose your role…</option>
                                <option value="user"      {{ old('role') == 'user'      ? 'selected' : '' }}>User / Client</option>
                                <option value="therapist" {{ old('role') == 'therapist' ? 'selected' : '' }}>Therapist / Professional</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address
                            <span class="required-star">*</span>
                        </label>
                        <div class="input-wrap">
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                value="{{ old('email') }}"
                                placeholder="you@example.com"
                                required
                                autocomplete="email"
                            >
                        </div>
                    </div>

                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span class="spinner"></span>
                        <span class="btn-text">
                            <i class="fas fa-paper-plane"></i> Send OTP
                        </span>
                    </button>
                </form>

                <div class="back-login">
                    <p class="back-text">Remember your password?</p>
                    <a href="{{ route('login') }}" class="back-link">
                        <i class="fas fa-arrow-left"></i> Back to Login
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form      = document.getElementById('forgotForm');
    const submitBtn = document.getElementById('submitBtn');
    const emailInput = document.getElementById('email');
    const roleSelect = document.getElementById('role');

    // Real-time email validation styling
    emailInput.addEventListener('blur', function () {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (this.value && !re.test(this.value)) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
        } else if (this.value) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-invalid', 'is-valid');
        }
    });

    emailInput.addEventListener('input', function () {
        this.classList.remove('is-invalid', 'is-valid');
    });

    roleSelect.addEventListener('change', function () {
        if (this.value) {
            this.classList.add('is-valid');
            this.classList.remove('is-invalid');
        }
    });

    // On submit — show loading spinner, then let the form POST normally
    form.addEventListener('submit', function (e) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!roleSelect.value) {
            e.preventDefault();
            roleSelect.classList.add('is-invalid');
            roleSelect.focus();
            return;
        }

        if (!emailInput.value || !re.test(emailInput.value)) {
            e.preventDefault();
            emailInput.classList.add('is-invalid');
            emailInput.focus();
            return;
        }

        // Valid — show loading state and allow normal form submit
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
    });
});
</script>
@endsection