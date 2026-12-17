<?php if (isset($component)) { $__componentOriginal69dc84650370d1d4dc1b42d016d7226b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b = $attributes; } ?>
<?php $component = App\View\Components\GuestLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('guest-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\GuestLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="text-sm text-stone-700 space-y-4">
        <h1 class="text-xl font-bold text-stone-900"><?php echo e(__('Privacy Policy')); ?></h1>

        <p><?php echo e(__(':app is a personal, non-commercial app for learning Spanish vocabulary.', ['app' => config('app.name')])); ?></p>

        <div>
            <h2 class="font-semibold text-stone-900"><?php echo e(__('What we store')); ?></h2>
            <p class="mt-1"><?php echo e(__('Your name and email address, and your progress: which words you marked as learned and which stories you have read. If you sign in with Google or Facebook, we also receive your name, email address and the account ID from that provider.')); ?></p>
        </div>

        <div>
            <h2 class="font-semibold text-stone-900"><?php echo e(__('How we use it')); ?></h2>
            <p class="mt-1"><?php echo e(__('Only to sign you in and to show your progress. We do not sell your data, use it for advertising or share it with third parties.')); ?></p>
        </div>

        <div>
            <h2 class="font-semibold text-stone-900"><?php echo e(__('Who processes the data')); ?></h2>
            <p class="mt-1"><?php echo e(__('Google and Facebook only receive a request when you choose to sign in with them. Our hosting and database providers store the data on our behalf.')); ?></p>
        </div>

        <div>
            <h2 class="font-semibold text-stone-900"><?php echo e(__('Cookies')); ?></h2>
            <p class="mt-1"><?php echo e(__('We only use the cookies needed for signing in and security (session and CSRF protection).')); ?></p>
        </div>

        <div>
            <h2 class="font-semibold text-stone-900"><?php echo e(__('Deleting your data')); ?></h2>
            <p class="mt-1"><?php echo e(__('You can delete your account at any time from Profile → Delete Account. This permanently removes your account, your progress and any linked Google or Facebook sign-in.')); ?></p>
        </div>

        <p><a href="<?php echo e(route('login')); ?>" class="underline text-brand-ink hover:text-brand-ink-hover">← <?php echo e(__('Back to sign in')); ?></a></p>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $attributes = $__attributesOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__attributesOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b)): ?>
<?php $component = $__componentOriginal69dc84650370d1d4dc1b42d016d7226b; ?>
<?php unset($__componentOriginal69dc84650370d1d4dc1b42d016d7226b); ?>
<?php endif; ?>
<?php /**PATH /var/www/html/resources/views/privacy.blade.php ENDPATH**/ ?>