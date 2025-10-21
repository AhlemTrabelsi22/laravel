

<?php if($errors->any()): ?>
  <div class="mb-6 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700">
    <div class="font-medium mb-1">There were some errors with your submission:</div>
    <ul class="list-disc list-inside space-y-1">
      <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li><?php echo e($error); ?></li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
  </div>
<?php endif; ?>

<div class="space-y-6">
  <div>
    <h4 class="text-sm font-semibold text-gray-900 mb-4 pb-2 border-b border-gray-200">Basic Information</h4>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Question Author</label>
        <?php if(isset($currentUser)): ?>
          
          <input type="hidden" name="user_id" value="<?php echo e($currentUser->id); ?>">
          <div class="h-11 flex items-center px-4 text-sm text-gray-800 bg-gray-50 rounded-lg border border-gray-300">
            <?php echo e($currentUser->name); ?> <span class="ml-1 text-gray-500">(You)</span>
          </div>
        <?php else: ?>
          
          <div class="h-11 flex items-center px-4 text-sm text-gray-800 bg-gray-50 rounded-lg border border-gray-300">
            <?php echo e($questionUser->name ?? 'Unknown'); ?>

          </div>
        <?php endif; ?>
      </div>

      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
        <select name="category"
                class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors">
          <option value="">No Category</option>
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($c); ?>" <?php if(old('category', $question?->category ?? '') === $c): echo 'selected'; endif; ?>><?php echo e($c); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>

      
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Title <span class="text-red-500">*</span></label>
        <input type="text" 
               name="title" 
               value="<?php echo e(old('title', $question?->title ?? '')); ?>" 
               placeholder="E.g., How do I start composting at home?"
               required
               class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors" />
      </div>

      
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Question Details <span class="text-red-500">*</span></label>
        <textarea name="body" 
                  rows="6" 
                  placeholder="Describe your question in detail..."
                  required
                  class="w-full px-4 py-3 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors resize-none"><?php echo e(old('body', $question?->body ?? '')); ?></textarea>
      </div>

      
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>
        <input type="text" 
               name="tags" 
               value="<?php echo e(old('tags', $question?->tags ? implode(',', $question?->tags) : '')); ?>"
               placeholder="E.g., recycling, tips, beginner"
               class="w-full h-11 px-4 rounded-lg border border-gray-300 bg-white text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-colors" />
        <p class="mt-1.5 text-xs text-gray-500">Comma-separated, maximum 10 tags</p>
      </div>
    </div>
  </div>

  <!-- Form Actions -->
  <div class="flex items-center justify-end gap-3 pt-8 mt-8 border-t border-gray-200">
    <a href="<?php echo e(route('admin.questions.index')); ?>" 
       class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-gray-300 transition">
      Cancel
    </a>
    <button type="submit" 
            class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:outline-hidden focus-visible:ring-2 focus-visible:ring-brand-300">
      <?php echo e(isset($question) && $question?->exists ? 'Update Question' : 'Create Question'); ?>

    </button>
  </div>
</div>
<?php /**PATH C:\Users\ashre\Desktop\Synapse_Waste2Product\resources\views/admin/questions/_form.blade.php ENDPATH**/ ?>