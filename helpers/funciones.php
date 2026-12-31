<?php
// Funciones que usan las vistas

/** Muestra views/$vista.php */
function renderVista(string $vista): void
{
    include BASE_PATH . '/views/' . $vista . '.php';
}

/** Dirección de una página del sitio */
function url(string $pagina): string
{
    return BASE_URL . ['home' => '/', 'contacto' => '/contacto/'][$pagina];
}

/** Dirección de un archivo de public/, con su huella para que el navegador note los cambios */
function staticUrl(string $ruta): string
{
    return STATIC_URL . "/{$ruta}?v=" . substr(md5_file(BASE_PATH . '/public/' . $ruta), 0, 8);
}

/** Enlace de WhatsApp con el mensaje ya escrito */
function whatsapp(string $mensaje): string
{
    return 'https://wa.me/' . EMPRESA_WHATSAPP . '?text=' . rawurlencode($mensaje);
}
