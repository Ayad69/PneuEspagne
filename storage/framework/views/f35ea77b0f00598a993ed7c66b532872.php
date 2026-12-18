<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <section class="sticky top-0 z-30 border-b border-slate-800/70 bg-slate-950/70 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <h1 class="floating-soft text-xl font-black tracking-tight text-white sm:text-2xl"><?php echo e(__('site.brand')); ?></h1>

            <div class="flex items-center gap-3">
                <a
                    href="tel:+33750157108"
                    class="hover-lift rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white"
                >
                    <?php echo e(__('site.actions.call')); ?>

                </a>
                <div class="flex items-center gap-1 rounded-lg border border-slate-700 p-1">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['fr' => 'FR', 'en' => 'EN', 'es' => 'ES']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $locale => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a
                            href="<?php echo e(route('locale.switch', $locale)); ?>"
                            class="rounded-md px-2 py-1 text-xs font-semibold transition <?php echo e(app()->getLocale() === $locale ? 'bg-slate-100 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white'); ?>"
                        >
                            <?php echo e($label); ?>

                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        </nav>
    </section>
</div>
<?php /**PATH /home/bone0227/sites/assistancepneulyon.fr/resources/views/components/⚡header.blade.php ENDPATH**/ ?>