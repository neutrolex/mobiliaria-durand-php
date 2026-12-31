<?php
// Configuración de la aplicación. Este archivo es público en GitHub:
// las claves van en config.local.php (ver config.local.example.php).

$configLocal = is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : [];

/** Lee un ajuste de config.local.php, luego del entorno y si no, el valor por defecto. */
$ajuste = static function (string $clave, $porDefecto = '') use ($configLocal) {
    if (array_key_exists($clave, $configLocal)) {
        return $configLocal[$clave];
    }
    $entorno = getenv($clave);
    return $entorno === false ? $porDefecto : $entorno;
};

define('DEBUG', filter_var($ajuste('DEBUG', false), FILTER_VALIDATE_BOOLEAN));

// bin/build-static.php define estas dos constantes antes de cargar este archivo
defined('SITIO_ESTATICO') || define('SITIO_ESTATICO', false);
defined('BASE_URL') || define('BASE_URL', rtrim((string) $ajuste('BASE_URL'), '/'));

defined('SITIO_URL') || define('SITIO_URL', rtrim((string) $ajuste('SITIO_URL'), '/')); // solo para metadatos

// ===================== BASE DE DATOS =====================
define('DB_DRIVER', $ajuste('DB_DRIVER', 'mysql')); // 'mysql' o 'sqlite'
define('DB_HOST', $ajuste('DB_HOST'));
define('DB_NAME', $ajuste('DB_NAME'));
define('DB_USER', $ajuste('DB_USER'));
define('DB_PASS', $ajuste('DB_PASS'));
define('DB_PATH', __DIR__ . '/database/db.sqlite3');

// ===================== CORREO (SMTP) =====================
define('EMAIL_HOST', $ajuste('EMAIL_HOST', 'smtp.gmail.com'));
define('EMAIL_PORT', (int) $ajuste('EMAIL_PORT', 587));
define('EMAIL_HOST_USER', $ajuste('EMAIL_HOST_USER'));
define('EMAIL_HOST_PASSWORD', $ajuste('EMAIL_HOST_PASSWORD'));
define('EMAIL_RECIPIENT', $ajuste('EMAIL_RECIPIENT'));

// ===================== PANEL =====================
define('ADMIN_USER', $ajuste('ADMIN_USER', 'admin'));
define('ADMIN_PASS', $ajuste('ADMIN_PASS'));

// ===================== DATOS DE LA EMPRESA =====================
define('EMPRESA_TELEFONO', '+51 996 717 836');
define('EMPRESA_WHATSAPP', '51996717836');
define('EMPRESA_CORREO', 'mobiliariadurand@hotmail.com');
define('EMPRESA_FACEBOOK', 'https://www.facebook.com/MOBILIARIADURAND');
define('EMPRESA_DIRECCION', 'Jr. El Sol Mz. 10U Lt. 3, Tablada, Villa María del Triunfo, Lima');

// ===================== RUTAS =====================
date_default_timezone_set('America/Lima');
define('BASE_PATH', __DIR__);
define('STATIC_URL', BASE_URL . '/public');

// ===================== ERRORES Y SESIÓN =====================
error_reporting(E_ALL);
ini_set('display_errors', DEBUG ? '1' : '0');
ini_set('log_errors', '1');

if (!SITIO_ESTATICO && session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'use_strict_mode' => true,
    ]);
}
