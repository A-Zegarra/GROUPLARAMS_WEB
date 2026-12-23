<?php

/*
|--------------------------------------------------------------------------
| Contenido editable del sitio
|--------------------------------------------------------------------------
| Cada campo se puede editar desde Panel > Configuración. El valor "default"
| se usa mientras el campo no tenga un valor guardado en la base de datos.
*/

return [

    'groups' => [

        'general' => [
            'title' => 'Identidad de la empresa',
            'description' => 'Nombre, eslogan y logos que aparecen en toda la web.',
            'fields' => [
                'site_name' => ['label' => 'Nombre de la empresa', 'type' => 'text', 'default' => 'GROUP LARAMS'],
                'site_tagline' => ['label' => 'Descripción corta', 'type' => 'text', 'default' => 'Operador logístico'],
                'slogan' => ['label' => 'Eslogan principal', 'type' => 'text', 'default' => 'Conectamos mercados. Movemos negocios.'],
                'slogan_secondary' => ['label' => 'Eslogan secundario', 'type' => 'text', 'default' => 'Personas + Procesos + Tecnología'],
                'company_summary' => ['label' => 'Resumen de la empresa (pie de página)', 'type' => 'textarea', 'default' => 'Soluciones integrales de transporte de carga pesada nacional e internacional, reparto local y gestión logística entre Perú y Chile.'],
                'logo_icon' => ['label' => 'Símbolo del logo (solo el ícono LR)', 'type' => 'image', 'default' => null, 'help' => 'Se muestra en el menú junto al nombre. Si lo dejas vacío se usa el símbolo LR incluido en la web.'],
                'logo' => ['label' => 'Logo completo', 'type' => 'image', 'default' => null, 'help' => 'Se usa al compartir la web y en la pantalla de acceso. Recomendado PNG con fondo transparente.'],
                'logo_light' => ['label' => 'Logo para fondos oscuros (opcional)', 'type' => 'image', 'default' => null, 'help' => 'Versión blanca del logo para el pie de página.'],
            ],
        ],

        'contact' => [
            'title' => 'Datos de contacto',
            'description' => 'Teléfonos, correo, dirección y horario de atención.',
            'fields' => [
                'phone' => ['label' => 'Teléfono', 'type' => 'text', 'default' => '+51 990 211 357'],
                'whatsapp' => ['label' => 'WhatsApp (solo números, con código de país)', 'type' => 'text', 'default' => '51990211357', 'help' => 'Ejemplo: 51990211357. Activa el botón flotante de WhatsApp.'],
                'email' => ['label' => 'Correo', 'type' => 'email', 'default' => 'administracion@grouplarams.com'],
                'address' => ['label' => 'Dirección', 'type' => 'text', 'default' => 'Tacna, Perú'],
                'schedule' => ['label' => 'Horario', 'type' => 'text', 'default' => 'Lunes a sábado de 8:00 am a 6:00 pm'],
                'map_query' => ['label' => 'Ubicación para el mapa', 'type' => 'text', 'default' => 'Tacna, Perú', 'help' => 'Dirección o lugar que se mostrará en el mapa de la página de contacto.'],
            ],
        ],

        'social' => [
            'title' => 'Redes sociales',
            'description' => 'Deja vacío lo que no uses y no se mostrará.',
            'fields' => [
                'facebook' => ['label' => 'Facebook (URL)', 'type' => 'url', 'default' => null],
                'instagram' => ['label' => 'Instagram (URL)', 'type' => 'url', 'default' => null],
                'linkedin' => ['label' => 'LinkedIn (URL)', 'type' => 'url', 'default' => null],
                'tiktok' => ['label' => 'TikTok (URL)', 'type' => 'url', 'default' => null],
            ],
        ],

        'stats' => [
            'title' => 'Cifras destacadas',
            'description' => 'Los 4 indicadores animados de la página de inicio.',
            'fields' => [
                'stat_1_value' => ['label' => 'Cifra 1 - valor', 'type' => 'text', 'default' => '2'],
                'stat_1_label' => ['label' => 'Cifra 1 - texto', 'type' => 'text', 'default' => 'Países conectados'],
                'stat_2_value' => ['label' => 'Cifra 2 - valor', 'type' => 'text', 'default' => '3'],
                'stat_2_label' => ['label' => 'Cifra 2 - texto', 'type' => 'text', 'default' => 'Líneas de servicio'],
                'stat_3_value' => ['label' => 'Cifra 3 - valor', 'type' => 'text', 'default' => '6'],
                'stat_3_label' => ['label' => 'Cifra 3 - texto', 'type' => 'text', 'default' => 'Días de atención a la semana'],
                'stat_4_value' => ['label' => 'Cifra 4 - valor', 'type' => 'text', 'default' => '100%'],
                'stat_4_label' => ['label' => 'Cifra 4 - texto', 'type' => 'text', 'default' => 'Compromiso con tu carga'],
            ],
        ],

        'texts' => [
            'title' => 'Textos de la web',
            'description' => 'Frases cortas que aparecen en distintas partes del sitio. En las listas, escribe un elemento por línea.',
            'fields' => [
                'hero_badges' => ['label' => 'Inicio · etiquetas bajo el título (una por línea)', 'type' => 'textarea', 'default' => "Nacional e internacional\nCarga pesada\nReparto local"],
                'quick_quote_title' => ['label' => 'Inicio · título de la cotización rápida', 'type' => 'text', 'default' => 'Cotización rápida'],
                'quick_quote_text' => ['label' => 'Inicio · texto de la cotización rápida', 'type' => 'text', 'default' => 'Respuesta en el menor tiempo posible'],
                'intro_badge_label' => ['label' => 'Inicio · tarjeta flotante (texto pequeño)', 'type' => 'text', 'default' => 'Corredor'],
                'intro_badge_value' => ['label' => 'Inicio · tarjeta flotante (texto grande)', 'type' => 'text', 'default' => 'Perú ⇄ Chile'],
                'intro_checklist' => ['label' => 'Inicio · lista de puntos de la empresa (uno por línea)', 'type' => 'textarea', 'default' => "Carga pesada y sobredimensionada\nTransporte internacional\nReparto y distribución local\nGestión documental"],
                'services_eyebrow' => ['label' => 'Inicio · texto pequeño de servicios', 'type' => 'text', 'default' => 'Servicios'],
                'services_title' => ['label' => 'Inicio · título de servicios', 'type' => 'text', 'default' => 'Soluciones de transporte para cada tipo de carga'],
                'fleet_title' => ['label' => 'Inicio · título de la flota', 'type' => 'text', 'default' => 'Unidades preparadas para tu operación'],
                'coverage_status' => ['label' => 'Mapa · estado', 'type' => 'text', 'default' => 'Operación activa'],
                'coverage_days' => ['label' => 'Mapa · días', 'type' => 'text', 'default' => 'Lun – Sáb'],
                'service_features' => ['label' => 'Detalle de servicio · ventajas (una por línea)', 'type' => 'textarea', 'default' => "Carga segura\nRutas planificadas\nCumplimiento de plazos"],
                'quote_benefits' => ['label' => 'Cotizar · ¿por qué cotizar con nosotros? (uno por línea)', 'type' => 'textarea', 'default' => "Respuesta rápida y personalizada\nExperiencia en el corredor Perú – Chile\nUnidades para carga pesada\nSeguimiento durante todo el viaje"],
                'contact_text' => ['label' => 'Contacto · texto de introducción', 'type' => 'textarea', 'default' => 'Déjanos tu mensaje y nuestro equipo te responderá a la brevedad. Si necesitas un precio para tu carga, usa nuestro cotizador.'],
                'about_gallery_title' => ['label' => 'Conócenos · título de la galería', 'type' => 'text', 'default' => 'Nuestra operación en imágenes'],
                'fleet_gallery_title' => ['label' => 'Flota · título de la galería', 'type' => 'text', 'default' => 'Nuestras unidades trabajando'],
            ],
        ],

        'about' => [
            'title' => 'Misión, visión y valores',
            'description' => 'Contenido institucional de la página Conócenos.',
            'fields' => [
                'mission' => ['label' => 'Misión', 'type' => 'textarea', 'default' => 'Ofrecer soluciones logísticas integrales de primera calidad, reconocidos por su mejora continua en un ambiente de trabajo seguro.'],
                'vision' => ['label' => 'Visión', 'type' => 'textarea', 'default' => 'Ser una empresa líder a escala nacional e internacional, reconocidos por la capacidad del equipo de trabajo y por su excelencia operativa en soluciones logísticas integrales.'],
                'values' => ['label' => 'Valores (uno por línea)', 'type' => 'textarea', 'default' => "Seguridad\nCompromiso\nPuntualidad\nTransparencia\nMejora continua"],
            ],
        ],

    ],

    /*
    | Nombres de las páginas del sitio (para portadas y secciones).
    */
    'pages' => [
        'home' => ['label' => 'Inicio', 'route' => 'home'],
        'about' => ['label' => 'Conócenos', 'route' => 'about'],
        'services' => ['label' => 'Servicios', 'route' => 'services'],
        'fleet' => ['label' => 'Flota', 'route' => 'fleet'],
        'contact' => ['label' => 'Contacto', 'route' => 'contact'],
        'quote' => ['label' => 'Cotizar', 'route' => 'quote'],
    ],

    /*
    | Iconos disponibles para los servicios y la flota.
    */
    'icons' => [
        'truck' => 'Camión',
        'globe' => 'Internacional',
        'route' => 'Ruta',
        'box' => 'Paquete / reparto',
        'document' => 'Documentos',
        'warehouse' => 'Almacén',
        'crane' => 'Carga pesada',
        'shield' => 'Seguridad',
        'clock' => 'Puntualidad',
    ],

    /*
    | Estados de una solicitud de cotización.
    */
    'quote_statuses' => [
        'nuevo' => 'Nuevo',
        'en_proceso' => 'En proceso',
        'cotizado' => 'Cotizado',
        'cerrado' => 'Cerrado',
        'descartado' => 'Descartado',
    ],

    'quote_services' => [
        'internacional' => 'Transporte internacional (Perú – Chile)',
        'nacional' => 'Transporte nacional de carga pesada',
        'reparto' => 'Reparto y distribución local',
        'logistica' => 'Gestión logística y documental',
        'otro' => 'Otro / no estoy seguro',
    ],

];
