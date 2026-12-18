<?php

use Livewire\Component;

new class extends Component {
    public string $locale = 'en';

    public ?int $openFaq = null;

    public function setLocale(string $locale): void
    {
        if (! in_array($locale, ['en', 'fr', 'es', 'ar', 'nl', 'uk'], true)) {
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
                    'title_1' => 'Pneu crevé ?',
                    'title_2' => 'On arrive vite.',
                    'description' => 'Dépannage pneus sur place, partout dans la région. Changement, réparation, re-gonflage : on s\'occupe de tout.',
                    'cta' => 'Nos services',
                    'share_location' => 'Partagez ma localisation',
                    'location_message' => 'Bonjour, j\'ai besoin d\'une assistance pneu. Ma position : {url}',
                    'location_error' => 'Impossible d\'obtenir votre position. Vérifiez les autorisations de localisation.',
                    'location_unsupported' => 'La géolocalisation n\'est pas disponible sur cet appareil.',
                    'features' => ['Arrivée en 30 min', 'Devis gratuit', 'Techniciens certifiés'],
                ],
                'services' => [
                    'title' => 'Tout pour vos pneus',
                    'description' => 'Du pneu crevé sur l\'autoroute jusqu\'au changement saisonnier, nous avons la solution.',
                    'items' => [
                        ['icon' => 'fa-solid fa-compact-disc', 'title' => 'Changement de pneu', 'description' => 'Remplacement rapide de votre pneu crevé directement sur place.'],
                        ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'Réparation de crevaison', 'description' => 'Patch ou bouchon interne posé proprement.'],
                        ['icon' => 'fa-solid fa-wind', 'title' => 'Re-gonflage d\'urgence', 'description' => 'Re-gonflage sur place avec vérification de pression.'],
                        ['icon' => 'fa-solid fa-scale-balanced', 'title' => 'Équilibrage de roues', 'description' => 'Moins de vibrations, plus de confort et de sécurité.'],
                        ['icon' => 'fa-regular fa-snowflake', 'title' => 'Changement saisonnier', 'description' => 'Passage été/hiver avec contrôle d\'usure.'],
                        ['icon' => 'fa-solid fa-car-side', 'title' => 'Dépannage autoroutier', 'description' => 'Intervention rapide partout dans le Costa del sol'],
                    ],
                ],
                'gallery' => [
                    'title' => 'Nos interventions en images',
                    'items' => ['Pneu crevé sur route', 'Technicien au travail', 'Changement de roue', 'Dépannage autoroutier', 'Pneu à plat'],
                ],
                'faq' => [
                    'title' => 'Questions fréquentes',
                    'items' => [
                        ['q' => 'Quelles sont vos heures de service ?', 'a' => 'Nous sommes disponibles 24h/24, 7j/7, y compris les jours fériés.'],
                        ['q' => 'Combien de temps pour arriver ?', 'a' => 'Le délai moyen est de 30 minutes selon votre zone et le trafic.'],
                        ['q' => 'Réparez-vous tous les pneus ?', 'a' => 'Oui pour voiture, SUV, utilitaire léger selon l\'état du pneu.'],
                        ['q' => 'Donnez-vous un prix avant ?', 'a' => 'Oui, le tarif est confirmé avant toute intervention.'],
                    ],
                ],
                'contact' => [
                    'title' => 'Nous trouver',
                    'phone' => 'Téléphone',
                    'zone' => 'Zone couverte',
                    'zone_value' => 'Costa del sol',
                    'arrival' => 'Temps d\'arrivée',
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
                    'share_location' => 'Share my location',
                    'location_message' => 'Hello, I need tire assistance. My location: {url}',
                    'location_error' => 'Unable to get your location. Please check location permissions.',
                    'location_unsupported' => 'Geolocation is not available on this device.',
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
                    'zone_value' => 'Costa del sol',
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
                    'share_location' => 'Comparte mi ubicacion',
                    'location_message' => 'Hola, necesito asistencia de neumaticos. Mi ubicacion: {url}',
                    'location_error' => 'No se pudo obtener su ubicacion. Compruebe los permisos de localizacion.',
                    'location_unsupported' => 'La geolocalizacion no esta disponible en este dispositivo.',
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
                    'zone_value' => 'Costa del sol',
                    'arrival' => 'Tiempo de llegada',
                ],
            ],
            'ar' => [
                'brand' => 'Mobile tyres & neumaticos Costa del sol',
                'nav' => ['services' => 'الخدمات', 'gallery' => 'المعرض', 'faq' => 'الأسئلة', 'contact' => 'اتصل', 'call' => 'اتصل'],
                'hero' => [
                    'badge' => 'متاح 24/7 — تدخل سريع',
                    'title_1' => 'إطار مثقوب؟',
                    'title_2' => 'نحن في الطريق.',
                    'description' => 'مساعدة الإطارات في المكان، في جميع أنحاء Costa del Sol. تغيير، إصلاح، نفخ: نحن نعتني بكل شيء.',
                    'cta' => 'خدماتنا',
                    'share_location' => 'شارك موقعي',
                    'location_message' => 'Voici ma localisation : {url}',
                    'location_error' => 'تعذر الحصول على موقعك. يرجى التحقق من أذونات الموقع.',
                    'location_unsupported' => 'تحديد الموقع غير متاح على هذا الجهاز.',
                    'features' => ['الوصول في 30 دقيقة', 'تقدير مجاني', 'فنيون معتمدون'],
                ],
                'services' => [
                    'title' => 'كل ما تحتاجه لإطاراتك',
                    'description' => 'من الإطار المثقوب على الطريق السريع إلى التبديل الموسمي، لدينا الحل.',
                    'items' => [
                        ['icon' => 'fa-solid fa-compact-disc', 'title' => 'تغيير الإطار', 'description' => 'استبدال سريع مباشرة في المكان.'],
                        ['icon' => 'fa-solid fa-screwdriver-wrench', 'title' => 'إصلاح الثقب', 'description' => 'ترقيع أو سد داخلي بشكل احترافي.'],
                        ['icon' => 'fa-solid fa-wind', 'title' => 'نفخ طارئ', 'description' => 'نفخ سريع مع فحص الضغط.'],
                        ['icon' => 'fa-solid fa-scale-balanced', 'title' => 'موازنة العجلات', 'description' => 'تقليل الاهتزاز وراحة أكبر.'],
                        ['icon' => 'fa-regular fa-snowflake', 'title' => 'تبديل موسمي', 'description' => 'تبديل صيف/شتاء مع فحص التآكل.'],
                        ['icon' => 'fa-solid fa-car-side', 'title' => 'مساعدة على الطريق السريع', 'description' => 'تدخل سريع في أي مكان.'],
                    ],
                ],
                'gallery' => [
                    'title' => 'تدخلاتنا بالصور',
                    'items' => ['إطار مثقوب على الطريق', 'فني في العمل', 'تغيير العجلة', 'مساعدة على الطريق السريع', 'إطار منكمش'],
                ],
                'faq' => [
                    'title' => 'أسئلة شائعة',
                    'items' => [
                        ['q' => 'ما هي ساعات العمل؟', 'a' => 'نحن متاحون 24/7 بما في ذلك أيام العطل.'],
                        ['q' => 'كم من الوقت للوصول؟', 'a' => 'متوسط وقت الوصول حوالي 30 دقيقة.'],
                        ['q' => 'هل تصلحون جميع أنواع الإطارات؟', 'a' => 'نعم، للسيارات وSUV والمركبات التجارية الخفيفة.'],
                        ['q' => 'هل تعطون سعراً قبل البدء؟', 'a' => 'نعم، يتم تأكيد السعر قبل أي عمل.'],
                    ],
                ],
                'contact' => [
                    'title' => 'تواصل معنا',
                    'phone' => 'الهاتف',
                    'zone' => 'منطقة التغطية',
                    'zone_value' => 'Costa del sol',
                    'arrival' => 'وقت الوصول',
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
                    'share_location' => 'Deel mijn locatie',
                    'location_message' => 'Hallo, ik heb bandenhulp nodig. Mijn locatie: {url}',
                    'location_error' => 'Kan uw locatie niet ophalen. Controleer de locatierechten.',
                    'location_unsupported' => 'Geolocatie is niet beschikbaar op dit apparaat.',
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
                    'zone_value' => 'Costa del sol',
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
                    'share_location' => 'Поділіться моєю локацією',
                    'location_message' => 'Вітаю, мені потрібна допомога з шинами. Моє місцезнаходження: {url}',
                    'location_error' => 'Не вдалося отримати ваше місцезнаходження. Перевірте дозволи на геолокацію.',
                    'location_unsupported' => 'Геолокація недоступна на цьому пристрої.',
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
                    'zone_value' => 'Costa del sol',
                    'arrival' => 'Час прибуття',
                ],
            ],
        ];
    }
};
?>

