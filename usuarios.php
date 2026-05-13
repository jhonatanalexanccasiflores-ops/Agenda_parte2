<?php
session_start();
require_once "conexion.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>

<style>
body{font-family:Arial;background:#f4f6f9}
table{width:100%;background:white;border-collapse:collapse}
th,td{padding:10px;border:1px solid #ccc;text-align:center}
th{background:#333;color:white}
.btn{padding:5px 10px;color:white;text-decoration:none;border-radius:5px}
.new{background:green}
.edit{background:orange}
.del{background:red}
</style>

<h2>👤 Lista de Usuarios</h2>

<a class="btn new" href="usuarioNuevo.php">+ Nuevo usuario</a>
<a href="bienvenida.php">Inicio</a>
<a href="logout.php">Salir</a>

<br><br>

<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Usuario</th>
    <th>Rol</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php
$sql = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexion, $sql);

while($row = mysqli_fetch_assoc($resultado)){
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= htmlspecialchars($row['nombre']." ".$row['apellido']) ?></td>
<td><?= htmlspecialchars($row['usuario']) ?></td>
<td><?= htmlspecialchars($row['rol']) ?></td>
<td><?= htmlspecialchars($row['estado']) ?></td>
<td>
    <a class="btn edit" href="usuarioEditar.php?id=<?= $row['id'] ?>">Editar</a>
    <a class="btn del" href="usuarioEliminar.php?id=<?= $row['id'] ?>"
       onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
</td>
</tr>
<?php } ?>
</table>