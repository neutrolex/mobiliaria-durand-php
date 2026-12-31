<?php
$servicios = [
    ['Oficinas', 'Estaciones de trabajo, escritorios y salas de reuniones a la medida de tu oficina y tu marca.', ['Escritorios gerenciales', 'Mesas de directorio', 'Estaciones modulares']],
    ['Restaurantes y tiendas', 'Bancos, taburetes y mesas fabricados en serie para restaurantes, cafeterías y negocios.', ['Bancos de metal y madera', 'Mesas de comedor', 'Implementación de locales']],
    ['Almacenes', 'Estantes metálicos o con acabado en melamina, pensados para resistir peso.', ['Estantes ranurados', 'Almacén pesado', 'Libreros y archivadores']],
    ['Hogares', 'Cocinas, clósets y muebles que aprovechan cada rincón de tu casa o departamento.', ['Cocinas', 'Clósets', 'Libreros y repisas']],
];
?>
<section class="seccion servicios" id="servicios">
    <div class="seccion-cabecera">
        <h2>Qué fabricamos</h2>
    </div>
    <div class="servicios-lista">
        <?php foreach ($servicios as [$nombre, $detalle, $ejemplos]): ?>
        <article class="servicio">
            <h3><?= $nombre ?></h3>
            <p><?= $detalle ?></p>
            <ul>
                <?php foreach ($ejemplos as $ejemplo): ?><li><?= $ejemplo ?></li><?php endforeach; ?>
            </ul>
        </article>
        <?php endforeach; ?>
    </div>
</section>
