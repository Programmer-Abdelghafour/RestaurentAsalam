<?php

return [
    'reservation' => [
        'min_guests' => 1,
        'max_guests' => 12,
        'max_days_ahead' => 90,
        'time_slots' => [
            'Déjeuner' => ['12:00', '12:30', '13:00', '13:30', '14:00', '14:30'],
            'Dîner' => ['19:00', '19:30', '20:00', '20:30', '21:00', '21:30', '22:00', '22:30'],
        ],
    ],

    'defaults' => [
        'name' => 'Le Goût Royal',
        'tagline' => 'Cuisine française & marocaine',
        'about' => "Niché au cœur de l'Hivernage, Le Goût Royal marie l'élégance de la gastronomie française aux parfums envoûtants du Maroc. Chaque assiette raconte une histoire : celle de produits d'exception, de savoir-faire transmis et d'une hospitalité marrakchie inégalée.",
        'phone' => '+212 5 24 43 21 87',
        'whatsapp' => '+212 6 61 23 45 67',
        'email' => 'contact@legoutroyal.ma',
        'address' => '12 Avenue Echouhada, Hivernage',
        'city' => 'Marrakech 40000, Maroc',
        'hours_weekdays' => '12:00 – 15:00 · 19:00 – 23:30',
        'hours_weekend' => '12:00 – 16:00 · 19:00 – 00:30',
        'closed_note' => 'Ouvert 7 jours sur 7',
        'map_query' => 'Avenue Echouhada, Hivernage, Marrakech',
        'instagram' => 'https://instagram.com/legoutroyal',
        'facebook' => 'https://facebook.com/legoutroyal',
        'tiktok' => 'https://tiktok.com/@legoutroyal',
        'tripadvisor' => 'https://tripadvisor.com',
    ],

    'category_icons' => [
        'entrees' => 'salad',
        'plats-principaux' => 'utensils',
        'grillades' => 'flame',
        'specialites-marocaines' => 'soup',
        'desserts' => 'cake',
        'boissons' => 'coffee',
    ],

    'testimonials' => [
        ['name' => 'Sofia Benjelloun', 'origin' => 'Casablanca', 'rating' => 5, 'text' => 'Un dîner absolument magique. Le tajine d\'agneau aux pruneaux est le meilleur que j\'aie goûté, et le service est d\'une élégance rare.'],
        ['name' => 'Julien Moreau', 'origin' => 'Paris', 'rating' => 5, 'text' => 'La rencontre parfaite entre la France et le Maroc. Cadre somptueux, filet de bar divin et une équipe aux petits soins. Une adresse incontournable à Marrakech.'],
        ['name' => 'Amina El Idrissi', 'origin' => 'Rabat', 'rating' => 5, 'text' => 'Nous avons célébré notre anniversaire de mariage ici : décoration, attentions, desserts… tout était parfait. Merci à toute l\'équipe !'],
        ['name' => 'Oliver Grant', 'origin' => 'London', 'rating' => 5, 'text' => 'Stunning atmosphere and impeccable food. The couscous royal and the cocktail signature were unforgettable. Best evening of our trip.'],
    ],
];
