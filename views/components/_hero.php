<?php
// Configurador: los límites de medidas de cada mueble están en public/js/configurador.js
$acabados = [
    'blanco'   => ['Blanco', '#f1f1ec'],
    'grafito'  => ['Grafito', '#50565a'],
    'roble'    => ['Roble', '#c8a273'],
    'nogal'    => ['Nogal', '#6b4936'],
    'petroleo' => ['Verde petróleo', '#1f5a5e'],
];
?>
<section class="configurador" id="configurador" aria-labelledby="titulo-principal">
    <div class="configurador-intro">
        <p class="lema"><?= EMPRESA_LEMA ?></p>
        <h1 id="titulo-principal">Muebles de melamina a la medida de tu espacio</h1>
        <p>Ajusta las medidas, elige el acabado y pide tu cotización. Fabricamos en Lima para oficinas, negocios y hogares.</p>
    </div>

    <div class="escena" id="escena">
        <img class="escena-respaldo" src="<?= staticUrl('img/oficina-escritorios-1024.webp') ?>" width="1024" height="768"
            alt="Oficina con escritorios corridos y muebles altos de melamina blanca" fetchpriority="high">
        <div class="escena-lienzo" id="escena-lienzo"></div>
        <p class="escena-ayuda" id="escena-ayuda" hidden>Arrastra para girar el mueble</p>
    </div>

    <form class="controles" id="controles">
        <fieldset class="tipos">
            <legend>Mueble</legend>
            <div class="tipos-opciones">
                <label><input type="radio" name="tipo" value="librero" checked><span>Librero</span></label>
                <label><input type="radio" name="tipo" value="escritorio"><span>Escritorio</span></label>
                <label><input type="radio" name="tipo" value="closet"><span>Clóset</span></label>
            </div>
        </fieldset>

        <?php foreach ([
            ['ancho', 'Ancho', 40, 240, 120, 5, 'cm'],
            ['alto', 'Alto', 60, 240, 180, 5, 'cm'],
            ['fondo', 'Fondo', 20, 60, 30, 5, 'cm'],
            ['divisiones', 'Repisas', 1, 7, 4, 1, ''],
        ] as [$id, $etiqueta, $min, $max, $valor, $paso, $unidad]): ?>
        <div class="medida">
            <label for="<?= $id ?>" id="<?= $id ?>-etiqueta"><?= $etiqueta ?></label>
            <input type="range" id="<?= $id ?>" name="<?= $id ?>" min="<?= $min ?>" max="<?= $max ?>" step="<?= $paso ?>" value="<?= $valor ?>">
            <output for="<?= $id ?>" id="<?= $id ?>-valor"><?= trim("$valor $unidad") ?></output>
        </div>
        <?php endforeach; ?>

        <fieldset class="acabados">
            <legend>Acabado: <span id="acabado-nombre">Roble</span></legend>
            <div class="acabados-opciones">
                <?php foreach ($acabados as $clave => [$nombre, $color]): ?>
                <label title="<?= $nombre ?>">
                    <input type="radio" name="acabado" value="<?= $clave ?>" data-nombre="<?= $nombre ?>" data-color="<?= $color ?>"<?= $clave === 'roble' ? ' checked' : '' ?>>
                    <span style="background:<?= $color ?>"></span>
                    <span class="solo-lector"><?= $nombre ?></span>
                </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <a class="boton" id="cotizar" target="_blank" rel="noopener noreferrer"
            data-numero="<?= EMPRESA_WHATSAPP ?>"
            href="<?= htmlspecialchars(whatsapp('Hola, quiero cotizar un mueble de melamina a medida.')) ?>">Cotizar este mueble por WhatsApp</a>
        <p class="nota">Vista referencial. Confirmamos medidas y tono contigo antes de fabricar.</p>
    </form>
</section>
