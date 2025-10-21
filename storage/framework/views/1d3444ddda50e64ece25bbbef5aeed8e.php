<?php $__env->startSection('title','Categories'); ?>
<?php $__env->startSection('page','categories'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="{ showFilters: <?php echo e(request('search') ? 'true' : 'false'); ?> }" class="p-4 md:p-6 mx-auto max-w-(--breakpoint-2xl)">

  
  <?php if(session('ok')): ?>
    <div class="mb-4 rounded-lg border border-success-200 bg-success-50 px-4 py-3 text-success-700">
      <?php echo e(session('ok')); ?>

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
        <h3 class="text-lg font-semibold text-gray-800">Categories</h3>
        <p class="text-sm text-gray-500">
          Showing <?php echo e($categories->firstItem() ?? 0); ?>–<?php echo e($categories->lastItem() ?? 0); ?> of <?php echo e($categories->total()); ?> results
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

        <a href="<?php echo e(route('admin.categories.create')); ?>"
           class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
          <svg class="stroke-current" width="20" height="20" viewBox="0 0 20 20" fill="none">
            <path d="M10 4.167v11.666M4.167 10h11.666" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
          </svg>
          New Category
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
              name="search"
              value="<?php echo e(request('search')); ?>"
              placeholder="Search categories..."
              class="h-11 w-full rounded-lg border border-gray-300 bg-transparent py-2.5 pr-20 pl-10 text-sm text-gray-800 placeholder:text-gray-400 shadow-theme-xs focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-hidden" />
            <?php if(request('search')): ?>
              <button type="button"
                      onclick="this.previousElementSibling.value=''; this.form.submit();"
                      class="absolute right-2 top-1/2 -translate-y-1/2 rounded-md px-2 py-1 text-xs text-gray-600 ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Clear
              </button>
            <?php endif; ?>
          </div>
        </div>

        
        <div class="md:col-span-4 flex items-center justify-start md:justify-end gap-2">
          <?php if(request()->has('search')): ?>
            <a href="<?php echo e(route('admin.categories.index')); ?>"
               class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-white px-3 text-sm font-medium text-gray-700 shadow-theme-xs ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
              Reset
            </a>
          <?php endif; ?>
        </div>
      </form>
    </div>

    
    <div class="overflow-x-auto border-t border-gray-100" style="min-height: 400px;">
      <?php if($categories->count()): ?>
      <table class="min-w-full">
        <thead>
          <tr class="border-b border-gray-100 bg-gray-50">
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Name</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Parent</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Active</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Listings</p></th>
            <th class="px-4 py-3 sm:px-6 text-left"><p class="font-medium text-gray-500 text-theme-xs">Created</p></th>
            <th class="px-4 py-3 sm:px-6 text-right w-64 sm:w-72"><p class="font-medium text-gray-500 text-theme-xs">Actions</p></th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">
          <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
              $toggleLabel  = $cat->is_active ? 'Deactivate' : 'Activate';
              $toggleClasses = $cat->is_active
                ? 'bg-amber-500 hover:bg-amber-600 focus-visible:ring-amber-300'
                : 'bg-emerald-600 hover:bg-emerald-700 focus-visible:ring-emerald-300';
            ?>
            <tr class="hover:bg-gray-50/60">
              <td class="px-4 py-3 sm:px-6 align-middle">
                <div class="flex flex-col">
                  <span class="font-medium text-gray-800 text-theme-sm"><?php echo e($cat->name); ?></span>
                  <span class="text-gray-400 text-theme-xs"><?php echo e($cat->slug); ?></span>
                </div>
              </td>
              <td class="px-4 py-3 sm:px-6 align-middle">
                <span class="text-gray-600 text-theme-sm"><?php echo e($cat->parent?->name ?? '—'); ?></span>
              </td>
              <td class="px-4 py-3 sm:px-6 align-middle">
                <?php
                  $activeClass = $cat->is_active
                    ? 'bg-success-50 text-success-600'
                    : 'bg-gray-100 text-gray-700';
                ?>
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-theme-xs font-medium <?php echo e($activeClass); ?>">
                  <?php echo e($cat->is_active ? 'Active' : 'Inactive'); ?>

                </span>
              </td>
              <td class="px-4 py-3 sm:px-6 align-middle">
                <span class="text-gray-600 text-theme-sm"><?php echo e($cat->listings_count); ?></span>
              </td>


<td class="px-4 py-3 sm:px-6 text-right relative">
  <div x-data="{ open:false }" class="relative inline-flex">
    <a href="<?php echo e(route('admin.categories.edit', $cat)); ?>"
       class="hidden md:inline-flex items-center rounded-lg bg-blue-600 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-blue-700">
      Edit
    </a>

    <form action="<?php echo e(route('admin.categories.toggle', $cat)); ?>" method="POST" class="hidden md:inline ml-1">
      <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
      <button class="rounded-lg bg-slate-700 px-2.5 py-1.5 text-xs font-medium text-white shadow-theme-xs hover:bg-slate-800">
        Toggle
      </button>
    </form>

    <form action="<?php echo e(route('admin.categories.destroy', $cat)); ?>" method="POST" class="hidden md:inline ml-1"
          onsubmit="return confirm('Delete this category?')">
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
         class="absolute right-0 z-50 mt-8 w-36 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-lg" style="text-align: left;">
      <a href="<?php echo e(route('admin.categories.edit', $cat)); ?>" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Edit</a>
      <form action="<?php echo e(route('admin.categories.toggle', $cat)); ?>" method="POST">
        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
        <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" style="text-align: left;">Toggle</button>
      </form>
      <form action="<?php echo e(route('admin.categories.destroy', $cat)); ?>" method="POST" onsubmit="return confirm('Delete this category?')">
        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
        <button type="submit" class="block w-full text-left px-3 py-2 text-sm text-rose-600 hover:bg-gray-50" style="text-align: left;">Delete</button>
      </form>
    </div>
  </div>
</td>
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
                <path d="M4 5.5h16v13H4z" stroke="" stroke-width="1.5"/>
              </svg>
            </div>
            <h4 class="text-base font-semibold text-gray-900">No categories found</h4>
            <p class="mt-2 text-sm text-gray-600 max-w-sm mx-auto">Try searching or create your first category.</p>
            <div class="mt-6">
              <a href="<?php echo e(route('admin.categories.create')); ?>"
                 class="inline-flex items-center gap-2 rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                Create Category
              </a>
              <?php if(request('search')): ?>
                <a href="<?php echo e(route('admin.categories.index')); ?>"
                   class="ml-2 inline-flex items-center rounded-lg bg-white px-3 py-2.5 text-sm font-medium text-gray-700 shadow-theme-xs ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-300 focus-visible:outline-hidden">
                  Reset
                </a>
            <?php endif; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    
    <?php if($categories->hasPages()): ?>
      <div class="px-4 py-4 sm:px-6 border-t border-gray-100">
        <?php echo e($categories->links('vendor.pagination.admin')); ?>

      </div>
    <?php endif; ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\code\esprit\AWA\week 1\Laravel5TWIN6\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>