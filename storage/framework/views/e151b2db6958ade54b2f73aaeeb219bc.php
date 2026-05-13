
<!--<div class="page-bg-wrap">-->
    <nav class="navbar">
        <a href="<?php echo e(route('wellmindly')); ?>" class="logo">
            <div class="logo-top">well <span class="logo-dot"></span></div>
            <div class="logo-bottom">mindly</div>
        </a>

        <ul class="nav-links">
            <li><a href="<?php echo e(route('wellmindly')); ?>" class="<?php echo e(request()->is('/') ? 'active' : ''); ?>">Home</a></li>
				
			<li><a href="<?php echo e(route('service.new')); ?>" class="<?php echo e(request()->is('services') ? 'active' : ''); ?>">Services</a></li>
            <li><a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->is('about_us') ? 'active' : ''); ?>">About us</a></li>
            <li><a href="<?php echo e(route('contact')); ?>" class="<?php echo e(request()->is('contact_us') ? 'active' : ''); ?>">Contact</a></li>
			<?php if(auth()->guard()->check()): ?>
    
<?php else: ?>
            <li class="nav-item dropdown">
                <a href="#" class="">Registration ▾</a>
                <ul class="dropdown-menu">
                    <li><a href="<?php echo e(route('customer-registration-form')); ?>">Customer Registration</a></li>
                    <li><a href="<?php echo e(route('therapist-registration-form')); ?>">Counsellor Registration</a></li>
                </ul>
            </li>
			<?php endif; ?>
            <li><a href="<?php echo e(route('blogs')); ?>" class="<?php echo e(request()->routeIs('blogs') || request()->routeIs('blog.show') ? 'active' : ''); ?>">Blog</a></li>
        </ul>

        <div class="nav-actions">
            <div class="nav-item dropdown">
                <?php if(Auth::guard('university')->check()): ?>
                    <a class="custom-btn" href="<?php echo e(route('university.dashboard')); ?>">🏠 Dashboard</a>
                <?php elseif(auth()->check()): ?>
                    <?php if(auth()->user()->role == 'admin'): ?>
                        <a class="custom-btn" href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
                    <?php elseif(auth()->user()->role == 'therapist'): ?>
                        <a class="custom-btn" href="<?php echo e(route('therapist.dashboard')); ?>">Dashboard</a>
                    <?php elseif(auth()->user()->role == 'user'): ?>
                        <a class="custom-btn" href="<?php echo e(route('customer.dashboard')); ?>">Dashboard</a>
                    <?php else: ?>
                        <form method="post" action="<?php echo e(route('logout')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="nav-link login-btn nav-btn">Logout</button>
                        </form>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="#" class="btn-login nav-links">Login ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="<?php echo e(route('login')); ?>">🩺 Counsellor Login</a></li>
                        <li><a href="<?php echo e(route('login')); ?>">👥 Customer Login</a></li>
                        <li><a href="<?php echo e(route('university.login')); ?>">🎓 University Login</a></li>
                    </ul>
                <?php endif; ?>
            </div>
            <a href="<?php echo e(route('offer-therapist')); ?>" class="btn-getstarted">Get Started</a>
        </div>

        <button class="hamburger" id="ham" onclick="toggleMobile()" aria-label="Open menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <?php echo $__env->yieldContent('hero'); ?>
<!-- div --><?php /**PATH C:\xampp2\htdocs\therpy\resources\views/homenew/template/header.blade.php ENDPATH**/ ?>