<?php
require_once "conexion.php";

$mensaje="";

if(isset($_POST["guardar"])){

    $nombre = $_POST["nombre"];
    $apellido = $_POST["apellido"];
    $usuario = $_POST["usuario"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios(nombre,apellido,usuario,password,rol,estado)
            VALUES('$nombre','$apellido','$usuario','$password','USUARIO','ACTIVO')";

    if(mysqli_query($conexion,$sql)){
        $mensaje="Cuenta creada correctamente";
    }else{
        $mensaje="Error al registrar";
    }
}
?>

<h2>📝 Registro</h2>

<form method="POST">
Nombre:<br><input name="nombre" required><br>
Apellido:<br><input name="apellido" required><br>
Usuario:<br><input name="usuario" required><br>
Contraseña:<br><input type="password" name="password" required><br><br>

<button name="guardar">Registrarse</button>
</form>

<p><?= htmlspecialchars($mensaje) ?></p>

<a href="login.php">🔐 Volver al login</a>