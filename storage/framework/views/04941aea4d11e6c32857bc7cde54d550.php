

<?php $__env->startSection('title', 'Modifier la demande de réparation'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <h2>Modifier la demande : <?php echo e($request->listing->title); ?></h2>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <form action="<?php echo e(route('repair.requests.update', $request->id)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="4"><?php echo e(old('description', $request->description)); ?></textarea>
        </div>

        <div class="mb-3">
    <label for="status" class="form-label">État de la demande</label>
    <select name="status" id="status" class="form-control">
        <option value="pending" <?php echo e($request->status === 'pending' ? 'selected' : ''); ?>>Pending</option>
        <option value="in_progress" <?php echo e($request->status === 'in_progress' ? 'selected' : ''); ?>>In Progress</option>
        <option value="finished" <?php echo e($request->status === 'finished' ? 'selected' : ''); ?>>Finished</option>
       
    </select>
</div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="<?php echo e(route('repair.requests.index')); ?>" class="btn btn-secondary">Annuler</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/repair_requests/listAttente/edit.blade.php ENDPATH**/ ?>