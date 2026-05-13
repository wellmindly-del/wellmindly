<?php $__env->startSection('title', 'Well Mindly – login'); ?>
<?php $__env->startSection('metadata'); ?>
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
    display: none;
    animation: slideIn 0.3s ease;
  }

  .error-alert.show { display: block; }

  @keyframes slideIn {
    from { opacity:0; transform:translateX(-10px); }
    to   { opacity:1; transform:translateX(0); }
  }

  /* Form */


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
    background: var(--lavender);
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

<style>
/* FONT */
@import url('https://fonts.googleapis.com/css2?family=Newsreader:wght@400;500;600&display=swap');

/* WRAPPER */
.uni-login-wrapper {
    min-height: auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* CARD */
.uni-login-card {
    width: 620px;
    background: #f9fafc;
    padding: 50px 40px;
    border-radius: 30px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

/* TITLE */
.uni-login-title {
    font-family: 'Newsreader', serif;
    font-size: 65px;
    font-weight: 300;
    margin-bottom: 20px;
    color: #222;
}

.uni-login-title span {
    font-style: italic;
    color: #1c6b68;
}

form{
	padding: 5px 70px;
}

/* FIELD */
.uni-field {
    text-align: left;
    margin-bottom: 18px;
}

.uni-field label {
    font-size: 13px;
    color: #555;
    display: block;
    margin-bottom: 6px;
}

.uni-field input {
    width: 100%;
    height: 48px;
    border-radius: 25px;
    border: 1px solid #ddd;
    padding: 0 18px;
	background: #f1f4f4;
    font-size: 14px;
    outline: none;
}

.uni-field input:focus {
    border-color: #1c6b68;
}

/* PASSWORD ICON */
.uni-password {
    position: relative;
}


.uni-eye {
    position: absolute;
    right: 15px;
    top: 38px;
    cursor: pointer;
    color: #999;
}

/* BUTTON */
.uni-btn {
    width: 180px;
    height: 44px;
    border-radius: 25px;
    background: #0f5e5b;
    color: #fff;
    border: none;
    margin-top: 10px;
    font-size: 14px;
    cursor: pointer;
}

.uni-btn:hover {
    background: #0c4c49;
}

/* FORGOT */
.uni-forgot {
    display: block;
    margin-top: 10px;
	font-weight: 500;
    font-size: 13px;
    color: #1c6b68;
    text-decoration: none;
}

/* IMAGE */
.uni-illustration {
    margin-top: 30px;
}

.uni-illustration img {
    width: 60%;
    opacity: 0.9;
	margin: auto;
}


/* MOBILE */
@media (max-width: 480px) {
    .uni-login-card {
        width: 90%;
        padding: 30px 20px;
    }

    .uni-login-title {
        font-size: 32px;
    }
}

/* existing same */
.custom-alert {
  position: relative;
  background: linear-gradient(135deg, #fee, #fff5f5);
  border-left: 4px solid #dc3545;
  border-radius: 10px;
  padding: 12px 35px 12px 15px;
  margin-bottom: 10px;
  color: #b91c1c;
  font-size: 0.9rem;
  box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

/* NEW animation apply */
.show-popup {
  animation: fadeInOut 4s forwards;
}

/* fade in + stay + fade out */
@keyframes fadeInOut {
  0% { opacity: 0; transform: translateY(-20px); }
  10% { opacity: 1; transform: translateY(0); }
  85% { opacity: 1; }
  100% { opacity: 0; transform: translateY(-20px); }
}

/* close button same */
.close-btn {
  position: absolute;
  top: 8px;
  right: 10px;
  border: none;
  background: none;
  font-size: 14px;
  cursor: pointer;
  color: #b91c1c;
}

.close-btn:hover {
  color: #7f1d1d;
}

/* icon */
.custom-alert::before {
  content: '⚠';
  margin-right: 8px;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<!-- PAGE BG -->
<?php if($errors->any()): ?>
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="custom-alert error show-popup" role="alert">
                <?php echo e($error); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php endif; ?>
  <div class="page-bg">

    <!-- MAIN CARD -->
<div class="uni-login-wrapper">

  <div class="uni-login-card">

    <!-- Title -->
    <h1 class="uni-login-title">
      <span>University</span> Login
    </h1>

    <!-- Form -->
    <form method="POST" action="<?php echo e(route('university.login.submit')); ?>">
          <?php echo csrf_field(); ?>
      <!-- Email -->
      <div class="uni-field">
        <label>Email Address</label>
        <input type="email" placeholder="Email Address" required
		name="email" 
		id="email" 
		value="<?php echo e(old('email')); ?>">
      </div>

      <!-- Password -->
      <div class="uni-field uni-password">
        <label>Password</label>
        <input type="password" placeholder="Password" required
		name="password"  id="password" >
        <i class="fas fa-eye uni-eye" id="toggleIcon"></i>
      </div>

      <!-- Button -->
      <button type="submit" class="uni-btn">Log in</button>

      <!-- Forgot -->
      <a href="<?php echo e(route('university.forgot-password')); ?>" class="uni-forgot">Forgot Password?</a>

    </form>

    <!-- Illustration -->
    <div class="uni-illustration">
      <img src="<?php echo e(asset('public/assets/wellmindly/icons/ulogin.png')); ?>">
    </div> 

  </div>

</div>
  </div>
<?php $__env->stopSection(); ?>
<script>
// Toggle Password Visibility
document.addEventListener('DOMContentLoaded', function() {
    const toggleIcon = document.getElementById('toggleIcon');
    const passwordInput = document.getElementById('password');

    if (toggleIcon && passwordInput) {
        toggleIcon.addEventListener('click', function() {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;

            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
});

// Auto-dismiss alerts
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.custom-alert');

    alerts.forEach(alert => {
        setTimeout(() => {
			alert.style.transition = 'opacity 0.3s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});
</script>

<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\therpy\resources\views/university/auth/login.blade.php ENDPATH**/ ?>