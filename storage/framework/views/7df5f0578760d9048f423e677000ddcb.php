<?php $__env->startSection('title', 'Sign In'); ?>
<?php $__env->startSection('meta_description', 'Sign in to your Waste2Product account'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 offset-lg-3 col-md-12 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Sign In</h1>
                        <ul class="breadcrumb-nav">
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li>Sign In</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Account Login Area -->
    <div class="account-login section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-10 offset-md-1 col-12">
                    <form class="card login-form inner-content" method="POST" action="<?php echo e(route('login')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="card-body">
                            <div class="title">
                                <h3>Sign In Now</h3>
                                <p>Sign in by entering the information below.</p>
                            </div>

                            <!-- Session Status -->
                            <?php if(session('status')): ?>
                                <div class="alert alert-success mb-3">
                                    <?php echo e(session('status')); ?>

                                </div>
                            <?php endif; ?>

                            <!-- Errors -->
                            <?php if($errors->any()): ?>
                                <div class="alert alert-danger mb-3">
                                    <ul class="mb-0">
                                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li><?php echo e($error); ?></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <div class="input-head">
                                <div class="form-group input-group">
                                    <label><i class="lni lni-envelope"></i></label>
                                    <input class="form-control" type="email" name="email" id="email"
                                        placeholder="Enter your email" value="<?php echo e(old('email')); ?>" required autofocus>
                                </div>
                                <div class="form-group input-group">
                                    <label><i class="lni lni-lock-alt"></i></label>
                                    <input class="form-control" type="password" name="password" id="password"
                                        placeholder="Enter your password" required>
                                </div>
                            </div>
                            <div class="d-flex flex-wrap justify-content-between bottom-content">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input width-auto" name="remember" id="remember">
                                    <label class="form-check-label">Remember me</label>
                                </div>
                                <?php if(Route::has('password.request')): ?>
                                    <a class="lost-pass" href="<?php echo e(route('password.request')); ?>">Forgot password?</a>
                                <?php endif; ?>
                            </div>
                            <div class="button">
                                <button class="btn" type="submit">Sign In</button>
                            </div>
                            <h4 class="create-account">Don't have an account? 
                                <a href="<?php echo e(route('register')); ?>">Sign Up Here</a>
                            </h4>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- End Account Login Area -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/auth/login.blade.php ENDPATH**/ ?>