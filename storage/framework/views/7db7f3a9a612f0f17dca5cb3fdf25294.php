<?php $__env->startSection('title', 'Browse Listings'); ?>
<?php $__env->startSection('meta_description', 'Discover items for sale, free items, and items that need repair. Join our circular economy community.'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Enhanced filter tag styling */
    .widget.popular-tag-widget .tags a {
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .widget.popular-tag-widget .tags a i {
        font-size: 14px;
    }
    
    .widget.popular-tag-widget .tags a.active {
        background-color: #2ed06e !important;
        color: #ffffff !important;
        border-color: transparent !important;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(46, 208, 110, 0.3);
    }
    
    .widget.popular-tag-widget .tags a:not(.active):hover {
        background-color: #2ed06e;
        color: #fff;
        border-color: transparent;
    }
    
    /* Specific type filter colors */
    .widget.popular-tag-widget .tags a[href*="type=sell"]:not(.active) {
        border-color: #28a745;
        color: #28a745;
    }
    
    .widget.popular-tag-widget .tags a[href*="type=sell"]:not(.active):hover {
        background-color: #28a745;
        color: #fff;
    }
    
    .widget.popular-tag-widget .tags a[href*="type=free"]:not(.active) {
        border-color: #17a2b8;
        color: #17a2b8;
    }
    
    .widget.popular-tag-widget .tags a[href*="type=free"]:not(.active):hover {
        background-color: #17a2b8;
        color: #fff;
    }
    
    .widget.popular-tag-widget .tags a[href*="type=repair"]:not(.active) {
        border-color: #ffc107;
        color: #ffc107;
    }
    
    .widget.popular-tag-widget .tags a[href*="type=repair"]:not(.active):hover {
        background-color: #ffc107;
        color: #fff;
    }
    
    /* Active state with type-specific colors */
    .widget.popular-tag-widget .tags a[href*="type=sell"].active {
        background-color: #28a745 !important;
        box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
    }
    
    .widget.popular-tag-widget .tags a[href*="type=free"].active {
        background-color: #17a2b8 !important;
        box-shadow: 0 2px 8px rgba(23, 162, 184, 0.3);
    }
    
    .widget.popular-tag-widget .tags a[href*="type=repair"].active {
        background-color: #ffc107 !important;
        color: #212529 !important;
        box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
    }
    
    /* Engagement stats styling */
    .engagement-stat {
        display: inline-flex;
        align-items: center;
        font-size: 14px;
        color: #6c757d !important;
        margin-right: 15px;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .engagement-stat i {
        margin-right: 5px;
        font-size: 16px;
    }
    
    .engagement-stat:hover {
        color: #2ed06e !important;
    }
    
    .engagement-stat:hover i {
        transform: scale(1.1);
        transition: transform 0.2s ease;
    }
    
    /* Like button specific styling */
    .like-form {
        vertical-align: middle;
    }
    
    .like-button {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        font-family: inherit;
    }
    
    .like-button:hover {
        color: #e74c3c !important;
    }
    
    .like-button.liked {
        color: #e74c3c !important;
    }
    
    .like-button.liked i {
        animation: heartBeat 0.3s ease;
    }
    
    @keyframes heartBeat {
        0%, 100% { transform: scale(1); }
        25% { transform: scale(1.2); }
        50% { transform: scale(0.95); }
        75% { transform: scale(1.1); }
    }
    
    /* Empty state styling */
    .empty-state .btn {
        display: inline-block;
        padding: 12px 30px;
        background: #2ed06e;
        color: #fff;
        border-radius: 5px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
    }
    
    .empty-state .btn-lg {
        padding: 15px 40px;
        font-size: 18px;
        border-radius: 8px;
    }
    
    .empty-state .btn:hover {
        background: #26b35f;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 208, 110, 0.3);
    }
    
    .empty-state .btn-alt {
        background: #fff;
        color: #2ed06e;
        border: 2px solid #2ed06e;
    }
    
    .empty-state .btn-alt:hover {
        background: #f8f9fa;
        color: #2ed06e;
    }
    
    /* CTA Buttons for listing cards */
    .listing-cta-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .listing-cta-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .cta-buy {
        background: linear-gradient(135deg, #28a745 0%, #20873a 100%);
        color: white;
    }
    
    .cta-buy:hover {
        background: linear-gradient(135deg, #20873a 0%, #1e7e34 100%);
        color: white;
    }
    
    .cta-get {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }
    
    .cta-get:hover {
        background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
        color: white;
    }
    
    .cta-repair {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: white;
    }
    
    .cta-repair:hover {
        background: linear-gradient(135deg, #e0a800 0%, #d39e00 100%);
        color: white;
    }
    
    .button-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-top: 15px;
    }
    
    /* View Details link styling - clean and minimalist */
    .button-row .btn {
        background: none;
        border: none;
        padding: 0;
        color: #2ed06e;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        position: relative;
        transition: all 0.3s ease;
    }
    
    .button-row .btn::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: #2ed06e;
        transition: width 0.3s ease;
    }
    
    .button-row .btn:hover {
        color: #26b35f;
    }
    
    .button-row .btn:hover::after {
        width: 100%;
    }
    
    /* Listing card image container positioning */
    .single-blog-grid .blog-img {
        position: relative;
        width: 100%;
        height: 280px;
        overflow: hidden;
        border-radius: 10px 10px 0 0;
        background: #f8f9fa;
    }
    
    .single-blog-grid .blog-img a {
        display: block;
        width: 100%;
        height: 100%;
    }
    
    .single-blog-grid .blog-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform 0.3s ease;
        display: block;
    }
    
    .single-blog-grid .blog-img:hover img {
        transform: scale(1.05);
    }
    
    /* Tags overlay on image */
    .listing-tags-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        display: flex;
        gap: 5px;
        padding: 8px;
        background: linear-gradient(to top, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.05) 60%, transparent 100%);
        flex-wrap: wrap;
        align-items: center;
    }
    
    .tag-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 0.7rem;
        font-weight: 500;
        color: white;
        background: rgba(40, 167, 69, 0.75);
        backdrop-filter: blur(2px);
        box-shadow: 0 1px 3px rgba(0,0,0,0.5);
    }
    
    .tag-badge.tag-free {
        background: rgba(23, 162, 184, 0.75);
    }
    
    .tag-badge.tag-repair {
        background: rgba(255, 193, 7, 0.75);
        color: white;
    }
    
    .tag-badge.tag-condition {
        background: rgba(233, 236, 239, 0.8);
        color: #495057;
    }
    
    .tag-badge.tag-price {
        background: rgba(0, 123, 255, 0.75);
        margin-left: auto;
        font-size: 0.72rem;
    }
    
    /* Better spacing for blog content */
    .single-blog-grid .blog-content {
        padding: 15px 20px 20px 20px !important;
    }
    
    .single-blog-grid .blog-content .meta-info {
        margin-bottom: 8px;
        font-size: 0.85rem;
    }
    
    .single-blog-grid .blog-content h4 {
        margin: 10px 0 8px 0;
        font-size: 1.05rem;
    }
    
    .single-blog-grid .blog-content h4 a {
        font-size: 1.05rem;
    }
    
    .single-blog-grid .blog-content p {
        margin-bottom: 10px;
        margin-top: 0;
        font-size: 0.875rem;
    }
    
    .single-blog-grid .blog-content .tags {
        margin-bottom: 12px;
    }
    
    .single-blog-grid .blog-content .button-row {
        margin-top: 8px;
    }
    
    .single-blog-grid .blog-content .button-row .btn {
        font-size: 0.85rem;
        padding: 8px 16px;
    }
    
    .single-blog-grid .blog-content .button-row .listing-cta-btn {
        font-size: 0.8rem;
        padding: 8px 14px;
    }
    
    @media (max-width: 991px) {
        .single-blog-grid .blog-img {
            height: 250px;
        }
    }
    
    @media (max-width: 767px) {
        .single-blog-grid .blog-img {
            height: 300px;
        }
    }
        
    .empty-state .btn i {
        margin-right: 5px;
    }
