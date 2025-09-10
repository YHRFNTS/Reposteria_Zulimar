<?php
session_start();
if (!isset($_SESSION['nombre_usuario']))
{
    echo '
    <script>
        alert("Por favor debes de iniciar sesion");
        window.location = "../Index.php";
    </script>';
    session_destroy();
    die();
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta name="refresh" content="30">
        <meta name="viewpart" content="width=device-width, initial scale=1.0">
        <link rel="stylesheet" href="../CSS/Repos.css">
        <link rel="icon" href="../logo.ico">
        <title>Reposter&iacute;a "ZuliMar"</title>
        <script type="text/javascript" src="../JS/Saludo.js"></script>
    </head>
    <body>
    <noscript><p class="texto">La p&aacute;gina que est&aacute;s viendo requiere para su funcionamiento el uso de Javascript. Si lo has deshabilitado intencionalmente, por favor, vuelve a activarlo</p></noscript>
        <br>
        <div class="fondo">
            <br>
            <h2 class="texto">Reposter&iacute;a "ZuliMar"</h2>
            <p class="texto"><b>
            <?php
            if(isset($_SESSION['contador'])){
                $_SESSION['contador']=
                $_SESSION['contador']+1;
                $mensaje='Numero de Visitas: '.
                $_SESSION['contador'];
            }else{
                $_SESSION['contador']=1;
                $mensaje='Bienvenido a Nuestra Pagina Web';
            }
            ?>
            <?php
            echo $mensaje;
            ?> 
            </p></b>
            <p class="texto"><img src="../IMG/logon.png" height="200" width="200"></p>
        </div>
        <br>
        <h2 class="texto">Bienvenidos!</h2>
        <br>
        <hr noshade="noshade" width=60%><br>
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
        <br>
        <h2 class="texto">Esta es la p&aacute;gina oficial de la Reposter&iacute;a "ZuliMar"</h2>
        <br>
        <br>
        <h2 class="texto">En esta p&aacute;gina usted puede consultar:</h2>
        <hr noshade="noshade" width=40%><br>
        <ul style="list-style-type: none;">
            <h3><b><li class="texto">Informaci&oacute;n sobre nosotros</li></b></h3>
            <br>
            <h3><b><li class="texto">Lista de Postres que realizamos</li></b></h3>
            <br>
            <h3><b><li class="texto">Precios de nuestros postres</li></b></h3>
            <br>
            <h3><b><li class="texto">Como contactarnos</li></b></h3>
            <br>
        </ul>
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