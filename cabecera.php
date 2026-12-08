<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">
    <img src="assets/images/itsms.png" width="35" height="35" alt="">
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Inicio <span class="sr-only">(current)</span></a>
      </li>

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-clipboard"></i>Archivos
        </a>

        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="add-especialidad.php">Crear Especialidad</a>
          <a class="dropdown-item" href="add-periodo.php">Crear Periodo</a>
          <a class="dropdown-item" href="browse-asignatura.php">Asignaturas</a>
          <hr>
          <a class="dropdown-item" href="add-periodo.php">Periodo</a>
          <a class="dropdown-item" href="add-periodo-academico.php">Periodo academico</a>
          <hr>
          <a class="dropdown-item" href="add-pais.php">Añadir nuevo pais</a>
          <a class="dropdown-item" href="add-provincia.php">Añadir nuevo Provincia</a>
          <a class="dropdown-item" href="add-canton.php">Añadir nuevo canton</a>
          <hr>
          <a class="dropdown-item" href="integrar_moodle.php">Integrar con moodel</a>

        </div>

      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-user-graduate"></i> Estudiante
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="index.php">Matricula</a>
          <a class="dropdown-item" href="add-listado.php">Lista de estudiantes por curso</a>
          <a class="dropdown-item" href="add-listado-estudaintes.php">Lista de estudiantes por especialidad</a>
          <hr>
          <a class="dropdown-item" href="subir_pagos.php">Subir masivanente pagos</a>
          <hr>
          <a class="dropdown-item" href="deudores.php">lista de deudores</a>
          <a class="dropdown-item" href="admin-pagos.php">Pagos</a>
          <hr>
          <a class="dropdown-item" href="add_listado_pagos.php">Reporte de pagos por curso</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-chalkboard-teacher"></i> Docente
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="lista_docentes.php">Administrar docentes</a>
          <a class="dropdown-item" href="add-listado-docentes.php">Lista de docentes</a>
          <a class="dropdown-item" href="tabla-notas.php">Reportes de notas</a>
          <a class="dropdown-item" id="menu-opcion" href="#">Reportes de asistencias</a>
          <a class="dropdown-item" href="justificar-faltas.php">Justificar faltas</a>
          <a class="dropdown-item" href="calificaciones-docentes.php">Calificaciones pasadas</a>

        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-arrow-alt-circle-up"></i> Ficheros
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="add_ficheros.php">Subir archivos</a>
          <a class="dropdown-item" href="add-tdocumento.php">Tipos de archivos</a>
          <a class="dropdown-item" href="add_estado_documentos.php">Estado de documentos</a>
        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-chalkboard-teacher"></i> Certificados
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="tabla-asistencias.php">Asistencias</a>
          <a class="dropdown-item" href="tabla-faltas.php">Faltas</a>

        </div>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-arrow-alt-circle-up"></i> Reportes
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="estadistica_num_estu.php">Estudiantes por periodo</a>
          <a class="dropdown-item" href="estadistica_especialidad.php">Estudiantes por especialidad</a>
          <a class="dropdown-item" href="estadistica_num_estu_1er.php">Admisión por periodo</a>
          <a class="dropdown-item" href="etadistica-quinto-ciclo.php">Estudiante último cliclo</a>
          <a class="dropdown-item" href="estadistica-matriculacion.php">Estudiante Matiruculados por Usuario</a>
        </div>
      </li>
      <!-- Inicio LOGS E&R
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-solid fa-user-secret"></i>LOG
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="logs_docentes.php">Docente</a>
          <a class="dropdown-item" href="logs_administrador.php">Administrador</a>
        </div> 
      </li>
       Fin LOGS E&R-->
    </ul>
    </ul>
    <ul class="navbar-nav ml-auto nav-flex-icons">
      <a class="nav-link " href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span></span><i class="fas fa-user"></i> <?php echo $_SESSION['usuario']->getNombre(); ?><span class="icon-ellipsis-vert">
      </a>
      </li>
      <a onClick="return confirm('¿ Seguro que quiere cerrar seciòn ?');" href="controller_login.php?accion=CERRARCESION" class="btn btn-danger"><span class="icon-off"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</span></a>
  </div>
</nav>