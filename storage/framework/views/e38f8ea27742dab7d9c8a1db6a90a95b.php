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
        <h1 class="text-lg font-semibold text-stone-900"><?php echo e(__('My vocabulary')); ?></h1>
     <?php $__env->endSlot(); ?>

    <div class="max-w-5xl mx-auto">
        <?php if($topics->isEmpty()): ?>
            <div class="bg-surface rounded-3xl ring-1 ring-stone-200/70 px-6 py-14 text-center">
                <div class="text-xl font-semibold text-stone-900"><?php echo e(__('No learned words yet')); ?></div>
                <p class="text-sm text-stone-500 mt-1"><?php echo e(__('Open a topic and mark the words you know.')); ?></p>
                <a href="<?php echo e(route('topics.index')); ?>" class="inline-block mt-5 px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
                    <?php echo e(__('Browse topics')); ?>

                </a>
            </div>
        <?php else: ?>
            <div class="space-y-8">
                <?php $__currentLoopData = $topics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <section>
                        <div class="flex items-baseline justify-between mb-3">
                            <h2 class="text-base font-semibold text-stone-900">
                                <a href="<?php echo e(route('topics.show', $topic)); ?>" class="hover:underline">
                                    <span lang="es"><?php echo e($topic->name_es); ?></span> · <?php echo e($topic->localizedName()); ?>

                                </a>
                            </h2>
                            <span class="text-sm text-stone-500"><?php echo e(__('Learned: :count', ['count' => $topic->words->count()])); ?></span>
                        </div>

                        <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 divide-y divide-stone-100">
                            <?php $__currentLoopData = $topic->words; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $word): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-start gap-4 px-4 sm:px-5 py-3">
                                    <div class="w-40 sm:w-52 shrink-0">
                                        <div class="font-semibold text-stone-900" lang="es"><?php echo e($word->spanish); ?></div>
                                        <div class="text-sm text-stone-500"><?php echo e($word->translation()); ?></div>
                                    </div>

                                    <div class="flex-1 min-w-0 hidden sm:block">
                                        <?php $__currentLoopData = $word->exampleSentences; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $example): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="text-stone-800" lang="es"><?php echo e($example->spanish); ?></div>
                                            <div class="text-sm text-stone-500"><?php echo e($example->translation()); ?></div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>

                                    <form method="POST" action="<?php echo e(route('words.learned.destroy', $word)); ?>" class="shrink-0">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="text-sm text-stone-400 hover:text-brand-600" title="<?php echo e(__('Move back to unlearned')); ?>"><?php echo e(__('Remove')); ?></button>
                                    </form>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </section>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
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
<?php /**PATH /var/www/html/resources/views/vocabulary/index.blade.php ENDPATH**/ ?>