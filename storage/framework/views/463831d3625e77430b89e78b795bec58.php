<?php $__env->startSection('title', $listing->title); ?>
<?php $__env->startSection('meta_description', Str::limit($listing->description, 160)); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .action-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(46, 208, 110, 0.2);
    }
    
    .btn-edit:hover {
        background: linear-gradient(135deg, #26b85e 0%, #1fa350 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 208, 110, 0.3);
        color: white;
    }
    
    .btn-delete {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
    }
    
    .btn-delete:hover {
        background: linear-gradient(135deg, #c82333 0%, #bd2130 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }
    
    .btn-comment-delete {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        background: #fff;
        color: #dc3545;
        border: 1px solid #dc3545;
        border-radius: 5px;
        font-weight: 500;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-comment-delete:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
    }
    
    .btn-comment-edit {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 12px;
        background: #fff;
        color: #2ed06e;
        border: 1px solid #2ed06e;
        border-radius: 5px;
        font-weight: 500;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-comment-edit:hover {
        background: #2ed06e;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(46, 208, 110, 0.2);
    }
    
    .social-action-btn {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px;
        background: white;
        border: 2px solid #e1e1e1;
        border-radius: 8px;
        font-size: 0.95rem;
        font-weight: 500;
        color: #6c757d;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .social-action-btn:hover {
        border-color: #2ed06e;
        color: #2ed06e;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 208, 110, 0.15);
    }
    
    .social-action-btn.liked {
        border-color: #e74c3c;
        color: #e74c3c;
        background: #fff5f5;
    }
    
    .social-action-btn.liked:hover {
        background: #e74c3c;
        color: white;
    }
    
    .listing-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
        cursor: pointer;
    }


    
    .listing-badge:hover{
        color: white !important;
    }
    .badge-sell {
        background: linear-gradient(135deg, #28a745 0%, #20873a 100%);
        color: white;
    }
    
    .badge-free {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }
    
    .badge-repair {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: white;
    }
    
    .badge-condition {
        background: #f8f9fa;
        color: #495057;
        border: 2px solid #e9ecef;
                display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        text-decoration: none;
    }
    
    .badge-price {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
        font-size: 1.15rem;
        padding: 12px 24px;
    }
    
    .comment-item {
        border-bottom: 1px solid #e9ecef;
        padding: 24px 0;
        transition: background 0.3s ease;
    }
    
    .comment-item:hover {
        background: #f8f9fa;
        padding-left: 15px;
        padding-right: 15px;
        margin-left: -15px;
        margin-right: -15px;
        border-radius: 8px;
    }
    
    .listing-actions-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 12px;
        margin-top: 20px;
    }
    
    .social-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }
    
    @media (max-width: 768px) {
        .listing-actions-wrapper {
            flex-direction: column;
            align-items: stretch;
        }
        
        .social-actions {
            justify-content: center;
        }
        
        .action-buttons {
            justify-content: center;
        }
    }
    
    /* Listing detail image styling */
    .product-details-info > .single-block:first-child {
        width: 100%;
        height: 400px;
        overflow: hidden;
        border-radius: 10px 10px 0 0;
        background: #f8f9fa;
        margin-bottom: 0;
    }
    
    .product-details-info > .single-block:first-child img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }
    
    /* Better spacing for detail page sections */
    .product-details-info .single-block.tags {
        margin-top: 20px;
        margin-bottom: 0;
    }
    
    .product-details-info .single-block.description {
        margin-top: 25px;
        margin-bottom: 0;
    }
    
    .product-details-info .single-block#comments {
        margin-top: 35px;
    }
    
    @media (max-width: 991px) {
        .product-details-info > .single-block:first-child {
            height: 350px;
        }
    }
    
    @media (max-width: 767px) {
        .product-details-info > .single-block:first-child {
            height: 300px;
        }
    }
    
    @media (max-width: 575px) {
        .product-details-info > .single-block:first-child {
            height: 250px;
        }
    }
</style>

