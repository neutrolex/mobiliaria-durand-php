<?php
// Página principal

require_once __DIR__ . '/../helpers/funciones.php';

function home(): void
{
    renderVista('web/index');
}
