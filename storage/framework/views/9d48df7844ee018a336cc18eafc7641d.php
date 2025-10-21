<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('page_title', 'Dashboard'); ?>

<?php $__env->startSection('breadcrumb_items'); ?>
    <li>Dashboard</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('front.layouts.partials.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Start Dashboard Area -->
    <section class="dashboard section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="inner-content">
                        <div class="alert alert-success mb-4">
                            <h4 class="mb-0">Welcome back, <?php echo e(Auth::user()->name); ?>!</h4>
                        </div>

                        <div class="row">
                            <!-- Stats Cards -->
                            <div class="col-lg-4 col-md-6 col-12 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="lni lni-shopping-basket" style="font-size: 48px; color: #4361ee;"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h3 class="mb-0">0</h3>
                                                <p class="text-muted mb-0">My Listings</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 col-12 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="lni lni-bookmark" style="font-size: 48px; color: #f72585;"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h3 class="mb-0">0</h3>
                                                <p class="text-muted mb-0">Saved Items</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-6 col-12 mb-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <i class="lni lni-comments" style="font-size: 48px; color: #4cc9f0;"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h3 class="mb-0">0</h3>
                                                <p class="text-muted mb-0">Messages</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <h3 class="mb-4">Quick Actions</h3>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <a href="#" class="btn btn-primary btn-block w-100">
                                    <i class="lni lni-plus"></i> Create Listing
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <a href="#" class="btn btn-primary btn-block w-100">
                                    <i class="lni lni-search"></i> Browse Listings
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <a href="<?php echo e(route('profile.edit')); ?>" class="btn btn-primary btn-block w-100">
                                    <i class="lni lni-user"></i> Edit Profile
                                </a>
                            </div>
                            <div class="col-lg-3 col-md-6 col-12 mb-3">
                                <a href="<?php echo e(route('contact')); ?>" class="btn btn-primary btn-block w-100">
                                    <i class="lni lni-envelope"></i> Contact Us
                                </a>
                            </div>
                        </div>

                        <!-- User Info -->
                        <div class="row mt-5">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4>Account Information</h4>
                                        <hr>
                                        <p><strong>Name:</strong> <?php echo e(Auth::user()->name); ?></p>
                                        <p><strong>Email:</strong> <?php echo e(Auth::user()->email); ?></p>
                                        <p><strong>Account Type:</strong> <?php echo e(ucfirst(Auth::user()->role ?? 'User')); ?></p>
                                        <p><strong>Member Since:</strong> <?php echo e(Auth::user()->created_at->format('F d, Y')); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Dashboard Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\code\esprit\AWA\week 1\Laravel5TWIN6\resources\views/dashboard.blade.php ENDPATH**/ ?>