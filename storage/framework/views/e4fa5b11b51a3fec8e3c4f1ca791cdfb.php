<?php
use Livewire\Component;
?>

<?php
    $translations = $this->getTranslations()[$locale];
    $images = [
        '/images/gallery-1.png',
        '/images/gallery-2.png',
        'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=600&q=80',
        'https://images.unsplash.com/photo-1530046339160-ce3e530c7d2f?w=900&q=80',
        'https://images.unsplash.com/photo-1567095761054-7a02e69e5c43?w=600&q=80',
    ];
    $flags = [
        'fr' => 'https://flagcdn.com/w80/fr.png',
        'en' => 'https://flagcdn.com/w80/gb.png',
        'es' => 'https://flagcdn.com/w80/es.png',
        'nl' => 'https://flagcdn.com/w80/nl.png',
        'uk' => 'https://flagcdn.com/w80/ua.png',
    ];
    $languageLabels = [
        'fr' => 'Français',
        'es' => 'Español',
        'en' => 'English',
        'nl' => 'Nederlands',
        'uk' => 'Українська',
    ];
?>



<div class="bg-gray-950 text-white">
    <nav class="fixed top-0 left-0 right-0 z-50 border-b border-gray-800 bg-gray-950/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-500 text-lg font-black">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <span class="text-reveal text-xl font-black tracking-tight"><?php echo e($translations['brand']); ?></span>
            </div>

            <div class="hidden items-center gap-6 text-sm font-semibold text-gray-300 md:flex">
                <button type="button" wire:click="$js.scrollToSection('services')" class="transition hover:text-orange-400"><?php echo e($translations['nav']['services']); ?></button>
                <button type="button" wire:click="$js.scrollToSection('gallery')" class="transition hover:text-orange-400"><?php echo e($translations['nav']['gallery']); ?></button>
                <button type="button" wire:click="$js.scrollToSection('faq')" class="transition hover:text-orange-400"><?php echo e($translations['nav']['faq']); ?></button>
                <button type="button" wire:click="$js.scrollToSection('contact')" class="transition hover:text-orange-400"><?php echo e($translations['nav']['contact']); ?></button>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative" x-data="{ open: false }">
                    <button
                        type="button"
                        x-on:click="open = !open"
                        class="flex items-center gap-2 rounded-full border border-gray-700 bg-gray-900 px-3 py-1.5 text-xs font-bold text-gray-200 transition hover:border-orange-500"
                    >
                        <img src="<?php echo e($flags[$locale]); ?>" alt="Langue active" class="h-4 w-6 rounded-sm object-cover">
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>

                    <div
                        x-show="open"
                        x-on:click.outside="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-36 rounded-xl border border-gray-700 bg-gray-900 p-1 shadow-2xl"
                    >
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['fr', 'es', 'en', 'nl', 'uk']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <button
                                type="button"
                                wire:click="setLocale('<?php echo e($code); ?>')"
                                x-on:click="open = false"
                                class="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-left text-xs font-semibold text-gray-200 transition hover:bg-gray-800"
                            >
                                <img src="<?php echo e($flags[$code]); ?>" alt="Drapeau <?php echo e($code); ?>" class="h-4 w-6 rounded-sm object-cover">
                                <span><?php echo e($languageLabels[$code]); ?></span>
                            </button>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>
                <a href="https://wa.me/34649859339" target="_blank" rel="noopener noreferrer" class="hidden rounded-full bg-orange-500 px-4 py-2 text-sm font-bold text-white transition hover:bg-orange-400 sm:flex">
                    <i class="fa-solid fa-phone-volume mr-2"></i><?php echo e($translations['nav']['call']); ?>

                </a>
            </div>
        </div>
    </nav>

    <section class="relative flex min-h-screen items-center overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 pt-20">
        <div class="pointer-events-none absolute -right-20 top-1/2 select-none text-[500px] leading-none opacity-5 animate-spin [animation-duration:8s]">
            <i class="fa-solid fa-gear"></i>
        </div>
        <div class="pointer-events-none absolute -left-32 bottom-10 select-none text-[300px] leading-none opacity-5 animate-spin [animation-duration:8s]" style="animation-direction: reverse;">
            <i class="fa-solid fa-gear"></i>
        </div>

        <div class="mx-auto grid max-w-7xl gap-12 px-4 py-20 md:grid-cols-2 md:items-center">
            <div>
                <div class="text-reveal mb-6 inline-flex items-center gap-2 rounded-full border border-orange-500/40 bg-orange-500/20 px-4 py-2 text-sm font-semibold text-orange-400">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?php echo e($translations['hero']['badge']); ?>

                </div>

                <h1 class="text-reveal mb-6 text-5xl font-black leading-tight md:text-6xl">
                    <?php echo e($translations['hero']['title_1']); ?><br>
                    <span class="text-orange-500"><?php echo e($translations['hero']['title_2']); ?></span>
                </h1>

                <p class="text-reveal mb-8 text-lg leading-relaxed text-gray-400"><?php echo e($translations['hero']['description']); ?></p>

                <div class="flex flex-col gap-4 sm:flex-row">
                    <a href="https://wa.me/34649859339" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center rounded-2xl bg-orange-500 px-8 py-4 text-xl font-black text-white transition hover:bg-orange-400">
                        <i class="fa-solid fa-phone-volume mr-2"></i>+34 649 85 93 39
                    </a>
                    <button
                        type="button"
                        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'share-location-hero-'.e($locale).''; ?>wire:key="share-location-hero-<?php echo e($locale); ?>"
                        x-on:click="window.shareMyLocation($event.currentTarget, <?php echo e(\Illuminate\Support\Js::from($translations['location'])); ?>)"
                        class="flex items-center justify-center rounded-2xl border-2 border-green-500 bg-green-500/10 px-8 py-4 font-bold text-green-400 transition hover:bg-green-500/20 disabled:cursor-wait disabled:opacity-70"
                    >
                        <i class="fa-solid fa-location-crosshairs mr-2"></i><?php echo e($translations['location']['share']); ?>

                    </button>
                    <button
                        type="button"
                        wire:click="$js.scrollToSection('services')"
                        class="flex items-center justify-center rounded-2xl border-2 border-gray-600 px-8 py-4 font-bold text-gray-300 transition hover:border-orange-500 hover:text-orange-400"
                    >
                        <?php echo e($translations['hero']['cta']); ?> →
                    </button>
                </div>

                <div class="mt-10 flex flex-wrap gap-6 text-sm text-gray-400">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $translations['hero']['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="text-reveal flex items-center gap-2">
                            <span class="text-lg text-green-400"><i class="fa-solid fa-circle-check"></i></span>
                            <span><?php echo e($feature); ?></span>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>

            <div class="relative">
                <div class="overflow-hidden rounded-3xl border border-gray-700 shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=700&q=80" alt="Intervention pneu" class="h-80 w-full object-cover">
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="bg-gray-900 py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black"><?php echo e($translations['services']['title']); ?></h2>
                <p class="text-reveal mx-auto mt-4 max-w-xl text-gray-400"><?php echo e($translations['services']['description']); ?></p>
            </div>

            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $translations['services']['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 transition hover:-translate-y-1 hover:shadow-2xl">
                        <div class="mb-4 text-5xl"><i class="<?php echo e($service['icon']); ?>"></i></div>
                        <h3 class="text-reveal mb-2 text-xl font-bold"><?php echo e($service['title']); ?></h3>
                        <p class="text-reveal text-sm leading-relaxed text-gray-400"><?php echo e($service['description']); ?></p>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    <section id="gallery" class="bg-gray-950 py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black"><?php echo e($translations['gallery']['title']); ?></h2>
            </div>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $translations['gallery']['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <article class="<?php echo \Illuminate\Support\Arr::toCssClasses(['group relative overflow-hidden rounded-2xl', $index === 3 ? 'h-56 md:col-span-2' : 'h-56']); ?>">
                        <img src="<?php echo e($images[$index]); ?>" alt="<?php echo e($label); ?>" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 flex items-end bg-black/45 p-4">
                            <p class="text-reveal text-sm font-semibold text-white"><?php echo e($label); ?></p>
                        </div>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    <section id="faq" class="bg-gray-900 py-24">
        <div class="mx-auto max-w-3xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black"><?php echo e($translations['faq']['title']); ?></h2>
            </div>

            <div class="space-y-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $translations['faq']['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <article class="overflow-hidden rounded-2xl border border-gray-700 bg-gray-800">
                        <button
                            type="button"
                            wire:click="toggleFaq(<?php echo e($index); ?>)"
                            class="flex w-full items-center justify-between px-6 py-5 text-left font-bold text-white transition hover:text-orange-400"
                        >
                            <span class="text-reveal"><?php echo e($item['q']); ?></span>
                            <span class="text-xl text-orange-500"><?php echo e($openFaq === $index ? '-' : '+'); ?></span>
                        </button>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($openFaq === $index): ?>
                            <div class="px-6 pb-5">
                                <p class="text-reveal text-sm leading-relaxed text-gray-400"><?php echo e($item['a']); ?></p>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </section>

    <section id="contact" class="bg-gray-950 py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black"><?php echo e($translations['contact']['title']); ?></h2>
            </div>
            <div class="grid gap-8 md:grid-cols-3">
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-solid fa-phone"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold"><?php echo e($translations['contact']['phone']); ?></h3>
                    <a href="https://wa.me/34649859339" target="_blank" rel="noopener noreferrer" class="text-xl font-black text-orange-400">+34 649 85 93 39</a>
                </article>
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-solid fa-location-dot"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold"><?php echo e($translations['contact']['zone']); ?></h3>
                    <p class="text-reveal font-semibold text-gray-300"><?php echo e($translations['contact']['zone_value']); ?></p>
                    <button
                        type="button"
                        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'share-location-contact-'.e($locale).''; ?>wire:key="share-location-contact-<?php echo e($locale); ?>"
                        x-on:click="window.shareMyLocation($event.currentTarget, <?php echo e(\Illuminate\Support\Js::from($translations['location'])); ?>)"
                        class="mt-4 inline-flex items-center justify-center rounded-xl border border-green-500 bg-green-500/10 px-5 py-2.5 text-sm font-bold text-green-400 transition hover:bg-green-500/20 disabled:cursor-wait disabled:opacity-70"
                    >
                        <i class="fa-solid fa-location-crosshairs mr-2"></i><?php echo e($translations['location']['share']); ?>

                    </button>
                </article>
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-regular fa-clock"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold"><?php echo e($translations['contact']['arrival']); ?></h3>
                    <p class="text-2xl font-black text-orange-400">~ 30 min</p>
                </article>
            </div>
        </div>
    </section>

    <footer class="border-t border-gray-800 bg-gray-950 py-10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-sm text-gray-500 md:flex-row">
            <p class="text-reveal">© 2026 <?php echo e($translations['brand']); ?> - Tire roadside service</p>
            <a href="https://wa.me/34649859339" target="_blank" rel="noopener noreferrer" class="font-bold text-orange-400"><i class="fa-solid fa-phone mr-2"></i>+34 649 85 93 39</a>
            <a href="https://ayado.shop" target="_blank" rel="noopener noreferrer" class="text-gray-400 transition hover:text-orange-400">
                Fait par l'agence Ayado
            </a>
        </div>
    </footer>

    <a href="https://wa.me/34649859339" target="_blank" rel="noopener noreferrer" class="fixed bottom-6 right-6 z-50 flex h-16 w-16 items-center justify-center rounded-full bg-orange-500 text-3xl text-white shadow-2xl sm:hidden">
        <i class="fa-solid fa-phone"></i>
    </a>
</div>

    <?php
        $__scriptKey = '425017580-0';
        ob_start();
    ?>
<script>
    let textRevealObserver = null;

    const initTextReveal = () => {
        const textNodes = document.querySelectorAll('.text-reveal');

        if (textRevealObserver) {
            textRevealObserver.disconnect();
        }

        textRevealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                }
            });
        }, { threshold: 0.2 });

        textNodes.forEach((node, index) => {
            node.style.transitionDelay = `${Math.min(index * 40, 400)}ms`;
            node.classList.remove('is-visible');
            textRevealObserver.observe(node);

            const rect = node.getBoundingClientRect();
            const isInView = rect.top < window.innerHeight * 0.9 && rect.bottom > 0;
            if (isInView) {
                requestAnimationFrame(() => node.classList.add('is-visible'));
            }
        });
    };

    $js.scrollToSection = (sectionId) => {
        const target = document.getElementById(sectionId);

        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    window.shareMyLocation = (buttonEl, i18n) => {
        if (buttonEl.disabled) {
            return;
        }

        const originalHtml = buttonEl.innerHTML;

        const resetButton = () => {
            buttonEl.disabled = false;
            buttonEl.innerHTML = originalHtml;
        };

        if (! navigator.geolocation) {
            alert(i18n.unavailable);
            return;
        }

        buttonEl.disabled = true;
        buttonEl.innerHTML = `<i class="fa-solid fa-spinner fa-spin mr-2"></i>${i18n.loading}`;

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const { latitude, longitude } = position.coords;
                const mapsUrl = `https://maps.google.com/?q=${latitude},${longitude}`;
                const message = i18n.whatsapp_message.replace('{url}', mapsUrl);

                window.location.href = `https://wa.me/34649859339?text=${encodeURIComponent(message)}`;
            },
            (error) => {
                alert(error.code === 1 ? i18n.denied : i18n.unavailable);
                resetButton();
            },
            { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 },
        );
    };

    const runInitialReveal = () => {
        if (window.location.pathname === '/') {
            initTextReveal();
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', runInitialReveal, { once: true });
    } else {
        runInitialReveal();
    }

    window.addEventListener('load', runInitialReveal, { once: true });

    document.addEventListener('livewire:navigated', initTextReveal);
    document.addEventListener('livewire:initialized', () => {
        Livewire.hook('morphed', () => {
            initTextReveal();
        });
    });
</script>
    <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?><?php /**PATH /home/bone0227/sites/sosneumaticostadelsol.com/storage/framework/views/livewire/views/4928b54f.blade.php ENDPATH**/ ?>