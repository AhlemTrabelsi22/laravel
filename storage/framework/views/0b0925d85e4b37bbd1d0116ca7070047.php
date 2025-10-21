<?php $__env->startSection('title','New Question'); ?>
<?php $__env->startSection('page','questions'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-4 md:p-6 mx-auto max-w-4xl">
  <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="px-6 py-5 border-b border-gray-200">
      <h3 class="text-xl font-semibold text-gray-900">Create Question</h3>
      <p class="mt-1 text-sm text-gray-600">Ask a new question in the forum</p>
    </div>

    <form method="POST" action="<?php echo e(route('admin.questions.store')); ?>" class="p-6">
      <?php echo csrf_field(); ?>
      <?php echo $__env->make('admin.questions._form', ['question' => null, 'currentUser' => $currentUser, 'categories' => $categories], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ashre\Desktop\Synapse_Waste2Product\resources\views/admin/questions/create.blade.php ENDPATH**/ ?>