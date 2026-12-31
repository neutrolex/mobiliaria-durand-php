<?php
$titulo = 'Muebles de melamina a medida en Lima | Mobiliaria Durand';
$descripcion = 'Fabricamos e instalamos muebles de melamina y metal a medida para oficinas, negocios y hogares en Lima. Arma tu mueble en 3D y cotiza por WhatsApp.';
$scripts = ['js/configurador.js', 'js/trabajos.js'];

ob_start();
foreach (['hero', 'trabajos', 'servicios', 'proceso', 'nosotros', 'cta'] as $componente) {
    include __DIR__ . "/../components/_{$componente}.php";
}
$content = ob_get_clean();

include __DIR__ . '/../layouts/base.php';
