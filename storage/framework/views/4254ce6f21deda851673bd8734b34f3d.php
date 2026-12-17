<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h1 class="text-lg font-semibold text-stone-900"><?php echo e(__('Stories')); ?></h1>
     <?php $__env->endSlot(); ?>

    <div class="max-w-7xl mx-auto">
        <p class="text-sm text-stone-500 mb-6"><?php echo e(__('Short stories in Spanish, one for each topic. Hover over any word for its translation.')); ?></p>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('stories.show', $story)); ?>"
                    class="group block bg-surface rounded-2xl overflow-hidden shadow-sm ring-1 ring-stone-200/70 hover:shadow-lg hover:-translate-y-1 transition duration-150">
                    <img src="<?php echo e(asset($story->topic->thumbnail)); ?>" alt="<?php echo e($story->topic->localizedName()); ?>" class="w-full aspect-[16/10] object-cover" loading="lazy">

                    <div class="px-4 pt-3 pb-4">
                        <div class="text-lg font-semibold text-stone-900" lang="es"><?php echo e($story->title_es); ?></div>
                        <div class="text-sm text-stone-500"><?php echo e($story->localizedTitle()); ?></div>

                        <div class="mt-3 flex items-center justify-between text-xs">
                            <span class="text-stone-500"><?php echo e($story->topic->localizedName()); ?></span>
                            <?php if(in_array($story->id, $readStoryIds, true)): ?>
                                <span class="px-2 py-0.5 rounded-full bg-ok-soft text-ok-ink font-medium"><?php echo e(__('Read')); ?></span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded-full bg-stone-100 text-stone-600 font-medium"><?php echo e(__('New')); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH /var/www/html/resources/views/stories/index.blade.php ENDPATH**/ ?>