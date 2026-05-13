@extends('ftemplate.layout')

@section('title') 
Reset Password - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}  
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

    .reset-hero {
        min-height: 100vh;
        background: linear-gradient(135deg, rgba(13, 148, 136, 0.92) 0%, rgba(16, 185, 129, 0.88) 100%),
                    url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        padding: 110px 0 60px;
        overflow: hidden;
    }

    .reset-container {
        max-width: 520px;
        margin: 0 auto;
        width: 100%;
    }

    .reset-card {
        background: var(--card-bg);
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

    .reset-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 6px;
        background: var(--gradient-green);
    }

    /* Header */
    .reset-header {
        text-align: center;
        margin-bottom: 28px;
    }

    .reset-icon {
        width: 76px;
        height: 76px;
        background: var(--gradient-green);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 18px;
        color: white;
        font-size: 1.9rem;
        animation: pulse 2.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(16,185,129,0.3); }
        50%       { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(16,185,129,0); }
    }

    .reset-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 8px;
    }

    .reset-subtitle {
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

    .alert-error   { background: #fef2f2; border-left: 4px solid #ef4444; color: #dc2626; }
    .alert-success { background: #f0fdf4; border-left: 4px solid var(--accent-emerald); color: #15803d; }
    .alert i { margin-top: 2px; flex-shrink: 0; }

    /* Form */
    .form-group { margin-bottom: 22px; }

    .form-label {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        letter-spacing: 0.01em;
    }

    .form-label .required-star { color: #ef4444; }

    .input-wrap { position: relative; }

    .form-control {
        width: 100%;
        padding: 13px 48px 13px 16px;
        border: 2px solid var(--border-light);
        border-radius: 12px;
        font-size: 0.97rem;
        color: var(--text-dark);
        background: white;
        transition: border-color 0.25s, box-shadow 0.25s, background 0.25s;
        outline: none;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: var(--accent-emerald);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.12);
        background: #f8fffb;
    }

    .form-control::placeholder { color: #a0aec0; }

    .form-control.is-invalid {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }

    .form-control.is-valid {
        border-color: var(--accent-emerald);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    /* Toggle password button */
    .toggle-pw {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-light);
        font-size: 1.05rem;
        padding: 4px;
        transition: color 0.2s;
        line-height: 1;
    }

    .toggle-pw:hover { color: var(--accent-emerald); }

    /* Password strength */
    .strength-wrap {
        margin-top: 8px;
    }

    .strength-bar {
        height: 5px;
        background: var(--border-light);
        border-radius: 3px;
        overflow: hidden;
        margin-bottom: 5px;
    }

    .strength-fill {
        height: 100%;
        width: 0;
        border-radius: 3px;
        transition: width 0.4s ease, background 0.4s ease;
    }

    .strength-hint {
        font-size: 0.82rem;
        color: var(--text-light);
    }

    /* Match indicator */
    .match-hint {
        font-size: 0.82rem;
        margin-top: 6px;
        min-height: 1.2em;
        transition: color 0.2s;
    }

    /* Submit */
    .submit-btn {
        width: 100%;
        padding: 15px;
        background: var(--gradient-green);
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
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35);
    }

    .submit-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .submit-btn .spinner {
        width: 18px; height: 18px;
        border: 2px solid rgba(255,255,255,0.35);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: none;
    }

    .submit-btn.loading .spinner  { display: block; }
    .submit-btn.loading .btn-text { display: none; }

    @keyframes spin { to { transform: rotate(360deg); } }

    /* Back link */
    .back-login {
        text-align: center;
        margin-top: 22px;
        padding-top: 20px;
        border-top: 1px solid var(--border-light);
    }

    .back-link {
        color: var(--text-light);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.93rem;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: color 0.2s, gap 0.2s;
    }

    .back-link:hover { color: var(--primary-blue); gap: 11px; }

    @media (max-width: 600px) {
        .reset-card { padding: 30px 22px; }
        .reset-title { font-size: 1.75rem; }
    }
</style>
@endsection

@section('main')
<section class="reset-hero">
    <div class="container">
        <div class="reset-container">
            <div class="reset-card">

                <div class="reset-header">
                    <div class="reset-icon">
                        <i class="fas fa-lock-open"></i>
                    </div>
                    <h1 class="reset-title">Set New Password</h1>
                    <p class="reset-subtitle">Choose a strong password to secure your account.</p>
                </div>

                {{-- Alerts --}}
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

                {{-- Plain POST form — no AJAX so Laravel session/redirect works correctly --}}
                <form method="POST" action="{{ route('password.update') }}" id="resetForm" novalidate>
                    @csrf

                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-key"></i> New Password
                            <span class="required-star">*</span>
                        </label>
                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                placeholder="At least 6 characters"
                                required
                                minlength="6"
                                autocomplete="new-password"
                            >
                            <button type="button" class="toggle-pw" id="togglePw" tabindex="-1"
                                aria-label="Toggle password visibility">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="strength-wrap" id="strengthWrap" style="display:none;">
                            <div class="strength-bar">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                            <div class="strength-hint" id="strengthHint"></div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            <i class="fas fa-key"></i> Confirm Password
                            <span class="required-star">*</span>
                        </label>
                        <div class="input-wrap">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control {{ $errors->has('password_confirmation') ? 'is-invalid' : '' }}"
                                placeholder="Repeat new password"
                                required
                                minlength="6"
                                autocomplete="new-password"
                            >
                            <button type="button" class="toggle-pw" id="togglePwConfirm" tabindex="-1"
                                aria-label="Toggle confirm password visibility">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="match-hint" id="matchHint"></div>
                    </div>

                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span class="spinner"></span>
                        <span class="btn-text">
                            <i class="fas fa-check-circle"></i> Update Password
                        </span>
                    </button>
                </form>

                <div class="back-login">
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

    const form        = document.getElementById('resetForm');
    const submitBtn   = document.getElementById('submitBtn');
    const pwInput     = document.getElementById('password');
    const pwConfirm   = document.getElementById('password_confirmation');
    const togglePw    = document.getElementById('togglePw');
    const toggleConf  = document.getElementById('togglePwConfirm');
    const strengthWrap = document.getElementById('strengthWrap');
    const strengthFill = document.getElementById('strengthFill');
    const strengthHint = document.getElementById('strengthHint');
    const matchHint   = document.getElementById('matchHint');

    /* ── Toggle visibility ────────────────────────────── */
    function makeToggle(btn, input) {
        btn.addEventListener('click', function () {
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.innerHTML = isHidden
                ? '<i class="fas fa-eye-slash"></i>'
                : '<i class="fas fa-eye"></i>';
        });
    }
    makeToggle(togglePw,   pwInput);
    makeToggle(toggleConf, pwConfirm);

    /* ── Password strength ────────────────────────────── */
    function getStrength(pw) {
        let score = 0;
        if (pw.length >= 6)  score++;
        if (pw.length >= 10) score++;
        if (/[a-z]/.test(pw)) score++;
        if (/[A-Z]/.test(pw)) score++;
        if (/[0-9]/.test(pw)) score++;
        if (/[^A-Za-z0-9]/.test(pw)) score++;
        return score; // 0-6
    }

    pwInput.addEventListener('input', function () {
        const pw = this.value;

        if (!pw) {
            strengthWrap.style.display = 'none';
            this.classList.remove('is-valid', 'is-invalid');
            return;
        }

        strengthWrap.style.display = 'block';
        const score = getStrength(pw);

        let color, label, pct;
        if (score <= 2)      { color = '#ef4444'; label = 'Weak';      pct = '25%'; }
        else if (score <= 3) { color = '#f59e0b'; label = 'Fair';      pct = '45%'; }
        else if (score <= 4) { color = '#3b82f6'; label = 'Good';      pct = '65%'; }
        else if (score <= 5) { color = '#10b981'; label = 'Strong';    pct = '85%'; }
        else                  { color = '#059669'; label = 'Very Strong'; pct = '100%'; }

        strengthFill.style.width      = pct;
        strengthFill.style.background = color;
        strengthHint.textContent      = `Strength: ${label}`;
        strengthHint.style.color      = color;

        if (score <= 2) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
        } else {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }

        checkMatch();
    });

    /* ── Password match ───────────────────────────────── */
    function checkMatch() {
        const pw   = pwInput.value;
        const conf = pwConfirm.value;

        if (!conf) {
            matchHint.textContent = '';
            pwConfirm.classList.remove('is-valid', 'is-invalid');
            return;
        }

        if (pw === conf) {
            matchHint.textContent = '✓ Passwords match';
            matchHint.style.color = 'var(--accent-emerald)';
            pwConfirm.classList.add('is-valid');
            pwConfirm.classList.remove('is-invalid');
        } else {
            matchHint.textContent = '✗ Passwords do not match';
            matchHint.style.color = '#ef4444';
            pwConfirm.classList.add('is-invalid');
            pwConfirm.classList.remove('is-valid');
        }
    }

    pwConfirm.addEventListener('input', checkMatch);

    /* ── Form submit ──────────────────────────────────── */
    form.addEventListener('submit', function (e) {
        const pw   = pwInput.value;
        const conf = pwConfirm.value;

        if (pw.length < 6) {
            e.preventDefault();
            pwInput.classList.add('is-invalid');
            pwInput.focus();
            showAlert('Password must be at least 6 characters.', 'error');
            return;
        }

        if (pw !== conf) {
            e.preventDefault();
            pwConfirm.classList.add('is-invalid');
            pwConfirm.focus();
            showAlert('Passwords do not match.', 'error');
            return;
        }

        // Valid — show loading and let the form POST naturally
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
    });

    /* ── Inline alert helper ──────────────────────────── */
    function showAlert(msg, type) {
        const existing = document.getElementById('jsAlert');
        if (existing) existing.remove();

        const div = document.createElement('div');
        div.id = 'jsAlert';
        div.className = `alert alert-${type === 'error' ? 'error' : 'success'}`;
        div.innerHTML = `<i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i><span>${msg}</span>`;
        form.insertAdjacentElement('beforebegin', div);

        setTimeout(() => {
            div.style.opacity = '0';
            div.style.transition = 'opacity 0.4s';
            setTimeout(() => div.remove(), 400);
        }, 4000);
    }
});
</script>
@endsection