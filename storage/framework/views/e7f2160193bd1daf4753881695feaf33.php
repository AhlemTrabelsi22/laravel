

<?php $__env->startSection('title', 'Repair Requests'); ?>

<?php $__env->startSection('content'); ?>
<div class="container" style="margin-top: 40px;">
    <h2>Repair Requests</h2>

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa;">
                <th style="padding: 10px; border: 1px solid #dee2e6;">ID</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Listing</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">User</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Status</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Created At</th>
                <th style="padding: 10px; border: 1px solid #dee2e6;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $repairRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($request->id); ?></td>
                <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($request->listing->title ?? 'N/A'); ?></td>
                <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($request->user->name ?? 'N/A'); ?></td>
                <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e(ucfirst($request->status)); ?></td>
                <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($request->created_at); ?></td>
                <td style="padding: 10px; border: 1px solid #dee2e6;">
                    <a href="<?php echo e(route('repair.requests.show', $request)); ?>" style="color: blue;">View Details</a>
        
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" style="text-align:center; padding: 20px;">No repair requests found.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/repair_requests/index.blade.php ENDPATH**/ ?>