


<?php $__env->startSection('title', 'Our Story – Well Mindly'); ?>

<?php $__env->startSection('metadata'); ?>
<style>
/* ══════════════════════════════════════════
   ABOUT PAGE – Exact Figma Match
   Prefix: ab- (no conflict)
══════════════════════════════════════════ */

/* ── HERO ── */
.ab-hero {
    min-height: 320px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 110px 40px 70px;
    /*background: linear-gradient(160deg, #c4eae9 0%, #eef6f5 35%, #e8d8f8 70%, #f4f0fc 100%);*/
       background: 
        radial-gradient(circle at 20% 30%, rgba(255,255,255,0.4), transparent 50%),
        linear-gradient(120deg, #6db6b3, #cfd6dc, #d8b6d6);
    position: relative;
    overflow: hidden;
}
.ab-hero h1 {
   /* font-family: 'DM Sans', sans-serif;*/
   font-family: 'Newsreader', serif;
    font-size: clamp(2.2rem, 5vw, 4.6rem);
    font-weight: 700;
    color: #00696d;
    line-height: 1.1;
    max-width: 980px;
}
.ab-hero h1 em {
   /* font-family: 'Playfair Display', Georgia, serif; */
   font-family: 'Newsreader', serif;
    font-style: italic;
    font-weight: 400;
}
.ab-hero p {
    margin-top: 18px;
    font-size: 1.5rem;
    line-height: 1.75;
    max-width: 700px;
}

/* ── STORY SECTION ── */
.ab-story {
    max-width: 1160px;
    margin: 0 auto;
    padding: 80px 60px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 70px;
    align-items: center;
}
.ab-story-left {
    position: relative;
}
.ab-story-illus-wrap {
    position: relative;
    width: 100%;
}
/* purple blob behind */
.ab-story-blob-purple {
    position: absolute;
    top: -28px;
    left: -28px;
    width: 180px;
    height: 180px;
    background: #e8d8f8;
   /* border-radius: 40% 60% 55% 45% / 50% 40% 60% 50%;*/
   border-radius: 45px;
    z-index: 0;
}
.ab-story-img-card {
    position: relative;
    z-index: 1;
    /*background: linear-gradient(145deg, #5ecac8 0%, #8ed4d2 100%);*/
    border-radius: 28px;
    width: 100%;
    min-height: 360px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
    overflow: hidden;
}
.ab-story-img-card img {
    width: 100%;
    max-width: 425px;
    object-fit: contain;
}

.ab-story-right {}
.ab-story-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    color: #6a9090;
    margin-bottom: 14px;
}
.ab-story-right h2 {
    font-family: 'DM Sans', sans-serif;
    font-size: clamp(1.8rem, 3vw, 1.4rem);
    font-weight: 500;
    color: #1a3a3a;
    line-height: 1.2;
    margin-bottom: 20px;
}
.ab-story-right h2 em {
    font-family: 'Playfair Display', Georgia, serif;
    font-style: italic;
    font-weight: 400;
    color: #3d6060;
}
.ab-story-right p {
    font-size: 0.95rem;
    color: #6f557a;
    line-height: 1.8;
    margin-bottom: 16px;
}

/* ── MISSION & VISION CARDS ── */
.ab-mv {
    max-width: 1160px;
    margin: 0 auto;
    padding: 0 60px 70px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}
