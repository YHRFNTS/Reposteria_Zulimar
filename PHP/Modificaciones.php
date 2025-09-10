<!DOCTYPE html>
<html lang="es">
    <head>
        <meta name="refresh" content="30">
        <meta name="viewpart" content="width=device-width, initial scale=1.0">
        <link rel="stylesheet" href="../CSS/Repos.css">
        <link rel="icon" href="../logo.ico">
        <title>Modificaciones</title>
    </head>
    <body>
        <br>
        <div class="fondo">
            <br>
            <h2 class="texto">Reposter&iacute;a "ZuliMar"</h2>
            <br>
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
        <h2 class="texto">Modificar Datos</h2><br>
        <form action="Modificaciones.php" method="post">
            <h3 class="texto">Ingrese su nuevo nombre de Usuario</h3>
            <p class="texto"><input type="text" placeholder="Ingrese el Usuario" name="nombre_usuario"></p>
            <h3 class="texto">Ingrese su nueva contrase&ntilde;a</h3>
            <p class="texto"><input type="password" placeholder="Ingrese su contraseña" name="contra"></p>
            <h3 class="texto">Ingrese el correo de la cuenta</h3>
            <p class="texto"><input type="text" placeholder="Ingrese su correo" name="email" required></p>
            <p class="texto"><input type="submit"></p>
        </form>
        <br>
        <?php
        $conexion = mysqli_connect("localhost", "root", "", "reposteria");
        if ($_POST)
        {
            $nombre_usuario=$_POST['nombre_usuario'];
            $contra=$_POST['contra'];
            $email=$_POST['email'];
            $sql = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email='$email'");
            $query = mysqli_query ($conexion, "UPDATE usuarios set nombre_usuario='$nombre_usuario', contra='$contra' WHERE email='$email'");
            echo '
            <script>
                alert ("Modificaciones Realizadas Correctamente");
            </script>';
        }
        ?>
        <br><br>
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