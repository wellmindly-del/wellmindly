<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Successful - Mindly Therapy Sessions</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
* { 
  box-sizing: border-box; 
  margin: 0;
  padding: 0;
}

body {
  font-family: "Inter", sans-serif;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
  position: relative;
  overflow-x: hidden;
}

body::before {
  content: '';
  position: fixed;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
  animation: float 20s ease-in-out infinite;
  pointer-events: none;
}

@keyframes float {
  0%, 100% { transform: translate(0, 0) rotate(0deg); }
  50% { transform: translate(30px, 30px) rotate(180deg); }
}

.floating-shape {
  position: fixed;
  border-radius: 50%;
  opacity: 0.1;
  pointer-events: none;
}

.shape-1 {
  width: 300px;
  height: 300px;
  background: #fff;
  top: 10%;
  left: 5%;
  animation: floatShape 15s ease-in-out infinite;
}

.shape-2 {
  width: 200px;
  height: 200px;
  background: #fff;
  bottom: 10%;
  right: 10%;
  animation: floatShape 12s ease-in-out infinite reverse;
}

.shape-3 {
  width: 150px;
  height: 150px;
  background: #fff;
  top: 50%;
  right: 5%;
  animation: floatShape 18s ease-in-out infinite;
}

@keyframes floatShape {
  0%, 100% { transform: translateY(0) scale(1); }
  50% { transform: translateY(-30px) scale(1.1); }
}

.container {
  background: #fff;
  border-radius: 24px;
  overflow: hidden;
  box-shadow: 0 25px 80px rgba(0,0,0,0.25);
  width: 100%;
  max-width: 650px;
  position: relative;
  z-index: 10;
  animation: slideUp 0.6s ease-out;
}

@keyframes slideUp {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Success Header */
.success-header {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  padding: 3rem 2rem;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.success-header::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -50%;
  width: 100%;
  height: 100%;
  background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
  pointer-events: none;
}

.success-icon {
  width: 90px;
  height: 90px;
  background: rgba(255,255,255,0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 1.5rem;
  animation: pulse 2s ease-in-out infinite;
  backdrop-filter: blur(10px);
}

@keyframes pulse {
  0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
  50% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(255,255,255,0); }
}

.success-icon svg {
  width: 50px;
  height: 50px;
  color: #fff;
}

.success-header h1 {
  color: #fff;
  font-size: 1.75rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.success-header p {
  color: rgba(255,255,255,0.9);
  font-size: 1rem;
  max-width: 400px;
  margin: 0 auto;
  line-height: 1.6;
}

/* Content Section */
.content {
  padding: 2.5rem;
}

.logo-wrapper {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 12px;
  margin-bottom: 2rem;
}

.logo-wrapper img {
  width: auto;
  height: 50px;
  border-radius: 12px;
}

/* Booking Confirmation Card */
.confirmation-card {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 16px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  color: #fff;
  position: relative;
  overflow: hidden;
}

.confirmation-card::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -50%;
  width: 100%;
  height: 100%;
  background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
  pointer-events: none;
}

.confirmation-card h3 {
  font-size: 0.85rem;
  font-weight: 500;
  opacity: 0.9;
  margin-bottom: 0.5rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.confirmation-card .booking-id {
  font-size: 1.1rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 8px;
}

.confirmation-card .booking-id svg {
  width: 20px;
  height: 20px;
}

/* Details Grid */
.details-section {
  background: #f8fafc;
  border-radius: 16px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  border: 1px solid #e5e7eb;
}

.details-section h3 {
  font-size: 1rem;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 1rem;
  display: flex;
  align-items: center;
  gap: 8px;
}

.details-section h3 svg {
  width: 20px;
  height: 20px;
  color: #667eea;
}

.detail-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}

.detail-item {
  background: #fff;
  border-radius: 12px;
  padding: 14px;
  border: 1px solid #e5e7eb;
  transition: all 0.2s ease;
}

.detail-item:hover {
  border-color: #667eea;
  box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
}

.detail-item.full-width {
  grid-column: span 2;
}

.detail-item .label {
  font-size: 0.75rem;
  color: #9ca3af;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 4px;
}

.detail-item .value {
  font-size: 0.95rem;
  font-weight: 600;
  color: #1f2937;
  display: flex;
  align-items: center;
  gap: 6px;
}

.detail-item .value svg {
  width: 16px;
  height: 16px;
  color: #667eea;
}

/* Payment Badge */
.payment-badge {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  color: #fff;
  padding: 16px;
  border-radius: 12px;
  text-align: center;
  grid-column: span 2;
}

.payment-badge .label {
  font-size: 0.8rem;
  opacity: 0.9;
  margin-bottom: 4px;
  color: rgba(255,255,255,0.9);
}

.payment-badge .amount {
  font-size: 1.75rem;
  font-weight: 800;
  color: #fff;
}

/* Therapist Info */
.therapist-info {
  background: #fff;
  border-radius: 16px;
  padding: 1.25rem;
  margin-bottom: 1.5rem;
  border: 2px solid #e5e7eb;
  display: flex;
  align-items: center;
  gap: 16px;
}

.therapist-avatar {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.therapist-avatar svg {
  width: 30px;
  height: 30px;
  color: #fff;
}

.therapist-details h4 {
  font-size: 1rem;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 4px;
}

.therapist-details p {
  font-size: 0.85rem;
  color: #6b7280;
  margin: 0;
}

.therapist-details .specialization {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  background: #f3f4f6;
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 0.8rem;
  color: #667eea;
  font-weight: 500;
  margin-top: 6px;
}

/* Action Buttons */
.action-buttons {
  display: flex;
  gap: 12px;
  margin-bottom: 1.5rem;
}

.btn {
  flex: 1;
  padding: 16px 24px;
  border-radius: 14px;
  font-size: 1rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  text-decoration: none;
  border: none;
}

.btn svg {
  width: 20px;
  height: 20px;
}

.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
  position: relative;
  overflow: hidden;
}

.btn-primary::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s ease;
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 40px rgba(102, 126, 234, 0.5);
}