<script>
    // Optimistic UI for like button
    document.addEventListener('DOMContentLoaded', function() {
        const likeForm = document.getElementById('like-form');
        if (likeForm) {
            likeForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const button = this.querySelector('button');
                const icon = button.querySelector('i');
                const countSpan = button.querySelector('span');
                const currentCount = parseInt(countSpan.textContent);
                const isLiked = button.classList.contains('liked');
                
                // Optimistic UI update
                if (isLiked) {
                    button.classList.remove('liked');
                    icon.classList.remove('lni-heart-filled');
                    icon.classList.add('lni-heart');
                    countSpan.textContent = currentCount - 1;
                } else {
                    button.classList.add('liked');
                    icon.classList.remove('lni-heart');
                    icon.classList.add('lni-heart-filled');
                    countSpan.textContent = currentCount + 1;
                }
                
                // Send request to server
                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    // Update with actual count from server (in case of discrepancy)
                    if (data.likes_count !== undefined) {
                        countSpan.textContent = data.likes_count;
                    }
                    if (data.has_reacted !== undefined) {
                        if (data.has_reacted) {
                            button.classList.add('liked');
                            icon.classList.remove('lni-heart');
                            icon.classList.add('lni-heart-filled');
                        } else {
                            button.classList.remove('liked');
                            icon.classList.remove('lni-heart-filled');
                            icon.classList.add('lni-heart');
                        }
                    }
                })
                .catch(error => {
                    // Revert on error
                    if (isLiked) {
                        button.classList.add('liked');
                        icon.classList.remove('lni-heart');
                        icon.classList.add('lni-heart-filled');
                        countSpan.textContent = currentCount;
                    } else {
                        button.classList.remove('liked');
                        icon.classList.remove('lni-heart-filled');
                        icon.classList.add('lni-heart');
                        countSpan.textContent = currentCount;
                    }
                    console.error('Error toggling like:', error);
                });
            });
        }
    });
    
    // Comment editing functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Edit comment button click handler
        document.addEventListener('click', function(e) {
            if (e.target.closest('.btn-comment-edit')) {
                const button = e.target.closest('.btn-comment-edit');
                const commentId = button.dataset.commentId;
                const currentBody = button.dataset.commentBody;
                editComment(commentId, currentBody, button);
            }
        });
    });
    
    function editComment(commentId, currentBody, button) {
        const commentItem = button.closest('.comment-item');
        const bodyParagraph = commentItem.querySelector('.comment-body');
        
        // Create edit form
        const editForm = document.createElement('div');
        editForm.className = 'comment-edit-form';
        editForm.innerHTML = `
            <textarea class="form-control form-control-custom" style="margin-bottom: 5px;" rows="3">${currentBody}</textarea>
            <div class="comment-error" style="display: none; color: #dc3545; font-size: 0.875rem; margin-bottom: 8px; padding: 8px 12px; background: #fff5f5; border-left: 3px solid #dc3545; border-radius: 4px;">
                <i class="lni lni-cross-circle"></i> <span class="error-message"></span>
            </div>
            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn-save-comment btn btn-sm" style="padding: 8px 16px;" data-comment-id="${commentId}">
                    <i class="lni lni-checkmark-circle"></i> Save
                </button>
                <button type="button" class="btn-cancel-edit btn btn-sm btn-alt" style="padding: 8px 16px;">
                    <i class="lni lni-close"></i> Cancel
                </button>
            </div>
        `;
        
        // Hide original body and show edit form
        bodyParagraph.style.display = 'none';
        bodyParagraph.after(editForm);
        
        // Hide edit/delete buttons
        button.parentElement.style.display = 'none';
        
        // Add event listeners for save and cancel
        editForm.querySelector('.btn-save-comment').addEventListener('click', function() {
            saveComment(this.dataset.commentId);
        });
        
        editForm.querySelector('.btn-cancel-edit').addEventListener('click', cancelEdit);
    }
    
    function cancelEdit() {
        const editForm = document.querySelector('.comment-edit-form');
        const commentItem = editForm.closest('.comment-item');
        const bodyParagraph = commentItem.querySelector('.comment-body');
        
        // Show original body and remove edit form
        bodyParagraph.style.display = 'block';
        editForm.remove();
        
        // Show edit/delete buttons
        commentItem.querySelector('.btn-comment-edit').parentElement.style.display = 'flex';
    }
    
    function saveComment(commentId) {
        const editForm = document.querySelector('.comment-edit-form');
        const textarea = editForm.querySelector('textarea');
        const errorDiv = editForm.querySelector('.comment-error');
        const errorMessage = errorDiv.querySelector('.error-message');
        const newBody = textarea.value.trim();
        
        // Hide previous errors
        errorDiv.style.display = 'none';
        textarea.style.borderColor = '';
        
        // Client-side validation
        if (newBody.length < 1) {
            errorMessage.textContent = 'Comment cannot be empty.';
            errorDiv.style.display = 'block';
            textarea.style.borderColor = '#dc3545';
            textarea.focus();
            return;
        }
        
        if (newBody.length > 1000) {
            errorMessage.textContent = 'Comment must not exceed 1000 characters.';
            errorDiv.style.display = 'block';
            textarea.style.borderColor = '#dc3545';
            textarea.focus();
            return;
        }
        
        // Disable save button during request
        const saveButton = editForm.querySelector('.btn-save-comment');
        const originalButtonText = saveButton.innerHTML;
        saveButton.disabled = true;
        saveButton.innerHTML = '<i class="lni lni-spinner lni-is-spinning"></i> Saving...';
        
        // Send AJAX request to update comment
        fetch(`/comments/${commentId}`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ body: newBody })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => Promise.reject(err));
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update the comment body
                const commentItem = editForm.closest('.comment-item');
                const bodyParagraph = commentItem.querySelector('.comment-body');
                bodyParagraph.textContent = newBody;
                
                // Show original body and remove edit form
                bodyParagraph.style.display = 'block';
                editForm.remove();
                
                // Show edit/delete buttons
                commentItem.querySelector('.btn-comment-edit').parentElement.style.display = 'flex';
            } else {
                throw new Error(data.message || 'Failed to update comment');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            
            // Show error message
            if (error.errors && error.errors.body) {
                errorMessage.textContent = error.errors.body[0];
            } else if (error.message) {
                errorMessage.textContent = error.message;
            } else {
                errorMessage.textContent = 'An error occurred. Please try again.';
            }
            
            errorDiv.style.display = 'block';
            textarea.style.borderColor = '#dc3545';
            
            // Re-enable save button
            saveButton.disabled = false;
            saveButton.innerHTML = originalButtonText;
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 offset-lg-2 col-md-12 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title"><?php echo e($listing->title); ?></h1>
                        <ul class="breadcrumb-nav">
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li><a href="<?php echo e(route('listings.index')); ?>">Listings</a></li>
                            <li><?php echo e(Str::limit($listing->title, 30)); ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Listing Detail Section -->
    <section class="item-details section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-12">
                    <!-- Main Content -->
                    <div class="product-details-info">
                        <!-- Cover Image -->
                        <div class="single-block">
                            <img src="<?php echo e($listing->cover_url); ?>" alt="<?php echo e($listing->title); ?>">
                        </div>

                        <!-- Meta Info & Actions -->
                        <div class="listing-actions-wrapper">
                            <div class="meta-info">
                                <a class="date" href="javascript:void(0)">
                                    <i class="lni lni-timer"></i> <?php echo e($listing->created_at->diffForHumans()); ?>

                                </a>
                                <a class="author" href="javascript:void(0)">
                                    <i class="lni lni-user"></i> <?php echo e($listing->user->name); ?>

                                </a>
                                <a class="date" href="javascript:void(0)">
                                    <i class="lni lni-map-marker"></i> <?php echo e($listing->city); ?>

                                </a>
                            </div>
                            
                            <div style="display: flex; gap: 20px; flex-wrap: wrap; align-items: center;">
                                <!-- Social Actions -->
                                <div class="social-actions">
                                    <!-- Like Button -->
                                    <?php if(auth()->guard()->check()): ?>
                                        <form id="like-form" action="<?php echo e(route('listings.reactions.toggle', $listing)); ?>" method="POST" style="margin: 0;">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit" class="social-action-btn <?php echo e($listing->hasReactionFrom(auth()->id()) ? 'liked' : ''); ?>">
                                                <i class="lni <?php echo e($listing->hasReactionFrom(auth()->id()) ? 'lni-heart-filled' : 'lni-heart'); ?>"></i>
                                                <span><?php echo e($listing->reactions->count()); ?></span>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a href="<?php echo e(route('login')); ?>" class="social-action-btn">
                                            <i class="lni lni-heart"></i>
                                            <span><?php echo e($listing->reactions->count()); ?></span>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <!-- Comments Count -->
                                    <a href="#comments" class="social-action-btn">
                                        <i class="lni lni-comments"></i>
                                        <span><?php echo e($listing->comments->count()); ?></span>
                                    </a>
                                </div>
                                
                                <!-- Owner Actions -->
                                <?php if(auth()->guard()->check()): ?>
                                    <?php if($listing->user_id === auth()->id()): ?>
                                        <div class="action-buttons">
                                            <a href="<?php echo e(route('listings.edit', $listing)); ?>" class="btn-edit">
                                                <i class="lni lni-pencil-alt"></i>
                                                <span>Edit</span>
                                            </a>
                                            <form action="<?php echo e(route('listings.destroy', $listing)); ?>" method="POST" 
                                                  onsubmit="return confirm('Are you sure you want to delete this listing? This action cannot be undone.')"
                                                  style="display: inline-block; margin: 0;">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn-delete">
                                                    <i class="lni lni-trash-can"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
<?php
    $typeValue = is_object($listing->type) ? $listing->type->value : $listing->type;
    $typeLabel = is_object($listing->type) ? $listing->type->label() : ucfirst($listing->type);
    $conditionValue = is_object($listing->condition) ? $listing->condition->value : $listing->condition;
    $conditionLabel = is_object($listing->condition) ? $listing->condition->label() : ucfirst(str_replace('_', ' ', $listing->condition ?? ''));
?>

<?php if(auth()->guard()->check()): ?>


<?php if($typeValue === 'repair'): ?>
    <form id="repair-request-form" action="<?php echo e(route('repair.requests.store', $listing)); ?>" method="POST" style="margin: 0;">
        <?php echo csrf_field(); ?>
        <button type="submit" id="repair-request-btn" class="btn btn-warning" style="padding: 10px 20px; border-radius: 6px; font-weight: 500;">
            <i class="lni lni-cog"></i> Request Repair
        </button>
        <span id="repair-success-msg" style="display:none; color: #28a745; font-weight: 500; margin-left: 10px;">
            Request sent successfully!
        </span>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('repair-request-form');
        const button = document.getElementById('repair-request-btn');
        const successMsg = document.getElementById('repair-success-msg');

        if(form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Désactiver le bouton et afficher spinner
                button.disabled = true;
                button.innerHTML = '<i class="lni lni-spinner lni-is-spinning"></i> Sending...';

                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({})
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        // Afficher message succès et masquer bouton
                        successMsg.style.display = 'inline-block';
                        button.style.display = 'none';
                    } else {
                        // Gestion erreur serveur
                        alert(data.message || 'Failed to send request.');
                        button.disabled = false;
                        button.innerHTML = '<i class="lni lni-cog"></i> Request Repair';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred. Please try again.');
                    button.disabled = false;
                    button.innerHTML = '<i class="lni lni-cog"></i> Request Repair';
                });
            });
        }
    });
    </script>
