<?php
session_start();
include 'conexion.php';

if (isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $res = $conexion->query("SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'");
    
    if ($res->num_rows > 0) {
        $fila = $res->fetch_assoc();
        $_SESSION['id'] = $fila['id'];
        $_SESSION['nombre'] = $fila['nombre'];
        $_SESSION['rol'] = $fila['rol'];
        
        if ($fila['rol'] == 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: cliente.php");
        }
        exit();
    } else {
        $error_login = "Usuario o contraseña incorrectos.";
    }
}

if (isset($_POST['registrar'])) {
    $rn = $_POST['reg_nombre']; 
    $ru = $_POST['reg_usuario']; 
    $rp = $_POST['reg_pass'];
    $conexion->query("INSERT INTO usuarios (nombre, usuario, password, rol) VALUES ('$rn', '$ru', '$rp', 'cliente')");
    $exito_registro = "Registro exitoso. Ahora puedes iniciar sesión.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papeleria Central - Login Cliente</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="logo" style="margin-top: 20px;">
            <img src="logo_papeleria.png" alt="Logo" width="120" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22120%22 height=%22120%22%3E%3Crect width=%22120%22 height=%22120%22 fill=%22%232563eb%22/%3E%3Ctext x=%2260%22 y=%2260%22 text-anchor=%22middle%22 fill=%22white%22 font-size=%2220%22%3EPC%3C/text%3E%3C/svg%3E'">
        </div>
        <h1>PAPELERIA CENTRAL</h1>
        
        <div class="caja-login" style="max-width: 400px; margin: 0 auto;">
            <a href="index.html" style="color:#475569; text-decoration:none; font-size:14px;">← Volver al inicio</a>
            
            <?php if(isset($error_login)) echo "<p style='color:red; text-align:center; margin-bottom:10px; font-weight:bold;'>$error_login</p>"; ?>
            <?php if(isset($exito_registro)) echo "<p style='color:green; text-align:center; margin-bottom:10px; font-weight:bold;'>$exito_registro</p>"; ?>

            <?php if (!isset($_GET['registro'])): ?>
                <h2 style="margin-top:15px;">Iniciar Sesión</h2>
                <form method="POST" action="">
                    <label>Usuario:</label>
                    <input type="text" name="usuario" required>
                    <label>Contraseña:</label>
                    <input type="password" name="password" required>
                    <button type="submit" name="login" class="btn-lila" style="width:100%; margin-top:15px;">Entrar</button>
                </form>
                <p style="text-align:center; margin-top:20px; font-size:14px;">
                    ¿No tienes cuenta? <a href="login.php?registro=1" style="color:#8b5cf6; font-weight:bold; text-decoration:none;">Regístrate aquí</a>
                </p>
            <?php else: ?>
                <h2 style="margin-top:15px;">Crear Cuenta</h2>
                <form method="POST" action="">
                    <label>Nombre Completo:</label>
                    <input type="text" name="reg_nombre" required>
                    <label>Usuario:</label>
                    <input type="text" name="reg_usuario" required>
                    <label>Contraseña:</label>
                    <input type="password" name="reg_pass" required>
                    <button type="submit" name="registrar" class="btn-guardar" style="width:100%; margin-top:15px;">Registrarme</button>
                </form>
                <p style="text-align:center; margin-top:20px; font-size:14px;">
                    ¿Ya tienes cuenta? <a href="login.php" style="color:#8b5cf6; font-weight:bold; text-decoration:none;">Inicia sesión aquí</a>
                </p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>