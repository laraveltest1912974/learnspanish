<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['query' => '']));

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

foreach (array_filter((['query' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<form method="GET" action="<?php echo e(route('topics.index')); ?>" role="search" <?php echo e($attributes->merge(['class' => 'flex gap-2 max-w-2xl'])); ?>>
    <label for="topic-search" class="sr-only"><?php echo e(__('Search topics and words')); ?></label>
    <input id="topic-search" type="search" name="q" value="<?php echo e($query); ?>" maxlength="50" autocomplete="off"
        placeholder="<?php echo e(__('Search topics and words…')); ?>"
        class="flex-1 min-w-0 rounded-xl border-stone-300 bg-surface text-stone-900 placeholder:text-stone-400 focus:border-brand-500 focus:ring-brand-500">
    <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 text-sm font-semibold text-white hover:bg-brand-700">
        <?php echo e(__('Search')); ?>

    </button>
    <?php if(filled($query)): ?>
        <a href="<?php echo e(route('topics.index')); ?>" class="px-3 py-2.5 text-sm text-stone-500 hover:text-brand-600 self-center whitespace-nowrap"><?php echo e(__('Clear search')); ?></a>
    <?php endif; ?>
</form>
<?php /**PATH /var/www/html/resources/views/components/topic-search.blade.php ENDPATH**/ ?>