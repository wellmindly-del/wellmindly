{{-- =============================================
     FILE: resources/views/homenew/contact.blade.php
     Well Mindly – Contact / Start the right conversation Page
     ============================================= --}}
@extends('homenew.template.layout')

@section('title', 'Contact Us – Well Mindly')

@section('metadata')
<style>
:root {
    --teal: #13b9dd; --teal-dark: #035c59; --teal-light: #c4eae9;
    --purple: #a78bc4; --purple-light: #d6c2ea; --purple-soft: #ede8f7;
    --text-dark: #1a3a3a; --text-mid: #3d6060; --text-soft: #6a9090;
    --bg: #f4fbfb; --white: #ffffff; 
}

.page-bg {
  min-height: 100vh;
  background: linear-gradient(to bottom, #dcf1f2, #ffffff);
}

/* ══ HERO ══ */
.con-hero {
    min-height: 380px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 120px 24px 60px;
    background: linear-gradient(135deg, #e0f7f7 0%, #f4fbfb 45%, #ede8f7 100%);
    position: relative;
    overflow: hidden;
}
.con-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 55% 60% at 8% 65%, rgba(196,234,233,0.55) 0%, transparent 65%),
        radial-gradient(ellipse 45% 50% at 92% 25%, rgba(214,194,234,0.45) 0%, transparent 65%);
    pointer-events: none;
}
.con-hero h1 {
font-family: 'Newsreader', serif;
    font-size: clamp(2.4rem, 5vw, 4.8rem);
    font-weight: 400;
    color: #00696d;
    line-height: 1.15;
    position: relative;
    z-index: 1;
}
.con-hero h1 em {
   font-family: 'Newsreader', serif;
    /*font-style: italic; */
    /*color: var(--text-mid); */
	color: #00696d;
}
.con-hero p {
    margin-top: 18px;
    font-size: clamp(1rem, 2vw, 1.12rem);
    color: var(--text-mid);
    line-height: 1.75;
    max-width: 560px;
    position: relative;
    z-index: 1;
}

/* ══ BODY ══ */
.con-body {
    max-width: 1100px;
    margin: 0 auto;
    padding: 64px 24px 80px;
    display: grid;
    grid-template-columns: 1fr 1.3fr;
    gap: 52px;
    align-items: start;
}

/* Left illustration card */
.con-illus {
    /*background: linear-gradient(145deg, #5ecac8 0%, #8ed4d2 100%);*/
    border-radius: 36px;
    min-height: 440px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    overflow: hidden;
}
.con-illus img {
    width: 100%;
    max-width: 500px;
	padding-top: 70px;
    object-fit: contain;
}

/* Right form card */
.con-form-card {
    background: #efefef;
    border-radius: 36px;
    padding: 48px 44px;
}

.form-group { margin-bottom: 22px; }
.form-group label {
    display: block;
    font-size: 0.95rem;
    font-weight: 500;
    color: var(--text-dark);
    margin-bottom: 9px;
}
.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    background: var(--white);
    border: none;
    border-radius: 50px;
    padding: 14px 22px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.97rem;
    color: var(--text-dark);
    outline: none;
    transition: box-shadow 0.2s;
}
.form-group input::placeholder,
.form-group textarea::placeholder { color: #b0c4c4; }
.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus { box-shadow: 0 0 0 2.5px rgba(19,185,221,0.30); }
.form-group textarea {
    border-radius: 20px;
    min-height: 130px;
    resize: vertical;
    padding: 16px 22px;
}
.form-group select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1L6 7L11 1' stroke='%236a9090' stroke-width='1.8' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 20px center;
    cursor: pointer;
}
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }

.btn-submit {
    display: inline-block;
   /* background: var(--teal);*/
 background: linear-gradient(135deg, #00696D 0%, #69C5CA 100%);
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: 1rem;
    font-weight: 600;
    padding: 14px 40px;
    border-radius: 50px;
    border: none;
    cursor: pointer;
    transition: background 0.25s, transform 0.2s;
    margin-top: 8px;
}
.btn-submit:hover { background: var(--teal-dark); transform: translateY(-2px); }

/* ══ QUICK ANSWERS CARD ══ */
.con-faq-wrap {
    max-width: 900px;
    margin: 0 auto 80px;
    padding: 0 24px;
}
.con-faq-card {
     background: 
        linear-gradient(135deg, #a8dedd 0%, #c8d8f4 50%, #d8c0ea 100%), /* Soft linear gradient */
        radial-gradient(circle at 100% 0%, rgba(255, 255, 255, 0.25) 40%, rgba(255, 255, 255, 0) 80%); /* Radial gradient for soft shadow effect */
    border-radius: 36px;
    padding: 64px 48px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.con-faq-card::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.22) 0%, rgba(255,255,255,0.05) 100%);
    pointer-events: none;
}
.con-faq-card h2 {
    font-family: 'Liberation Serif', serif;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 500;
    color: #005054;
    margin-bottom: 16px;
    position: relative; z-index: 1;
}
.con-faq-card p {
    font-size: 1.05rem;
    color: var(--text-mid);
    line-height: 1.7;
    max-width: 520px;
    margin: 0 auto 32px;
    position: relative; z-index: 1;
}
.btn-faq {
    display: inline-block;
    background: var(--white);
    color: #167679;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.97rem;
    font-weight: 500;
    padding: 14px 38px;
    border-radius: 50px;
    text-decoration: none;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    position: relative; z-index: 1;
    transition: box-shadow 0.2s, transform 0.2s;
}
.btn-faq:hover { box-shadow: 0 8px 28px rgba(19,185,221,0.18); transform: translateY(-2px); }

