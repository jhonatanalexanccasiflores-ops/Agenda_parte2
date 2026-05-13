<?php
session_start();
require_once "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $password = $_POST["password"];

    $sql = "SELECT * FROM usuarios WHERE usuario = ? AND estado='ACTIVO'";
    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "s", $usuario);
    mysqli_stmt_execute($stmt);

    $res = mysqli_stmt_get_result($stmt);
    $fila = mysqli_fetch_assoc($res);

    if ($fila && password_verify($password, $fila["password"])) {

        $_SESSION["id"] = $fila["id"];
        $_SESSION["nombre"] = $fila["nombre"];
        $_SESSION["usuario"] = $fila["usuario"];

        header("Location: bienvenida.php");
        exit();

    } else {
        $mensaje = "❌ Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<!-- Fuente moderna -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
}

.container{
    width:100%;
    max-width:400px;
    padding:20px;
}

.card{
    background:white;
    border-radius:20px;
    padding:40px 30px;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
    animation: aparecer 0.5s ease;
}

@keyframes aparecer{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.logo{
    text-align:center;
    font-size:60px;
    margin-bottom:10px;
}

h2{
    text-align:center;
    margin-bottom:30px;
    color:#333;
    font-weight:600;
}

.input-group{
    margin-bottom:20px;
}

.input-group label{
    display:block;
    margin-bottom:8px;
    color:#555;
    font-size:14px;
}

.input-group input{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#f1f5f9;
    font-size:15px;
    transition:0.3s;
}

.input-group input:focus{
    outline:none;
    background:#e2e8f0;
    box-shadow:0 0 0 3px rgba(79,172,254,0.3);
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background: linear-gradient(135deg, #4facfe, #00c6fb);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(0,0,0,0.15);
}

.mensaje{
    margin-top:15px;
    text-align:center;
    color:red;
    font-size:14px;
}

.footer{
    text-align:center;
    margin-top:25px;
    font-size:14px;
    color:#666;
}

.footer a{
    color:#00aaff;
    text-decoration:none;
    font-weight:500;
}

.footer a:hover{
    text-decoration:underline;
}

</style>
</head>

<body>

<div class="container">

    <div class="card">

        <div class="logo">🔐</div>

        <h2>Iniciar Sesión</h2>

        <form method="post">

            <div class="input-group">
                <label>Usuario</label>
                <input type="text" name="usuario" placeholder="Ingrese su usuario" required>
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Ingrese su contraseña" required>
            </div>

            <button type="submit">Ingresar</button>

        </form>

        <?php if($mensaje != ""){ ?>
            <div class="mensaje">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php } ?>

        <div class="footer">
            ¿No tienes cuenta?<br>
            <a href="registro.php">📝 Registrarse</a>
        </div>

    </div>

</div>

</body>
</html>