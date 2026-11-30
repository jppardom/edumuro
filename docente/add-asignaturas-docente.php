<?php
  	require_once('cusuario.php');
 
if(isset($_REQUEST["submit"]) and $_REQUEST["submit"]=="insertar"){
		extract($_REQUEST);		
		$consulta =$pdo->prepare("SELECT * FROM  asignatura where id_asignatura=".$id_asignatura);
        $consulta->execute();
        $asignatura_ = $consulta->fetch(PDO::FETCH_ASSOC);
		
		//echo "<br>Horas semanales:".$asignatura_["horas_semanales"];
	
		
		$userCount	=	$db->getQueryCount('docente_periodo_asignatura','id');
		/*echo "<br>id;".$id;
		echo "<br>especialidad;".$id_especialidad;
		echo "<br>periodoac;".$id_periodoac;
		echo "<br>perido;".$id_periodo;
		echo "<br>asignatura;".$id_asignatura;
		echo "<br>docente;".$id_docente;
		echo "<br>paralelo;".$paralelo;
		'horas'=>$asignatura_q->horas_semanales,
        */

			$data	=	array(
							'id_especialidad'=>$id_especialidad,
							'id_periodoac'=>$id_periodoac,
							'id_periodo'=>$id_periodo,
							'id_asignatura'=>$id_asignatura,
							'id_docente'=>$id_docente,
							'paralelo'=>$paralelo,
							'horas'=>$asignatura_["horas_semanales"],
						);


			$insert	=	$db->insert('docente_periodo_asignatura',$data);
			if($insert){
				header('location:add-asignaturas-docente.php?id_docente='.$id_docente);
				exit;
			}else{
				header('location:add-asignaturas-docente.php?id_docente='.$id_docente);
				exit;
			}

	}

	include_once('cabecera.php');
?>
<br>
<br>
<!doctype html>
<html lang="en-US" xmlns:fb="https://www.facebook.com/2008/fbml" xmlns:addthis="https://www.addthis.com/help/api-spec"  prefix="og: http://ogp.me/ns#" class="no-js">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Distributivo docente</title>
	<link rel="stylesheet" href="assets/css/foto_perfil.css">
	<link rel="shortcut icon" href="https://demo.learncodeweb.com/favicon.ico">
	<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.0/themes/smoothness/jquery-ui.css" type="text/css">
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->
</head>

<body>
			<header class="blog-header py-1">
			</header>
	<?php
	$condition	=	'';
/*	if(isset($_REQUEST['id_especialidad']) and $_REQUEST['id_especialidad']!=""){
		$condition	.=	' AND id_especialidad="'.$_REQUEST['id_especialidad'].'" ';
	}
	if(isset($_REQUEST['id_periodoac']) and $_REQUEST['id_periodoac']!=""){
		$condition	.=	' AND id_periodoac="'.$_REQUEST['id_periodoac'].'" ';
	}
	if(isset($_REQUEST['id_periodo']) and $_REQUEST['id_periodo']!=""){
		$condition	.=	' AND id_periodo="'.$_REQUEST['id_periodo'].'" ';
	}
	if(isset($_REQUEST['id_asignatura']) and $_REQUEST['id_asignatura']!=""){
		$condition	.=	' AND id_asignatura="'.$_REQUEST['id_asignatura'].'" ';
	}*/
	if(isset($_REQUEST['id_docente']) and $_REQUEST['id_docente']!=""){
		$condition	.=	' AND id_docente="'.$_REQUEST['id_docente'].'" ';
	}

	$userData	=	$db->getAllRecords('docente','*',$condition,'ORDER BY id_docente DESC');
	?>

   	<div class="container">
		<div class="card">
		<div class="card">
			<div class="card-header"><i class="fa fa-fw fa-globe"></i> <strong>Buscar docente</strong> </div>
			<div class="card-body">
				
		<hr>
		
		<div>
				<tbody>
					<?php 
					if(count($userData)>0){
						$s	=	'';
						foreach($userData as $val){
							$s++;
					?>
<!-- <script>location.reload();</script> -->
<!-- aqui va el codigo para subir la foto de perfil				 -->
<!-- aqui termina el formulario de la foto de perfil -->
								
				<div>
					<table class="table table-striped table-bordered">	
		
					<tr>
						<th>Nombre</th> <td><?php echo $val['nombre'];?> <th>Teléfono fijo </th> <td><?php echo $val['tel_casa'];?></td>
					</tr>
					<tr>
						<th>Apellidos</th> <td><?php echo $val['apellidos'];?><th>Teléfono móvil</th> <td><?php echo $val['telefono'];?></td>
					</tr>	
						<th>Número de docuemnto</th> <td><?php echo $val['cedula'];?></td> <th>Dirección</th> <td><?php echo $val['direccion'];?></td>
					</tr>
					<tr>
						<th>Correo electrónico</th> <td><?php echo $val['correo'];?><th>Hoja de vida</th> <td><?php echo "Hoja de vida";?></td>
					</tr>	
					<?php 
						}
					}else{
					?>
					<tr><td colspan="6" align="center">No existen matriculas asignadas!</td></tr>
					<?php } ?>
				</tbody>
			</table>
		</div> <!--/.col-sm-12-->
		
	</div>

						</div>


	<br>	
