<?php
session_start();
$conexion = mysqli_connect("localhost", "root", "", "reposteria");

$email=$_POST['email'];
$pswd=$_POST['pswd'];

$validar_login = mysqli_query($conexion, "SELECT * FROM usuarios WHERE email='$email' and contra='$pswd'");

if (mysqli_num_rows($validar_login) > 0)
{
    $_SESSION['nombre_usuario'] = $email;
    header("location: Pag_Principal.php");
    exit;
}else{
    echo '
    <script>
        alert("Usuario no existe, por favor verifique los datos introducidos");
        window.location = "../Index.php";
    </script>';
}