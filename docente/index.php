<?php
    require_once('usuario.php');
    session_start();
    if (!isset($_SESSION['usuario'])) {
      header('Location: ingreso_usuarios.php');
    }
      require_once("../db.php");
      include_once('../config.php');

 /* $id=$_REQUEST["id"];
  $asistencia = $pdo->prepare('SELECT * FROM  asistencia where id='.$id.';');
  $asistencia->execute();
  $numRegistros = $asistencia->rowCount();*/

  if($numRegistros==0)
  {
      $accion="NUEVO";
  }
  else {
      $accion="EDITAR";
  }
  //echo "accion=".$accion;

	if(!empty($_POST["guardar"])) {
    $id_semana=$_REQUEST["id_semana"];
		$contador = count($_POST["pro_id_asistencia"]);
		//echo "<br>Contador:".$contador;

    $ProContador=0;
		$queryValue = "";
    
    

    for($i=0;$i<$contador;$i++) {
			if(!empty($_POST["pro_id_asistencia"][$i]) || !empty($_POST["pro_asistio"][$i]) || !empty($_POST["pro_no_asistio"][$i])) {
				$ProContador++;
        /*echo "<br>Linea".$_POST["pro_nombre"][$i];
        echo "<br>Horas Asignadas:".$_REQUEST["horas"][$i];
        echo "<br>Horas Asistio:".$_REQUEST["pro_asistio"][$i];
        echo "<br>Horas no asisitio:".$_POST["pro_no_asistio"][$i];
        echo "<br>horas_justificadas:".$_POST["horas_justificadas"][$i];
        echo "<br>total_horas:".$_POST["total_horas"][$i];
        echo "<br>Semana:".$id_semana;
        echo "<br>Id_estudiante:".$_REQUEST["id_estudiante"][$i];
        echo "<br>docente:".$_REQUEST["id_docente"][$i];        
        echo "<br>Periodo Academico:".$_REQUEST["id_periodoac"][$i];
        echo "<br>Periodo:".$_REQUEST["id_periodo"][$i];
        echo "<br>Asignatura:".$_REQUEST["id_asignatura"][$i];
        echo "<br>Especilidad:".$_REQUEST["id_especialidad"][$i];
        echo "<br>Paralelo:".$_REQUEST["paralelo"][$i];
        echo "<br>id:".$_REQUEST["id_"][$i];
        echo "<br>**************************************************************";
        */
        $SQL="";
        if($accion=="NUEVO"){
          $SQL="INSERT INTO `asistencia` (`id_estudiante`,`id_semana`       , `id`   , `id_docente`                   , `id_especialidad`                   , `id_periodo`                   , `id_periodoac`                   , `id_asignatura`                   , `paralelo`                   ,  `horas_clase`                , `horas_asistio`                  , `hora_falta`                   ,  `hora_justificada`                )"; 
          $SQL=$SQL."             VALUES (".$_REQUEST["id_estudiante"][$i].",".$id_semana.", ".$id.", ".$_REQUEST["id_docente"][$i].", ".$_REQUEST["id_especialidad"][$i].", ".$_REQUEST["id_periodo"][$i].", ".$_REQUEST["id_periodoac"][$i].", ".$_REQUEST["id_asignatura"][$i].", '".$_REQUEST["paralelo"][$i]."',  ".$_POST["total_horas"][$i].", ".$_REQUEST["pro_asistio"][$i].", ".$_POST["pro_no_asistio"][$i].",  ".$_POST["horas_justificadas"][$i]."); ";
        }
        if($accion=="EDITAR"){
          $sumaHOras=$_REQUEST["pro_asistio"][$i]+ $_POST["pro_no_asistio"][$i]+ $_POST["horas_justificadas"][$i];
          if($sumaHOras==$_POST["total_horas"][$i]){
            $SQL="UPDATE `asistencia` SET `id_docente` = '".$_REQUEST["id_docente"][$i]."', `id_especialidad` = '".$_REQUEST["id_especialidad"][$i]."', `id_periodo` = '".$_REQUEST["id_periodo"][$i]."', `id_periodoac` = '".$_REQUEST["id_periodoac"][$i]."', `id_asignatura` = '".$_REQUEST["id_asignatura"][$i]."', `paralelo` = '".$_REQUEST["paralelo"][$i]."', `horas_clase` = '".$_POST["total_horas"][$i]."', `horas_asistio` = '".$_REQUEST["pro_asistio"][$i]."', `hora_falta` = '".$_POST["pro_no_asistio"][$i]."', `hora_justificada` = '".$_POST["horas_justificadas"][$i]."' WHERE `asistencia`.`id_asistencia` = ".$_REQUEST["item_index"][$i].";";
          }
          else {
            echo "<script>alert('ERROR, la suma de las horas no puede exceder del total de horas impartidas');</script>";
            echo "<br>**************************************************************";
            echo "<br>ERROR, la suma de las horas no puede exceder del total de horas impartidas<br>";
            echo "<a href=index.php?id_docente=".$_REQUEST["id_docente"][$i]."&id=".$_REQUEST["id"].">Regresar</a>";
            echo "<br>**************************************************************";
            return;
          }
          
        }
        //echo "<br>".$SQL."-----------------";
        $asistencia = $pdo->prepare($SQL);
        $asistencia->execute();
			}
      
		}
    if($accion=="EDITAR"){
      echo "<script>alert('ATENCIÓN, actualizadoss correctamente');</script>";
    }
    else{
      echo "<script>alert('registros insertados correctamente');</script>";
      header('Location: index.php?id_docente='.$_REQUEST["id_docente"][$i]."&id=".$_REQUEST["id"]);
    }

			if(!empty($resultadocon)) $resultado = " <br><ul class='list-group' style='margin-top:15px;'>
        <li class='list-group-item'>Registro(s) Agregado Correctamente.</li></ul>";
	}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">