@php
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
</style>

<div class="bg-gray-950 text-white">
    <div
        id="location-i18n"
        class="hidden"
        data-message="{{ e($translations['hero']['location_message']) }}"
        data-error="{{ e($translations['hero']['location_error']) }}"
        data-unsupported="{{ e($translations['hero']['location_unsupported']) }}"
    ></div>
    <nav class="fixed top-0 left-0 right-0 z-50 border-b border-gray-800 bg-gray-950/90 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-orange-500 text-lg font-black">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <span class="text-reveal text-xl font-black tracking-tight">{{ $translations['brand'] }}</span>
            </div>

            <div class="hidden items-center gap-6 text-sm font-semibold text-gray-300 md:flex">
                <button type="button" wire:click="$js.scrollToSection('services')" class="transition hover:text-orange-400">{{ $translations['nav']['services'] }}</button>
                <button type="button" wire:click="$js.scrollToSection('gallery')" class="transition hover:text-orange-400">{{ $translations['nav']['gallery'] }}</button>
                <button type="button" wire:click="$js.scrollToSection('faq')" class="transition hover:text-orange-400">{{ $translations['nav']['faq'] }}</button>
                <button type="button" wire:click="$js.scrollToSection('contact')" class="transition hover:text-orange-400">{{ $translations['nav']['contact'] }}</button>
            </div>

            <div class="flex items-center gap-2">
                <div class="relative" x-data="{ open: false }">
                    <button
                        type="button"
                        x-on:click="open = !open"
                        class="flex items-center gap-2 rounded-full border border-gray-700 bg-gray-900 px-3 py-1.5 text-xs font-bold text-gray-200 transition hover:border-orange-500"
                    >
                        <img src="{{ $flags[$locale] }}" alt="Langue active" class="h-4 w-6 rounded-sm object-cover">
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </button>

                    <div
                        x-show="open"
                        x-on:click.outside="open = false"
                        x-transition
                        class="absolute right-0 mt-2 w-36 rounded-xl border border-gray-700 bg-gray-900 p-1 shadow-2xl"
                    >
                        @foreach (['en', 'fr', 'es', 'ar', 'nl', 'uk'] as $code)
                            <button
                                type="button"
                                wire:click="setLocale('{{ $code }}')"
                                x-on:click="open = false"
                                class="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-left text-xs font-semibold text-gray-200 transition hover:bg-gray-800"
                            >
                                <img src="{{ $flags[$code] }}" alt="Drapeau {{ $code }}" class="h-4 w-6 rounded-sm object-cover">
                                <span>{{ $languageLabels[$code] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <a href="tel:+34 649 85 93 39" class="hidden rounded-full bg-orange-500 px-4 py-2 text-sm font-bold text-white transition hover:bg-orange-400 sm:flex">
                    <i class="fa-solid fa-phone-volume mr-2"></i>{{ $translations['nav']['call'] }}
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
                    <i class="fa-solid fa-triangle-exclamation"></i> {{ $translations['hero']['badge'] }}
                </div>

                <h1 class="text-reveal mb-6 text-5xl font-black leading-tight md:text-6xl">
                    {{ $translations['hero']['title_1'] }}<br>
                    <span class="text-orange-500">{{ $translations['hero']['title_2'] }}</span>
                </h1>

                <p class="text-reveal mb-8 text-lg leading-relaxed text-gray-400">{{ $translations['hero']['description'] }}</p>

                <div class="flex flex-col gap-4 sm:flex-row sm:flex-wrap">
                    <a href="tel:+34 649 85 93 39" class="flex items-center justify-center rounded-2xl bg-orange-500 px-8 py-4 text-xl font-black text-white transition hover:bg-orange-400">
                        <i class="fa-solid fa-phone-volume mr-2"></i>+34 649 85 93 39
                    </a>
                    <button
                        type="button"
                        wire:click="$js.shareLocation()"
                        class="flex items-center justify-center rounded-2xl border-2 border-green-500 bg-green-500/10 px-8 py-4 font-bold text-green-400 transition hover:bg-green-500/20"
                    >
                        <i class="fa-solid fa-location-crosshairs mr-2"></i>{{ $translations['hero']['share_location'] }}
                    </button>
                    <button
                        type="button"
                        wire:click="$js.scrollToSection('services')"
                        class="flex items-center justify-center rounded-2xl border-2 border-gray-600 px-8 py-4 font-bold text-gray-300 transition hover:border-orange-500 hover:text-orange-400"
                    >
                        {{ $translations['hero']['cta'] }} →
                    </button>
                </div>

                <div class="mt-10 flex flex-wrap gap-6 text-sm text-gray-400">
                    @foreach ($translations['hero']['features'] as $feature)
                        <div class="text-reveal flex items-center gap-2">
                            <span class="text-lg text-green-400"><i class="fa-solid fa-circle-check"></i></span>
                            <span>{{ $feature }}</span>
                        </div>
                    @endforeach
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
                <h2 class="text-reveal text-4xl font-black">{{ $translations['services']['title'] }}</h2>
                <p class="text-reveal mx-auto mt-4 max-w-xl text-gray-400">{{ $translations['services']['description'] }}</p>
            </div>

            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($translations['services']['items'] as $service)
                    <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 transition hover:-translate-y-1 hover:shadow-2xl">
                        <div class="mb-4 text-5xl"><i class="{{ $service['icon'] }}"></i></div>
                        <h3 class="text-reveal mb-2 text-xl font-bold">{{ $service['title'] }}</h3>
                        <p class="text-reveal text-sm leading-relaxed text-gray-400">{{ $service['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="gallery" class="bg-gray-950 py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black">{{ $translations['gallery']['title'] }}</h2>
            </div>

            <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                @foreach ($translations['gallery']['items'] as $index => $label)
                    <article @class(['group relative overflow-hidden rounded-2xl', $index === 3 ? 'h-56 md:col-span-2' : 'h-56'])>
                        <img src="{{ $images[$index] }}" alt="{{ $label }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 flex items-end bg-black/45 p-4">
                            <p class="text-reveal text-sm font-semibold text-white">{{ $label }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="faq" class="bg-gray-900 py-24">
        <div class="mx-auto max-w-3xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black">{{ $translations['faq']['title'] }}</h2>
            </div>

            <div class="space-y-4">
                @foreach ($translations['faq']['items'] as $index => $item)
                    <article class="overflow-hidden rounded-2xl border border-gray-700 bg-gray-800">
                        <button
                            type="button"
                            wire:click="toggleFaq({{ $index }})"
                            class="flex w-full items-center justify-between px-6 py-5 text-left font-bold text-white transition hover:text-orange-400"
                        >
                            <span class="text-reveal">{{ $item['q'] }}</span>
                            <span class="text-xl text-orange-500">{{ $openFaq === $index ? '-' : '+' }}</span>
                        </button>

                        @if ($openFaq === $index)
                            <div class="px-6 pb-5">
                                <p class="text-reveal text-sm leading-relaxed text-gray-400">{{ $item['a'] }}</p>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="contact" class="bg-gray-950 py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="mb-14 text-center">
                <h2 class="text-reveal text-4xl font-black">{{ $translations['contact']['title'] }}</h2>
            </div>
            <div class="grid gap-8 md:grid-cols-3">
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-solid fa-phone"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold">{{ $translations['contact']['phone'] }}</h3>
                    <a href="tel:+34 649 85 93 39" class="text-xl font-black text-orange-400"> +34 649 85 93 39</a>
                </article>
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-solid fa-location-dot"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold">{{ $translations['contact']['zone'] }}</h3>
                    <p class="text-reveal font-semibold text-gray-300">{{ $translations['contact']['zone_value'] }}</p>
                </article>
                <article class="rounded-3xl border border-gray-700 bg-gray-800 p-8 text-center">
                    <div class="mb-3 text-5xl"><i class="fa-regular fa-clock"></i></div>
                    <h3 class="text-reveal mb-2 text-lg font-bold">{{ $translations['contact']['arrival'] }}</h3>
                    <p class="text-2xl font-black text-orange-400">~ 30 min</p>
                </article>
            </div>
        </div>
    </section>

    <footer class="border-t border-gray-800 bg-gray-950 py-10">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-sm text-gray-500 md:flex-row">
            <p class="text-reveal">© 2026 {{ $translations['brand'] }} - Tire roadside service</p>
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

@script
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

    $js.shareLocation = () => {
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
@endscript