<?php
	//echo "<br>".$condition."<br>";
	$condition1	=	' AND id_docente="'.$_REQUEST['id_docente'].'" ';
	$condition1=$condition1." AND  id_periodoac in (SELECT id_periodoac from periodo_academico WHERE periodo_academico.activo='ACTIVO') ";
	$userData	=	$db->getAllRecords('docente_periodo_asignatura','*',$condition1,' ORDER BY id DESC ');
	?>																	
	<div>
			<table class="table table-striped table-bordered">
				<thead>
					<tr class="bg-dark text-white">
						<th>ID</th>
						<th>Especialidad</th>
						<th class="text-center">P. Academico</th>
						<th class="text-center">Ciclo</th>
						<th class="text-center">Asignatura</th>
						<th class="text-center">Para.</th>
						<th class="text-center">Horas</th>
						<th class="text-center">Acciones&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
					</tr>
				</thead>
				<tbody>
					<?php 
					$total=0;
					if(count($userData)>0){
						$s	=	'';
						$total=0;
						foreach($userData as $date){
							$s++;
					?>
					<tr>
						<td><?php echo $date['id'];?></td>
						<td>
							<?php 
								$consulta_esp = $pdo->query("SELECT * FROM  especialidad where id_especialidad=".$date['id_especialidad']);	
								$esp_r = $consulta_esp->fetchAll(PDO::FETCH_OBJ);
								foreach ($esp_r as $esp_1){
									echo $esp_1->nombre;
								}	
							?>
						</td>
						<td>
							<?php 
								$consulta_periodo = $pdo->query("SELECT * FROM  periodo_academico where id_periodoac=".$date['id_periodoac']);	
								$esp_r = $consulta_periodo->fetchAll(PDO::FETCH_OBJ);
								foreach ($esp_r as $esp_1){
									echo $esp_1->nombre_periac;
								}	
							?>
						</td>
						<td>
						    <?php 
								$consulta_periodo = $pdo->query("SELECT * FROM  periodo where id_periodo=".$date['id_periodo']);	
								$esp_r = $consulta_periodo->fetchAll(PDO::FETCH_OBJ);
								foreach ($esp_r as $esp_1){
									echo $esp_1->nombre_periodo;
								}	
							?>
					    </td>

						<td>		
						    <?php 
								$consulta_periodo = $pdo->query("SELECT * FROM  asignatura where id_asignatura=".$date['id_asignatura']);	
								$esp_r = $consulta_periodo->fetchAll(PDO::FETCH_OBJ);
								foreach ($esp_r as $esp_1){
									echo $esp_1->nombre_asig;
								}	
							?>							
						</td>
						<td align="center">
						<?php 
								echo $date['paralelo'];	
							?>							
						</td>
						<td align="center">
						<?php 
								echo $date['horas'];	
								$total=$total+$date['horas'];
							?>							
						</td>
						<td align="center">
						<a href="asistencia.php?id_docente=<?php echo $date['id_docente'];?>&id=<?php echo $date['id'];?>&paralelo=<?php echo $date['paralelo'];?>" class="text-primary" ><i class="fa fa-fw fa-edit"></i>Asistencia</a><br>
						<a target=blank href="ImprimirAsistencia.php?id_docente=<?php echo $date['id_docente'];?>&id=<?php echo $date['id'];?>&paralelo=<?php echo $date['paralelo'];?>" class="text-primary" ><i class="fa fa-fw fa-print"></i>Asistencia</a><br>
						</tr>
											<?php 
						}
					}else{
					?>
					<tr><td colspan="8" align="center">No existen asignaturas </td></tr>
					<?php } ?>
					<tr>
						<td colspan="6" align="right">Total:</td>
						<td  align="center"><?php echo $total;?></td>
					</tr>
				</tbody>
			</table>
		</div> <!--/.col-sm-12-->
	</div>
	
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/jquery.caret/0.1/jquery.caret.js"></script>
	<script src="https://www.solodev.com/_/assets/phone/jquery.mobilePhoneNumber.js"></script>
	<script
  src="https://code.jquery.com/ui/1.12.0/jquery-ui.min.js"
  integrity="sha256-eGE6blurk5sHj+rmkfsGYeKyZx3M4bG+ZlFyA7Kns7E="
  crossorigin="anonymous"></script>
</body>
<footer>
<?php include_once('footer.php');	?>
</footer>
</html>
