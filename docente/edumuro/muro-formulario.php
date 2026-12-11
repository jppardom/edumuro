<?php
// 1. Sesión y acceso a la asignación o al muro.
$requiereAsignacion = true;
$aceptaMuro = true;
$requiereMuro = false;
require __DIR__ . '/edumuro-contexto.php';

// 2. Valores iniciales para crear o editar el muro.
$titulo = $muro ? 'Editar muro' : 'Crear muro';
$disposicion = $muro['disposicion'] ?? 'columnas';
$estado = $muro['estado'] ?? 'borrador';
$fechaCierre = str_replace(' ', 'T', $muro['fecha_cierre'] ?? '');
$estados = [
    'borrador' => ['Borrador', 'fa-pencil-alt'],
    'activo' => ['Activo', 'fa-check-circle'],
    'cerrado' => ['Cerrado', 'fa-lock'],
    'archivado' => ['Archivado', 'fa-archive'],
];

// 3. Implementa aquí la creación, edición y eliminación lógica del muro.
// Al crear, toma id_periodoac de la asignación activa validada en el servidor.
require __DIR__ . '/edumuro-inicio.php';
?>

<?php if (!$error): ?>
    <div class="muro-editor">
        <div class="muro-editor-grid">
            <section class="academico-panel" aria-labelledby="muro-contenido">
                <h2 class="h5 muro-editor-seccion" id="muro-contenido">
                    <i class="far fa-edit" aria-hidden="true"></i> Contenido del muro
                </h2>
                <div class="form-group">
                    <label for="muro-titulo">Título</label>
                    <input id="muro-titulo" name="titulo" class="form-control" maxlength="180" required
                           placeholder="Ej. Proyecto colaborativo" value="<?= h($muro['titulo'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="muro-descripcion">Descripción</label>
                    <textarea id="muro-descripcion" name="descripcion" class="form-control" rows="3"
                              placeholder="Resume el objetivo de la actividad"><?= h($muro['descripcion'] ?? '') ?></textarea>
                </div>
                <div class="form-group mb-0">
                    <label for="muro-instrucciones">Instrucciones</label>
                    <textarea id="muro-instrucciones" name="instrucciones" class="form-control" rows="5"
                              placeholder="Indica qué deben hacer los estudiantes"><?= h($muro['instrucciones'] ?? '') ?></textarea>
                </div>
            </section>
            <section class="academico-panel" aria-labelledby="muro-configuracion">
                <h2 class="h5 muro-editor-seccion" id="muro-configuracion">
                    <i class="fas fa-sliders-h" aria-hidden="true"></i> Configuración
                </h2>
                <fieldset class="mb-3">
                    <legend class="muro-editor-etiqueta">Disposición</legend>
                    <div class="muro-editor-opciones">
                        <?php foreach ([
                            'columnas' => ['Columnas', 'Agrupa por secciones.', 'fa-columns'],
                            'tablero' => ['Tablero', 'Muestra todas las publicaciones juntas.', 'fa-th-large'],
                        ] as $valor => [$etiqueta, $descripcion, $icono]): ?>
                            <label class="muro-editor-opcion mb-0">
                                <input type="radio" name="disposicion" value="<?= h($valor) ?>" <?= $disposicion === $valor ? 'checked' : '' ?>>
                                <span>
                                    <strong><i class="fas <?= h($icono) ?> mr-1" aria-hidden="true"></i><?= h($etiqueta) ?></strong>
                                    <small class="d-block text-muted"><?= h($descripcion) ?></small>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <fieldset class="mb-3">
                    <legend class="muro-editor-etiqueta">Estado</legend>
                    <div class="muro-editor-opciones">
                        <?php foreach ($estados as $valor => [$etiqueta, $icono]): ?>
                            <label class="muro-editor-opcion muro-estado muro-estado-<?= h($valor) ?> mb-0">
                                <input type="radio" name="estado" value="<?= h($valor) ?>" <?= $estado === $valor ? 'checked' : '' ?>>
                                <i class="fas <?= h($icono) ?>" aria-hidden="true"></i>
                                <span><?= h($etiqueta) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </fieldset>
                <div class="form-group">
                    <label for="muro-fecha">Fecha y hora de cierre <span class="text-muted small">(opcional)</span></label>
                    <input id="muro-fecha" name="fecha_cierre" class="form-control" type="datetime-local"
                           step="1" value="<?= h($fechaCierre) ?>">
                </div>
                <fieldset class="muro-editor-participacion">
                    <legend class="muro-editor-etiqueta">Participación</legend>
                    <div class="custom-control custom-switch mb-2">
                        <input class="custom-control-input" type="checkbox" id="muro-comentarios"
                               name="permite_comentarios" value="1" <?= ($muro['permite_comentarios'] ?? 1) ? 'checked' : '' ?>>
                        <label class="custom-control-label" for="muro-comentarios">Permitir comentarios</label>
                    </div>
                    <div class="custom-control custom-switch">
                        <input class="custom-control-input" type="checkbox" id="muro-reacciones"
                               name="permite_reacciones" value="1" <?= ($muro['permite_reacciones'] ?? 1) ? 'checked' : '' ?>>
                        <label class="custom-control-label" for="muro-reacciones">Permitir reacciones</label>
                    </div>
                </fieldset>
            </section>
        </div>
        <div class="muro-editor-pie">
            <p class="text-muted small mb-0"><i class="fas fa-info-circle mr-1" aria-hidden="true"></i> Vista demostrativa. Los cambios se descartan al salir.</p>
            <div class="muro-editor-acciones">
                <?php if ($muro): ?>
                    <button type="button" class="btn btn-outline-danger" disabled>Eliminar muro</button>
                <?php endif; ?>
                <a class="btn btn-light-custom" href="<?= ruta('muro.php', ['asignacion_id' => $asignacionId]) ?>">Cancelar</a>
                <button type="button" class="btn btn-primary-custom flex-grow-0" disabled>
                    <?= $muro ? 'Guardar cambios' : 'Crear muro' ?>
                </button>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/edumuro-fin.php'; ?>
</body>
</html>
