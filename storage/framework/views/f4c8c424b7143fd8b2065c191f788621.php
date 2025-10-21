<?php $__env->startSection('title', 'Forum - Q&A Feed'); ?>
<?php $__env->startSection('page_title', 'Forum Feed'); ?>

<?php $__env->startSection('breadcrumb_items'); ?>
    <li>Forum</li>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* Question Card Styling */
    .question-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 1px solid #f0f0f0;
        margin-bottom: 20px;
    }
    
    .question-card:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }
    
    .question-card .card-body {
        padding: 24px;
    }
    
    /* Question Title */
    .question-title {
        font-size: 1.15rem;
        font-weight: 600;
        color: #212529;
        margin-bottom: 12px;
        line-height: 1.4;
        transition: color 0.3s ease;
    }
    
    .question-title:hover {
        color: #2ed06e;
    }
    
    /* Meta Info Styling */
    .question-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 12px;
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .question-meta i {
        margin-right: 4px;
        font-size: 16px;
    }
    
    .question-meta a {
        color: #6c757d;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .question-meta a:hover {
        color: #2ed06e;
    }
    
    /* Question Body Preview */
    .question-body-preview {
        color: #495057;
        line-height: 1.7;
        margin-bottom: 15px;
        font-size: 0.95rem;
    }
    
    .view-more-btn {
        color: #2ed06e;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .view-more-btn:hover {
        color: #26b35f;
    }
    
    /* Engagement Stats */
    .engagement-stats {
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        padding: 12px 0;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
        margin: 15px 0;
    }
    
    .stat-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .stat-item i {
        font-size: 16px;
    }
    
    .badge-resolved {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        background: linear-gradient(135deg, #28a745 0%, #20873a 100%);
        color: white;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    /* Action Buttons */
    .question-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        align-items: center;
    }
    
    .btn-view-answers {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(46, 208, 110, 0.2);
    }
    
    .btn-view-answers:hover {
        background: linear-gradient(135deg, #26b85e 0%, #1fa350 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 208, 110, 0.3);
        color: white;
    }
    
    .btn-edit-question {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px;
        background: white;
        color: #2ed06e;
        border: 2px solid #2ed06e;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }
    
    .btn-edit-question:hover {
        background: #2ed06e;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 208, 110, 0.15);
    }
    
    .btn-delete-question {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px;
        background: white;
        color: #dc3545;
        border: 2px solid #dc3545;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }
    
    .btn-delete-question:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.15);
    }
    
    .btn-ai-summary {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 16px;
        background: white;
        color: #17a2b8;
        border: 2px solid #17a2b8;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }
    
    .btn-ai-summary:hover {
        background: #17a2b8;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(23, 162, 184, 0.15);
    }
    
    /* Answer Card Styling */
    .answer-card {
        background: white;
        border-left: 4px solid #2ed06e;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
    }
    
    .answer-card:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transform: translateX(4px);
    }
    
    .answer-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .answer-author {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .answer-author i {
        font-size: 16px;
    }
    
    .badge-best-answer {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 10px;
        background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        color: white;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .answer-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-like-answer {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: white;
        color: #6c757d;
        border: 2px solid #e1e1e1;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .btn-like-answer:hover {
        border-color: #2ed06e;
        color: #2ed06e;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 208, 110, 0.15);
    }
    
    .btn-like-answer.liked {
        border-color: #e74c3c;
        color: #e74c3c;
        background: #fff5f5;
    }
    
    .btn-like-answer.liked:hover {
        background: #e74c3c;
        color: white;
    }
    
    .btn-edit-answer {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 8px 14px;
        background: white;
        color: #2ed06e;
        border: 1px solid #2ed06e;
        border-radius: 5px;
        font-weight: 500;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-edit-answer:hover {
        background: #2ed06e;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(46, 208, 110, 0.2);
    }
    
    .btn-delete-answer {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 8px 14px;
        background: white;
        color: #dc3545;
        border: 1px solid #dc3545;
        border-radius: 5px;
        font-weight: 500;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-delete-answer:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(220, 53, 69, 0.2);
    }
    
    .answer-body {
        color: #495057;
        line-height: 1.7;
        font-size: 0.95rem;
    }
    
    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 15px;
        border: 2px dashed #dee2e6;
    }
    
    .empty-state i {
        font-size: 80px;
        color: #d1d5db;
        margin-bottom: 25px;
        opacity: 0.5;
    }
    
    .empty-state h3 {
        color: #343a40;
        margin-bottom: 20px;
        font-weight: 700;
        font-size: 24px;
    }
    
    /* Filter Section */
    .filter-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        margin-bottom: 25px;
    }
    
    .filter-section .input-group {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        overflow: hidden;
    }
    
    .filter-section .input-group-text {
        background: white;
        border: none;
        color: #2ed06e;
    }
    
    .filter-section .form-select {
        border: none;
        font-weight: 500;
    }
    
    .filter-section .btn {
        border: none;
        background: #2ed06e;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .filter-section .btn:hover {
        background: #26b35f;
        transform: translateY(-2px);
    }
    
    /* Modal Styling */
    .modal-content {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }
    
    .modal-header {
        background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%);
        border-bottom: none;
        padding: 24px 28px;
        color: white;
    }
    
    .modal-title {
        font-weight: 700;
        color: white;
        font-size: 1.25rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .modal-title i {
        font-size: 24px;
    }
    
    .modal-body {
        padding: 28px;
        background: #fafbfc;
    }
    
    .modal-footer {
        border-top: none;
        padding: 20px 28px;
        background: #fafbfc;
        gap: 10px;
    }
    
    .btn-close {
        filter: brightness(0) invert(1);
        opacity: 0.8;
    }
    
    .btn-close:hover {
        opacity: 1;
    }
    
    /* Form Controls */
    .form-control,
    .form-select,
    textarea.form-control {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background: #fafbfc;
    }
    
    .form-control:focus,
    .form-select:focus,
    textarea.form-control:focus {
        border-color: #2ed06e;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(46, 208, 110, 0.1);
        background: white;
    }
    
    .form-control::placeholder {
        color: #adb5bd;
        font-style: italic;
    }
    
    .form-label {
        margin-bottom: 8px;
        font-weight: 600;
        color: #495057;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .form-label i {
        color: #2ed06e;
        font-size: 16px;
    }
    
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
        line-height: 1.6;
    }
    
    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%232ed06e' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px 12px;
    }
    
    .invalid-feedback {
        display: block;
        margin-top: 6px;
        font-size: 0.875rem;
        color: #dc3545;
        font-weight: 500;
    }
    
    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #dc3545;
        background: #fff5f5;
    }
    
    .form-control.is-invalid:focus,
    .form-select.is-invalid:focus {
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }
    
    /* Form Helper Text */
    .form-text {
        display: block;
        margin-top: 6px;
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .form-text i {
        margin-right: 4px;
        color: #2ed06e;
    }
    
    /* Primary Button */
    .btn-primary-custom {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 12px 24px;
        background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(46, 208, 110, 0.2);
    }
    
    .btn-primary-custom:hover {
        background: linear-gradient(135deg, #26b85e 0%, #1fa350 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(46, 208, 110, 0.3);
        color: white;
    }
    
    /* Header Actions */
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .header-actions h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #212529;
        margin: 0;
    }
    
    /* Pagination Styling */
    .pagination-wrapper {
        background: white;
        border-radius: 12px;
        padding: 15px 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-top: 30px;
        border: 1px solid #f0f0f0;
        overflow-x: auto;
    }
    
    .pagination {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: center;
        align-items: center;
        margin: 0;
        gap: 0;
    }
    
    .page-item {
        flex-shrink: 0;
    }
    
    .page-link {
        color: #2ed06e;
        border: 1px solid #e9ecef;
        margin: 0 1px;
        padding: 8px 12px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: white;
        white-space: nowrap;
        min-width: auto;
    }
    
    .page-link:hover {
        background: #2ed06e;
        color: white;
        border-color: #2ed06e;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(46, 208, 110, 0.2);
    }
    
    .page-item.active .page-link {
        background: linear-gradient(135deg, #2ed06e 0%, #26b85e 100%);
        border-color: #2ed06e;
        color: white;
        box-shadow: 0 2px 8px rgba(46, 208, 110, 0.2);
    }
    
    .page-item.disabled .page-link {
        color: #6c757d;
        background: #f8f9fa;
        border-color: #dee2e6;
        cursor: not-allowed;
    }
    
    .page-item.disabled .page-link:hover {
        background: #f8f9fa;
        color: #6c757d;
        transform: none;
        box-shadow: none;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .question-card .card-body {
            padding: 18px;
        }
        
        .question-actions {
            flex-direction: column;
            align-items: stretch;
        }
        
        .btn-view-answers,
        .btn-edit-question,
        .btn-delete-question,
        .btn-ai-summary {
            width: 100%;
            justify-content: center;
        }
        
        .engagement-stats {
            gap: 12px;
        }
        
        .header-actions {
            flex-direction: column;
            align-items: stretch;
        }
        
        .btn-primary-custom {
            width: 100%;
            justify-content: center;
        }
        
        .pagination-wrapper {
            padding: 10px 15px;
        }
        
        .page-link {
            padding: 6px 10px;
            font-size: 0.85rem;
            margin: 0 0.5px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('front.layouts.partials.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <section class="forum section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="inner-content">
                        <!-- Header Actions -->
                        <div class="header-actions">
                            <h2>Questions Feed</h2>
                            <?php if(auth()->guard()->check()): ?>
                                <button type="button" class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
                                    <i class="lni lni-circle-plus"></i> Ask a Question
                                </button>
                            <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>" class="btn-primary-custom">
                                    <i class="lni lni-enter"></i> Log In to Post
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- Filter Section -->
                        <div class="filter-section">
                            <form method="GET" action="<?php echo e(route('front.questions.index')); ?>">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="lni lni-funnel"></i></span>
                                    <select name="category" class="form-select">
                                        <option value="">All Categories</option>
                                        <option value="Recycling" <?php echo e(request('category') == 'Recycling' ? 'selected' : ''); ?>>♻️ Recycling</option>
                                        <option value="Composting" <?php echo e(request('category') == 'Composting' ? 'selected' : ''); ?>>🌱 Composting</option>
                                        <option value="Energy" <?php echo e(request('category') == 'Energy' ? 'selected' : ''); ?>>⚡ Energy</option>
                                    </select>
                                    <?php if(auth()->guard()->check()): ?>
                                        <select name="filter" class="form-select">
                                            <option value="">All Questions</option>
                                            <option value="my_questions" <?php echo e(request('filter') == 'my_questions' ? 'selected' : ''); ?>>My Questions</option>
                                        </select>
                                    <?php endif; ?>
                                    <button type="submit" class="btn">
                                        <i class="lni lni-search-alt"></i> Filter
                                    </button>
                                </div>
                            </form>
                        </div>

                        <?php if(session('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show mb-4">
                                <i class="lni lni-checkmark-circle"></i> <?php echo e(session('success')); ?>

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Questions Feed -->
                        <div class="questions-feed">
                            <?php $__empty_1 = true; $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="question-card">
                                    <div class="card-body">
                                        <!-- Question Title -->
                                        <h5 class="question-title">
                                            <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#answersModal<?php echo e($question->id); ?>" style="text-decoration: none; color: inherit;">
                                                <?php echo e($question->title); ?>

                                            </a>
                                        </h5>
                                        
                                        <!-- Meta Info -->
                                        <div class="question-meta">
                                            <span>
                                                <i class="lni lni-user"></i>
                                                <a href="javascript:void(0)"><?php echo e($question->user->name); ?></a>
                                            </span>
                                            <span>
                                                <i class="lni lni-timer"></i>
                                                <?php echo e($question->created_at->diffForHumans()); ?>

                                            </span>
                                        </div>
                                        
                                        <!-- Question Body Preview -->
                                        <?php
                                            $bodyLength = strlen($question->body);
                                            $needsTruncation = $bodyLength > 200;
                                            $truncatedBody = $needsTruncation ? Str::limit($question->body, 200, '') : $question->body;
                                        ?>
                                        
                                        <div class="question-body-preview">
                                            <p id="questionPreview<?php echo e($question->id); ?>">
                                                <?php echo e($truncatedBody); ?><?php if($needsTruncation): ?>...<?php endif; ?>
                                            </p>
                                            <?php if($needsTruncation): ?>
                                                <a href="javascript:void(0)" 
                                                   class="view-more-btn" 
                                                   onclick="toggleQuestionBody(<?php echo e($question->id); ?>)"
                                                   id="viewMoreBtn<?php echo e($question->id); ?>">
                                                    <i class="lni lni-chevron-down"></i> View More
                                                </a>
                                                <div class="d-none" id="questionFull<?php echo e($question->id); ?>">
                                                    <p><?php echo e($question->body); ?></p>
                                                    <a href="javascript:void(0)" 
                                                       class="view-more-btn" 
                                                       onclick="toggleQuestionBody(<?php echo e($question->id); ?>)">
                                                        <i class="lni lni-chevron-up"></i> View Less
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Engagement Stats -->
                                        <div class="engagement-stats">
                                            <span class="stat-item">
                                                <i class="lni lni-eye"></i> <?php echo e($question->views_count ?? 0); ?>

                                            </span>
                                            <span class="stat-item">
                                                <i class="lni lni-comments"></i> <?php echo e($question->answers_count); ?>

                                            </span>
                                            <?php if($question->is_resolved): ?>
                                                <span class="badge-resolved">
                                                    <i class="lni lni-checkmark-circle"></i> Resolved
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Action Buttons -->
                                        <div class="question-actions">
                                            <button class="btn-view-answers" data-bs-toggle="modal" data-bs-target="#answersModal<?php echo e($question->id); ?>">
                                                <i class="lni lni-comments"></i> View Answers
                                            </button>
                                            
                                            <button class="btn-ai-summary" onclick="summarizeQuestion(<?php echo e($question->id); ?>)">
                                                <i class="lni lni-bulb"></i> AI Summary
                                            </button>
                                            
                                            <?php if($question->user_id === auth()->id()): ?>
                                                <button type="button" class="btn-edit-question" data-bs-toggle="modal" data-bs-target="#editQuestionModal"
                                                    data-question-id="<?php echo e($question->id); ?>" 
                                                    data-question-title="<?php echo e($question->title); ?>" 
                                                    data-question-body="<?php echo e($question->body); ?>" 
                                                    data-question-category="<?php echo e($question->category); ?>"
                                                    data-question-tags="<?php echo e(is_array($question->tags) ? implode(', ', $question->tags) : $question->tags); ?>">
                                                    <i class="lni lni-pencil-alt"></i> Edit
                                                </button>
                                                
                                                <form method="POST" action="<?php echo e(route('front.questions.destroy', $question)); ?>" class="d-inline" style="margin: 0;">
                                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn-delete-question" onclick="return confirm('Are you sure you want to delete this question?')">
                                                        <i class="lni lni-trash-can"></i> Delete
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- AI Summary Modal -->
                                <div class="modal fade" id="summaryModal<?php echo e($question->id); ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%); color: white;">
                                                <h5 class="modal-title" style="color: white;">
                                                    <i class="lni lni-bulb"></i> AI Summary
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <h6 style="font-weight: 600; color: #2ed06e;">Question:</h6>
                                                    <p style="color: #6c757d;"><?php echo e($question->title); ?></p>
                                                </div>
                                                <hr>
                                                <div id="summaryContent<?php echo e($question->id); ?>">
                                                    <div class="text-center py-4">
                                                        <div class="spinner-border" style="color: #2ed06e;" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                        <p class="mt-3" style="color: #6c757d;">Generating AI summary...</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Answers Modal -->
                                <div class="modal fade" id="answersModal<?php echo e($question->id); ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    Answers for: <?php echo e($question->title); ?>

                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="answers-list">
                                                    <?php $__empty_2 = true; $__currentLoopData = $question->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                        <div class="answer-card">
                                                            <div class="answer-meta">
                                                                <div class="answer-author">
                                                                    <i class="lni lni-user"></i>
                                                                    <span><?php echo e($answer->user->name); ?></span>
                                                                    <span><i class="lni lni-timer"></i> <?php echo e($answer->created_at->diffForHumans()); ?></span>
                                                                    <?php if($answer->is_best): ?>
                                                                        <span class="badge-best-answer">
                                                                            <i class="lni lni-star-filled"></i> Best Answer
                                                                        </span>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <div class="answer-actions">
                                                                    <?php if(auth()->guard()->check()): ?>
                                                                        <form method="POST" action="<?php echo e(route('front.answers.like', $answer)); ?>" style="margin: 0;">
                                                                            <?php echo csrf_field(); ?>
                                                                            <button type="submit" class="btn-like-answer">
                                                                                <i class="lni lni-heart"></i> <?php echo e($answer->likes_count); ?>

                                                                            </button>
                                                                        </form>
                                                                    <?php endif; ?>
                                                                    <?php if($answer->user_id === auth()->id()): ?>
                                                                        <button type="button" class="btn-edit-answer" data-bs-toggle="modal" data-bs-target="#editAnswerModal<?php echo e($answer->id); ?>"
                                                                            data-answer-id="<?php echo e($answer->id); ?>" data-answer-body="<?php echo e($answer->body); ?>">
                                                                            <i class="lni lni-pencil"></i> Edit
                                                                        </button>
                                                                        <form method="POST" action="<?php echo e(route('front.answers.destroy', $answer)); ?>" style="margin: 0;" id="deleteAnswerForm<?php echo e($answer->id); ?>">
                                                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                                            <button type="button" class="btn-delete-answer" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal<?php echo e($answer->id); ?>">
                                                                                <i class="lni lni-trash-can"></i> Delete
                                                                            </button>
                                                                        </form>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                            <p class="answer-body"><?php echo e($answer->body); ?></p>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                        <div class="empty-state" style="padding: 40px 20px;">
                                                            <i class="lni lni-comments-alt"></i>
                                                            <p style="color: #6c757d; margin: 0;">No answers yet. Be the first to answer!</p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <?php if(auth()->guard()->check()): ?>
                                                    <hr class="my-4">
                                                    <h6 style="font-weight: 600; margin-bottom: 15px;">Add Your Answer</h6>
                                                    <button type="button" class="btn-ai-summary mb-3" onclick="getAutoAnswer(<?php echo e($question->id); ?>)">
                                                        <i class="lni lni-bulb"></i> AI Suggestion
                                                    </button>
                                                    <form method="POST" action="<?php echo e(route('front.answers.store', $question)); ?>">
                                                        <?php echo csrf_field(); ?>
                                                        <div class="mb-3">
                                                            <label for="answerBody<?php echo e($question->id); ?>" class="form-label">
                                                                <i class="lni lni-comments"></i>
                                                                Your Answer
                                                            </label>
                                                            <textarea name="body" id="answerBody<?php echo e($question->id); ?>" class="form-control <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="5" required placeholder="Share your thoughts and help the community..."></textarea>
                                                            <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                        </div>
                                                        <button type="submit" class="btn-primary-custom">
                                                            <i class="lni lni-checkmark-circle"></i> Post Answer
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <div class="alert alert-info" style="display: flex; align-items: center; gap: 10px; background: #e7f3ff; border: 2px solid #17a2b8; border-radius: 8px; padding: 16px;">
                                                        <i class="lni lni-lock" style="font-size: 20px; color: #17a2b8;"></i>
                                                        <span style="color: #495057;">Log in to answer this question.</span>
                                                        <a href="<?php echo e(route('login')); ?>" class="btn-primary-custom" style="margin-left: auto; padding: 8px 16px; font-size: 0.875rem;">
                                                            <i class="lni lni-enter"></i> Log In
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Delete Answer Confirmation Modals -->
                                <?php if($question->answers->count() > 0): ?>
                                    <?php $__currentLoopData = $question->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($answer->user_id === auth()->id()): ?>
                                            <div class="modal fade" id="confirmDeleteModal<?php echo e($answer->id); ?>" tabindex="-1" aria-hidden="true">
                                                <div class="modal-dialog modal-sm">
                                                    <div class="modal-content">
                                                        <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white;">
                                                            <h5 class="modal-title" style="color: white;">
                                                                <i class="lni lni-warning"></i> Confirm Delete
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p style="color: #495057;">Are you sure you want to delete this answer? This action cannot be undone.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="button" class="btn-delete-question" onclick="document.getElementById('deleteAnswerForm<?php echo e($answer->id); ?>').submit()" style="border: none;">
                                                                <i class="lni lni-trash-can"></i> Yes, Delete
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="empty-state">
                                    <i class="lni lni-comments-alt"></i>
                                    <h3>No questions yet. Be the first!</h3>
                                    <?php if(auth()->guard()->check()): ?>
                                        <button type="button" class="btn-primary-custom" data-bs-toggle="modal" data-bs-target="#createQuestionModal" style="margin-top: 20px;">
                                            <i class="lni lni-circle-plus"></i> Start Asking
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Pagination -->
                        <div class="pagination-wrapper">
                            <?php echo e($questions->appends(request()->query())->links('pagination::bootstrap-5')); ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Create Question Modal -->
    <?php if(auth()->guard()->check()): ?>
        <div class="modal fade" id="createQuestionModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Ask a New Question</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="<?php echo e(route('front.questions.store')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="lni lni-text-format"></i>
                                    Question Title
                                </label>
                                <input type="text" name="title" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('title')); ?>" required placeholder="What would you like to know?">
                                <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="lni lni-tag"></i>
                                    Category
                                </label>
                                <select name="category" class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="">Choose a category...</option>
                                    <option value="Recycling" <?php echo e(old('category') == 'Recycling' ? 'selected' : ''); ?>>♻️ Recycling</option>
                                    <option value="Composting" <?php echo e(old('category') == 'Composting' ? 'selected' : ''); ?>>🌱 Composting</option>
                                    <option value="Energy" <?php echo e(old('category') == 'Energy' ? 'selected' : ''); ?>>⚡ Energy</option>
                                </select>
                                <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="lni lni-bookmark"></i>
                                    Tags
                                </label>
                                <input type="text" id="tagsInput" class="form-control <?php $__errorArgs = ['tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('tags')); ?>" placeholder="e.g., plastic, eco, sustainability">
                                <small class="form-text">
                                    <i class="lni lni-information"></i>
                                    Separate tags with commas
                                </small>
                                <input type="hidden" name="tags" id="tagsHidden">
                                <?php $__errorArgs = ['tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="lni lni-pencil"></i>
                                    Description
                                </label>
                                <textarea name="body" class="form-control <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="6" required placeholder="Provide more details about your question..."><?php echo e(old('body')); ?></textarea>
                                <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="lni lni-close"></i> Cancel
                                </button>
                                <button type="submit" class="btn-primary-custom">
                                    <i class="lni lni-checkmark-circle"></i> Post Question
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Edit Question Modal -->
    <?php if(auth()->guard()->check()): ?>
        <div class="modal fade" id="editQuestionModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Question</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editQuestionForm" method="POST" action="">
                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="lni lni-text-format"></i>
                                    Question Title
                                </label>
                                <input type="text" name="title" class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('title')); ?>" required>
                                <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="lni lni-tag"></i>
                                    Category
                                </label>
                                <select name="category" class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="">Choose a category...</option>
                                    <option value="Recycling" <?php echo e(old('category') == 'Recycling' ? 'selected' : ''); ?>>♻️ Recycling</option>
                                    <option value="Composting" <?php echo e(old('category') == 'Composting' ? 'selected' : ''); ?>>🌱 Composting</option>
                                    <option value="Energy" <?php echo e(old('category') == 'Energy' ? 'selected' : ''); ?>>⚡ Energy</option>
                                </select>
                                <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="lni lni-bookmark"></i>
                                    Tags
                                </label>
                                <input type="text" id="tagsInputEdit" class="form-control <?php $__errorArgs = ['tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('tags')); ?>" placeholder="e.g., plastic, eco, sustainability">
                                <small class="form-text">
                                    <i class="lni lni-information"></i>
                                    Separate tags with commas
                                </small>
                                <input type="hidden" name="tags" id="tagsHiddenEdit">
                                <?php $__errorArgs = ['tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="lni lni-pencil"></i>
                                    Description
                                </label>
                                <textarea name="body" class="form-control <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="6" required><?php echo e(old('body')); ?></textarea>
                                <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="lni lni-close"></i> Cancel
                                </button>
                                <button type="submit" class="btn-primary-custom">
                                    <i class="lni lni-checkmark-circle"></i> Update Question
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Edit Answer Modals -->
    <?php if(auth()->guard()->check()): ?>
        <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $question->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="modal fade" id="editAnswerModal<?php echo e($answer->id); ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Answer</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="editAnswerForm<?php echo e($answer->id); ?>" method="POST" action="<?php echo e(route('front.answers.update', $answer)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <div class="mb-3">
                                        <label class="form-label">
                                            <i class="lni lni-pencil"></i>
                                            Edit Your Answer
                                        </label>
                                        <textarea name="body" class="form-control" rows="5" required><?php echo e($answer->body); ?></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn-primary-custom" onclick="document.getElementById('editAnswerForm<?php echo e($answer->id); ?>').submit()">
                                    <i class="lni lni-checkmark-circle"></i> Update
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <!-- Auto-open answer modal if ?q= param -->
    <?php if(request('q')): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const modalId = 'answersModal<?php echo e(request("q")); ?>';
                const modalElement = document.getElementById(modalId);
                if (modalElement) {
                    new bootstrap.Modal(modalElement).show();
                }
            });
        </script>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function setupAnswerModalViewCounter() {
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('[id^="answersModal"]').forEach(function(modal) {
                modal.addEventListener('show.bs.modal', function (event) {
                    const modalId = this.id;
                    const questionId = modalId.replace('answersModal', '');

                    fetch(`/questions/${questionId}/increment-view`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json'
                        }
                    }).catch(err => console.warn('Failed to increment view count:', err));
                });
            });
        });
    }

    setupAnswerModalViewCounter();
    
    function toggleQuestionBody(qId) {
        const preview = document.getElementById(`questionPreview${qId}`);
        const full = document.getElementById(`questionFull${qId}`);
        const btn = document.getElementById(`viewMoreBtn${qId}`);
        
        if (full.classList.contains('d-none')) {
            preview.classList.add('d-none');
            btn.classList.add('d-none');
            full.classList.remove('d-none');
        } else {
            preview.classList.remove('d-none');
            btn.classList.remove('d-none');
            full.classList.add('d-none');
        }
    }

    function summarizeQuestion(qId) {
        const summaryModal = new bootstrap.Modal(document.getElementById(`summaryModal${qId}`));
        summaryModal.show();
        
        fetch(`/questions/${qId}/summarize`)
            .then(res => res.json())
            .then(data => {
                const contentDiv = document.getElementById(`summaryContent${qId}`);
                if (data.summary) {
                    contentDiv.innerHTML = `
                        <div style="padding: 20px; background: linear-gradient(135deg, #e7f3ff 0%, #d4edff 100%); border-radius: 10px; border-left: 4px solid #17a2b8;">
                            <div style="display: flex; align-items: start; gap: 15px;">
                                <i class="lni lni-bulb" style="font-size: 28px; color: #17a2b8;"></i>
                                <div>
                                    <h6 style="font-weight: 600; margin-bottom: 10px; color: #212529;">AI-Generated Summary</h6>
                                    <p style="margin: 0; color: #495057; line-height: 1.7;">${data.summary}</p>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    contentDiv.innerHTML = `
                        <div style="padding: 16px; background: #fff3cd; border-radius: 8px; border-left: 4px solid #ffc107; color: #856404;">
                            <i class="lni lni-warning" style="margin-right: 8px;"></i>No summary available at this time.
                        </div>
                    `;
                }
            })
            .catch(err => {
                const contentDiv = document.getElementById(`summaryContent${qId}`);
                contentDiv.innerHTML = `
                    <div style="padding: 16px; background: #f8d7da; border-radius: 8px; border-left: 4px solid #dc3545; color: #721c24;">
                        <i class="lni lni-cross-circle" style="margin-right: 8px;"></i>AI is busy—please try again soon!
                    </div>
                `;
            });
    }

    function getAutoAnswer(qId) {
        fetch(`/questions/${qId}/auto-answer`, {
            method: 'POST',
            headers: { 
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 
                'Content-Type': 'application/json' 
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.answer) {
                    document.getElementById(`answerBody${qId}`).value = data.answer;
                } else {
                    alert('AI suggestion failed.');
                }
            })
            .catch(err => alert('AI busy—try again soon!'));
    }

    const tagsInput = document.getElementById('tagsInput');
    if (tagsInput) {
        tagsInput.addEventListener('input', function() {
            const tags = this.value.split(',').map(tag => tag.trim()).filter(tag => tag);
            document.getElementById('tagsHidden').value = JSON.stringify(tags);
        });
        
        // Trigger on page load if there's a value
        if (tagsInput.value) {
            tagsInput.dispatchEvent(new Event('input'));
        }
    }

    const tagsInputEdit = document.getElementById('tagsInputEdit');
    if (tagsInputEdit) {
        tagsInputEdit.addEventListener('input', function() {
            const tags = this.value.split(',').map(tag => tag.trim()).filter(tag => tag);
            document.getElementById('tagsHiddenEdit').value = JSON.stringify(tags);
        });
        
        // Trigger on page load if there's a value
        if (tagsInputEdit.value) {
            tagsInputEdit.dispatchEvent(new Event('input'));
        }
    }

    document.getElementById('editQuestionModal')?.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-question-id');
        const title = button.getAttribute('data-question-title');
        const body = button.getAttribute('data-question-body');
        const category = button.getAttribute('data-question-category');
        const tags = button.getAttribute('data-question-tags');

        const form = this.querySelector('#editQuestionForm');
        form.action = "<?php echo e(url('questions')); ?>/" + id;

        form.querySelector('input[name="title"]').value = title;
        form.querySelector('textarea[name="body"]').value = body;
        form.querySelector('select[name="category"]').value = category;
        const tagsInputEdit = form.querySelector('#tagsInputEdit');
        tagsInputEdit.value = tags;
        
        // Trigger input event to update hidden field
        const inputEvent = new Event('input', { bubbles: true });
        tagsInputEdit.dispatchEvent(inputEvent);
    });

    document.addEventListener('DOMContentLoaded', function() {
        const editAnswerModals = document.querySelectorAll('[id^="editAnswerModal"]');
        editAnswerModals.forEach(function(modal) {
            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const body = button.getAttribute('data-answer-body');
                const answerId = button.getAttribute('data-answer-id');
                const textarea = this.querySelector(`#editAnswerForm${answerId} textarea[name="body"]`);
                if (textarea && body) {
                    textarea.value = body;
                }
            });
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/questions/index.blade.php ENDPATH**/ ?>