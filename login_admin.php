<?php
session_start();
include 'conexion.php';

if (isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $res = $conexion->query("SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password' AND rol='admin'");
    
    if ($res->num_rows > 0) {
        $fila = $res->fetch_assoc();
        $_SESSION['id'] = $fila['id'];
        $_SESSION['nombre'] = $fila['nombre'];
        $_SESSION['rol'] = $fila['rol'];
        header("Location: admin.php");
        exit();
    } else {
        $error_login = "Acceso denegado. Usuario o contraseña de administrador incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papeleria Central - Login Admin</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="logo" style="margin-top: 20px;">
            <img src="logo_papeleria.png" alt="Logo" width="120" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Crect width=%22120%22 height=%22120%22 fill=%22%232563eb%22/%3E%3Ctext x=%2260%22 y=%2260%22 text-anchor=%22middle%22 fill=%22white%22 font-size=%2220%22%3EPC%3C/text%3E%3C/svg%3E'">
        </div>
        <h1>PAPELERIA CENTRAL</h1>
        
        <div class="caja-login" style="max-width: 400px; margin: 0 auto; border-top-color: #2563eb;">
            <a href="index.html" style="color:#475569; text-decoration:none; font-size:14px;">← Volver al inicio</a>
            
            <?php if(isset($error_login)) echo "<p style='color:red; text-align:center; margin-bottom:10px; font-weight:bold;'>$error_login</p>"; ?>

            <h2 style="margin-top:15px; color: #2563eb;">Acceso Administrador</h2>
            <form method="POST" action="">
                <label>Usuario Admin:</label>
                <input type="text" name="usuario" required>
                <label>Contraseña:</label>
                <input type="password" name="password" required>
                <button type="submit" name="login" class="btn-ventas" style="width:100%; margin-top:15px;">Entrar al Panel</button>
            </form>
        </div>
    </div>
</body>
</html>