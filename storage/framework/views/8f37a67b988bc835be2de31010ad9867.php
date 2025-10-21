<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?php echo $__env->yieldContent('title','Admin'); ?></title>


<link rel="stylesheet" href="<?php echo e(asset('vendor/tailadmin/style.css')); ?>">



<base href="<?php echo e(asset('vendor/tailadmin')); ?>/">
  </head>

  
<body
  x-data='{
    page: <?php echo json_encode(trim(View::yieldContent("page", "ecommerce")), 512) ?>,
    loaded: true,
    darkMode: false,
    stickyMenu: false,
    sidebarToggle: false,
    scrollTop: false
  }'
  x-init="
    darkMode = JSON.parse(localStorage.getItem('darkMode') || 'false');
    $watch('darkMode', v => localStorage.setItem('darkMode', JSON.stringify(v)))
  "
  :class="{'dark bg-gray-900': darkMode === true}"
>


    
    <?php echo $__env->make('admin.partials.preloader', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="flex h-screen overflow-hidden">
      
      <?php echo $__env->make('admin.partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

      
      <div class="relative flex flex-col flex-1 overflow-x-hidden overflow-y-auto">
        
        <?php echo $__env->make('admin.partials.overlay', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <?php echo $__env->make('admin.partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        
        <main>
          <?php echo $__env->yieldContent('content'); ?>
        </main>
      </div>
    </div>


<?php echo app('Illuminate\Foundation\Vite')('resources/js/admin/index.js'); ?>


  </body>
</html>
<?php /**PATH C:\Users\ashre\Desktop\Synapse_Waste2Product\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>