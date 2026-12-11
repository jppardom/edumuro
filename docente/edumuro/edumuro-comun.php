<?php
require_once __DIR__ . '/../usuario.php';

session_start();
$usuario = $_SESSION['usuario'] ?? null;
if (!$usuario instanceof Usuario) {
    header('Location: ../ingreso_usuarios.php');
    exit;
}
if ($usuario->getTipo() !== 'DOCENTE') {
    http_response_code(403);
    exit('Esta vista requiere una cuenta docente.');
}
$docente = filter_var($usuario->getId(), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($docente === false) {
    http_response_code(403);
    exit('La sesión no contiene un identificador docente válido.');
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

function asignacionesDocente(PDO $pdo, int $docente, ?int $asignacionId = null): array
{
    return filas($pdo, "
        SELECT dpa.id AS asignacion_id, dpa.id_asignatura, dpa.id_periodoac,
               dpa.id_especialidad, dpa.id_periodo, dpa.paralelo,
               a.nombre_asig, pc.nombre_periac, p.nombre_periodo, e.nombre AS especialidad
        FROM docente_periodo_asignatura dpa
        JOIN asignatura a ON a.id_asignatura = dpa.id_asignatura
        JOIN periodo_academico pc ON pc.id_periodoac = dpa.id_periodoac
        JOIN periodo p ON p.id_periodo = dpa.id_periodo
        JOIN especialidad e ON e.id_especialidad = dpa.id_especialidad
        WHERE dpa.id_docente = ? AND pc.activo = 'ACTIVO'
              AND (? IS NULL OR dpa.id = ?)
        ORDER BY p.nombre_periodo, a.nombre_asig, dpa.paralelo", [$docente, $asignacionId, $asignacionId]);
}

function murosDocente(PDO $pdo, int $asignacionId, int $docente, int $periodoAcademicoId, ?int $muroId = null): array
{
    $sql = "SELECT id, titulo, descripcion, instrucciones, disposicion, estado,
            permite_comentarios, permite_reacciones, fecha_cierre
            FROM edumuro.muros
            WHERE asignacion_id = ? AND docente_id = ? AND id_periodoac = ? AND eliminado_en IS NULL
              AND EXISTS (
                  SELECT 1 FROM smistms.periodo_academico pa
                  WHERE pa.id_periodoac = muros.id_periodoac AND pa.activo = 'ACTIVO'
              )";
    $parametros = [$asignacionId, $docente, $periodoAcademicoId];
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
