@extends('ftemplate.layout')
@section('title') Sign Consent @endsection

@section('metadata')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:wght@700;900&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
}

.signature-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
    padding: 3rem 1.5rem;
    position: relative;
    overflow: hidden;
	margin-top:80px;
}

/* Subtle grid pattern */
.grid-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
    background-size: 40px 40px;
    opacity: 0.5;
}

/* Floating elements */
.float-shape {
    position: absolute;
    border-radius: 50%;
    opacity: 0.15;
    filter: blur(60px);
    animation: float-gentle 15s ease-in-out infinite;
}

.shape-1 {
    width: 300px;
    height: 300px;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    top: 10%;
    left: -150px;
}

.shape-2 {
    width: 250px;
    height: 250px;
    background: linear-gradient(135deg, #10b981, #06b6d4);
    bottom: 10%;
    right: -125px;
    animation-delay: 5s;
}

@keyframes float-gentle {
    0%, 100% { transform: translate(0, 0) scale(1); }
    50% { transform: translate(30px, -30px) scale(1.1); }
}

.signature-container {
    max-width: 900px;
    margin: 0 auto;
    position: relative;
    z-index: 10;
}

/* Success alert */
.alert-success-custom {
    background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
    border: 2px solid #10b981;
    border-radius: 16px;
    padding: 1.25rem 1.5rem;
    margin-bottom: 2rem;
    color: #065f46;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    animation: alert-slide 0.5s ease-out;
}

@keyframes alert-slide {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.signature-card {
    background: rgba(255, 255, 255, 0.06);
    backdrop-filter: blur(20px);
    border-radius: 32px;
    padding: 3rem;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 
        0 25px 50px rgba(0, 0, 0, 0.5),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
    animation: card-reveal 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes card-reveal {
    from {
        opacity: 0;
        transform: translateY(40px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Header section */
.card-header {
    text-align: center;
    margin-bottom: 2.5rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid rgba(255, 255, 255, 0.1);
}

.header-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 1.5rem;
    background: linear-gradient(135deg, #3b82f6, #8b5cf6);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    box-shadow: 0 10px 30px rgba(59, 130, 246, 0.4);
}

.card-title {
    font-family: 'Fraunces', serif;
    font-size: 2.5rem;
    font-weight: 900;
    color: #ffffff;
    margin-bottom: 0.75rem;
    line-height: 1.2;
}

.card-subtitle {
    font-size: 1rem;
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* Terms list */
.terms-list {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 20px;
    padding: 1.75rem;
    margin-bottom: 2.5rem;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.terms-list ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.terms-list li {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 0.875rem 0;
    color: rgba(255, 255, 255, 0.85);
    font-size: 0.9375rem;
    line-height: 1.6;
}

.terms-list li::before {
    content: '✓';
    color: #10b981;
    font-weight: bold;
    font-size: 1.125rem;
    flex-shrink: 0;
}

/* Form fields */
.form-section {
    margin-bottom: 2rem;
}

.form-label {
    display: block;
    font-size: 0.9375rem;
    font-weight: 700;
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.form-input {
    width: 100%;
    padding: 1.125rem 1.5rem;
    font-size: 1rem;
    font-family: 'DM Sans', sans-serif;
    background: rgba(255, 255, 255, 0.08);
    border: 2px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    color: #ffffff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.form-input::placeholder {
    color: rgba(255, 255, 255, 0.4);
}

.form-input:focus {
    outline: none;
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(59, 130, 246, 0.5);
    box-shadow: 
        0 0 0 4px rgba(59, 130, 246, 0.15),
        0 8px 20px rgba(59, 130, 246, 0.2);
    transform: translateY(-2px);
}

/* Signature pad */
.signature-section {
    margin-bottom: 2rem;
}

.signature-wrapper {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    padding: 1rem;
    border: 3px dashed rgba(59, 130, 246, 0.3);
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.signature-wrapper:hover {
    border-color: rgba(59, 130, 246, 0.6);
    box-shadow: 0 8px 20px rgba(59, 130, 246, 0.2);
}

#signaturePad {
    width: 100%;
    height: 180px;
    cursor: crosshair;
    border-radius: 12px;
    background: #ffffff;
    display: block;
}

.signature-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 1rem;
    padding: 0 0.5rem;
}

.signature-hint {
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.6);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.hint-icon {
    font-size: 1rem;
}

.clear-button {
    padding: 0.625rem 1.5rem;
    font-size: 0.875rem;
    font-weight: 700;
    color: #ef4444;
    background: rgba(239, 68, 68, 0.1);
    border: 2px solid rgba(239, 68, 68, 0.3);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.clear-button:hover {
    background: rgba(239, 68, 68, 0.2);
    border-color: rgba(239, 68, 68, 0.5);
    transform: translateY(-2px);
}

/* Submit button */
.submit-container {
    text-align: center;
    margin-top: 2.5rem;
    padding-top: 2rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.submit-button {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1.25rem 3rem;
    font-size: 1.125rem;
    font-weight: 700;
    font-family: 'DM Sans', sans-serif;
    color: #ffffff;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
    border-radius: 16px;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 
        0 10px 30px rgba(16, 185, 129, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.2);
    position: relative;
    overflow: hidden;
}

.submit-button::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.25);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.submit-button:hover::before {
    width: 400px;
    height: 400px;
}

.submit-button:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 
        0 15px 40px rgba(16, 185, 129, 0.5),
        inset 0 1px 0 rgba(255, 255, 255, 0.3);
}

.submit-button:active {
    transform: translateY(-2px) scale(1);
}

.submit-icon {
    font-size: 1.25rem;
}

/* Security badge */
.security-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin-top: 1.5rem;
    padding: 0.75rem 1.25rem;
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.3);
    border-radius: 50px;
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.8);
}

.badge-icon {
    font-size: 1rem;
}

@media (max-width: 768px) {
    .signature-page {
        padding: 2rem 1rem;
    }
    
    .signature-card {
        padding: 2rem 1.5rem;
    }
    
    .card-title {
        font-size: 2rem;
    }
    
    #signaturePad {
        height: 150px;
    }
    
    .submit-button {
        padding: 1rem 2rem;
        font-size: 1rem;
    }
}

@media (max-width: 480px) {
    .card-title {
        font-size: 1.75rem;
    }
    
    .signature-controls {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .clear-button {
        width: 100%;
    }
}
</style>
@endsection

@section('main')
<div class="signature-page">
    <!-- Background effects -->
    <div class="grid-overlay"></div>
    <div class="float-shape shape-1"></div>
    <div class="float-shape shape-2"></div>
    
    <div class="signature-container">
        @if(session('success'))
            <div class="alert-success-custom">
                ✓ {{ session('success') }}
            </div>
        @endif
        
        <div class="signature-card">
            <div class="card-header">
                <div class="header-icon">📝</div>
                <h2 class="card-title">Digital Wellbeing Consent Form</h2>
                <p class="card-subtitle">Please review and sign to proceed</p>
            </div>
            
            <div class="terms-list">
                <ul>
                    <li>You understand this is a non-clinical digital wellbeing support programme</li>
                    <li>You understand its limitations and exclusions</li>
                    <li>You voluntarily agree to participate under the terms described above</li>
                </ul>
            </div>
            
            <form method="POST" action="{{ route('consent.store') }}">
                @csrf
                
                <!-- Full Name -->
                <div class="form-section">
                    <label class="form-label">Full Name</label>
                    <input 
                        type="text" 
                        name="full_name" 
                        class="form-input"
                        placeholder="Enter your full name"
                        value="{{ session('temp_user.name') }}" 
                        required
                    >
                </div>
                
                <!-- Signature -->
                <div class="form-section signature-section">
                    <label class="form-label">Digital Signature</label>
                    <div class="signature-wrapper">
                        <canvas id="signaturePad"></canvas>
                    </div>
                    <div class="signature-controls">
                        <span class="signature-hint">
                            <span class="hint-icon">✍️</span>
                            <span>Sign above using mouse or touch</span>
                        </span>
                        <button 
                            type="button" 
                            class="clear-button"
                            onclick="clearSignature()">
                            Clear Signature
                        </button>
                    </div>
                    <input type="hidden" name="signature" id="signatureInput">
                </div>
                
                <!-- Date -->
                <div class="form-section">
                    <label class="form-label">Date</label>
                    <input 
                        type="date" 
                        name="signature_date" 
                        class="form-input" 
                        required
                    >
                </div>
                
                <!-- Submit -->
                <div class="submit-container">
                    <button type="submit" class="submit-button">
                        <span class="submit-icon">✔</span>
                        <span>Submit Consent</span>
                    </button>
                    
                    <div class="security-badge">
                        <span class="badge-icon">🔒</span>
                        <span>Your signature is encrypted and secure</span>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const canvas = document.getElementById('signaturePad');
const signaturePad = new SignaturePad(canvas);

function resizeCanvas() {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = 180 * ratio;
    canvas.getContext("2d").scale(ratio, ratio);
    signaturePad.clear();
}

window.addEventListener("resize", resizeCanvas);
resizeCanvas();

function clearSignature() {
    signaturePad.clear();
}

document.querySelector("form").addEventListener("submit", function(e) {
    if (signaturePad.isEmpty()) {
        alert("Please provide your signature before submitting.");
        e.preventDefault();
        return;
    }
    document.getElementById("signatureInput").value = signaturePad.toDataURL();
});
</script>
@endsection