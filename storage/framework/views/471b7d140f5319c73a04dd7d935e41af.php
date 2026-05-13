

     <style>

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
		
		.uni {
			color: white;
			font-size: 0.83rem;
			font-weight: 600;
			background: #69c5ca;
			padding: 10px 15px;
			border-radius: 25px;
			transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
		}
		
		.uni:hover {
			background: #caabd5;
			    transform: scale(1.05) translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
		}

        

        .wm-f-disclaimer strong {

            font-weight: 700;

        }
		
		.emergency-wrapper {
    text-align: center;
    margin-top: 10px;
}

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
    
    /* Neon glow */
    box-shadow:
        0 0 5px #ff003c,
        0 0 10px #ff003c,
        0 0 20px #ff003c,
        0 0 40px #ff003c;
    
    animation: pulseGlow 1.5s infinite alternate;
}

/* Hover effect */
.emergency-btn:hover {
    transform: scale(1.08);
    box-shadow:
        0 0 10px #ff003c,
        0 0 20px #ff003c,
        0 0 40px #ff003c,
        0 0 80px #ff003c;
}

/* Pulsing animation */
@keyframes pulseGlow {
    from {
        box-shadow:
            0 0 5px #ff003c,
            0 0 10px #ff003c,
            0 0 20px #ff003c;
    }
    to {
        box-shadow:
            0 0 15px #ff003c,
            0 0 30px #ff003c,
            0 0 60px #ff003c;
    }
}

             </style>

	 







<footer class="wm-footer">



    

    <div class="wm-footer-inner">



        

        <div class="wm-f-brand">

            <a href="<?php echo e(route('wellmindly')); ?>" class="wm-f-logo">

                <div class="wm-f-logo-top">well<span class="wm-f-logo-dot"></span></div>

                <div class="wm-f-logo-mindly">mindly</div>

            </a>



            <p class="wm-f-desc">

                Your digital sanctuary for mental wellness and emotional balance. Find your center, anywhere.

            </p>



            <div class="wm-f-brand-socials">

                <?php if(!empty($siteInfo['facebook'])): ?>

                <a href="<?php echo e($siteInfo['facebook']); ?>" target="_blank" class="wm-f-social-circle">FB</a>

                <?php endif; ?>



                <?php if(!empty($siteInfo['instagram'])): ?>

                <a href="<?php echo e($siteInfo['instagram']); ?>" target="_blank" class="wm-f-social-circle">IG</a>

                <?php endif; ?>



                <a href="#" class="wm-f-social-circle">YT</a>



                <?php if(!empty($siteInfo['linkedin'])): ?>

                <a href="<?php echo e($siteInfo['linkedin']); ?>" target="_blank" class="wm-f-social-circle">IN</a>

                <?php endif; ?>

            </div>

        </div>



        

        <div class="wm-f-cols-row">



            <div class="wm-f-col">

                <h4 class="wm-f-heading">NAVIGATION</h4>

                <ul class="wm-f-list">

                    <li><a href="<?php echo e(route('privacy-policies')); ?>">Privacy Policy</a></li>

                    <li><a href="<?php echo e(route('term-services')); ?>">Terms</a></li>

                    <li><a href="<?php echo e(route('cookie-policy')); ?>">Cookie Policy</a></li>

                    <li><a href="<?php echo e(route('disclaimer')); ?>">Disclaimer</a></li>

                    

                </ul>

            </div>



            <div class="wm-f-col">

                <h4 class="wm-f-heading">Support</h4>

                <ul class="wm-f-list">

                    <li><a href="<?php echo e(route('faqs')); ?>">FAQ</a></li>

                    <!-- <li><a href="#">Careers</a></li> -->

                    <li><a href="<?php echo e(route('contact')); ?>">Support Center</a></li>

					<li><a href="<?php echo e(route('therapists.all')); ?>">Counsellors</a></li>

                </ul>

            </div>



        </div>



        

    <!--    <div class="wm-f-col-subscribe">

            <h4 class="wm-f-heading">SUBSCRIBE</h4>

            <p class="wm-f-subscribe-text">

                Receive weekly mindfulness prompts in your inbox.

            </p>



            <div class="wm-f-email-row">

                <input type="email" class="wm-f-email-input" placeholder="email address">

                <button class="wm-f-email-btn">→</button>

            </div>

        </div> -->
		
		<div class="wm-f-col-subscribe">
    <h4 class="wm-f-heading">SUBSCRIBE</h4>
    <p class="wm-f-subscribe-text">
        Receive weekly mindfulness prompts in your inbox.
    </p>
    <div class="wm-f-email-row">
        <input 
            type="email" 
            id="footer-newsletter-email"
            class="wm-f-email-input" 
            placeholder="email address"
        >
        <input type="hidden" id="footer-newsletter-source" value="footer">
        <button class="wm-f-email-btn" id="footer-newsletter-btn">→</button>
    </div>
    <p id="footer-newsletter-msg" style="
        font-size: 0.78rem;
        margin-top: 8px;
        min-height: 18px;
        display: none;
    "></p>
</div>



    </div>



    

    <div class="wm-f-disclaimer">

     <!--   ⚠️ <strong>WellMindly is not a medical or clinical service.</strong> -->
		⚠️ <strong> WellMindly is a non-medical platform for emotional wellbeing support. It is not an emergency service and does not provide diagnosis or treatment. For urgent support, visit Immediate Support. </strong>
		
			<br>
			<br>
		<div class="emergency-wrapper">
		<a href="<?php echo e(route('emergency-helplines')); ?>" class="emergency-btn">🚨 Immediate Support </a>
		</div>

    </div>



    

    <div class="wm-f-divider"></div>



    

    <div class="wm-f-bottom">

        <p class="wm-f-copy">© 2026 wellmindly. Find Your Balance.</p>
		 <a href="<?php echo e(route('create.university')); ?>" class="uni my-3 no-underline">Register as University</a>

    </div>



</footer><?php /**PATH C:\xampp2\htdocs\therpy\resources\views/homenew/template/footer.blade.php ENDPATH**/ ?>