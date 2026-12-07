<?php
/**
 * Archivo central de contenido del sitio del CMUC.
 * Modificando este archivo podés actualizar textos, fotos, PDFs, redes y WhatsApp
 * sin tocar el HTML ni el CSS.
 *
 * Recomendación para fotos nuevas: formato .webp, ancho máximo 1600px, calidad ~80%.
 */

return [
    'site' => [
        'lang'        => 'es-AR',
        'title'       => 'Colegio Mayor Universitario de Córdoba',
        'description' => 'Colegio Mayor Universitario de Córdoba (CMUC). Estudio, Colaboración e Integración.',
        'favicon'     => '/static/img/portfolio/cmuc_blanco_nobg.png',
    ],
    'nav' => [
        'brand' => 'Nuestra Casa',
        'links' => [
            ['label' => 'Galerías', 'href' => '#portfolio'],
            ['label' => 'Colegio',  'href' => '#about'],
        ],
    ],
    'hero' => [
        'background' => '/static/fondo.webp',
        'logo'       => '/static/img/portfolio/cmuc_blanco_nobg.png',
        'logo_alt'   => 'CMUC Logo',
        'title'      => 'Colegio Mayor Universitario de Córdoba',
        'subtitle'   => 'Estudio - Colaboración - Integración',
    ],
    'galerias' => [
        [
            'id'          => 'modalCasa',
            'carousel_id' => 'carouselCasa',
            'inner_class' => 'fotoscasa',
            'title'       => 'Casa',
            'cover'       => '/static/img/cmuc/varios/frente.webp',
            'cover_alt'   => 'Frente del CMUC',
            'description' => 'Imágenes de nuestro hogar en la actualidad.',
            'images'      => [
                ['src' => '/static/img/cmuc/casa/casa1.webp', 'alt' => 'Instalaciones del CMUC - Foto 1'],
                ['src' => '/static/img/cmuc/casa/casa2.webp', 'alt' => 'Instalaciones del CMUC - Foto 2'],
                ['src' => '/static/img/cmuc/casa/casa3.webp', 'alt' => 'Instalaciones del CMUC - Foto 3'],
                ['src' => '/static/img/cmuc/casa/casa4.webp', 'alt' => 'Instalaciones del CMUC - Foto 4'],
                ['src' => '/static/img/cmuc/casa/casa5.webp', 'alt' => 'Instalaciones del CMUC - Foto 5'],
            ],
        ],
        [
            'id'          => 'modalIntendencia',
            'carousel_id' => 'carouselActividades',
            'inner_class' => 'actividades',
            'title'       => 'Actividades',
            'cover'       => '/static/img/cmuc/eventos/misaborda.webp',
            'cover_alt'   => 'Misa Bordagaray',
            'description' => 'Imágenes de los días donde pintamos todo el patio de Laprida 37, arreglamos los peldaños de una escalera e hicimos el revestimiento de una mesada. Este evento se realiza 2 veces por año, tiene como fin mejorar las instalaciones y darle mantenimiento a la casa. Participamos todos los miembros del colegio.',
            'images'      => [
                ['src' => '/static/img/cmuc/eventos/charla.webp',      'alt' => 'Charla en el CMUC'],
                ['src' => '/static/img/cmuc/eventos/misaborda.webp',   'alt' => 'Misa Padre Bordagaray'],
                ['src' => '/static/img/cmuc/eventos/misaborda2.webp',  'alt' => 'Misa Padre Bordagaray - Comunidad'],
                ['src' => '/static/img/cmuc/eventos/locro.webp',       'alt' => 'Locro del colegio'],
                ['src' => '/static/img/cmuc/eventos/empanadas.webp',   'alt' => 'Jornada de empanadas'],
                ['src' => '/static/img/cmuc/eventos/intendencia.webp', 'alt' => 'Jornada de intendencia'],
            ],
        ],
        [
            'id'          => 'modalConvivencia',
            'carousel_id' => 'carouselCamadas',
            'inner_class' => 'fotoscamada',
            'title'       => 'Camadas',
            'cover'       => '/static/img/cmuc/varios/fogata.webp',
            'cover_alt'   => 'Actividades de convivencia',
            'description' => 'Durante un fin de semana, cada camada de ingresantes recibe su bienvenida al colegio de parte de sus compañeros. Gran momento para reforzar lazos de camaradería, distenderse y renovar la energía para arrancar el año.',
            'images'      => [
                ['src' => '/static/img/cmuc/camadas/CAMADA2017.webp', 'alt' => 'Camada 2017'],
                ['src' => '/static/img/cmuc/camadas/CAMADA2018.webp', 'alt' => 'Camada 2018'],
                ['src' => '/static/img/cmuc/camadas/CAMADA2019.webp', 'alt' => 'Camada 2019'],
                ['src' => '/static/img/cmuc/camadas/CAMADA2022.webp', 'alt' => 'Camada 2022'],
                ['src' => '/static/img/cmuc/camadas/CAMADA2023.webp', 'alt' => 'Camada 2023'],
                ['src' => '/static/img/cmuc/camadas/CAMADA2024.webp', 'alt' => 'Camada 2024'],
                ['src' => '/static/img/cmuc/camadas/CAMADA2025.webp', 'alt' => 'Camada 2025'],
            ],
        ],
    ],
    'colegio' => [
        'title' => 'Colegio',
        'organigrama' => [
            'label' => 'Organigrama',
            'href'  => '/static/assets/organigrama.pdf',
            'icon'  => 'fas fa-users',
        ],
        'paragraphs' => [
            'Fundado en la década del 50 por el monseñor Eladio Bordagaray, su propósito era albergar a estudiantes procedentes de todo el país, que venían en busca de realizar sus sueños de un futuro mejor; en formación, ética y profesionalismo.',
            'En sus comienzos fueron más de treinta colegios distribuidos por los distintos barrios de la ciudad. Actualmente se encuentran funcionando solo dos, situados en el barrio Nueva Córdoba, que continúan su noble misión.',
            'Esta institución sin fines de lucro se rige bajo tres pilares: Colaboración, Estudio e Integración, heredando los ideales de aquel cura que buscaba crear una escuela formadora de hombres líderes para cada universitario que aquí llegara.',
        ],
        'documents' => [
            [
                'label' => 'Carta de Bordagaray',
                'href'  => '/static/assets/Carta Padre Bordagaray.pdf',
                'icon'  => 'fas fa-feather-alt',
            ],
            [
                'label' => 'Biografía de Bordagaray',
                'href'  => '/static/assets/Biografía Padre Bordagaray.pdf',
                'icon'  => 'fas fa-cross',
            ],
        ],
    ],
    'footer' => [
        'ubicacion' => [
            'title'   => 'Ubicación',
            'lines'   => ['Laprida 30/37', 'Nueva Córdoba, Córdoba'],
            'map_url' => 'https://goo.gl/maps/Zz4CPdUspJrq1tdJ9',
        ],
        'redes' => [
            'title' => 'Nuestras redes!',
            'links' => [
                [
                    'label' => 'Facebook',
                    'href'  => 'https://www.facebook.com/colegiomayorcba/',
                    'icon'  => 'fab fa-fw fa-facebook-f',
                ],
                [
                    'label' => 'Instagram',
                    'href'  => 'https://www.instagram.com/cmuc.cordoba/',
                    'icon'  => 'fab fa-fw fa-instagram',
                ],
            ],
        ],
        'frase' => [
            'title'  => 'CMUQUEÑO!',
            'lines'  => ['"No te conformes con ser bueno', '¡Sé santo!"'],
            'author' => 'Padre Eladio Bordagaray',
        ],
        'copyright' => 'Copyright © Departamento de Redes ' . date('Y'),
    ],
    'contacto' => [
        'whatsapp_url' => 'https://wa.me/5492657625780?text=Hola%20quisiera%20hacer%20una%20consulta',
    ],
];