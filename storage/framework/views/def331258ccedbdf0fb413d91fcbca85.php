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
            <h2 class="text-2xl font-bold text-white sm:text-3xl"><?php echo e(__('site.reviews.title')); ?></h2>
            <p class="mt-3 max-w-3xl text-slate-300">
                <?php echo e(__('site.reviews.description')); ?>

            </p>

            <div class="mt-8 grid gap-4 md:grid-cols-3">
                <article class="glass-card hover-lift rounded-xl p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-amber-300"><?php echo e(__('site.reviews.source')); ?></p>
                    <p class="mt-3 text-sm text-slate-300"><?php echo e(__('site.reviews.items.1.text')); ?></p>
                    <p class="mt-4 text-sm font-semibold text-white">- <?php echo e(__('site.reviews.items.1.author')); ?></p>
                    <p class="text-xs text-slate-400"><?php echo e(__('site.reviews.items.1.time')); ?></p>
                </article>

                <article class="glass-card hover-lift rounded-xl p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-amber-300"><?php echo e(__('site.reviews.source')); ?></p>
                    <p class="mt-3 text-sm text-slate-300"><?php echo e(__('site.reviews.items.2.text')); ?></p>
                    <p class="mt-4 text-sm font-semibold text-white">- <?php echo e(__('site.reviews.items.2.author')); ?></p>
                    <p class="text-xs text-slate-400"><?php echo e(__('site.reviews.items.2.time')); ?></p>
                </article>

                <article class="glass-card hover-lift rounded-xl p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-amber-300"><?php echo e(__('site.reviews.source')); ?></p>
                    <p class="mt-3 text-sm text-slate-300"><?php echo e(__('site.reviews.items.3.text')); ?></p>
                    <p class="mt-4 text-sm font-semibold text-white">- <?php echo e(__('site.reviews.items.3.author')); ?></p>
                    <p class="text-xs text-slate-400"><?php echo e(__('site.reviews.items.3.time')); ?></p>
                </article>
            </div>

            <div class="glass-card mt-8 rounded-xl border-blue-500/30 bg-blue-600/10 p-5">
                <p class="text-sm text-slate-200"><?php echo e(__('site.reviews.cta_text')); ?></p>
                <a href="tel:+33750157108" class="mt-3 inline-flex text-sm font-semibold text-blue-300 transition hover:translate-x-0.5 hover:text-blue-200">
                    07 50 15 71 08 - <?php echo e(__('site.actions.call_now')); ?>

                </a>
            </div>
        </div>
    </section>
</div>
<?php /**PATH /home/bone0227/sites/assistancepneulyon.fr/resources/views/components/⚡avis.blade.php ENDPATH**/ ?>