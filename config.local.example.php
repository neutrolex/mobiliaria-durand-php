<?php
// Copia este archivo como config.local.php y completa tus datos.
// config.local.php está en .gitignore: en el hosting súbelo a mano por FTP.
return [
    'DEBUG'    => false,
    'BASE_URL' => '',            // '/subcarpeta' si no está en la raíz del dominio

    'DB_HOST'  => 'sqlXXX.infinityfree.com',
    'DB_NAME'  => '',
    'DB_USER'  => '',
    'DB_PASS'  => '',

    // Gmail exige una "contraseña de aplicación", no la contraseña normal
    'EMAIL_HOST_USER'     => '',
    'EMAIL_HOST_PASSWORD' => '',
    'EMAIL_RECIPIENT'     => '',

    // Panel /admin/. Sin ADMIN_PASS nadie puede entrar.
    'ADMIN_USER' => 'admin',
    'ADMIN_PASS' => '',
];
