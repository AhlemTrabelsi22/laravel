<!-- Start Header Area -->
<header class="header navbar-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="nav-inner">
                    <!-- Start Navbar -->
                    <nav class="navbar navbar-expand-lg">
                        <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                            <img src="<?php echo e(asset('template/images/logo/white-logo.png')); ?>" alt="<?php echo e(config('app.name')); ?>">
                        </a>
                        <button class="navbar-toggler mobile-menu-btn" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                            <span class="toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse sub-menu-bar" id="navbarSupportedContent">
                            <ul id="nav" class="navbar-nav ms-auto">
                                <li class="nav-item">
                                    <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" aria-label="Toggle navigation">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?php echo e(route('about')); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" aria-label="Toggle navigation">About</a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse"
                                        data-bs-target="#submenu-1-1" aria-controls="navbarSupportedContent"
                                        aria-expanded="false" aria-label="Toggle navigation">Pages</a>
                                    <ul class="sub-menu collapse" id="submenu-1-1">
                                        <li class="nav-item"><a href="<?php echo e(route('about')); ?>">About Us</a></li>
                                        <li class="nav-item"><a href="<?php echo e(route('pricing')); ?>">Our Pricing</a></li>
                                        <?php if(auth()->guard()->guest()): ?>
                                            <li class="nav-item"><a href="<?php echo e(route('login')); ?>">Sign In</a></li>
                                            <li class="nav-item"><a href="<?php echo e(route('register')); ?>">Sign Up</a></li>
                                        <?php else: ?>
                                            <li class="nav-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                                        <?php endif; ?>
                                    </ul>
                                </li> -->
                                <li class="nav-item">
                                    <a href="<?php echo e(route('listings.index')); ?>" class="<?php echo e(request()->routeIs('listings.*') ? 'active' : ''); ?>" aria-label="Toggle navigation">Listings</a>
                                </li>
                               <li class="nav-item">
    <a href="<?php echo e(route('repair.requests.index')); ?>" 
       class="<?php echo e(request()->routeIs('repair.requests.*') ? 'active' : ''); ?>" 
       aria-label="Toggle navigation">
        Repair Requests
    </a>
</li>

<li class="nav-item">
    <a href="<?php echo e(route('repair.requests.pending')); ?>" 
       class="<?php echo e(request()->routeIs('repair.requests.pending') ? 'active' : ''); ?>" 
       aria-label="Toggle navigation">
       Pending Repair Requests
    </a>
</li>
<li class="nav-item">
    <a href="<?php echo e(route('repair.requests.accepted')); ?>" 
       class="<?php echo e(request()->routeIs('repair.requests.accepted') ? 'active' : ''); ?>">
       Products to Repair
    </a>
</li>

<li class="nav-item">
    <a href="<?php echo e(route('repair.tickets.history')); ?>" 
       class="<?php echo e(request()->routeIs('repair.tickets.history') ? 'active' : ''); ?>">
        View Tickets
    </a>
</li>


                                                                </li>
                                 <li class="nav-item">
                                    <a href="<?php echo e(route('front.questions.index')); ?>" class="<?php echo e(request()->routeIs('front.questions.index') ? 'active' : ''); ?>" aria-label="Toggle navigation">Forum</a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a href="<?php echo e(route('blog.index')); ?>" class="<?php echo e(request()->routeIs('blog.*') ? 'active' : ''); ?>" aria-label="Toggle navigation">Blogs</a>
                                </li> -->
                                <li class="nav-item">
                                    <a href="<?php echo e(route('contact')); ?>" class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>" aria-label="Toggle navigation">Contact</a>
                                </li>
                                <?php if(auth()->guard()->guest()): ?>
                                    <li class="nav-item d-md-none">
                                        <a href="<?php echo e(route('login')); ?>" class="<?php echo e(request()->routeIs('login') ? 'active' : ''); ?>" aria-label="Toggle navigation">Login</a>
                                    </li>
                                    <li class="nav-item d-lg-none">
                                        <a href="<?php echo e(route('register')); ?>" class="<?php echo e(request()->routeIs('register') ? 'active' : ''); ?>" aria-label="Toggle navigation">Sign Up</a>
                                    </li>
                                <?php endif; ?>
                                <?php if(auth()->guard()->check()): ?>
                                    <li class="nav-item">
                                        <a class="dd-menu collapsed" href="javascript:void(0)" data-bs-toggle="collapse"
                                            data-bs-target="#submenu-1-3" aria-controls="navbarSupportedContent"
                                            aria-expanded="false" aria-label="Toggle navigation"><?php echo e(Auth::user()->name); ?></a>
                                        <ul class="sub-menu collapse" id="submenu-1-3">
                                            <li class="nav-item"><a href="<?php echo e(route('profile.edit')); ?>">Profile</a></li>
                                            <li class="nav-item">
                                                <form method="POST" action="<?php echo e(route('logout')); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="dropdown-item" style="background: none; border: none; padding: 0; cursor: pointer; text-align: left; width: 100%;">
                                                        Logout
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </div> <!-- navbar collapse -->
                        <div class="button home-btn">
                            <?php if(auth()->guard()->guest()): ?>
                                <a href="<?php echo e(route('login')); ?>" class="btn btn-white-header d-none d-md-inline-block">Login</a>
                                <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-header d-none d-lg-inline-block">Sign Up</a>
                            <?php else: ?>
                                <a href="<?php echo e(route('listings.create')); ?>" class="btn btn-white-header">
                                    <i class="lni lni-plus"></i> Post Listing
                                </a>
                                <a href="<?php echo e(route('dashboard')); ?>" class="btn btn-outline-header">Dashboard</a>
                            <?php endif; ?>
                        </div>
                    </nav>
                    <!-- End Navbar -->
                </div>
            </div>
        </div>
    </div>
</header>
<!-- End Header Area -->
<?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/layouts/partials/header.blade.php ENDPATH**/ ?>