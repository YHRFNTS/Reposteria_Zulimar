<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <title>Baja de Cuentas</title>
  <link rel="stylesheet" type="text/css" href="../CSS/Repos.css">
  <link rel="icon" href="../logo.ico">
  </style>
</head>
    <body>
        <br>
        <div class="fondo">
            <br>
            <h2 class="texto">Reposter&iacute;a "ZuliMar"</h2>
            <p class="texto"><b>
            <p class="texto"><img src="../IMG/logon.png" height="200" width="200"></p>
        </div>
        <br>
        <nav>
            <ul class="menuh">
                <li><a href="Pag_Principal.php">Inicio</a></li>
                <li>
                    <a href="">Contactenos</a>
                    <ul class="menuv">
                        <li class="fle"><img src="../IMG/wlogo.png" height="50" width="50"><a href="">7773472320</a></li>
                        <li class="fle"><img src="../IMG/flogo.png" height="50" width="50"><a href="https://www.facebook.com/profile.php?id=100086767386690">Facebook</a></li>
                        <li class="fle"><img src="../IMG/flogo.png" height="50" width="50"><a href="https://www.facebook.com/Zuli.reposteria">Facebook</a></li>
                        <li class="fle"><a href="https://goo.gl/maps/pGmB9SpqLQqMWaAk9">Ubicaci&oacute;n</a></li>
                    </ul>
                </li>
                <li><a href="../HTML/Conocenos.html">Conocenos</a></li>
                <li><a href="../HTML/Tienda.html">Tienda</a></li>
                <li><a href="CerrarSesion.php">Cerrar Sesi&oacute;n</a></li>
                <li><a href="../HTML/Opciones_Cuenta.html">Cuenta</a></li>
            </ul>
        </nav>
        <h1 class="texto">Eliminar Cuenta</h1><br/>
        <h2 class="texto">¿Est&aacute;s seguro que quieres eliminar permanentemente la cuenta?</h2><br>
        <h3 class="texto">Una vez eliminada la cuenta ya no podra recuperarse</h3><br>
        <form action="BajaCuenta.php" method="POST" class="box">
          <h3 class="texto">Correo Electronico</h3><br>
          <p class="texto"><input type="text" name="email" placeholder="Escribe el correo a eliminar"/></p>
          <p class="texto"><input type="submit" name="Eliminar" value="Borrar" data-toggle="modal"></p>
        </form>
        </div>
<?php
$conexion = mysqli_connect("localhost", "root", "", "reposteria");
if($_POST)
{
  $email = $_POST['email'];
  $query = mysqli_query($conexion, "DELETE FROM usuarios WHERE email='$email'");
  $close = mysqli_close($conexion);
  $ejecutar = ($close);
  if ($ejecutar)
  {
    echo '
    <script>
      alert ("Usario eliminado correctamnte");
      window.location = "../Index.php";
    </script>';
    session_destroy();
  }else
  {
    echo '
    <script>
      alert ("Usuario no eliminado");
    </script>';
  }
}
?>
        <br>
        <footer class="noms">
            <br>
            <h2 class="texto">Nombre de los Programadores</h2>
            <h4 class="texto">Fuentes Mart&iacute;nez Yahir</h4>
            <h4 class="texto">Aranda Ramirez Dira Mariel</h4>
            <h4 class="texto">Lagunas Bernardo Yatziri</h4>
            <h4 class="texto">6105</h4>
            <br>
        </footer>
    </body>
</html>