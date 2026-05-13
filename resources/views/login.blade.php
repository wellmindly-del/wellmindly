@extends('homenew.template.layout')
@section('title', 'Well Mindly – login')
@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&family=Playfair+Display:ital,wght@0,700;1,600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>

  /* ── PAGE LAYOUT ── */
  .page-wrapper {
    min-height: 100vh;
    padding-top: 64px;
    display: flex;
    flex-direction: column;
  }

  /* gradient blobs background */
  .page-bg {
    flex: 1;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 24px;
    overflow: hidden;
	background: linear-gradient(to right, #def1f2 30%, #efe3f5 50%);
  }

  .blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.45;
    pointer-events: none;
  }

  /*.blob-1 {
    width: 500px; height: 500px;
    background: radial-gradient(circle, #b8ece4 0%, transparent 70%);
    top: -120px; left: -100px;
  }*/



  /* ── MAIN CARD ── */
  .login-card {
    background: var(--white);
    border-radius: 28px;
    padding: 56px 52px;
    max-width: 900px;
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    box-shadow: var(--shadow-card);
    position: relative;
    z-index: 2;
    animation: cardIn 0.6s cubic-bezier(0.16,1,0.3,1) both;
  }

  @keyframes cardIn {
    from { opacity:0; transform: translateY(24px) scale(0.98); }
    to   { opacity:1; transform: translateY(0) scale(1); }
  }

  /* ── LEFT PANEL ── */
  .left-panel { display: flex; flex-direction: column; gap: 20px; }

  .left-headline {
   font-family: 'Newsreader', serif;
    font-size: 2.35rem;
    line-height: 1.25;
    color: var(--text-dark);
    font-weight: 500;
  }

  .left-headline em {
    font-style: italic;
    color: #227d80;
    font-weight: 500;
  }

  .left-sub {
    font-size: 0.85rem;
    color: #676f6f;
    line-height: 1;
	font-weight: 300;
    max-width: 360px;
  }
  
  .error-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.error-list li {
    display: flex;
    gap: 8px;
    align-items: center;
    padding: 4px 0;
}

  /* illustration placeholder → styled box */
  .illustration {
    margin-top: 8px;
    border-radius: 20px;
  /*  background: linear-gradient(145deg, #e8f6f3 0%, #ede4f5 100%); */
    width: 100%;
    aspect-ratio: 1 / 0.9;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
   /* overflow: hidden; */
  }

  .illustration svg {
    width: 80%;
    height: 80%;
  }

  /* decorative circles inside illustration */
  .illus-circle {
    position: absolute;
    border-radius: 50%;
    opacity: 0.18;
  }

  .illus-c1 { width:200px;height:200px; background:var(--teal); bottom:-60px; right:-40px; }
  .illus-c2 { width:120px;height:120px; background:var(--lavender); top:-20px; right:20px; }

  /* ── RIGHT PANEL (FORM) ── */
  .right-panel { display: flex; flex-direction: column; }

  .form-heading {
    margin-bottom: 6px;
  }

  .form-heading h1 {
    font-family: 'Newsreader', serif;
    font-size: 2rem;
    font-weight: 500;
    color: var(--text-dark);
  }

  .form-heading h1 em {
    font-style: italic;
    color: #227d80;
  }

  .form-heading p {
    font-size: 0.85rem;
    color: #676f6f;
    margin-top: 8px;
    line-height: 1;
  }

  /* Error */
  .error-alert {
    background: #fff5f5;
    border-left: 3px solid #fc8181;
    border-radius: 10px;
    padding: 12px 16px;
    margin: 16px 0 0;
    font-size: 0.85rem;
    color: #c53030;
  /*  display: none; */
    animation: slideIn 0.3s ease;
  }

  .error-alert.show { display: block; }

  @keyframes slideIn {
    from { opacity:0; transform:translateX(-10px); }
    to   { opacity:1; transform:translateX(0); }
  }

  /* Form */
  form { margin-top: 28px; display: flex; flex-direction: column; gap: 20px; }

  .field-group { display: flex; flex-direction: column; gap: 7px; }

  .field-label {
    font-size: 0.85rem;
    font-weight: 400;
    color: #676f6f;
  }

  .field-wrap { position: relative; }

  .field-input {
    width: 100%;
    padding: 13px 44px 13px 16px;
    border: 1.5px solid var(--border);
    border-radius: 25px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem;
    color: var(--text-dark);
    background: #f1f4f4;
    outline: none;
    transition: border-color 0.25s, box-shadow 0.25s;
  }

  .field-input::placeholder { color: #b0bec5; }

  .field-input:focus {
    border-color: var(--teal-light);
    box-shadow: 0 0 0 3px rgba(45,140,126,0.10);
  }

  .field-icon {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #b0bec5;
    font-size: 0.95rem;
    cursor: pointer;
    transition: color 0.2s;
    background: none;
    border: none;
    padding: 0;
    display: flex;
    align-items: center;
  }

  .field-icon:hover { color: var(--teal); }

  /* Options row */
  .form-options {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: -4px;
  }

  .remember-label {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-size: 0.88rem;
    color: #676f6f;
    user-select: none;
  }

  .custom-checkbox {
    width: 18px; height: 18px;
    border: 1.5px solid #676f6f;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: border-color 0.2s, background 0.2s;
    flex-shrink: 0;
  }

  .custom-checkbox.checked {
    background: var(--teal);
    border-color: var(--teal);
  }

  .custom-checkbox.checked::after {
    content: '';
    width: 6px; height: 6px;
    background: white;
    border-radius: 50%;
  }

  .forgot-link {
    font-size: 0.88rem;
    color: #227d80;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s;
  }

  .forgot-link:hover { color: var(--teal-dark); text-decoration: underline; }

  /* Sign in button */
  .btn-signin {
    width: 100%;
    padding: 15px;
    background: #d6c6f0;
    color: #676f6f;
    border: none;
    border-radius: 100px;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.25s, transform 0.15s, box-shadow 0.2s;
    letter-spacing: 0.01em;
    position: relative;
    overflow: hidden;
  }

  .btn-signin:hover {
    background: #bca8d4;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(198,184,216,0.45);
  }

  .btn-signin:active { transform: translateY(0); }

  .btn-signin.loading {
    pointer-events: none;
    color: transparent;
  }

  .btn-signin.loading::after {
    content: '';
    position: absolute;
    width: 20px; height: 20px;
    border: 2px solid rgba(0,0,0,0.2);
    border-top-color: var(--text-dark);
    border-radius: 50%;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    animation: spin 0.7s linear infinite;
  }

  @keyframes spin { to { transform: translate(-50%,-50%) rotate(360deg); } }

  .create-account {
    text-align: center;
    font-size: 0.88rem;
    color: #676f6f;
    margin-top: 4px;
  }

  .create-account a {
    color: #227d80;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s;
  }

  .create-account a:hover { color: var(--teal-dark); text-decoration: underline; }

  /* ── FOOTER ── */
  footer {
    background: var(--white);
    border-top: 1px solid var(--border);
    padding: 56px 80px 32px;
  }

  .footer-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1.5fr;
    gap: 48px;
    margin-bottom: 48px;
  }

  .footer-brand p {
    font-size: 0.88rem;
    color: var(--text-light);
    margin-top: 14px;
    line-height: 1.7;
    max-width: 220px;
  }

  .footer-col h4 {
    font-size: 0.75rem;
    font-weight: 700;
    color: var(--text-dark);
    text-transform: uppercase;
    letter-spacing: 0.1em;
    margin-bottom: 16px;
  }

  .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 10px; }

  .footer-col ul a {
    text-decoration: none;
    font-size: 0.9rem;
    color: var(--text-mid);
    transition: color 0.2s;
  }

  .footer-col ul a:hover { color: var(--teal); }

  .subscribe-row {
    display: flex;
    align-items: center;
    gap: 0;
    margin-top: 14px;
    border: 1.5px solid var(--border);
    border-radius: 100px;
    overflow: hidden;
    max-width: 280px;
  }

  .subscribe-row input {
    flex: 1;
    border: none;
    outline: none;
    padding: 10px 16px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.88rem;
    color: var(--text-dark);
    background: transparent;
  }

  .subscribe-row input::placeholder { color: #b0bec5; }

  .subscribe-btn {
    background: var(--teal);
    border: none;
    color: white;
    width: 38px; height: 38px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 3px;
    font-size: 0.85rem;
    transition: background 0.2s;
    flex-shrink: 0;
  }

  .subscribe-btn:hover { background: var(--teal-dark); }

  .footer-bottom {
    border-top: 1px solid var(--border);
    padding-top: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .footer-bottom p { font-size: 0.85rem; color: var(--text-light); }

  .footer-icons {
    display: flex;
    gap: 16px;
  }

  .footer-icons a {
    width: 34px; height: 34px;
    border: 1.5px solid var(--border);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-mid);
    text-decoration: none;
    font-size: 0.85rem;
    transition: border-color 0.2s, color 0.2s;
  }

  .footer-icons a:hover { border-color: var(--teal); color: var(--teal); }

  /* ── RESPONSIVE ── */
  @media (max-width: 820px) {
    nav { padding: 0 20px; }
    .nav-links { display: none; }
    .login-card {
      grid-template-columns: 1fr;
      padding: 36px 28px;
      gap: 32px;
    }
    .left-panel { order: 1; }
    .right-panel { order: 2; }
    .footer-grid { grid-template-columns: 1fr 1fr; gap: 32px; }
    footer { padding: 40px 24px 24px; }
  }

  @media (max-width: 500px) {
    .footer-grid { grid-template-columns: 1fr; }
    .left-headline { font-size: 1.8rem; }
  }
</style>
@endsection

@section('content')
<!-- PAGE BG -->

  <div class="page-bg">

    <!-- MAIN CARD -->
    <div class="login-card">

      <!-- LEFT -->
      <div class="left-panel">
        <h2 class="left-headline">
          Change your <em>thoughts</em> and you change your <em>world.</em>
        </h2>
        <p class="left-sub">Join thousands finding peace through mindfulness and guided wellness journeys.</p>

        <!-- Illustration -->
        <div class="illustration">
     <img src="{{ asset('public/assets/wellmindly/icons/login.png') }}">
        </div>
      </div>

      <!-- RIGHT -->
      <div class="right-panel">
        <div class="form-heading">
          <h1>Welcome <em>Back</em></h1>
          <p>Enter your credentials to access your sanctuary.</p>
        </div>

        <!-- Error Messages -->
                @if($errors->any())
                <div class="error-alert">
                    <ul class="error-list">
                        @foreach($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

        <form id="loginForm" action="{{route('admin.postlogin')}}" method="post">
		@csrf
          <div class="field-group">
            <label class="field-label" for="email">Email Address</label>
            <div class="field-wrap">
             <!-- <input type="email" id="email" name="email" class="field-input" placeholder="name@example.com" required> -->
			  <input type="email" 
                                   name="email" 
                                   id="email" 
                                   class="field-input" 
                                   placeholder="you@example.com"
                                   required
                                   value="{{ old('email') }}">
            </div>
          </div>

          <div class="field-group">
            <label class="field-label" for="password">Password</label>
            <div class="field-wrap">
              <!--<input type="password" id="password" name="password" class="field-input" placeholder="••••••••••" required>-->
			  <input type="password" 
                                   name="password" 
                                   id="password" 
                                   class="field-input" 
                                   placeholder="Enter your password"
                                   required>
              <button type="button" class="field-icon" id="togglePassword" aria-label="Toggle password">
                <i class="fas fa-eye"></i>
              </button>
            </div>
          </div>
		  
		   <input type="hidden" name="type" value="user">

          <div class="form-options">
            <label class="remember-label" id="rememberMe">
              <input type="checkbox" name="remember" hidden id="rememberInput">
              <div class="custom-checkbox"></div>
              Remember me
            </label>
            <a href="{{ route('forgetpassword.form') }}" class="forgot-link">Forgot Password?</a>
          </div>

          <button type="submit" class="btn-signin" id="submitBtn">Sign In</button>

          <p class="create-account">New to Mindly? <a href="{{ route('customer-registration-form') }}">Create Account</a></p>
        </form>
      </div>
	  
	  

    </div> 
  </div>
@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ===============================
       Password toggle
    =============================== */
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            this.innerHTML = type === 'password'
                ? '<i class="fas fa-eye"></i>'
                : '<i class="fas fa-eye-slash"></i>';
        });
    }

    /* ===============================
       Remember me (FIXED)
    =============================== */
    const rememberMe = document.getElementById('rememberMe');
    const emailInput = document.getElementById('email');

    if (rememberMe && emailInput) {
        const visualBox = rememberMe.querySelector('.custom-checkbox');
        const realCheckbox = rememberMe.querySelector('input[type="checkbox"]');

        // Restore saved email
        const savedEmail = localStorage.getItem('rememberedEmail');
        if (savedEmail) {
            emailInput.value = savedEmail;
            realCheckbox.checked = true;
            visualBox.classList.add('checked');
        }

        // Sync visual checkbox + storage
        realCheckbox.addEventListener('change', () => {
            visualBox.classList.toggle('checked', realCheckbox.checked);

            if (realCheckbox.checked && emailInput.value.trim() !== '') {
                localStorage.setItem('rememberedEmail', emailInput.value.trim());
            } else {
                localStorage.removeItem('rememberedEmail');
            }
        });
    }

    /* ===============================
       Form submit
    =============================== */
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');

    if (loginForm && submitBtn) {
        loginForm.addEventListener('submit', function (e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            if (!email || !password) {
                e.preventDefault();
                showError('Please fill in all required fields');
                return;
            }

            submitBtn.classList.add('loading');
            submitBtn.innerHTML = '';

            setTimeout(() => {
                document.querySelector('.login-form').style.display = 'none';
                document.getElementById('successAnimation').style.display = 'block';

                setTimeout(() => {
                    loginForm.submit();
                }, 2000);
            }, 1000);
        });
    }

    /* ===============================
       Social buttons
    =============================== */
    document.querySelectorAll('.social-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const provider = this.classList.contains('google') ? 'Google' : 'Facebook';
            showError(`${provider} login integration would be configured here.`);
        });
    });

    /* ===============================
       Error helper
    =============================== */
    function showError(message) {
        const existingError = document.querySelector('.error-alert');
        if (existingError) existingError.remove();

        const errorAlert = document.createElement('div');
        errorAlert.className = 'error-alert';
        errorAlert.innerHTML = `
            <ul class="error-list">
                <li><i class="fas fa-exclamation-circle"></i> ${message}</li>
            </ul>
        `;

        const loginHeader = document.querySelector('.form-heading');
        if (loginHeader) {
            loginHeader.parentNode.insertBefore(errorAlert, loginHeader.nextSibling);
        }

        errorAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    /* ===============================
       Email validation
    =============================== */
    if (emailInput) {
        emailInput.addEventListener('blur', function () {
            if (this.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value)) {
                this.style.borderColor = '#ef4444';
                this.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.1)';
            } else {
                this.style.borderColor = '';
                this.style.boxShadow = '';
            }
        });

        emailInput.focus();
    }

    /* ===============================
       Entry animation
    =============================== */
    setTimeout(() => {
        document.querySelectorAll('.form-group, .form-options, .submit-btn')
            .forEach((el, i) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity .5s ease, transform .5s ease';

                setTimeout(() => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, i * 100);
            });
    }, 300);

});
</script>