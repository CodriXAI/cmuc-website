<?php
/**
 * Punto de entrada de la vista principal del CMUC.
 *
 * - Para editar textos, fotos, PDFs o links: ir a /data/content.php
 * - Para editar la estructura HTML de una sección: ir a /templates/sections/ o /templates/layout/
 * - El orden de los `require` de abajo define el orden en que aparecen las secciones en pantalla.
 */

$content = require dirname(__DIR__) . '/data/content.php';

if (!function_exists('e')) {
    function e(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

/** 
 * Orden del sitio web con sus diferentes componentes.
 * Para cambiar el orden, simplemente reordena las líneas de require según tus necesidades.
 */ 

require __DIR__ . '/layout/head.php';
require __DIR__ . '/layout/navbar.php';
require __DIR__ . '/sections/hero.php';
require __DIR__ . '/sections/galerias.php';
require __DIR__ . '/sections/colegio.php';
require __DIR__ . '/layout/footer.php';