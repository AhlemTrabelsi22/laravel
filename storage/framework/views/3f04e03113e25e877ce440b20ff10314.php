<?php $__env->startSection('title', 'Forum - Q&A Feed'); ?>
<?php $__env->startSection('page_title', 'Forum Feed'); ?>

<?php $__env->startSection('breadcrumb_items'); ?>
    <li>Home</li>
    <li>Forum</li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('front.layouts.partials.breadcrumb', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <section class="forum section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="inner-content">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h2 class="h4 fw-bold">Questions Feed</h2>
                            <?php if(auth()->guard()->check()): ?>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
                                    <i class="lni lni-plus"></i> Ask a Question
                                </button>
                            <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-primary">
                                    <i class="lni lni-enter"></i> Log In to Post
                                </a>
                            <?php endif; ?>
                        </div>

                        <!-- Filter form -->
                        <form method="GET" action="<?php echo e(route('front.questions.index')); ?>" class="mb-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="lni lni-filter"></i></span>
                                <select name="category" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Categories</option>
                                    <option value="Recycling" <?php echo e(request('category') == 'Recycling' ? 'selected' : ''); ?>>Recycling</option>
                                    <option value="Composting" <?php echo e(request('category') == 'Composting' ? 'selected' : ''); ?>>Composting</option>
                                    <option value="Energy" <?php echo e(request('category') == 'Energy' ? 'selected' : ''); ?>>Energy</option>
                                </select>
                                <button type="submit" class="btn btn-outline-secondary"><i class="lni lni-search"></i> Filter</button>
                            </div>
                        </form>

                        <?php if(session('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show mb-4">
                                <?php echo e(session('success')); ?>

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <div class="questions-feed">
                            <?php $__empty_1 = true; $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="card mb-4 shadow-sm border-0">
                                    <div class="card-body p-4">
                                        <h5 class="card-title fw-bold mb-2">
                                            <button class="btn btn-link text-decoration-none p-0 text-start w-100 text-left h5 mb-0" 
                                                    data-bs-toggle="modal" data-bs-target="#answersModal<?php echo e($question->id); ?>">
                                                <?php echo e($question->title); ?>

                                            </button>
                                        </h5>
                                        <div class="d-flex align-items-center mb-2 text-muted small">
                                            <i class="lni lni-user"></i> <span class="badge bg-light text-dark">Asked by</span>
                                            <a href="#" class="ms-2 text-decoration-none"><?php echo e($question->user->name); ?></a>
                                            <span class="ms-auto"><i class="lni lni-timer"></i> <?php echo e($question->created_at->diffForHumans()); ?></span>
                                        </div>
                                        
                                        <?php
                                            $bodyLength = strlen($question->body);
                                            $needsTruncation = $bodyLength > 200;
                                            $truncatedBody = $needsTruncation ? Str::limit($question->body, 200, '') : $question->body;
                                        ?>
                                        
                                        <div class="question-body-preview">
                                            <p class="text-muted mb-2" id="questionPreview<?php echo e($question->id); ?>">
                                                <?php echo e($truncatedBody); ?><?php if($needsTruncation): ?>...<?php endif; ?>
                                            </p>
                                            <?php if($needsTruncation): ?>
                                                <a href="javascript:void(0)" 
                                                   class="text-primary small fw-semibold text-decoration-none" 
                                                   onclick="toggleQuestionBody(<?php echo e($question->id); ?>)"
                                                   id="viewMoreBtn<?php echo e($question->id); ?>">
                                                    <i class="lni lni-chevron-down"></i> View More
                                                </a>
                                                <div class="d-none" id="questionFull<?php echo e($question->id); ?>">
                                                    <p class="text-muted mb-2"><?php echo e($question->body); ?></p>
                                                    <a href="javascript:void(0)" 
                                                       class="text-primary small fw-semibold text-decoration-none" 
                                                       onclick="toggleQuestionBody(<?php echo e($question->id); ?>)">
                                                        <i class="lni lni-chevron-up"></i> View Less
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between text-muted small mb-3 mt-3">
                                            <div class="d-flex gap-3">
                                                <span><i class="lni lni-eye"></i> <?php echo e($question->views_count ?? 0); ?> views</span>
                                                <span><i class="lni lni-comments"></i> <?php echo e($question->answers_count); ?> answers</span>
                                                <?php if($question->is_resolved): ?> <span class="badge bg-success"><i class="lni lni-checkmark"></i> Resolved</span> <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#answersModal<?php echo e($question->id); ?>">
                                                <i class="lni lni-search"></i> View Answers
                                            </button>
                                            <?php if($question->user_id === auth()->id()): ?>
                                                <div class="btn-group ms-2">
                                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editQuestionModal"
                                                        data-question-id="<?php echo e($question->id); ?>" data-question-title="<?php echo e($question->title); ?>" 
                                                        data-question-body="<?php echo e($question->body); ?>" data-question-category="<?php echo e($question->category); ?>"
                                                        data-question-tags="<?php echo e(is_array($question->tags) ? implode(', ', $question->tags) : $question->tags); ?>">
                                                        <i class="lni lni-pencil"></i> Edit
                                                    </button>
                                                    
                                                    <form method="POST" action="<?php echo e(route('front.questions.destroy', $question)); ?>" class="d-inline">
                                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete?')">
                                                            <i class="lni lni-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                    
                                                    <button class="btn btn-sm btn-outline-info ms-2" onclick="summarizeQuestion(<?php echo e($question->id); ?>)">
                                                        <i class="lni lni-text-format"></i> AI Summary
                                                    </button>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- AI Summary Modal for this question -->
                                <div class="modal fade" id="summaryModal<?php echo e($question->id); ?>" tabindex="-1" aria-labelledby="summaryModalLabel<?php echo e($question->id); ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header bg-info text-white">
                                                <h5 class="modal-title" id="summaryModalLabel<?php echo e($question->id); ?>">
                                                    <i class="lni lni-text-format me-2"></i>AI Summary
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <h6 class="fw-bold text-primary">Question:</h6>
                                                    <p class="text-muted"><?php echo e($question->title); ?></p>
                                                </div>
                                                <hr>
                                                <div id="summaryContent<?php echo e($question->id); ?>">
                                                    <div class="text-center py-4">
                                                        <div class="spinner-border text-info" role="status">
                                                            <span class="visually-hidden">Loading...</span>
                                                        </div>
                                                        <p class="mt-3 text-muted">Generating AI summary...</p>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Answers Modal for this question -->
                                <div class="modal fade" id="answersModal<?php echo e($question->id); ?>" tabindex="-1" aria-labelledby="answersModalLabel<?php echo e($question->id); ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title h5 fw-bold" id="answersModalLabel<?php echo e($question->id); ?>">
                                                    Answers for: <?php echo e($question->title); ?>

                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="answers-list">
                                                    <?php $__empty_2 = true; $__currentLoopData = $question->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?>
                                                        <div class="card mb-3 border-start border-primary border-4">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                                    <div class="d-flex align-items-center text-muted small">
                                                                        <i class="lni lni-user"></i>
                                                                        <span class="ms-1"><?php echo e($answer->user->name); ?></span>
                                                                        <span class="ms-2"><i class="lni lni-timer"></i> <?php echo e($answer->created_at->diffForHumans()); ?></span>
                                                                        <?php if($answer->is_best): ?>
                                                                            <span class="badge bg-success ms-2"><i class="lni lni-star"></i> Best Answer</span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                    <div class="d-flex gap-2">
                                                                        <?php if(auth()->guard()->check()): ?>
                                                                            <form method="POST" action="<?php echo e(route('front.answers.like', $answer)); ?>" class="d-inline">
                                                                                <?php echo csrf_field(); ?>
                                                                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                                                                    <i class="lni lni-thumbs-up"></i> Like (<?php echo e($answer->likes_count); ?>)
                                                                                </button>
                                                                            </form>
                                                                        <?php endif; ?>
                                                                        <?php if($answer->user_id === auth()->id()): ?>
                                                                            <div class="btn-group">
                                                                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editAnswerModal<?php echo e($answer->id); ?>"
                                                                                    data-answer-id="<?php echo e($answer->id); ?>" data-answer-body="<?php echo e($answer->body); ?>">
                                                                                    <i class="lni lni-pencil"></i> Edit
                                                                                </button>
                                                                                <form method="POST" action="<?php echo e(route('front.answers.destroy', $answer)); ?>" class="d-inline" id="deleteAnswerForm<?php echo e($answer->id); ?>">
                                                                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal<?php echo e($answer->id); ?>" title="Delete this answer">
                                                                                        <i class="lni lni-trash"></i> Delete
                                                                                    </button>
                                                                                </form>
                                                                            </div>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                                <p class="card-text"><?php echo e($answer->body); ?></p>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?>
                                                        <div class="text-center py-4 text-muted">
                                                            <i class="lni lni-empty-file" style="font-size: 48px;"></i>
                                                            <p>No answers yet. Be the first to answer!</p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>

                                                <?php if(auth()->guard()->check()): ?>
                                                    <!-- Add New Answer Form -->
                                                    <hr class="my-4">
    
                                                    <h6 class="fw-bold mb-3">Add Your Answer</h6>
                                                    <button type="button" class="btn btn-outline-secondary mb-3" onclick="getAutoAnswer(<?php echo e($question->id); ?>)">
                                                        <i class="lni lni-robot"></i> AI Suggestion
                                                    </button>
                                                    <form method="POST" action="<?php echo e(route('front.answers.store', $question)); ?>" class="needs-validation" novalidate>
                                                        <?php echo csrf_field(); ?>
                                                        <div class="mb-3">
                                                            <label for="answerBody<?php echo e($question->id); ?>" class="form-label">Your Answer</label>
                                                            <textarea name="body" id="answerBody<?php echo e($question->id); ?>" class="form-control <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" rows="4" required placeholder="Share your thoughts..."></textarea>
                                                            <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Post Answer</button>
                                                    </form>
                                                <?php else: ?>
                                                    <div class="alert alert-info">
                                                        <i class="lni lni-lock"></i> Log in to answer this question.
                                                        <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-primary btn-sm ms-2">Log In</a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Confirmation Delete Modal for each answer -->
                                <?php if($question->answers->count() > 0): ?>
                                    <?php $__currentLoopData = $question->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if($answer->user_id === auth()->id()): ?>
                                            <div class="modal fade" id="confirmDeleteModal<?php echo e($answer->id); ?>" tabindex="-1" aria-labelledby="confirmDeleteLabel<?php echo e($answer->id); ?>" aria-hidden="true">
                                                <div class="modal-dialog modal-sm">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-danger text-white">
                                                            <h5 class="modal-title" id="confirmDeleteLabel<?php echo e($answer->id); ?>">
                                                                <i class="lni lni-trash me-2"></i>Confirm Delete
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Are you sure you want to delete this answer? This action cannot be undone.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="button" class="btn btn-danger" onclick="document.getElementById('deleteAnswerForm<?php echo e($answer->id); ?>').submit()">Yes, Delete</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="text-center py-5">
                                    <i class="lni lni-empty-file" style="font-size: 60px; color: #ddd;"></i>
                                    <h3>No questions yet. Be the first!</h3>
                                    <?php if(auth()->guard()->check()): ?>
                                        <button type="button" class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
                                            <i class="lni lni-plus"></i> Start Asking
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <?php echo e($questions->appends(request()->query())->links('pagination::bootstrap-5')); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Create Question Modal -->
    <?php if(auth()->guard()->check()): ?>
        <div class="modal fade" id="createQuestionModal" tabindex="-1" aria-labelledby="createQuestionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title h5 fw-bold" id="createQuestionModalLabel">Ask a New Question</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="<?php echo e(route('front.questions.store')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Title</label>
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
                            <div class="mb-3">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category" class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="">Select Category</option>
                                    <option value="Recycling" <?php echo e(old('category') == 'Recycling' ? 'selected' : ''); ?>>Recycling</option>
                                    <option value="Composting" <?php echo e(old('category') == 'Composting' ? 'selected' : ''); ?>>Composting</option>
                                    <option value="Energy" <?php echo e(old('category') == 'Energy' ? 'selected' : ''); ?>>Energy</option>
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
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tags (comma-separated)</label>
                                <input type="text" id="tagsInput" class="form-control <?php $__errorArgs = ['tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('tags')); ?>" placeholder="e.g., plastic, eco">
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
                            <div class="mb-3">
                                <label class="form-label fw-bold">Body</label>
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
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Post Question</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Edit Question Modal -->
    <?php if(auth()->guard()->check()): ?>
        <div class="modal fade" id="editQuestionModal" tabindex="-1" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title h5 fw-bold" id="editQuestionModalLabel">Edit Question</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="editQuestionForm" method="POST" action="">
                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Title</label>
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
                            <div class="mb-3">
                                <label class="form-label fw-bold">Category</label>
                                <select name="category" class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    <option value="">Select Category</option>
                                    <option value="Recycling" <?php echo e(old('category') == 'Recycling' ? 'selected' : ''); ?>>Recycling</option>
                                    <option value="Composting" <?php echo e(old('category') == 'Composting' ? 'selected' : ''); ?>>Composting</option>
                                    <option value="Energy" <?php echo e(old('category') == 'Energy' ? 'selected' : ''); ?>>Energy</option>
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
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tags (comma-separated)</label>
                                <input type="text" id="tagsInputEdit" class="form-control <?php $__errorArgs = ['tags'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('tags')); ?>" placeholder="e.g., plastic, eco">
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
                            <div class="mb-3">
                                <label class="form-label fw-bold">Body</label>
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
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update Question</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Edit Answer Modals (one per answer, populated dynamically) -->
    <?php if(auth()->guard()->check()): ?>
        <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = $question->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="modal fade" id="editAnswerModal<?php echo e($answer->id); ?>" tabindex="-1" aria-labelledby="editAnswerModalLabel<?php echo e($answer->id); ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editAnswerModalLabel<?php echo e($answer->id); ?>">Edit Answer</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <form id="editAnswerForm<?php echo e($answer->id); ?>" method="POST" action="<?php echo e(route('front.answers.update', $answer)); ?>">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <div class="mb-3">
                                        <label class="form-label">Answer Body</label>
                                        <textarea name="body" class="form-control" rows="4" required><?php echo e($answer->body); ?></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" onclick="document.getElementById('editAnswerForm<?php echo e($answer->id); ?>').submit()">Update</button>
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
        // Select all modals that correspond to question answers
        document.querySelectorAll('[id^="answersModal"]').forEach(function(modal) {
            modal.addEventListener('show.bs.modal', function (event) {
                const modalId = this.id;
                const questionId = modalId.replace('answersModal', '');

                // Increment view count via AJAX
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

// Initialize the listener
setupAnswerModalViewCounter();
    function toggleQuestionBody(qId) {
        const preview = document.getElementById(`questionPreview${qId}`);
        const full = document.getElementById(`questionFull${qId}`);
        const btn = document.getElementById(`viewMoreBtn${qId}`);
        
        if (full.classList.contains('d-none')) {
            // Show full content
            preview.classList.add('d-none');
            btn.classList.add('d-none');
            full.classList.remove('d-none');
        } else {
            // Show preview
            preview.classList.remove('d-none');
            btn.classList.remove('d-none');
            full.classList.add('d-none');
        }
    }

    function summarizeQuestion(qId) {
        // Open the modal first
        const summaryModal = new bootstrap.Modal(document.getElementById(`summaryModal${qId}`));
        summaryModal.show();
        
        // Fetch the summary
        fetch(`/questions/${qId}/summarize`)
            .then(res => res.json())
            .then(data => {
                const contentDiv = document.getElementById(`summaryContent${qId}`);
                if (data.summary) {
                    contentDiv.innerHTML = `
                        <div class="alert alert-info border-0 shadow-sm">
                            <div class="d-flex align-items-start">
                                <i class="lni lni-bulb me-3 fs-4 text-info"></i>
                                <div>
                                    <h6 class="fw-bold mb-2">AI-Generated Summary</h6>
                                    <p class="mb-0">${data.summary}</p>
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    contentDiv.innerHTML = `
                        <div class="alert alert-warning">
                            <i class="lni lni-warning me-2"></i>No summary available at this time.
                        </div>
                    `;
                }
            })
            .catch(err => {
                const contentDiv = document.getElementById(`summaryContent${qId}`);
                contentDiv.innerHTML = `
                    <div class="alert alert-danger">
                        <i class="lni lni-cross-circle me-2"></i>AI is busy—please try again soon!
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

    // Tags handling for create
    const tagsInput = document.getElementById('tagsInput');
    if (tagsInput) {
        tagsInput.addEventListener('input', function() {
            const tags = this.value.split(',').map(tag => tag.trim()).filter(tag => tag);
            document.getElementById('tagsHidden').value = JSON.stringify(tags);
        });
    }

    // Tags handling for edit
    const tagsInputEdit = document.getElementById('tagsInputEdit');
    if (tagsInputEdit) {
        tagsInputEdit.addEventListener('input', function() {
            const tags = this.value.split(',').map(tag => tag.trim()).filter(tag => tag);
            document.getElementById('tagsHiddenEdit').value = JSON.stringify(tags);
        });
    }

    // Populate edit question modal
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
        tagsInputEdit.dispatchEvent(new Event('input'));
    });

    // Populate edit answer modals (generic handler for all)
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
<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\code\esprit\AWA\week 1\Laravel5TWIN6\resources\views/front/questions/index.blade.php ENDPATH**/ ?>