
<?php $__env->startSection('site-title'); ?>
    <?php echo e(__('Order Settings')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="col-lg-12 col-ml-12 padding-bottom-30">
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
        <div class="row">
            <div class="col-6 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-4"><?php echo e(__("Order Success Settings")); ?></h4>
                        <small class="text-danger mb-5"><?php echo e(__('You can change order success page text from here.')); ?></small>
                        <form action="<?php echo e(route('admin.order.success.settings.update')); ?>" method="POST" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="form-group">
                                <label for="success_title"><?php echo e(__('Order Success Title')); ?></label>
                                <input type="text" name="success_title"  class="form-control" value="<?php echo e(get_static_option('success_title')); ?>" id="success_title">
                            </div>
                            <div class="form-group">
                                <label for="success_subtitle"><?php echo e(__('Order Success Subtitle')); ?></label>
                                <input type="text" name="success_subtitle"  class="form-control" value="<?php echo e(get_static_option('success_subtitle')); ?>" id="success_subtitle">
                            </div>
                            <div class="form-group">
                                <label for="success_details_title"><?php echo e(__('Order Success Details Title')); ?></label>
                                <input type="text" name="success_details_title"  class="form-control" value="<?php echo e(get_static_option('success_details_title')); ?>" id="success_details_title">
                            </div>
                            <div class="form-group">
                                <label for="button_title"><?php echo e(__('Order Success Button Title')); ?></label>
                                <input type="text" name="button_title"  class="form-control" value="<?php echo e(get_static_option('button_title')); ?>" id="button_title">
                            </div>
                            <div class="form-group">
                                <label for="button_url"><?php echo e(__('Order Success Button Url')); ?></label>
                                <input type="text" name="button_url"  class="form-control" value="<?php echo e(get_static_option('button_url')); ?>" id="button_url">
                            </div>

                            <div class="form-group">
                                <label for="order_date_time_change_permission"><strong><?php echo e(__('Order Booking Date & Time Change Permission')); ?></strong></label>
                                <br>
                                <span><?php echo e(__('Allow sellers to change the order date and time')); ?></span>
                                <label class="switch yes">
                                    <input type="checkbox" name="order_date_time_change_permission"  <?php if(!empty(get_static_option('order_date_time_change_permission'))): ?> checked <?php endif; ?> id="order_date_time_change_permission">
                                    <span class="slider-enable-disable"></span>
                                </label>
                            </div>

                            <button type="submit" id="update" class="btn btn-primary mt-4 pr-4 pl-4"><?php echo e(__('Update Changes')); ?></button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-6 mt-5">
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-4"><?php echo e(__("Order Invoice Settings")); ?></h4>
                        <small class="text-danger mb-5"><?php echo e(__('You can change order invoice page text from here.')); ?></small>
                        <form action="<?php echo e(route('admin.order.invoice.settings.update')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="form-group">
                                <label for="bill_to_title"><?php echo e(__('Bill To Title')); ?></label>
                                <input type="text" name="bill_to_title"  class="form-control" value="<?php echo e(get_static_option('bill_to_title')); ?>" id="bill_to_title">
                            </div>
                            <div class="form-group">
                                <label for="ship_to_title"><?php echo e(__('Ship To Title')); ?></label>
                                <input type="text" name="ship_to_title"  class="form-control" value="<?php echo e(get_static_option('ship_to_title')); ?>" id="ship_to_title">
                            </div>
                            <div class="form-group">
                                <label for="invoice_title"><?php echo e(__('INVOICE Title')); ?></label>
                                <input type="text" name="invoice_title"  class="form-control" value="<?php echo e(get_static_option('invoice_title')); ?>" id="invoice_title">
                            </div>
                            <div class="form-group">
                                <label for="invoice_no_title"><?php echo e(__('Invoice No Title')); ?></label>
                                <input type="text" name="invoice_no_title"  class="form-control" value="<?php echo e(get_static_option('invoice_no_title')); ?>" id="invoice_no_title">
                            </div>

                            <button type="submit" id="update" class="btn btn-primary mt-4 pr-4 pl-4"><?php echo e(__('Update Changes')); ?></button>
                        </form>
                    </div>
                </div>
                <br>
                <div class="card">
                    <div class="card-body">
                        <h4 class="header-title mb-4"><?php echo e(__("User Details Settings")); ?></h4>
                        <span class="text-danger mb-5"><?php echo e(__('You can set whether buyer info show in seller order page or not.')); ?></span>
                        <form action="<?php echo e(route('admin.order.user.settings.update')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="form-group">
                            <label class="switch yes mt-3">
                                <input type="checkbox" name="order_date_time_change_permission"  id="myCheckbox" onchange="checkCheckbox()" 
                                <?php echo e(old('myCheckbox', $showResult == 'Checkbox is checked.' ? 'checked' : '')); ?>>
                                <span class="slider-enable-disable"></span>
                            </label>
                            <input type="hidden" id="resultInput" name="result">

                        </div>   

                            <button type="submit" id="update" class="btn btn-primary mt-3 pr-3 pl-3"><?php echo e(__('Update Changes')); ?></button>
                            
                            
                        </form>
                    </div>
                </div>
            </div>


        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
    <script>
        function checkCheckbox() {
            const checkbox = document.getElementById('myCheckbox');
            const result = document.getElementById('resultInput');
            if (checkbox.checked) {
                
                resultInput.value = "Checkbox is checked.";
            } else {
               
                resultInput.value = "Checkbox is not checked.";
            }
        }
        (function($){
            "use strict";
            $(document).ready(function(){
                <?php if (isset($component)) { $__componentOriginal28bc5fd3481414e5f9fd53a00cd35171 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal28bc5fd3481414e5f9fd53a00cd35171 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon-picker','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon-picker'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal28bc5fd3481414e5f9fd53a00cd35171)): ?>
<?php $attributes = $__attributesOriginal28bc5fd3481414e5f9fd53a00cd35171; ?>
<?php unset($__attributesOriginal28bc5fd3481414e5f9fd53a00cd35171); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal28bc5fd3481414e5f9fd53a00cd35171)): ?>
<?php $component = $__componentOriginal28bc5fd3481414e5f9fd53a00cd35171; ?>
<?php unset($__componentOriginal28bc5fd3481414e5f9fd53a00cd35171); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginal26b641e1adcfef4e774221a3ed7c52ce = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal26b641e1adcfef4e774221a3ed7c52ce = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.btn.update','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('btn.update'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal26b641e1adcfef4e774221a3ed7c52ce)): ?>
<?php $attributes = $__attributesOriginal26b641e1adcfef4e774221a3ed7c52ce; ?>
<?php unset($__attributesOriginal26b641e1adcfef4e774221a3ed7c52ce); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal26b641e1adcfef4e774221a3ed7c52ce)): ?>
<?php $component = $__componentOriginal26b641e1adcfef4e774221a3ed7c52ce; ?>
<?php unset($__componentOriginal26b641e1adcfef4e774221a3ed7c52ce); ?>
<?php endif; ?>
            });
        }(jQuery));
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.admin-master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bhagmgqe/public_html/kabhibhikahibhi.com/@core/resources/views/backend/pages/orders/order-success-settings.blade.php ENDPATH**/ ?>