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
            <h2 class="text-2xl font-bold text-white sm:text-3xl">{{ __('site.faq.title') }}</h2>
            <p class="mt-3 max-w-3xl text-slate-300">{{ __('site.faq.description') }}</p>

            <div class="mt-8 space-y-3">
                @foreach ([1, 2, 3, 4] as $item)
                    <details class="glass-card group rounded-xl p-4 open:border-blue-500/40 open:bg-blue-600/10">
                        <summary class="cursor-pointer list-none pr-8 text-sm font-semibold text-white marker:content-none">
                            <span>{{ __("site.faq.items.$item.question") }}</span>
                            <span class="ml-2 inline-block text-blue-300 transition group-open:rotate-45">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-300">
                            {{ __("site.faq.items.$item.answer") }}
                        </p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
</div>
