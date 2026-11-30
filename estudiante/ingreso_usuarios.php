<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Sistema de matriculación ISTMS</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="../assets/css/login.css">
 
</head>
<body>
  <main class="d-flex align-items-center min-vh-100 py-3 py-md-0">
    <div class="container">
      <div class="card login-card">
        <div class="row no-gutters">
          <div class="col-md-5">
            <img src="../assets/images/login.jpg" alt="login" class="login-card-img">
          </div>
          <div class="col-md-7">
            <div class="card-body">
              <div >
                <img src="../assets/images/itsms.png" alt="logo" class="logo" >
              </div>
              <p class="login-card-description">Ingreso de estudiantes al sistema de matrículación ISTMS</p>
              <form id="form1" name="form1" method="post" action="controller_login.php">
                  <div class="form-group">
                    <label for="usuario" class="sr-only">Email</label>
                    <input  name="usuario" id="usuario" class="form-control" placeholder="Email address">
                  </div>
                  <div class="form-group mb-4">
                    <label for="password" class="sr-only">Password</label>
                    <input name="clave" type="password" id="clave" class="form-control" placeholder="***********">
                    <input name="entrar" type="hidden" id="entrar" value="entrar" />
                    <input name="tipo" type="hidden" id="tipo" value="ESTUDIANTE" />
                    <div align="right">
                      <a href="resetDocentes.php">Recuperar contraseña?</a>
                    </div>
                  </div>
                  
                  <input name="login" id="login" class="btn btn-block login-btn mb-4" type="submit" value="Ingresar">
                  
                </form>
            </div>
          </div>
        </div>
      </div>
      
    </div>
  </main>
  <script src="../assets/js/bootstrap.min.js"></script>
</body>
<footer>
<?php include_once('pie.php');	?>
</footer>
</html>
