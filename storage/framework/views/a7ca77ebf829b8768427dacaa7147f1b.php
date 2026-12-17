<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['topic']));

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

foreach (array_filter((['topic']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<a href="<?php echo e(route('topics.show', $topic)); ?>"
    class="group block bg-surface rounded-2xl overflow-hidden shadow-sm ring-1 ring-stone-200/70 hover:shadow-lg hover:-translate-y-1 transition duration-150">
    <img src="<?php echo e(asset($topic->thumbnail)); ?>" alt="<?php echo e($topic->localizedName()); ?>" class="w-full aspect-[16/10] object-cover" loading="lazy">

    <div class="px-4 pt-3 pb-4">
        <div class="text-lg font-semibold text-stone-900" lang="es"><?php echo e($topic->name_es); ?></div>
        <div class="text-sm text-stone-500"><?php echo e($topic->localizedName()); ?></div>

        <div class="mt-3 h-2 rounded-full bg-stone-200 overflow-hidden" role="progressbar"
            aria-valuenow="<?php echo e($topic->progressPercent()); ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full bg-green-600" style="width: <?php echo e($topic->progressPercent()); ?>%"></div>
        </div>
        <div class="mt-1.5 flex justify-between text-xs text-stone-500">
            <span><?php echo e($topic->learned_words_count); ?> / <?php echo e($topic->words_count); ?></span>
            <span><?php echo e($topic->progressPercent()); ?>%</span>
        </div>
    </div>
</a>
<?php /**PATH /var/www/html/resources/views/components/topic-card.blade.php ENDPATH**/ ?>