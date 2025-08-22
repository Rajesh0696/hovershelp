<?php if(session()->has('msg')): ?>
    <div class="alert alert-danger alert-<?php echo e(session('type')); ?>">
        <?php echo session('msg'); ?>

    </div>
<?php endif; ?>
<?php /**PATH /home/bhagmgqe/public_html/kabhibhikahibhi.com/demo/@core/resources/views/components/flash-msg.blade.php ENDPATH**/ ?>