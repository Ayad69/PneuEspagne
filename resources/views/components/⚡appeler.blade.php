<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div>
    <section class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <div class="glass-card hover-lift rounded-2xl border-blue-500/30 bg-blue-600/10 p-6 sm:p-8">
            <p class="text-lg font-medium text-slate-100">
                {{ __('site.callout.description') }}
            </p>

            <a
                href="tel:+34 649 85 93 39"
                class="hover-lift mt-5 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-500"
            >
                {{ __('site.actions.call_now') }}
            </a>

        </div>
    </section>
</div>
