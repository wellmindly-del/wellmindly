

<?php $__env->startSection('title', 'Well Mindly – You Don\'t Have to Carry It Alone'); ?>

<?php $__env->startSection('metadata'); ?>
 
<?php $__env->stopSection(); ?>

<?php $__env->startSection('hero'); ?>
<section class="hero" id="home">
    <div class="hero-left">
        <h1 class="hero-h1 a1">
            You <span class="it-purple">Don't</span> Have to<br>
            <span class="it-purple">Carry</span> It <span class="it-purple">Alone.</span>
        </h1>
        <p class="hero-p a2">
            We provide a safe and supportive space to help you
            understand your feelings, develop coping strategies,
            and move forward with confidence.
        </p>
        <div class="hero-btns a3">
			<?php
				    $userId = auth()->id(); 
			    $latestAssessment = \App\Models\Assessment::where('user_id', $userId)
                        ->latest()
                        ->first();
						
				$riskLevel = $latestAssessment->risk_level ?? null; 
						
		    ?>
			
            <?php if(
        !$latestAssessment
        || $latestAssessment->is_completed != 1
        || $riskLevel === 'high'
    ): ?>

	<a href="<?php echo e(route('participation.consent')); ?>" class="btn-teal">Start Your Journey </a>
<?php else: ?>

	<a href="<?php echo e(route('participation.consent')); ?>" class="btn-teal">Start Your Journey </a>
<?php endif; ?>

    <a href="<?php echo e(route('customer.welltest')); ?>" class="btn-lavender">
        How Have You Been Feeling?
    </a>
        </div>
    </div> 
    <div class="hero-right a4">
        <div class="hero-card">
            <img src="<?php echo e(asset('assets/wellmindly/svgboy.png')); ?>" alt="Relaxed student illustration">
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>



	


<section class="tools-section" id="services">
<div class="ab-stats">
    <?php
        $stats = [
            ['num' => '50k+',  'lbl' => 'Students Helped', 'color' => '#449194'],
            ['num' => '200+',  'lbl' => 'Mindful Experts', 'color' => '#6f557a'],
            ['num' => '94%',   'lbl' => 'Stress Reduction', 'color' => '#449194'],
            ['num' => '12M+',  'lbl' => 'Minutes Meditated', 'color' => '#6f557a'],
        ];
    ?>
    <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="ab-stat reveal">
            <div class="ab-stat-num" style="color: <?php echo e($s['color']); ?>;"><?php echo e($s['num']); ?></div>
            <div class="ab-stat-lbl"><?php echo e($s['lbl']); ?></div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
    <svg class="bg-wave" viewBox="0 0 1440 300" preserveAspectRatio="none">
        <defs>
            <filter id="shadow" x="-50%" y="-50%" width="200%" height="200%">
                <feDropShadow dx="5" dy="0" stdDeviation="5" flood-color="black" flood-opacity="0.3" />
                <feDropShadow dx="-5" dy="0" stdDeviation="5" flood-color="black" flood-opacity="0.3" />
            </filter>
        </defs>
        <path d="M0,220 C880,270 400,10 1200,20 C1300,30 1300,30 1440,60" fill="none" stroke="#d6c2ea" stroke-width="20" opacity="0.2" filter="url(#shadow)"/>
    </svg>

    <div class="tools-header">
        <h2 class="tools-h2 reveal">
            <span class="it-teal">Simple</span> Tools for<br>
            Real <span class="it-purple2">Student Life</span>
        </h2>
        <p class="tools-sub reveal">
            Everything you need to understand your emotions and<br>
            take the next step forward.
        </p> 
    </div>

    <div class="tools-grid">
        <div class="tool-card c-purple reveal">
            <div class="tool-thumb">
                <img src="<?php echo e(asset('public/assets/wellmindly/mobile1.png')); ?>" alt="Quick Emotional Check-In">
            </div>
            <div class="tool-body">
                <div class="tool-title col-purple">Quick Emotional<br>Check-In</div>
                <p class="tool-desc">A 2-minute daily mood check to understand how you're feeling right now.</p>
                <a href="<?php echo e(route('customer.dashboard.trends')); ?>" class="btn-sm p">Learn more</a>
            </div>
        </div>
        <div class="tool-card c-teal reveal">
            <div class="tool-thumb">
                <img src="<?php echo e(asset('public/assets/wellmindly/message.png')); ?>" alt="Guided Anxiety Tools">
            </div>
            <div class="tool-body">
                <div class="tool-title col-teal">Calm & Clarity<br>Tools</div>
                <p class="tool-desc">A 2-minute daily mood check to understand how you're feeling right now.</p>
                <a href="<?php echo e(route('customer.tools.library')); ?>" class="btn-sm t">Learn more</a>
            </div>
        </div>
        <div class="tool-card c-teal reveal">
            <div class="tool-thumb">
                <img src="<?php echo e(asset('public/assets/wellmindly/two.png')); ?>" alt="Talk to a Counselor" style="height:262px;">
            </div>
            <div class="tool-body">
                <div class="tool-title col-teal">Talk to a<br>Counselor</div>
                <p class="tool-desc">Book a private session with a verified counselor anytime.</p>
                <a href="<?php echo e(route('customer.counseling.start')); ?>" class="btn-sm t">Learn more</a>
            </div>
        </div>
        <div class="tool-card c-purple reveal">
            <div class="tool-thumb">
                <img src="<?php echo e(asset('public/assets/wellmindly/news.png')); ?>" alt="Personal Dashboard">
            </div>
            <div class="tool-body">
                <div class="tool-title col-purple">Personal<br>Dashboard</div>
                <p class="tool-desc">Track your emotional wellness journey week by week.</p>
                <a href="<?php echo e(route('customer.personaldashboard.trends')); ?>" class="btn-sm p">Learn more</a>
            </div>
        </div>
    </div>
