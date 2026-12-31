<?php
// Textos e íconos institucionales de la marca
$cifras = [['10+', 'años de experiencia'], ['150+', 'proyectos ejecutados'], ['300+', 'muebles entregados']];
$valores = [
    ['Puntualidad', 'Acordamos una fecha de entrega y trabajamos para cumplirla.', 'M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z'],
    ['Calidad', 'Usamos planchas de melamina y tableros MDF seleccionados.', 'M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z'],
    ['Durabilidad', 'Ensamblamos cada mueble para que siga firme con los años.', 'M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'],
    ['Precisión', 'Cada corte y perforación sigue el diseño que aprobaste.', 'M9 21c0 .55.45 1 1 1h4c.55 0 1-.45 1-1v-1H9v1zm3-19C8.14 2 5 5.14 5 9c0 2.38 1.19 4.47 3 5.74V17c0 .55.45 1 1 1h6c.55 0 1-.45 1-1v-2.26c1.81-1.27 3-3.36 3-5.74 0-3.86-3.14-7-7-7zm2.85 11.1l-.85.6V16h-4v-1.3l-.85-.6C7.8 13.16 7 11.16 7 9c0-2.76 2.24-5 5-5s5 2.24 5 5c0 2.16-.8 4.16-2.15 5.1z'],
];
?>
<section class="institucional" id="nosotros">
    <div class="seccion">
        <div class="nosotros">
            <h2>Empresa peruana dedicada a la fabricación de muebles</h2>
            <div class="nosotros-texto">
                <p>Mobiliaria Durand S.A.C. diseña y fabrica muebles de melamina a medida para empresas, negocios y hogares.</p>
                <p>Nuestros técnicos se encargan también del armado y la instalación, para que cada escritorio, estante o mesa quede firme desde el primer día.</p>
            </div>
        </div>

        <ul class="cifras">
            <?php foreach ($cifras as [$numero, $texto]): ?>
            <li><strong><?= $numero ?></strong> <?= $texto ?></li>
            <?php endforeach; ?>
        </ul>

        <div class="proposito">
            <div>
                <h3>Misión</h3>
                <p>Brindar soluciones mobiliarias que combinen funcionalidad, ergonomía y estética, optimizando los espacios y la productividad de nuestros clientes.</p>
            </div>
            <div>
                <h3>Visión</h3>
                <p>Ser el mayor referente nacional en la manufactura de melamina, destacando por nuestra puntualidad y solidez.</p>
            </div>
        </div>

        <h3 class="valores-titulo">Nuestros valores</h3>
        <ul class="valores">
            <?php foreach ($valores as [$nombre, $detalle, $icono]): ?>
            <li>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="<?= $icono ?>"/></svg>
                <h4><?= $nombre ?></h4>
                <p><?= $detalle ?></p>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
