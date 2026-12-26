<?php
$requiereAsignacion = true;
$aceptaMuro = false;
$requiereMuro = false;
require __DIR__ . '/edumuro-contexto.php';

$titulo = $asignacion ? 'Muros de ' . $asignacion['nombre_asig'] : 'Muros';
$listadoMuros = true;
if (!$error) {
    try {
        $muros = murosEstudiante($pdo_conn, $asignacion);
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}
require __DIR__ . '/edumuro-inicio.php';
?>
<?php if (!$error): ?>
    <div class="row">
        <?php foreach ($muros as $indice => $fila): ?>
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <article class="wall-card">
                    <header class="wall-cover alt-bg-<?= $indice % 4 ?>">
                        <span class="wall-kind"><?= h(ucfirst($fila['disposicion'])) ?></span>
                        <span class="wall-status"><?= $fila['puede_participar'] ? 'Activo' : 'Cerrado' ?></span>
                        <i class="fas fa-chalkboard wall-symbol-bg" aria-hidden="true"></i>
                    </header>
                    <div class="wall-body">
                        <h2 class="wall-title"><?= h($fila['titulo']) ?></h2>
                        <p class="wall-description texto"><?= h($fila['descripcion']) ?></p>
                        <p class="small text-muted"><i class="fas fa-chalkboard-teacher mr-1" aria-hidden="true"></i><?= h($asignacion['docente_nombre']) ?></p>
                        <?php if ($fila['fecha_cierre']): ?><p class="small text-muted"><i class="far fa-clock mr-1" aria-hidden="true"></i>Cierre: <?= h($fila['fecha_cierre']) ?></p><?php endif; ?>
                        <div class="wall-actions">
                            <a class="btn btn-primary-custom" href="<?= ruta('ver-muro.php', ['asignacion_id' => $asignacionId, 'muro_id' => $fila['id']]) ?>">Abrir muro <i class="fas fa-arrow-right ml-1" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (!$muros): ?><p class="alert alert-light border">Esta asignatura todavía no tiene muros disponibles.</p><?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/edumuro-fin.php'; ?>
</body>
</html>
