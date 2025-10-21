<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('page','dashboard'); ?>   
<?php $__env->startSection('content'); ?>
  <div class="p-4 mx-auto max-w-[--breakpoint-2xl] md:p-6">
    <div class="grid grid-cols-12 gap-4 md:gap-6">
      <div class="col-span-12 space-y-6 xl:col-span-7">
        <?php echo $__env->make('admin.partials.metric-group.metric-group-01', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php echo $__env->make('admin.partials.chart.chart-01', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
      <div class="col-span-12 xl:col-span-5">
        <?php echo $__env->make('admin.partials.chart.chart-02', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
      <div class="col-span-12 ">
        <?php echo $__env->make('admin.partials.chart.chart-03', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
      <div class="col-span-12 xl:col-span-5">
        <?php echo $__env->make('admin.partials.map-01', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
      <div class="col-span-12 xl:col-span-7">
        <?php echo $__env->make('admin.partials.table.table-01', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      </div>
    </div>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ashre\Desktop\Synapse_Waste2Product\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>