<?php 
require_once('cusuario.php');
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Sistema academico</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" type="text/css" />
        <!-- Google fonts-->
        <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css" />

        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="assets/css/styles.css" rel="stylesheet" />
    </head>
    <body>
        <?php include_once('cabecera.php');?>        
        


        <!-- Icons Grid-->
        <section class="features-icons bg-light text-center">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-5 mb-lg-0 mb-lg-3">
                            <div class="features-icons-icon d-flex"><i class="bi bi-book m-auto text-primary"></i></div>
                            <h3>
                            Registro acadèmico
                            </h3>
                            <p class="lead mb-0">
                            Permite generar el registro acadèmico aprobado del estudiante
                            <a href="#" >
                                Elegir informe
                            </a>
                                
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-5 mb-lg-0 mb-lg-3">
                            <div class="features-icons-icon d-flex" ><i class="bi bi-bar-chart-fill m-auto text-primary"></i></div>
                            <h3>Estado de cuenta</h3>
                            <p class="lead mb-0">Genera un informe de todos los pagos realizados por el estudiante</p>
                            <a href="#" >
                            Genera Informe
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-0 mb-lg-3">
                            <div class="features-icons-icon d-flex"><i class="bi bi-calendar-check m-auto text-primary"></i></div>
                            <h3>Informe de asistencia</h3>
                            <p class="lead mb-0">Genera un informe de todas las asistencias y faltas realizadas por el estudiante</p>
                            <a href="#" >
                            consultar
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-5 mb-lg-0 mb-lg-3">
                            <div class="features-icons-icon d-flex"><i class="bi-window m-auto text-primary"></i></div>
                            <h3>Ficheros asignados</h3>
                            <p class="lead mb-0">comunicaciones asigandas al estudiante desde secretaria y cordinacion</p>
                            <a href="#">
                            Fichero
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-5 mb-lg-0 mb-lg-3">
                            <div class="features-icons-icon d-flex"><i class="bi-layers m-auto text-primary"></i></div>
                            <h3>Ficha socioeconomica</h3>
                            <p class="lead mb-0">Permite que el usuario pueda descargar libros que puede necesitar durante el periodo academico</p>
                            <a href="#" >
                            LLenar
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-0 mb-lg-3">
                            <div class="features-icons-icon d-flex"><i class="bi-terminal m-auto text-primary"></i></div>
                            <h3>Pasantias PRE. Vinculacion</h3>
                            <p class="lead mb-0">Permite al estudiante subir su informe de pasantias que a realizado</p>
                            <a href="#" >Subir informe</a>
                        
                        </div>
                    </div>
                </div>   
                <div class="row">
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-5 mb-lg-0 mb-lg-3">
                            <div class="features-icons-icon d-flex"><i class="bi-window m-auto text-primary"></i></div>
                            <h3>Evaluación docente</h3>
                            <p class="lead mb-0">Instrumento para realizar la eteroevaluación</p>
                            <a href="#" >
                            Heteroevaluación
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-5 mb-lg-0 mb-lg-3">
                            <div class="features-icons-icon d-flex"><i class="bi-window m-auto text-primary"></i></div>
                            <h3>Gamificación</h3>
                            <p class="lead mb-0">Herramientas digitales para la evaluación</p>
                            <a href="muro-estdiante-asignaturas.php?id_estudiante=<?php echo $_REQUEST['id_estudiante']; ?>" >
                            Gamificación
                            </a>

                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="features-icons-item mx-auto mb-0 mb-lg-3">
                            <div class="features-icons-icon d-flex"></i></div>
                        
                        </div>
                    </div>
                </div>  
                
    </section>
 
        <?php include_once('pie.php');?>   
    </body>
</html>
