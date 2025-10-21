<?php $__env->startSection('title','Answers for Question #' . $question->id); ?>
<?php $__env->startSection('page','questions'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-4 md:p-6 mx-auto max-w-(--breakpoint-2xl)">

  
  <?php if(session('success')): ?>
    <div class="mb-4 rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-success-700">
      <?php echo e(session('success')); ?>

    </div>
  <?php endif; ?>
  <?php if(session('info')): ?>
    <div class="mb-4 rounded-lg border border-info-200 bg-info-50 px-4 py-3 text-info-700">
      <?php echo e(session('info')); ?>

    </div>
  <?php endif; ?>
  <?php if($errors->any()): ?>
    <div class="mb-4 rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-error-700">
      <?php echo e($errors->first()); ?>

    </div>
  <?php endif; ?>

  
  <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white">
    
    <div class="flex flex-col gap-3 px-4 pt-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
      <div>
        <h3 class="text-lg font-semibold text-gray-800">Answers for Question: <?php echo e($question->title); ?></h3>
        <p class="text-sm text-gray-500">
          Showing <?php echo e($answers->firstItem() ?? 0); ?>–<?php echo e($answers->lastItem() ?? 0); ?> of <?php echo e($answers->total()); ?> results
        </p>
      </div>

      <div class="flex items-center gap-2">
        <a href="<?php echo e(route('admin.questions.answers.create', $question)); ?>"
           class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
          <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M10 4.167v11.666M4.167 10h11.666" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
          </svg>
          New Answer
        </a>
        <a href="<?php echo e(route('admin.questions.index')); ?>"
           class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50">
          Back to Questions
        </a>
      </div>
    </div>

    
    <div class="overflow-x-auto border-t border-gray-100" style="min-height: 400px;">
      <?php if($answers->count()): ?>
      <table class="min-w-full">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50">
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Answer</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">User</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Likes</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Best</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Created</p></th>
            <th class="px-4 py-3 sm:px-6 text-right w-64 sm:w-72"><p class="font-medium text-gray-500 text-theme-xs">Actions</p></th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
          <?php $__currentLoopData = $answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $badgeClass = $item->is_best ? 'bg-success-50 text-success-600' : 'bg-gray-100 text-gray-700';
            ?>
            <tr class="hover:bg-gray-50/60">
              
              <td class="px-4 py-3 sm:px-6 align-middle">
                <div>
                  <p class="font-medium text-gray-800 text-theme-sm">
                    <?php echo e(Str::limit($item->body, 100)); ?>

                  </p>
                  <span class="text-gray-500 text-theme-xs">#<?php echo e($item->id); ?></span>
                </div>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm">
                  <?php echo e(optional($item->user)->name ?? '—'); ?>

                </p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm"><?php echo e($item->likes_count); ?></p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-theme-xs font-medium <?php echo e($badgeClass); ?>">
                  <?php echo e($item->is_best ? 'Yes' : 'No'); ?>

                </span>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm"><?php echo e($item->created_at->format('Y-m-d')); ?></p>
              </td>

              
              <td class="px-4 py-3 sm:px-6 text-right relative">
                <div x-data="{ open:false }" class="relative inline-flex">
                  <?php if(!$item->is_best && !$question->is_resolved): ?>
                  <form action="<?php echo e(route('admin.questions.answers.mark-as-best', [$question, $item])); ?>" method="POST" class="hidden md:inline">
                    <?php echo csrf_field(); ?>
                    <button class="rounded-lg bg-success-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-success-700">
                      Mark as Best
                    </button>
                  </form>
                  <?php endif; ?>

                  <a href="<?php echo e(route('admin.questions.answers.edit', [$question, $item])); ?>"
                     class="hidden md:inline-flex ml-1 items-center rounded-lg bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-blue-700">
                    Edit
                  </a>

                  <form action="<?php echo e(route('admin.questions.answers.destroy', [$question, $item])); ?>" method="POST" class="hidden md:inline ml-1"
                        onsubmit="return confirm('Delete this answer?')">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="rounded-lg bg-rose-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-rose-700">
                      Delete
                    </button>
                  </form>

                  
                  <button @click="open = !open" class="md:hidden inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-1 text-xs font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50">
                    Actions
                    <svg class="ml-1 stroke-current" width="16" height="16" viewBox="0 0 20 20" fill="none">
                      <path d="M5 7.5l5 5 5-5" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </button>
                  <div x-cloak x-show="open" @click.outside="open=false" x-transition
                       class="absolute right-0 z-50 mt-8 w-40 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg" style="text-align: left;">
                    <?php if(!$item->is_best && !$question->is_resolved): ?>
                    <form action="<?php echo e(route('admin.questions.answers.mark-as-best', [$question, $item])); ?>" method="POST">
                      <?php echo csrf_field(); ?>
                      <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-success-600 hover:bg-gray-50" style="text-align: left;">Mark as Best</button>
                    </form>
                    <?php endif; ?>
                    <a href="<?php echo e(route('admin.questions.answers.edit', [$question, $item])); ?>" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Edit</a>
                    <form action="<?php echo e(route('admin.questions.answers.destroy', [$question, $item])); ?>" method="POST" onsubmit="return confirm('Delete this answer?')">
                      <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                      <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-rose-600 hover:bg-gray-50" style="text-align: left;">Delete</button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
      <?php else: ?>
        
        <div class="px-6 py-20 text-center" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
          <div>
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-gray-500">
              <svg class="stroke-current" width="28" height="28" viewBox="0 0 24 24" fill="none">
                <path d="M9.5 3A6.5 6.5 0 0116 9.5v1a1 1 0 012 0v6a1 1 0 01-1 1h-6a1 1 0 01-1-1v-6a1 1 0 012 0v1A4.5 4.5 0 0014 14.5v-1a6.47 6.47 0 00-6-6.47A6.5 6.5 0 019.5 3z" stroke="" stroke-width="1.5" fill="none"/>
              </svg>
            </div>
            <h4 class="text-base font-semibold text-gray-900">No answers found</h4>
            <p class="mt-2 text-sm text-gray-600 max-w-sm mx-auto">Create your first answer for this question.</p>
            <div class="mt-6">
              <a href="<?php echo e(route('admin.questions.answers.create', $question)); ?>"
                 class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                Create Answer
              </a>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>

    
    <div class="px-4 py-4 sm:px-6">
      <?php echo e($answers->withQueryString()->links()); ?>

    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ashre\Desktop\Synapse_Waste2Product\resources\views/admin/answers/index.blade.php ENDPATH**/ ?>