/* ══ CONTACT INFO STRIP ══ */
.con-info-strip {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 24px 80px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
}
.con-info-item {
    background: #ffffff;
    border-radius: 20px;
    padding: 35px 28px 45px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(19,185,221,0.07);
}
.con-info-icon {
    width: 52px; height: 52px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem; /*margin: 0 auto 14px; */
}
.con-info-icon.ic-teal   { background: #e0f7f7; }
.con-info-icon.ic-purple { background: var(--purple-soft); }
.con-info-item h3 { font-size: 1rem; font-weight: 400; color: margin-bottom: 6px;  text-align: left;     padding: 18px 0px;
 }
.con-info-item p  { font-size: 0.78rem; line-height: 1.6; text-align: left;}

/* ══ REVEAL ══ */
.reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.visible { opacity: 1; transform: translateY(0); }

@media(max-width:860px){
    .con-body { grid-template-columns: 1fr; }
    .con-illus { min-height: 280px; }
    .con-form-card { padding: 32px 24px; }
    .form-row { grid-template-columns: 1fr; }
    .con-faq-card { padding: 40px 24px; }
    .con-info-strip { grid-template-columns: 1fr; }
}
</style>
@endsection
<div class="page-bg">
@section('hero')
<section class="con-hero">
    <h1 class="a1">Start the right <em>conversation</em></h1>
    <p class="a2">
        Get in touch with us for support, partnerships, or just a chat.<br>
        Your journey to balance is our priority.
    </p>
</section>
@endsection

@section('content')

{{-- CONTACT BODY --}}
<div class="con-body">
    {{-- Illustration --}}
    <div class="con-illus reveal">
        <img src="{{ asset('public/assets/wellmindly/message1.png') }}" alt="Student illustration">
    </div>

    {{-- Form --}}
    <div class="con-form-card reveal">
	  <form action="{{ route('contact.store') }}" method="POST" id="contactForm">
                    @csrf
        <div class="form-group">
            <label for="name">Name <span style="color:red;">*</span></label> 
            <input type="text" id="name" name="name" placeholder="Your name">
        </div>

        <div class="form-group">
            <label for="email">Email <span style="color:red;">*</span></label>
            <input type="email" id="email" name="email" placeholder="info@wellmindly.com 
">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="phone">Phone (optional)</label>
                <input type="tel" id="phone" name="phone" placeholder="+60 12 345 6789">
            </div>
            <div class="form-group">
                <label for="subject">Subject <span style="color:red;">*</span></label>
                <select id="subject" name="address">
                    <option value="" disabled selected>Select a topic</option>
                    <option value="support">Student Support</option>
                    <option value="partnership">University Partnership</option>
                    <option value="counselor">Talk to a Counselor</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="message">Message <span style="color:red">*</span></label>
            <textarea id="message" name="message" placeholder="Tell us what's on your mind…"></textarea>
        </div>

        <button type="submit" class="btn-submit">Send Message</button>
		</form>
    </div>
</div>


{{-- CONTACT INFO STRIP --}} 
<div class="con-info-strip">
    <div class="con-info-item reveal">
        <div class="con-info-icon ic-teal"><img src="{{ asset('public/assets/wellmindly/icons/message.png') }}"></div>
        <h3>Email Us</h3>
        <p>Reach out anytime.<br><br><a href="mailto:info@wellmindly.com" style="color: #479295; text-decoration: none;">info@wellmindly.com</a></p>
    </div>
    <div class="con-info-item reveal">
        <div class="con-info-icon ic-purple"><img src="{{ asset('public/assets/wellmindly/icons/call.png') }}"></div>
        <h3>For Students</h3>
        <p>Begin your journey here.<br><br><span style="color:#8e7a97"><a href="{{ route('participation.consent') }}" style="color:#8e7a97">Start with the 2-minute check-in</a></span></p>
    </div>
    <div class="con-info-item reveal">
        <div class="con-info-icon ic-teal"><img src="{{ asset('public/assets/wellmindly/icons/location.png') }}"></div>
        <h3>For Universities</h3>
        <p>Partner with us.<br><br><span style="color:#5b8c81"><a href="{{ route('create.university') }}" style="color:#5b8c81">Request a partnership conversation</a></span></p>
    </div>
    <div class="con-info-item reveal">
        <div class="con-info-icon ic-purple"><img src="{{ asset('public/assets/wellmindly/icons/message.png') }}"></div>
        <h3>For Counselors</h3>
        <p>Join our network.<br><br><span style="color: #479295"><a href="{{ route('therapist-registration-form') }}" style="color: #479295">Register interest to collaborate</a></span></p>
    </div>
</div>
{{-- QUICK ANSWERS CARD --}}
<div class="con-faq-wrap">
    <div class="con-faq-card reveal">
        <h2>Quick answers?</h2>
        <p>
            Before you send a message, our FAQ might already have the
            answer you're looking for.
        </p>
        <a href="{{ route('faqs') }}" class="btn-faq">Need immediate help? Check our FAQ</a>
    </div>
</div>
</div>
<script>
(function(){
    const els = document.querySelectorAll('.reveal');
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e, i) => {
            if(e.isIntersecting){
                setTimeout(() => e.target.classList.add('visible'), i * 80);
                io.unobserve(e.target);
            }
        });
    }, { threshold: 0.12 });
    els.forEach(el => io.observe(el));
})();
</script>
<script>
$(document).ready(function () {

    // ===== AUTO REMOVE RED BORDER =====
    $(document).on('keyup change', '#contactForm input, #contactForm textarea, #contactForm select', function () {
        if ($(this).val().trim() !== '') {
            $(this).css('border', '');
        }
    });

    // ===== HELPER FUNCTIONS =====
    function isValidEmail(email) {
        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }

    function isValidPhone(phone) {
        const regex = /^[\d\s\-\+\(\)]+$/;
        return regex.test(phone) && phone.replace(/\D/g, '').length >= 10;
    }

    // ===== FORM SUBMIT VALIDATION =====
    $('#contactForm').on('submit', function (e) {
        e.preventDefault();

        let errors = [];

        const name = $('#name').val().trim();
        const email = $('#email').val().trim();
        const phone = $('#phone').val().trim();
        const subject = $('#subject').val();
        const message = $('#message').val().trim();

        // ===== NAME =====
        if (!name) {
            errors.push('Name is required');
            $('#name').css('border', '2px solid red');
        }

        // ===== EMAIL =====
        if (!email) {
            errors.push('Email is required');
            $('#email').css('border', '2px solid red');
        } else if (!isValidEmail(email)) {
            errors.push('Enter a valid email address');
            $('#email').css('border', '2px solid red');
        }

        // ===== PHONE (optional) =====
        if (phone && !isValidPhone(phone)) {
            errors.push('Enter a valid phone number');
            $('#phone').css('border', '2px solid red');
        }

        // ===== SUBJECT =====
        if (!subject) {
            errors.push('Please select a subject');
            $('#subject').css('border', '2px solid red');
        }

        // ===== MESSAGE =====
        if (!message) {
            errors.push('Message is required');
            $('#message').css('border', '2px solid red');
        } else if (message.length < 10) {
            errors.push('Message must be at least 10 characters');
            $('#message').css('border', '2px solid red');
        }

        // ===== SHOW ERRORS =====
        if (errors.length > 0) {
            showNotification(errors.join('<br>'), 'error');
            return;
        }

        // ===== SUBMIT FORM (AJAX STYLE OPTIONAL) =====
        const form = this;
        const formData = new FormData(form);
        const btn = $('.btn-submit');

        btn.prop('disabled', true).text('Sending...');

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest',
                Accept: 'application/json',
            },
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.success || data.status === 'success') {
                showNotification('Message sent successfully! We will get back to you soon.', 'success');
                form.reset();
            } else {
                showNotification(data.message || 'Something went wrong', 'error');
            }
            btn.prop('disabled', false).text('Send Message');
        })
        .catch(() => {
            showNotification('Network error. Please try again.', 'error');
            btn.prop('disabled', false).text('Send Message');
        });

    });

    // ===== SAME NOTIFICATION FUNCTION =====
    function showNotification(message, type) {

        $('.custom-notification').remove();

        const bgColor = type === 'error' ? '#ef4444' : '#10b981';
        const icon = type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle';

        const notification = $(`
            <div class="custom-notification" style="
                position: fixed;
                top: 20px;
                right: 20px;
                background: ${bgColor};
                color: white;
                padding: 16px 24px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000;
                max-width: 400px;
            ">
                <div style="display:flex; gap:10px;">
                    <i class="fas ${icon}"></i>
                    <div>${message}</div>
                    <button onclick="$(this).closest('.custom-notification').remove()" 
                        style="background:none;border:none;color:white;font-size:18px;cursor:pointer;">×</button>
                </div>
            </div>
        `);

        $('body').append(notification);

        setTimeout(() => {
            notification.fadeOut(300, function () {
                $(this).remove();
            });
        }, 5000);
    }

});
</script>
@endsection