<?php
// Genera en dist/ la versión estática que se publica en GitHub Pages.
// Uso: php bin/build-static.php [ruta-base] [url-completa]
// Ej.: php bin/build-static.php /mobiliaria-durand-php https://usuario.github.io/mobiliaria-durand-php

if (PHP_SAPI !== 'cli') {
    exit(1);
}

define('SITIO_ESTATICO', true);
define('BASE_URL', rtrim($argv[1] ?? '', '/'));
define('SITIO_URL', rtrim($argv[2] ?? '', '/'));

require __DIR__ . '/../config.php';
require __DIR__ . '/../helpers/funciones.php';

// Un aviso de PHP no debe acabar dentro del HTML publicado
set_error_handler(static function (int $nivel, string $mensaje, string $archivo, int $linea): never {
    throw new ErrorException($mensaje, 0, $nivel, $archivo, $linea);
});

const DESTINO = BASE_PATH . '/dist';

function guardar(string $ruta, string $contenido): void
{
    $archivo = DESTINO . '/' . $ruta;
    if (!is_dir(dirname($archivo))) {
        mkdir(dirname($archivo), 0755, true);
    }
    file_put_contents($archivo, $contenido);
    echo "  {$ruta}\n";
}

$paginas = ['index.html' => 'web/index', 'contacto/index.html' => 'web/contacto', '404.html' => '404'];
foreach ($paginas as $ruta => $vista) {
    ob_start();
    renderVista($vista);
    guardar($ruta, ob_get_clean());
}

// Solo se copia public/: nada de config, admin ni código PHP
$origen = BASE_PATH . '/public';
$archivos = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($origen, FilesystemIterator::SKIP_DOTS));
foreach ($archivos as $archivo) {
    $relativa = str_replace('\\', '/', substr($archivo->getPathname(), strlen($origen) + 1));
    guardar('public/' . $relativa, file_get_contents($archivo->getPathname()));
}

guardar('.nojekyll', '');