.btn-primary:hover::before {
  left: 100%;
}

.btn-secondary {
  background: #fff;
  color: #667eea;
  border: 2px solid #667eea;
}

.btn-secondary:hover {
  background: #f8fafc;
  transform: translateY(-2px);
}

/* What's Next Section */
.whats-next {
  background: #f8fafc;
  border-radius: 16px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  border: 1px solid #e5e7eb;
}

.whats-next h3 {
  font-size: 1rem;
  font-weight: 600;
  color: #1f2937;
  margin-bottom: 1rem;
  display: flex;
  align-items: center;
  gap: 8px;
}

.whats-next h3 svg {
  width: 20px;
  height: 20px;
  color: #667eea;
}

.next-steps {
  list-style: none;
}

.next-steps li {
  display: flex;
  align-items: flex-start;
  gap: 12px;
  padding: 12px 0;
  color: #4b5563;
  font-size: 0.95rem;
  border-bottom: 1px solid #e5e7eb;
}

.next-steps li:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.step-number {
  width: 28px;
  height: 28px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  color: #fff;
  font-size: 0.85rem;
  font-weight: 600;
}

.step-content strong {
  color: #1f2937;
  display: block;
  margin-bottom: 2px;
}

/* Support Section */
.support-section {
  text-align: center;
  padding-top: 1.5rem;
  border-top: 1px solid #e5e7eb;
}

.support-section p {
  font-size: 0.9rem;
  color: #6b7280;
  margin-bottom: 12px;
}

.support-links {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20px;
}

.support-links a {
  display: flex;
  align-items: center;
  gap: 6px;
  color: #667eea;
  text-decoration: none;
  font-size: 0.9rem;
  font-weight: 500;
  transition: all 0.2s ease;
}

.support-links a:hover {
  color: #764ba2;
}

.support-links a svg {
  width: 18px;
  height: 18px;
}

/* Trust Indicators */
.trust-indicators {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20px;
  margin-top: 1.5rem;
  padding-top: 1.5rem;
  border-top: 1px solid #e5e7eb;
}

.trust-item {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 0.8rem;
  color: #6b7280;
}

.trust-item svg {
  width: 16px;
  height: 16px;
  color: #10b981;
}

/* Confetti Animation */
.confetti {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  z-index: 1000;
  overflow: hidden;
}

.confetti-piece {
  position: absolute;
  width: 10px;
  height: 10px;
  background: #667eea;
  animation: confetti-fall 3s ease-out forwards;
}

