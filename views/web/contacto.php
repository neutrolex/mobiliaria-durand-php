<?php
$titulo = 'Contacto y cotizaciones | Mobiliaria Durand';
$descripcion = 'Pide tu cotización de muebles a medida en Lima por WhatsApp, teléfono o correo. Respondemos en menos de 24 horas hábiles.';
$scripts = ['js/contacto.js'];

$servicios = [
    'Equipamiento de oficina',
    'Mobiliario para restaurantes o tiendas',
    'Muebles para el hogar (cocinas, clósets)',
    'Estantería y almacenes',
    'Diseño 3D a medida',
    'Otro',
];

ob_start();
?>
<section class="contacto">
    <div class="contacto-datos">
        <h1>Pide tu cotización</h1>
        <p>Respondemos en menos de 24 horas hábiles. Si tienes fotos o planos, envíalos por WhatsApp.</p>
        <dl>
            <div><dt>WhatsApp</dt><dd><a target="_blank" rel="noopener noreferrer" href="<?= htmlspecialchars(whatsapp('Hola, quiero hacer una consulta.')) ?>"><?= EMPRESA_TELEFONO ?></a></dd></div>
            <div><dt>Teléfono</dt><dd><a href="tel:+<?= EMPRESA_WHATSAPP ?>"><?= EMPRESA_TELEFONO ?></a></dd></div>
            <div><dt>Correo</dt><dd><a href="mailto:<?= EMPRESA_CORREO ?>"><?= EMPRESA_CORREO ?></a></dd></div>
            <div><dt>Taller</dt><dd><?= EMPRESA_DIRECCION ?></dd></div>
        </dl>
    </div>

    <form class="formulario" id="formulario" data-numero="<?= EMPRESA_WHATSAPP ?>">
        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" autocomplete="name" maxlength="150" required>
        </div>
        <div class="campo">
            <label for="servicio">¿Qué necesitas? (opcional)</label>
            <select id="servicio" name="servicio">
                <option value="">Elige una opción</option>
                <?php foreach ($servicios as $servicio): ?>
                <option><?= $servicio ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="5" maxlength="1000" required aria-describedby="mensaje-ayuda"></textarea>
            <small id="mensaje-ayuda">Medidas aproximadas, distrito y para cuándo lo necesitas.</small>
        </div>
        <button type="submit" class="boton">Enviar por WhatsApp</button>
        <p class="nota">Se abrirá WhatsApp con tu mensaje escrito. Solo falta que lo envíes.</p>
        <noscript><p class="error">Activa JavaScript para usar el formulario, o escríbenos al <?= EMPRESA_TELEFONO ?>.</p></noscript>
    </form>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/base.php';
