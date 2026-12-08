<?php
require_once('cusuario.php');
include_once('cabecera.php');
require_once("db.php");
include_once('config.php');

// --- FUNCIÓN CON LAS ESPECIALIDADES ---
function getIconoEspecialidad($nombreEspecialidad) {
    $esp = strtolower(trim($nombreEspecialidad));

    if (strpos($esp, 'software app') !== false || strpos($esp, 'movil') !== false) return 'fa-mobile-alt';
    if (strpos($esp, 'software') !== false || strpos($esp, 'sistemas') !== false) return 'fa-code';
    if (strpos($esp, 'contabil') !== false || strpos($esp, 'tributari') !== false) return 'fa-file-invoice-dollar';
    if (strpos($esp, 'admin') !== false) return 'fa-briefcase';
    if (strpos($esp, 'mecan') !== false || strpos($esp, 'automotriz') !== false) return 'fa-car';
    if (strpos($esp, 'electric') !== false) return 'fa-bolt';
    if (strpos($esp, 'enfermer') !== false || strpos($esp, 'salud') !== false) return 'fa-heartbeat';
    if (strpos($esp, 'educaci') !== false || strpos($esp, 'basica') !== false) return 'fa-chalkboard-teacher';
    if (strpos($esp, 'pastoral') !== false || strpos($esp, 'religio') !== false) return 'fa-church';

    return 'fa-graduation-cap';
}
?>
<!doctype html>
<html lang="es" xmlns:fb="https://www.facebook.com/2008/fbml" xmlns:addthis="https://www.addthis.com/help/api-spec" prefix="og: http://ogp.me/ns#" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Distributivo docente</title>
    <link rel="stylesheet" href="assets/css/foto_perfil.css">
    <link rel="shortcut icon" href="https://demo.learncodeweb.com/favicon.ico">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.0/themes/smoothness/jquery-ui.css" type="text/css">
    
    <!-- Bootstrap 4.6.2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">

    <style>
        :root {
            --card-bg: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
        }
        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }
        html, body {
            overflow-x: hidden;
        }
        .wall-card {
            border: none;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .wall-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        .wall-cover {
            padding: 1.5rem; /* Aumentado para tarjetas más anchas */
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            position: relative;
            background: linear-gradient(135deg, #e0e7ff 0%, #ede9fe 100%);
            min-height: 120px; /* Un poco más alto */
        }
        .wall-cover.alt-bg-1 { background: linear-gradient(135deg, #e0f2fe 0%, #d1fae5 100%); }
        .wall-cover.alt-bg-2 { background: linear-gradient(135deg, #fce7f3 0%, #fee2e2 100%); }
        .wall-cover.alt-bg-3 { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); }

        .wall-kind {
            background: rgba(255, 255, 255, 0.7);
            padding: 0.4rem 0.85rem;
            border-radius: 50px;
            font-size: 0.85rem; /* Texto un poco más grande */
            font-weight: 600;
            color: var(--text-main);
            backdrop-filter: blur(4px);
            z-index: 2;
            text-transform: capitalize;
            max-width: 85%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .wall-status {
            background: rgba(255, 255, 255, 0.9);
            padding: 0.3rem 0.7rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #10b981;
        }
        .wall-symbol-bg {
            position: absolute;
            right: 1.5rem;
            bottom: -10px;
            font-size: 6rem; /* Icono de fondo más grande */
            color: rgba(0, 0, 0, 0.04);
            z-index: 1;
            pointer-events: none;
        }
        .wall-body {
            padding: 1.5rem; /* Más espacio interno */
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .wall-title {
            color: var(--text-main);
            font-weight: 700;
            font-size: 1.25rem; /* Título más grande y notorio */
            margin-bottom: 0.5rem;
        }
        .wall-description {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 1.25rem;
            flex-grow: 1;
        }
        .wall-meta {
            display: flex;
            align-items: center;
            margin-bottom: 1.25rem;
            font-size: 0.9rem;
        }
        .wall-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
            color: var(--text-muted);
            flex-shrink: 0;
            font-size: 1.1rem;
        }
        .wall-actions {
            display: flex;
            gap: 0.5rem;
            align-items: center;
            margin-top: auto;
            border-top: 1px solid #e2e8f0;
            padding-top: 1.25rem;
        }
        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            border-radius: 8px;
            font-weight: 500;
            font-size: 1rem;
            flex-grow: 1;
            padding: 0.5rem 1rem;
        }
        .btn-primary-custom:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: white;
        }
        .btn-light-custom {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: var(--text-main);
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
        }
        .btn-light-custom:hover { background-color: #e2e8f0; }
        
        #toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
        }
    </style>
</head>

<body>

    <!-- Ocupa todo el ancho de la pantalla con márgenes laterales -->
    <div class="container-fluid py-4 px-4 px-lg-5">
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h1 class="h2 font-weight-bold" style="color: var(--text-main);">Distributivo Docente</h1>
                <p class="text-muted mb-0">Asignaturas y periodos asignados</p>
            </div>
        </div>

        <?php
        $id_estudiante = isset($_REQUEST['id_estudiante']) ? (int)$_REQUEST['id_estudiante'] : 0;
        $condition    = "pa.activo = 'ACTIVO' AND e.id_estudiante =".$id_estudiante."";
        $fields       = "DISTINCT a.id_asignatura, a.nombre_asig, CONCAT(d.nombre, ' ', d.apellidos) AS docentes, e.id_estudiante, pa.nombre_periac, p.nombre_periodo, a.horas_total, es.nombre, dm.paralelo";
        $table        = "detalle_matricula dm
                            JOIN asignatura a ON a.id_asignatura = dm.id_asignatura
                            JOIN estudiante e ON e.id_estudiante = dm.id_estudiante
                            JOIN periodo_academico pa ON pa.id_periodoac = dm.id_periodoac
                            JOIN periodo p ON p.id_periodo = dm.id_periodo
                            JOIN especialidad es ON es.id_especialidad = dm.id_especialidad
                            JOIN docente_periodo_asignatura dpa ON dpa.id_asignatura = dm.id_asignatura AND dpa.id_periodoac = dm.id_periodoac AND dpa.id_especialidad = dm.id_especialidad AND dpa.id_periodo = dm.id_periodo AND dpa.paralelo = dm.paralelo 
                            JOIN docente d ON d.id_docente = dpa.id_docente";

        $userData     = $db->getAllRecordsJoin($table, $fields, $condition, 'ORDER BY p.nombre_periodo, es.nombre');
        $contarFilas  = $db->getCountJoin($table, $fields, $condition, 'ORDER BY p.nombre_periodo, es.nombre');
        ?>

        <div class="row" id="contenedor-tarjetas">
            <?php 
            $index = 0;
            if (!empty($userData)): 
                foreach ($userData as $row): 
                    $icono = getIconoEspecialidad($row['nombre']);
                    $bgClass = "alt-bg-" . ($index % 4);
            ?>
            <!-- 
                Grilla ajustada:
                1 tarjeta en celular (col-12)
                2 tarjetas en tablets (col-md-6)
                EXACTAMENTE 3 tarjetas en PC/Escritorio (col-lg-4) 
            -->
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <article class="wall-card">
                    <header class="wall-cover <?= $bgClass ?>">
                        <span class="wall-kind">
                            <i class="fas fa-layer-group mr-1"></i> <?= htmlspecialchars(mb_strtolower($row['nombre_periodo'], 'UTF-8')) ?>
                        </span>
                        <span class="wall-status">Paralelo <?= htmlspecialchars($row['paralelo']) ?></span>
                        <i class="fas <?= $icono ?> wall-symbol-bg"></i>
                    </header>
                    <div class="wall-body">
                        <h2 class="wall-title text-truncate" title="<?= htmlspecialchars($row['nombre_asig']) ?>">
                            <?= htmlspecialchars($row['nombre_asig']) ?>
                        </h2>
                        <div class="wall-description">
                            <i class="fas <?= $icono ?>"></i> <?= htmlspecialchars($row['nombre']) ?><br>
                            
                        </div>
                         <div class="wall-meta">
                            <span class="wall-avatar"><i class="fas fa-graduation-cap"></i></span>
                            <div style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis;">
                                <span class="font-weight-bold text-truncate d-block" style="font-size: 0.95rem;">
                                    <?=  htmlspecialchars(mb_strtoupper($row['docentes'], 'UTF-8')) ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="wall-meta">
                            <span class="wall-avatar"><i class="fas fa-calendar-alt"></i></span>
                            <div style="overflow: hidden; white-space: nowrap; text-overflow: ellipsis;">
                                <small class="text-muted d-block mb-0">Periodo académico</small>
                                <span class="font-weight-bold text-truncate d-block" style="font-size: 0.95rem;">
                                    <?= htmlspecialchars(mb_strtoupper($row['nombre_periac'], 'UTF-8')) ?>
                                </span>
                            </div>
                        </div>

                        <div class="wall-actions">
                            <button type="button" class="btn btn-primary-custom btn-abrir-muro text-truncate" 
                                    data-asignatura="<?= htmlspecialchars($row['nombre_asig']) ?>"
                                    data-id="<?= htmlspecialchars($row['id_asignatura']) ?>">
                                Ver muros <i class="fas fa-arrow-right ml-1"></i>
                            </button>
                            
                            
                        </div>
                    </div>
                </article>
            </div>
            <?php 
                $index++;
                endforeach; 
            else: 
            ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 16px;">
                    <h2 class="h5 font-weight-bold">No hay asignaturas registradas</h2>
                    <p class="text-muted mb-0">No se encontraron asignaturas activas para este docente.</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="toast-container" aria-live="polite" aria-atomic="true"></div>

    <footer class="mt-4">
        <?php include_once('pie.php'); ?>
    </footer>

    <!-- Scripts necesarios -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

    <!-- Interactividad JavaScript -->
    <script>
        $(document).ready(function() {
            
            function mostrarToast(mensaje, tipo = 'success') {
                const bgClass = tipo === 'success' ? 'bg-success' : 'bg-info';
                const icono = tipo === 'success' ? 'fa-check-circle' : 'fa-info-circle';
                
                const toastHTML = `
                    <div class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-delay="3000" style="border-radius: 8px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                        <div class="toast-header ${bgClass} text-white border-0">
                            <i class="fas ${icono} mr-2"></i>
                            <strong class="mr-auto">Notificación</strong>
                            <button type="button" class="ml-2 mb-1 close text-white" data-dismiss="toast" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="toast-body bg-white text-dark font-weight-bold">
                            ${mensaje}
                        </div>
                    </div>
                `;
                
                const $toast = $(toastHTML);
                $('#toast-container').append($toast);
                $toast.toast('show');
                
                $toast.on('hidden.bs.toast', function () {
                    $(this).remove();
                });
            }

            $('.btn-abrir-muro').on('click', function() {
                const asignatura = $(this).data('asignatura');
                mostrarToast(`Abriendo el muro de: <br><span class="text-primary">${asignatura}</span>`, 'success');
            });

            $('.btn-copiar-id').on('click', function() {
                const id = $(this).data('id');
                const $btn = $(this);
                
                const tempInput = $('<input>');
                $('body').append(tempInput);
                tempInput.val(id).select();
                document.execCommand('copy');
                tempInput.remove();
                
                const originalIcon = $btn.html();
                $btn.html('<i class="fas fa-check text-success"></i>');
                
                mostrarToast(`Código copiado: <strong>${id}</strong>`, 'info');
                
                setTimeout(() => {
                    $btn.html(originalIcon);
                }, 2000);
            });

            // Efecto de entrada suave para las tarjetas
            $('.wall-card').each(function(index) {
                $(this).css({
                    'opacity': 0,
                    'transform': 'translateY(20px)'
                }).animate({
                    'opacity': 1
                }, {
                    duration: 400,
                    delay: index * 80, 
                    step: function(now, fx) {
                        if (fx.prop === 'opacity') {
                            $(this).css('transform', `translateY(${20 - (now * 20)}px)`);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>