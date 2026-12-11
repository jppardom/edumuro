<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = true;
require __DIR__ . '/edumuro-contexto.php';

$titulo = 'Interacciones';
function camposDemo(array $campos, string $boton = 'Guardar'): void
{
    ?>
    <section class="card card-body my-4">
        <h2 class="h5">Formulario demostrativo</h2>
        <p class="text-muted">Los datos que escribas aquí se descartan al salir.</p>
        <?php foreach ($campos as $etiqueta => $valor): ?>
            <label class="d-block mb-3"><?= h($etiqueta) ?>
                <textarea class="form-control" rows="1"><?= h($valor) ?></textarea>
            </label>
        <?php endforeach; ?>
        <div><button type="button" class="btn btn-secondary" disabled><?= h($boton) ?> · demostración</button></div>
    </section>
    <?php
}

// 2. Consultas y preparación de datos de esta pantalla.
if (!$error) {
    try {
        $datos['Comentarios'] = filas($pdo_conn, 'SELECT p.titulo AS publicacion, c.contenido AS comentario, c.creado_en AS fecha
            FROM edumuro.comentarios c JOIN edumuro.publicaciones p ON p.id = c.publicacion_id
            WHERE p.muro_id = ? ORDER BY c.creado_en DESC, c.id DESC', [$muroId]);
        $datos['Reacciones'] = filas($pdo_conn, 'SELECT p.titulo AS publicacion, r.tipo, COUNT(*) AS total
            FROM edumuro.reacciones r JOIN edumuro.publicaciones p ON p.id = r.publicacion_id
            WHERE p.muro_id = ? GROUP BY p.id, p.titulo, r.tipo ORDER BY p.id, r.tipo', [$muroId]);
    } catch (PDOException $ex) {
        $error = errorBase($ex);
    }
}
require __DIR__ . '/edumuro-inicio.php';
?>

<!-- Vista de esta pantalla -->
<?php if (!$error): ?>
    <?php camposDemo(['Comentario' => ''], 'Comentar'); ?>
    <button type="button" class="btn btn-outline-secondary mb-3" disabled>Reaccionar · demostración</button>
    <?php foreach ($datos as $encabezado => $registros): ?>
               <section class="mb-4">
                   <h2 class="h5"><?= h($encabezado) ?></h2>
                   <?php if (!$registros): ?>
                       <p class="text-muted">Sin registros para este muro.</p>
                   <?php else: ?>
                       <div class="table-responsive">
                           <table class="table table-hover bg-white">
                               <thead><tr>
                               <?php foreach (array_keys($registros[0]) as $campo): ?>
                                   <th scope="col"><?= h(ucfirst(str_replace('_', ' ', $campo))) ?></th>
                               <?php endforeach; ?>
                               </tr></thead>
                               <tbody>
                               <?php foreach ($registros as $fila): ?>
                                   <tr><?php foreach ($fila as $valor): ?><td><?= h($valor ?? '—') ?></td><?php endforeach; ?></tr>
                               <?php endforeach; ?>
                               </tbody>
                           </table>
                       </div>
                   <?php endif; ?>
               </section>
           <?php endforeach; ?>
<?php endif; ?>

<?php require __DIR__ . '/edumuro-fin.php'; ?>
</body>
</html>