.ab-mv-card {
    border-radius: 50px;
    padding: 38px 36px 160px;
    position: relative;
    overflow: hidden;
    min-height: 220px;
}
.ab-mv-card.mission {
    background: linear-gradient(145deg, #5ecac8 0%, #8ed4d2 100%);
}
.ab-mv-card.vision {
    background: linear-gradient(145deg, #e8d8f8 0%, #d6c2ea 100%);
}
.ab-mv-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    /*background: rgba(255,255,255,0.35);*/
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    margin-bottom: 16px;
}
.ab-mv-card h3 {
    font-size: 2.15rem;
    font-weight: 200;
    color: #785e83;
    margin-bottom: 15px;
}
.ab-mv-card.mission h3 { color: #0a5b5f; }
.ab-mv-card p {
    font-size: 1rem;
    line-height: 1.75;
    color: #287d81;
}
.ab-mv-card.vision p { color: #3d3060; }
/* decorative circle */
.ab-mv-deco {
    position: absolute;
    bottom: 50px;
    right: 50px;
    width: 120px;
    height: 120px;
    border-radius: 50%;
   /* background: rgba(255,255,255,0.12);*/
}

/* ── STATS STRIP ── */
.ab-stats {
    background: #fff;
    padding: 48px 60px;
    display: flex;
    justify-content: center;
    gap: 0;
    max-width: 1160px;
    margin: 0 auto;
    border-top: 1px solid #e8f0f0;
    border-bottom: 1px solid #e8f0f0;
}
.ab-stat {
    flex: 1;
    text-align: center;
    padding: 0 24px;
    border-right: 1px solid #e8f0f0;
}
.ab-stat:last-child { border-right: none; }
.ab-stat-num {
	font-family: 'Newsreader', serif;
    font-size: 2.4rem;
    font-weight: 500;
    color: #18777b;
    line-height: 1;
    margin-bottom: 8px;
}
.ab-stat-lbl {
    font-size: 0.55rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
	color: #717a7a;
}

/* ── JOURNEY / TIMELINE ── */
.ab-journey {
    max-width: 700px;
    margin: 0 auto;
    padding: 80px 40px;
    text-align: center;
}
.ab-journey-title {
    font-family: 'DM Sans', sans-serif;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    font-weight: 400;
    color: #1a3a3a;
    margin-bottom: 52px;
}
.ab-journey-title em {
    font-family: 'Playfair Display', Georgia, serif;
    font-style: italic;
}
.ab-timeline {
    position: relative;
    padding-left: 0;
}
/* vertical line */
.ab-timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 1.5px;
    background: #cddede;
    transform: translateX(-50%);
}
.ab-tl-item {
    position: relative;
    display: grid;
    grid-template-columns: 1fr 40px 1fr;
    gap: 0;
    margin-bottom: 44px;
    align-items: start;
}
.ab-tl-left {
    text-align: right;
    padding-right: 28px;
    padding-top: 4px;
}
.ab-tl-right {
    text-align: left;
    padding-left: 28px;
    padding-top: 4px;
}
.ab-tl-center {
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding-top: 4px;
}
.ab-tl-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #13b9dd;
    border: 3px solid #fff;
    box-shadow: 0 0 0 2px #13b9dd;
    flex-shrink: 0;
    margin-top: 3px;
}
.ab-tl-year {
    font-size: 0.78rem;
    font-weight: 700;
    color: #13b9dd;
    letter-spacing: 0.05em;
    margin-bottom: 4px;
}
.ab-tl-phase {
    font-size: 0.82rem;
    font-weight: 700;
    color: #1a3a3a;
    margin-bottom: 6px;
}
.ab-tl-desc {
    font-size: 0.82rem;
    color: #6a9090;
    line-height: 1.65;
}
/* alternate: even items flip */
.ab-tl-item.flip .ab-tl-left { text-align: left; padding-left: 28px; padding-right: 0; order: 3; }
.ab-tl-item.flip .ab-tl-center { order: 2; }
.ab-tl-item.flip .ab-tl-right { text-align: right; padding-right: 28px; padding-left: 0; order: 1; }

/* ── TEAM ── */
.ab-team {
    padding: 80px 60px;
    text-align: center;
    background: #fff;
}
.ab-team-title {
font-family: 'Newsreader', serif;
    font-size: clamp(1.8rem, 3vw, 2.4rem);
    font-weight: 400;
    color: #1a3a3a;
    margin-bottom: 12px;
}
.ab-team-title em {
font-family: 'Newsreader', serif;
    font-style: italic;
}
.ab-team-sub {
    font-size: 0.93rem;
    color: #6a9090;
    margin-bottom: 48px;
}
.ab-team-grid {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 32px;
}
.ab-team-card {
    text-align: center;
	background: gainsboro;
	border-radius:25px;
	padding: 15px;
}
.ab-team-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 16px;
    background: linear-gradient(145deg, #c4eae9, #d6c2ea);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.4rem;
    border: 3px solid #fff;
    box-shadow: 0 4px 16px rgba(19,185,221,0.13);
}
.ab-team-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.ab-team-name {
	font-family: 'Newsreader', serif;
    font-size: 0.97rem;
    font-weight: 600;
    color: #1a3a3a;
    margin-bottom: 4px;
}
.ab-team-role {
    font-size: 0.82rem;
    color: #13b9dd;
    font-weight: 500;
    margin-bottom: 10px;
}
.ab-team-desc {
    font-size: 0.82rem;
    color: #6a9090;
    line-height: 1.65;
}

/* ── JOIN CTA BANNER ── */
.ab-cta {
    margin: 0 auto;
    background: linear-gradient(135deg, #0e6b5e 0%, #13b9dd 100%);
    border-radius: 28px;
	max-width: 910px;
    padding: 70px 60px;
    text-align: center;
}
.ab-cta h2 {
    font-family: 'Newsreader', serif;
    font-size: clamp(1.8rem, 3.5vw, 2.6rem);
    font-weight: 400;
    color: #fff;
    margin-bottom: 14px;
    line-height: 1.2;
}
.ab-cta h2 em {
    font-family: 'Playfair Display', Georgia, serif;
    font-style: italic;
}
.ab-cta p {
    font-size: 0.97rem;
    color: rgba(255,255,255,0.82);
    margin-bottom: 36px;
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}
.ab-btn-white {
    display: inline-block;
    background: #fff;
    color: #0e6b5e;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.97rem;
    font-weight: 700;
    padding: 13px 36px;
    border-radius: 50px;
    text-decoration: none;
    transition: transform 0.2s, box-shadow 0.2s;
}
.ab-btn-white:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.15); }

