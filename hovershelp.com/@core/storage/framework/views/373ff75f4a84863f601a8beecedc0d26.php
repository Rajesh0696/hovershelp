<?php echo $__env->make('frontend.user.seller.partials.header-two', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<!--Dashboard Markup -->
<div class="body-overlay"></div>
<div class="dashboard__area <?php if(Auth::guard('web')->user()->user_type == 0): ?> seller_look <?php endif; ?>">
    <div class="container-fluid p-0">
        <div class="dashboard__contents__wrapper">
            <div class="dashboard__icon">
                <div class="dashboard__icon__bars sidebar-icon">
                    <i class="fa-solid fa-bars"></i>
                </div>
            </div>
             <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
</div>
<?php echo $__env->make('frontend.user.seller.partials.footer-two', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bhagmgqe/public_html/kabhibhikahibhi.com/@core/resources/views/frontend/user/buyer/buyer-master.blade.php ENDPATH**/ ?>