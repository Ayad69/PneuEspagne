<?php

use Livewire\Component;

new class extends Component {
    public string $locale = 'fr';

    public ?int $openFaq = null;

    public function setLocale(string $locale): void
    {
        if (! in_array($locale, ['fr', 'en', 'es', 'nl', 'uk'], true)) {
            return;
        }

        $this->locale = $locale;
        $this->openFaq = null;
    }

    public function toggleFaq(int $index): void
    {
        $this->openFaq = $this->openFaq === $index ? null : $index;
    }

    public function getTranslations(): array
    {
        return [
            'fr' => [
                'brand' => 'Mobile tyres & neumaticos Costa del sol',
                'nav' => ['services' => 'Services', 'gallery' => 'Galerie', 'faq' => 'FAQ', 'contact' => 'Contact', 'call' => 'Appeler'],
                'hero' => [
                    'badge' => 'Disponible 24h/7 - Intervention rapide',
                    'title_1' => 'Pneu creve ?',
                    'title_2' => 'On arrive vite.',
                    'description' => 'Depannage pneus sur place, partout dans la region. Changement, reparation, regonflage: on s\'occupe de tout.',
                    'cta' => 'Nos services',
                    'features' => ['Arrivee en 30 min', 'Devis gratuit', 'Techniciens certifies'],
                ],
                'services' => [
                    'title' => 'Tout pour vos pneus',
                    'description' => 'Du pneu creve sur l\'autoroute jusqu\'au changement saisonnier, nous avons la solution.',
                    'items' => [
                        ['icon' => 'fa-solid fa-compact-disc', 'title' => 'Changement de pneu', 'description' => 'Remplacement rapide de votre pneu creve directement sur place.'],
                        ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'Reparation de crevaison', 'description' => 'Patch ou bouchon interne pose proprement.'],
                        ['icon' => 'fa-solid fa-wind', 'title' => 'Regonflage d\'urgence', 'description' => 'Regonflage sur place avec verification de pression.'],
                        ['icon' => 'fa-solid fa-scale-balanced', 'title' => 'Equilibrage de roues', 'description' => 'Moins de vibrations, plus de confort et de securite.'],
                        ['icon' => 'fa-regular fa-snowflake', 'title' => 'Changement saisonnier', 'description' => 'Passage ete/hiver avec controle d\'usure.'],
                        ['icon' => 'fa-solid fa-car-side', 'title' => 'Depannage autoroutier', 'description' => 'Intervention rapide partout dans le Grand Montreal.'],
                    ],
                ],
                'gallery' => [
                    'title' => 'Nos interventions en images',
                    'items' => ['Pneu creve sur route', 'Technicien au travail', 'Changement de roue', 'Depannage autoroutier', 'Pneu a plat'],
                ],
                'faq' => [
                    'title' => 'Questions frequentes',
                    'items' => [
                        ['q' => 'Quelles sont vos heures de service ?', 'a' => 'Nous sommes disponibles 24h/24, 7j/7, y compris les jours feries.'],
                        ['q' => 'Combien de temps pour arriver ?', 'a' => 'Le delai moyen est de 30 minutes selon votre zone et le trafic.'],
                        ['q' => 'Reparez-vous tous les pneus ?', 'a' => 'Oui pour voiture, SUV, utilitaire leger selon l\'etat du pneu.'],
                        ['q' => 'Donnez-vous un prix avant ?', 'a' => 'Oui, le tarif est confirme avant toute intervention.'],
                    ],
                ],
                'contact' => [
                    'title' => 'Nous trouver',
                    'phone' => 'Telephone',
                    'zone' => 'Zone couverte',
                    'zone_value' => 'Grand Montreal et environs',
                    'arrival' => 'Temps d\'arrivee',
                ],
            ],
            'en' => [
                'brand' => 'Mobile tyres & neumaticos Costa del sol',
                'nav' => ['services' => 'Services', 'gallery' => 'Gallery', 'faq' => 'FAQ', 'contact' => 'Contact', 'call' => 'Call'],
                'hero' => [
                    'badge' => 'Available 24/7 - Fast response',
                    'title_1' => 'Flat tire?',
                    'title_2' => 'We are on our way.',
                    'description' => 'On-site tire assistance across the region. Change, repair, inflation: we handle everything.',
                    'cta' => 'Our services',
                    'features' => ['Arrival in 30 min', 'Free estimate', 'Certified technicians'],
                ],
                'services' => [
                    'title' => 'Everything for your tires',
                    'description' => 'From highway flat tires to seasonal swap, we have a solution.',
                    'items' => [
                        ['icon' => 'fa-solid fa-compact-disc', 'title' => 'Tire change', 'description' => 'Fast replacement directly on-site.'],
                        ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'Puncture repair', 'description' => 'Professional internal patch or plug.'],
                        ['icon' => 'fa-solid fa-wind', 'title' => 'Emergency inflation', 'description' => 'Quick inflation and pressure check.'],
                        ['icon' => 'fa-solid fa-scale-balanced', 'title' => 'Wheel balancing', 'description' => 'Reduce vibration, improve comfort.'],
                        ['icon' => 'fa-regular fa-snowflake', 'title' => 'Seasonal swap', 'description' => 'Summer/winter switch with inspection.'],
                        ['icon' => 'fa-solid fa-car-side', 'title' => 'Highway support', 'description' => 'Rapid intervention anywhere in the area.'],
                    ],
                ],
                'gallery' => [
                    'title' => 'Our interventions in pictures',
                    'items' => ['Flat tire roadside', 'Technician at work', 'Wheel replacement', 'Highway support', 'Low pressure tire'],
                ],
                'faq' => [
                    'title' => 'Frequently asked questions',
                    'items' => [
                        ['q' => 'What are your service hours?', 'a' => 'We are available 24/7 including holidays.'],
                        ['q' => 'How fast do you arrive?', 'a' => 'Average response time is around 30 minutes.'],
                        ['q' => 'Do you service all tire types?', 'a' => 'Yes, for cars, SUVs, and light commercial vehicles.'],
                        ['q' => 'Do you provide a quote first?', 'a' => 'Yes, price is confirmed before any work starts.'],
                    ],
                ],
                'contact' => [
                    'title' => 'Find us',
                    'phone' => 'Phone',
                    'zone' => 'Coverage area',
                    'zone_value' => 'Greater Montreal and surroundings',
                    'arrival' => 'Arrival time',
                ],
            ],
            'es' => [
                'brand' => 'Mobile tyres & neumaticos Costa del sol',
                'nav' => ['services' => 'Servicios', 'gallery' => 'Galeria', 'faq' => 'FAQ', 'contact' => 'Contacto', 'call' => 'Llamar'],
                'hero' => [
                    'badge' => 'Disponible 24/7 - Intervencion rapida',
                    'title_1' => 'Pinchazo?',
                    'title_2' => 'Llegamos rapido.',
                    'description' => 'Asistencia de neumaticos en carretera, en toda la region.',
                    'cta' => 'Nuestros servicios',
                    'features' => ['Llegada en 30 min', 'Presupuesto gratis', 'Tecnicos certificados'],
                ],
                'services' => [
                    'title' => 'Todo para sus neumaticos',
                    'description' => 'Desde pinchazo en autopista hasta cambio estacional.',
                    'items' => [
                        ['icon' => 'fa-solid fa-compact-disc', 'title' => 'Cambio de neumatico', 'description' => 'Sustitucion rapida en el lugar.'],
                        ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'Reparacion de pinchazo', 'description' => 'Parche profesional y seguro.'],
                        ['icon' => 'fa-solid fa-wind', 'title' => 'Inflado de emergencia', 'description' => 'Inflado y control de presion.'],
                        ['icon' => 'fa-solid fa-scale-balanced', 'title' => 'Equilibrado', 'description' => 'Conduccion mas estable y comoda.'],
                        ['icon' => 'fa-regular fa-snowflake', 'title' => 'Cambio estacional', 'description' => 'Cambio verano/invierno con revision.'],
                        ['icon' => 'fa-solid fa-car-side', 'title' => 'Asistencia en autopista', 'description' => 'Llegamos donde este.'],
                    ],
                ],
                'gallery' => [
                    'title' => 'Intervenciones en imagenes',
                    'items' => ['Pinchazo en carretera', 'Tecnico trabajando', 'Cambio de rueda', 'Asistencia en autopista', 'Neumatico desinflado'],
                ],
                'faq' => [
                    'title' => 'Preguntas frecuentes',
                    'items' => [
                        ['q' => 'Cual es su horario?', 'a' => 'Disponible 24h/24, 7 dias por semana.'],
                        ['q' => 'Cuanto tardan en llegar?', 'a' => 'Tiempo medio de 30 minutos.'],
                        ['q' => 'Reparan todo tipo de neumaticos?', 'a' => 'Si, segun el estado del neumatico.'],
                        ['q' => 'Dan presupuesto antes?', 'a' => 'Si, precio claro antes de empezar.'],
                    ],
                ],
                'contact' => [
                    'title' => 'Encontrarnos',
                    'phone' => 'Telefono',
                    'zone' => 'Zona cubierta',
                    'zone_value' => 'Gran Montreal y alrededores',
                    'arrival' => 'Tiempo de llegada',
                ],
            ],
            'nl' => [
                'brand' => 'Mobile tyres & neumaticos Costa del sol',
                'nav' => ['services' => 'Diensten', 'gallery' => 'Galerij', 'faq' => 'FAQ', 'contact' => 'Contact', 'call' => 'Bellen'],
                'hero' => [
                    'badge' => '24/7 beschikbaar - Snelle interventie',
                    'title_1' => 'Lekke band?',
                    'title_2' => 'Wij komen snel.',
                    'description' => 'Mobiele bandenservice in de hele regio. Vervanging, reparatie, oppompen: wij regelen alles.',
                    'cta' => 'Onze diensten',
                    'features' => ['Aankomst in 30 min', 'Gratis offerte', 'Gecertificeerde technici'],
                ],
                'services' => [
                    'title' => 'Alles voor uw banden',
                    'description' => 'Van lekke band op de snelweg tot seizoenswissel, wij hebben de oplossing.',
                    'items' => [
                        ['icon' => 'fa-solid fa-compact-disc', 'title' => 'Bandenwissel', 'description' => 'Snelle vervanging direct ter plaatse.'],
                        ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'Lekreparatie', 'description' => 'Professionele interne plug of patch.'],
                        ['icon' => 'fa-solid fa-wind', 'title' => 'Nood oppompen', 'description' => 'Snel oppompen en drukcontrole.'],
                        ['icon' => 'fa-solid fa-scale-balanced', 'title' => 'Wielbalancering', 'description' => 'Minder trillingen, meer comfort.'],
                        ['icon' => 'fa-regular fa-snowflake', 'title' => 'Seizoenswissel', 'description' => 'Zomer/winter wissel met controle.'],
                        ['icon' => 'fa-solid fa-car-side', 'title' => 'Snelweghulp', 'description' => 'Snelle interventie waar u ook bent.'],
                    ],
                ],
                'gallery' => [
                    'title' => 'Onze interventies in beeld',
                    'items' => ['Lekke band langs de weg', 'Technicus aan het werk', 'Wielwissel', 'Snelweghulp', 'Band met lage druk'],
                ],
                'faq' => [
                    'title' => 'Veelgestelde vragen',
                    'items' => [
                        ['q' => 'Wat zijn jullie openingsuren?', 'a' => 'Wij zijn 24 uur per dag, 7 dagen per week beschikbaar.'],
                        ['q' => 'Hoe snel zijn jullie ter plaatse?', 'a' => 'Gemiddelde aankomsttijd is ongeveer 30 minuten.'],
                        ['q' => 'Herstellen jullie alle soorten banden?', 'a' => 'Ja, voor auto, SUV en lichte bedrijfswagens.'],
                        ['q' => 'Krijg ik vooraf een prijs?', 'a' => 'Ja, de prijs wordt bevestigd voor we starten.'],
                    ],
                ],
                'contact' => [
                    'title' => 'Vind ons',
                    'phone' => 'Telefoon',
                    'zone' => 'Dekkingsgebied',
                    'zone_value' => 'Groot Montreal en omgeving',
                    'arrival' => 'Aankomsttijd',
                ],
            ],
            'uk' => [
                'brand' => 'Mobile tyres & neumaticos Costa del sol',
                'nav' => ['services' => 'Послуги', 'gallery' => 'Галерея', 'faq' => 'FAQ', 'contact' => 'Контакт', 'call' => 'Подзвонити'],
                'hero' => [
                    'badge' => 'Доступно 24/7 - Швидкий виїзд',
                    'title_1' => 'Прокололи шину?',
                    'title_2' => 'Ми вже їдемо.',
                    'description' => 'Мобільний сервіс шин по всьому регіону. Заміна, ремонт, підкачка - все на місці.',
                    'cta' => 'Наші послуги',
                    'features' => ['Приїзд за 30 хв', 'Безкоштовний розрахунок', 'Сертифіковані майстри'],
                ],
                'services' => [
                    'title' => 'Все для ваших шин',
                    'description' => 'Від проколу на трасі до сезонної заміни - у нас є рішення.',
                    'items' => [
                        ['icon' => 'fa-solid fa-compact-disc', 'title' => 'Заміна шини', 'description' => 'Швидка заміна прямо на місці.'],
                        ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'Ремонт проколу', 'description' => 'Професійний ремонт шини.'],
                        ['icon' => 'fa-solid fa-wind', 'title' => 'Аварійна підкачка', 'description' => 'Швидка підкачка та перевірка тиску.'],
                        ['icon' => 'fa-solid fa-scale-balanced', 'title' => 'Балансування коліс', 'description' => 'Менше вібрацій, більше комфорту.'],
                        ['icon' => 'fa-regular fa-snowflake', 'title' => 'Сезонна заміна', 'description' => 'Заміна літо/зима з перевіркою.'],
                        ['icon' => 'fa-solid fa-car-side', 'title' => 'Допомога на трасі', 'description' => 'Швидкий виїзд у будь-яку точку.'],
                    ],
                ],
                'gallery' => [
                    'title' => 'Наші виїзди у фото',
                    'items' => ['Прокол на дорозі', 'Майстер за роботою', 'Заміна колеса', 'Допомога на трасі', 'Низький тиск у шині'],
                ],
                'faq' => [
                    'title' => 'Поширені запитання',
                    'items' => [
                        ['q' => 'Який у вас графік роботи?', 'a' => 'Ми працюємо 24/7, включно зі святами.'],
                        ['q' => 'Скільки часу чекати?', 'a' => 'Середній час прибуття близько 30 хвилин.'],
                        ['q' => 'Ремонтуєте всі типи шин?', 'a' => 'Так, для легкових авто, SUV та легкого комерційного транспорту.'],
                        ['q' => 'Ціну повідомляєте до початку?', 'a' => 'Так, вартість узгоджується до початку робіт.'],
                    ],
                ],
                'contact' => [
                    'title' => 'Як нас знайти',
                    'phone' => 'Телефон',
                    'zone' => 'Зона покриття',
                    'zone_value' => 'Великий Монреаль та околиці',
                    'arrival' => 'Час прибуття',
                ],
            ],
        ];
    }
};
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
</style>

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
                <a href="tel:+15141234567" class="hidden rounded-full bg-orange-500 px-4 py-2 text-sm font-bold text-white transition hover:bg-orange-400 sm:flex">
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
                    <a href="tel:+15141234567" class="flex items-center justify-center rounded-2xl bg-orange-500 px-8 py-4 text-xl font-black text-white transition hover:bg-orange-400">
                        <i class="fa-solid fa-phone-volume mr-2"></i>+1 (514) 123-4567
                    </a>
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
                    <a href="tel:+15141234567" class="text-xl font-black text-orange-400">+1 (514) 123-4567</a>
                </article>
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-solid fa-location-dot"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold"><?php echo e($translations['contact']['zone']); ?></h3>
                    <p class="text-reveal font-semibold text-gray-300"><?php echo e($translations['contact']['zone_value']); ?></p>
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
            <a href="tel:+15141234567" class="font-bold text-orange-400"><i class="fa-solid fa-phone mr-2"></i>+1 (514) 123-4567</a>
            <a href="https://ayado.shop" target="_blank" rel="noopener noreferrer" class="text-gray-400 transition hover:text-orange-400">
                Fait par l'agence Ayado
            </a>
        </div>
    </footer>

    <a href="tel:+15141234567" class="fixed bottom-6 right-6 z-50 flex h-16 w-16 items-center justify-center rounded-full bg-orange-500 text-3xl text-white shadow-2xl sm:hidden">
        <i class="fa-solid fa-phone"></i>
    </a>
</div>

    <?php
        $__scriptKey = '969715315-0';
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
    ?>
<?php /**PATH /home/bone0227/sites/assistancepneulyon.fr/resources/views/components/⚡landing-page.blade.php ENDPATH**/ ?>