<title>Inputs dinamicos dinamicos usando jQuery y PHP - BaulPHP</title>

<!-- Bootstrap core CSS -->
<link href="dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Custom styles for this template -->
<link href="assets/sticky-footer-navbar.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
<script src="http://code.jquery.com/jquery-2.1.1.js"></SCRIPT>
<script>
function AgregarMas() {
	$("<div>").load("InputDinamico.php", function() {
			$("#productos").append($(this).html());
	});	
}
function BorrarRegistro() {
	$('div.lista-producto').each(function(index, item){
		jQuery(':checkbox', this).each(function () {
            if ($(this).is(':checked')) {
				$(item).remove();
            }
        });
	});
}
</script>

</head>

<body>
<header> 
  <!-- Fixed navbar -->
  <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark"> <a class="navbar-brand" href="#">BaulPHP</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation"> <span class="navbar-toggler-icon"></span> </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active"> <a class="nav-link" href="index.php">Inicio <span class="sr-only">(current)</span></a> </li>
      </ul>
      <form class="form-inline mt-2 mt-md-0">
        <input class="form-control mr-sm-2" type="text" placeholder="Buscar" aria-label="Search">
        <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Busqueda</button>
      </form>
    </div>
  </nav>
</header>

<!-- Begin page content -->

<div class="container">
  
  <hr>
  <div class="row">
    <div class="col-12 col-md-12"> 
      <!-- Contenido -->
<FORM name="frmProduct" method="post" action="">
        <div id="productos">
        <h3 class="mt-5">Asistencia de la semana de labores:</h3>
							<?php 			
              
              if($accion=="EDITAR"){
                $sql="select * from asistencia where id=".$_REQUEST["id"].";";
                //echo "<br>".$sql;
                $datos = $pdo->query($sql);
                $row_asistencia = $datos->fetchAll(PDO::FETCH_OBJ);
                foreach ($row_asistencia as $asist){
                  $semanaElegida=$asist->id_semana; 
                }
              }
								$consulta = $pdo->query("SELECT * FROM  semanas_labores order by numero");	
								$semana_laboral = $consulta->fetchAll(PDO::FETCH_OBJ);	
							?>
							<select id="id_semana" name="id_semana" class="form-control" required  >
								<option value="">Seleccione una semana</option>
								<?php foreach ($semana_laboral as $sem){ 
											if($sem->id_semana==$semanaElegida)
												$selecionado="selected";
											else
											    $selecionado="";
								?>								
									<option  value="<?php echo $sem->id_semana ?>" <?php echo $selecionado; ?>> <?php echo "Semana: ".$sem->numero." Inicio: ".$sem->semana_inicio." Fin: ".$sem->semana_fin." Examenes: ".$sem->examenes?></option>
								<?php } ?>
							</select>
