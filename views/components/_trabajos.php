<?php
$trabajos = [
    ['oficina-escritorios', 1024, 768, 'Oficina en U', 'Escritorios corridos, repisas y muebles altos de melamina blanca.', 'Oficina con escritorios blancos en U, muebles altos y cuatro sillas frente a un ventanal'],
    ['mesa-directorio', 1024, 768, 'Mesa de directorio', 'Tablero oscuro con pasacables central, recién instalada.', 'Mesa de directorio de melamina oscura con sillas todavía embaladas'],
    ['comedor-oficina', 1024, 768, 'Comedor de oficina', 'Mesa redonda, sillas de metal y muebles bajos.', 'Mesa redonda blanca con cuatro sillas metálicas junto a muebles bajos blancos'],
    ['taburetes-mesas', 1024, 768, 'Taburetes y mesas en serie', 'Bancos regulables de metal, listos para entregar.', 'Lote de taburetes blancos de metal apilados junto a mesas de trabajo'],
    ['estanteria-metalica', 768, 1024, 'Estantería metálica', 'Estantes ranurados para almacén.', 'Estantes metálicos grises de seis niveles en un almacén'],
];
?>
<section class="seccion trabajos" id="trabajos">
    <div class="seccion-cabecera">
        <h2>Trabajos que ya entregamos</h2>
        <p>Fotos de nuestras entregas. Algunas sillas todavía llevan el embalaje.</p>
    </div>
    <div class="trabajos-lista">
        <?php foreach ($trabajos as [$archivo, $ancho, $alto, $nombre, $detalle, $alt]): ?>
        <figure class="trabajo trabajo-<?= $archivo ?>">
            <a href="<?= staticUrl("img/{$archivo}-1024.webp") ?>" class="trabajo-foto" aria-label="Ampliar foto: <?= $nombre ?>">
                <img src="<?= staticUrl("img/{$archivo}-640.webp") ?>"
                    srcset="<?= staticUrl("img/{$archivo}-640.webp") ?> 640w, <?= staticUrl("img/{$archivo}-1024.webp") ?> <?= $ancho ?>w"
                    sizes="(max-width: 760px) 92vw, 50vw" width="<?= $ancho ?>" height="<?= $alto ?>" alt="<?= $alt ?>" loading="lazy">
            </a>
            <figcaption><strong><?= $nombre ?></strong> <?= $detalle ?></figcaption>
        </figure>
        <?php endforeach; ?>
    </div>
    <dialog class="visor" id="visor" aria-label="Foto ampliada">
        <img alt="">
        <form method="dialog"><button class="boton boton-claro">Cerrar foto</button></form>
    </dialog>
</section>
