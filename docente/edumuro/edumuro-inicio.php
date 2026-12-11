<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titulo) ?> · EduMuro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css"
          integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/edumuro.css?v=<?= filemtime(__DIR__ . '/assets/css/edumuro.css') ?>">
    <script defer src="assets/js/edumuro.js"></script>
</head>
<body class="edumuro-claro">
<?php
$baseDocente = '../';
$pdo = $pdo_conn ?? null;
$notificacionesSoloLectura = true;
require __DIR__ . '/../cabecera.php';
?>
<main class="container-fluid py-4 px-3 px-lg-5" id="contenido">
    <?php
    $paginaActual = basename($_SERVER['SCRIPT_NAME'] ?? '', '.php');
    $esEditorPublicacion = !empty($editorPublicacion) && !$error;
    $tituloEncabezado = !$error && $muro && $paginaActual !== 'muro-formulario' ? $muro['titulo'] : $titulo;
    ?>
    <header class="muro-encabezado asignacion-encabezado mb-4<?= !empty($mostrarCrearMuro) ? ' encabezado-listado-muros' : '' ?>">
        <?php if ($asignacion): ?>
            <nav class="asignacion-ruta" aria-label="Ruta actual">
                <a href="docentes-asignaturas.php"><i class="fas fa-layer-group mr-1" aria-hidden="true"></i> Asignaturas</a>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                <?php if (!empty($mostrarCrearMuro)): ?>
                    <span aria-current="page">Muros</span>
                <?php else: ?>
                    <a href="<?= ruta('muro.php', ['asignacion_id' => $asignacionId]) ?>">Muros</a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
        <div class="muro-identidad asignacion-identidad">
            <span class="muro-icono"><i class="fas <?= $asignacion ? 'fa-chalkboard' : 'fa-layer-group' ?>" aria-hidden="true"></i></span>
            <div>
                <?php if ($esEditorPublicacion): ?>
                    <p class="h3 mb-1"><?= h($tituloEncabezado) ?></p>
                <?php else: ?>
                    <h1 class="h3 mb-1"><?= h($tituloEncabezado) ?></h1>
                <?php endif; ?>
                <?php if ($asignacion): ?>
                    <p class="asignacion-nombre mb-2"><?= h($subtituloAsignacion ?? $asignacion['nombre_asig']) ?></p>
                    <ul class="asignacion-resumen list-unstyled mb-0">
                        <li><i class="fas fa-layer-group" aria-hidden="true"></i>
                            <span class="sr-only">Periodo: </span><?= h($asignacion['nombre_periodo']) ?></li>
                        <li><i class="fas fa-users" aria-hidden="true"></i>
                            Paralelo <?= h($asignacion['paralelo']) ?></li>
                        <li><i class="far fa-calendar-alt" aria-hidden="true"></i>
                            <span class="sr-only">Periodo académico: </span><?= h($asignacion['nombre_periac']) ?></li>
                    </ul>
                <?php endif; ?>
                <?php if (!$error && !empty($mostrarCrearMuro)): ?>
                    <div class="asignacion-crear text-left">
                        <a class="btn btn-primary-custom" href="<?= ruta('muro-formulario.php', ['asignacion_id' => $asignacionId]) ?>">
                            <i class="fas fa-plus" aria-hidden="true"></i> Crear muro
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <?php if (!$error && $muro): ?>
            <nav class="nav edumuro-modulos" aria-label="Módulos del muro">
                <?php foreach ([
                    'ver-muro' => ['fa-th-large', 'Tablero'],
                    'columnas' => ['fa-columns', 'Columnas'],
                    'rubrica' => ['fa-list-alt', 'Rúbrica'],
                    'evaluacion' => ['fa-clipboard-check', 'Evaluación'],
                    'resultados' => ['fa-chart-bar', 'Resultados'],
                ] as $pagina => [$icono, $nombre]): ?>
                    <a class="nav-link<?= $pagina === $paginaActual ? ' active' : '' ?>" <?= $pagina === $paginaActual ? 'aria-current="page"' : '' ?>
                       href="<?= ruta($pagina . '.php', $contexto) ?>">
                       <i class="fas <?= h($icono) ?>" aria-hidden="true"></i> <?= h($nombre) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </header>
    <?php if ($error): ?>
        <p class="alert alert-warning" role="alert"><?= h($error) ?></p>
    <?php endif; ?>
