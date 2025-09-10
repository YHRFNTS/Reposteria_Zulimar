<?php //Esta etiqueta indica el inicio de una parte de Php en el documento
session_start();
if (isset($_SESSION['nombre_usuario']))
{
    header("location: ./PHP/Pag_Principal.php");
}
?> <!--Esta etiqueta indica el cierre de la parte de Php en el documento-->
<!DOCTYPE html> <!--Esta etiqueta indica el inicio del documento HTML-->
<html lang="es"> <!--Esta etiquueta indica el lenguaje del documento HTML-->
    <head> <!--Esta etiqueta indica el incio del head-->
        <meta name="refresh" content="30"> <!--Estas etiquetas indican los metadatos incluidos-->
        <meta name="viewpart" content="width=device-width, initial scale=1.0">
        <link rel="stylesheet" href="./CSS/Repos.css"> <!--Estas etiquetas indican los archivos relacionados al documento-->
        <link rel="icon" href="./logo.ico">
        <title>Registro o Login</title> <!--Esta etiqueta indica el nombre de la página-->
    </head> <!--Esta etiqueta indica el cierre del head-->
    <body> <!--Esta pagina indica la apertura del body-->
        <div class="fondo"> <!--Esta etiqueta indica el inicio de un div-->
            <br> <!--Esta etiqueta indica un salto de linea-->
            <h2 class="texto">Reposter&iacute;a "ZuliMar"</h2> <!--Esta etiqueta indica un texto tipo titulo-->
            <p class="texto"><img src="./IMG/logon.png" height="200" width="200"></p> <!--Estas etiquetas indican un parrafo y la inserción de una imagen-->
        </div> <!--Esta etiqueta indica el cierre del div-->
        <br>
        <h2 class="texto">Bienvenidos!</h2>
        <br>
        <hr noshade="noshade" width=60%><br> <!--Esta etiqueta indica una linea negra-->
        <br>
        <main>
            <div class="contenedor_todo"> 
                <div class="caja_trasera">
                    <div class="caja_trasera_login">
                        <h3 class="texto">¿Ya tienes una cuenta?</h3>
                        <p class="texto">Inicia sesi&oacute;n para entrar a la p&aacute;gina</p>
                        <button id="btn_iniciar_sesion">Iniciar Sesi&oacute;n</button> <!--Esta etiqueta indica un boton-->
                    </div>
                    <div class="caja_trasera_register">
                        <h3 class="texto">¿Aun no tienes una cuenta?</h3>
                        <p class="texto">Registrate para que puedas iniciar sesi&oacute;n</p>
                        <button id="btn_registrarse">Registrarse</button>
                    </div>
                </div>
                <div class="contenedor_login_register">
                    <form action="./PHP/Login.php" method="POST" class="formulario_login"> <!--Esta etiqueta indica el inicio de un formulario-->
                        <h2 class="texto">Iniciar Sesi&oacute;n</h2>
                        <input type="text" placeholder="Correo Electronico" required name="email"> <!--Esta etiqueta indica la entrada de respuesta de un formulario-->
                        <input type="password" placeholder="Contrase&ntilde;a" required name="pswd">
                        <button>Entrar</button>
                    </form>
                    <form action="Index.php" method="POST" class="formulario_register">
                        <h2 class="texto">Registrarse</h2>
                        <input type="text" placeholder="Nombre de Usuario" required name="nombre_usuario">
                        <input type="text" placeholder="Correo Electronico" required name="email">
                        <input type="password" placeholder="Contrase&ntilde;a" required name="pswd">
                        <button>Registrarse</button>
                    </form>
                </div>
            </div>
        </main>
        <script src="./JS/Registro.js"></script>
<?php
$conexion = mysqli_connect("localhost", "root", "", "reposteria");
if ($_POST)
{
    $nombre_usuario=$_POST['nombre_usuario'];
    $email=$_POST['email'];
    $pswd=$_POST['pswd'];

    $query ="INSERT INTO usuarios(nombre_usuario, email, contra)
    VALUES ('$nombre_usuario', '$email', '$pswd')";

    $verif_cor = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email='$email'");

    if (mysqli_num_rows($verif_cor) > 0)
    {
        echo '
        <script>
            alert ("Este Correo ya esta registrado, intenta con otro diferente");
        </script>';
        exit();
    }

    $verif_usu = mysqli_query($conexion, "SELECT * FROM usuarios WHERE nombre_usuario='$nombre_usuario'");

    if (mysqli_num_rows($verif_usu) > 0)
    {
        echo '
        <script>
            alert ("Este Usuario ya existe, intenta con otro diferente");
        </script>';
        exit();
    }

    $ejecutar = mysqli_query($conexion, $query);

    if ($ejecutar)
    {
        echo '
        <script>
            alert ("Usuario Almacenado Exitosamente");
        </script>';
    }
    else{
        '
        <script>
            alert ("Intentalo de Nuevo, Usuario no Almacenado");
        </script>';
    }

    mysqli_close($conexion);
}
?>
        <br><br><br><br>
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