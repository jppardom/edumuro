<?php
require_once('cusuario.php');
?>
<!doctype html>
<html lang="en-US" xmlns:fb="https://www.facebook.com/2008/fbml" xmlns:addthis="https://www.addthis.com/help/api-spec" prefix="og: http://ogp.me/ns#" class="no-js">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Listado de estudiantes</title>

	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
  	<link rel="stylesheet" href="assets/css/login.css">
	<link href="assets/css/style.css" rel="stylesheet">
	<script src="http://code.jquery.com/jquery-2.1.1.js"></SCRIPT>
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">

</head>
<style type="text/css">
	img {
		border: 0;
	}
</style>

<body>
	<?php
	include_once('cabecera.php');

	$condition	=	'';
	if (isset($_REQUEST['nombre_1']) and $_REQUEST['nombre_1'] != "") {
		$condition	.=	' AND CONCAT(nombre_1," ",nombre_2) LIKE "%' . trim($_REQUEST['nombre_1']) . '%" ';
	}
	if (isset($_REQUEST['apellido_1']) and $_REQUEST['apellido_1'] != "") {
		$condition	.=	' AND CONCAT(apellido_1," ",apellido_2) LIKE "%' . trim($_REQUEST['apellido_1']) . '%" ';
	}

	if (isset($_REQUEST['numero_documento']) and $_REQUEST['numero_documento'] != "") {
		$condition	.=	' AND numero_documento LIKE "%' . trim($_REQUEST['numero_documento']) . '%" ';
	}

	if (isset($_REQUEST['df']) and $_REQUEST['df'] != "") {

		$condition	.=	' AND DATE(dt)>="' . $_REQUEST['df'] . '" ';
	}
	if (isset($_REQUEST['dt']) and $_REQUEST['dt'] != "") {

		$condition	.=	' AND DATE(dt)<="' . $_REQUEST['dt'] . '" ';
	}

	$userData	=	$db->getAllRecords('estudiante', 'id_estudiante,CONCAT(nombre_1," ",nombre_2),CONCAT(apellido_1," ",apellido_2),nombre_1,nombre_2,apellido_1,apellido_2,numero_documento,imagen', $condition, ' ORDER BY id_estudiante DESC LIMIT 200');
	?>

	<div class="container">
		<div class="card">
			<div class="card-header"></i>
				<h2> <i class="fas fa-users"></i> lista de estudiantes </h2>
			</div>
			<br>
		</div>
		<div class="card">
			<div class="card-header"><i class="fa fa-fw fa-globe"></i> <strong>Buscar estudiantes</strong> <a href="add-estudiante.php" class="float-right btn btn-dark btn-sm"><i class="fa fa-fw fa-plus-circle"></i> Añadir Estudiante</a></div>
			<div class="card-body">
				<?php
				if (isset($_REQUEST['msg']) and $_REQUEST['msg'] == "rds") {
					echo	'<div class="alert alert-success"><i class="fa fa-thumbs-up"></i> Reporte eliminado exitosamente!</div>';
				} elseif (isset($_REQUEST['msg']) and $_REQUEST['msg'] == "rus") {
					echo	'<div class="alert alert-success"><i class="fa fa-thumbs-up"></i> Reporte actualizado exitosamente!</div>';
				} elseif (isset($_REQUEST['msg']) and $_REQUEST['msg'] == "rnu") {
					echo	'<div class="alert alert-warning"><i class="fa fa-exclamation-triangle"></i> No se ha realizado ningun cambio!</div>';
				} elseif (isset($_REQUEST['msg']) and $_REQUEST['msg'] == "rna") {
					echo	'<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Algo salio mal <strong>Please try again!</strong></div>';
				}
				?>
				<div class="col-sm-12">
					<h5 class="card-title"><i class="fa fa-fw fa-search"></i> Buscar</h5>
					<form method="get">
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Cedula</label>
									<input type="text" name="numero_documento" id="numero_documento" class="form-control" value="<?php echo isset($_REQUEST['numero_documento']) ? $_REQUEST['numero_documento'] : '' ?>" placeholder="cedula">
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Apellido</label>
									<input type="text" name="apellido_1" id="apellido_1" class="form-control" value="<?php echo isset($_REQUEST['apellido_1']) ? $_REQUEST['apellido_1'] : '' ?>" placeholder="Apellido">
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Nombre</label>
									<input type="text" name="nombre_1" id="nombre_1" class="form-control" value="<?php echo isset($_REQUEST['nombre_1']) ? $_REQUEST['nombre_1'] : '' ?><?php echo isset($_REQUEST['nombre_2']) ? $_REQUEST['nombre_2'] : '' ?>" placeholder="Nombre">
								</div>
							</div>




							<div class="col-sm-2">
								<div class="form-group">
									<label>&nbsp;</label>
									<div>
										<button type="submit" name="submit" value="search" id="submit" class="btn btn-primary"><i class="fa fa-fw fa-search"></i> Buscar</button>
										<br>
										<br>
										<a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-danger"><i class="fa fa-fw fa-sync"></i> Limpiar</a>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>

		<hr>
		<style>
			.td{
				display: table-cell;
				vertical-align: middle;
			}
		</style>

		<div>
			<table id="TablaEstudiante" class="table table-striped table-bordered">
				<thead>
					<tr class="bg-dark text-white">
						<th>ID</th>
						<th>Cedula</th>
						<th>Apellidos</th>
						<th>Nombres</th>
						<th>Avatar</th>
						<th class="text-center">PDF</th>
						<th class="text-center">Acciones</th>
					</tr>
				</thead>
				<tbody>
					<?php
					if (count($userData) > 0) {
						$s	=	'';
						foreach ($userData as $val) {
							$s++;
					?>
							<tr>
								<td class="td"><?php echo $s; ?></td>
								<td><?php echo $val['numero_documento']; ?></td>
								<td><?php echo $val['apellido_1'] . " " . $val['apellido_2']; ?></td>
								<td><?php echo $val['nombre_1'] . " " . $val['nombre_2'] ?></td>
								<?php
								if (file_exists($val['imagen'])) {
									$img = $val['imagen'];
								} else {
									$img = "assets/fotos_perfil/user.png";
								}
								?>

								<td><img class="rounded-circle" src="<?php echo $img; ?>" width="60"></td>


								<td>
									<!-- <a target="_blank" href="pensum_academico.php?id_estudiante=<?php echo $val['id_estudiante']; ?>" class="text-primary"><i class="fas fa-file-pdf"></i></i> Detalle de Notas</a><br> -->
									<a target="_blank" href="registro_academico.php?id_estudiante=<?php echo $val['id_estudiante']; ?>" class="text-primary"><i class="fas fa-file-pdf"></i></i> Record Academico</a><br>
									<a target="_blank" href="generarpdf.php?id_estudiante=<?php echo $val['id_estudiante']; ?>" class="text-primary"><i class="fas fa-file-pdf"></i></i> Ficha Socioecon&oacute;mica</a><br>
									<!-- <a target="_blank" href="estadoCuenta.php?id_estudiante=<?php echo $val['id_estudiante']; ?>" class="text-primary"><i class="fas fa-file-pdf"></i></i>Pagos</a> -->
								</td>
								<td align="center">

									<a href="edit-estudiante.php?editId=<?php echo $val['id_estudiante']; ?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Editar</a> <br>
									<a href="add-matricula.php?editId=<?php echo $val['id_estudiante']; ?>" class="text-primary"><i class="fa fa-fw fa-edit"></i> Matricular</a> |
									<a href="delete.php?delId=<?php echo $val['id_estudiante']; ?>" class="text-danger" onClick="return confirm('seguro que quiere eliminar este estudiante?');"><i class="fa fa-fw fa-trash"></i> Eliminar</a>
							</tr>

						<?php
						}
					} else {
						?>

						<tr>
							<td colspan="7" align="center">No Existen estudiantes</td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
		</div> <!--/.col-sm-12-->
	</div>


	<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
	<script src="https://code.jquery.com/ui/1.12.0/jquery-ui.min.js" integrity="sha256-eGE6blurk5sHj+rmkfsGYeKyZx3M4bG+ZlFyA7Kns7E=" crossorigin="anonymous"></script>
	<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
	<script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
	<script src="https://code.jquery.com/ui/1.12.0/jquery-ui.min.js" integrity="sha256-eGE6blurk5sHj+rmkfsGYeKyZx3M4bG+ZlFyA7Kns7E=" crossorigin="anonymous"></script>
	<script>
		$(document).ready(function() {
			jQuery(function($) {
				var input = $('[type=tel]')
				input.mobilePhoneNumber({
					allowPhoneWithoutPrefix: '+1'
				});
				input.bind('country.mobilePhoneNumber', function(e, country) {
					$('.country').text(country || '')
				})
			});

			//From, To date range start
			var dateFormat = "yy-mm-dd";
			fromDate = $(".fromDate").datepicker({
					changeMonth: true,
					dateFormat: 'yy-mm-dd',
					numberOfMonths: 2
				})
				.on("change", function() {
					toDate.datepicker("option", "minDate", getDate(this));
				}),
				toDate = $(".toDate").datepicker({
					changeMonth: true,
					dateFormat: 'yy-mm-dd',
					numberOfMonths: 2
				})
				.on("change", function() {
					fromDate.datepicker("option", "maxDate", getDate(this));
				});


			function getDate(element) {
				var date;
				try {
					date = $.datepicker.parseDate(dateFormat, element.value);
				} catch (error) {
					date = null;
				}
				return date;
			}
			//From, To date range End here	

		});

		//paginar una tabla


		$(function() {

			$('#TablaEstudiante').DataTable({
				"paging": true,
				"lengthChange": false,
				"searching": false,
				"ordering": true,
				"info": true,
				"autoWidth": false,
				"responsive": true,
			});
		});
	</script>
	<script src="assets/js/bootstrap.min.js"></script>
</body>
<footer>
	<?php include_once('footer.php');	?>
</footer>

</html>