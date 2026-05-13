@extends('homenew.template.layout')

@section('title') Frequently Asked Questions (FAQ) - {{ get_website_data('websitetitle','text')->data ?? 'Mindly' }} @endsection

@section('metadata')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    :root {
        --primary-blue: #035c59;
        --primary-blue-light: #0a7f7b;
        --primary-blue-dark: #024b48;
        --secondary-indigo: #047857;
        --accent-teal: #0d9488;
        --accent-emerald: #10b981;
        --accent-yellow: #f59e0b;
        --accent-purple: #035c59;
        --accent-pink: #ec4899;
        --light-bg: #f8fafc;
        --card-bg: #ffffff;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --border-light: #e2e8f0;
        --gradient-primary: linear-gradient(135deg, var(--primary-blue) 0%, var(--secondary-indigo) 100%);
        --gradient-faq: linear-gradient(135deg, #69c5ca 0%, #caabd5 100%);
        --shadow-lg: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --shadow-xl: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .faq-container {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Hero Section */
    .faq-hero {
        min-height: 40vh;
        background: linear-gradient(135deg, #69c5ca 0%, #caabd5 100%),
                    url('https://images.unsplash.com/photo-1559757175-0eb30cd8c063?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        position: relative;
        padding: 120px 0 60px;
        overflow: hidden;
    }

    .faq-hero::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 60px;
        background: white;
        clip-path: polygon(0 100%, 100% 0, 100% 100%);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }

    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
        background: linear-gradient(to right, #ffffff, #e2e8f0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .hero-subtitle {
        font-size: 1.2rem;
        line-height: 1.6;
        opacity: 0.95;
        max-width: 600px;
        margin: 0 auto;
    }

    /* FAQ Content */
    .faq-content {
        padding: 80px 0;
        background: white;
    }

    /* Category Navigation */
    .category-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
        margin-bottom: 50px;
        padding-bottom: 20px;
        border-bottom: 2px solid var(--border-light);
    }

    .category-btn {
        background: white;
        border: 2px solid var(--border-light);
        padding: 12px 25px;
        border-radius: 50px;
        font-weight: 600;
        color: var(--text-light);
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .category-btn:hover {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
        transform: translateY(-2px);
    }

    .category-btn.active {
        background: var(--gradient-primary);
        border-color: transparent;
        color: white;
        box-shadow: var(--shadow-lg);
    }

    /* FAQ Grid */
    .faq-grid {
        display: grid;
        /* grid-template-columns: repeat(auto-fill, minmax(500px, 1fr)); */
        gap: 30px;
    }

    @media (max-width: 768px) {
        .faq-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .hero-content h1 {
            font-size: 2.5rem;
        }
    }

    .faq-item {
        background: white;
        border-radius: 15px;
        border: 1px solid var(--border-light);
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: var(--shadow-lg);
    }

    .faq-item:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-xl);
    }

    .faq-question {
        padding: 25px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        transition: background 0.3s ease;
    }

    .faq-question h3 {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0;
        padding-right: 20px;
        line-height: 1.4;
    }

    .faq-icon {
        color: var(--primary-blue);
        font-size: 1.2rem;
        transition: transform 0.3s ease;
        flex-shrink: 0;
    }

    .faq-item.active .faq-icon {
        transform: rotate(180deg);
    }

    .faq-answer {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease-out;
        background: var(--light-bg);
        border-top: 1px solid transparent;
    }

    .faq-item.active .faq-answer {
        max-height: 500px;
        border-top-color: var(--border-light);
    }

    .faq-answer-content {
        padding: 25px;
        color: var(--text-dark);
        line-height: 1.7;
    }

    .faq-answer-content p {
        margin-bottom: 15px;
    }

    .faq-answer-content ul {
        margin: 15px 0;
        padding-left: 20px;
    }

    .faq-answer-content li {
        margin-bottom: 8px;
    }

    .highlight-box {
        background: white;
        padding: 15px;
        border-radius: 10px;
        border-left: 4px solid var(--primary-blue);
        margin: 15px 0;
        font-size: 0.95rem;
    }

    .emergency-note {
        background: #fef2f2;
        border-left-color: #ef4444;
    }

    /* Still Have Questions */
    .still-questions {
        margin-top: 70px;
        text-align: center;
        padding: 50px;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-radius: 20px;
    }

    .still-questions h2 {
        font-size: 1.8rem;
        color: var(--text-dark);
        margin-bottom: 15px;
    }

    .still-questions p {
        color: var(--text-light);
        margin-bottom: 30px;
        font-size: 1.1rem;
    }

    .contact-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: var(--gradient-primary);
        color: white;
        padding: 15px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .contact-btn:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
        color: white;
        text-decoration: none;
    }

    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .faq-item {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
    }

    .faq-item:nth-child(1) { animation-delay: 0.05s; }
    .faq-item:nth-child(2) { animation-delay: 0.1s; }
    .faq-item:nth-child(3) { animation-delay: 0.15s; }
    .faq-item:nth-child(4) { animation-delay: 0.2s; }
    .faq-item:nth-child(5) { animation-delay: 0.25s; }
    .faq-item:nth-child(6) { animation-delay: 0.3s; }

    /* Search Bar */
    .search-section {
        margin-bottom: 40px;
    }

    .search-box {
        position: relative;
        max-width: 500px;
        margin: 0 auto;
    }

    .search-box input {
        width: 100%;
        padding: 15px 20px 15px 50px;
        border: 2px solid var(--border-light);
        border-radius: 50px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        outline: none;
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 3px rgba(3, 92, 89, 0.1);
    }

    .search-box i {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        font-size: 1.1rem;
    }

    .no-results {
        text-align: center;
        padding: 50px;
        color: var(--text-light);
        display: none;
    }

    [id] {
        scroll-margin-top: 100px;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="faq-hero">
    <div class="faq-container">
        <div class="hero-content">
            <h1>Frequently Asked Questions</h1>
            <p class="hero-subtitle">Find quick answers to common questions about our services, privacy practices, and policies</p>
        </div>
    </div>
</section>

<!-- FAQ Content -->
<section class="faq-content">
    <div class="faq-container">
        <!-- Search Section -->
        <div class="search-section">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="faqSearch" placeholder="Search for answers... (e.g., 'privacy', 'cancellation', 'emergency')">
            </div>
        </div>

        <!-- Category Navigation -->
        <div class="category-nav">
            <button class="category-btn active" data-category="all">All Questions</button>
            <button class="category-btn" data-category="general">General & Services</button>
            <button class="category-btn" data-category="privacy">Privacy & Security</button>
            <button class="category-btn" data-category="appointments">Appointments & Payments</button>
            <button class="category-btn" data-category="legal">Legal & Disclaimer</button>
        </div>

        <!-- FAQ Grid -->
        <div class="faq-grid" id="faqGrid">
            <!-- Category: General & Services -->
            <div class="faq-item" data-category="general">
                <div class="faq-question">
                    <h3>What services does Well Mindly provide?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Well Mindly is a mental health and therapy platform that provides professional counselling, therapy sessions, and mental wellness support through online and/or offline modes. Our services include:</p>
                        <ul>
                            <li>Individual therapy sessions</li>
                            <li>Mental wellness resources and educational content</li>
                            <li>Self-development programs and courses</li>
                        </ul>
                        <p>All services are designed to support emotional well-being and personal growth in a safe, confidential environment.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="general">
                <div class="faq-question">
                    <h3>Is Well Mindly a substitute for medical treatment or emergency services?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <div class="highlight-box emergency-note">
                            <i class="fas fa-exclamation-triangle" style="color: #ef4444; margin-right: 10px;"></i>
                            <strong>No, Well Mindly does not provide medical, psychological, or psychiatric diagnosis, treatment, or therapy.</strong>
                        </div>
                        <p>Our platform is intended for general informational, educational, and self-development purposes only. It is not a substitute for professional medical advice, diagnosis, or treatment.</p>
                        <p>If you are experiencing a mental health emergency or are at risk of harm, please contact local emergency services immediately or visit the nearest emergency room.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="general">
                <div class="faq-question">
                    <h3>Who is eligible to use Well Mindly services?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>To use our services, you must:</p>
                        <ul>
                            <li>Be at least 18 years of age, OR</li>
                            <li>Use the services with the consent and supervision of a parent or legal guardian</li>
                        </ul>
                        <p>You also agree to provide accurate, complete, and up-to-date information when booking sessions or using our services.</p>
                    </div>
                </div>
            </div>

            <!-- Category: Privacy & Security -->
            <div class="faq-item" data-category="privacy">
                <div class="faq-question">
                    <h3>How does Well Mindly protect my personal and therapy information?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Your privacy is our priority. We implement robust security measures including:</p>
                        <ul>
                            <li><strong>Encryption</strong> - Data is encrypted during transmission and storage</li>
                            <li><strong>Access Controls</strong> - Only authorized personnel have access to your information</li>
                            <li><strong>Authentication</strong> - Secure login protocols protect your account</li>
                        </ul>
                        <div class="highlight-box">
                            <i class="fas fa-shield-alt" style="color: var(--primary-blue); margin-right: 10px;"></i>
                            <strong>Important:</strong> We do not sell, rent, or trade your personal information to third parties. Your therapy sessions and conversations are treated as strictly confidential.
                        </div>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="privacy">
                <div class="faq-question">
                    <h3>Does Well Mindly use cookies? Can I disable them?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Yes, we use cookies to enhance user experience, analyze website traffic, and improve website functionality. Cookies used on our website do NOT record or store confidential therapy session content.</p>
                        <p>You have the right to choose whether to accept or reject cookies. You can manage or disable cookies through your browser settings. However, please note that disabling certain cookies may affect website functionality and user experience.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="privacy">
                <div class="faq-question">
                    <h3>When can Well Mindly disclose my confidential information?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Your information is kept strictly confidential. However, we may be required to disclose information in limited circumstances:</p>
                        <ul>
                            <li>When required by law, court order, or legal process</li>
                            <li>To protect the rights, safety, or property of Well Mindly, our clients, or others</li>
                            <li>When there is a risk of harm to yourself or others</li>
                        </ul>
                        <p>Any disclosure is made in compliance with applicable laws and ethical standards.</p>
                    </div>
                </div>
            </div>

            <!-- Category: Appointments & Payments -->
            <div class="faq-item" data-category="appointments">
                <div class="faq-question">
                    <h3>How do I schedule a therapy session?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Therapy sessions are provided on an appointment basis. You can schedule sessions by:</p>
                        <ul>
                            <li>Contacting us through our website</li>
                            <li>Calling our support team</li>
                            <li>Sending an email inquiry</li>
                        </ul>
                        <p>Payment terms, session fees, and packages will be clearly communicated before booking. All payments must be made in advance unless otherwise stated.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="appointments">
                <div class="faq-question">
                    <h3>What is your cancellation and refund policy?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <ul>
                            <li>Appointments can be rescheduled or canceled within the allowed time frame mentioned at the time of booking</li>
                            <li>Late cancellations or no-shows may result in forfeiture of the session fee</li>
                            <li>Fees once paid are non-refundable, except where explicitly mentioned</li>
                            <li>Repeated cancellations may lead to suspension of services</li>
                        </ul>
                        <p>Well Mindly reserves the right to modify pricing at any time.</p>
                    </div>
                </div>
            </div>

            <!-- Category: Legal & Disclaimer -->
            <div class="faq-item" data-category="legal">
                <div class="faq-question">
                    <h3>Does using Well Mindly create a therapist-client relationship?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p><strong>No.</strong> Your use of this website, including any communication through forms, chat features, or emails, does not establish a therapist-client, doctor-patient, or counselor-client relationship between you and the platform or any of its contributors.</p>
                        <p>Well Mindly is an informational and educational platform. For a formal therapeutic relationship, you would need to engage directly with a licensed professional through our scheduled services.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="legal">
                <div class="faq-question">
                    <h3>What should I do in a mental health emergency?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <div class="highlight-box emergency-note">
                            <i class="fas fa-phone-alt" style="color: #ef4444; margin-right: 10px;"></i>
                            <strong>Well Mindly is not a crisis intervention service.</strong>
                        </div>
                        <p>If you are experiencing a mental health emergency, severe distress, or suicidal thoughts, please seek immediate help from:</p>
                        <ul>
                            <li>Your local emergency services (In India: Call 112)</li>
                            <li>A licensed mental health professional</li>
                            <li>The nearest emergency room or hospital</li>
                            <li>A mental health helpline in your country</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="legal">
                <div class="faq-question">
                    <h3>Can I rely on the information provided on Well Mindly?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>The content on this website is for general informational, educational, and self-development purposes only. While we strive for accuracy, we make no guarantees regarding the completeness, reliability, or accuracy of any content.</p>
                        <div class="highlight-box">
                            <i class="fas fa-user-check" style="color: var(--accent-yellow); margin-right: 10px;"></i>
                            <strong>Personal Responsibility:</strong> Any reliance you place on the information provided is strictly at your own risk. We encourage users to apply their judgment and seek professional guidance when needed.
                        </div>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="legal">
                <div class="faq-question">
                    <h3>What are my rights regarding my personal data?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>You have the following rights regarding your personal information:</p>
                        <ul>
                            <li><strong>Access:</strong> Request access to the personal information we hold about you</li>
                            <li><strong>Correction:</strong> Request correction or update of your information</li>
                            <li><strong>Deletion:</strong> Request deletion of your personal data (subject to legal obligations)</li>
                            <li><strong>Withdraw Consent:</strong> Withdraw consent for data collection, where applicable</li>
                        </ul>
                        <p>To exercise these rights, please contact us using the details provided on our website.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="general">
                <div class="faq-question">
                    <h3>How can I contact Well Mindly?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>We're here to help! You can reach us through:</p>
                        <ul>
                            <li><strong>Contact Form:</strong> Visit our <a href="{{ route('contact') }}">Contact Us</a> page</li>
                            <li><strong>Email:</strong> Send us a message through our website</li>
                        </ul>
                        <p>Our support team will respond to your inquiries as quickly as possible.</p>
                    </div>
                </div>
            </div>

            <div class="faq-item" data-category="legal">
                <div class="faq-question">
                    <h3>Can these policies change?</h3>
                    <i class="fas fa-chevron-down faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <div class="faq-answer-content">
                        <p>Yes, Well Mindly reserves the right to update or modify its policies at any time. This includes:</p>
                        <ul>
                            <li>Terms & Conditions</li>
                            <li>Privacy Policy</li>
                            <li>Cookie Policy</li>
                            <li>Disclaimer</li>
                        </ul>
                        <div class="highlight-box">
                            <i class="fas fa-bell" style="color: var(--primary-blue); margin-right: 10px;"></i>
                            <strong>Note:</strong> Any changes will be posted on the respective policy pages with an updated effective date. Continued use of our services indicates acceptance of the revised policies.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- No Results Message -->
        <div class="no-results" id="noResults">
            <i class="fas fa-search" style="font-size: 3rem; color: var(--border-light); margin-bottom: 20px;"></i>
            <h3>No matching questions found</h3>
            <p>Try different keywords or browse through the categories above.</p>
        </div>

        <!-- Still Have Questions -->
        <div class="still-questions">
            <h2>Still have questions?</h2>
            <p>We're here to help you find the answers you need.</p>
            <a href="{{ route('contact') }}" class="contact-btn">
                <i class="fas fa-envelope"></i> Contact Our Support Team
            </a>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // FAQ Accordion Functionality
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            
            question.addEventListener('click', () => {
                // Close other items (optional - uncomment for exclusive accordion)
                // faqItems.forEach(otherItem => {
                //     if (otherItem !== item && otherItem.classList.contains('active')) {
                //         otherItem.classList.remove('active');
                //     }
                // });
                
                // Toggle current item
                item.classList.toggle('active');
            });
        });

        // Category Filter Functionality
        const categoryBtns = document.querySelectorAll('.category-btn');
        const faqGrid = document.getElementById('faqGrid');
        const noResultsDiv = document.getElementById('noResults');
        
        function filterFAQs(category) {
            let visibleCount = 0;
            
            faqItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                
                if (category === 'all' || itemCategory === category) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            if (visibleCount === 0) {
                noResultsDiv.style.display = 'block';
                faqGrid.style.display = 'none';
            } else {
                noResultsDiv.style.display = 'none';
                faqGrid.style.display = 'grid';
            }
        }
        
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active button
                categoryBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                // Filter FAQs
                const category = btn.getAttribute('data-category');
                filterFAQs(category);
            });
        });

        // Search Functionality
        const searchInput = document.getElementById('faqSearch');
        
        function searchFAQs() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;
            
            // Reset category filter if searching
            if (searchTerm !== '') {
                categoryBtns.forEach(btn => btn.classList.remove('active'));
                document.querySelector('[data-category="all"]').classList.add('active');
            }
            
            faqItems.forEach(item => {
                const questionText = item.querySelector('.faq-question h3').textContent.toLowerCase();
                const answerText = item.querySelector('.faq-answer-content')?.textContent.toLowerCase() || '';
                
                if (searchTerm === '' || questionText.includes(searchTerm) || answerText.includes(searchTerm)) {
                    item.style.display = '';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            if (visibleCount === 0 && searchTerm !== '') {
                noResultsDiv.style.display = 'block';
                faqGrid.style.display = 'none';
            } else {
                noResultsDiv.style.display = 'none';
                faqGrid.style.display = 'grid';
            }
        }
        
        searchInput.addEventListener('input', searchFAQs);
        
        // Open relevant FAQ based on URL hash
        if (window.location.hash) {
            const targetId = window.location.hash.substring(1);
            const targetItem = document.querySelector(`.faq-item[data-id="${targetId}"]`);
            if (targetItem) {
                targetItem.classList.add('active');
                targetItem.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    });
</script>
@endsection