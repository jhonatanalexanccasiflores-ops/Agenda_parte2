<?php
require_once "conexion.php";

$id=$_GET["id"];
$r=mysqli_fetch_assoc(mysqli_query($conexion,"SELECT * FROM direcciones WHERE id=$id"));

if(isset($_POST["actualizar"])){

$sql="UPDATE direcciones SET 
nombre='$_POST[nombre]',
apellido='$_POST[apellido]',
telefono='$_POST[telefono]',
correo='$_POST[correo]',
direccion='$_POST[direccion]'
WHERE id=$id";

mysqli_query($conexion,$sql);
header("Location: agenda.php");
}
?>

<h2>Editar</h2>

<form method="POST">
<input name="nombre" value="<?= $r["nombre"] ?>"><br>
<input name="apellido" value="<?= $r["apellido"] ?>"><br>
<input name="telefono" value="<?= $r["telefono"] ?>"><br>
<input name="correo" value="<?= $r["correo"] ?>"><br>
<input name="direccion" value="<?= $r["direccion"] ?>"><br>
<button name="actualizar">Actualizar</button>
</form>