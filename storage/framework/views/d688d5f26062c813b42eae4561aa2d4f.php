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
        <h1 class="text-lg font-semibold text-stone-900"><?php echo e(__('Topics')); ?></h1>
     <?php $__env->endSlot(); ?>

    <div class="max-w-7xl mx-auto">
        <?php if (isset($component)) { $__componentOriginal68c3ef88bd236c3ae067a5caa2053f6e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal68c3ef88bd236c3ae067a5caa2053f6e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topic-search','data' => ['query' => $query,'class' => 'mb-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topic-search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['query' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($query),'class' => 'mb-6']); ?>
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

        <?php if(! $isSearching): ?>
            <p class="text-sm text-stone-500 mb-6"><?php echo e(__('Pick a topic from everyday life and learn its words through the list, flashcards, quiz and story.')); ?></p>

            <?php if (isset($component)) { $__componentOriginal8e9c9e9f9bdc53846aa829d6310d1ca7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8e9c9e9f9bdc53846aa829d6310d1ca7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topic-browser','data' => ['topics' => $topics,'layout' => $layout]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topic-browser'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['topics' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($topics),'layout' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($layout)]); ?>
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
        <?php elseif($isTooShort): ?>
            <p class="text-sm text-stone-500"><?php echo e(__('Type at least :count characters.', ['count' => \App\Support\TopicSearch::MIN_LENGTH])); ?></p>
        <?php elseif($results['topics']->isEmpty() && $results['words']->isEmpty()): ?>
            <div class="bg-surface rounded-3xl ring-1 ring-stone-200/70 px-6 py-14 text-center">
                <div class="text-xl font-semibold text-stone-900"><?php echo e(__('Nothing found')); ?></div>
                <p class="text-sm text-stone-500 mt-1"><?php echo e(__('No topics or words match “:query”. Try a Spanish word or its translation.', ['query' => $query])); ?></p>
            </div>
        <?php else: ?>
            <?php if($results['topics']->isNotEmpty()): ?>
                <section class="mb-10">
                    <h2 class="text-base font-semibold text-stone-900 mb-3"><?php echo e(__('Topics')); ?> · <?php echo e($results['topics']->count()); ?></h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                        <?php $__currentLoopData = $results['topics']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if (isset($component)) { $__componentOriginalde9c3eddab3372598fa13bb0fc57d769 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalde9c3eddab3372598fa13bb0fc57d769 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topic-card','data' => ['topic' => $topic]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topic-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['topic' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($topic)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalde9c3eddab3372598fa13bb0fc57d769)): ?>
<?php $attributes = $__attributesOriginalde9c3eddab3372598fa13bb0fc57d769; ?>
<?php unset($__attributesOriginalde9c3eddab3372598fa13bb0fc57d769); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalde9c3eddab3372598fa13bb0fc57d769)): ?>
<?php $component = $__componentOriginalde9c3eddab3372598fa13bb0fc57d769; ?>
<?php unset($__componentOriginalde9c3eddab3372598fa13bb0fc57d769); ?>
<?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
            <?php endif; ?>

            <?php if($results['words']->isNotEmpty()): ?>
                <section>
                    <h2 class="text-base font-semibold text-stone-900 mb-3"><?php echo e(__('Words')); ?> · <?php echo e($results['totalWords']); ?></h2>

                    <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 divide-y divide-stone-100">
                        <?php $__currentLoopData = $results['words']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('topics.show', $match['topic'])); ?>" class="flex items-center gap-4 px-4 sm:px-5 py-3 hover:bg-stone-50 transition">
                                <div class="w-40 sm:w-56 shrink-0">
                                    <div class="font-semibold text-stone-900" lang="es"><?php echo e($match['word']->spanish); ?></div>
                                    <div class="text-sm text-stone-500"><?php echo e(\App\Support\Localized::pick($match['word']->serbian, $match['word']->english)); ?></div>
                                </div>
                                <div class="flex-1 min-w-0 text-sm text-stone-500 text-right sm:text-left">
                                    <span lang="es"><?php echo e($match['topic']->name_es); ?></span> · <?php echo e($match['topic']->localizedName()); ?>

                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php if($results['totalWords'] > $results['words']->count()): ?>
                        <p class="text-sm text-stone-500 mt-3"><?php echo e(__('Showing the first :shown of :total words. Narrow your search to see the rest.', ['shown' => $results['words']->count(), 'total' => $results['totalWords']])); ?></p>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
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
<?php /**PATH /var/www/html/resources/views/topics/index.blade.php ENDPATH**/ ?>