


<?php $__env->startSection('title', 'Mental Wellness Services – Well Mindly'); ?>

<?php $__env->startSection('metadata'); ?>
<style>
/* ══════════════════════════════════════════
   SERVICES PAGE – Exact Figma Match
   Prefix: sv- (no conflict)
══════════════════════════════════════════ */

/* ── HERO ── */
.sv-hero {
    max-width: 1350px;
    margin: 0 auto;
    padding: 80px 60px 60px 94px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    min-height: 480px;
}
.sv-hero-left {}
.sv-hero-left h1 {
    font-family: 'DM Sans', sans-serif;
    font-size: clamp(2.4rem, 5.5vw, 4.4rem);
    font-weight: 700;
    color: #00696d;
    line-height: 1.1;
    margin-bottom: 6px;
}
.sv-hero-left h1 .sv-h1-italic {
   /* font-family: 'Playfair Display', Georgia, serif;*/
   font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 400;
    color: #00696d00696d;
    display: block;
    font-size: clamp(3rem, 5vw, 5rem);
}
.sv-hero-left p {
    margin-top: 18px;
    font-size: 0.97rem;
    line-height: 1.75;
    max-width: 400px;
}
.sv-hero-btns {
    display: flex;
    gap: 14px;
    margin-top: 32px;
    flex-wrap: wrap;
}
.sv-btn-dark {
    display: inline-block;
    background: #0e6b5e;
    color: #fff;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.92rem;
    font-weight: 600;
    padding: 18px 28px;
    border-radius: 50px;
    text-decoration: none;
    transition: background 0.2s, transform 0.2s;
}
.sv-btn-dark:hover { background: #0a4f46; transform: translateY(-2px); }
.sv-btn-outline {
    display: inline-block;
    /*background: transparent;*/
    background: #f3d2fe;
    color: #a78bc4;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.92rem;
    font-weight: 600;
    padding: 18px 28px;
    border-radius: 50px;
    border: 1.5px solid #d6c2ea;
    text-decoration: none;
    transition: background 0.2s, color 0.2s;
}
.sv-btn-outline:hover { background: #ede8f7; color: #a78bc4; }

.sv-hero-right {
    display: flex;
    align-items: center;
    justify-content: center;
	min-height: auto;
}
.sv-hero-img-card {
   /* background: linear-gradient(145deg, #5ecac8 0%, #8ed4d2 100%);*/
    border-radius: 28px;
    width: 540px;
    height: 490px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.sv-hero-img-card img {
    width: 102%;
    height: 100%;
    object-fit: contain;
}

/* ── OFFERINGS SECTION ── */
.sv-offerings {
    background: #f4f7f7;
    padding: 70px 60px;
}
.sv-offerings-header {
    max-width: 1200px;
    margin: 0 auto 48px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 40px;
}
.sv-offerings-header-left {}
.sv-offerings-label {
    font-size: 0.72rem;
    font-weight: 500;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #036b6f;
    margin-bottom: 8px;
}
.sv-offerings-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-style: italic;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    font-weight: 400;
    line-height: 1.2;
}
.sv-offerings-header-right {
    max-width: 320px;
    font-size: 0.9rem;
    color: #4f5959;
    line-height: 1.75;
    padding-top: 32px;
    flex-shrink: 0;
}

/* 3-column service cards grid */
.sv-cards-grid {
    max-width: 1200px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.sv-svc-card {
    background: #fff;
    border-radius: 35px;
    padding: 45px 28px 50px;
    transition: transform 0.2s, box-shadow 0.2s;
}
.sv-svc-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 28px rgba(19,185,221,0.10);
}
.sv-svc-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex; 
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    font-size: 1.3rem;
}
.sv-svc-icon.ic-purple { background: #ede8f7; }
.sv-svc-icon.ic-teal   { background: #e0f7f7; }
.sv-svc-card h3 {
	font-family: 'Newsreader', serif;
    font-size: 1rem;
    font-weight: 500;
    color: #1a3a3a;
    margin-bottom: 25px;
}

.sv-svc-card h2 {
	font-family: 'Newsreader', serif;
    font-size: 1.08rem;
    font-weight: 500;
    color: #035c59;
    margin-bottom: 15px;
}
.sv-svc-card p {
    font-size: 0.88rem;
    color: #5f6868;
    line-height: 1.7;
}

/* ── HOW IT WORKS ── */
.sv-how {
    padding: 80px 60px;
    text-align: center;
    background: #fff;
}
.sv-how-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #6a9090;
    margin-bottom: 10px;
}
.sv-how-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-style: italic;
    font-size: clamp(1.8rem, 3vw, 3.4rem);
    font-weight: 300;
    color: #1a3a3a;
    margin-bottom: 12px;
}
.sv-how-sub {
    font-size: 0.99rem;
    margin-bottom: 56px;
}
.sv-steps {
    max-width: 900px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
}
.sv-step {}
.sv-step-num {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    border: 1.5px solid #cddede;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    font-weight: 600;
    color: #3d6060;
    margin: 0 auto 20px;
    background: #fff;
}

.wellness {
    font-family: 'Newsreader', serif;
    font-size: clamp(3rem, 5vw, 5rem);
    font-weight: 400;
    color: #00696d;
    line-height: 1.1;
    margin-bottom: 6px;
}


.sv-step h3 {
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 10px;
    margin-top: 18px;
}
.sv-step p {
    font-size: 0.88rem;
    color: #5c6666;
    line-height: 1.7;
}

.wm-f-divider {
    width: calc(100% - 120px);
    max-width: 1200px;
    margin: 0 auto;
    height: 1px;
    background: #bfc1c5;
}

/* ── TESTIMONIALS ── */
.sv-testimonials {
    padding: 80px 60px;
    background: #f4f7f7;
    text-align: center;
}
.sv-testimonials-title {
    font-family: 'Playfair Display', Georgia, serif;
    font-style: italic;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    font-weight: 400;
    color: #1a3a3a;
    margin-bottom: 48px;
}
.sv-testi-grid {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.sv-testi-card {
    background: #e7f5f5;
    border-radius: 45px;
    padding: 35px 24px 70px;
    text-align: left;
    position: relative;
}
.sv-testi-quote {
    position: absolute;
    top: 20px;
    right: 24px;
    font-size: 2.5rem;
    line-height: 1;
    color: #e0f7f7;
    font-family: Georgia, serif;
}
.sv-testi-card p {
    font-size: 1.3rem;
	font-family: 'Inter', sans-serif;
    color: #3d6060;
    line-height: 1.45;
    margin-bottom: 24px;
    font-style: italic;
}
.sv-testi-author {
    display: flex;
    align-items: center;
    gap: 12px;
}
.sv-testi-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(145deg, #c4eae9, #d6c2ea);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.sv-testi-name {
	font-family: 'Inter', sans-serif;
    font-size: 0.88rem;
    font-weight: 600;
    color: #1a3a3a;
}
.sv-testi-role {
    font-size: 0.78rem;
    color: #6a9090;
    margin-top: 2px;
}

/* ── CTA BANNER ── */
.sv-cta-banner {
    margin: 0 110px 60px;
    background: linear-gradient(135deg, #0e6b5e 0%, #13b9dd 100%);
    border-radius: 50px;
    padding: 60px 40px 120px;
    text-align: center;
}
.sv-cta-banner h2 {
   font-family: 'Newsreader', serif;
    font-size: clamp(2.6rem, 4vw, 3.2rem);
    font-weight: 50;
    color: #fff;
    margin-bottom: 14px;
    line-height: 1.2;
}
.sv-cta-banner p {
    font-size: 0.97rem;
    color: rgba(255,255,255,0.82);
    margin-bottom: 32px;
	padding-top: 20px;
}
.sv-btn-white {
    display: inline-block;
    background: #fff;
    color: #0e6b5e;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.97rem;
    font-weight: 700;
	margin-top: 11px;
    padding: 20px 40px;
    border-radius: 50px;
    text-decoration: none;
    transition: transform 0.2s, box-shadow 0.2s;
}
.sv-btn-white:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.15); }

/* ── REVEAL ── */
.reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.visible { opacity: 1; transform: translateY(0); font-family: 'Newsreader', serif; }

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .sv-hero        { padding: 60px 40px; gap: 40px; }
    .sv-offerings   { padding: 60px 40px; }
    .sv-cards-grid  { grid-template-columns: repeat(2, 1fr); }
    .sv-how         { padding: 60px 40px; }
    .sv-testimonials{ padding: 60px 40px; }
    .sv-cta-banner  { margin: 0 40px 40px; }
}

