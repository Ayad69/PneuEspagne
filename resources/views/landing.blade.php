@php
    use App\Support\LandingTranslations;

    $allTranslations = LandingTranslations::all();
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
        'ar' => 'https://flagcdn.com/w80/ma.png',
        'nl' => 'https://flagcdn.com/w80/nl.png',
        'uk' => 'https://flagcdn.com/w80/ua.png',
    ];
    $languageLabels = [
        'fr' => 'Français',
        'es' => 'Español',
        'en' => 'English',
        'ar' => 'العربية (المغرب)',
        'nl' => 'Nederlands',
        'uk' => 'Українська',
    ];
@endphp

<style>
    .text-reveal {
        opacity: 0;
        transform: translateY(18px);
        transition: opacity 0.6s ease, transform 0.6s ease;
    }

    .text-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    [x-cloak] {
        display: none !important;
    }
</style>

<div
    class="bg-gray-950 text-white"
    x-data="landingPage(@json($allTranslations), @json($flags), @json($languageLabels), @json($images))"
    x-init="init()"
>
    <div id="location-i18n" class="hidden"></div>

    <nav class="fixed top-0 left-0 right-0 z-50 border-b border-gray-800 bg-gray-950/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-500 text-lg font-black">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <span class="text-reveal text-xl font-black tracking-tight" x-text="t('brand')"></span>
            </div>

            <div class="hidden items-center gap-6 text-sm font-semibold text-gray-300 md:flex">
                <button type="button" x-on:click="scrollToSection('services')" class="transition hover:text-orange-400" x-text="t('nav.services')"></button>
                <button type="button" x-on:click="scrollToSection('gallery')" class="transition hover:text-orange-400" x-text="t('nav.gallery')"></button>
                <button type="button" x-on:click="scrollToSection('faq')" class="transition hover:text-orange-400" x-text="t('nav.faq')"></button>
                <button type="button" x-on:click="scrollToSection('contact')" class="transition hover:text-orange-400" x-text="t('nav.contact')"></button>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative" x-data="{ open: false }">
                    <button
                        type="button"
                        x-on:click="open = !open"
                        class="flex items-center gap-2 rounded-full border border-gray-700 bg-gray-900 px-3 py-1.5 text-xs font-bold text-gray-200 transition hover:border-orange-500"
                    >
                        <img :src="flags[locale]" alt="Langue active" class="h-4 w-6 rounded-sm object-cover">
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>

                    <div
                        x-show="open"
                        x-on:click.outside="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-36 rounded-xl border border-gray-700 bg-gray-900 p-1 shadow-2xl"
                    >
                        <template x-for="code in ['en', 'fr', 'es', 'ar', 'nl', 'uk']" :key="code">
                            <button
                                type="button"
                                x-on:click="setLocale(code); open = false"
                                class="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-left text-xs font-semibold text-gray-200 transition hover:bg-gray-800"
                            >
                                <img :src="flags[code]" :alt="'Drapeau ' + code" class="h-4 w-6 rounded-sm object-cover">
                                <span x-text="languageLabels[code]"></span>
                            </button>
                        </template>
                    </div>
                </div>
                <a href="tel:+34 649 85 93 39" class="hidden rounded-full bg-orange-500 px-4 py-2 text-sm font-bold text-white transition hover:bg-orange-400 sm:flex">
                    <i class="fa-solid fa-phone-volume mr-2"></i><span x-text="t('nav.call')"></span>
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
                    <i class="fa-solid fa-triangle-exclamation"></i> <span x-text="t('hero.badge')"></span>
                </div>

                <h1 class="text-reveal mb-6 text-5xl font-black leading-tight md:text-6xl">
                    <span x-text="t('hero.title_1')"></span><br>
                    <span class="text-orange-500" x-text="t('hero.title_2')"></span>
                </h1>

                <p class="text-reveal mb-8 text-lg leading-relaxed text-gray-400" x-text="t('hero.description')"></p>

                <div class="flex flex-col gap-4 sm:flex-row sm:flex-wrap">
                    <a href="tel:+34 649 85 93 39" class="flex items-center justify-center rounded-2xl bg-orange-500 px-8 py-4 text-xl font-black text-white transition hover:bg-orange-400">
                        <i class="fa-solid fa-phone-volume mr-2"></i>+34 649 85 93 39
                    </a>
                    <button
                        type="button"
                        x-on:click="shareLocation()"
                        class="flex items-center justify-center rounded-2xl border-2 border-green-500 bg-green-500/10 px-8 py-4 font-bold text-green-400 transition hover:bg-green-500/20"
                    >
                        <i class="fa-solid fa-location-crosshairs mr-2"></i><span x-text="t('hero.share_location')"></span>
                    </button>
                    <button
                        type="button"
                        x-on:click="scrollToSection('services')"
                        class="flex items-center justify-center rounded-2xl border-2 border-gray-600 px-8 py-4 font-bold text-gray-300 transition hover:border-orange-500 hover:text-orange-400"
                    >
                        <span x-text="t('hero.cta')"></span> →
                    </button>
                </div>

                <div class="mt-10 flex flex-wrap gap-6 text-sm text-gray-400">
                    <template x-for="(feature, index) in t('hero.features')" :key="index">
                        <div class="text-reveal flex items-center gap-2">
                            <span class="text-lg text-green-400"><i class="fa-solid fa-circle-check"></i></span>
                            <span x-text="feature"></span>
                        </div>
                    </template>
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
                <h2 class="text-reveal text-4xl font-black" x-text="t('services.title')"></h2>
                <p class="text-reveal mx-auto mt-4 max-w-xl text-gray-400" x-text="t('services.description')"></p>
            </div>

            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="(service, index) in t('services.items')" :key="index">
                    <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 transition hover:-translate-y-1 hover:shadow-2xl">
                        <div class="mb-4 text-5xl"><i :class="service.icon"></i></div>
                        <h3 class="text-reveal mb-2 text-xl font-bold" x-text="service.title"></h3>
                        <p class="text-reveal text-sm leading-relaxed text-gray-400" x-text="service.description"></p>
                    </article>
                </template>
            </div>
        </div>
    </section>

    <section id="gallery" class="bg-gray-950 py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black" x-text="t('gallery.title')"></h2>
            </div>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                <template x-for="(label, index) in t('gallery.items')" :key="index">
                    <article
                        class="group relative overflow-hidden rounded-2xl h-56"
                        :class="index === 3 ? 'md:col-span-2' : ''"
                    >
                        <img :src="images[index]" :alt="label" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 flex items-end bg-black/45 p-4">
                            <p class="text-reveal text-sm font-semibold text-white" x-text="label"></p>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    <section id="faq" class="bg-gray-900 py-24">
        <div class="mx-auto max-w-3xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black" x-text="t('faq.title')"></h2>
            </div>

            <div class="space-y-4">
                <template x-for="(item, index) in t('faq.items')" :key="index">
                    <article class="overflow-hidden rounded-2xl border border-gray-700 bg-gray-800">
                        <button
                            type="button"
                            x-on:click="toggleFaq(index)"
                            class="flex w-full items-center justify-between px-6 py-5 text-left font-bold text-white transition hover:text-orange-400"
                        >
                            <span class="text-reveal" x-text="item.q"></span>
                            <span class="text-xl text-orange-500" x-text="openFaq === index ? '-' : '+'"></span>
                        </button>

                        <div x-show="openFaq === index" class="px-6 pb-5">
                            <p class="text-reveal text-sm leading-relaxed text-gray-400" x-text="item.a"></p>
                        </div>
                    </article>
                </template>
            </div>
        </div>
    </section>

    <section id="contact" class="bg-gray-950 py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black" x-text="t('contact.title')"></h2>
            </div>
            <div class="grid gap-8 md:grid-cols-3">
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-solid fa-phone"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold" x-text="t('contact.phone')"></h3>
                    <a href="tel:+34 649 85 93 39" class="text-xl font-black text-orange-400">+34 649 85 93 39</a>
                </article>
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-solid fa-location-dot"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold" x-text="t('contact.zone')"></h3>
                    <p class="text-reveal font-semibold text-gray-300" x-text="t('contact.zone_value')"></p>
                </article>
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-regular fa-clock"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold" x-text="t('contact.arrival')"></h3>
                    <p class="text-2xl font-black text-orange-400">~ 30 min</p>
                </article>
            </div>
        </div>
    </section>

    <footer class="border-t border-gray-800 bg-gray-950 py-10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-sm text-gray-500 md:flex-row">
            <p class="text-reveal">© 2026 <span x-text="t('brand')"></span> - Tire roadside service</p>
            <a href="tel:+34 649 85 93 39" class="font-bold text-orange-400"><i class="fa-solid fa-phone mr-2"></i>+34 649 85 93 39</a>
            <a href="https://ayado.shop" target="_blank" rel="noopener noreferrer" class="text-gray-400 transition hover:text-orange-400">
                Fait par l'agence Ayado
            </a>
        </div>
    </footer>

    <a href="tel:+34 649 85 93 39" class="fixed bottom-6 right-6 z-50 flex h-16 w-16 items-center justify-center rounded-full bg-orange-500 text-3xl text-white shadow-2xl sm:hidden">
        <i class="fa-solid fa-phone"></i>
    </a>
