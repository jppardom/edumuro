<?php
require_once __DIR__ . '/../usuario.php';

session_start();
$usuario = $_SESSION['usuario'] ?? null;
if (!$usuario instanceof Usuario) {
    header('Location: ../ingreso_usuarios.php');
    exit;
}
if ($usuario->getTipo() !== 'ESTUDIANTE') {
    http_response_code(403);
    exit('Esta vista requiere una cuenta estudiante.');
}
$estudianteId = filter_var($usuario->getId(), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($estudianteId === false) {
    http_response_code(403);
    exit('La sesión no contiene un identificador de estudiante válido.');
}

function h($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function parametro(string $nombre): ?int
{
    if (!array_key_exists($nombre, $_GET)) {
        return null;
    }
    $id = filter_var($_GET[$nombre], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        http_response_code(400);
        exit('Identificador inválido.');
    }
    return $id;
}

function ruta(string $archivo, array $parametros = []): string
{
    return h($archivo . ($parametros ? '?' . http_build_query($parametros) : ''));
}

function filas(PDO $pdo, string $sql, array $parametros): array
{
    $consulta = $pdo->prepare($sql);
    $consulta->execute($parametros);
    return $consulta->fetchAll(PDO::FETCH_ASSOC);
}

// Asignaciones de la matrícula vigente del estudiante.
function asignacionesEstudiante(PDO $pdo, int $estudianteId, ?int $asignacionId = null): array
{
    return filas($pdo, "
        SELECT DISTINCT dpa.id AS asignacion_id, dpa.id_docente, dpa.id_periodoac,
            a.nombre_asig, pa.nombre_periac, p.nombre_periodo, es.nombre AS especialidad,
            dpa.paralelo, CONCAT_WS(' ', d.nombre, d.apellidos) AS docente_nombre
        FROM detalle_matricula dm
        JOIN matricula m ON m.id_matricula = dm.id_matricula AND m.id_estudiante = dm.id_estudiante
            AND m.id_periodoac = dm.id_periodoac AND m.id_especialidad = dm.id_especialidad
        JOIN docente_periodo_asignatura dpa ON dpa.id_asignatura = dm.id_asignatura
            AND dpa.id_periodoac = dm.id_periodoac AND dpa.id_especialidad = dm.id_especialidad
            AND dpa.id_periodo = dm.id_periodo AND dpa.paralelo = dm.paralelo
        JOIN asignatura a ON a.id_asignatura = dm.id_asignatura
        JOIN periodo_academico pa ON pa.id_periodoac = dm.id_periodoac
        JOIN periodo p ON p.id_periodo = dm.id_periodo
        JOIN especialidad es ON es.id_especialidad = dm.id_especialidad
        JOIN docente d ON d.id_docente = dpa.id_docente
        WHERE dm.id_estudiante = ? AND m.retirado = 'NO' AND pa.activo = 'ACTIVO'
          AND (? IS NULL OR dpa.id = ?)
        ORDER BY p.nombre_periodo, a.nombre_asig, dpa.paralelo", [$estudianteId, $asignacionId, $asignacionId]);
}

function murosEstudiante(PDO $pdo, array $asignacion, ?int $muroId = null): array
{
    $sql = "SELECT id, titulo, descripcion, instrucciones, disposicion, estado,
                   permite_comentarios, permite_reacciones, fecha_cierre,
                   (estado = 'activo' AND (fecha_cierre IS NULL OR fecha_cierre > NOW())) AS puede_participar
            FROM edumuro.muros
            WHERE asignacion_id = ? AND docente_id = ? AND id_periodoac = ?
              AND eliminado_en IS NULL AND estado IN ('activo', 'cerrado')
              AND EXISTS (SELECT 1 FROM smistms.periodo_academico pa
                          WHERE pa.id_periodoac = muros.id_periodoac AND pa.activo = 'ACTIVO')";
    $parametros = [$asignacion['asignacion_id'], $asignacion['id_docente'], $asignacion['id_periodoac']];
    if ($muroId !== null) {
        return filas($pdo, $sql . ' AND id = ?', [...$parametros, $muroId]);
    }
    return filas($pdo, $sql . ' ORDER BY id DESC', $parametros);
}

function errorBase(PDOException $ex): string
{
    error_log('EduMuro: ' . $ex->getMessage());
    http_response_code(503);
    return 'No se pudieron consultar los datos. Comprueba la conexión y las bases smistms y edumuro.';
}