</style>

<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle like button clicks with AJAX
    document.querySelectorAll('.like-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = this.querySelector('.like-button');
            const icon = button.querySelector('i');
            const countSpan = button.querySelector('.like-count');
            const currentCount = parseInt(countSpan.textContent);
            const isLiked = button.classList.contains('liked');
            
            // Optimistic UI update
            if (isLiked) {
                button.classList.remove('liked');
                icon.className = 'lni lni-heart';
                countSpan.textContent = currentCount - 1;
                button.title = 'Like this listing';
            } else {
                button.classList.add('liked');
                icon.className = 'lni lni-heart-filled';
                countSpan.textContent = currentCount + 1;
                button.title = 'Unlike this listing';
            }
            
            // Send AJAX request
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update with server response
                    countSpan.textContent = data.likes_count;
                    
                    if (data.has_reacted) {
                        button.classList.add('liked');
                        icon.className = 'lni lni-heart-filled';
                        button.title = 'Unlike this listing';
                    } else {
                        button.classList.remove('liked');
                        icon.className = 'lni lni-heart';
                        button.title = 'Like this listing';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                // Revert optimistic update on error
                if (isLiked) {
                    button.classList.add('liked');
                    icon.className = 'lni lni-heart-filled';
                    countSpan.textContent = currentCount;
                } else {
                    button.classList.remove('liked');
                    icon.className = 'lni lni-heart';
                    countSpan.textContent = currentCount;
                }
            });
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
                <div class="col-lg-6 offset-lg-3 col-md-12 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Browse Listings</h1>
                        <ul class="breadcrumb-nav">
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li>Listings</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Listings Grid Area -->
    <section class="section blog-grid-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-12">
                    <div class="row">
                        <?php $__empty_1 = true; $__currentLoopData = $listings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $listing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $typeValue = is_object($listing->type) ? $listing->type->value : $listing->type;
                                $typeLabel = is_object($listing->type) ? $listing->type->label() : ucfirst($listing->type);
                                $conditionValue = is_object($listing->condition) ? $listing->condition->value : $listing->condition;
                                $conditionLabel = is_object($listing->condition) ? $listing->condition->label() : ucfirst(str_replace('_', ' ', $listing->condition ?? ''));
                            ?>
                            <div class="col-lg-6 col-md-6 col-12">
                                <!-- Start Single Listing Grid -->
                                <div class="single-blog-grid">
                                    <div class="blog-img">
                                        <a href="<?php echo e(route('listings.show', $listing)); ?>">
                                            <img src="<?php echo e($listing->cover_url); ?>" alt="<?php echo e($listing->title); ?>">
                                        </a>
                                        <?php if(auth()->guard()->check()): ?>
                                            <?php if($listing->user_id === auth()->id()): ?>
                                                <div style="position: absolute; top: 10px; right: 10px; background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; box-shadow: 0 2px 8px rgba(46, 208, 110, 0.3); display: flex; align-items: center; gap: 4px;">
                                                    <i class="lni lni-user"></i>
                                                    <span>Your Listing</span>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <!-- Listing Tags Overlay -->
                                        <div class="listing-tags-overlay">
                                            <?php if($typeValue === 'sell'): ?>
                                                <span class="tag-badge tag-type">
                                                    <i class="lni lni-cart"></i> For Sale
                                                </span>
                                            <?php elseif($typeValue === 'free'): ?>
                                                <span class="tag-badge tag-type tag-free">
                                                    <i class="lni lni-gift"></i> FREE
                                                </span>
                                            <?php else: ?>
                                                <span class="tag-badge tag-type tag-repair">
                                                    <i class="lni lni-cog"></i> <?php echo e($typeLabel); ?>

                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if($conditionLabel): ?>
                                                <span class="tag-badge tag-condition">
                                                    <?php echo e($conditionLabel); ?>

                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if($typeValue === 'sell' && $listing->price > 0): ?>
                                                <span class="tag-badge tag-price">
                                                    <?php echo e(number_format($listing->price, 3)); ?> TND
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="blog-content">
                                        <div class="meta-info">
                                            <a class="date" href="javascript:void(0)">
                                                <i class="lni lni-map-marker"></i> <?php echo e($listing->city); ?>

                                            </a>
                                            <a class="author" href="javascript:void(0)">
                                                <i class="lni lni-user"></i> <?php echo e($listing->user->name); ?>

                                            </a>
                                        </div>
                                        
                                        <!-- Engagement Stats -->
                                        <div class="meta-info" style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #eee;">
                                            <a href="<?php echo e(route('listings.show', $listing)); ?>" class="engagement-stat" title="View <?php echo e($listing->comments_count); ?> <?php echo e(Str::plural('comment', $listing->comments_count)); ?>">
                                                <i class="lni lni-comments"></i> <?php echo e($listing->comments_count); ?>

                                            </a>
                                            
                                            <?php if(auth()->guard()->check()): ?>
                                                <form action="<?php echo e(route('listings.reactions.toggle', $listing)); ?>" method="POST" class="like-form" style="display: inline-block; margin: 0;">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="engagement-stat like-button <?php echo e($listing->hasReactionFrom(auth()->id()) ? 'liked' : ''); ?>" title="<?php echo e($listing->hasReactionFrom(auth()->id()) ? 'Unlike' : 'Like'); ?> this listing">
                                                        <i class="lni lni-heart<?php echo e($listing->hasReactionFrom(auth()->id()) ? '-filled' : ''); ?>"></i> 
                                                        <span class="like-count"><?php echo e($listing->reactions_count); ?></span>
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <a href="<?php echo e(route('login')); ?>" class="engagement-stat" title="Login to like this listing">
                                                    <i class="lni lni-heart"></i> <?php echo e($listing->reactions_count); ?>

                                                </a>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <h4>
                                            <a href="<?php echo e(route('listings.show', $listing)); ?>"><?php echo e($listing->title); ?></a>
                                        </h4>
                                        <p><?php echo e(Str::limit($listing->description, 120)); ?></p>

                                        <div class="button-row">
                                            <a href="<?php echo e(route('listings.show', $listing)); ?>" class="btn">View Details</a>
                                            
                                            <?php if($typeValue === 'sell'): ?>
                                                <a href="javascript:void(0)" class="listing-cta-btn cta-buy" title="Purchase this item (Coming Soon)">
                                                    <i class="lni lni-cart"></i>
                                                    <span>Buy Now</span>
                                                </a>
                                            <?php elseif($typeValue === 'free'): ?>
                                                <a href="javascript:void(0)" class="listing-cta-btn cta-get" title="Claim this free item (Coming Soon)">
                                                    <i class="lni lni-gift"></i>
                                                    <span>Get Free</span>
                                                </a>
                                            <?php else: ?>
                                                <a href="javascript:void(0)" class="listing-cta-btn cta-repair" title="Request repair service (Coming Soon)">
                                                    <i class="lni lni-cog"></i>
                                                    <span>Repair It</span>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Listing Grid -->
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="col-12">
                                <?php if(request()->hasAny(['q', 'category_id', 'type', 'condition', 'city'])): ?>
                                    <!-- Filtered but no results -->
                                    <div class="empty-state text-center" style="padding: 60px 20px; background: #f8f9fa; border-radius: 10px; margin: 20px 0;">
                                        <div style="font-size: 80px; color: #e9ecef; margin-bottom: 20px;">
                                            <i class="lni lni-search-alt"></i>
                                        </div>
                                        <h3 style="color: #495057; margin-bottom: 15px; font-weight: 600;">No Listings Found</h3>
                                        <p style="color: #6c757d; font-size: 16px; margin-bottom: 25px; max-width: 500px; margin-left: auto; margin-right: auto;">
                                            We couldn't find any listings matching your current filters. Try adjusting your search criteria or clearing some filters.
                                        </p>
                                        <a href="<?php echo e(route('listings.index')); ?>" class="btn" style="margin-right: 10px;">
                                            <i class="lni lni-reload"></i> Clear All Filters
                                        </a>
                                        <?php if(auth()->guard()->check()): ?>
                                            <a href="<?php echo e(route('listings.create')); ?>" class="btn btn-alt">
                                                <i class="lni lni-circle-plus"></i> Create Listing
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <!-- No listings at all -->
                                    <div class="empty-state text-center" style="padding: 80px 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; margin: 20px 0; border: 2px dashed #dee2e6;">
                                        <div style="font-size: 120px; color: #d1d5db; margin-bottom: 25px; opacity: 0.5;">
                                            <i class="lni lni-empty-file"></i>
                                        </div>
                                        <h2 style="color: #343a40; margin-bottom: 20px; font-weight: 700; font-size: 28px;">No Listings Yet</h2>
                                        <p style="color: #6c757d; font-size: 18px; margin-bottom: 15px; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                                            Be the first to share items in our community! 
                                        </p>
                                        <p style="color: #868e96; font-size: 16px; margin-bottom: 35px; max-width: 550px; margin-left: auto; margin-right: auto;">
                                            List items for sale, give away items for free, or post items that need repair. Help build a sustainable circular economy.
                                        </p>
                                        <?php if(auth()->guard()->check()): ?>
                                            <a href="<?php echo e(route('listings.create')); ?>" class="btn btn-lg" style="padding: 15px 40px; font-size: 18px;">
                                                <i class="lni lni-circle-plus"></i> Create Your First Listing
                                            </a>
                                        <?php else: ?>
                                            <div style="margin-top: 20px;">
                                                <a href="<?php echo e(route('register')); ?>" class="btn btn-lg" style="padding: 15px 40px; font-size: 18px; margin-right: 10px;">
                                                    <i class="lni lni-user"></i> Sign Up to Get Started
                                                </a>
                                                <a href="<?php echo e(route('login')); ?>" class="btn btn-alt btn-lg" style="padding: 15px 40px; font-size: 18px;">
                                                    <i class="lni lni-enter"></i> Login
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <!-- Feature highlights -->
                                        <div style="margin-top: 50px; display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; max-width: 800px; margin-left: auto; margin-right: auto;">
                                            <div style="text-align: center;">
                                                <div style="font-size: 40px; color: #2ed06e; margin-bottom: 10px;">
                                                    <i class="lni lni-package"></i>
                                                </div>
                                                <h5 style="color: #495057; font-weight: 600; margin-bottom: 5px;">Sell Items</h5>
                                                <p style="color: #868e96; font-size: 14px; margin: 0;">Turn unused items into cash</p>
                                            </div>
                                            <div style="text-align: center;">
                                                <div style="font-size: 40px; color: #17a2b8; margin-bottom: 10px;">
                                                    <i class="lni lni-gift"></i>
                                                </div>
                                                <h5 style="color: #495057; font-weight: 600; margin-bottom: 5px;">Give for Free</h5>
                                                <p style="color: #868e96; font-size: 14px; margin: 0;">Help others while decluttering</p>
                                            </div>
                                            <div style="text-align: center;">
                                                <div style="font-size: 40px; color: #ffc107; margin-bottom: 10px;">
                                                    <i class="lni lni-cog"></i>
                                                </div>
                                                <h5 style="color: #495057; font-weight: 600; margin-bottom: 5px;">Needs Repair</h5>
                                                <p style="color: #868e96; font-size: 14px; margin: 0;">Find items to repair and reuse</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Results Summary & Pagination -->
                    <?php if($listings->total() > 0): ?>
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <p class="text-muted mb-0">
                                        Showing <strong><?php echo e($listings->firstItem()); ?></strong> to <strong><?php echo e($listings->lastItem()); ?></strong> of <strong><?php echo e($listings->total()); ?></strong> listings
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Pagination -->
                    <?php if($listings->hasPages()): ?>
                        <div class="pagination left">
                            <?php echo e($listings->links('vendor.pagination.template')); ?>

                        </div>
                    <?php endif; ?>
                    <!--/ End Pagination -->
                </div>
                <aside class="col-lg-4 col-md-12 col-12">
                    <div class="sidebar">
                        <!-- Start Single Widget -->
                        <div class="widget search-widget">
                            <h5 class="widget-title">Search Listings</h5>
                            <form action="<?php echo e(route('listings.index')); ?>" method="GET">
                                <input type="text" name="q" placeholder="Search ..." value="<?php echo e(request('q')); ?>">
                                <button type="submit"><i class="lni lni-search-alt"></i></button>
                            </form>
                        </div>
                        <!-- End Single Widget -->
                        
                        <!-- Start Single Widget -->
                        <div class="widget popular-tag-widget">
                            <h5 class="widget-title">Categories</h5>
                            <div class="tags">
                                <?php
                                    $currentFilters = request()->except(['category_id', 'page']);
                                ?>
                                <a href="<?php echo e(route('listings.index', $currentFilters)); ?>" 
                                   class="<?php echo e(!request('category_id') ? 'active' : ''); ?>">
                                    All
                                </a>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <a href="<?php echo e(route('listings.index', array_merge($currentFilters, ['category_id' => $category->id]))); ?>" 
                                       class="<?php echo e(request('category_id') == $category->id ? 'active' : ''); ?>">
                                        <?php echo e($category->name); ?>

                                    </a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                        <!-- End Single Widget -->
                        
                        <!-- Start Single Widget -->
                        <div class="widget popular-tag-widget">
                            <h5 class="widget-title">Filter by Type</h5>
                            <div class="tags">
                                <?php
                                    $currentFilters = request()->except(['type', 'condition', 'page']);
                                ?>
                                <a href="<?php echo e(route('listings.index', $currentFilters)); ?>" 
                                   class="<?php echo e(!request('type') ? 'active' : ''); ?>">
                                    <i class="lni lni-grid-alt"></i> All
                                </a>
                                <a href="<?php echo e(route('listings.index', array_merge($currentFilters, ['type' => 'sell']))); ?>" 
                                   class="<?php echo e(request('type') === 'sell' ? 'active' : ''); ?>">
                                    <i class="lni lni-cart"></i> For Sale
                                </a>
                                <a href="<?php echo e(route('listings.index', array_merge($currentFilters, ['type' => 'free']))); ?>" 
                                   class="<?php echo e(request('type') === 'free' ? 'active' : ''); ?>">
                                    <i class="lni lni-gift"></i> Free
                                </a>
                                <a href="<?php echo e(route('listings.index', array_merge($currentFilters, ['type' => 'repair']))); ?>" 
                                   class="<?php echo e(request('type') === 'repair' ? 'active' : ''); ?>">
                                    <i class="lni lni-cog"></i> Needs Repair
                                </a>
                            </div>
                        </div>
                        <!-- End Single Widget -->

                        <!-- Start Single Widget -->
                        <div class="widget popular-tag-widget">
                            <h5 class="widget-title">Filter by Condition</h5>
                            <div class="tags">
                                <?php
                                    $currentFilters = request()->except(['condition', 'page']);
                                    // Ensure type=sell for condition filters
                                    if (!request('type')) {
                                        $currentFilters['type'] = 'sell';
                                    }
                                ?>
                                <a href="<?php echo e(route('listings.index', array_merge($currentFilters, ['condition' => null]))); ?>" 
                                   class="<?php echo e(!request('condition') ? 'active' : ''); ?>">
                                    All
                                </a>
                                <a href="<?php echo e(route('listings.index', array_merge($currentFilters, ['condition' => 'like_new']))); ?>" 
                                   class="<?php echo e(request('condition') === 'like_new' ? 'active' : ''); ?>">
                                    Like New
                                </a>
                                <a href="<?php echo e(route('listings.index', array_merge($currentFilters, ['condition' => 'good']))); ?>" 
                                   class="<?php echo e(request('condition') === 'good' ? 'active' : ''); ?>">
                                    Good
                                </a>
                                <a href="<?php echo e(route('listings.index', array_merge($currentFilters, ['condition' => 'poor']))); ?>" 
                                   class="<?php echo e(request('condition') === 'poor' ? 'active' : ''); ?>">
                                    Poor
                                </a>
                            </div>
                        </div>
                        <!-- End Single Widget -->
                    </div>
                </aside>
            </div>
        </div>
    </section>
    <!-- End Listings Grid Area -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Initialize WOW.js animations
    new WOW().init();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/listings/index-template.blade.php ENDPATH**/ ?>