@extends('ftemplate.layout')
@section('title') Verify OTP - Mindly @endsection

@section('main')

<div class="otp-verification-section">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="otp-card mt-5">
                    {{-- LOGO --}}
                    <div class="text-center mb-4">
                        <img src="{{ asset('public/assets/img/mindly_logo.png') }}" alt="Mindly Logo" style="height:48px;">
                    </div>
                    
                    {{-- TITLE --}}
                    <h4 class="text-center fw-bold mb-2">Two-Factor Authentication</h4>
                    <p class="text-center text-muted small mb-4">
                        Enter the 6-digit OTP sent to your registered email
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
                    
                    {{-- OTP FORM --}}
                    <form method="POST" action="{{ route('university.otp.verify') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <input type="text" 
                                   name="otp" 
                                   id="otp"
                                   maxlength="6"
                                   inputmode="numeric"
                                   autocomplete="one-time-code"
                                   class="form-control form-control-lg text-center otp-input" 
                                   placeholder="••••••"
                                   required
                                   pattern="[0-9]{6}">
                        </div>
                        
                        <button type="submit" class="btn btn-gradient w-100 py-3 fw-semibold">
                            Verify OTP
                        </button>
                    </form>
                    
                    {{-- RESEND --}}
                    <div class="text-center mt-4">
                        <p class="small text-muted mb-2">Didn't receive OTP?</p>
                        <form method="POST" action="{{ route('university.otp.resend') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link text-decoration-none p-0 fw-semibold small">
                                Resend OTP
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.otp-verification-section {
       background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(79, 70, 229, 0.9) 100%),
                    url('https://therapy.webvire.com/public/Business/brokers-hero.png?v=1');
					        background-size: cover;
        background-position: center;
    min-height: 100vh;
    padding: 2rem 0;
}

.otp-card {
    background: white;
    padding: 3rem 2.5rem;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    animation: fadeIn 0.5s ease-in;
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
    border-radius: 12px;
		background:white;
	color:black;
	
}

.otp-input {
    letter-spacing: 1.5rem;
    font-size: 1.75rem;
    font-weight: 600;
    color: #333;
    padding-left: 1rem;
}

.otp-input::placeholder {
    letter-spacing: 0.8rem;
    color: #cbd5e0;
}

.otp-input:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
		background: #9fecf4;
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

.btn-link {
    color: #667eea;
    font-size: 0.9rem;
}

.btn-link:hover {
    color: #764ba2;
}

.alert {
    border-radius: 10px;
}

@media (max-width: 768px) {
    .otp-card {
        padding: 2rem 1.5rem;
        margin: 0 1rem;
    }
    
    .otp-input {
        font-size: 1.5rem;
        letter-spacing: 1.2rem;
        padding-left: 0.5rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const otpInput = document.getElementById('otp');
    
    if (otpInput) {
        // Auto-focus on load
        otpInput.focus();
        
        // Only allow numbers
        otpInput.addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
        // Optional: Auto-submit when 6 digits entered
        otpInput.addEventListener('input', function(e) {
            if (this.value.length === 6) {
                // Uncomment to enable auto-submit
                // this.form.submit();
            }
        });
    }
    
    // Auto-dismiss alerts after 5 seconds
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