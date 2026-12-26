<?php
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Compartir en Moodle';
$token = null;
$aviso = null;
if (!$error) {
    try {
        $_SESSION['csrf_muro_publico'] ??= bin2hex(random_bytes(32));

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $csrf = $_POST['csrf'] ?? '';
            if (!is_string($csrf) || !hash_equals($_SESSION['csrf_muro_publico'], $csrf)) {
                http_response_code(403);
                $error = 'Solicitud inválida.';
            } elseif (($_POST['accion'] ?? '') === 'activar' && in_array($muro['estado'], ['activo', 'cerrado'], true)) {
                // Una publicación ya habilitada conserva su enlace.
                $consulta = $pdo_conn->prepare('INSERT INTO edumuro.muros_publicos (muro_id, token) VALUES (?, ?)
                    ON DUPLICATE KEY UPDATE muro_id = muro_id');
                $consulta->execute([$muroId, bin2hex(random_bytes(32))]);
                $aviso = 'Enlace público habilitado.';
            } elseif (($_POST['accion'] ?? '') === 'desactivar') {
                $consulta = $pdo_conn->prepare('DELETE FROM edumuro.muros_publicos WHERE muro_id = ?');
                $consulta->execute([$muroId]);
                $aviso = 'Enlace público revocado.';
            } else {
                http_response_code(400);
                $error = 'El muro debe estar activo o cerrado para compartirlo.';
            }
        }

        $token = filas($pdo_conn, 'SELECT token FROM edumuro.muros_publicos WHERE muro_id = ?', [$muroId])[0]['token'] ?? null;
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}

$basePublica = getenv('EDUMURO_PUBLIC_BASE_URL');
if (!$basePublica) {
    $protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $raiz = dirname(dirname(dirname($_SERVER['SCRIPT_NAME'] ?? '/muro/docente/edumuro/compartir.php')));
    $basePublica = $protocolo . '://' . $host . $raiz;
}
$enlace = $token ? rtrim($basePublica, '/') . '/muro-publico.php?t=' . rawurlencode($token) : '';
$iframe = $token ? '<iframe src="' . h($enlace) . '" title="Muro EduMuro" width="100%" height="750" style="border:0;" loading="lazy"></iframe>' : '';
require __DIR__ . '/edumuro-inicio.php';
?>
<?php if (!$error): ?>
<section class="academico-panel mx-auto" style="max-width: 800px">
    <h2 class="h4"><i class="fas fa-share-alt mr-2" aria-hidden="true"></i>Compartir en Moodle</h2>
    <p>La vista pública incluye las publicaciones aprobadas y sus comentarios, reacciones y adjuntos. Cualquier persona que tenga el enlace puede consultarla.</p>
    <?php if ($aviso): ?><p class="alert alert-success" role="status"><?= h($aviso) ?></p><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf_muro_publico']) ?>">
        <?php if ($token): ?>
            <p class="badge badge-success p-2">Enlace creado</p>
            <button type="submit" name="accion" value="desactivar" class="btn btn-outline-danger mb-3 d-block">Revocar enlace público</button>
        <?php elseif (in_array($muro['estado'], ['activo', 'cerrado'], true)): ?>
            <button type="submit" name="accion" value="activar" class="btn btn-primary-custom">Habilitar enlace público</button>
        <?php else: ?>
            <p class="alert alert-light border">Para compartir, el muro debe estar activo o cerrado.</p>
        <?php endif; ?>
    </form>
    <?php if ($token): ?>
        <label for="enlace-publico">Enlace público</label>
        <div class="input-group mb-3">
            <input id="enlace-publico" class="form-control" readonly value="<?= h($enlace) ?>">
            <div class="input-group-append"><button class="btn btn-outline-primary" type="button" data-copiar="enlace-publico">Copiar</button></div>
        </div>
        <label for="iframe-publico">Código HTML para Moodle</label>
        <textarea id="iframe-publico" class="form-control mb-2" readonly rows="3"><?= h($iframe) ?></textarea>
        <button class="btn btn-outline-primary" type="button" data-copiar="iframe-publico">Copiar código</button>
        <a class="btn btn-light-custom" href="<?= h($enlace) ?>" target="_blank" rel="noopener noreferrer">Ver muro público <i class="fas fa-external-link-alt" aria-hidden="true"></i></a>
        <p class="small text-muted mt-3 mb-0">En Moodle, pega el código en la edición HTML de una página. Utiliza una dirección accesible desde Moodle, con HTTPS si Moodle utiliza HTTPS.</p>
    <?php endif; ?>
    <a class="btn btn-link px-0 mt-2" href="<?= ruta('ver-muro.php', $contexto) ?>">Volver al tablero</a>
</section>
<?php endif; ?>
<?php require __DIR__ . '/edumuro-fin.php'; ?>
<script>
document.querySelectorAll('[data-copiar]').forEach((boton) => {
    boton.addEventListener('click', async () => {
        const campo = document.getElementById(boton.dataset.copiar);
        campo.select();
        try {
            await navigator.clipboard.writeText(campo.value);
            boton.textContent = 'Copiado';
        } catch (error) {
            boton.textContent = 'Seleccionado';
        }
    });
});
</script>
</body>
</html>
