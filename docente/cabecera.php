<?php
$baseDocente = $baseDocente ?? '';
$notificacionesSoloLectura = $notificacionesSoloLectura ?? false;
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="<?= htmlspecialchars($baseDocente, ENT_QUOTES, "UTF-8") ?>add-asignaturas-docente.php?id_docente=<?php echo $_SESSION['usuario']->getId(); ?>">
    <img src="<?= htmlspecialchars($baseDocente, ENT_QUOTES, "UTF-8") ?>../assets/images/itsms.png" width="35" height="35" alt="">
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="<?= htmlspecialchars($baseDocente, ENT_QUOTES, "UTF-8") ?>add-asignaturas-docente.php?id_docente=<?php echo $_SESSION['usuario']->getId(); ?>"><i class="fas fa-home"></i> Inicio <span class="sr-only">(current)</span></a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-award"></i> Ingreso de Notas
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Primer Bimestre</a>
          <a class="dropdown-item" href="#">Segundo Bimestre</a>
          <a class="dropdown-item" href="#">Supletorios</a>
          <?php

          if (isset($pdo) && !$notificacionesSoloLectura) {
          $administrador = $pdo->prepare("SELECT * FROM especialidad WHERE id_docente=" . $_SESSION['usuario']->getId() . ";");
          $administrador->execute();
          $data_admin = $administrador->fetchAll(PDO::FETCH_OBJ);
          } else {
            $data_admin = [];
          }
          foreach ($data_admin as $admin) { ?>

            <a class="dropdown-item" href="#"></a> </a>
          <?php }
          ?>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-book-open"></i> Asistencia</a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Distributivo docente</a>
          <a class="dropdown-item" href="<?= htmlspecialchars($baseDocente, ENT_QUOTES, "UTF-8") ?>add-listado.php">Lista de estudiantes</a>
        </div>
      </li>

      <!-- Programar múdlo para coordinar de carrera  -->
      <li class="nav-item dropdown">




      </li>
      <li class="nav-item dropdown">

        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-clipboard"></i> Registros
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">

          <a class="dropdown-item" href="#  ">
            Registro académico
          </a>
        </div>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-arrow-alt-circle-up"></i> Ficheros
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Subir documentos</a>
          <a class="dropdown-item" href="#">Documentos asignados</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fab fa-500px"></i>Gamificación
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Evaluaciones</a>
          <a class="dropdown-item" href="<?= htmlspecialchars($baseDocente, ENT_QUOTES, "UTF-8") ?>edumuro/docentes-asignaturas.php?id_docente=<?php echo $_SESSION['usuario']->getId();?>">Muros</a>
        </div>
      </li>
      <li class="nav-item dropdown">

        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-address-card"></i> Usuario
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">

          <a class="dropdown-item" href="#">
            Editar perfil de usuario
          </a>
        </div>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto nav-flex-icons">
      <?php if ($notificacionesSoloLectura): ?>
        <?php
        $avisos = [];
        if (isset($pdo)) {
          try {
            $consultaAvisos = $pdo->prepare('SELECT descripcion FROM notificaciones WHERE id_usuario = ? AND estado = 1 ORDER BY id DESC');
            $consultaAvisos->execute([$_SESSION['usuario']->getId()]);
            $avisos = $consultaAvisos->fetchAll(PDO::FETCH_COLUMN);
          } catch (PDOException $errorAvisos) {
            error_log('EduMuro: ' . $errorAvisos->getMessage());
          }
        }
        ?>
        <li class="nav-item dropdown edumuro-notificaciones">
          <a class="nav-link" data-toggle="dropdown" href="#" aria-label="Notificaciones" aria-expanded="false">
            <i class="far fa-bell" aria-hidden="true"></i>
            <?php if ($avisos): ?><span class="badge badge-danger"><?= count($avisos) ?></span><?php endif; ?>
          </a>
          <div class="dropdown-menu dropdown-menu-right">
            <?php if (!$avisos): ?><span class="dropdown-item-text">Sin notificaciones disponibles</span><?php endif; ?>
            <?php foreach ($avisos as $aviso): ?>
              <span class="dropdown-item-text"><?= htmlspecialchars((string) $aviso, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
            <?php endforeach; ?>
          </div>
        </li>
      <?php else: ?>
      <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-bell"></i>
        <?php
        $notificaciones = $pdo->prepare("SELECT COUNT(*) as notificacion FROM notificaciones WHERE id_usuario=" . $_SESSION['usuario']->getId() . " AND estado=" . 1 . ";");
        $notificaciones->execute();
        $data_notificaciones = $notificaciones->fetchAll(PDO::FETCH_OBJ);
        foreach ($data_notificaciones as $noti) {
          $noticacio_docente = $noti->notificacion;
        }
        if ($noticacio_docente != 0) {
        ?>
          <span class="badge badge-danger navbar-badge"><?php echo $noticacio_docente; ?></span>
      </a>
      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <span class="dropdown-item dropdown-header"><?php echo $noticacio_docente; ?> Notificaciones</span>
        <div class="dropdown-divider"></div>
        <input id="docente" name="docentes" value="<?php echo $_SESSION['usuario']->getId(); ?>" type="hidden">
        <?php
          $notificaciones = $pdo->prepare("SELECT * FROM notificaciones WHERE id_usuario=" . $_SESSION['usuario']->getId() . " AND estado=" . 1 . ";");
          $notificaciones->execute();
          $data_notificaciones = $notificaciones->fetchAll(PDO::FETCH_OBJ);
          $update_notificaciones = array();
          date_default_timezone_set('America/Guayaquil');
          foreach ($data_notificaciones as $noti) {
            $notificacion_descripcion = $noti->descripcion;
            $notificacion_tipo = $noti->tipo;
            $notificacion_fecha = $noti->dt;
            $update_notificaciones[] = $noti->id;

            $timestamp = strtotime($notificacion_fecha);
            $tiempoTranscurrido = time() - $timestamp;
            $mensaje = "";
            if ($tiempoTranscurrido < 60) {
              $mensaje = 'Hace unos segundos';
            } elseif ($tiempoTranscurrido < 3600) {
              $minutos = floor($tiempoTranscurrido / 60);
              $mensaje = "Hace $minutos minutos";
            } elseif ($tiempoTranscurrido < 86400) {
              $horas = floor($tiempoTranscurrido / 3600);
              $mensaje = "Hace $horas horas";
            } else {
              $dias = floor($tiempoTranscurrido / 86400);
              $mensaje = "Hace $dias días";
            }
            $palabras = explode(' ', $notificacion_descripcion);
            $totalPalabras = count($palabras);
            $filas = ceil($totalPalabras / 10);
            echo "<li class='nav-item dropdown'>
                <button class='dropdown-item' onclick='notificiones()'>
                  <i class='fas fa-file mr-2'></i> <p>";
            for ($i = 0; $i < $totalPalabras; $i += 10) {
              $fila = array_slice($palabras, $i, 10);
              echo implode(' ', $fila);
              echo "<br>";
            }

            echo " </p<br>
                  <span class='float-right text-muted text-sm'>$notificacion_tipo</span>
                  <br>
                  <span class='float-right text-muted text-sm'>$mensaje</span>
                </button>
                <div class='dropdown-divider'></div>
                </li>";
          }
        } else {
        ?>
        <li class="nav-item dropdown">
          <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-item dropdown-header">No posee notificaciones</span>

        </li>
      <?php
        }
      ?>

      <?php endif; ?>
    </ul>

    <ul class="navbar-nav ml-auto nav-flex-icons">
      <a class="nav-link " href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span></span><i class="fas fa-user"></i> <?php echo htmlspecialchars((string) $_SESSION['usuario']->getNombre(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?><span class="icon-ellipsis-vert">
      </a>
      </li>
      <a onClick="return confirm('¿ Seguro que quiere cerrar seciòn ?');" href="<?= htmlspecialchars($baseDocente, ENT_QUOTES, "UTF-8") ?>controller_login.php?accion=CERRARCESION" class="btn btn-danger"><span class="icon-off"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</span></a>

    </ul>

  </div>
</nav>
<?php if (!$notificacionesSoloLectura): ?>
<script>
  function notificiones() {
    // Código de la función aquí
    var id_docente = $('#docente').val();
    var listaElementos = <?php echo json_encode($update_notificaciones ?? []); ?>;
    $.ajax({
      url: "notificaciones.php",
      type: "POST",
      data: JSON.stringify(listaElementos),
      contentType: "application/json; charset=utf-8",
      dataType: "json",
      success: function(response) {
        // Manejar la respuesta del servidor
        console.log(response);
        window.location.href = "lista_ficheros_asignados.php?id_docente=" + id_docente
      },
    });

  }
</script>
<?php endif; ?>