<?php

namespace App\Support;

class LandingTranslations
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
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
}
