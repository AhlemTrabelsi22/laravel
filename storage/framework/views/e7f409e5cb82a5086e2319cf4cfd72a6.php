<?php $__env->startSection('title', 'Browse Offers'); ?>
<?php $__env->startSection('meta_description', 'Discover offers for sale, exchange, donation, and more. Join our circular economy community.'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Enhanced filter tag styling */
    .widget.popular-tag-widget .tags a {
        transition: all 0.3s ease;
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
    
    /* CTA Buttons for offer cards */
    .offer-cta-btn {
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
    
    .offer-cta-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
    
    .cta-sell {
        background: linear-gradient(135deg, #28a745 0%, #20873a 100%);
        color: white;
    }
    
    .cta-sell:hover {
        background: linear-gradient(135deg, #20873a 0%, #1e7e34 100%);
        color: white;
    }
    
    .cta-buy {
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        color: white;
    }
    
    .cta-buy:hover {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        color: white;
    }
    
    .cta-exchange {
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: white;
    }
    
    .cta-exchange:hover {
        background: linear-gradient(135deg, #e0a800 0%, #d39e00 100%);
        color: white;
    }
    
    .cta-donation {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
    }
    
    .cta-donation:hover {
        background: linear-gradient(135deg, #138496 0%, #117a8b 100%);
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
    
    /* Offer card image container positioning */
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
    .offer-tags-overlay {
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
    
    .tag-badge.tag-sell {
        background: rgba(40, 167, 69, 0.75);
    }
    
    .tag-badge.tag-buy {
        background: rgba(0, 123, 255, 0.75);
    }
    
    .tag-badge.tag-exchange {
        background: rgba(255, 193, 7, 0.75);
        color: white;
    }
    
    .tag-badge.tag-donation {
        background: rgba(23, 162, 184, 0.75);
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
    
    .tag-badge.tag-featured {
        background: rgba(255, 193, 7, 0.9);
        color: #000;
        font-weight: 600;
    }
    
    .tag-badge.tag-status {
        background: rgba(108, 117, 125, 0.8);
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
    
    .single-blog-grid .blog-content .button-row .offer-cta-btn {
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

<?php $__env->startSection('content'); ?>
    <!-- Start Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 offset-lg-3 col-md-12 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Browse Offers</h1>
                        <ul class="breadcrumb-nav">
                            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                            <li>Offers</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Offers Grid Area -->
    <section class="section blog-grid-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12 col-12">
                    <div class="row">
                        <?php $__empty_1 = true; $__currentLoopData = $offers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="col-lg-6 col-md-6 col-12">
                                <!-- Start Single Offer Grid -->
                                <div class="single-blog-grid">
                                    <div class="blog-img">
                                        <a href="<?php echo e(route('front.offers.show', $offer)); ?>">
                                            <?php if($offer->images && count($offer->images) > 0): ?>
                                                <img src="<?php echo e(asset('storage/' . $offer->images[0])); ?>" alt="<?php echo e($offer->title); ?>">
                                            <?php else: ?>
                                                <img src="<?php echo e(asset('assets/images/default-offer.png')); ?>" alt="<?php echo e($offer->title); ?>">
                                            <?php endif; ?>
                                        </a>
                                        <?php if(auth()->guard()->check()): ?>
                                            <?php if($offer->user_id === auth()->id()): ?>
                                                <div style="position: absolute; top: 10px; right: 10px; background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; box-shadow: 0 2px 8px rgba(46, 208, 110, 0.3); display: flex; align-items: center; gap: 4px;">
                                                    <i class="lni lni-user"></i>
                                                    <span>Your Offer</span>
                                                </div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        
                                        <!-- Offer Tags Overlay -->
                                        <div class="offer-tags-overlay">
                                            <?php if($offer->type === 'sell'): ?>
                                                <span class="tag-badge tag-sell">
                                                    <i class="lni lni-cart"></i> For Sale
                                                </span>
                                            <?php elseif($offer->type === 'buy'): ?>
                                                <span class="tag-badge tag-buy">
                                                    <i class="lni lni-shopping-basket"></i> Want to Buy
                                                </span>
                                            <?php elseif($offer->type === 'exchange'): ?>
                                                <span class="tag-badge tag-exchange">
                                                    <i class="lni lni-reload"></i> Exchange
                                                </span>
                                            <?php else: ?>
                                                <span class="tag-badge tag-donation">
                                                    <i class="lni lni-gift"></i> Donation
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if($offer->condition): ?>
                                                <span class="tag-badge tag-condition">
                                                    <?php echo e(ucfirst(str_replace('_', ' ', $offer->condition))); ?>

                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if($offer->is_featured): ?>
                                                <span class="tag-badge tag-featured">
                                                    <i class="lni lni-star"></i> Featured
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if($offer->price > 0): ?>
                                                <span class="tag-badge tag-price">
                                                    <?php echo e(number_format($offer->price, 2)); ?>€
                                                </span>
                                            <?php endif; ?>
                                            
                                            <span class="tag-badge tag-status">
                                                <?php echo e(ucfirst($offer->status)); ?>

                                            </span>
                                        </div>
                                    </div>
                                    <div class="blog-content">
                                        <div class="meta-info">
                                            <?php if($offer->location): ?>
                                                <a class="date" href="javascript:void(0)">
                                                    <i class="lni lni-map-marker"></i> <?php echo e($offer->location); ?>

                                                </a>
                                            <?php endif; ?>
                                            <a class="author" href="javascript:void(0)">
                                                <i class="lni lni-user"></i> <?php echo e($offer->user->name); ?>

                                            </a>
                                        </div>
                                        
                                        <!-- Engagement Stats -->
                                        <div class="meta-info" style="margin-top: 8px; padding-top: 8px; border-top: 1px solid #eee;">
                                            <a href="<?php echo e(route('front.offers.show', $offer)); ?>" class="engagement-stat" title="View offer details">
                                                <i class="lni lni-eye"></i> View Details
                                            </a>
                                            
                                            <?php if($offer->transactions->count() > 0): ?>
                                                <a href="<?php echo e(route('front.offers.show', $offer)); ?>" class="engagement-stat" title="View <?php echo e($offer->transactions->count()); ?> <?php echo e(Str::plural('transaction', $offer->transactions->count())); ?>">
                                                    <i class="lni lni-handshake"></i> <?php echo e($offer->transactions->count()); ?>

                                                </a>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <h4>
                                            <a href="<?php echo e(route('front.offers.show', $offer)); ?>"><?php echo e($offer->title); ?></a>
                                        </h4>
                                        <p><?php echo e(Str::limit($offer->description, 120)); ?></p>

                                        <div class="button-row">
                                            <a href="<?php echo e(route('front.offers.show', $offer)); ?>" class="btn">View Details</a>
                                            
                                            <?php if($offer->type === 'sell'): ?>
                                                <a href="<?php echo e(route('front.transactions.create', $offer)); ?>" class="offer-cta-btn cta-buy" title="Create transaction for this offer">
                                                    <i class="lni lni-cart"></i>
                                                    <span>Buy Now</span>
                                                </a>
                                            <?php elseif($offer->type === 'buy'): ?>
                                                <a href="<?php echo e(route('front.transactions.create', $offer)); ?>" class="offer-cta-btn cta-sell" title="Create transaction for this offer">
                                                    <i class="lni lni-shopping-basket"></i>
                                                    <span>Sell to Me</span>
                                                </a>
                                            <?php elseif($offer->type === 'exchange'): ?>
                                                <a href="<?php echo e(route('front.transactions.create', $offer)); ?>" class="offer-cta-btn cta-exchange" title="Create transaction for this offer">
                                                    <i class="lni lni-reload"></i>
                                                    <span>Exchange</span>
                                                </a>
                                            <?php else: ?>
                                                <a href="<?php echo e(route('front.transactions.create', $offer)); ?>" class="offer-cta-btn cta-donation" title="Create transaction for this offer">
                                                    <i class="lni lni-gift"></i>
                                                    <span>Get Free</span>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Single Offer Grid -->
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="col-12">
                                <?php if(request()->hasAny(['q', 'type', 'condition', 'location'])): ?>
                                    <!-- Filtered but no results -->
                                    <div class="empty-state text-center" style="padding: 60px 20px; background: #f8f9fa; border-radius: 10px; margin: 20px 0;">
                                        <div style="font-size: 80px; color: #e9ecef; margin-bottom: 20px;">
                                            <i class="lni lni-search-alt"></i>
                                        </div>
                                        <h3 style="color: #495057; margin-bottom: 15px; font-weight: 600;">No Offers Found</h3>
                                        <p style="color: #6c757d; font-size: 16px; margin-bottom: 25px; max-width: 500px; margin-left: auto; margin-right: auto;">
                                            We couldn't find any offers matching your current filters. Try adjusting your search criteria or clearing some filters.
                                        </p>
                                        <a href="<?php echo e(route('front.offers.index')); ?>" class="btn" style="margin-right: 10px;">
                                            <i class="lni lni-reload"></i> Clear All Filters
                                        </a>
                                        <?php if(auth()->guard()->check()): ?>
                                            <a href="<?php echo e(route('front.offers.create')); ?>" class="btn btn-alt">
                                                <i class="lni lni-circle-plus"></i> Create Offer
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <!-- No offers at all -->
                                    <div class="empty-state text-center" style="padding: 80px 20px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 15px; margin: 20px 0; border: 2px dashed #dee2e6;">
                                        <div style="font-size: 120px; color: #d1d5db; margin-bottom: 25px; opacity: 0.5;">
                                            <i class="lni lni-empty-file"></i>
                                        </div>
                                        <h2 style="color: #343a40; margin-bottom: 20px; font-weight: 700; font-size: 28px;">No Offers Yet</h2>
                                        <p style="color: #6c757d; font-size: 18px; margin-bottom: 15px; max-width: 600px; margin-left: auto; margin-right: auto; line-height: 1.6;">
                                            Be the first to create an offer in our community! 
                                        </p>
                                        <p style="color: #868e96; font-size: 16px; margin-bottom: 35px; max-width: 550px; margin-left: auto; margin-right: auto;">
                                            Create offers to sell, buy, exchange, or donate items. Help build a sustainable circular economy.
                                        </p>
                                        <?php if(auth()->guard()->check()): ?>
                                            <a href="<?php echo e(route('front.offers.create')); ?>" class="btn btn-lg" style="padding: 15px 40px; font-size: 18px;">
                                                <i class="lni lni-circle-plus"></i> Create Your First Offer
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
                                                <div style="font-size: 40px; color: #28a745; margin-bottom: 10px;">
                                                    <i class="lni lni-cart"></i>
                                                </div>
                                                <h5 style="color: #495057; font-weight: 600; margin-bottom: 5px;">Sell Items</h5>
                                                <p style="color: #868e96; font-size: 14px; margin: 0;">Turn unused items into cash</p>
                                            </div>
                                            <div style="text-align: center;">
                                                <div style="font-size: 40px; color: #007bff; margin-bottom: 10px;">
                                                    <i class="lni lni-shopping-basket"></i>
                                                </div>
                                                <h5 style="color: #495057; font-weight: 600; margin-bottom: 5px;">Want to Buy</h5>
                                                <p style="color: #868e96; font-size: 14px; margin: 0;">Find specific items you need</p>
                                            </div>
                                            <div style="text-align: center;">
                                                <div style="font-size: 40px; color: #ffc107; margin-bottom: 10px;">
                                                    <i class="lni lni-reload"></i>
                                                </div>
                                                <h5 style="color: #495057; font-weight: 600; margin-bottom: 5px;">Exchange</h5>
                                                <p style="color: #868e96; font-size: 14px; margin: 0;">Trade items with others</p>
                                            </div>
                                            <div style="text-align: center;">
                                                <div style="font-size: 40px; color: #17a2b8; margin-bottom: 10px;">
                                                    <i class="lni lni-gift"></i>
                                                </div>
                                                <h5 style="color: #495057; font-weight: 600; margin-bottom: 5px;">Donate</h5>
                                                <p style="color: #868e96; font-size: 14px; margin: 0;">Give items for free</p>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Results Summary & Pagination -->
                    <?php if($offers->total() > 0): ?>
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <p class="text-muted mb-0">
                                        Showing <strong><?php echo e($offers->firstItem()); ?></strong> to <strong><?php echo e($offers->lastItem()); ?></strong> of <strong><?php echo e($offers->total()); ?></strong> offers
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Pagination -->
                    <?php if($offers->hasPages()): ?>
                        <div class="pagination left">
                            <?php echo e($offers->links('vendor.pagination.template')); ?>

                        </div>
                    <?php endif; ?>
                    <!--/ End Pagination -->
                </div>
                <aside class="col-lg-4 col-md-12 col-12">
                    <div class="sidebar">
                        <!-- Start Single Widget -->
                        <div class="widget search-widget">
                            <h5 class="widget-title">Search Offers</h5>
                            <form action="<?php echo e(route('front.offers.index')); ?>" method="GET">
                                <input type="text" name="q" placeholder="Search ..." value="<?php echo e(request('q')); ?>">
                                <button type="submit"><i class="lni lni-search-alt"></i></button>
                            </form>
                        </div>
                        <!-- End Single Widget -->
                        
                        <!-- Start Single Widget -->
                        <div class="widget popular-tag-widget">
                            <h5 class="widget-title">Filter by Type</h5>
                            <div class="tags">
                                <?php
                                    $currentFilters = request()->except(['type', 'page']);
                                ?>
                                <a href="<?php echo e(route('front.offers.index', $currentFilters)); ?>" 
                                   class="<?php echo e(!request('type') ? 'active' : ''); ?>">
                                    All
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['type' => 'sell']))); ?>" 
                                   class="<?php echo e(request('type') === 'sell' ? 'active' : ''); ?>">
                                    For Sale
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['type' => 'buy']))); ?>" 
                                   class="<?php echo e(request('type') === 'buy' ? 'active' : ''); ?>">
                                    Want to Buy
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['type' => 'exchange']))); ?>" 
                                   class="<?php echo e(request('type') === 'exchange' ? 'active' : ''); ?>">
                                    Exchange
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['type' => 'donation']))); ?>" 
                                   class="<?php echo e(request('type') === 'donation' ? 'active' : ''); ?>">
                                    Donation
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
                                ?>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['condition' => null]))); ?>" 
                                   class="<?php echo e(!request('condition') ? 'active' : ''); ?>">
                                    All
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['condition' => 'new']))); ?>" 
                                   class="<?php echo e(request('condition') === 'new' ? 'active' : ''); ?>">
                                    New
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['condition' => 'used']))); ?>" 
                                   class="<?php echo e(request('condition') === 'used' ? 'active' : ''); ?>">
                                    Used
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['condition' => 'refurbished']))); ?>" 
                                   class="<?php echo e(request('condition') === 'refurbished' ? 'active' : ''); ?>">
                                    Refurbished
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['condition' => 'damaged']))); ?>" 
                                   class="<?php echo e(request('condition') === 'damaged' ? 'active' : ''); ?>">
                                    Damaged
                                </a>
                            </div>
                        </div>
                        <!-- End Single Widget -->

                        <!-- Start Single Widget -->
                        <div class="widget popular-tag-widget">
                            <h5 class="widget-title">Filter by Status</h5>
                            <div class="tags">
                                <?php
                                    $currentFilters = request()->except(['status', 'page']);
                                ?>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['status' => null]))); ?>" 
                                   class="<?php echo e(!request('status') ? 'active' : ''); ?>">
                                    All
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['status' => 'pending']))); ?>" 
                                   class="<?php echo e(request('status') === 'pending' ? 'active' : ''); ?>">
                                    Pending
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['status' => 'accepted']))); ?>" 
                                   class="<?php echo e(request('status') === 'accepted' ? 'active' : ''); ?>">
                                    Accepted
                                </a>
                                <a href="<?php echo e(route('front.offers.index', array_merge($currentFilters, ['status' => 'completed']))); ?>" 
                                   class="<?php echo e(request('status') === 'completed' ? 'active' : ''); ?>">
                                    Completed
                                </a>
                            </div>
                        </div>
                        <!-- End Single Widget -->
                    </div>
                </aside>
            </div>
        </div>
    </section>
    <!-- End Offers Grid Area -->
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Initialize WOW.js animations
    new WOW().init();
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ashre\Desktop\Synapse_Waste2Product\resources\views/front/offers/index.blade.php ENDPATH**/ ?>