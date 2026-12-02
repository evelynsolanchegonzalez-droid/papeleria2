<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.html");
    exit();
}

if (isset($_GET['cerrar_sesion'])) {
    session_destroy();
    header("Location: index.html");
    exit();
}

if (isset($_POST["guardar"])) {
    $nombre = $_POST["nombre"]; $categoria_id = $_POST["categoria_id"];
    $precio = $_POST["precio"]; $stock = $_POST["stock"]; $imagen = $_POST["imagen"];
    $conexion->query("INSERT INTO productos (nombre, categoria_id, precio, stock, imagen) VALUES ('$nombre','$categoria_id','$precio','$stock','$imagen')");
}
if (isset($_GET["eliminar"])) { $id = $_GET["eliminar"]; $conexion->query("DELETE FROM productos WHERE id='$id'"); }
if (isset($_POST["modificar"])) {
    $id = $_POST["id"]; $nombre = $_POST["nombre"]; $categoria_id = $_POST["categoria_id"];
    $precio = $_POST["precio"]; $stock = $_POST["stock"]; $imagen = $_POST["imagen"];
    $conexion->query("UPDATE productos SET nombre='$nombre', categoria_id='$categoria_id', precio='$precio', stock='$stock', imagen='$imagen' WHERE id='$id'");
}
if (isset($_POST["agregar_stock"])) { $id = $_POST["id_stock"]; $cantidad = $_POST["cantidad_stock"]; $conexion->query("UPDATE productos SET stock = stock + $cantidad WHERE id='$id'"); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papeleria Central - Administrador</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="contenedor">
        <div class="header-panel">
            <div class="logo" style="margin:0;"><img src="logo_papeleria.png" alt="Logo" width="80"></div>
            <h1 style="margin:0;">Panel de Administrador</h1>
            <a href="admin.php?cerrar_sesion=1" class="btn-eliminar" style="text-decoration:none;">Cerrar sesión</a>
        </div>
        
        <p style="text-align:center; font-weight:bold; color:#475569;">Bienvenido, <?php echo $_SESSION['nombre']; ?></p>

        <div style="display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; margin-bottom: 20px;">
            <div class="caja-login" style="flex: 1; min-width: 300px; margin: 0;">
                <h2>Registrar Producto</h2>
                <form method="post">
                    <label>Nombre:</label><input type="text" name="nombre" required>
                    <label>ID Categoría:</label><input type="number" name="categoria_id" required>
                    <label>Precio:</label><input type="number" step="0.01" name="precio" required>
                    <label>Stock:</label><input type="number" name="stock" required>
                    <label>Imagen (archivo.jpg):</label><input type="text" name="imagen" required>
                    <button type="submit" name="guardar" class="btn-guardar" style="width:100%; margin-top:10px;">Guardar</button>
                </form>
            </div>

            <div class="caja-login" style="flex: 1; min-width: 300px; margin: 0;">
                <h2>Modificar Producto</h2>
                <form method="post">
                    <label>ID del Producto:</label><input type="number" name="id" required>
                    <label>Nombre:</label><input type="text" name="nombre" required>
                    <label>ID Categoría:</label><input type="number" name="categoria_id" required>
                    <label>Precio:</label><input type="number" step="0.01" name="precio" required>
                    <label>Stock:</label><input type="number" name="stock" required>
                    <label>Imagen:</label><input type="text" name="imagen" required>
                    <button type="submit" name="modificar" class="btn-ventas" style="width:100%; margin-top:10px;">Modificar</button>
                </form>
            </div>

            <div class="caja-login" style="flex: 1; min-width: 300px; margin: 0;">
                <h2>Stock y Bajas</h2>
                <form method="post">
                    <label>ID del Producto:</label><input type="number" name="id_stock" required>
                    <label>Cantidad a sumar:</label><input type="number" name="cantidad_stock" required>
                    <button type="submit" name="agregar_stock" class="btn-ventas" style="width:100%; margin-top:10px;">Añadir Stock</button>
                </form>
                <hr>
                <form method="get">
                    <label>ID a eliminar:</label><input type="number" name="eliminar" required>
                    <button type="submit" class="btn-eliminar" style="width:100%; margin-top:10px;">Eliminar Producto</button>
                </form>
            </div>
        </div>

        <div class="caja-login">
            <h2>Lista de Productos</h2>
            <table>
                <tr><th>Imagen</th><th>ID</th><th>Nombre</th><th>Cat ID</th><th>Precio</th><th>Stock</th></tr>
                <?php
                $resultado = $conexion->query("SELECT * FROM productos");
                while ($fila = $resultado->fetch_assoc()) {
                    echo "<tr><td><img src='img/" . $fila["imagen"] . "' width='40' onerror=\"this.src='logo_papeleria.png'\"></td>";
                    echo "<td>" . $fila["id"] . "</td><td>" . $fila["nombre"] . "</td><td>" . $fila["categoria_id"] . "</td>";
                    echo "<td>$" . $fila["precio"] . "</td>";
                    echo "<td style='font-weight:bold; color:" . ($fila["stock"] <= 5 ? "#ef4444" : "#333") . ";'>" . $fila["stock"] . "</td></tr>";
                }
                ?>
            </table>
        </div>

        <div class="caja-login">
            <h2>Reporte de Ventas</h2>
            <a href="reporte_pdf.php" class="btn-lila" style="display:block; text-align:center; padding:10px; margin-bottom:15px; text-decoration:none;">Descargar Reporte (PDF)</a>
            <table>
                <tr><th>ID Venta</th><th>Fecha</th><th>Cliente</th><th>Método Pago</th><th>Total</th></tr>
                <?php
                $res_ventas = $conexion->query("SELECT v.*, u.nombre AS cliente FROM ventas v LEFT JOIN usuarios u ON v.usuario_id = u.id ORDER BY v.id DESC");
                while ($v = $res_ventas->fetch_assoc()) {
                    echo "<tr><td>" . $v['id'] . "</td><td>" . $v['fecha'] . "</td><td>" . (isset($v['cliente']) ? $v['cliente'] : "General") . "</td><td>" . $v['metodo_pago'] . "</td><td>$" . $v['total'] . "</td></tr>";
                }
                ?>
            </table>
        </div>

        <div style="display: flex; gap: 20px; margin-top: 20px;">
            <div class="caja-login" style="flex: 1; text-align:center;">
                <h2>Gráfica Productos</h2><a href="graficas.php?tipo=productos" class="btn-ventas" style="display:block; padding:10px; text-decoration:none; color:#fff;">Ver</a>
            </div>
            <div class="caja-login" style="flex: 1; text-align:center;">
                <h2>Gráfica Ventas</h2><a href="graficas.php?tipo=ventas" class="btn-guardar" style="display:block; padding:10px; text-decoration:none; color:#fff;">Ver</a>
            </div>
        </div>
    </div>
</body>
</html>