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
            <h2 class="text-2xl font-bold text-white"><?php echo e(__('site.legal.title')); ?></h2>

            <dl class="mt-6 grid gap-5 sm:grid-cols-3">
                <div class="glass-card hover-lift rounded-xl p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400"><?php echo e(__('site.legal.publisher_label')); ?></dt>
                    <dd class="mt-2 text-sm text-slate-200"><?php echo e(__('site.legal.publisher_value')); ?></dd>
                </div>

                <div class="glass-card hover-lift rounded-xl p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400"><?php echo e(__('site.legal.activity_label')); ?></dt>
                    <dd class="mt-2 text-sm text-slate-200"><?php echo e(__('site.legal.activity_value')); ?></dd>
                </div>

                <div class="glass-card hover-lift rounded-xl p-4">
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-400"><?php echo e(__('site.legal.creation_label')); ?></dt>
                    <dd class="mt-2 text-sm text-slate-200"><?php echo e(__('site.legal.creation_value')); ?></dd>
                </div>
            </dl>
        </div>
    </section>
</div>
<?php /**PATH /home/bone0227/sites/assistancepneulyon.fr/resources/views/components/⚡mentions.blade.php ENDPATH**/ ?>