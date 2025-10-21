

<?php $__env->startSection('title', 'Repair Requests'); ?>
<?php $__env->startSection('meta_description', 'Manage your repair requests'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .action-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-info {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    }
    
    .btn-success {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        color: white;
    }
    
    .repair-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-top: 20px;
    }
    
    .repair-table thead th {
        background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%);
        color: white;
        border: none;
        padding: 16px 12px;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .repair-table tbody td {
        padding: 16px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #e9ecef;
    }
    
    .repair-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .repair-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .badge-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: capitalize;
    }
    
    .badge-pending {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
    
    .badge-accepted {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #b8daff;
    }
    
    .badge-in_progress {
        background: #cce7ff;
        color: #004085;
        border: 1px solid #b3d7ff;
    }
    
    .badge-completed {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .badge-rejected {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .badge-needs_repair {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeaa7;
    }
    
    .badge-repaired {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .badge-available {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #b8daff;
    }
    
    .page-header {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin: 30px 0;
        text-align: center;
    }
    
    .page-header h2 {
        color: #2c3e50;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }
    
    .page-header h2 i {
        color: #2ed06e;
        font-size: 2.2rem;
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
        color: #155724;
        border: 1px solid #c3e6cb;
        border-radius: 8px;
        padding: 15px 20px;
        margin: 20px 0;
        font-weight: 500;
    }
    
    .text-center.text-muted {
        padding: 40px 20px;
        font-size: 1.1rem;
    }
    
    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }
    
    @media (max-width: 768px) {
        .table-responsive {
            border: 1px solid #e9ecef;
            border-radius: 8px;
        }
        
        .repair-table thead {
            display: none;
        }
        
        .repair-table tbody tr {
            display: block;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
        }
        
        .repair-table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 8px;
            border-bottom: 1px solid #f8f9fa;
        }
        
        .repair-table tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #2c3e50;
            text-transform: uppercase;
            font-size: 0.8rem;
        }
        
        .action-buttons {
            justify-content: center;
            width: 100%;
        }
        
        .page-header {
            padding: 20px;
            margin: 20px 0;
        }
        
        .page-header h2 {
            font-size: 1.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add responsive labels for mobile view
        if (window.innerWidth <= 768) {
            const headers = ['ID', 'Listing', 'User', 'Description', 'Request Status', 'Product Status', 'Updated At', 'Actions'];
            const cells = document.querySelectorAll('.repair-table tbody td');
            
            cells.forEach((cell, index) => {
                const headerIndex = index % headers.length;
                cell.setAttribute('data-label', headers[headerIndex]);
            });
        }
        
        // Add confirmation for delete actions
        const deleteForms = document.querySelectorAll('form[action*="destroy"]');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to delete this repair request? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
        
        // Add loading states for action buttons
        const actionButtons = document.querySelectorAll('.btn-action');
        actionButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.type === 'submit' || this.tagName === 'BUTTON') {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="lni lni-spinner lni-is-spinning"></i> Processing...';
                    this.disabled = true;
                    
                    // Revert after 5 seconds if still processing (fallback)
                    setTimeout(() => {
                        if (this.disabled) {
                            this.innerHTML = originalText;
                            this.disabled = false;
                        }
                    }, 5000);
                }
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 offset-lg-2 col-md-12 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Repair Requests</h1>
                        <ul class="breadcrumb-nav">
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li><a href="<?php echo e(route('listings.index')); ?>">Listings</a></li>
                            <li>Repair Requests</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Repair Requests Section -->
    <section class="section">
        <div class="container">
            <?php if(session('success')): ?>
                <div class="alert alert-success mt-3 text-center"><?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <div class="page-header">
                <h2><i class="lni lni-tools"></i> Repair Requests List</h2>
            </div>

            <div class="table-responsive">
                <table class="repair-table table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Listing</th>
                            <th>User</th>
                            <th>Description</th>
                            <th>Request Status</th>
                            <th>Product Status</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $repairRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $reqStatus = is_object($request->status) ? $request->status->value : (string)$request->status;
                            $prodStatus = is_object($request->listing->status) ? $request->listing->status->value : (string)$request->listing->status;
                        ?>
                        <tr>
                            <td data-label="ID"><?php echo e($request->id); ?></td>
                            <td data-label="Listing">
                                <strong><?php echo e(Str::limit($request->listing->title, 30)); ?></strong>
                            </td>
                            <td data-label="User">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <div style="width: 32px; height: 32px; background: #2ed06e; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.8rem;">
                                        <?php echo e(strtoupper(substr($request->user->name, 0, 1))); ?>

                                    </div>
                                    <?php echo e($request->user->name); ?>

                                </div>
                            </td>
                            <td data-label="Description"><?php echo e($request->description ? Str::limit($request->description, 50) : '-'); ?></td>
                            <td data-label="Request Status">
                                <span class="badge-status badge-<?php echo e($reqStatus); ?>">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $reqStatus))); ?>

                                </span>
                            </td>
                            <td data-label="Product Status">
                                <span class="badge-status badge-<?php echo e($prodStatus); ?>">
                                    <?php echo e(ucfirst(str_replace('_', ' ', $prodStatus))); ?>

                                </span>
                            </td>
                            <td data-label="Updated At"><?php echo e($request->updated_at->format('Y-m-d H:i')); ?></td>
<td data-label="Actions">
    <?php
        // Convertir en string si c'est un Enum
        $reqStatus = is_object($request->status) ? $request->status->value : (string)$request->status;
    ?>

    <div class="action-buttons">
        <!-- View toujours disponible -->
        <a href="<?php echo e(route('repair.requests.show', $request->id)); ?>" class="btn-action btn-info">
            <i class="lni lni-eye"></i> View
        </a>

        <!-- Edit uniquement si utilisateur propriétaire ET status pending ou in_progress -->
        <?php if(auth()->id() === $request->user_id && in_array($reqStatus, ['pending', 'in_progress'])): ?>
            <a href="<?php echo e(route('repair.requests.edit', $request->id)); ?>" class="btn-action btn-warning">
                <i class="lni lni-pencil"></i> Edit
            </a>
        <?php endif; ?>

        <!-- Delete uniquement si utilisateur propriétaire ET status pending -->
        <?php if(auth()->id() === $request->user_id && $reqStatus === 'pending'): ?>
            <form action="<?php echo e(route('repair.requests.destroydelete', $request->id)); ?>" method="POST" style="display:inline;">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit" class="btn-action btn-danger">
                    <i class="lni lni-trash-can"></i> Delete
                </button>
            </form>
        <?php endif; ?>
    </div>
</td>




                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <div style="padding: 40px 20px;">
                                    <i class="lni lni-inbox" style="font-size: 4rem; color: #e9ecef; display: block; margin-bottom: 15px;"></i>
                                    <p style="font-size: 1.1rem; margin: 0;">No repair requests found.</p>
                                    <p style="color: #6c757d; margin: 10px 0 0 0;">When you have repair requests, they will appear here.</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
    <!-- End Repair Requests Section -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/repair_requests/accepted.blade.php ENDPATH**/ ?>