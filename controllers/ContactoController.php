<?php
// Formulario de contacto

require_once __DIR__ . '/../helpers/funciones.php';
require_once __DIR__ . '/../models/Contacto.php';

function contacto(): void
{
    $contexto = ['mensaje_enviado' => false, 'error_formulario' => null, 'datos' => []];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        verificarCsrf();

        // Los largos coinciden con las columnas de web_contacto
        $datos = [
            'nombre'   => limpiar($_POST['nombre'] ?? '', 150),
            'email'    => limpiar($_POST['email'] ?? '', 254),
            'telefono' => limpiar($_POST['telefono'] ?? '', 20),
            'servicio' => limpiar($_POST['servicio'] ?? '', 200),
            'mensaje'  => limpiar($_POST['mensaje'] ?? '', 5000, true),
        ];
        $contexto['datos'] = $datos;

        // Campo trampa: las personas no lo ven, los bots lo llenan
        $esBot = !empty($_POST['sitio_web']);

        if ($datos['nombre'] === '' || $datos['email'] === '' || $datos['mensaje'] === '') {
            $contexto['error_formulario'] = 'Completa tu nombre, correo y mensaje para poder responderte.';
        } elseif (!esEmailValido($datos['email'])) {
            $contexto['error_formulario'] = 'Revisa el correo: le falta algo, por ejemplo la @ o el dominio.';
        } elseif ($esBot || registrarConsulta($datos)) {
            $contexto['mensaje_enviado'] = true;
        } else {
            $contexto['error_formulario'] = 'No pudimos guardar tu consulta. Escríbenos por WhatsApp al ' . EMPRESA_TELEFONO . '.';
        }
    }

    renderVista('web/contacto', $contexto);
}

/**
 * Guarda la consulta y avisa por correo. Basta con que una de las dos vías
 * funcione para que la consulta no se pierda.
 */
function registrarConsulta(array $datos): bool
{
    $guardado = false;
    $avisado  = false;

    try {
        Contacto::create($datos);
        $guardado = true;
    } catch (\Throwable $e) {
        error_log('Contacto: no se guardó en la base de datos: ' . $e->getMessage());
    }

    try {
        $cuerpo = "Has recibido una nueva consulta desde la web.\n\n"
            . "Nombre: {$datos['nombre']}\n"
            . "Correo: {$datos['email']}\n"
            . "Teléfono: {$datos['telefono']}\n"
            . "Servicio de interés: {$datos['servicio']}\n\n"
            . "Mensaje:\n{$datos['mensaje']}";
        enviarCorreo("Nueva consulta web: {$datos['nombre']}", $cuerpo, EMAIL_RECIPIENT, $datos['email']);
        $avisado = true;
    } catch (\Throwable $e) {
        error_log('Contacto: no se envió el correo: ' . $e->getMessage());
    }

    return $guardado || $avisado;
}
