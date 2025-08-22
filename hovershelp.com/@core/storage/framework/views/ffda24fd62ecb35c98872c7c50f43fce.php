
<?php $__env->startSection('site-title'); ?>
    <?php echo e(__('OTP Settings')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-12 mt-5">
                <?php if (isset($component)) { $__componentOriginal5836ea34a6758bf192c104f6f2992c55 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5836ea34a6758bf192c104f6f2992c55 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.msg.success','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('msg.success'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5836ea34a6758bf192c104f6f2992c55)): ?>
<?php $attributes = $__attributesOriginal5836ea34a6758bf192c104f6f2992c55; ?>
<?php unset($__attributesOriginal5836ea34a6758bf192c104f6f2992c55); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5836ea34a6758bf192c104f6f2992c55)): ?>
<?php $component = $__componentOriginal5836ea34a6758bf192c104f6f2992c55; ?>
<?php unset($__componentOriginal5836ea34a6758bf192c104f6f2992c55); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalae73592a9186217aa45553528a0de34b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalae73592a9186217aa45553528a0de34b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.msg.error','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('msg.error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalae73592a9186217aa45553528a0de34b)): ?>
<?php $attributes = $__attributesOriginalae73592a9186217aa45553528a0de34b; ?>
<?php unset($__attributesOriginalae73592a9186217aa45553528a0de34b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalae73592a9186217aa45553528a0de34b)): ?>
<?php $component = $__componentOriginalae73592a9186217aa45553528a0de34b; ?>
<?php unset($__componentOriginalae73592a9186217aa45553528a0de34b); ?>
<?php endif; ?>
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-4"><?php echo e(__("OTP Settings")); ?></h4>
                        <form action="<?php echo e(route('admin.general.otp.settings')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>

                            <!--otp env settings -->
                            <h6><?php echo e(__('Configure Twilio credentials')); ?></h6>
                            <div class="form-group mt-3">
                                <label for="TWILIO_SID"><strong><?php echo e(__('Twilio SID')); ?> <span class="text-danger">*</span> </strong></label>
                                    <input type="text"  class="form-control space_remove" name="TWILIO_SID" value="<?php echo e(env('TWILIO_SID')); ?>" placeholder="<?php echo e(__('TWILIO_SID')); ?>">
                            </div>

                            <div class="form-group">
                                <label for="TWILIO_AUTH_TOKEN"><strong><?php echo e(__('Twilio Auth Token')); ?> <span class="text-danger">*</span></strong></label>
                                    <input type="text"  class="form-control space_remove" name="TWILIO_AUTH_TOKEN" value="<?php echo e(env('TWILIO_AUTH_TOKEN')); ?>"
                                    placeholder="<?php echo e(__('TWILIO_AUTH_TOKEN')); ?>">                                   
                            </div> 
                            
                            <div class="form-group">
                                <label for="TWILIO_NUMBER"><strong><?php echo e(__('Valid Twilio Number')); ?> <span class="text-danger">*</span> </strong></label>
                                    <input type="text" class="form-control space_remove" name="TWILIO_NUMBER" value="<?php echo e(env('TWILIO_NUMBER')); ?>"
                                    placeholder="<?php echo e(__('TWILIO_NUMBER')); ?>">  
                            </div>


                            <div class="form-group">
                                <label for="disable_user_otp_verify"><strong><?php echo e(__('OTP Expire Time Add')); ?></strong></label>
                                <select name="user_otp_expire_time" class="form-control">
                                    <option  value="30" <?php if(get_static_option('user_otp_expire_time') == '30'): ?>  selected  <?php endif; ?>><?php echo e(__('30 Second')); ?></option>
                                    <option  value="1" <?php if(get_static_option('user_otp_expire_time') == '1'): ?>  selected  <?php endif; ?>><?php echo e(__('1 Minute')); ?></option>
                                    <option  value="1.5" <?php if(get_static_option('user_otp_expire_time') == '1.5'): ?>  selected  <?php endif; ?>><?php echo e(__('1.5 Minutes')); ?></option>
                                    <option  value="2" <?php if(get_static_option('user_otp_expire_time') == '2'): ?>  selected  <?php endif; ?>><?php echo e(__('2 Minutes')); ?></option>
                                    <option  value="2.5" <?php if(get_static_option('user_otp_expire_time') == '2.5'): ?>  selected  <?php endif; ?>><?php echo e(__('2.5 Minutes')); ?></option>
                                    <option  value="3" <?php if(get_static_option('user_otp_expire_time') == '3'): ?>  selected  <?php endif; ?>><?php echo e(__('3. Minutes')); ?></option>
                                    <option  value="3.5" <?php if(get_static_option('user_otp_expire_time') == '3.5'): ?>  selected  <?php endif; ?>><?php echo e(__('3.5 Minutes')); ?></option>
                                    <option  value="4" <?php if(get_static_option('user_otp_expire_time') == '4'): ?>  selected  <?php endif; ?>><?php echo e(__('4 Minutes')); ?></option>
                                    <option  value="4.5" <?php if(get_static_option('user_otp_expire_time') == '4.5'): ?>  selected  <?php endif; ?>><?php echo e(__('4.5 Minutes')); ?></option>
                                    <option  value="5" <?php if(get_static_option('user_otp_expire_time') == '5'): ?>  selected  <?php endif; ?>><?php echo e(__('5 Minutes')); ?></option>
                                </select>
                                <span class="form-text text-muted"><?php echo e(__('User OTP verify Expire Time Add.')); ?></span>
                            </div>                                                 

                            <button type="submit" id="update" class="btn btn-primary mt-4 pr-4 pl-4"><?php echo e(__('Update Changes')); ?></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        (function($){
            "use strict";
            $(document).ready(function (e) {

                // remove input space
                $('.space_remove').keypress(function( e ) {
                    if(e.which === 32)
                        return false;
                });

                // remove copy past text space
                $('.space_remove').on('paste', function(e) {
                    var inputElement = this;
                    setTimeout(function() {
                        var pastedText = $(inputElement).val();
                        var cleanedText = pastedText.replace(/\s+/g, '');
                        $(inputElement).val(cleanedText);
                    }, 0);
                });


            })
        })(jQuery);
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.admin-master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bhagmgqe/public_html/kabhibhikahibhi.com/demo/@core/resources/views/backend/general-settings/otp.blade.php ENDPATH**/ ?>