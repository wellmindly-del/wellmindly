@extends('ftemplate.layout')
@section('title') Verify OTP - Mindly @endsection

@section('main')

<div class="verify-otp-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="verify-card">
                    {{-- LOGO --}}
                    <div class="text-center mb-4">
                        <img src="{{ asset('public/assets/img/mindly_logo.png') }}" alt="Mindly Logo" style="height:48px;">
                    </div>
                    
                    {{-- TITLE --}}
                    <h4 class="text-center fw-bold mb-2">Verify OTP</h4>
                    <p class="text-center text-muted small mb-4">
                        Enter the 6-digit OTP sent to your email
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
                    
                    {{-- VERIFY OTP FORM --}}
                    <form method="POST" action="{{ route('university.verify-otp.submit') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">
                        
                        {{-- OTP INPUT --}}
                        <div class="mb-4">
                            <label for="otp" class="form-label fw-medium text-secondary small">
                                Enter OTP
                            </label>
                            <input type="text" 
                                   name="otp" 
                                   id="otp"
                                   maxlength="6"
                                   class="form-control form-control-lg text-center otp-input" 
                                   placeholder="000000"
                                   required
                                   pattern="[0-9]{6}"
                                   inputmode="numeric">
                        </div>
                        
                        {{-- BUTTON --}}
                        <button type="submit" class="btn btn-gradient w-100 py-3 fw-semibold mt-2">
                            Verify OTP
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="small text-muted mb-2">Didn't receive the code?</p>
                        <a href="{{ route('university.forgot-password') }}" class="text-decoration-none small fw-semibold">
                            Resend OTP
                        </a>
                    </div>
                    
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

.verify-otp-section {
    width: 100%;
    padding: 3rem 0;
}

.verify-card {
    background: white;
    padding: 3rem 2.5rem;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: fadeIn 0.5s ease-in;
	margin-top:80px;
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

.form-control{
    height: 56px;
    font-size: 1rem;
	background:white;
	color:black;
}


.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
	background: #9fecf4;
	
}

.form-control-lg {
    height: 56px;
    font-size: 1rem;
    border-radius: 12px;
}

.otp-input {
    letter-spacing: 0.5rem;
    font-size: 1.5rem;
    font-weight: 600;
    color: #333;
}

.otp-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
	color:black;
}

/* Remove number input arrows */
.otp-input::-webkit-outer-spin-button,
.otp-input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.otp-input[type=number] {
    -moz-appearance: textfield;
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
    .verify-card {
        padding: 2rem 1.5rem;
        margin: 0 1rem;
    }
    
    .verify-otp-section {
        padding: 2rem 0;
    }
    
    main {
        min-height: 60vh;
    }
    
    .otp-input {
        font-size: 1.25rem;
        letter-spacing: 0.4rem;
    }
}
</style>
@endsection

@section('jsscript')
<script>
// Auto-focus on OTP input
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp');
    if (otpInput) {
        otpInput.focus();
    }
    
    // Only allow numbers
    otpInput.addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
    
    // Auto-submit when 6 digits entered (optional)
    otpInput.addEventListener('input', function(e) {
        if (this.value.length === 6) {
            // Uncomment next line to auto-submit
            // this.form.submit();
        }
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