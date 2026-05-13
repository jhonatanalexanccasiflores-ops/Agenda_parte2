<?php
session_start();
require_once "conexion.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
}
?>

<style>
body{font-family:Arial;background:#f4f6f9}
table{width:100%;background:white;border-collapse:collapse}
th,td{padding:10px;border:1px solid #ccc}
th{background:#333;color:white}
.btn{padding:5px 10px;color:white;text-decoration:none}
.edit{background:orange}
.del{background:red}
.new{background:green}
</style>

<h1>📒 Agenda</h1>

<a class="btn new" href="agendaNuevo.php">Nuevo</a>
<a href="logout.php">Salir</a>

<table>
<tr>
<th>ID</th><th>Nombre</th><th>Apellido</th>
<th>Teléfono</th><th>Correo</th><th>Dirección</th><th>Acciones</th>
</tr>

<?php
$res = mysqli_query($conexion,"SELECT * FROM direcciones");

while($r=mysqli_fetch_assoc($res)){
?>
<tr>
<td><?= $r["id"] ?></td>
<td><?= htmlspecialchars($r["nombre"]) ?></td>
<td><?= htmlspecialchars($r["apellido"]) ?></td>
<td><?= htmlspecialchars($r["telefono"]) ?></td>
<td><?= htmlspecialchars($r["correo"]) ?></td>
<td><?= htmlspecialchars($r["direccion"]) ?></td>
<td>
<a class="btn edit" href="agendaEditar.php?id=<?= $r["id"] ?>">Editar</a>
<a class="btn del" href="agendaEliminar.php?id=<?= $r["id"] ?>"
onclick="return confirm('¿Eliminar?')">Eliminar</a>
</td>
</tr>
<?php } ?>
</table>