</div>

<script>
    function landingPage(translations, flags, languageLabels, images) {
        return {
            locale: 'en',
            openFaq: null,
            translations,
            flags,
            languageLabels,
            images,

            t(path) {
                return path.split('.').reduce((value, key) => value?.[key], this.translations[this.locale]);
            },

            setLocale(code) {
                if (! this.translations[code]) {
                    return;
                }

                this.locale = code;
                this.openFaq = null;
                document.documentElement.lang = code;
                document.documentElement.dir = code === 'ar' ? 'rtl' : 'ltr';
                this.updateLocationI18n();
            },

            toggleFaq(index) {
                this.openFaq = this.openFaq === index ? null : index;
            },

            scrollToSection(sectionId) {
                const target = document.getElementById(sectionId);

                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            },

            updateLocationI18n() {
                const element = document.getElementById('location-i18n');

                if (! element) {
                    return;
                }

                const hero = this.translations[this.locale].hero;
                element.dataset.message = hero.location_message;
                element.dataset.error = hero.location_error;
                element.dataset.unsupported = hero.location_unsupported;
            },

            shareLocation() {
                const i18n = document.getElementById('location-i18n');

                if (! i18n) {
                    return;
                }

                if (! navigator.geolocation) {
                    alert(i18n.dataset.unsupported);

                    return;
                }

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const { latitude, longitude } = position.coords;
                        const mapsUrl = `https://maps.google.com/?q=${latitude},${longitude}`;
                        const message = i18n.dataset.message.replace('{url}', mapsUrl);
                        const body = encodeURIComponent(message);

                        window.location.href = `sms:+34649859339?body=${body}`;
                    },
                    () => {
                        alert(i18n.dataset.error);
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 },
                );
            },

            init() {
                this.updateLocationI18n();
                initTextReveal();
            },
        };
    }

    let textRevealObserver = null;

    function initTextReveal() {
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
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.location.pathname === '/') {
            initTextReveal();
        }
    });
</script>
