<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Listing</th>
            <th>User</th>
            <th>Description</th>
            <th>Status</th>
            <th>Updated At</th>
        </tr>
    </thead>
    <tbody>
        <?php $__empty_1 = true; $__currentLoopData = $finishedTickets; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ticket): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($ticket->id); ?></td>
                <td><?php echo e($ticket->repairRequest->listing->title ?? '-'); ?></td>
                <td><?php echo e($ticket->user->name ?? '-'); ?></td>
                <td><?php echo e($ticket->description ?? '-'); ?></td>
                <td><?php echo e(ucfirst($ticket->status)); ?></td>
              
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="6" class="text-center">No finished tickets.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
<?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/repair_requests/tickets/history.blade.php ENDPATH**/ ?>