<?php
session_start();
if(!isset($_SESSION["id"])){
    header("Location: login.php");
    exit();
}
?>

<h1>Bienvenido <?= htmlspecialchars($_SESSION["nombre"]) ?></h1>

<a href="agenda.php">📒 Ir a Agenda</a><br>
<a href="registro.php">👤 Registrar Usuario</a><br>
<a href="logout.php">🚪 Cerrar sesión</a>