<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['topics', 'layout', 'heading' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['topics', 'layout', 'heading' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div>
    <div class="flex items-center justify-between gap-3 mb-4">
        <?php if($heading): ?>
            <h2 class="text-base font-semibold text-stone-900"><?php echo e($heading); ?></h2>
        <?php else: ?>
            <span></span>
        <?php endif; ?>

        <?php if (isset($component)) { $__componentOriginal4db98707cceb11223f94ca85e0e607ad = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4db98707cceb11223f94ca85e0e607ad = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topic-layout-toggle','data' => ['layout' => $layout]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topic-layout-toggle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['layout' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($layout)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4db98707cceb11223f94ca85e0e607ad)): ?>
<?php $attributes = $__attributesOriginal4db98707cceb11223f94ca85e0e607ad; ?>
<?php unset($__attributesOriginal4db98707cceb11223f94ca85e0e607ad); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4db98707cceb11223f94ca85e0e607ad)): ?>
<?php $component = $__componentOriginal4db98707cceb11223f94ca85e0e607ad; ?>
<?php unset($__componentOriginal4db98707cceb11223f94ca85e0e607ad); ?>
<?php endif; ?>
    </div>

    <?php if($layout === \App\Support\TopicLayout::LIST): ?>
        <div class="bg-surface rounded-2xl ring-1 ring-stone-200/70 divide-y divide-stone-100">
            <?php $__currentLoopData = $topics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if (isset($component)) { $__componentOriginala381f789aa6594204a4995fd9c2a8d23 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala381f789aa6594204a4995fd9c2a8d23 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.topic-row','data' => ['topic' => $topic]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('topic-row'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['topic' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($topic)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala381f789aa6594204a4995fd9c2a8d23)): ?>
<?php $attributes = $__attributesOriginala381f789aa6594204a4995fd9c2a8d23; ?>
<?php unset($__attributesOriginala381f789aa6594204a4995fd9c2a8d23); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala381f789aa6594204a4995fd9c2a8d23)): ?>
<?php $component = $__componentOriginala381f789aa6594204a4995fd9c2a8d23; ?>
<?php unset($__componentOriginala381f789aa6594204a4995fd9c2a8d23); ?>
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            <?php $__currentLoopData = $topics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topic): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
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
    <?php endif; ?>

    <?php echo e($topics->onEachSide(1)->links('pagination.topics')); ?>

</div>
<?php /**PATH /var/www/html/resources/views/components/topic-browser.blade.php ENDPATH**/ ?>