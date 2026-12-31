<?php
// Layout base. Cada vista define $titulo, $content y, si quiere, $descripcion, $scripts y $sin_indexar.
$descripcion = $descripcion ?? 'Muebles de melamina y metal a medida en Lima.';
$enlaces = [
    '#trabajos'  => 'Trabajos',
    '#servicios' => 'Qué fabricamos',
    '#proceso'   => 'Cómo trabajamos',
    '#nosotros'  => 'Nosotros',
];
?>
<!DOCTYPE html>
<html lang="es-PE">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo ?? 'Mobiliaria Durand') ?></title>
    <meta name="description" content="<?= htmlspecialchars($descripcion) ?>">
    <meta name="theme-color" content="#f6efe8">
    <?php if (!empty($sin_indexar)): ?>
    <meta name="robots" content="noindex">
    <?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_PE">
    <meta property="og:title" content="<?= htmlspecialchars($titulo ?? 'Mobiliaria Durand') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($descripcion) ?>">
    <?php if (SITIO_URL !== ''): ?>
    <meta property="og:image" content="<?= SITIO_URL ?>/public/img/compartir.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <?php endif; ?>
    <link rel="icon" href="<?= staticUrl('img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Archivo:wdth,wght@75..125,400..700&display=swap">
    <link rel="stylesheet" href="<?= staticUrl('css/style.css') ?>">
    <script type="application/ld+json"><?= json_encode([
        '@context'  => 'https://schema.org',
        '@type'     => 'FurnitureStore',
        'name'      => 'Mobiliaria Durand SAC',
        'telephone' => EMPRESA_TELEFONO,
        'email'     => EMPRESA_CORREO,
        'address'   => ['@type' => 'PostalAddress', 'streetAddress' => EMPRESA_DIRECCION, 'addressLocality' => 'Lima', 'addressCountry' => 'PE'],
        'sameAs'    => [EMPRESA_FACEBOOK],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
</head>

<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>

    <header class="cabecera">
        <a href="<?= url('home') ?>" class="placa"><img src="<?= staticUrl('img/logo-durand.svg') ?>" width="1280" height="65" alt="Mobiliaria Durand S.A.C"></a>
        <button class="menu-boton" id="menu-boton" aria-expanded="false" aria-controls="menu">Menú</button>
        <nav class="menu" id="menu" aria-label="Principal">
            <?php foreach ($enlaces as $ancla => $texto): ?>
            <a href="<?= url('home') . $ancla ?>"><?= $texto ?></a>
            <?php endforeach; ?>
            <a href="<?= url('contacto') ?>" class="menu-contacto">Contacto</a>
        </nav>
    </header>

    <main id="contenido">
        <?= $content ?? '' ?>
    </main>

    <footer class="pie">
        <div>
            <p class="placa"><img src="<?= staticUrl('img/logo-durand.svg') ?>" width="1280" height="65" alt="Mobiliaria Durand S.A.C"></p>
            <p><?= EMPRESA_LEMA ?></p>
        </div>
        <address>
            <a href="tel:+<?= EMPRESA_WHATSAPP ?>"><?= EMPRESA_TELEFONO ?></a>
            <a href="mailto:<?= EMPRESA_CORREO ?>"><?= EMPRESA_CORREO ?></a>
            <span><?= EMPRESA_DIRECCION ?></span>
        </address>
        <p><a href="<?= EMPRESA_FACEBOOK ?>" target="_blank" rel="noopener noreferrer">Facebook</a></p>
        <p class="pie-legal">© <?= date('Y') ?> Mobiliaria Durand S.A.C. Empresa peruana dedicada a la fabricación de muebles.</p>
    </footer>

    <script type="module" src="<?= staticUrl('js/menu.js') ?>"></script>
    <?php foreach ($scripts ?? [] as $script): ?>
    <script type="module" src="<?= staticUrl($script) ?>"></script>
    <?php endforeach; ?>
</body>

</html>
