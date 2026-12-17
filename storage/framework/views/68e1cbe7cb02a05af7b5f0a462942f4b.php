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
        <h1 class="text-lg font-semibold text-stone-900"><?php echo e(__('Home')); ?></h1>
     <?php $__env->endSlot(); ?>

    <div class="max-w-7xl mx-auto">
        <?php if($continueTopic): ?>
            <div class="rounded-3xl bg-gradient-to-br from-brand-700 to-orange-600 text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center gap-6 mb-8">
                <img src="<?php echo e(asset($continueTopic->thumbnail)); ?>" alt="" class="w-32 sm:w-40 aspect-[16/10] object-cover rounded-2xl ring-2 ring-white/30">

                <div class="flex-1 min-w-0">
                    <div class="text-sm text-white/80"><?php echo e(__('Hello, :name!', ['name' => Auth::user()->name])); ?></div>
                    <h2 class="text-2xl font-bold mt-1">
                        <?php echo e(__('Continue:')); ?> <span lang="es"><?php echo e($continueTopic->name_es); ?></span> (<?php echo e($continueTopic->localizedName()); ?>)
                    </h2>
                    <p class="text-sm text-white/90 mt-1">
                        <?php echo e(__('Learned :learned of :total words', ['learned' => $continueTopic->learned_words_count, 'total' => $continueTopic->words_count])); ?>

                    </p>
                </div>

                <a href="<?php echo e(route('topics.show', $continueTopic)); ?>"
                    class="shrink-0 inline-flex items-center justify-center bg-white text-brand-700 font-bold px-5 py-3 rounded-xl hover:bg-brand-50 transition">
                    <?php echo e(__('Continue learning')); ?> →
                </a>
            </div>
        <?php else: ?>
            <div class="rounded-3xl bg-gradient-to-br from-green-700 to-emerald-500 text-white p-6 sm:p-8 mb-8">
                <h2 class="text-2xl font-bold"><?php echo e(__('Well done, :name!', ['name' => Auth::user()->name])); ?></h2>
                <p class="text-sm text-white/90 mt-1"><?php echo e(__('You have learned every word in every topic.')); ?></p>
            </div>
        <?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal68c3ef88bd236c3ae067a5caa2053f6e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal68c3ef88bd236c3ae067a5caa2053f6e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topic-search','data' => ['class' => 'mb-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topic-search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mb-8']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal68c3ef88bd236c3ae067a5caa2053f6e)): ?>
<?php $attributes = $__attributesOriginal68c3ef88bd236c3ae067a5caa2053f6e; ?>
<?php unset($__attributesOriginal68c3ef88bd236c3ae067a5caa2053f6e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal68c3ef88bd236c3ae067a5caa2053f6e)): ?>
<?php $component = $__componentOriginal68c3ef88bd236c3ae067a5caa2053f6e; ?>
<?php unset($__componentOriginal68c3ef88bd236c3ae067a5caa2053f6e); ?>
<?php endif; ?>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 px-5 py-4">
                <div class="text-2xl font-bold text-stone-900"><?php echo e($summary['learned_words']); ?> / <?php echo e($summary['total_words']); ?></div>
                <div class="text-sm text-stone-500"><?php echo e(__('words learned')); ?></div>
            </div>
            <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 px-5 py-4">
                <div class="text-2xl font-bold text-stone-900"><?php echo e($summary['read_stories']); ?> / <?php echo e($summary['total_stories']); ?></div>
                <div class="text-sm text-stone-500"><?php echo e(__('stories read')); ?></div>
            </div>
            <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 px-5 py-4">
                <div class="text-2xl font-bold text-stone-900"><?php echo e($summary['percent']); ?>%</div>
                <div class="text-sm text-stone-500"><?php echo e(__('overall progress')); ?></div>
            </div>
        </div>

        <?php if (isset($component)) { $__componentOriginal8e9c9e9f9bdc53846aa829d6310d1ca7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8e9c9e9f9bdc53846aa829d6310d1ca7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topic-browser','data' => ['topics' => $topics,'layout' => $layout,'heading' => __('All topics')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topic-browser'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['topics' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($topics),'layout' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($layout),'heading' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('All topics'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8e9c9e9f9bdc53846aa829d6310d1ca7)): ?>
<?php $attributes = $__attributesOriginal8e9c9e9f9bdc53846aa829d6310d1ca7; ?>
<?php unset($__attributesOriginal8e9c9e9f9bdc53846aa829d6310d1ca7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8e9c9e9f9bdc53846aa829d6310d1ca7)): ?>
<?php $component = $__componentOriginal8e9c9e9f9bdc53846aa829d6310d1ca7; ?>
<?php unset($__componentOriginal8e9c9e9f9bdc53846aa829d6310d1ca7); ?>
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
<?php /**PATH /var/www/html/resources/views/dashboard.blade.php ENDPATH**/ ?>