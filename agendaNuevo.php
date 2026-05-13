<?php
require_once "conexion.php";

if(isset($_POST["guardar"])){

$sql="INSERT INTO direcciones(nombre,apellido,telefono,correo,direccion)
VALUES('$_POST[nombre]','$_POST[apellido]','$_POST[telefono]','$_POST[correo]','$_POST[direccion]')";

mysqli_query($conexion,$sql);
header("Location: agenda.php");
}
?>

<h2>Nuevo Contacto</h2>

<form method="POST">
<input name="nombre" placeholder="Nombre"><br>
<input name="apellido" placeholder="Apellido"><br>
<input name="telefono" placeholder="Teléfono"><br>
<input name="correo" placeholder="Correo"><br>
<input name="direccion" placeholder="Dirección"><br><br>
<button name="guardar">Guardar</button>
</form>