<?php
require_once('cusuario.php');
?>
<!-- Bootstrap CSS -->
<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<!-- Popper.js -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<!-- Bootstrap JS -->
<script src="../assets/js/bootstrap.min.js"></script>

<?php
require_once('cusuario.php');
$id_propietario = $_SESSION['usuario']->getId();
$id_estudiante = $_SESSION['usuario']->getId();



$estudiante = $pdo->prepare("SELECT id_estudiante, numero_documento, CONCAT(nombre_1, ' ',  nombre_2, ' ', apellido_1,' ', apellido_2) AS nombre, nombre_1, nombre_2, apellido_1, apellido_2, imagen FROM estudiante WHERE id_estudiante='" . $id_estudiante . "'");
$estudiante->execute();
$user = $estudiante->fetch();
$_SESSION['cedula'] = $user['numero_documento'];
$cedula = $user["numero_documento"];

$ruta = "../" . $user["imagen"];

?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark justify-content-between">
    <a class="navbar-brand" href="index.php">
        <img src="../assets/images/itsms.png" width="50" height="50" alt="">
    </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mr-auto">
            
            <li class="nav-item dropdown">
                <a class="nav-link navbar-brand dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-edit"></i> Datos estudiante
                </a>
                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <!-- <a class="dropdown-item" href="edit-informacion-estudiante.php?id_estudiante=<?php echo $_SESSION['usuario']->getId(); ?>">Actualizar datos</a> -->
                    <a class="dropdown-item" href="edit_estudainte.php?id_estudiante=<?php echo $_SESSION['usuario']->getId(); ?>">Actualizar clave</a>
                </div>
            </li>

            <li class="nav-item dropdown">
                <!-- <a class="nav-link navbar-brand dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> -->
                <?php 
                
                    
                     ?>
                
            </li>

        </ul>
    </div>
    <ul class="navbar-nav ml-auto nav-flex-icons">
        <li>
            <a class="navbar-brand" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span></span><img class="rounded-circle" src="<?php echo $ruta ?>" alt="" width="40"> <?php echo $user["nombre"]; ?><span class="icon-ellipsis-vert">
            </a>
        </li>
        <li>
            <a onClick="return confirm('¿ Seguro que quiere cerrar seciòn ?');" href="controller_login.php?accion=CERRARCESION" class="btn btn-danger">
                <span class="icon-off">
                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                </span>
            </a>
        </li>
    </ul>

</nav>
<?php


?>

<?php
$condition    =    '';
if (isset($id_estudiante) != "") {
}

echo "<br>" . $condition;


?>