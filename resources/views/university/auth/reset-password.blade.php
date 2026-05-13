@extends('ftemplate.layout')
@section('title') Reset Password - Mindly @endsection

@section('main')

<div class="reset-password-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="reset-card">
                    {{-- LOGO --}}
                    <div class="text-center mb-4">
                        <img src="{{ asset('public/assets/img/mindly_logo.png') }}" alt="Mindly Logo" style="height:48px;">
                    </div>
                    
                    {{-- TITLE --}}
                    <h4 class="text-center fw-bold mb-2">Reset Password</h4>
                    <p class="text-center text-muted small mb-4">
                        Enter your new password
                    </p>
                    
                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small mb-4" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    {{-- RESET PASSWORD FORM --}}
                    <form method="POST" action="{{ route('university.reset-password.submit') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        
                        {{-- NEW PASSWORD --}}
                        <div class="mb-4">
                            <label for="password" class="form-label fw-medium text-secondary small">
                                New Password
                            </label>
                            <div class="position-relative">
                                <input type="password" 
                                       name="password" 
                                       id="password"
                                       class="form-control form-control-lg pe-5" 
                                       placeholder="Enter new password"
                                       required>
                                <i class="bi bi-eye toggle-password" data-target="password"></i>
                            </div>
                        </div>
                        
                        {{-- CONFIRM PASSWORD --}}
                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-medium text-secondary small">
                                Confirm Password
                            </label>
                            <div class="position-relative">
                                <input type="password" 
                                       name="password_confirmation" 
                                       id="password_confirmation"
                                       class="form-control form-control-lg pe-5" 
                                       placeholder="Confirm new password"
                                       required>
                                <i class="bi bi-eye toggle-password" data-target="password_confirmation"></i>
                            </div>
                        </div>
                        
                        {{-- BUTTON --}}
                        <button type="submit" class="btn btn-gradient w-100 py-3 fw-semibold mt-2">
                            Reset Password
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('university.login') }}" class="text-decoration-none small">
                            ← Back to Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('stylesheet')
<style>
main {
    min-height: 70vh;
    display: flex;
    align-items: center;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(79, 70, 229, 0.9) 100%),
                    url('https://therapy.webvire.com/public/Business/brokers-hero.png?v=1');
					        background-size: cover;
        background-position: center;
}

.reset-password-section {
    width: 100%;
    padding: 3rem 0;
}

.reset-card {
    background: white;
    padding: 3rem 2.5rem;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: fadeIn 0.5s ease-in;
	margin-top: 80px;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-control-lg {
    height: 56px;
    font-size: 1rem;
    border-radius: 12px;
	background:white;
	color:black;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
	background: #9fecf4;
	color:black;
}

.toggle-password {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #6c757d;
    font-size: 1.2rem;
    z-index: 10;
    transition: color 0.3s;
}

.toggle-password:hover {
    color: #495057;
}

.btn-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    border-radius: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.btn-gradient:hover {
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    color: white;
}

.alert {
    border-radius: 10px;
}

.alert ul {
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .reset-card {
        padding: 2rem 1.5rem;
        margin: 0 1rem;
    }
    
    .reset-password-section {
        padding: 2rem 0;
    }
    
    main {
        min-height: 60vh;
    }
}
</style>
@endsection

@section('jsscript')
<script>
// Toggle Password Visibility
document.querySelectorAll('.toggle-password').forEach(icon => {
    icon.addEventListener('click', function() {
        const targetId = this.getAttribute('data-target');
        const passwordInput = document.getElementById(targetId);
        
        const type = passwordInput.type === 'password' ? 'text' : 'password';
        passwordInput.type = type;
        
        // Toggle icon
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });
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
</script>
@endsection