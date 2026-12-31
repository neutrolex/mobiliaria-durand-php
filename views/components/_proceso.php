<?php
$pasos = [
    ['Medimos', 'Visitamos tu espacio, tomamos medidas y escuchamos qué necesitas.'],
    ['Diseñamos', 'Preparamos planos y una vista 3D. No cortamos nada hasta que la apruebes.'],
    ['Fabricamos', 'Cortamos, canteamos y ensamblamos en nuestro taller.'],
    ['Instalamos', 'Montamos el mueble en tu local o casa y dejamos todo limpio.'],
];
?>
<section class="proceso" id="proceso">
    <div class="proceso-interior">
        <h2>Cómo trabajamos</h2>
        <ol class="pasos">
            <?php foreach ($pasos as [$nombre, $detalle]): ?>
            <li>
                <h3><?= $nombre ?></h3>
                <p><?= $detalle ?></p>
            </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