.confetti-piece:nth-child(2n) { background: #10b981; }
.confetti-piece:nth-child(3n) { background: #f59e0b; }
.confetti-piece:nth-child(4n) { background: #ef4444; }
.confetti-piece:nth-child(5n) { background: #764ba2; }

@keyframes confetti-fall {
  0% {
    opacity: 1;
    transform: translateY(-100px) rotate(0deg);
  }
  100% {
    opacity: 0;
    transform: translateY(100vh) rotate(720deg);
  }
}

/* Responsive */
@media (max-width: 600px) {
  body { padding: 20px; align-items: flex-start; }
  
  .container { border-radius: 20px; }
  
  .success-header { padding: 2rem 1.5rem; }
  .success-header h1 { font-size: 1.5rem; }
  
  .content { padding: 1.5rem; }
  
  .detail-grid { grid-template-columns: 1fr; }
  .detail-item.full-width { grid-column: span 1; }
  .payment-badge { grid-column: span 1; }
  
  .action-buttons { flex-direction: column; }
  
  .therapist-info { flex-direction: column; text-align: center; }
  
  .support-links { flex-direction: column; gap: 12px; }
  
  .trust-indicators { flex-direction: column; gap: 10px; }
  
  .floating-shape { display: none; }
}
</style>
</head>
<body>

<!-- Floating Shapes -->
<div class="floating-shape shape-1"></div>
<div class="floating-shape shape-2"></div>
<div class="floating-shape shape-3"></div>

<!-- Confetti Container -->
<div class="confetti" id="confetti"></div>

<div class="container">
  <!-- Success Header -->
  <div class="success-header">
    <div class="success-icon">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
      </svg>
    </div>
    <h1>Payment Successful!</h1>
    <p>Your therapy session has been confirmed. <br> A confirmation email has been sent to your inbox.</p>
  </div>

  <!-- Content -->
  <div class="content">
    <!-- Logo -->
    <div class="logo-wrapper">
      <img src="{{url('public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png')}}" alt="Mindly Logo">
    </div>

    <!-- Booking Confirmation -->
    <div class="confirmation-card">
      <h3>Booking Confirmation</h3>
      <div class="booking-id">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Payment ID: {{$stripeTransaction->stripe_id ?? 'pay_LqZ1yT0ABCDE'}}
      </div>
    </div>

    <!-- Therapist Info -->
    <div class="therapist-info">
      <div class="therapist-avatar">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
      </div>
      <div class="therapist-details">
        <h4>Dr. {{$therapist['first_name']??''}} {{$therapist['middle_name']??''}} {{$therapist['last_name']??''}}</h4>
        <p>Your Therapist</p>
        <span class="specialization">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
          </svg>
          {{$therapist['specialization'] ?? 'Licensed Therapist'}}
        </span>
      </div>
    </div>

    <!-- Session Details -->
    @php $timedata = parseTimeSlots($booking->meeting_slot); @endphp
    @php
      $currency = $booking->currency ?? 'INR';
      $currencySymbol = get_currency_symbole($currency);
    @endphp

    <div class="details-section">
      <h3>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Session Details
      </h3>
      
      <div class="detail-grid">
        <div class="detail-item">
          <div class="label">Your Name</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            {{$userdata['full_name'] ?? 'Guest'}}
          </div>
        </div>

        <div class="detail-item">
          <div class="label">Email</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            {{$userdata['email'] ?? '-'}}
          </div>
        </div>
        
        <div class="detail-item">
          <div class="label">Session Date</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            {{$booking->meeting_date}}
          </div>
        </div>
        
        <div class="detail-item">
          <div class="label">Duration</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{$timedata['total_time']}} minutes
          </div>
        </div>
        
        <div class="detail-item full-width">
          <div class="label">Time Slot</div>
          <div class="value">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{$timedata['start_time']}} - {{$timedata['end_time']}}
          </div>
        </div>
        
        <div class="payment-badge">
          <div class="label">Amount Paid</div>
          <div class="amount">{{$currencySymbol}}{{number_format($stripeTransaction->amount ?? $therapist['fee'], 2)}}</div>
        </div>
      </div>
    </div>

    <!-- What's Next -->
    <div class="whats-next">
      <h3>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
        </svg>
        What's Next?
      </h3>
      <ul class="next-steps">
        <li>
          <span class="step-number">1</span>
          <div class="step-content">
            <strong>Check Your Email</strong>
            You'll receive a confirmation email with session details and joining link.
          </div>
        </li>
        <li>
          <span class="step-number">2</span>
          <div class="step-content">
            <strong>Prepare for Your Session</strong>
            Find a quiet, private space where you feel comfortable talking.
          </div>
        </li>
        <li>
          <span class="step-number">3</span>
          <div class="step-content">
            <strong>Join on Time</strong>
            Click the meeting link 5 minutes before your scheduled session.
          </div>
        </li>
      </ul>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
      <a href="{{ route('wellmindly') }}" class="btn btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Go to Home
      </a>
      <a href="{{ route('customer.bookings.index') }}" class="btn btn-secondary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        My Bookings
      </a>
    </div>

    <!-- Support Section -->
    <div class="support-section">
      <p>Need help or have questions?</p>
      <div class="support-links">
        <a href="mailto:support@mindly.in">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
          </svg>
          support@mindly.in
        </a>
        <a href="tel:+919876543210">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
          </svg>
          +91 98765 43210
        </a>
      </div>
    </div>

    <!-- Trust Indicators -->
    <div class="trust-indicators">
      <div class="trust-item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        Secure & Confidential
      </div>
      <div class="trust-item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        100% Safe
      </div>
      <div class="trust-item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Session Confirmed
      </div>
    </div>
  </div>
</div>

<script>
// Confetti Animation on Page Load
document.addEventListener('DOMContentLoaded', function() {
  const confettiContainer = document.getElementById('confetti');
  const colors = ['#667eea', '#764ba2', '#10b981', '#f59e0b', '#ef4444', '#f093fb'];
  
  for (let i = 0; i < 50; i++) {
    const confetti = document.createElement('div');
    confetti.className = 'confetti-piece';
    confetti.style.left = Math.random() * 100 + '%';
    confetti.style.animationDelay = Math.random() * 2 + 's';
    confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
    confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
    confetti.style.width = (Math.random() * 10 + 5) + 'px';
    confetti.style.height = (Math.random() * 10 + 5) + 'px';
    confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
    confettiContainer.appendChild(confetti);
  }

  // Remove confetti after animation
  setTimeout(() => {
    confettiContainer.innerHTML = '';
  }, 5000);
});
</script>

</body>
</html>