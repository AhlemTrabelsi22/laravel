<?php $__env->startSection('title', 'About Us'); ?>
<?php $__env->startSection('page_title', 'About Us'); ?>
<?php $__env->startSection('meta_description', 'Learn more about Waste2Product and our mission to create a sustainable future through innovative waste management solutions.'); ?>

<?php $__env->startSection('breadcrumb_items'); ?>
    <li>About Us</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('front.layouts.partials.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Start Features Area -->
    <section class="freatures section bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12">
                    <div class="image wow fadeInLeft" data-wow-delay=".3s">
                        <img src="<?php echo e(asset('template/images/Waste2Product_About_Image.png')); ?>" alt="About Us">
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="content">
                        <h3 class="heading wow fadeInUp" data-wow-delay=".5s">
                            <span>Our Mission</span>Building a sustainable<br> future through
                            waste management
                        </h3>
                        <p class="wow fadeInUp" data-wow-delay=".6s" style="margin-bottom: 30px;">
                            Waste2Product is dedicated to transforming the way we think about waste. We believe that what one person considers waste, another can turn into a valuable resource.
                        </p>
                        <div class="single-feature wow fadeInUp" data-wow-delay=".7s">
                            <div class="f-icon">
                                <i class="lni lni-leaf"></i>
                            </div>
                            <h4>Sustainable Solutions</h4>
                            <p>We provide innovative platforms that connect waste producers with recyclers, creating a circular economy.</p>
                        </div>
                        <div class="single-feature wow fadeInUp" data-wow-delay=".8s">
                            <div class="f-icon">
                                <i class="lni lni-users"></i>
                            </div>
                            <h4>Community Driven</h4>
                            <p>Our marketplace is powered by a community of environmentally conscious individuals and businesses.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Features Area -->

    <!-- Start Services Area -->
    <section id="services" class="services section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-title">
                        <h3 class="wow zoomIn" data-wow-delay=".2s">What We Do</h3>
                        <h2 class="wow fadeInUp" data-wow-delay=".4s">Our Services</h2>
                        <p class="wow fadeInUp" data-wow-delay=".6s">Comprehensive waste management solutions for a sustainable future.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".2s">
                    <div class="single-service">
                        <div class="main-icon">
                            <i class="lni lni-shopping-basket"></i>
                        </div>
                        <h4 class="text-title">Waste Marketplace</h4>
                        <p>Connect with buyers and sellers of recyclable materials through our secure platform.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".4s">
                    <div class="single-service">
                        <div class="main-icon">
                            <i class="lni lni-layers"></i>
                        </div>
                        <h4 class="text-title">Category Management</h4>
                        <p>Organized waste categories including plastic, metal, paper, and electronic waste.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-12 wow fadeInUp" data-wow-delay=".6s">
                    <div class="single-service">
                        <div class="main-icon">
                            <i class="lni lni-graph"></i>
                        </div>
                        <h4 class="text-title">Impact Analytics</h4>
                        <p>Track your environmental contribution with comprehensive reporting tools.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Services Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/pages/about.blade.php ENDPATH**/ ?>