<?php endif; ?>
<?php endif; ?>




                        <!-- Type, Condition, Price Badges -->
                        <div class="single-block tags" style="margin-top: 20px; display: flex; gap: 12px; flex-wrap: wrap;">
                            <?php
                                $typeValue = is_object($listing->type) ? $listing->type->value : $listing->type;
                                $typeLabel = is_object($listing->type) ? $listing->type->label() : ucfirst($listing->type);
                                $conditionValue = is_object($listing->condition) ? $listing->condition->value : $listing->condition;
                                $conditionLabel = is_object($listing->condition) ? $listing->condition->label() : ucfirst(str_replace('_', ' ', $listing->condition ?? ''));
                            ?>
                            
                            <?php if($typeValue === 'sell'): ?>
                                <a href="<?php echo e(route('listings.index', ['type' => 'sell'])); ?>" class="listing-badge badge-sell">
                                    <i class="lni lni-cart"></i>
                                    <span>For Sale</span>
                                </a>
                            <?php elseif($typeValue === 'free'): ?>
                                <a href="<?php echo e(route('listings.index', ['type' => 'free'])); ?>" class="listing-badge badge-free">
                                    <i class="lni lni-gift"></i>
                                    <span>FREE</span>
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('listings.index', ['type' => 'repair'])); ?>" class="listing-badge badge-repair">
                                    <i class="lni lni-cog"></i>
                                    <span><?php echo e($typeLabel); ?></span>
                                </a>
                            <?php endif; ?>
                            
                            <?php if($conditionLabel): ?>
                                <span class="badge-condition">
                                    <i class="lni lni-checkmark-circle"></i>
                                    <span><?php echo e($conditionLabel); ?></span>
                                </span>
                            <?php endif; ?>
                            
                            <?php if($typeValue === 'sell' && $listing->price > 0): ?>
                                <span class="listing-badge badge-price">
                                    <i class="lni lni-revenue"></i>
                                    <span><?php echo e(number_format($listing->price, 3)); ?> TND</span>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Category -->
                        <?php if($listing->category): ?>
                            <div class="single-block" style="margin-top: 20px;">
                                <h5 style="font-weight: 600; margin-bottom: 10px;">Category</h5>
                                <p style="margin: 0;">
                                    <a href="<?php echo e(route('listings.index', ['category_id' => $listing->category->id])); ?>" style="color: #2ed06e;">
                                        <i class="lni lni-tag"></i> <?php echo e($listing->category->name); ?>

                                    </a>
                                </p>
                            </div>
                        <?php endif; ?>

                        <!-- Description -->
                        <div class="single-block description" style="margin-top: 30px;">
                            <h5 style="font-weight: 600; margin-bottom: 15px;">Description</h5>
                            <p style="line-height: 1.8; color: #666;"><?php echo e($listing->description); ?></p>
                        </div>

                        <!-- Comments Section -->
                        <div class="single-block" style="margin-top: 40px;" id="comments">
                            <h5 style="font-weight: 600; margin-bottom: 20px;">
                                Comments (<?php echo e($listing->comments->count()); ?>)
                            </h5>

                            <?php if(auth()->guard()->check()): ?>
                                <!-- Add Comment Form -->
                                <div class="comment-form">
                                    <h3 class="comment-reply-title">Leave a comment</h3>
                                    <form action="<?php echo e(route('listings.comments.store', $listing)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-box form-group">
                                                    <textarea 
                                                        name="body" 
                                                        class="form-control form-control-custom"
                                                        placeholder="Comments*"
                                                        required
                                                        minlength="5"
                                                        maxlength="1000"
                                                    ><?php echo e(old('body')); ?></textarea>
                                                    <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                                        <p style="color: #dc3545; font-size: 0.875rem; margin-top: 5px;"><?php echo e($message); ?></p>
                                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="button">
                                                    <button type="submit" class="btn">Post Comment</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            <?php else: ?>
                                <div style="margin-bottom: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; text-align: center;">
                                    <p style="margin: 0;">
                                        <a href="<?php echo e(route('login')); ?>" style="color: #2ed06e; font-weight: 500;">
                                            Log in to comment
                                        </a>
                                    </p>
                                </div>
                            <?php endif; ?>

                            <!-- Comments List -->
                            <div style="margin-top: 20px;">
                                <?php $__empty_1 = true; $__currentLoopData = $listing->comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="comment-item">
                                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                                            <div>
                                                <span style="font-weight: 600; color: #212529; font-size: 1rem;">
                                                    <i class="lni lni-user" style="color: #2ed06e;"></i> <?php echo e($comment->user->name); ?>

                                                </span>
                                                <span style="color: #6c757d; font-size: 0.875rem; margin-left: 10px;">
                                                    <i class="lni lni-timer"></i> <?php echo e($comment->created_at->diffForHumans()); ?>

                                                </span>
                                            </div>
                                            
                                            <?php if(auth()->guard()->check()): ?>
                                                <?php if($comment->user_id === auth()->id()): ?>
                                                    <div style="display: flex; gap: 8px;">
                                                        <button type="button" 
                                                                class="btn-comment-edit"
                                                                data-comment-id="<?php echo e($comment->id); ?>"
                                                                data-comment-body="<?php echo e($comment->body); ?>">
                                                            <i class="lni lni-pencil"></i>
                                                            <span>Edit</span>
                                                        </button>
                                                        <form action="<?php echo e(route('comments.destroy', $comment)); ?>" method="POST"
                                                              onsubmit="return confirm('Are you sure you want to delete this comment?')"
                                                              style="margin: 0;">
                                                            <?php echo csrf_field(); ?>
                                                            <?php echo method_field('DELETE'); ?>
                                                            <button type="submit" class="btn-comment-delete">
                                                                <i class="lni lni-trash-can"></i>
                                                                <span>Delete</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                        <p class="comment-body" style="color: #495057; line-height: 1.7; margin: 0; font-size: 0.95rem;"><?php echo e($comment->body); ?></p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div style="text-align: center; padding: 60px 20px;">
                                        <i class="lni lni-comments-alt" style="font-size: 4rem; color: #e9ecef; display: block; margin-bottom: 15px;"></i>
                                        <p style="color: #6c757d; font-size: 1rem; margin: 0;">No comments yet. Be the first to comment!</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4 col-md-12 col-12">
                    <aside class="sidebar">
                        <!-- Seller Info -->
                        <div class="widget">
                            <h5 class="widget-title">Seller Information</h5>
                            <div style="padding: 20px; background: #f8f9fa; border-radius: 8px;">
                                <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                                    <div style="width: 50px; height: 50px; background: #2ed06e; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.5rem;">
                                        <?php echo e(strtoupper(substr($listing->user->name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <div style="font-weight: 600; color: #212529;"><?php echo e($listing->user->name); ?></div>
                                        <div style="font-size: 0.875rem; color: #6c757d;">Member since <?php echo e($listing->user->created_at->format('Y')); ?></div>
                                    </div>
                                </div>
                                <a href="javascript:void(0)" class="btn" style="width: 100%; text-align: center;">
                                    <i class="lni lni-envelope"></i> Contact Seller
                                </a>
                            </div>
                        </div>

                        <!-- Listing Stats -->
                        <div class="widget">
                            <h5 class="widget-title">Listing Stats</h5>
                            <ul class="custom" style="padding: 0; list-style: none;">
                                <li style="padding: 10px 0; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between;">
                                    <span style="color: #6c757d;">
                                        <i class="lni lni-comments"></i> Comments
                                    </span>
                                    <span style="font-weight: 600;"><?php echo e($listing->comments->count()); ?></span>
                                </li>
                                <li style="padding: 10px 0; border-bottom: 1px solid #e9ecef; display: flex; justify-content: space-between;">
                                    <span style="color: #6c757d;">
                                        <i class="lni lni-heart"></i> Likes
                                    </span>
                                    <span style="font-weight: 600;"><?php echo e($listing->reactions->count()); ?></span>
                                </li>
                                <li style="padding: 10px 0; display: flex; justify-content: space-between;">
                                    <span style="color: #6c757d;">
                                        <i class="lni lni-calendar"></i> Posted
                                    </span>
                                    <span style="font-weight: 600;"><?php echo e($listing->created_at->format('M d, Y')); ?></span>
                                </li>
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- End Listing Detail Section -->
<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/listings/show.blade.php ENDPATH**/ ?>