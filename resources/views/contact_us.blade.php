@extends('ftemplate.layout')

@section('title') Contact Us - {{ get_website_data('websitetitle', 'text')->data ?? 'Mindly' }} @endsection

@section('metadata')
@endsection

@section('main')
<style>
    :root {
        --primary-blue: #2563eb;
        --primary-blue-light: #3b82f6;
        --primary-blue-dark: #1d4ed8;
        --secondary-indigo: #4f46e5;
        --accent-teal: #0d9488;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --gradient-blue: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --gradient-teal: linear-gradient(135deg, #667eea 0%, #4f46e5 100%);
    }

    .contact-section {
        min-height: 100vh;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 100px 20px 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .contact-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 400px;
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        clip-path: polygon(0 0, 100% 0, 100% 50%, 0 100%);
        z-index: 1;
    }

    .contact-container {
        padding-top: 20px;
        max-width: 1200px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }

    .contact-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0;
        background: var(--card-bg);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        transition: transform 0.3s ease;
    }

    .contact-wrapper:hover {
        transform: translateY(-5px);
    }

    .contact-info {
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        padding: 40px 40px;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .contact-info h2 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .contact-info p {
        font-size: 1.1rem;
        line-height: 1.6;
        margin-bottom: 40px;
        opacity: 0.9;
    }

    .contact-details {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .contact-icon i {
        font-size: 1.5rem;
        color: white;
    }

    .contact-text h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .contact-text p {
        font-size: 1rem;
        opacity: 0.8;
        margin-bottom: 0;
    }

    .contact-form-section {
        padding: 40px 40px;
    }

    .form-header {
        margin-bottom: 20px;
    }

    .form-header h3 {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 10px;
    }

    .form-header p {
        color: var(--text-light);
        font-size: 1rem;
    }

    .form-group {
        position: relative;
    }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: var(--text-dark);
        font-size: 0.95rem;
    }

    .required {
        color: #ef4444;
    }

    .form-control {
        width: 100%;
        padding: 10px 8px;
        border: 2px solid var(--border-light);
        border-radius: 10px;
        background: var(--light-bg);
        transition: all 0.3s ease;
        color: var(--text-dark);
        margin-bottom: 12px !important;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-blue);
        background: white;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        color: black;
    }

    .form-control::placeholder {
        color: #94a3b8;
    }

    .form-control:focus::placeholder {
        opacity: 0.5;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
        font-family: inherit;
    }

    .submit-btn {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .submit-btn:hover {
        background: linear-gradient(135deg, var(--primary-blue-dark) 0%, #4338ca 100%);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    .submit-btn:active {
        transform: translateY(0);
    }

    .submit-btn i {
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }

    .submit-btn:hover i {
        transform: translateX(5px);
    }

    .success-message {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 15px 25px;
        border-radius: 10px;
        box-shadow: var(--shadow-lg);
        z-index: 1000;
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .contact-wrapper {
            gap: 0;
        }
        
        .contact-info,
        .contact-form-section {
            padding: 50px 30px;
        }
    }

    @media (max-width: 768px) {
        .contact-section {
            padding: 80px 15px 40px;
        }
        
        .contact-wrapper {
            grid-template-columns: 1fr;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .contact-info h2 {
            font-size: 2rem;
        }
        
        .contact-info p {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .contact-section::before {
            height: 300px;
        }
        
        .contact-info,
        .contact-form-section {
            padding: 40px 25px;
        }
        
        .contact-info h2 {
            font-size: 1.8rem;
        }
        
        .form-header h3 {
            font-size: 1.6rem;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
        }
        
        .contact-icon i {
            font-size: 1.2rem;
        }
    }

    @media (max-width: 400px) {
        .contact-info,
        .contact-form-section {
            padding: 30px 20px;
        }
        
        .contact-info h2 {
            font-size: 1.6rem;
        }
        
        .form-header h3 {
            font-size: 1.4rem;
        }
        
        .form-control {
            padding: 12px 14px;
        }
    }
</style>
@if(session('success'))
    <div class="success-message">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<section class="contact-section">
    <div class="contact-container">
        <div class="contact-wrapper">
            <!-- Contact Information Section -->
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p>Have questions? We're here to help. Send us a message and we'll respond as soon as possible.</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Phone</h4>
                            <p>+1 (555) 123-4567</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Email</h4>
                            <p>support@mindly.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h4>Address</h4>
                            <p>123 Business Street, Suite 100<br>San Francisco, CA 94107</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form Section -->
            <div class="contact-form-section">
                <div class="form-header">
                    <h3>Send Message</h3>
                    <p>Fill out the form below and we'll get back to you shortly.</p>
                </div>

                <form action="{{ route('contact.store') }}" method="POST" id="contactForm">
                    @csrf

                    <div class="form-group">
                        <label for="name" class="form-label">Full Name <span class="required">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="name" 
                               name="name" 
                               placeholder="Enter your full name"
                               required
                               autocomplete="name">
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address <span class="required">*</span></label>
                        <input type="email" 
                               class="form-control" 
                               id="email" 
                               name="email" 
                               placeholder="Enter your email address"
                               required
                               autocomplete="email">
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">Phone Number <span class="required">*</span></label>
                        <input type="tel" 
                               class="form-control" 
                               id="phone" 
                               name="phone" 
                               placeholder="Enter your phone number"
                               required
                               autocomplete="tel">
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Address <span class="required">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="address" 
                               name="address" 
                               placeholder="Enter your full address"
                               required
                               autocomplete="street-address">
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Your Message <span class="required">*</span></label>
                        <textarea class="form-control" 
                                  id="message" 
                                  name="message" 
                                  placeholder="Please describe your inquiry in detail..."
                                  rows="5"
                                  required></textarea>
                    </div>

                    <button type="submit" class="submit-btn">
                        Send Message <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection