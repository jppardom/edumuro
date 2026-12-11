<?php
require_once __DIR__ . '/edumuro-comun.php';

// Las páginas sin asignación y las páginas de listado indican su alcance.
$asignacionId = $requiereAsignacion ? parametro('asignacion_id') : null;
$muroId = $asignacionId === null || !$aceptaMuro ? null : parametro('muro_id');
$contexto = ['asignacion_id' => $asignacionId, 'muro_id' => $muroId];
$asignacion = $muro = null;
$error = null;

try {
    require __DIR__ . '/conexion-edumuro.php';
    if ($requiereAsignacion) {
        $asignacion = $asignacionId === null
            ? null
            : (asignacionesDocente($pdo_conn, $docente, $asignacionId)[0] ?? null);
        if (!$asignacion) {
            http_response_code(404);
            $error = 'La asignación no está disponible para esta cuenta.';
        } elseif ($muroId !== null) {
            $muro = murosDocente($pdo_conn, $asignacionId, $docente, (int) $asignacion['id_periodoac'], $muroId)[0] ?? null;
        }

        if (!$error && ($requiereMuro || $muroId !== null) && !$muro) {
            http_response_code(404);
            $error = 'El muro no está disponible para esta asignación.';
        }
    }
} catch (PDOException $ex) {
    $error = errorBase($ex);
}
