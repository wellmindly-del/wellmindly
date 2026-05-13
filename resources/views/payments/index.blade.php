<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Mindly Therapy Sessions - Payment</title>

<!-- ✅ Stripe.js instead of Razorpay -->
<script src="https://js.stripe.com/v3/"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 80px rgba(0,0,0,0.25);
    width: 100%;
    max-width: 1100px;
    position: relative;
    z-index: 10;
    animation: slideUp 0.6s ease-out;
  }

  @keyframes slideUp {
    from { opacity: 0; transform: translateY(40px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .info {
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    padding: 2.5rem;
    position: relative;
    overflow: hidden;
  }

  .info::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
    border-radius: 0 0 0 100%;
  }

  .logo-wrapper {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 1.5rem;
    position: relative;
    z-index: 1;
    justify-content: center;
  }

  .logo-wrapper img {
    width: auto;
    height: 60px;
    border-radius: 12px;
  }

  .logo-text {
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .info h2 {
    font-size: 1.75rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.75rem;
    line-height: 1.3;
  }

  .info > p {
    color: #6b7280;
    line-height: 1.7;
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
  }

  .therapist-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 16px;
    padding: 1.25rem;
    margin-bottom: 1.5rem;
    color: #fff;
    position: relative;
    overflow: hidden;
  }

  .therapist-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    pointer-events: none;
  }

  .therapist-card h4 {
    font-size: 0.85rem;
    font-weight: 500;
    opacity: 0.9;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .therapist-card .therapist-name {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 0.75rem;
  }

  .therapist-card .specialization {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255,255,255,0.2);
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
    backdrop-filter: blur(10px);
  }

  .features-list {
    list-style: none;
    margin-bottom: 1.5rem;
  }

  .features-list li {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    color: #4b5563;
    font-size: 0.95rem;
    border-bottom: 1px solid #f3f4f6;
  }

  .features-list li:last-child { border-bottom: none; }

  .features-list li .icon {
    width: 28px;
    height: 28px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .features-list li .icon svg {
    width: 14px;
    height: 14px;
    color: #fff;
  }

  .booking-details {
    background: #f8fafc;
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    border: 1px solid #e5e7eb;
  }

  .booking-details h3 {
    font-size: 1rem;
    font-weight: 600;
    color: #1f2937;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .booking-details h3 svg { width: 20px; height: 20px; color: #667eea; }

  .detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }

  .detail-item {
    background: #fff;
    border-radius: 12px;
    padding: 12px;
    border: 1px solid #e5e7eb;
    transition: all 0.2s ease;
  }

  .detail-item:hover {
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
  }

  .detail-item.full-width { grid-column: span 2; }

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

  .detail-item .value svg { width: 16px; height: 16px; color: #667eea; }

  .price-badge {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: #fff;
    padding: 16px;
    border-radius: 12px;
    text-align: center;
  }

  .price-badge .label { font-size: 0.8rem; opacity: 0.9; margin-bottom: 4px; }
  .price-badge .amount { font-size: 1.75rem; font-weight: 800; }

  .social-links {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 1rem;
    border-top: 1px solid #e5e7eb;
  }

  .social-links span { font-size: 0.9rem; color: #6b7280; }

  .social-links a {
    width: 36px;
    height: 36px;
    background: #f3f4f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #6b7280;
    text-decoration: none;
    transition: all 0.2s ease;
  }

  .social-links a:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    transform: translateY(-2px);
  }

  .social-links a svg { width: 18px; height: 18px; }

  .payment {
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 2.5rem;
    position: relative;
  }

  .payment-header { margin-bottom: 2rem; }

  .payment-header h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .payment-header h3 svg { width: 28px; height: 28px; color: #667eea; }
  .payment-header p { color: #6b7280; font-size: 0.9rem; }

  .security-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #ecfdf5;
    color: #059669;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 500;
    margin-bottom: 1.5rem;
  }

  .security-badge svg { width: 16px; height: 16px; }

  .form-group { margin-bottom: 1.25rem; }

  .form-group label {
    font-weight: 600;
    display: block;
    margin-bottom: 0.5rem;
    color: #374151;
    font-size: 0.9rem;
  }

  .form-group label .required { color: #ef4444; margin-left: 2px; }

  .input-wrapper { position: relative; }

  .input-wrapper svg {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: #9ca3af;
    pointer-events: none;
    transition: color 0.2s ease;
  }

  .form-group input {
    width: 100%;
    padding: 14px 14px 14px 46px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 0.95rem;
    color: #1f2937;
    background: #fff;
    transition: all 0.2s ease;
  }

  .form-group input:focus {
    border-color: #667eea;
    outline: none;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
  }

  .form-group input:focus + svg,
  .form-group .input-wrapper:focus-within svg { color: #667eea; }

  .form-group input:disabled {
    background: #f3f4f6;
    color: #6b7280;
    cursor: not-allowed;
  }

  .form-group input::placeholder { color: #9ca3af; }

  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
  }

  /* ✅ Stripe Card Element Styling */
  .stripe-card-wrapper {
    margin-bottom: 1.25rem;
  }

  .stripe-card-wrapper label {
    font-weight: 600;
    display: block;
    margin-bottom: 0.5rem;
    color: #374151;
    font-size: 0.9rem;
  }

  #card-element {
    padding: 14px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    background: #fff;
    transition: all 0.2s ease;
  }

  #card-element.StripeElement--focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
  }

  #card-element.StripeElement--invalid {
    border-color: #ef4444;
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
  }

  #card-errors {
    color: #ef4444;
    font-size: 0.85rem;
    margin-top: 8px;
    min-height: 20px;
  }

  .payment-summary {
    background: #fff;
    border-radius: 16px;
    padding: 1.5rem;
    margin: 1.5rem 0;
    border: 2px solid #e5e7eb;
  }

  .payment-summary h4 {
    font-size: 0.95rem;
    font-weight: 600;
    color: #6b7280;
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 0;
    border-bottom: 1px dashed #e5e7eb;
  }

  .summary-row:last-child {
    border-bottom: none;
    padding-top: 12px;
    margin-top: 8px;
    border-top: 2px solid #e5e7eb;
  }

  .summary-row .label { color: #6b7280; font-size: 0.9rem; }
  .summary-row .value { font-weight: 600; color: #1f2937; }

  .summary-row.total .label { font-weight: 600; color: #1f2937; font-size: 1rem; }

  .summary-row.total .value {
    font-size: 1.5rem;
    font-weight: 800;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .discount-badge {
    background: #fef3c7;
    color: #d97706;
    padding: 2px 8px;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-left: 8px;
  }

  .pay-btn {
    width: 100%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 14px;
    padding: 18px 24px;
    font-size: 1.1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
  }

  .pay-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
  }

  .pay-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 40px rgba(102, 126, 234, 0.5);
  }

  .pay-btn:hover::before { left: 100%; }
  .pay-btn:active { transform: translateY(0); }
  .pay-btn svg { width: 22px; height: 22px; }

  .pay-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none !important;
  }

  .payment-methods {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 16px;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #e5e7eb;
  }

  .payment-methods span { font-size: 0.8rem; color: #9ca3af; }
  .payment-methods .methods { display: flex; gap: 8px; }

  .payment-methods .method-icon {
    width: 40px;
    height: 26px;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: 700;
    color: #6b7280;
  }

  .trust-indicators {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    margin-top: 1rem;
  }

  .trust-item {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.8rem;
    color: #6b7280;
  }

  .trust-item svg { width: 16px; height: 16px; color: #10b981; }

  @media (max-width: 900px) {
    body { padding: 20px; align-items: flex-start; }
    .container { grid-template-columns: 1fr; max-width: 500px; }
    .info { border-bottom: 1px solid #e5e7eb; }
    .detail-grid { grid-template-columns: 1fr; }
    .detail-item.full-width { grid-column: span 1; }
    .form-row { grid-template-columns: 1fr; }
    .floating-shape { display: none; }
  }

  @media (max-width: 480px) {
    .info, .payment { padding: 1.5rem; }
    .info h2 { font-size: 1.4rem; }
    .payment-header h3 { font-size: 1.25rem; }
    .pay-btn { padding: 16px; font-size: 1rem; }
    .payment-methods { flex-direction: column; gap: 10px; }
    .trust-indicators { flex-direction: column; gap: 8px; }
  }

  .text-light { color: white !important; }

  @keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }
</style>
</head>
<body>

<!-- Floating Shapes -->
<div class="floating-shape shape-1"></div>
<div class="floating-shape shape-2"></div>
<div class="floating-shape shape-3"></div>

<div class="container">
  <!-- LEFT INFO -->
  <div class="info">
    <div class="logo-wrapper text-center">
      <img src="{{url('public/website_images/fqrlUgGInBNKdVtn4siIoPSdYpCBnFCfWGOOp0d1.png')}}" alt="Mindly Logo">
    </div>
    
    <h2>Your Journey to Better Mental Health Starts Here</h2>
    <p>Take a meaningful step toward wellness. Our licensed therapists provide personalized online sessions designed around your unique needs.</p>

    <!-- Therapist Card -->
    <div class="therapist-card">
      <h4>Your Therapist</h4>
      <div class="therapist-name">Dr. {{$therapist['first_name']??''}} {{$therapist['middle_name']??''}} {{$therapist['last_name']??''}}</div>
      <div class="specialization">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        {{$therapist['specialization']}}
      </div>
    </div>

    <!-- Features -->
    <ul class="features-list">
      <li>
        <span class="icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </span>
        Licensed & Certified Professional
      </li>
      <li>
        <span class="icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </span>
        Confidential & Secure Environment
      </li>
      <li>
        <span class="icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </span>
        Empathetic & Supportive Approach
      </li>
    </ul>

    <!-- Booking Details -->
    @php $timedata = parseTimeSlots($booking->meeting_slot); @endphp
    @php
      $original = $booking->price;
      $discount = $booking->discount_percentage;
      $currency = $booking->currency ?? 'INR';
      $finalPrice = ($original > 0 && $discount > 0)
          ? ($original - ($original * $discount / 100))
          : $original;
    @endphp

    <div class="booking-details">
      <h3>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        Session Details
      </h3>
      
      <div class="detail-grid">
        <div class="detail-item">
          <div class="label">Date</div>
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
            {{$timedata['total_time']}} min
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
        
        <div class="detail-item full-width price-badge">
          <div class="label text-light">Total Amount</div>
          <div class="amount">{{$currency}} {{number_format($finalPrice, 2)}}</div>
        </div>
      </div>
    </div>

    <!-- Social Links -->
    <div class="social-links">
      <span>Follow us:</span>
      <a href="#" title="Instagram">
        <svg fill="currentColor" viewBox="0 0 24 24">
          <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
        </svg>
      </a>
      <a href="#" title="Facebook">
        <svg fill="currentColor" viewBox="0 0 24 24">
          <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
        </svg>
      </a>
      <a href="#" title="LinkedIn">
        <svg fill="currentColor" viewBox="0 0 24 24">
          <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
        </svg>
      </a>
    </div>
  </div>

  <!-- RIGHT PAYMENT FORM -->
  <div class="payment">
    <div class="payment-header">
      <h3>
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
        </svg>
        Secure Payment
      </h3>
      <p>Complete your booking by entering your details below</p>
    </div>

    <div class="security-badge">
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
      </svg>
      256-bit SSL Encrypted · Powered by Stripe
    </div>

    <form id="paymentForm">
      <div class="form-group">
        <label>Full Name <span class="required">*</span></label>
        <div class="input-wrapper">
          <input type="text" id="name" placeholder="Enter your full name" value="{{$userdata['full_name']??''}}" required>
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
          </svg>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label>Email Address <span class="required">*</span></label>
          <div class="input-wrapper">
            <input type="email" id="email" placeholder="your@email.com" value="{{$userdata['email']??''}}" required>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
          </div>
        </div>

        <div class="form-group">
          <label>Phone Number <span class="required">*</span></label>
          <div class="input-wrapper">
            <input type="tel" id="phone" placeholder="+91 98765 43210" value="{{$userdata['phone_number']??''}}" required>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
            </svg>
          </div>
        </div>
      </div>

      <div class="form-group">
        <label>Session Date</label>
        <div class="input-wrapper">
          <input type="text" id="date" value="{{$booking->meeting_date}}" disabled>
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
          </svg>
        </div>
      </div>

      <div class="form-group">
        <label>Notes (Optional)</label>
        <div class="input-wrapper">
          <input type="text" id="notes" placeholder="Any special requests or concerns" value="{{$booking->notes??''}}">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
        </div>
      </div>

      <!-- ✅ Stripe Card Element -->
      <div class="stripe-card-wrapper">
        <label>Card Details <span class="required">*</span></label>
        <div id="card-element"></div>
        <div id="card-errors" role="alert"></div>
      </div>

      <input type="hidden" id="amount" value="{{$finalPrice}}">

      <!-- Payment Summary -->
      <div class="payment-summary">
        <h4>Payment Summary</h4>
        <div class="summary-row">
          <span class="label">Session Fee</span>
          <span class="value">{{$currency}} {{number_format($original, 2)}}</span>
        </div>
        @if($discount > 0)
        <div class="summary-row">
          <span class="label">Discount <span class="discount-badge">{{$discount}}% OFF</span></span>
          <span class="value" style="color: #10b981;">- {{$currency}} {{number_format($original * $discount / 100, 2)}}</span>
        </div>
        @endif
        <div class="summary-row total">
          <span class="label">Total Amount</span>
          <span class="value">{{$currency}} {{number_format($finalPrice, 2)}}</span>
        </div>
      </div>

      <button type="submit" class="pay-btn" id="payBtn">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
        Pay {{$currency}} {{number_format($finalPrice, 2)}} Securely
      </button>
    </form>

    <!-- Payment Methods -->
    <div class="payment-methods">
      <span>Accepted:</span>
      <div class="methods">
        <div class="method-icon">VISA</div>
        <div class="method-icon">MC</div>
        <div class="method-icon">AMEX</div>
        <div class="method-icon">RuPay</div>
      </div>
    </div>

    <!-- Trust Indicators -->
    <div class="trust-indicators">
      <div class="trust-item">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
        </svg>
        Secure Payment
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
        Instant Confirmation
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const payBtn = document.getElementById('payBtn');
  const paymentForm = document.getElementById('paymentForm');
  const originalBtnHTML = payBtn.innerHTML;

  // Initialize Stripe
  const stripe = Stripe('{{ $stripeKey }}');
  const STRIPE_MODE = "{{ $stripe_mode }}";
  const elements = stripe.elements();

  const cardElement = elements.create('card', {
    style: {
      base: {
        fontSize: '16px',
        color: '#1f2937',
        fontFamily: '"Inter", sans-serif',
        fontSmoothing: 'antialiased',
        '::placeholder': { color: '#9ca3af' }
      },
      invalid: {
        color: '#ef4444',
        iconColor: '#ef4444'
      }
    },
    hidePostalCode: true
  });

  cardElement.mount('#card-element');

  cardElement.on('change', function(event) {
    const errorEl = document.getElementById('card-errors');
    errorEl.textContent = event.error ? event.error.message : '';
  });

  function resetButton() {
    payBtn.disabled = false;
    payBtn.innerHTML = originalBtnHTML;
  }

  function showLoading() {
    payBtn.disabled = true;
    payBtn.innerHTML = `
      <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:22px;height:22px;animation:spin 1s linear infinite;">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
      </svg>
      Processing...
    `;
  }

  paymentForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const name   = document.getElementById('name').value.trim();
    const email  = document.getElementById('email').value.trim();
    const phone  = document.getElementById('phone').value.trim();
    const amount = document.getElementById('amount').value.trim();
    const notes  = document.getElementById('notes').value.trim();

    // Validation
    if (!name || !email || !phone || !amount) {
      Swal.fire({
        icon: 'warning',
        title: 'Missing Information',
        text: 'Please fill all required details before proceeding.',
        confirmButtonColor: '#667eea'
      });
      return;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      Swal.fire({
        icon: 'error',
        title: 'Invalid Email',
        text: 'Please enter a valid email address.',
        confirmButtonColor: '#667eea'
      });
      return;
    }

    showLoading();

    try {
      // Step 1: Create PaymentIntent on server
      const orderResponse = await fetch("{{ route('razorpay.payment.process', ['code' => $code]) }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ amount, email, name, notes, phone })
      });

      const data = await orderResponse.json();

      if (data.error) {
        throw new Error(data.message || 'Server error occurred');
      }

      // Store transaction_id for verification
      const transactionId = data.transaction_id;

      // Step 2: Confirm card payment with Stripe.js (ALWAYS - regardless of mode)
      const { error, paymentIntent } = await stripe.confirmCardPayment(data.client_secret, {
        payment_method: {
          card: cardElement,
          billing_details: {
            name: name,
            email: email,
            phone: phone
          }
        }
      });

      if (error) {
        document.getElementById('card-errors').textContent = error.message;
        Swal.fire({
          icon: 'error',
          title: 'Payment Failed',
          text: error.message,
          confirmButtonColor: '#667eea'
        });
        resetButton();
        return;
      }

      if (paymentIntent.status === 'succeeded') {
        // Step 3: Verify payment on server
        const verifyResponse = await fetch("{{ route('razorpay.payment.verify_payment', ['code' => $code]) }}", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
          },
          body: JSON.stringify({
            payment_intent_id: paymentIntent.id,
            transaction_id: transactionId
          })
        });

        const verifyResult = await verifyResponse.json();

        if (verifyResult.success) {
          Swal.fire({
            icon: 'success',
            title: 'Payment Successful!',
            text: STRIPE_MODE === 'test' 
              ? 'Test payment completed successfully!' 
              : 'Your session has been booked. Check your email for confirmation.',
            confirmButtonColor: '#667eea',
            allowOutsideClick: false
          }).then(() => {
            window.location.href = "{{ route('razorpay.payment.success', ['code' => $code]) }}";
          });
        } else {
          throw new Error(verifyResult.message || 'Payment verification failed');
        }

      } else if (paymentIntent.status === 'requires_action') {
        Swal.fire({
          icon: 'info',
          title: 'Additional Authentication Required',
          text: 'Please complete the authentication step.',
          confirmButtonColor: '#667eea'
        });
        resetButton();

      } else {
        throw new Error('Payment status: ' + paymentIntent.status);
      }

    } catch (error) {
      console.error('Payment Error:', error);
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: error.message || 'Something went wrong. Please try again.',
        confirmButtonColor: '#667eea'
      });
      resetButton();
    }
  });
});
</script>

</body>
</html>