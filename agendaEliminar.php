<?php
require_once "conexion.php";

$id=$_GET["id"];
mysqli_query($conexion,"DELETE FROM direcciones WHERE id=$id");

header("Location: agenda.php");