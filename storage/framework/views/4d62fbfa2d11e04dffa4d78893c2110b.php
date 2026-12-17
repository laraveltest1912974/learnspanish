<div <?php echo e($attributes->merge(['class' => 'inline-flex items-center rounded-full bg-surface ring-1 ring-stone-200 p-0.5 text-xs font-semibold'])); ?>>
    <?php $__currentLoopData = config('locales.supported'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('locale.switch', $code)); ?>" title="<?php echo e($label); ?>"
            class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                'px-2.5 py-1 rounded-full uppercase transition-colors',
                'bg-brand-600 text-white' => app()->getLocale() === $code,
                'text-stone-500 hover:text-stone-900' => app()->getLocale() !== $code,
            ]); ?>"
            <?php if(app()->getLocale() === $code): ?> aria-current="true" <?php endif; ?>><?php echo e($code); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH /var/www/html/resources/views/components/locale-switcher.blade.php ENDPATH**/ ?>