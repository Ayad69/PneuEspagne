<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="glass-card rounded-2xl p-6 sm:p-8">
            <h2 class="text-2xl font-bold text-white sm:text-3xl"><?php echo e(__('site.faq.title')); ?></h2>
            <p class="mt-3 max-w-3xl text-slate-300"><?php echo e(__('site.faq.description')); ?></p>

            <div class="mt-8 space-y-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [1, 2, 3, 4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <details class="glass-card group rounded-xl p-4 open:border-blue-500/40 open:bg-blue-600/10">
                        <summary class="cursor-pointer list-none pr-8 text-sm font-semibold text-white marker:content-none">
                            <span><?php echo e(__("site.faq.items.$item.question")); ?></span>
                            <span class="ml-2 inline-block text-blue-300 transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300">
                            <?php echo e(__("site.faq.items.$item.answer")); ?>

                        </p>
                    </details>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>
</div>
<?php /**PATH /home/bone0227/sites/assistancepneulyon.fr/resources/views/components/⚡faq.blade.php ENDPATH**/ ?>