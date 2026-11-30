<?php

return [
    'sections' => [
        'birthday' => [
            'title' => 'День',
            'title_suffix' => 'народження',
            'description' => 'Якщо #ДеньНародження - то тільки у #CrazyLand! Величезна територія CrazyАтракціонів, ресторан на понад 650 місць, тортики, улюблені смаколики, розваги з героями мультфільмів, казок чи кінофільмів, піньята, майстер-класи, шоу-програми, перевтілення з аквагримом та фотосесія на згадку — все, щоб зробити День Народження справді Crazy! Нагадуємо! Іменинникам даруємо безкоштовний вхід саме в #ДеньНародження (при собі мати оригінал свідоцтва про народження або в Дії).',
            'image' => 'home/birthday.webp',
            'image_alt' => 'Діти у святкових ковпачках біля торта',
        ],
        'activities' => [
            'title' => 'Види',
            'title_suffix' => 'розваг',
            'description' => 'Безлімітні атракціони, шоу-програми, майстер-класи, квести і супергерої чекають на вас у Crazy Land.',
        ],
        'unlimited' => [
            'title' => 'Безлімітні розваги',
            'description' => 'Безлімітні CrazyPозваги - розваги які входять у вартість квитка.',
        ],
        'promotions' => [
            'title' => 'Умови акцій у Кропивницькому',
        ],
        'locations' => [
            'title' => 'Локації',
        ],
    ],
    'slides' => [
        [
            'code' => 'offers',
            'title' => 'Crazyакції',
            'description' => null,
            'background' => 'home/promotions/party-pattern.webp',
            'image' => 'home/promotions/offers.webp',
            'image_alt' => 'Акційні пропозиції: безкоштовний вхід та знижки для дітей. Умови відкриваються кнопкою «Детальніше».',
            'image_width' => 759,
            'image_height' => 764,
        ],
        [
            'code' => 'tariffs',
            'title' => 'Сімейний розважальний центр Crazy Land',
            'description' => 'Завітайте до місця сімейного відпочинку й CrazyЕмоцій',
            'background' => 'home/promotions/tariffs-pattern.webp',
            'image' => 'home/promotions/tariffs.webp',
            'image_alt' => 'Тарифи з 1 до 30 листопада 2026 року. Безліміт — 500 грн, дорослий квиток 16+ — 300 грн, вхід з 19:30 — 250 грн. Ціни діють у будні та вихідні.',
            'image_width' => 799,
            'image_height' => 742,
        ],
    ],
    'promotions' => [
        [
            'code' => 'birthday-gift',
            'badge' => 'Безкоштовно',
            'title' => 'Іменинникам',
            'condition' => 'Вхідний квиток у день народження',
            'details' => 'Покажіть свідоцтво про народження або документ у Дії.',
        ],
        [
            'code' => 'little-guest',
            'badge' => 'Безкоштовно',
            'title' => 'Малятам до 18 місяців',
            'condition' => 'Вхід щодня',
        ],
        [
            'code' => 'accessible-play',
            'badge' => 'Безкоштовно',
            'title' => 'Дітям з інвалідністю',
            'condition' => 'Вхід з понеділка по п’ятницю',
        ],
        [
            'code' => 'ukraine-family',
            'badge' => 'Знижка 50%',
            'title' => 'Дітям військовослужбовців',
            'condition' => 'На базову вартість вхідного квитка щодня',
        ],
        [
            'code' => 'family-pass',
            'badge' => 'Знижка 50%',
            'title' => 'Дітям із багатодітних родин',
            'condition' => 'На вхідний квиток з понеділка по п’ятницю',
        ],
    ],
    'links' => [
        'navigation' => [
            [
                'code' => 'about',
                'title' => 'Про компанію',
                'href' => 'https://crazyland.ua/about',
            ],
            [
                'code' => 'contacts',
                'title' => 'Контакти',
                'href' => 'https://crazyland.ua/contacts',
            ],
            [
                'code' => 'tickets',
                'title' => 'Квитки',
                'href' => 'https://crazyland.ua/tickets',
            ],
            [
                'code' => 'news',
                'title' => 'Новини',
                'href' => 'https://crazyland.ua/news',
            ],
            [
                'code' => 'unlimited',
                'title' => 'Безлімітні розваги',
                'href' => '#unlimited',
            ],
            [
                'code' => 'activities',
                'title' => 'Види розваг',
                'href' => '#activities',
            ],
            [
                'code' => 'restaurant',
                'title' => 'Про ресторан',
                'href' => 'https://crazyland.ua/restaurant',
            ],
            [
                'code' => 'jobs',
                'title' => 'Вакансії',
                'href' => 'https://crazyland.ua/jobs',
            ],
            [
                'code' => 'faq',
                'title' => 'Поширені питання',
                'href' => 'https://crazyland.ua/faq',
            ],
            [
                'code' => 'behavior-rules',
                'title' => 'Правила поведінки',
                'href' => 'https://crazyland.ua/behavior-rules',
            ],
        ],
        'legal' => [
            [
                'code' => 'public-offer',
                'title' => 'Договір публічної оферти',
                'href' => 'https://crazyland.ua/dogovir-publicnoyi-oferti',
            ],
            [
                'code' => 'privacy-policy',
                'title' => 'Політика конфіденційності',
                'href' => 'https://crazyland.ua/privacy-policy',
            ],
        ],
        'social' => [
            [
                'code' => 'facebook',
                'title' => 'Facebook',
                'href' => 'https://www.facebook.com/crazylandua',
            ],
            [
                'code' => 'instagram',
                'title' => 'Instagram',
                'href' => 'https://www.instagram.com/crazylandua/',
            ],
            [
                'code' => 'youtube',
                'title' => 'YouTube',
                'href' => 'https://www.youtube.com/channel/UC7oqootFaWPuk-QeGUD8TRA',
            ],
            [
                'code' => 'tiktok',
                'title' => 'TikTok',
                'href' => 'https://www.tiktok.com/@crazy_land_ua',
            ],
        ],
        'standalone' => [
            [
                'code' => 'official',
                'title' => 'Crazy Land',
                'href' => 'https://crazyland.ua',
            ],
            [
                'code' => 'work',
                'title' => 'Work.ua — робота в Україні',
                'href' => 'https://www.work.ua/',
            ],
            [
                'code' => 'developer',
                'title' => 'Surin Viktor',
                'href' => 'https://www.linkedin.com/in/vsurin/',
            ],
        ],
    ],
    'phones' => [
        [
            'label' => '+38 (050) 812-10-40',
            'number' => '+380508121040',
        ],
        [
            'label' => '+38 (067) 521-31-42',
            'number' => '+380675213142',
        ],
        [
            'label' => '+38 (063) 812-10-45',
            'number' => '+380638121045',
        ],
    ],
    'locations' => [
        [
            'code' => 'poltava',
            'city' => 'Полтава',
            'address' => 'вул. Зіньківська, 6/1А',
        ],
        [
            'code' => 'dnipro',
            'city' => 'Дніпро',
            'address' => 'Пр. Б. Хмельницького, 31Д',
        ],
        [
            'code' => 'kropyvnytskyi',
            'city' => 'Кропивницький',
            'address' => 'вул. Героїв України, 6/13',
        ],
        [
            'code' => 'sumy',
            'city' => 'Суми',
            'address' => 'вул. Нижньовоскресенська, 1, ТРЦ «Київ»',
        ],
    ],
    'categories' => [
        [
            'code' => 'unlimited',
            'title' => 'Безлімітні атракціони',
            'description' => 'Атракціони, які входять у вартість квитка.',
            'image' => 'home/hero.webp',
            'href' => '#unlimited',
        ],
        [
            'code' => 'workshops',
            'title' => 'Майстер-класи',
            'description' => 'Спробуй зробити власними руками мило, слайм, свічку, розфарбувати власну іграшку або навіть шопер.',
            'image' => 'home/workshops.webp',
            'href' => 'https://crazyland.ua/entertainments/maister-klasi',
        ],
        [
            'code' => 'services',
            'title' => 'Додаткові послуги',
            'description' => 'Ви можете залишити дитину під пильним наглядом наших досвідчених наставників та займатися своїми справами.',
            'image' => 'home/catalog/category-poslugi.webp',
            'href' => 'https://crazyland.ua/entertainments/poslugi',
        ],
        [
            'code' => 'shows',
            'title' => 'Шоу-програми',
            'description' => 'Замовляй шоу-програми — шалені Crazy Емоції. Срібна дискотека, неонове шоу, мильне шоу та багато інших розваг.',
            'image' => 'home/shows.webp',
            'href' => 'https://crazyland.ua/entertainments/sou-programi',
        ],
        [
            'code' => 'face-painting',
            'title' => 'Аквагрим',
            'description' => 'Перевтілення та зміна образів під тематику свята. Варіанти аквагрима можна вибрати за каталогом у майстра.',
            'image' => 'home/catalog/category-akvagrim.webp',
            'href' => 'https://crazyland.ua/entertainments/akvagrim',
        ],
        [
            'code' => 'paid-services',
            'title' => 'Платні послуги',
            'description' => 'Поринь та відчуй весь драйв віртуальної реальності.',
            'image' => 'home/catalog/category-platni-poslugi.webp',
            'href' => 'https://crazyland.ua/entertainments/platni-poslugi',
        ],
        [
            'code' => 'pinata',
            'title' => 'Піньята',
            'description' => 'Піньята — CrazyРозвага на свято!',
            'image' => 'home/catalog/category-pinyata.webp',
            'href' => 'https://crazyland.ua/entertainments/pinyata',
        ],
    ],
    'groups' => [
        [
            'code' => 'toddlers',
            'minimum_age' => 0,
            'maximum_age' => 5,
            'name' => 'Для малечі',
            'theme' => 'orange',
            'autoplay_delay' => 0,
            'note' => 'Безліміт на атракціони оплачується з 18 місяців обов’язково!',
            'activities' => [
                [
                    'title' => 'Мультимедійна кімната',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/multiediina-kimnata',
                    'image' => 'home/catalog/multiediina-kimnata.webp',
                ],
                [
                    'title' => 'Карусель',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/karusel1',
                    'image' => 'home/catalog/karusel1.webp',
                ],
                [
                    'title' => 'Батут для малечі',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/batut-dlia-maleci',
                    'image' => 'home/catalog/batut-dlia-maleci.webp',
                ],
                [
                    'title' => 'Аерохокей',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/aeroxokei',
                    'image' => 'home/catalog/aeroxokei.webp',
                ],
                [
                    'title' => 'Колотушка',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/kolotuska',
                    'image' => 'home/catalog/kolotuska.webp',
                ],
                [
                    'title' => 'Качалочка',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/kacalocka',
                    'image' => 'home/catalog/kacalocka.webp',
                ],
                [
                    'title' => 'Кінетичний пісок',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/kineticnii-pisok',
                    'image' => 'home/catalog/kineticnii-pisok.webp',
                ],
                [
                    'title' => 'Кульковий басейн',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/kulkovii-basei',
                    'image' => 'home/catalog/kulkovii-basei.webp',
                ],
            ],
        ],
        [
            'code' => 'children',
            'minimum_age' => 6,
            'maximum_age' => 16,
            'name' => 'Для дітвори',
            'theme' => 'pink',
            'autoplay_delay' => 5000,
            'note' => 'Безліміт на атракціони оплачується обов’язково',
            'activities' => [
                [
                    'title' => 'Ніндзя-парк',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/ninzia-park',
                    'image' => 'home/catalog/ninzia-park.webp',
                ],
                [
                    'title' => 'Аерохокей',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/aeroxokei-dlia-doroslix',
                    'image' => 'home/catalog/aeroxokei-dlia-doroslix.webp',
                ],
                [
                    'title' => 'Батут',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/batut',
                    'image' => 'home/catalog/batut.webp',
                ],
                [
                    'title' => 'Тюбінг',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/tiubing',
                    'image' => 'home/catalog/tiubing.webp',
                ],
                [
                    'title' => 'Надувний батут',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/naduvnii-batut',
                    'image' => 'home/catalog/naduvnii-batut.webp',
                ],
            ],
        ],
        [
            'code' => 'adults',
            'minimum_age' => 17,
            'maximum_age' => 99,
            'name' => 'Для дорослих',
            'theme' => 'blue',
            'autoplay_delay' => 5200,
            'note' => 'Батькам для користування безлімітними розвагами потрібно оплатити вхідний квиток.',
            'activities' => [
                [
                    'title' => 'Тюбінг',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/tiubing-2',
                    'image' => 'home/catalog/tiubing-2.webp',
                ],
                [
                    'title' => 'Баскетбол',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/basketbol',
                    'image' => 'home/catalog/basketbol.webp',
                ],
                [
                    'title' => 'Ролердром',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/roledrom-dlia-doroslix',
                    'image' => 'home/catalog/roledrom-dlia-doroslix.webp',
                ],
                [
                    'title' => 'Батут для дорослих',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/batut-dlia-doroslix',
                    'image' => 'home/catalog/batut-dlia-doroslix.webp',
                ],
                [
                    'title' => 'Лазертаг',
                    'href' => 'https://crazyland.ua/entertainments-bezlim/lazertag',
                    'image' => 'home/catalog/lazertag.webp',
                ],
            ],
        ],
    ],
];
