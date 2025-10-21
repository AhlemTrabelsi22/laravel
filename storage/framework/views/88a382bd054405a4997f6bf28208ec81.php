<?php $__env->startSection('title','Questions'); ?>
<?php $__env->startSection('page','questions'); ?>

<?php $__env->startSection('content'); ?>
<div
  x-data="{ showFilters: <?php echo e(request()->hasAny(['q','category','resolved']) ? 'true' : 'false'); ?> }"
  class="p-4 md:p-6 mx-auto max-w-(--breakpoint-2xl)"
>

  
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
        <h3 class="text-lg font-semibold text-gray-800">Questions</h3>
        <p class="text-sm text-gray-500">
          Showing <?php echo e($questions->firstItem() ?? 0); ?>–<?php echo e($questions->lastItem() ?? 0); ?> of <?php echo e($questions->total()); ?> results
        </p>
      </div>

      <div class="flex items-center gap-2">
        <button
          type="button"
          @click="showFilters = !showFilters"
          class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
          <svg class="stroke-current fill-white" width="20" height="20" viewBox="0 0 20 20">
            <path d="M2.29 5.904h15.417M17.708 14.096H2.291M12.083 3.333a2.571 2.571 0 110 5.142 2.571 2.571 0 010-5.142zM7.917 11.525a2.571 2.571 0 100 5.142 2.571 2.571 0 000-5.142z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Filters
        </button>

        <a href="<?php echo e(route('admin.questions.create')); ?>"
           class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
          <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M10 4.167v11.666M4.167 10h11.666" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
          </svg>
          New Question
        </a>
      </div>
    </div>

    
    <div x-show="showFilters" x-transition class="border-t border-gray-100 px-4 pb-4 pt-3 sm:px-6">
      <form method="GET" class="grid grid-cols-1 gap-3 md:grid-cols-12 md:items-center">
        
        <div class="md:col-span-8">
          <div class="relative">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-500">
              <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M14.583 14.583l-2.916-2.916m1.25-3.75a5 5 0 11-10 0 5 5 0 0110 0z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </span>
            <input
              type="text"
              name="q"
              value="<?php echo e(request('q')); ?>"
              placeholder="Search title..."
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pr-20 pl-10 text-sm text-gray-800 placeholder:text-gray-400 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden" />
            <?php if(request('q')): ?>
              <button type="button"
                      onclick="this.previousElementSibling.value=''; this.form.submit();"
                      class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-xs text-gray-600 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Clear
              </button>
            <?php endif; ?>
          </div>
        </div>

        
        <div class="md:col-span-4">
          <div class="grid grid-cols-2 gap-2">
            
            <select name="category"
              class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden">
              <option value="">Category</option>
              <?php $__currentLoopData = ['Recycling', 'Composting', 'Energy']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c); ?>" <?php if(request('category')===$c): echo 'selected'; endif; ?>><?php echo e($c); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            
            <select name="resolved"
              class="h-11 w-full appearance-none rounded-lg border border-gray-300 bg-transparent px-3 text-sm text-gray-800 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden">
              <option value="">Resolved</option>
              <option value="true" <?php if(request('resolved')==='true'): echo 'selected'; endif; ?>>Yes</option>
              <option value="false" <?php if(request('resolved')==='false'): echo 'selected'; endif; ?>>No</option>
            </select>

            
            <div class="col-span-2 flex items-center justify-start md:justify-end gap-2">
              <button class="inline-flex h-11 items-center justify-center rounded-lg bg-gray-900 px-4 text-sm font-medium text-white shadow-theme-xs hover:bg-gray-800 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                Filter
              </button>
              <?php if(request()->hasAny(['q','category','resolved'])): ?>
                <a href="<?php echo e(route('admin.questions.index')); ?>"
                   class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-white px-3 text-sm font-medium text-gray-700 shadow-theme-xs ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                  Reset
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </form>
    </div>

    
    <div class="overflow-x-auto border-t border-gray-100" style="min-height: 400px;">
      <?php if($questions->count()): ?>
      <table class="min-w-full">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50">
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Question</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">User</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Category</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Answers</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Resolved</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Created</p></th>
            <th class="px-4 py-3 sm:px-6 text-right w-64 sm:w-72"><p class="font-medium text-gray-500 text-theme-xs">Actions</p></th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
          <?php $__currentLoopData = $questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $badgeClass = $item->is_resolved ? 'bg-success-50 text-success-600' : 'bg-warning-50 text-warning-600';
            ?>
            <tr class="hover:bg-gray-50/60">
              
              <td class="px-4 py-3 sm:px-6 align-middle">
                <div>
                  <p class="font-medium text-gray-800 text-theme-sm">
                    <?php echo e($item->title); ?>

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
                <p class="text-gray-600 text-theme-sm">
                  <?php echo e($item->category ?? '—'); ?>

                </p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm"><?php echo e($item->answers_count); ?></p>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-theme-xs font-medium <?php echo e($badgeClass); ?>">
                  <?php echo e($item->is_resolved ? 'Yes' : 'No'); ?>

                </span>
              </td>

              <td class="px-4 py-3 sm:px-6 align-middle">
                <p class="text-gray-600 text-theme-sm"><?php echo e($item->created_at->format('Y-m-d')); ?></p>
              </td>

              
              <td class="px-4 py-3 sm:px-6 text-right relative">
                <div x-data="{ open:false }" class="relative inline-flex">
                  <a href="<?php echo e(route('admin.questions.edit', $item)); ?>"
                     class="hidden md:inline-flex items-center rounded-lg bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-blue-700">
                    Edit
                  </a>

                  <a href="<?php echo e(route('admin.questions.answers.index', $item)); ?>"
                     class="hidden md:inline ml-1 rounded-lg bg-indigo-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-indigo-700">
                    Answers
                  </a>

                  <?php if($item->is_resolved): ?>
                  <form action="<?php echo e(route('admin.questions.unresolve', $item)); ?>" method="POST" class="hidden md:inline ml-1">
                    <?php echo csrf_field(); ?>
                    <button class="rounded-lg bg-warning-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-warning-700">
                      Unresolve
                    </button>
                  </form>
                  <?php endif; ?>

                  <form action="<?php echo e(route('admin.questions.destroy', $item)); ?>" method="POST" class="hidden md:inline ml-1"
                        onsubmit="return confirm('Delete this question?')">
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
                    <a href="<?php echo e(route('admin.questions.edit', $item)); ?>" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Edit</a>
                    <a href="<?php echo e(route('admin.questions.answers.index', $item)); ?>" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Answers</a>
                    <?php if($item->is_resolved): ?>
                    <form action="<?php echo e(route('admin.questions.unresolve', $item)); ?>" method="POST">
                      <?php echo csrf_field(); ?>
                      <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-warning-600 hover:bg-gray-50" style="text-align: left;">Unresolve</button>
                    </form>
                    <?php endif; ?>
                    <form action="<?php echo e(route('admin.questions.destroy', $item)); ?>" method="POST" onsubmit="return confirm('Delete this question?')">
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
                <path d="M21 21l-4.35-4.35M19 11a8 8 0 11-16 0 8 8 0 0116 0z" stroke="" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <h4 class="text-base font-semibold text-gray-900">No questions found</h4>
            <p class="mt-2 text-sm text-gray-600 max-w-sm mx-auto">Try adjusting your filters, or create your first question.</p>
            <div class="mt-6">
              <a href="<?php echo e(route('admin.questions.create')); ?>"
                 class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                Create Question
              </a>
              <?php if(request()->hasAny(['q','category','resolved'])): ?>
                <a href="<?php echo e(route('admin.questions.index')); ?>"
                   class="ml-2 inline-flex items-center rounded-lg bg-white px-3 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                  Reset filters
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>

    
    <?php if($questions->hasPages()): ?>
      <div class="px-4 py-4 sm:px-6 border-t border-gray-100">
      <?php echo e($questions->withQueryString()->links('vendor.pagination.admin')); ?>

      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\code\esprit\AWA\week 1\Laravel5TWIN6\resources\views/admin/questions/index.blade.php ENDPATH**/ ?>