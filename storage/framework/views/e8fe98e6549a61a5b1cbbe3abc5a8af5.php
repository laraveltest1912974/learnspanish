<?php if($paginator->hasPages()): ?>
    <nav role="navigation" aria-label="<?php echo e(__('Pagination')); ?>" class="mt-8 flex flex-col-reverse sm:flex-row items-center justify-between gap-3">
        <p class="text-sm text-stone-500">
            <?php echo e(__('Page :page of :last', ['page' => $paginator->currentPage(), 'last' => $paginator->lastPage()])); ?>

        </p>

        <div class="flex flex-wrap items-center justify-center gap-1">
            <?php if($paginator->onFirstPage()): ?>
                <span class="px-3 py-2 rounded-lg text-sm text-stone-400 cursor-not-allowed" aria-disabled="true">‹ <?php echo e(__('Previous page')); ?></span>
            <?php else: ?>
                <a href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev" class="px-3 py-2 rounded-lg text-sm text-stone-700 bg-surface ring-1 ring-stone-200 hover:text-brand-600">‹ <?php echo e(__('Previous page')); ?></a>
            <?php endif; ?>

            <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(is_string($element)): ?>
                    <span class="px-2 py-2 text-sm text-stone-400"><?php echo e($element); ?></span>
                <?php endif; ?>

                <?php if(is_array($element)): ?>
                    <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($page === $paginator->currentPage()): ?>
                            <span aria-current="page" class="min-w-9 text-center px-3 py-2 rounded-lg text-sm font-semibold text-white bg-brand-600"><?php echo e($page); ?></span>
                        <?php else: ?>
                            <a href="<?php echo e($url); ?>" aria-label="<?php echo e(__('Go to page :page', ['page' => $page])); ?>" class="min-w-9 text-center px-3 py-2 rounded-lg text-sm text-stone-700 bg-surface ring-1 ring-stone-200 hover:text-brand-600"><?php echo e($page); ?></a>
                        <?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($paginator->hasMorePages()): ?>
                <a href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next" class="px-3 py-2 rounded-lg text-sm text-stone-700 bg-surface ring-1 ring-stone-200 hover:text-brand-600"><?php echo e(__('Next page')); ?> ›</a>
            <?php else: ?>
                <span class="px-3 py-2 rounded-lg text-sm text-stone-400 cursor-not-allowed" aria-disabled="true"><?php echo e(__('Next page')); ?> ›</span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
<?php /**PATH /var/www/html/resources/views/pagination/topics.blade.php ENDPATH**/ ?>