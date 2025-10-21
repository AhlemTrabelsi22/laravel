

<?php $__env->startSection('title', 'Pending Repair Requests'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .page-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-align: center;
    }

    .repair-requests-section {
        padding: 50px 0;
        background: #f8f9fa;
    }

    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    table.table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    table.table thead th {
        background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%);
        color: white;
        text-transform: uppercase;
        font-weight: 600;
        letter-spacing: 0.5px;
        padding: 14px 20px;
        border: none;
    }

    table.table tbody td {
        background: #fff;
        padding: 16px 20px;
        vertical-align: middle;
        font-size: 0.95rem;
        color: #333;
    }

    table.table tbody tr:hover td {
        background: #f3f8f5;
    }

    .btn-accept {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: linear-gradient(135deg, #28a745 0%, #218838 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(40,167,69,0.2);
    }

    .btn-accept:hover {
        background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40,167,69,0.3);
    }

    .btn-reject {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(220,53,69,0.2);
    }

    .btn-reject:hover {
        background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220,53,69,0.3);
    }

    .alert-success {
        border-radius: 8px;
        background: #e9fbe9;
        border: 1px solid #c6f0c6;
        color: #207a3b;
        font-weight: 500;
    }

    .empty-row {
        text-align: center;
        color: #777;
        font-style: italic;
        background: #fff;
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 1.5rem;
        }
        table.table thead {
            display: none;
        }
        table.table tbody tr {
            display: block;
            margin-bottom: 15px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        table.table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            border: none;
        }
        table.table tbody td::before {
            content: attr(data-label);
            font-weight: 600;
            color: #555;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- Breadcrumb -->
<div class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 offset-lg-2 col-md-12 col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Pending Repair Requests</h1>
                    <ul class="breadcrumb-nav">
                        <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('repair.requests.index')); ?>">Repairs</a></li>
                        <li>Pending Requests</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Repair Requests Section -->
<section class="repair-requests-section">
    <div class="container">
        <?php if(session('success')): ?>
            <div class="alert alert-success mt-3 text-center"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <div class="table-responsive mt-4">
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Listing</th>
                        <th>User</th>
                        <th>Created At</th>
                        <th style="width: 160px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $repairRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td data-label="ID"><?php echo e($request->id); ?></td>
                        <td data-label="Listing"><?php echo e($request->listing->title ?? 'N/A'); ?></td>
                        <td data-label="User"><?php echo e($request->user->name ?? 'Unknown'); ?></td>
                        <td data-label="Created"><?php echo e($request->created_at->format('Y-m-d H:i')); ?></td>
                        <td data-label="Actions">
                            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                
                                <form action="<?php echo e(route('repair.requests.updateStatus', $request)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="status" value="accepted">
                                    <button type="submit" class="btn-accept">
                                        <i class="lni lni-checkmark-circle"></i> Accept
                                    </button>
                                </form>

                                
                                <form action="<?php echo e(route('repair.requests.updateStatus', $request)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn-reject">
                                        <i class="lni lni-cross-circle"></i> Reject
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="empty-row">No pending requests found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/repair_requests/pending.blade.php ENDPATH**/ ?>