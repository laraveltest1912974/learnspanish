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

<a href="<?php echo e(route('topics.show', $topic)); ?>" class="group flex items-center gap-4 px-4 sm:px-5 py-3 hover:bg-stone-50 transition">
    <img src="<?php echo e(asset($topic->thumbnail)); ?>" alt="" class="w-20 sm:w-24 aspect-[16/10] object-cover rounded-lg shrink-0" loading="lazy">

    <div class="flex-1 min-w-0">
        <div class="font-semibold text-stone-900 truncate" lang="es"><?php echo e($topic->name_es); ?></div>
        <div class="text-sm text-stone-500 truncate"><?php echo e($topic->localizedName()); ?></div>
    </div>

    <div class="w-28 sm:w-52 shrink-0">
        <div class="h-1.5 rounded-full bg-stone-200 overflow-hidden" role="progressbar"
            aria-valuenow="<?php echo e($topic->progressPercent()); ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full bg-green-600" style="width: <?php echo e($topic->progressPercent()); ?>%"></div>
        </div>
        <div class="mt-1 flex justify-between text-xs text-stone-500">
            <span><?php echo e($topic->learned_words_count); ?> / <?php echo e($topic->words_count); ?></span>
            <span><?php echo e($topic->progressPercent()); ?>%</span>
        </div>
    </div>
</a>
<?php /**PATH /var/www/html/resources/views/components/topic-row.blade.php ENDPATH**/ ?>