<?php
$titulo = 'Contacto y cotizaciones | Mobiliaria Durand';
$descripcion = 'Pide tu cotización de muebles a medida en Lima por WhatsApp, teléfono o correo. Respondemos en menos de 24 horas hábiles.';
$scripts = SITIO_ESTATICO ? ['js/contacto.js'] : [];

$datos = $datos ?? [];
$valor = static fn (string $campo): string => htmlspecialchars($datos[$campo] ?? '');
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

    <?php if (!empty($mensaje_enviado)): ?>
    <div class="formulario" role="status">
        <h2>Recibimos tu consulta</h2>
        <p>Un asesor te escribirá en menos de 24 horas hábiles.</p>
        <a href="<?= url('home') ?>" class="boton">Volver al inicio</a>
    </div>
    <?php else: ?>
    <form class="formulario" id="formulario" method="POST" action="<?= url('contacto') ?>"<?= SITIO_ESTATICO ? ' data-numero="' . EMPRESA_WHATSAPP . '"' : '' ?>>
        <?php if (!empty($error_formulario)): ?>
        <p class="error" role="alert"><?= htmlspecialchars($error_formulario) ?></p>
        <?php endif; ?>
        <?php if (!SITIO_ESTATICO): ?>
        <?= csrfField() ?>
        <div class="trampa" aria-hidden="true"><label>No llenar <input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label></div>
        <?php endif; ?>

        <div class="campo">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" name="nombre" autocomplete="name" maxlength="150" required value="<?= $valor('nombre') ?>">
        </div>
        <?php if (!SITIO_ESTATICO): // por WhatsApp ya llega el número y no hace falta el correo ?>
        <div class="campo">
            <label for="email">Correo</label>
            <input type="email" id="email" name="email" autocomplete="email" maxlength="254" required value="<?= $valor('email') ?>">
        </div>
        <div class="campo">
            <label for="telefono">Teléfono (opcional)</label>
            <input type="tel" id="telefono" name="telefono" autocomplete="tel" maxlength="20" value="<?= $valor('telefono') ?>">
        </div>
        <?php endif; ?>
        <div class="campo">
            <label for="servicio">¿Qué necesitas? (opcional)</label>
            <select id="servicio" name="servicio">
                <option value="">Elige una opción</option>
                <?php foreach ($servicios as $servicio): ?>
                <option<?= ($datos['servicio'] ?? '') === $servicio ? ' selected' : '' ?>><?= $servicio ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="campo">
            <label for="mensaje">Mensaje</label>
            <textarea id="mensaje" name="mensaje" rows="5" maxlength="<?= SITIO_ESTATICO ? 1000 : 5000 ?>" required aria-describedby="mensaje-ayuda"><?= $valor('mensaje') ?></textarea>
            <small id="mensaje-ayuda">Medidas aproximadas, distrito y para cuándo lo necesitas.</small>
        </div>
        <?php if (SITIO_ESTATICO): ?>
        <button type="submit" class="boton">Enviar por WhatsApp</button>
        <p class="nota">Se abrirá WhatsApp con tu mensaje escrito. Solo falta que lo envíes.</p>
        <noscript><p class="error">Activa JavaScript para usar el formulario, o escríbenos al <?= EMPRESA_TELEFONO ?>.</p></noscript>
        <?php else: ?>
        <button type="submit" class="boton">Enviar consulta</button>
        <?php endif; ?>
    </form>
    <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/base.php';
