{{-- =============================================
     FILE: resources/views/homenew/template/footer.blade.php
     Footer Component – Grid Fixed + Social Icons
     ============================================= --}}

<style>
    /* ===== CSS Overrides to fix grid without touching metadata ===== */
    .wm-footer-inner {
        grid-template-columns: 1.4fr 0.9fr 0.9fr 0.9fr 0.9fr 1.2fr !important;
        gap: 20px !important;
        padding: 50px 40px 40px !important;
    }
    @media (max-width: 1200px) {
        .wm-footer-inner {
            grid-template-columns: 1fr 1fr 1fr !important;
            gap: 30px !important;
            padding: 40px 30px !important;
        }
        .wm-f-brand { grid-column: span 3; text-align: center; }
        .wm-f-brand .wm-f-desc { margin: 0 auto 16px; }
        .wm-f-brand-socials { justify-content: center; }
        .wm-f-col-subscribe { grid-column: span 3; text-align: center; }
        .wm-f-email-row { margin: 0 auto; }
        .wm-f-contact-line { text-align: center; }
    }
    @media (max-width: 768px) {
        .wm-footer-inner {
            display: flex !important;
            flex-direction: column !important;
            gap: 0 !important;
            padding: 0 !important;
        }
        .wm-f-brand { grid-column: auto; }
        .wm-f-col-subscribe { grid-column: auto; }
    }

    /* Social icons – desktop pe bhi show karo */
    .wm-f-brand-socials {
        display: flex !important;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }
    .wm-f-social-circle svg {
        width: 16px;
        height: 16px;
    }

    /* Disclaimer Highlight */
    .wm-f-disclaimer {
        background: linear-gradient(135deg, #fff3cd, #ffe8a1);
        color: #856404;
        border: 1px solid #ffeeba;
        padding: 14px;
        margin: 20px 0;
        border-radius: 10px;
        font-size: 14px;
        text-align: center;
        font-weight: 500;
        box-shadow: 0 3px 10px rgba(0,0,0,0.05);
    }
    .wm-f-disclaimer strong { font-weight: 700; }

    .uni {
        color: white;
        font-size: 0.83rem;
        font-weight: 600;
        background: #69c5ca;
        padding: 10px 15px;
        border-radius: 25px;
        transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
        display: inline-block;
        margin-left: auto;
    }
    .uni-wrapper {
        align-items: center;
        justify-content: flex-end;
        margin-top: 15px;
        padding: 0 10px;
    }
    .uni:hover {
        background: #caabd5;
        transform: scale(1.05) translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }

    .emergency-wrapper { text-align: center; margin-top: 10px; }
    .emergency-btn {
        display: inline-block;
        padding: 12px 26px;
        font-size: 15px;
        font-weight: 700;
        color: #fff;
        text-decoration: none;
        border-radius: 50px;
        background: #ff003c;
        position: relative;
        letter-spacing: 0.5px;
        transition: 0.3s ease;
        box-shadow: 0 0 5px #ff003c, 0 0 10px #ff003c, 0 0 20px #ff003c, 0 0 40px #ff003c;
        animation: pulseGlow 1.5s infinite alternate;
    }
    .emergency-btn:hover {
        transform: scale(1.08);
        box-shadow: 0 0 10px #ff003c, 0 0 20px #ff003c, 0 0 40px #ff003c, 0 0 80px #ff003c;
    }
    @keyframes pulseGlow {
        from { box-shadow: 0 0 5px #ff003c, 0 0 10px #ff003c, 0 0 20px #ff003c; }
        to   { box-shadow: 0 0 15px #ff003c, 0 0 30px #ff003c, 0 0 60px #ff003c; }
    }

    /* Contact info */
    .wm-f-contact-line {
        font-size: 0.78rem;
        color: #748397;
        margin-top: 12px;
        line-height: 1.7;
    }
    .wm-f-contact-line a {
        color: #13b9dd;
        text-decoration: none;
    }
    .wm-f-contact-line a:hover { text-decoration: underline; }

    @media (max-width: 768px) {

    .wm-footer-inner {
        display: flex !important;
        flex-direction: column !important;
        gap: 20px !important;
        padding: 25px 20px !important;
    }

    /* ALL footer columns */
    .wm-f-col,
    .wm-f-brand,
    .wm-f-col-subscribe {
        width: 100% !important;
        text-align: center;
        padding: 0;
    }

    /* Heading spacing */
    .wm-f-heading {
        margin-bottom: 12px;
        font-size: 1rem;
    }

    /* List reset */
    .wm-f-list {
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .wm-f-list li {
        margin-bottom: 10px;
    }

    .wm-f-list li a {
        display: inline-block;
        font-size: 0.92rem;
    }

    /* Social center */
    .wm-f-brand-socials {
        justify-content: center;
    }

    /* Email box responsive */
    .wm-f-email-row {
        width: 100%;
        flex-direction: column;
        gap: 10px;
    }

    .wm-f-email-input,
    .wm-f-email-btn {
        width: 100%;
    }

    /* Contact line */
    .wm-f-contact-line {
        text-align: center;
    }
}
</style>

<footer class="wm-footer">

    {{-- TOP SECTION — 6 Column Grid --}}
    <div class="wm-footer-inner">

        {{-- COL 1: Brand --}}
        <div class="wm-f-brand">
            <a href="{{ route('wellmindly') }}" class="wm-f-logo">
                <div class="wm-f-logo-top">well<span class="wm-f-logo-dot"></span></div>
                <div class="wm-f-logo-mindly">mindly</div>
            </a>

            <p class="wm-f-desc">
                Your digital sanctuary for mental wellness and emotional balance. Find your center, anywhere.
            </p>

            {{-- Social Icons with Dummy URLs --}}
            @if(!empty($siteInfo['facebook']) || !empty($siteInfo['instagram']) || !empty($siteInfo['linkedin']))
            <div class="wm-f-brand-socials">
                @if(!empty($siteInfo['instagram']))
                <a href="{{ $siteInfo['instagram'] }}" target="_blank" class="wm-f-social-circle" aria-label="Instagram">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                    </svg>
                </a>
                @endif
                @if(!empty($siteInfo['facebook']))
                <a href="{{ $siteInfo['facebook'] }}" target="_blank" class="wm-f-social-circle" aria-label="Facebook">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                    </svg>
                </a>
                @endif
                @if(!empty($siteInfo['linkedin']))
                <a href="{{ $siteInfo['linkedin'] }}" target="_blank" class="wm-f-social-circle" aria-label="LinkedIn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                        <rect x="2" y="9" width="4" height="12"/>
                        <circle cx="4" cy="4" r="2"/>
                    </svg>
                </a>
                @endif
            </div> 
            @endif
        </div>

        {{-- COL 2: Navigation --}}
        <div class="wm-f-col">
            <h4 class="wm-f-heading">Navigation</h4>
            <ul class="wm-f-list">
                <li><a href="{{ route('wellmindly') }}">Home</a></li>
                <li><a href="{{ route('service.new') }}">How It Works</a></li>
                <li><a href="{{ route('talkmindly') }}">TalkMindly</a></li>
                <li><a href="{{ route('for-universities') }}">For Universities</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('blogs') }}">Reflections</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>

        {{-- COL 3: Legal --}}
        <div class="wm-f-col">
            <h4 class="wm-f-heading">Legal</h4>
            <ul class="wm-f-list">
                <li><a href="{{ route('privacy-policies') }}">Privacy Policy</a></li>
                <li><a href="{{ route('term-services') }}">Terms</a></li>
                <li><a href="{{ route('cookie-policy') }}">Cookie Policy</a></li>
                <li><a href="{{ route('disclaimer') }}">Disclaimer</a></li>
            </ul>
        </div>

        {{-- COL 4: Support --}}
        <div class="wm-f-col">
            <h4 class="wm-f-heading">Support</h4>
            <ul class="wm-f-list">
                <li><a href="{{ route('faqs') }}">FAQ</a></li>
                <li><a href="{{ route('contact') }}">Support Center</a></li>
                <li><a href="{{ route('therapists.all') }}">Counsellors</a></li>
                <li><a href="{{ route('emergency-helplines') }}">Immediate Support</a></li>
            </ul>
        </div>

        {{-- COL 5: Join --}}
        <div class="wm-f-col">
            <h4 class="wm-f-heading">Join</h4>
            <ul class="wm-f-list">
                <li><a href="{{ route('customer-registration-form') }}">Customer Registration</a></li>
                <li><a href="{{ route('therapist-registration-form') }}">Counsellor Registration</a></li>
                <li><a href="{{ route('university.login') }}">University Login</a></li>
                <li><a href="{{ route('create.university') }}">Register as University</a></li>
            </ul>
        </div>

        {{-- COL 6: Stay Connected --}}
        <div class="wm-f-col-subscribe">
            <h4 class="wm-f-heading">Stay Connected</h4>
            <p class="wm-f-subscribe-text">
                Receive weekly mindfulness prompts in your inbox.
            </p>
            <div class="wm-f-email-row">
                <input type="email" id="footer-newsletter-email" class="wm-f-email-input" placeholder="email address">
                <input type="hidden" id="footer-newsletter-source" value="footer">
                <button class="wm-f-email-btn" id="footer-newsletter-btn">→</button>
            </div>

            <div class="wm-f-contact-line">
                <strong style="color: #035c59;">Start the right conversation</strong><br>
                <a href="mailto:info@wellmindly.com">info@wellmindly.com</a><br>
                <span style="font-size: 0.7rem; color: #94a3b8;">
                    For students: Start with the 2-minute check-in<br>
                    For universities: Request a partnership conversation<br>
                    For counselors: Register interest to collaborate
                </span>
            </div>

            <p id="footer-newsletter-msg" style="font-size: 0.78rem; margin-top: 8px; min-height: 18px; display: none;"></p>
        </div>

    </div>

    {{-- Disclaimer --}}
    <div class="wm-f-disclaimer">
        ⚠️ <strong>WellMindly is a non-medical platform for emotional wellbeing support. It is not an emergency service and does not provide diagnosis or treatment. For urgent support, visit Immediate Support.</strong>
        <!-- <div class="emergency-wrapper" style="margin-top: 12px;">
            <a href="{{ route('emergency-helplines') }}" class="emergency-btn">🚨 Immediate Support</a>
        </div> -->
    </div>

    {{-- Divider --}}
    <div class="wm-f-divider"></div>

    {{-- Bottom --}}
    <div class="wm-f-bottom">
        <p class="wm-f-copy">© 2026 wellmindly. Find Your Balance.</p>
        <div class="wm-f-bottom-icons"></div>
    </div>

</footer>