

<?php $__env->startSection('title', 'Repair Request Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="container" style="margin-top: 40px;">
    <h2>Repair Request Details</h2>

    <a href="<?php echo e(route('repair.requests.index')); ?>" style="margin-bottom: 20px; display: inline-block;">&larr; Back to list</a>

    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">ID</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($repairRequest->id); ?></td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Listing</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($repairRequest->listing->title ?? 'N/A'); ?></td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">User</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($repairRequest->user->name ?? 'N/A'); ?></td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Status</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e(ucfirst($repairRequest->status)); ?></td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Created At</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($repairRequest->created_at); ?></td>
        </tr>
        <tr>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Updated At</th>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><?php echo e($repairRequest->updated_at); ?></td>
        </tr>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/repair_requests/show.blade.php ENDPATH**/ ?>