<?php 
        $id=$_REQUEST["id"];
        $consulta = $pdo->query("SELECT * FROM  docente_periodo_asignatura where id=".$id.";");	
        $docenteP = $consulta->fetchAll(PDO::FETCH_OBJ);
        foreach ($docenteP as $adocente){ 
          /*echo "<br>id_Periodoac:".$adocente->id_periodoac;
          echo "<br>id_docente:".$adocente->id_docente;
          echo "<br>id_periodo:".$adocente->id_periodo;
          echo "<br>id_especiaidad:".$adocente->id_especialidad;
          echo "<br>id_asignatura:".$adocente->id_asignatura;
          echo "<br>Paralelo:".$adocente->paralelo;
          echo "<br>horas:".$adocente->horas;*/
          if($accion=="NUEVO"){
              $sql="SELECT periodo_academico.nombre_periac, estudiante.nombre_1, estudiante.nombre_2, estudiante.apellido_1, estudiante.apellido_2, detalle_matricula.* FROM  detalle_matricula,estudiante,periodo_academico where ";
              $sql=$sql." detalle_matricula.id_periodoac=periodo_academico.id_periodoac AND ";
              $sql=$sql." detalle_matricula.id_estudiante=estudiante.id_estudiante AND ";
              $sql=$sql." detalle_matricula.id_periodo=".$adocente->id_periodo." AND ";
              $sql=$sql." detalle_matricula.id_periodoac=".$adocente->id_periodoac." AND ";
              $sql=$sql." detalle_matricula.id_especialidad=".$adocente->id_especialidad." AND ";
              $sql=$sql." detalle_matricula.id_asignatura=".$adocente->id_asignatura." order by detalle_matricula.id_detalle_matricula,detalle_matricula.id_estudiante ";
          }
          if($accion=="EDITAR"){
             $sql="SELECT asistencia.*,estudiante.nombre_1,estudiante.nombre_2,estudiante.apellido_1,estudiante.apellido_2,periodo_academico.nombre_periac FROM asistencia,estudiante,periodo_academico ";
             $sql=$sql." WHERE asistencia.id_periodoac=periodo_academico.id_periodoac  and asistencia.id_estudiante=estudiante.id_estudiante and id=".$id.";";
          }

          ?>
              <div class="lista-producto float-clear " style="clear:both;">
                <ul class="list-group">
                  <li class="list-group-item">
                      <div class="table table-dark nav-link  float-left bg-blue" style="width:50px;">Id.</div>
                      <div class="table table-dark nav-link  float-left bg-blue float-left" style="width:230px;">Estudiante</div>
                      <div class="table table-dark nav-link  float-left bg-blue float-left" style="width:70px;">Asistio</div>
                      <div class="table table-dark nav-link  float-left bg-blue float-left" style="width:60px;">Falta</div>
                      <div class="table table-dark nav-link  float-left bg-blue float-left" style="width:100px;">Justificadas</div>
                      <div class="table table-dark nav-link  float-left bg-blue float-left" style="width:90px;">T. horas</div>
                      <div class="table table-dark nav-link  float-left bg-blue float-left" style="width:80px;">Paralelo</div>
                      <div class="table table-dark nav-link  float-left bg-blue float-left" style="width:250px;">Periodo</div>  
                  </li>
          <?php
          $consulta = $pdo->query($sql);
          $estudiante = $consulta->fetchAll(PDO::FETCH_OBJ);	
          $id_asistencia=0;
          foreach ($estudiante as $est){ 
            if($accion=="EDITAR"){
              $id_asistencia=$est->id_asistencia;
              $horas_asistio=$est->horas_asistio;
              $horas_falta=  $est->hora_falta;
              $horas_justificada=$est->hora_justificada;
            }
            else{
              $id_asistencia++;
              $horas_asistio=$adocente->horas;
              $horas_falta=  0;
              $horas_justificada=0;

            }
              //echo "<br>".$est->nombre_periac." Estudainte: Nombre:"; ?>

                    <li class="list-group-item">
                        <input type="hidden" name="item_index[]" value="<?php echo $id_asistencia;?>" />
                        <input type="hidden" name="id_[]" value="<?php echo $id;?>" />
                        <input type="hidden" name="horas[]" value="<?php echo $adocente->horas;?>" />
                        <div class="float-left"><input type="hidden" name="id_estudiante[]" value="<?php echo $est->id_estudiante;?>"/></div>
                        <div class="float-left"><input type="hidden" name="id_docente[]" value="<?php echo $adocente->id_docente;?>"/></div>
                        <div class="float-left"><input type="hidden" name="id_periodoac[]" value="<?php echo $adocente->id_periodoac;?>"/></div>
                        <div class="float-left"><input type="hidden" name="id_periodo[]" value="<?php echo $adocente->id_periodo;?>"/></div>
                        <div class="float-left"><input type="hidden" name="id_asignatura[]" value="<?php echo $adocente->id_asignatura;?>"/></div>
                        <div class="float-left"><input type="hidden" name="id_especialidad[]" value="<?php echo $adocente->id_especialidad;?>"/></div>
                        

                        <div class="float-left"><input class="form-control" type="text" readonly name="pro_id_asistencia[]" style="width:50px;" value="<?php echo $id_asistencia;?>" /></div>
                        <div class="float-left"><input class="form-control" type="text" readonly name="pro_nombre[]" style="width:230px;" value="<?php echo $est->nombre_1." ".$est->nombre_2." ".$est->apellido_1." ".$est->apellido_2;?>" /></div>
                        <div class="float-left"><input class="form-control" required type="text" name="pro_asistio[]" style="width:70px;" value=<?php echo $horas_asistio;?> /></div>
                        <div class="float-left"><input class="form-control" required type="text" name="pro_no_asistio[]" style="width:60px;" value=<?php echo $horas_falta;?> /></div>
                        <div class="float-left"><input class="form-control" required type="text" name="horas_justificadas[]" style="width:100px;" value=<?php echo $horas_justificada;?> /></div>
                        <div class="float-left"><input class="form-control" required readonly type="text" name="total_horas[]" style="width:90px;" value=<?php echo $adocente->horas;?> /></div>
                        <div class="float-left"><input class="form-control" type="text" readonly name="paralelo[]" style="width:80px;" value="<?php echo $adocente->paralelo; ?>"/></div>
                        <div class="float-left"><input class="form-control" type="text" readonly name="pro_periodo[]" style="width:250px;" value="<?php echo $est->nombre_periac; ?>"/></div>
                    </li>

          <?php
          }
        }
?>
                </ul> 
              </div>
                      <?php //require_once("InputDinamico.php") ?>
        </div>
        <div class="btn-action float-clear">
        <span class="success"><?php if(isset($resultado)) { echo $resultado; }?></span>
        </div>
        <div style="position: relative;">
        <input class="btn btn-primary" type="submit" name="guardar" value="Guardar Ahora" />
        </div>
    </div>
</form>


      <!-- Fin Contenido --> 
    </div>
  </div>
  <!-- Fin row --> 

  
</div>
<!-- Fin container -->
<footer class="footer">
  <div class="container"> <span class="text-muted">
    <p>Códigos <a href="https://www.baulphp.com/" target="_blank">BaulPHP</a></p>
    </span> </div>
</footer>

<!-- Bootstrap core JavaScript
    ================================================== --> 
<!-- Placed at the end of the document so the pages load faster --> 

<script src="dist/js/bootstrap.min.js"></script>
</body>
</html>