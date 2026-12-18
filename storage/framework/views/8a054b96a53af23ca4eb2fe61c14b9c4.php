<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <section class="mx-auto max-w-6xl px-4 pt-10 sm:px-6 lg:px-8">
        <div class="glass-card hover-lift overflow-hidden rounded-2xl border-blue-500/30 bg-gradient-to-br from-slate-900 via-slate-900 to-blue-950 p-6 shadow-2xl shadow-blue-900/20 sm:p-8">
            <span class="inline-flex items-center rounded-full border border-emerald-400/40 bg-emerald-400/10 px-3 py-1 text-xs font-semibold text-emerald-300">
                <?php echo e(__('site.hero.badge')); ?>

            </span>

            <h2 class="mt-4 text-3xl font-black tracking-tight text-white sm:text-4xl">
                <?php echo e(__('site.hero.title')); ?>

            </h2>
            <p class="mt-4 max-w-3xl text-slate-300">
                <?php echo e(__('site.hero.description')); ?>

            </p>

            <div class="mt-6 grid gap-3 text-sm text-slate-200 sm:grid-cols-3">
                <p class="glass-card floating-soft rounded-lg px-4 py-3 [animation-delay:200ms]"><?php echo e(__('site.hero.features.availability')); ?></p>
                <p class="glass-card floating-soft rounded-lg px-4 py-3 [animation-delay:500ms]"><?php echo e(__('site.hero.features.response_time')); ?></p>
                <p class="glass-card floating-soft rounded-lg px-4 py-3 [animation-delay:800ms]"><?php echo e(__('site.hero.features.pricing')); ?></p>
            </div>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a
                    href="tel:+33750157108"
                    class="hover-lift rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-500"
                >
                    07 50 15 71 08 - <?php echo e(__('site.actions.call_now')); ?>

                </a>
            </div>
        </div>
    </section>
</div>
<?php /**PATH /home/bone0227/sites/assistancepneulyon.fr/resources/views/components/⚡main.blade.php ENDPATH**/ ?>