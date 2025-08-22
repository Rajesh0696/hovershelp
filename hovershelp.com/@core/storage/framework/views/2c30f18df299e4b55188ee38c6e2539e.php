<style>
    :root {
        --main-color-one: <?php echo e(get_static_option('site_main_color_one','#228B22')); ?>;
        --main-color-two: <?php echo e(get_static_option('site_main_color_two','#228b22b0')); ?>;
        --main-color-three: <?php echo e(get_static_option('site_main_color_three','#228B22')); ?>;
        --heading-color: <?php echo e(get_static_option('heading_color','#333333')); ?>;
        --light-color: <?php echo e(get_static_option('light_color','#666666')); ?>;
        --extra-light-color: <?php echo e(get_static_option('extra_light_color','#999999')); ?>;

        --heading-font: <?php echo e(get_static_option('heading_font_family')); ?>,sans-serif;
        --body-font: <?php echo e(get_static_option('body_font_family')); ?>,sans-serif;

          <?php if(!empty(Auth::guard('web')->user()->user_typ) == 0): ?>
              <?php if(request()->is('seller/*')): ?>
                --main-color-one: #2163b3;
                --main-color-one-rgb: 33, 99, 179;
              <?php endif; ?>
           <?php endif; ?>
        }
    </style>



<?php /**PATH C:\xampp\htdocs\hovershelp\@core\resources\views/frontend/partials/root-style.blade.php ENDPATH**/ ?>