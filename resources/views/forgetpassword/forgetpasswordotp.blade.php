@extends('ftemplate.layout')

@section('title') 
Verify OTP - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }}  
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

    .otp-hero {
        min-height: 100vh;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.92) 0%, rgba(79, 70, 229, 0.92) 100%),
                    url('https://images.unsplash.com/photo-1558618666-fcd25c85cd64?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        padding: 110px 0 60px;
        overflow: hidden;
    }

    .otp-container {
        max-width: 520px;
        margin: 0 auto;
        width: 100%;
    }

    .otp-card {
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

    .otp-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 6px;
        background: var(--gradient-primary);
    }

    /* Header */
    .otp-header {
        text-align: center;
        margin-bottom: 22px;
    }

    .otp-icon {
        width: 76px;
        height: 76px;
        background: var(--gradient-primary);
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
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(37,99,235,0.3); }
        50%       { transform: scale(1.06); box-shadow: 0 0 0 10px rgba(37,99,235,0); }
    }

    .otp-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 8px;
    }

    .otp-subtitle {
        color: var(--text-light);
        font-size: 0.97rem;
        line-height: 1.6;
    }

    /* Email badge */
    .email-badge {
        background: linear-gradient(135deg, #eff6ff, #e0f2fe);
        border: 1.5px solid #bfdbfe;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 20px;
        text-align: center;
    }

    .email-badge-label {
        display: block;
        color: var(--text-light);
        font-size: 0.82rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }

    .email-badge-value {
        color: var(--primary-blue-dark);
        font-size: 1rem;
        font-weight: 700;
        word-break: break-all;
    }

    /* Alerts */
    .alert {
        border-radius: 12px;
        padding: 14px 18px;
        font-size: 0.93rem;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 18px;
        animation: fadeSlide 0.3s ease;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(-8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .alert-error   { background: #fef2f2; border-left: 4px solid #ef4444; color: #dc2626; }
    .alert-success { background: #f0fdf4; border-left: 4px solid var(--accent-emerald); color: #15803d; }
    .alert i { margin-top: 2px; flex-shrink: 0; }

    /* OTP digits */
    .otp-label {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--text-dark);
        text-align: center;
        margin-bottom: 14px;
        letter-spacing: 0.01em;
    }

    .otp-digits {
        display: flex;
        justify-content: center;
        gap: 10px;
        margin-bottom: 16px;
    }

    .otp-digit {
        width: 52px;
        height: 58px;
        border: 2px solid var(--border-light);
        border-radius: 12px;
        background: white;
        font-size: 1.8rem;
        font-weight: 700;
        text-align: center;
        color: var(--text-dark);
        transition: border-color 0.2s, box-shadow 0.2s, transform 0.15s, background 0.2s;
        outline: none;
        caret-color: transparent;
    }

    .otp-digit:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        transform: translateY(-2px);
        background: #f8faff;
    }

    .otp-digit.filled {
        border-color: var(--accent-emerald);
        background: #f0fdf4;
        animation: digitPop 0.2s ease;
    }

    @keyframes digitPop {
        0%   { transform: scale(0.85); }
        60%  { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .otp-digit.error {
        border-color: #ef4444;
        background: #fef2f2;
        animation: shake 0.35s ease;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        20%      { transform: translateX(-5px); }
        60%      { transform: translateX(5px); }
    }

    /* Timer */
    .timer-row {
        text-align: center;
        color: var(--text-light);
        font-size: 0.93rem;
        margin-bottom: 24px;
    }

    .timer-value {
        font-weight: 700;
        font-size: 1.05rem;
        color: var(--accent-yellow);
        transition: color 0.5s;
    }

    .timer-value.danger  { color: #ef4444; }
    .timer-value.expired { color: #ef4444; }

    /* Buttons */
    .verify-btn {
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
        letter-spacing: 0.02em;
        margin-bottom: 12px;
    }

    .verify-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    .verify-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .verify-btn .spinner {
        width: 18px; height: 18px;
        border: 2px solid rgba(255,255,255,0.35);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
        display: none;
    }

    .verify-btn.loading .spinner  { display: block; }
    .verify-btn.loading .btn-text { display: none; }

    @keyframes spin { to { transform: rotate(360deg); } }

    /* Resend button — lives in its OWN separate form, OUTSIDE otpForm */
    .resend-btn {
        width: 100%;
        padding: 13px;
        background: white;
        color: var(--primary-blue);
        border: 2px solid var(--border-light);
        border-radius: 12px;
        font-size: 0.97rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, border-color 0.2s, transform 0.2s, opacity 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
    }

    .resend-btn:hover:not(:disabled) {
        background: var(--light-bg);
        border-color: var(--primary-blue);
        transform: translateY(-1px);
    }

    .resend-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    /* Success animation */
    .success-anim {
        display: none;
        text-align: center;
        padding: 30px 10px;
    }

    .success-circle {
        width: 90px; height: 90px;
        background: var(--gradient-green);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 20px;
        animation: popIn 0.5s cubic-bezier(.175,.885,.32,1.275);
    }

    @keyframes popIn {
        from { transform: scale(0); }
        to   { transform: scale(1); }
    }

    .success-circle i { color: white; font-size: 2.6rem; }

    /* Back link */
    .back-section {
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
        .otp-card { padding: 30px 18px; }
        .otp-digit { width: 44px; height: 52px; font-size: 1.5rem; }
        .otp-digits { gap: 7px; }
        .otp-title { font-size: 1.75rem; }
    }

    @media (max-width: 380px) {
        .otp-digit { width: 38px; height: 46px; font-size: 1.3rem; }
        .otp-digits { gap: 5px; }
    }
</style>
@endsection

@section('main')
<section class="otp-hero">
    <div class="container">
        <div class="otp-container">
            <div class="otp-card">

                <div class="otp-header">
                    <div class="otp-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h1 class="otp-title">Verify OTP</h1>
                    <p class="otp-subtitle">Enter the 6-digit code sent to your email.</p>
                </div>

                @if(Session('fp_reset_email')
                    <div class="email-badge">
                        <span class="email-badge-label">Code sent to</span>
                        <div class="email-badge-value">{{ Session('fp_reset_email') }}</div>
                    </div>
                @endif

                {{-- Alerts --}}
                @if ($errors->any())
                    <div class="alert alert-error" id="serverAlert">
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

                {{-- ✅ SUCCESS animation (hidden by default) --}}
                <div class="success-anim" id="successAnim">
                    <div class="success-circle">
                        <i class="fas fa-check"></i>
                    </div>
                    <h3 style="color:var(--accent-emerald);margin-bottom:8px;">Verified!</h3>
                    <p style="color:var(--text-light);">Redirecting to password reset…</p>
                </div>

                {{-- ✅ OTP FORM — NO nested forms here --}}
                <form method="POST" action="{{ route('forgetpassword.otp.verify') }}" id="otpForm" novalidate>
                    @csrf

                    <label class="otp-label">
                        <i class="fas fa-lock"></i> Enter your 6-digit OTP
                    </label>

                    <div class="otp-digits" id="otpDigits">
                        @for ($i = 0; $i < 6; $i++)
                            <input
                                type="text"
                                maxlength="1"
                                class="otp-digit"
                                data-index="{{ $i }}"
                                inputmode="numeric"
                                pattern="[0-9]*"
                                autocomplete="off"
                            >
                        @endfor
                    </div>

                    {{-- Hidden input that carries the assembled OTP --}}
                    <input type="hidden" name="otp" id="otpHidden">

                    <div class="timer-row">
                        <i class="fas fa-clock"></i> Expires in:
                        <span class="timer-value" id="timerDisplay">05:00</span>
                    </div>

                    <button type="submit" class="verify-btn" id="verifyBtn">
                        <span class="spinner"></span>
                        <span class="btn-text">
                            <i class="fas fa-check-circle"></i> Verify OTP
                        </span>
                    </button>
                </form>

                {{-- ✅ RESEND FORM — completely OUTSIDE otpForm, no nesting --}}
                <form method="POST" action="{{ route('forgetpassword.otp.resend') }}" id="resendForm" novalidate>
                    @csrf
                    <button type="submit" class="resend-btn" id="resendBtn" disabled>
                        <i class="fas fa-redo"></i>
                        <span id="resendLabel">Resend OTP</span>
                    </button>
                </form>

                <div class="back-section">
                    <a href="{{ route('forgetpassword.form') }}" class="back-link">
                        <i class="fas fa-arrow-left"></i> Back to Forgot Password
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Elements ─────────────────────────────────────── */
    const digits      = document.querySelectorAll('.otp-digit');
    const otpHidden   = document.getElementById('otpHidden');
    const otpForm     = document.getElementById('otpForm');
    const verifyBtn   = document.getElementById('verifyBtn');
    const resendForm  = document.getElementById('resendForm');
    const resendBtn   = document.getElementById('resendBtn');
    const resendLabel = document.getElementById('resendLabel');
    const timerEl     = document.getElementById('timerDisplay');
    const successAnim = document.getElementById('successAnim');

    /* ── Timer (server-synced) ────────────────────────── */
    let remaining = Math.max(0, Math.floor({{ $remainingSeconds ?? 300 }}));

    function renderTimer() {
        if (remaining <= 0) {
            timerEl.textContent = 'Expired';
            timerEl.classList.add('expired');
            verifyBtn.disabled = true;
            resendBtn.disabled = false;   // allow resend when expired
            resendLabel.textContent = 'Resend OTP';
            return;
        }
        const m = String(Math.floor(remaining / 60)).padStart(2, '0');
        const s = String(remaining % 60).padStart(2, '0');
        timerEl.textContent = `${m}:${s}`;
        timerEl.classList.toggle('danger', remaining <= 60);
    }

    renderTimer();

    if (remaining > 0) {
        const interval = setInterval(() => {
            remaining--;
            renderTimer();
            if (remaining <= 0) clearInterval(interval);
        }, 1000);
    }

    /* ── OTP digit inputs ─────────────────────────────── */
    function collectOtp() {
        return Array.from(digits).map(d => d.value).join('');
    }

    function updateHidden() {
        otpHidden.value = collectOtp();
    }

    digits.forEach((input, idx) => {

        input.addEventListener('input', function (e) {
            // Keep only a single digit
            const val = e.target.value.replace(/\D/g, '').slice(-1);
            e.target.value = val;

            if (val) {
                input.classList.add('filled');
                input.classList.remove('error');
                if (idx < digits.length - 1) digits[idx + 1].focus();
            } else {
                input.classList.remove('filled');
            }
            updateHidden();
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Backspace') {
                if (!input.value && idx > 0) {
                    digits[idx - 1].value = '';
                    digits[idx - 1].classList.remove('filled');
                    digits[idx - 1].focus();
                } else {
                    input.value = '';
                    input.classList.remove('filled');
                }
                updateHidden();
                e.preventDefault();
            }

            if (e.key === 'ArrowLeft'  && idx > 0)               { digits[idx - 1].focus(); e.preventDefault(); }
            if (e.key === 'ArrowRight' && idx < digits.length - 1){ digits[idx + 1].focus(); e.preventDefault(); }
        });

        // Paste support
        input.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData)
                .getData('text')
                .replace(/\D/g, '')
                .slice(0, 6);

            pasted.split('').forEach((ch, i) => {
                if (digits[i]) {
                    digits[i].value = ch;
                    digits[i].classList.add('filled');
                }
            });
            digits[Math.min(pasted.length, digits.length - 1)].focus();
            updateHidden();
        });

        // Click — select whole content for easy replacement
        input.addEventListener('click', function () { this.select(); });
    });

    /* ── Verify form submit ───────────────────────────── */
    otpForm.addEventListener('submit', function (e) {
        const otp = collectOtp();

        if (otp.length !== 6) {
            e.preventDefault();
            digits.forEach(d => d.classList.add('error'));
            setTimeout(() => digits.forEach(d => d.classList.remove('error')), 600);
            showAlert('Please enter all 6 digits.', 'error');
            return;
        }

        updateHidden();

        // Show loading & submit normally (Laravel handles redirect)
        verifyBtn.classList.add('loading');
        verifyBtn.disabled = true;
    });

    /* ── Resend form submit ───────────────────────────── */
    resendForm.addEventListener('submit', function () {
        resendBtn.disabled = true;
        resendLabel.textContent = 'Sending…';
        // Normal form POST — Laravel will redirect back to this page
        // with fresh session expiry, so timer auto-resets on reload
    });

    /* ── Inline alert helper ──────────────────────────── */
    function showAlert(msg, type) {
        const existing = document.getElementById('jsAlert');
        if (existing) existing.remove();

        const div = document.createElement('div');
        div.id = 'jsAlert';
        div.className = `alert alert-${type === 'error' ? 'error' : 'success'}`;
        div.innerHTML = `<i class="fas fa-${type === 'error' ? 'exclamation-circle' : 'check-circle'}"></i><span>${msg}</span>`;

        otpForm.insertAdjacentElement('beforebegin', div);

        setTimeout(() => {
            div.style.opacity = '0';
            div.style.transition = 'opacity 0.4s';
            setTimeout(() => div.remove(), 400);
        }, 4000);
    }

    /* ── Auto-focus first digit on load ──────────────── */
    if (digits[0]) digits[0].focus();
});
</script>
@endsection