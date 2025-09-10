<!DOCTYPE html>
<html lang="es">
    <head>
        <meta name="refresh" content="30">
        <meta name="viewpart" content="width=device-width, initial scale=1.0">
        <link rel="stylesheet" href="../CSS/Repos.css">
        <link rel="icon" href="../logo.ico">
        <title>Consultas</title>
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
        <h2 class="texto">Consulta de Usuario</h2><br>
        <form action="Consultas.php" method="post">
            <h3 class="texto">Ingrese su correo</h3>
            <p class="texto"><input type="text" placeholder="Ingrese su correo" name="email" required></p>
            <p class="texto"><input type="submit"></p>
        </form>
        <?php
        $conexion = mysqli_connect("localhost", "root", "", "reposteria");
        if ($_POST)
        {
            $email=$_POST['email'];
            $consulusu = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email='$email'");
            if (mysqli_num_rows($consulusu)>0)
            {
                echo '<h2 class="texto">Datos del Usuario</h2>';
                echo "<table border=1 align=center justify_content>";
                echo "<tr><th colspan=7><h3>Datos Recibidos</h3></th></tr>";
                echo "<tr><th>Nombre de Usuario</th> 
                      <th>Correo</th> 
                      <th>Contrase&ntilde;a</th> ";
            }
            while ($registro = mysqli_fetch_array($consulusu))
            { 
                echo "<tr>";
                echo "<td>".$registro["nombre_usuario"]."</td>";
				echo "<td>".$registro["email"]."</td>";
				echo "<td>".$registro["contra"]."</td>";
            }
        }
        ?>
        <br><br>
    </body>
</html>