
<?php $__env->startSection('site-title'); ?>
    <?php echo e(__('Google Map Settings')); ?>

<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
    <div class="col-lg-6 col-ml-12 padding-bottom-30">
        <div class="row">
            <div class="col-lg-12">
                <div class="margin-top-40"></div>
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
            </div>

            <div class="col-lg-12">
                <form action="<?php echo e(route('admin.service.zone.settings.update')); ?>" method="post">
                    <?php echo csrf_field(); ?>
                <div class="card">
                    <div class="card-body">
                        <div class="header-wrap d-flex justify-content-between">
                            <div class="left-content">
                                <h4 class="header-title"><?php echo e(__('Google Map Settings')); ?> </h4>
                            </div>
                        </div>
                            <div class="tab-content margin-top-40">
                                <div class="form-group">
                                    <label for="service_google_map_api_key"><?php echo e(__('Google Map Api Key')); ?></label>
                                    <input type="text" class="form-control" name="service_google_map_api_key" id="service_google_map_api_key"
                                           value="<?php echo e(get_static_option('service_google_map_api_key')); ?>" placeholder="<?php echo e(__('google map api key')); ?>">
                                </div>

                            </div>
                    </div>
                </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="tab-content marsgin-top-40">
                                <div class="form-group">
                                    <label for="google_map_settings"><?php echo e(__('Google Map NO/OFF')); ?></label>
                                    <label class="switch">
                                        <input type="checkbox" name="google_map_settings"  <?php if(!empty(get_static_option('google_map_settings'))): ?> checked <?php endif; ?> id="google_map_settings">
                                        <span class="slider-enable-disable"></span>
                                    </label>
                                    <small class="form-text text-muted"><?php echo e(__('Disable, means google map off your system.')); ?></small>
                                </div>

                                <div class="form-group">
                                    <label for="google_map_search_placeholder_title"><?php echo e(__('Google Map Search Placeholder Title')); ?></label>
                                    <input type="text" name="google_map_search_placeholder_title"  class="form-control"
                                           placeholder="<?php echo e(__('Search Placeholder Title')); ?>"
                                           value="<?php echo e(get_static_option('google_map_search_placeholder_title')); ?>">
                                </div>

                                <div class="form-group">
                                    <label for="google_map_search_button_title"><?php echo e(__('Google Map Search Button Title')); ?></label>
                                    <input type="text" name="google_map_search_button_title"  class="form-control" placeholder="<?php echo e(__('Search Button Title')); ?>"
                                           value="<?php echo e(get_static_option('google_map_search_button_title')); ?>">
                                </div>

                                <?php
                                    $all_pages = App\Page::select('id','title','slug')->latest()->get();
                                ?>
                                <div class="form-group">
                                    <label for="select_home_page_search_service_page_url"><?php echo e(__('Select the Page for home page search service list display')); ?></label>
                                    <select name="select_home_page_search_service_page_url" id="select_home_page_search_service_page_url" class="form-control">
                                        <option value=""><?php echo e(__('Select Page')); ?></option>
                                        <?php $__currentLoopData = $all_pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option <?php if(get_static_option('select_home_page_search_service_page_url') == $page->slug ): ?> selected <?php endif; ?> value="<?php echo e($page->slug); ?>"><?php echo e($page->title); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>


                                <button type="submit" class="btn btn-primary mt-3 submit_btn"><?php echo e(__('Submit')); ?></button>
                            </div>
                        </div>
                    </div>

                  </form>
                 </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('backend.admin-master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/bhagmgqe/public_html/kabhibhikahibhi.com/@core/resources/views/backend/pages/services/service-zone-settings.blade.php ENDPATH**/ ?>