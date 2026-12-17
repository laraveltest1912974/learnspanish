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
        <div class="flex items-center gap-2 text-sm">
            <a href="<?php echo e(route('stories.index')); ?>" class="text-stone-500 hover:text-stone-900"><?php echo e(__('Stories')); ?></a>
            <span class="text-stone-400">/</span>
            <h1 class="font-semibold text-stone-900"><?php echo e($story->localizedTitle()); ?></h1>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="max-w-3xl mx-auto">
        <article class="bg-surface rounded-3xl ring-1 ring-stone-200/70 shadow-sm px-6 sm:px-10 py-8 sm:py-10" x-data>
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-3xl font-bold text-stone-900" lang="es"><?php echo e($story->title_es); ?></h2>
                    <p class="text-stone-500 mt-1">
                        <?php echo e($story->localizedTitle()); ?> ·
                        <a href="<?php echo e(route('topics.show', $story->topic)); ?>" class="underline hover:text-stone-800"><?php echo e(__('topic :name', ['name' => $story->topic->localizedName()])); ?></a>
                    </p>
                </div>

                <button type="button" class="shrink-0 px-3 py-2 rounded-xl bg-stone-100 text-sm font-medium text-stone-700 hover:bg-stone-200"
                    @click="window.speakSpanish($refs.storyText.innerText)">
                    <?php echo e(__('Listen')); ?>

                </button>
            </div>

            
            <p class="story-text text-stone-900 mt-8" lang="es" x-ref="storyText"><?php foreach ($tokens as $token) { ?><?php if (isset($token['tooltip'])) { ?><span tabindex="0" data-sr="<?php echo e($token['tooltip']); ?>" class="<?php echo e($token['class']); ?>"><?php echo e($token['t']); ?></span><?php } else { ?><?php echo e($token['t']); ?><?php } ?><?php } ?></p>

            <div class="mt-8 pt-6 border-t border-stone-100 text-sm text-stone-500 space-y-1">
                <p><span class="tok-vocab"><?php echo e(__('Dotted line')); ?></span> — <?php echo e(__('a word from this topic that you have not learned yet.')); ?></p>
                <p><span class="tok-learned"><?php echo e(__('Solid green line')); ?></span> — <?php echo e(__('a word you have already learned.')); ?></p>
                <p><?php echo e(__('The dictionary form is in brackets. On a phone, tap a word for its translation.')); ?></p>
            </div>
        </article>

        <div class="mt-6 flex items-center justify-between gap-4">
            <a href="<?php echo e(route('topics.show', $story->topic)); ?>" class="text-sm font-medium text-stone-600 hover:text-stone-900">← <?php echo e(__('Topic words')); ?></a>

            <?php if($isRead): ?>
                <form method="POST" action="<?php echo e(route('stories.read.destroy', $story)); ?>" class="flex items-center gap-3">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <span class="px-3 py-1.5 rounded-full bg-ok-soft text-ok-ink text-sm font-medium"><?php echo e(__('Read')); ?> ✓</span>
                    <button type="submit" class="text-sm text-stone-500 underline hover:text-stone-800"><?php echo e(__('Undo')); ?></button>
                </form>
            <?php else: ?>
                <form method="POST" action="<?php echo e(route('stories.read.store', $story)); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
                        <?php echo e(__('Mark as read')); ?>

                    </button>
                </form>
            <?php endif; ?>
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
<?php /**PATH /var/www/html/resources/views/stories/show.blade.php ENDPATH**/ ?>