</section>


<section class="vision-section" id="about">
    <div class="vision-img reveal">
        <img src="<?php echo e(asset('public/assets/wellmindly/sun.png')); ?>" alt="Our Vision illustration">
    </div>
    <div class="vision-text">
        <h2 class="reveal">Our <span class="it-tealad">Vision</span></h2>
        <p class="reveal">
            A future where emotional clarity is part of education.
            Seeking help should feel natural and safe — woven into
            the everyday student experience.
        </p>
        <a href="#" class="btn-teal reveal">Learn About Us</a>
    </div>
</section>


<section class="safety-section" id="registration">
    <svg class="bg-wavead" viewBox="0 0 1440 600" preserveAspectRatio="none">
        <defs>
            <filter id="shadow2" x="-50%" y="-50%" width="200%" height="200%">
                <feGaussianBlur in="SourceAlpha" stdDeviation="25" result="blur"/>
                <feComponentTransfer in="blur" result="faded">
                    <feFuncA type="linear" slope="0.3" intercept="0"/>
                </feComponentTransfer>
                <feFlood flood-color="green" result="color"/>
                <feComposite in="color" in2="faded" operator="in" result="shadow"/>
                <feMerge>
                    <feMergeNode in="shadow"/>
                    <feMergeNode in="SourceGraphic"/>
                </feMerge>
            </filter>
        </defs>
        <path d="M0,250 C560,-200 490,750 2200,600 C1600,180 1520,120 1440,90" fill="none" stroke="#c4eae9" stroke-width="28" opacity="0.4" filter="url(#shadow2)"/>
    </svg>

    <h2 class="safety-h2 reveal">
        <span class="it-purple2">Safety &amp;</span>
        <span style="font-size:1.05em; font-weight:500;">Ethics</span>
    </h2>
    <p class="safety-sub reveal">Transparent about what we are and what we are not</p>
    <div class="ethics-list">
        <?php
            $pillars = [
                'Non-medical wellness platform',
                'Structured emotional support',
                'Consent, privacy &amp; ethics',
                'Clear pathways for care',
                'Meaningful engagement always',
            ];
        ?>
        <?php $__currentLoopData = $pillars; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ethics-pill reveal"><?php echo $pill; ?></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="cta-section" id="contact">
    <h2 class="cta-h2 reveal">
        Find <span class="it-tealad">Support,</span><br>
        <span class="it-purple2">Guidance,</span> and<br>
        <span class="it-tealad">Balance.</span>
    </h2>
    <div class="reveal">
        <a href="#" class="btn-teal" style="font-size:16px; padding:16px 44px;">Find Support Now</a>
    </div>
</section> 
<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\therpy\resources\views/homenew/ui/wellmindly.blade.php ENDPATH**/ ?>