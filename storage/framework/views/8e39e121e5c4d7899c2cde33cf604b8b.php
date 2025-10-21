<?php $__env->startSection('title', 'Edit Listing: ' . $listing->title); ?>
<?php $__env->startSection('meta_description', 'Edit your listing details.'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .form-section {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 20px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }
    
    .form-section h3 {
        font-size: 20px;
        font-weight: 600;
        color: #081828;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #f5f5f5;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        font-weight: 500;
        color: #081828;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-group label .required {
        color: #dc3545;
        margin-left: 3px;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e1e1e1;
        border-radius: 5px;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #2ed06e;
        box-shadow: 0 0 0 3px rgba(46, 208, 110, 0.1);
    }
    
    .form-control.error {
        border-color: #dc3545;
    }
    
    .form-control:disabled {
        background-color: #f8f9fa;
        cursor: not-allowed;
        opacity: 0.6;
    }
    
    textarea.form-control {
        min-height: 150px;
        resize: vertical;
    }
    
    .error-message {
        color: #dc3545;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }
    
    .help-text {
        color: #6c757d;
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }
    
    .btn-submit {
        background: #2ed06e;
        color: #fff;
        padding: 15px 40px;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-submit:hover {
        background: #26b85e;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(46, 208, 110, 0.3);
    }
    
    .btn-cancel {
        background: #fff;
        color: #6c757d;
        padding: 15px 40px;
        border: 2px solid #e1e1e1;
        border-radius: 5px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-cancel:hover {
        border-color: #6c757d;
        color: #495057;
    }
    
    .form-actions {
        display: flex;
        gap: 15px;
        padding-top: 20px;
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    
    .alert-danger {
        background: #f8d7da;
        border: 1px solid #f5c2c7;
        color: #842029;
    }
    
    .alert-danger ul {
        margin: 10px 0 0 20px;
    }
    
    .alert-danger li {
        margin: 5px 0;
    }
    
    .image-preview-container {
        margin-top: 15px;
    }
    
    .current-image {
        max-width: 300px;
        border-radius: 5px;
        border: 2px solid #e1e1e1;
    }
    
    .image-preview {
        margin-top: 15px;
        max-width: 300px;
    }
    
    .image-preview img {
        width: 100%;
        border-radius: 5px;
        border: 2px solid #e1e1e1;
    }
    
    .file-upload-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    
    .file-upload-input {
        width: 100%;
        padding: 40px 20px;
        border: 2px dashed #e1e1e1;
        border-radius: 5px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    
    .file-upload-input:hover {
        border-color: #2ed06e;
        background: #f0fdf4;
    }
    
    .file-upload-input input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        opacity: 0;
        cursor: pointer;
    }
    
    .file-upload-icon {
        font-size: 40px;
        color: #2ed06e;
        margin-bottom: 10px;
    }
    
    .file-upload-text {
        color: #6c757d;
        font-size: 14px;
    }
    
    @media (max-width: 768px) {
        .form-section {
            padding: 20px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-submit,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Start Breadcrumbs -->
<div class="breadcrumbs">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 offset-lg-2 col-md-12 col-12">
                <div class="breadcrumbs-content">
                    <h1 class="page-title">Edit Listing</h1>
                    <ul class="breadcrumb-nav">
                        <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('listings.index')); ?>">Listings</a></li>
                        <li><a href="<?php echo e(route('listings.show', $listing)); ?>"><?php echo e(Str::limit($listing->title, 30)); ?></a></li>
                        <li>Edit</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Breadcrumbs -->

<div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    <div style="max-width: 900px; margin: 0 auto;">
        
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('listings.update', $listing)); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Basic Information -->
            <div class="form-section">
                <h3>Basic Information</h3>
                
                <div class="form-group">
                    <label for="title">
                        Listing Title <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('title', $listing->title)); ?>"
                        required
                        minlength="5"
                        maxlength="80"
                        placeholder="E.g., Vintage Wooden Chair in Great Condition"
                    >
                    <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <span class="help-text">Minimum 5 characters, maximum 80</span>
                </div>
                
                <div class="form-group">
                    <label for="description">
                        Description <span class="required">*</span>
                    </label>
                    <textarea 
                        name="description" 
                        id="description" 
                        class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required
                        minlength="20"
                        maxlength="2000"
                        placeholder="Describe your item in detail..."
                    ><?php echo e(old('description', $listing->description)); ?></textarea>
                    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <span class="help-text">Minimum 20 characters, maximum 2000</span>
                </div>
            </div>

            <!-- Listing Details -->
            <div class="form-section">
                <h3>Listing Details</h3>
                
                <div class="form-group">
                    <label for="type">
                        Listing Type <span class="required">*</span>
                    </label>
                    <select 
                        name="type" 
                        id="type"
                        class="form-control <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required
                    >
                        <option value="">Select type...</option>
                        <?php
                            $currentType = old('type', is_object($listing->type) ? $listing->type->value : $listing->type);
                        ?>
                        <option value="sell" <?php echo e($currentType === 'sell' ? 'selected' : ''); ?>>For Sale</option>
                        <option value="free" <?php echo e($currentType === 'free' ? 'selected' : ''); ?>>Free (giveaway)</option>
                        <option value="repair" <?php echo e($currentType === 'repair' ? 'selected' : ''); ?>>Needs Repair</option>
                    </select>
                    <?php $__errorArgs = ['type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group" id="condition-section">
                    <label for="condition">
                        Condition <span class="required" id="condition-required">*</span>
                    </label>
                    <select 
                        name="condition" 
                        id="condition"
                        class="form-control <?php $__errorArgs = ['condition'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required
                    >
                        <?php
                            $currentCondition = old('condition', is_object($listing->condition) ? $listing->condition->value : $listing->condition);
                        ?>
                        <option value="like_new" <?php echo e($currentCondition === 'like_new' ? 'selected' : ''); ?>>Like New</option>
                        <option value="good" <?php echo e($currentCondition === 'good' ? 'selected' : ''); ?>>Good</option>
                        <option value="poor" <?php echo e($currentCondition === 'poor' ? 'selected' : ''); ?>>Poor</option>
                    </select>
                    <?php $__errorArgs = ['condition'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                
                <div class="form-group">
                    <label for="category_id">
                        Category <span class="required">*</span>
                    </label>
                    <select 
                        name="category_id" 
                        id="category_id"
                        class="form-control <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        required
                    >
                        <option value="">Select category...</option>
                        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>" <?php echo e(old('category_id', $listing->category_id) == $category->id ? 'selected' : ''); ?>>
                                <?php echo e($category->parent ? '— ' : ''); ?><?php echo e($category->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Price Section (Conditional) -->
            <div class="form-section" id="price-section">
                <h3>Pricing</h3>
                
                <div class="form-group">
                    <label for="price">
                        Price (TND) <span class="required" id="price-required">*</span>
                    </label>
                    <input 
                        type="number" 
                        name="price" 
                        id="price" 
                        class="form-control <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('price', $listing->price)); ?>"
                        min="0"
                        step="0.001"
                        placeholder="E.g., 15 for 15.000 TND"
                    >
                    <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <span class="help-text">Required for "For Sale" type. Enter the price in Tunisian Dinars (e.g., 15 = 15.000 TND)</span>
                </div>
            </div>

            <!-- Location -->
            <div class="form-section">
                <h3>Location</h3>
                
                <div class="form-group">
                    <label for="city">
                        City <span class="required">*</span>
                    </label>
                    <input 
                        type="text" 
                        name="city" 
                        id="city" 
                        class="form-control <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('city', $listing->city)); ?>"
                        required
                        minlength="2"
                        maxlength="60"
                        placeholder="E.g., Paris"
                    >
                    <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <!-- Cover Image -->
            <div class="form-section">
                <h3>Cover Image</h3>
                
                <?php if($listing->cover_image): ?>
                    <div class="form-group">
                        <label>Current Cover Image</label>
                        <div class="image-preview-container">
                            <img 
                                src="<?php echo e(Storage::url($listing->cover_image)); ?>" 
                                alt="<?php echo e($listing->title); ?>" 
                                class="current-image"
                            >
                            <p class="help-text">Upload a new image to replace the current one.</p>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="form-group">
                    <label for="cover_image">
                        <?php echo e($listing->cover_image ? 'Replace' : 'Upload'); ?> Cover Image
                    </label>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-input">
                            <div class="file-upload-icon">📷</div>
                            <div class="file-upload-text">
                                <strong>Click to upload</strong> or drag and drop<br>
                                <small>Maximum file size: 10MB. Accepted formats: JPG, PNG, WEBP</small>
                            </div>
                            <input 
                                type="file" 
                                name="cover_image" 
                                id="cover_image"
                                accept="image/*"
                            >
                        </div>
                    </div>
                    <?php $__errorArgs = ['cover_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="error-message"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div id="imagePreview" class="image-preview" style="display: none;">
                        <img id="previewImage" src="" alt="Preview">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="lni lni-checkmark-circle"></i>
                    Update Listing
                </button>
                <a href="<?php echo e(route('listings.show', $listing)); ?>" class="btn-cancel">
                    <i class="lni lni-close"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Handle type change - show/hide condition and price sections
document.getElementById('type').addEventListener('change', function() {
    const typeValue = this.value;
    const priceSection = document.getElementById('price-section');
    const priceField = document.getElementById('price');
    const conditionField = document.getElementById('condition');
    const priceRequired = document.getElementById('price-required');
    
    if (typeValue === 'sell') {
        // For sale: price required, condition required
        priceSection.style.display = 'block';
        priceField.removeAttribute('disabled');
        priceField.setAttribute('required', 'required');
        if (priceRequired) priceRequired.style.display = 'inline';
        conditionField.removeAttribute('disabled');
        conditionField.setAttribute('required', 'required');
    } else if (typeValue === 'free') {
        // For free: no price, condition required
        priceSection.style.display = 'none';
        priceField.setAttribute('disabled', 'disabled');
        priceField.removeAttribute('required');
        priceField.value = '';
        if (priceRequired) priceRequired.style.display = 'none';
        conditionField.removeAttribute('disabled');
        conditionField.setAttribute('required', 'required');
    } else if (typeValue === 'repair') {
        // For repair: no price, condition auto-set to 'poor' and disabled
        priceSection.style.display = 'none';
        priceField.setAttribute('disabled', 'disabled');
        priceField.removeAttribute('required');
        priceField.value = '';
        if (priceRequired) priceRequired.style.display = 'none';
        conditionField.setAttribute('disabled', 'disabled');
        conditionField.removeAttribute('required');
        conditionField.value = 'poor';
    } else {
        // Default: hide price section
        priceSection.style.display = 'none';
        priceField.setAttribute('disabled', 'disabled');
        priceField.removeAttribute('required');
        if (priceRequired) priceRequired.style.display = 'none';
    }
});

// Image preview
document.getElementById('cover_image').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImage').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
});

// Trigger on page load to set initial state
const currentType = document.getElementById('type').value;
if (currentType) {
    document.getElementById('type').dispatchEvent(new Event('change'));
}

// Before form submission, enable all disabled fields so they submit
document.querySelector('form').addEventListener('submit', function(e) {
    // Re-enable disabled fields before submission
    const disabledFields = this.querySelectorAll('[disabled]');
    disabledFields.forEach(field => {
        field.removeAttribute('disabled');
    });
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('front.layouts.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\validation laravel\Synapse_Waste2Product-main\resources\views/front/listings/edit.blade.php ENDPATH**/ ?>