@media (max-width: 480px) {
    .reveal.visible {
        padding-bottom: 10px;
    }
}
@media (max-width: 860px) {
    .sv-hero                  { grid-template-columns: 1fr; padding: 40px 24px; text-align: center; }
    .sv-hero-left p           { max-width: 100%; }
    .sv-hero-btns             { justify-content: center; }
    .sv-hero-img-card         { width: 260px; height: 260px; }
    .sv-offerings             { padding: 50px 24px; }
    .sv-offerings-header      { flex-direction: column; gap: 12px; }
    .sv-offerings-header-right{ max-width: 100%; padding-top: 0; }
    .sv-cards-grid            { grid-template-columns: 1fr; }
    .sv-how                   { padding: 50px 24px; }
    .sv-steps                 { grid-template-columns: 1fr; gap: 28px; }
    .sv-testimonials          { padding: 50px 24px; }
    .sv-testi-grid            { grid-template-columns: 1fr; }
    .sv-cta-banner            { margin: 0 24px 40px; padding: 40px 24px; }
}

.sv-svc-icon img {
    width: 45px;
    height: 45px;
    object-fit: contain;
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('hero'); ?>

<section style="background:#f4fbfb;">
    <div class="sv-hero">
        <div class="sv-hero-left">
            <h1 class="a1">
                Mental <span class="wellness" >Wellness </span> 
                <span class="sv-h1-italic">Services</span>
            </h1>
            <p class="a2">
                Tailored support for every step of your emotional journey.
                Discover tools and professional guidance designed to nurture
                your inner peace.
            </p>
            <div class="sv-hero-btns a3">
                <a href="#offerings" class="sv-btn-dark">Explore Plans</a>
                <a href="#" class="sv-btn-outline">Take Assessment</a>
            </div>
        </div>
        <div class="sv-hero-right a4">
            <div class="sv-hero-img-card">
                <img src="<?php echo e(asset('public/assets/wellmindly/svgboy.png')); ?>" alt="Mental wellness illustration">
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<section class="sv-offerings" id="offerings">
    <div class="sv-offerings-header">
        <div class="sv-offerings-header-left">
            <p class="sv-offerings-label reveal">OUR OFFERINGS</p>
            <h2 class="sv-offerings-title reveal">Specialized Care</h2>
        </div>
        <p class="sv-offerings-header-right reveal">
            Every mind is unique. We provide diverse pathways to healing and personal growth.
        </p>
    </div>

<!-- agar icon use karna hot o 
<div class="sv-svc-icon ( dolorsvc['ic'] )">(dollorsvc['icon'] )</div>
['icon' => '🌿', 'ic' => 'ic-purple', 'title' => 'Anxiety Relief', 'desc' => 'Evidence-based strategies and calming techniques to manage stress and overwhelm.'], -->
    <div class="sv-cards-grid">
	
		
		        <?php
            $services = [

				['img' => 'public/assets/wellmindly/academic.png', 'ic' => 'ic-teal',  'title' => 'Supporting students with responsibility and depth',  'head' => ' 🔹 FOR UNIVERSITIES', 'desc' => 'Universities today are not only shaping careers. They are shaping lives.
WellMindly supports institutions in building a structured and ethical approach to student wellbeing.
We provide
• Research based assessment frameworks
• Early identification of emotional strain at a broader level
• Aggregate insights that protect individual privacy
• Preventive wellbeing strategies aligned with student realities
• A system that strengthens existing support structures
We help universities move from reacting to problems to preventing them.'],
              ['img' => 'public/assets/wellmindly/icons/Overlay.png', 'ic' => 'ic-purple',  'title' => 'A space that respects real human work', 'head' => ' 🔹 FOR COUNSELLORS',  'desc' => 'We collaborate with qualified counsellors who understand the emotional and developmental needs of students.
WellMindly is designed to support meaningful engagement, not rushed interactions. It creates a space where students feel safe and counsellors can do their work with integrity and care.'],
               
            ];
        ?>
        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $svc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="sv-svc-card reveal">
          
				<div class="sv-svc-icon ">
    <img src="<?php echo e(asset($svc['img'])); ?>" alt="<?php echo e($svc['title']); ?>">
</div>     
                 <h2><?php echo e($svc['head']); ?></h2>
                <h3><?php echo e($svc['title']); ?></h3>
                <p><?php echo e($svc['desc']); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="sv-how">
   <!-- <p class="sv-how-label reveal">HOW IT WORKS</p>-->
    <h2 class="sv-how-title reveal">HOW IT WORKS</h2>
    <p class="sv-how-sub reveal">Three simple steps to starting your wellness journey with wellmindly.</p>

    <div class="sv-steps">
        <?php
            $steps = [
                ['num' => '1', 'title' => 'Choose a Service',      'desc' => 'Browse our catalog and select the support that resonates with your current needs.'],
                ['num' => '2', 'title' => 'Connect with an Expert', 'desc' => 'Get matched with a specialist who aligns with your profile and therapy goals.'],
                ['num' => '3', 'title' => 'Track Your Progress',   'desc' => 'Use our digital tools to monitor your growth and celebrate small victories.'],
            ];
        ?>
        <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="sv-step reveal">
                <div class="sv-step-num"><?php echo e($step['num']); ?></div>
				    <div class="wm-f-divider"></div>
                <h3><?php echo e($step['title']); ?></h3>
                <p><?php echo e($step['desc']); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="sv-testimonials">
    <h2 class="sv-testimonials-title reveal">Community Reflections</h2>

    <div class="sv-testi-grid">
        <?php
            $testimonials = [
                [
                    'text'   => '"The counseling sessions helped me find my voice again. It\'s been the most transformative experience of my year."',
                    'name'   => 'Sarah L.',
                    'role'   => 'Monthly Member',
                    'emoji'  => '👩',
                ],
                [
                    'text'   => '"Peer support groups reminded me that I\'m not alone. The community here is incredibly kind and supportive."',
                    'name'   => 'Michael R.',
                    'role'   => 'Community Lead',
                    'emoji'  => '👨',
                ],
                [
                    'text'   => '"The mindfulness tools are now part of my morning routine. I feel more centered and ready to face the day."',
                    'name'   => 'Elena K.',
                    'role'   => 'Self-care Advocate',
                    'emoji'  => '👩',
                ],
            ];
        ?>
        <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="sv-testi-card reveal">
                <span class="sv-testi-quote">"</span>
                <p><?php echo e($t['text']); ?></p>
                <div class="sv-testi-author">
                    <div class="sv-testi-avatar"><?php echo e($t['emoji']); ?></div>
                    <div>
                        <div class="sv-testi-name"><?php echo e($t['name']); ?></div>
                        <div class="sv-testi-role"><?php echo e($t['role']); ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<div class="sv-cta-banner reveal">
    <h2>Ready to prioritize your mental health?</h2>
    <p>Join thousands of others who have started their journey toward a more balanced life today.</p>
    <a href="#" class="sv-btn-white">Get Started</a>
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

<?php $__env->stopSection(); ?>
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\therpy\resources\views/service.blade.php ENDPATH**/ ?>