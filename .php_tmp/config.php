<?php
// Ajusta estos datos a tu equipo y a tu tienda.
return [
    // Base de datos (XAMPP por defecto)
    'host' => 'localhost',
    'name' => 'hoshidream',
    'user' => 'root',
    'pass' => '',

    // Datos de la tienda (aparecen en el pie de página, el mapa y WhatsApp)
    'store' => [
        'name'     => 'Hoshi Dream',
        'address'  => 'Calle Pedro Parga 123, Centro, Aguascalientes, Ags.',
        'phone'    => '449 439 6473',
        'whatsapp' => '524494396473',          // con lada del país, sin + ni espacios
        'email'    => 'lunaelena3456@gmail.com',
        'lat'      => 21.8853,                  // cambia por las coordenadas reales de tu tienda
        'lng'      => -102.2916,                // (en Google Maps: clic derecho > copiar coordenadas)
        'hours'    => [
            'Lunes a viernes' => '10:00 – 21:00',
            'Sábados'         => '11:00 – 22:00',
            'Domingos'        => '11:00 – 21:00',
        ],
    ],

    // Acceso al panel de administración (admin.php). CÁMBIALO.
    'admin' => ['user' => 'admin', 'pass' => 'hoshi2026'],
];