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
            <h1 class="floating-soft text-xl font-black tracking-tight text-white sm:text-2xl">{{ __('site.brand') }}</h1>

            <div class="flex items-center gap-3">
                <a
                    href="tel:+34 649 85 93 39"
                    class="hover-lift rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white"
                >
                    {{ __('site.actions.call') }}
                </a>
                <div class="flex items-center gap-1 rounded-lg border border-slate-700 p-1">
                    @foreach (['fr' => 'FR', 'en' => 'EN', 'es' => 'ES'] as $locale => $label)
                        <a
                            href="{{ route('locale.switch', $locale) }}"
                            class="rounded-md px-2 py-1 text-xs font-semibold transition {{ app()->getLocale() === $locale ? 'bg-slate-100 text-slate-900' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        </nav>
    </section>
</div>
