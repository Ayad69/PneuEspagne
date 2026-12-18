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
            <h2 class="text-2xl font-bold text-white sm:text-3xl"><?php echo e(__('site.expertise.title')); ?></h2>
            <p class="mt-3 max-w-3xl text-slate-300">
                <?php echo e(__('site.expertise.description')); ?>

            </p>

            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <article class="glass-card hover-lift rounded-xl p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-300"><?php echo e(__('site.expertise.cards.1.tag')); ?></p>
                    <h3 class="mt-2 text-lg font-semibold text-white"><?php echo e(__('site.expertise.cards.1.title')); ?></h3>
                    <p class="mt-2 text-sm text-slate-300"><?php echo e(__('site.expertise.cards.1.description')); ?></p>
                </article>

                <article class="glass-card hover-lift rounded-xl p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-300"><?php echo e(__('site.expertise.cards.2.tag')); ?></p>
                    <h3 class="mt-2 text-lg font-semibold text-white"><?php echo e(__('site.expertise.cards.2.title')); ?></h3>
                    <p class="mt-2 text-sm text-slate-300"><?php echo e(__('site.expertise.cards.2.description')); ?></p>
                </article>

                <article class="glass-card hover-lift rounded-xl p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-300"><?php echo e(__('site.expertise.cards.3.tag')); ?></p>
                    <h3 class="mt-2 text-lg font-semibold text-white"><?php echo e(__('site.expertise.cards.3.title')); ?></h3>
                    <p class="mt-2 text-sm text-slate-300"><?php echo e(__('site.expertise.cards.3.description')); ?></p>
                </article>

                <article class="glass-card hover-lift rounded-xl p-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-300"><?php echo e(__('site.expertise.cards.4.tag')); ?></p>
                    <h3 class="mt-2 text-lg font-semibold text-white"><?php echo e(__('site.expertise.cards.4.title')); ?></h3>
                    <p class="mt-2 text-sm text-slate-300"><?php echo e(__('site.expertise.cards.4.description')); ?></p>
                </article>

                <article class="glass-card hover-lift rounded-xl p-5 sm:col-span-2 lg:col-span-1">
                    <p class="text-xs font-semibold uppercase tracking-wide text-blue-300"><?php echo e(__('site.expertise.cards.5.tag')); ?></p>
                    <h3 class="mt-2 text-lg font-semibold text-white"><?php echo e(__('site.expertise.cards.5.title')); ?></h3>
                    <p class="mt-2 text-sm text-slate-300"><?php echo e(__('site.expertise.cards.5.description')); ?></p>
                </article>
            </div>
        </div>
    </section>
</div>
<?php /**PATH /home/bone0227/sites/assistancepneulyon.fr/resources/views/components/⚡services2.blade.php ENDPATH**/ ?>