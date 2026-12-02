<?php
// Configuración de AoiParadise.
//
// Para personalizarla copia este archivo como  config/config.php  y edita los valores.
// config/config.php está en .gitignore: nunca se sube a GitHub (ahí van tus datos reales).
// Si config.php no existe, la aplicación usa estos valores de ejemplo (sirven para XAMPP).
return [
    'base_datos' => [
        'servidor' => 'localhost',
        'usuario'  => 'root',          // usuario por defecto de XAMPP
        'clave'    => '',              // XAMPP trae root sin contraseña
        'nombre'   => 'aoipadarise',
    ],

    'contacto' => [
        'correo'   => 'aoiparadisetiendaanime@gmail.com',
        // Número de WhatsApp con código de país y sin "+" ni espacios (ejemplo: 59170000000)
        'whatsapp' => '59100000000',
    ],
];
