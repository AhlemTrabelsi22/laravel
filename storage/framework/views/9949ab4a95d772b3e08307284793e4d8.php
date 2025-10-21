<!-- Start Breadcrumbs -->
<div class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 offset-lg-3 col-md-12 col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title"><?php echo $__env->yieldContent('page_title', 'Page'); ?></h1>
                    <ul class="breadcrumb-nav">
                        <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <?php echo $__env->yieldContent('breadcrumb_items'); ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->
<?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/layouts/partials/breadcrumb.blade.php ENDPATH**/ ?>