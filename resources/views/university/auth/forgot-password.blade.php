@extends('ftemplate.layout')
@section('title') Forgot Password - Mindly @endsection

@section('main')

<div class="forgot-password-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="forgot-card">
                    {{-- LOGO --}}
                    <div class="text-center mb-4">
                        <img src="{{ asset('public/assets/img/mindly_logo.png') }}" alt="Mindly Logo" style="height:48px;">
                    </div>
                    
                    {{-- TITLE --}}
                    <h4 class="text-center fw-bold mb-2">Forgot Password</h4>
                    <p class="text-center text-muted small mb-4">
                        Enter your registered email to receive an OTP
                    </p>
                    
                    {{-- ERROR --}}
                    @if ($errors->any())
                        <div class="alert alert-danger text-center py-2 small mb-4" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    
                    {{-- SUCCESS --}}
                    @if (session('success'))
                        <div class="alert alert-success text-center py-2 small mb-4" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    
                    {{-- FORGOT PASSWORD FORM --}}
                    <form method="POST" action="{{ route('university.send-otp') }}">
                        @csrf
                        				                            <label for="password" class="form-label fw-medium text-secondary small">
                                Email Address
                            </label>
                        <div class=" mb-4">
                            <input type="email" 
                                   name="email" 
                                   class="form-control form-control-lg" 
                                   id="email" 
                                   placeholder="Email address"
                                   value="{{ old('email') }}"
                                   required>
                        </div>
                        
                        <button type="submit" class="btn btn-gradient w-100 py-3 fw-semibold">
                            Send OTP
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
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.forgot-password-section {
    width: 100%;
    padding: 3rem 0;
}

.forgot-card {
    background: white;
    padding: 3rem 2.5rem;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
	margin-top:80px;
}

.form-control-lg {
    height: 56px;
    font-size: 1rem;
	background:white;
	color:black;
}

.form-floating > .form-control-lg {
    padding-top: 1.625rem;
    padding-bottom: .625rem;
}

.form-floating > label {
    padding: 1rem 0.75rem;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
	background: #9fecf4;
	color:black;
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

@media (max-width: 768px) {
    .forgot-card {
        padding: 2rem 1.5rem;
        margin: 0 1rem;
    }
    
    .forgot-password-section {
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