/* ── REVEAL ── */
.reveal { opacity: 0; transform: translateY(28px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.visible { opacity: 1; transform: translateY(0); margin-bottom: 10px; }

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .ab-story  { padding: 60px 40px; gap: 48px; }
    .ab-mv     { padding: 0 40px 60px; }
    .ab-stats  { padding: 40px; }
    .ab-team   { padding: 60px 40px; }
    .ab-cta    { margin: 0 40px 48px; padding: 56px 40px; }
}
@media (max-width: 860px) {
    .ab-hero   { padding: 90px 24px 52px; }
    .ab-story  { grid-template-columns: 1fr; padding: 48px 24px; gap: 32px; }
    .ab-mv     { grid-template-columns: 1fr; padding: 0 24px 48px; }
    .ab-stats  { flex-wrap: wrap; padding: 32px 24px; gap: 24px; }
    .ab-stat   { flex: 0 0 45%; border-right: none; }
    .ab-journey { padding: 60px 24px; }
    .ab-team-grid { grid-template-columns: repeat(2, 1fr); }
    .ab-team   { padding: 48px 24px; }
    .ab-cta    { margin: 0 24px 40px; padding: 40px 24px; }
}
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('hero'); ?>

<section class="ab-hero">
    <h1 class="a1">The <em>Story</em> Behind Our <em>Mission</em></h1>
    <p class="a2">
        Empowering students to find balance and clarity in an
        ever-changing digital landscape.
    </p>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<section class="ab-story" id="story">

    
    <div class="ab-story-left reveal">
        <div class="ab-story-illus-wrap">
            <div class="ab-story-blob-purple"></div>
            <div class="ab-story-img-card">
                <img src="<?php echo e(asset('public/assets/wellmindly/sun.png')); ?>" alt="Student illustration">
            </div>
        </div>
    </div>

    
    <div class="ab-story-right">
        <p class="ab-story-label reveal">OUR BEGINNINGS</p>
        <h2 class="reveal">
            Born from a need for <em>silence</em> in a noisy world.
        </h2>
        <p class="reveal">
            Wellmindly started in a crowded university library, where we
            realized that academic success shouldn't come at the cost of
            mental well-being. We saw students struggling with burnout,
            anxiety, and the constant pressure of digital perfection.
        </p>
        <p class="reveal">
            Our founders, a group of psychologists and student advocates, set
            out to create a sanctuary — a digital space designed not to addict,
            but to restore. We believe that clarity is the foundation of growth.
        </p>
    </div>
</section>


<div class="ab-mv">
    <div class="ab-mv-card mission reveal">
        <!--<div class="ab-mv-icon">🌿</div>-->
        <div class="ab-mv-icon"><img src="<?php echo e(asset('public/assets/wellmindly/icons/Icon.png')); ?>"></div>
        <h3>Our Mission</h3>
        <p>
            To democratize mental wellness for students globally by
            providing accessible, science-backed tools that foster
            resilience and inner peace.
        </p>
        <div class="ab-mv-deco">
	<!--	<svg width="200" height="200" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
  <rect width="100" height="100" fill="none"/>

  <!-- Center Leaf -->
  <!--<path d="M50 15 
           C60 30, 60 45, 50 60 
           C40 45, 40 30, 50 15Z" 
        stroke="#5AA5A8" stroke-width="3" fill="none"/>

   Left Leaf 
  <path d="M30 45 
           C20 55, 20 70, 35 80 
           C45 65, 45 55, 30 45Z" 
        stroke="#5AA5A8" stroke-width="3" fill="none"/>

   Right Leaf 
  <path d="M70 45 
           C80 55, 80 70, 65 80 
           C55 65, 55 55, 70 45Z" 
        stroke="#5AA5A8" stroke-width="3" fill="none"/>
</svg>-->

<img src="<?php echo e(asset('public/assets/wellmindly/icons/flower.png')); ?>" style="margin-top:30px;">
		</div>
    </div>
    <div class="ab-mv-card vision reveal">
        <!--<div class="ab-mv-icon">👁</div>-->
        <div class="ab-mv-icon"><img src="<?php echo e(asset('public/assets/wellmindly/icons/eye.png')); ?>"></div>
        <h3>Our Vision</h3>
        <p style="color:#8d7298;">
            A world where every student possesses the emotional
            intelligence and self-care practices necessary to thrive
            both academically and personally.
        </p>
        <div class="ab-mv-deco">
<img src="<?php echo e(asset('public/assets/wellmindly/icons/light.png')); ?>">
		
		</div>
    </div>
</div>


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


<section class="ab-journey">
    <h2 class="ab-journey-title reveal">Our <em>Journey</em></h2>

    <div class="ab-timeline">
        <?php
            $timeline = [
                ['year' => '2021', 'phase' => 'Founding Idea',  'desc' => 'Three students in London sketch the first version of Wellmindly.',         'flip' => false],
                ['year' => '2022', 'phase' => 'Beta Launch',    'desc' => 'Partnered with 5 major universities to test our methodology.',               'flip' => true],
                ['year' => '2023', 'phase' => 'Growth & Scale', 'desc' => 'Reached 10,000 active daily users and launched AI personalisation.',         'flip' => true],
                ['year' => '2024', 'phase' => 'Today',          'desc' => 'Expanding into 15 countries and launching clinical research partnerships.',   'flip' => true],
            ];
        ?>
        <?php $__currentLoopData = $timeline; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ab-tl-item <?php echo e($item['flip'] ? 'flip' : ''); ?> reveal">
                <?php if(!$item['flip']): ?>
                    <div class="ab-tl-left">
                        <div class="ab-tl-year"><?php echo e($item['year']); ?></div>
                        <div class="ab-tl-phase"><?php echo e($item['phase']); ?></div>
                        <div class="ab-tl-desc"><?php echo e($item['desc']); ?></div>
                    </div>
                    <div class="ab-tl-center"><div class="ab-tl-dot"></div></div>
                    <div class="ab-tl-right"></div>
                <?php else: ?>
                    <div class="ab-tl-left"></div>
                    <div class="ab-tl-center"><div class="ab-tl-dot"></div></div>
                    <div class="ab-tl-right">
                        <div class="ab-tl-year"><?php echo e($item['year']); ?></div>
                        <div class="ab-tl-phase"><?php echo e($item['phase']); ?></div>
                        <div class="ab-tl-desc"><?php echo e($item['desc']); ?></div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="ab-team">
    <h2 class="ab-team-title reveal">Meet our <em>Compassionate</em> Team</h2>
    <p class="ab-team-sub reveal">The people behind the screens, dedicated to your mental well-being.</p>

    <div class="ab-team-grid">
        <?php
            $team = [
                ['name' => 'Dr. Elena Ross', 'role' => 'Chief Wellness Officer', 'desc' => 'Psychologist with 15 years experience in student mental health.',         'img' => null, 'emoji' => '👩'],
                ['name' => 'Marcus Chan',    'role' => 'Head of Design',         'desc' => 'Passionate about creating calm, accessible digital experiences.',          'img' => null, 'emoji' => '👨'],
                ['name' => 'Sarah J. Miller','role' => 'Community Director',     'desc' => 'Building supportive spaces for students to connect and grow.',             'img' => null, 'emoji' => '👩'],
                ['name' => 'David Okafor',   'role' => 'Technical Lead',         'desc' => 'Ensuring our platform remains a secure, private haven for all.',           'img' => null, 'emoji' => '👨'],
            ];
        ?>
        <?php $__currentLoopData = $team; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="ab-team-card reveal">
                <div class="ab-team-avatar">
                    <?php if(!empty($m['img'])): ?>
                        <img src="<?php echo e(asset('public/assets/wellmindly/' . $m['img'])); ?>" alt="<?php echo e($m['name']); ?>">
                    <?php else: ?>
                        <?php echo e($m['emoji']); ?>

                    <?php endif; ?>
                </div>
                <div class="ab-team-name"><?php echo e($m['name']); ?></div>
                <div class="ab-team-role"><?php echo e($m['role']); ?></div>
                <p class="ab-team-desc"><?php echo e($m['desc']); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<div class="ab-cta reveal">
    <h2>Join Our <em>Community</em></h2>
    <p>
        Take the first step towards a more balanced academic life.
        You don't have to navigate this journey alone.
    </p>
    <a href="#" class="ab-btn-white">Sign Up Now</a>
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
<?php echo $__env->make('homenew.template.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp2\htdocs\therpy\resources\views/newabout.blade.php ENDPATH**/ ?>