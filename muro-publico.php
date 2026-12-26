<?php
// Vista pública: acceso mediante enlace generado por el docente.
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');

function h($valor): string {
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function consulta(PDO $pdo, string $sql, array $parametros): array {
    $q = $pdo->prepare($sql);
    $q->execute($parametros);
    return $q->fetchAll(PDO::FETCH_ASSOC);
}

function enlaceWeb($valor): ?string {
    $url = trim((string) $valor);
    return filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true) ? $url : null;
}

function archivoAdjunto(array $adjunto): ?string {
    $directorio = realpath(getenv('EDUMURO_ADJUNTOS_DIR') ?: __DIR__ . '/ficheros/edumuro');
    if (!$directorio) {
        return null;
    }
    $ruta = str_replace('\\', '/', (string) $adjunto['ruta']);
    $candidatos = [__DIR__ . '/' . $ruta, $directorio . '/' . $ruta];
    foreach ($candidatos as $candidato) {
        $archivo = realpath($candidato);
        if ($archivo && str_starts_with($archivo, $directorio . DIRECTORY_SEPARATOR) && is_file($archivo)) {
            return $archivo;
        }
    }
    return null;
}

$token = $_GET['t'] ?? '';
$muro = null;
$error = null;
if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)) {
    http_response_code(404);
    $error = 'Muro no disponible.';
} else {
    try {
        require_once __DIR__ . '/db.php';
        $pdo_conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo_conn->exec('SET NAMES utf8mb4');
        $muro = consulta($pdo_conn, "SELECT m.id, m.titulo, m.descripcion, m.instrucciones, m.disposicion,
            a.nombre_asig, pa.nombre_periac
            FROM edumuro.muros_publicos mp JOIN edumuro.muros m ON m.id = mp.muro_id
            JOIN smistms.docente_periodo_asignatura dpa ON dpa.id = m.asignacion_id
                AND dpa.id_docente = m.docente_id AND dpa.id_periodoac = m.id_periodoac
            JOIN smistms.asignatura a ON a.id_asignatura = dpa.id_asignatura
            JOIN smistms.periodo_academico pa ON pa.id_periodoac = m.id_periodoac AND pa.activo = 'ACTIVO'
            WHERE mp.token = ? AND m.eliminado_en IS NULL AND m.estado IN ('activo','cerrado')", [$token])[0] ?? null;
        if (!$muro) {
            http_response_code(404);
            $error = 'Muro no disponible.';
        } else {
            $id = $muro['id'];
            $adjuntos = consulta($pdo_conn, "SELECT ad.id, ad.publicacion_id, ad.nombre_original, ad.ruta, ad.tipo_mime
                FROM edumuro.adjuntos ad JOIN edumuro.publicaciones p ON p.id = ad.publicacion_id
                WHERE p.muro_id = ? AND p.estado = 'publicada' ORDER BY ad.id", [$id]);
            if (isset($_GET['adjunto'])) {
                $adjuntoId = filter_var($_GET['adjunto'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $adjunto = $adjuntoId ? (array_column($adjuntos, null, 'id')[$adjuntoId] ?? null) : null;
                $archivo = $adjunto ? archivoAdjunto($adjunto) : null;
                if (!$archivo) {
                    http_response_code(404);
                    exit('Adjunto no disponible.');
                }
                $mime = (new finfo(FILEINFO_MIME_TYPE))->file($archivo);
                $imagenes = ['image/jpeg','image/png','image/gif','image/webp'];
                $inline = in_array($mime, [...$imagenes, 'application/pdf'], true);
                header('Content-Type: ' . ($inline ? $mime : 'application/octet-stream'));
                header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . "; filename*=UTF-8''" . rawurlencode($adjunto['nombre_original']));
                header('Content-Length: ' . filesize($archivo));
                readfile($archivo);
                exit;
            }

            $columnas = consulta($pdo_conn, 'SELECT id, titulo FROM edumuro.columnas WHERE muro_id = ? ORDER BY posicion, id', [$id]);
            $publicaciones = consulta($pdo_conn, "SELECT id, columna_id, titulo, contenido, creado_en, video_url, enlace_url,
                    CASE WHEN autor_docente_id IS NOT NULL THEN 'Docente' ELSE 'Estudiante' END AS autor
                FROM edumuro.publicaciones WHERE muro_id = ? AND estado = 'publicada' ORDER BY creado_en DESC, id DESC", [$id]);
            $comentarios = [];
            foreach (consulta($pdo_conn, "SELECT c.publicacion_id, c.contenido, c.creado_en,
                    CASE WHEN c.autor_docente_id IS NOT NULL THEN 'Docente' ELSE 'Estudiante' END AS autor
                FROM edumuro.comentarios c JOIN edumuro.publicaciones p ON p.id = c.publicacion_id
                WHERE p.muro_id = ? AND p.estado = 'publicada' ORDER BY c.creado_en, c.id", [$id]) as $fila) {
                $comentarios[$fila['publicacion_id']][] = $fila;
            }
            $reacciones = [];
            foreach (consulta($pdo_conn, "SELECT r.publicacion_id, r.tipo, COUNT(*) AS total
                FROM edumuro.reacciones r JOIN edumuro.publicaciones p ON p.id = r.publicacion_id
                WHERE p.muro_id = ? AND p.estado = 'publicada' GROUP BY r.publicacion_id, r.tipo", [$id]) as $fila) {
                $reacciones[$fila['publicacion_id']][$fila['tipo']] = (int) $fila['total'];
            }
            $grupos = $muro['disposicion'] === 'columnas' ? array_column($columnas, 'titulo', 'id') : ['' => 'Publicaciones'];
            if (!$grupos || ($muro['disposicion'] === 'columnas' && array_diff(array_column($publicaciones, 'columna_id'), array_keys($grupos)))) {
                $grupos[''] = 'Sin columna';
            }
        }
    } catch (PDOException $ex) {
        error_log('EduMuro público: ' . $ex->getMessage());
        http_response_code(503);
        $error = 'El muro no está disponible en este momento.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($muro['titulo'] ?? 'EduMuro') ?></title>
<style>
* { box-sizing: border-box; } body { margin: 0; font: 16px/1.5 system-ui,sans-serif; background:#f1f5f9; color:#20334c; }
main { padding: clamp(.75rem, 2vw, 1.5rem); } header, article { background:#fff; border:1px solid #dde6ef; border-radius:1rem; padding:1.1rem; }
h1,h2,h3,p { margin-top:0; } h1 { font-size:clamp(1.3rem,3vw,1.8rem); margin-bottom:.4rem; } h2 { font-size:1.1rem; } h3 { font-size:1.05rem; margin-bottom:.4rem; }
header { margin-bottom:1rem; } .meta { color:#526780;font-size:.85rem; } .tablero { display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:1rem;align-items:start; }
.columna { padding:1rem;border-radius:1rem;background:#e8edf9;min-width:0; } .columna:nth-child(3n+2){background:#e2f1e8;} .columna:nth-child(3n){background:#faefdf;}
article { margin-bottom:.8rem;overflow-wrap:anywhere; } article:last-child { margin-bottom:0; } .texto { white-space:pre-wrap; } .interacciones { display:flex;flex-wrap:wrap;gap:.65rem;color:#435a78;font-size:.9rem; }
details { margin-top:.65rem;border-top:1px solid #e6ebf2;padding-top:.5rem; } summary { cursor:pointer;font-weight:600; } .comentario { border-bottom:1px solid #e6ebf2;padding:.6rem 0; } .comentario:last-child { border:0; } .comentario p { margin:.3rem 0; }
a { color:#3348a8; } img { max-width:100%;height:auto;border-radius:.55rem; } .archivo { display:block;margin:.45rem 0; } .libre { background:transparent;padding:0; } .libre .publicaciones { display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:.8rem; } .libre article {margin:0;}
</style>
</head>
<body><main>
<?php if ($error): ?><header><h1><?= h($error) ?></h1></header>
<?php else: ?>
<header>
    <h1><?= h($muro['titulo']) ?></h1>
    <p class="meta"><?= h($muro['nombre_asig']) ?> · <?= h($muro['nombre_periac']) ?> · Vista pública</p>
    <?php if ($muro['descripcion']): ?><p class="texto"><?= h($muro['descripcion']) ?></p><?php endif; ?>
    <?php if ($muro['instrucciones']): ?><p class="texto"><?= h($muro['instrucciones']) ?></p><?php endif; ?>
</header>
<div class="tablero">
<?php foreach ($grupos as $columnaId => $nombre): ?>
    <section class="columna<?= $muro['disposicion'] === 'tablero' ? ' libre' : '' ?>">
    <h2><?= h($nombre) ?></h2>
    <div class="publicaciones">
    <?php foreach ($publicaciones as $p): ?>
        <?php if ($muro['disposicion'] === 'columnas' && (array_key_exists($p['columna_id'] ?? '', $grupos) ? ($p['columna_id'] ?? '') : '') !== $columnaId) { continue; } ?>
        <article>
            <p class="meta"><?= h($p['autor']) ?> · <?= h($p['creado_en']) ?></p>
            <h3><?= h($p['titulo']) ?></h3><p class="texto"><?= h($p['contenido']) ?></p>
            <?php foreach (['video_url' => 'Ver video', 'enlace_url' => 'Abrir enlace'] as $campo => $etiqueta): ?>
                <?php if ($url = enlaceWeb($p[$campo])): ?><p><a href="<?= h($url) ?>" target="_blank" rel="noopener noreferrer"><?= h($etiqueta) ?></a></p><?php endif; ?>
            <?php endforeach; ?>
            <?php foreach ($adjuntos as $ad): ?>
                <?php if ((string) $ad['publicacion_id'] !== (string) $p['id']) { continue; } ?>
                <?php $ruta = '?t=' . rawurlencode($token) . '&adjunto=' . $ad['id']; ?>
                <?php if (!archivoAdjunto($ad)): ?><p class="meta">Adjunto: <?= h($ad['nombre_original']) ?> · no disponible</p>
                <?php elseif (in_array($ad['tipo_mime'], ['image/jpeg','image/png','image/gif','image/webp'], true)): ?>
                    <a href="<?= h($ruta) ?>" target="_blank" rel="noopener"><img src="<?= h($ruta) ?>" alt="<?= h($ad['nombre_original']) ?>" loading="lazy"></a>
                <?php else: ?><a class="archivo" href="<?= h($ruta) ?>" target="_blank" rel="noopener"><?= h($ad['nombre_original']) ?></a><?php endif; ?>
            <?php endforeach; ?>
            <?php $rs = $reacciones[$p['id']] ?? []; $cs = $comentarios[$p['id']] ?? []; ?>
            <div class="interacciones"><span>♡ <?= h($rs['me_gusta'] ?? 0) ?> Me gusta</span><span>👍 <?= h($rs['apoyo'] ?? 0) ?> Apoyo</span>
                <?php foreach (array_diff_key($rs, ['me_gusta'=>0,'apoyo'=>0]) as $tipo=>$total): ?><span><?= h($total) ?> <?= h($tipo) ?></span><?php endforeach; ?>
            </div>
            <details><summary><?= count($cs) ?> comentarios</summary>
                <?php if (!$cs): ?><p class="meta">Sin comentarios.</p><?php endif; ?>
                <?php foreach ($cs as $c): ?><div class="comentario"><small class="meta"><?= h($c['autor']) ?> · <?= h($c['creado_en']) ?></small><p class="texto"><?= h($c['contenido']) ?></p></div><?php endforeach; ?>
            </details>
        </article>
    <?php endforeach; ?>
    </div>
    </section>
<?php endforeach; ?>
</div>
<?php if (!$publicaciones): ?><p class="meta">Todavía no hay publicaciones aprobadas.</p><?php endif; ?>
<?php endif; ?>
</main></body></html>
