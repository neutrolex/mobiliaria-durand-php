<?php
$titulo = 'Página no encontrada | Mobiliaria Durand';
$sin_indexar = true;
ob_start();
?>
<section class="aviso">
    <h1>No encontramos esta página</h1>
    <p>Puede que el enlace esté mal escrito o que la página ya no exista.</p>
    <a href="<?= url('home') ?>" class="boton">Ir al inicio</a>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/layouts/base.php';
