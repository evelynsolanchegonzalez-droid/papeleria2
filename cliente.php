<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'cliente') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['cerrar_sesion'])) {
    session_destroy();
    header("Location: index.html");
    exit();
}

if (isset($_GET['agregar'])) {
    $id_prod = $_GET['agregar'];
    $cant = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;
    $prod = $conexion->query("SELECT stock FROM productos WHERE id='$id_prod'")->fetch_assoc();
    $cant_actual = isset($_SESSION['carrito'][$id_prod]) ? $_SESSION['carrito'][$id_prod] : 0;
    $nueva_cant = $cant_actual + $cant;
    if ($nueva_cant <= $prod['stock']) { $_SESSION['carrito'][$id_prod] = $nueva_cant; } 
    else { $_SESSION['carrito'][$id_prod] = $prod['stock']; $mensaje = "Se agregó el máximo disponible en stock."; }
}

if (isset($_GET['eliminar_carrito'])) { unset($_SESSION['carrito'][$_GET['eliminar_carrito']]); }

if (isset($_POST['editar_carrito'])) {
    foreach ($_POST['cantidades'] as $id => $cantidad) {
        if ($cantidad > 0) { $_SESSION['carrito'][$id] = $cantidad; } else { unset($_SESSION['carrito'][$id]); }
    }
}

if (isset($_POST['pagar'])) {
    $metodo_pago = $_POST['metodo_pago'];
    $fecha = date('Y-m-d H:i:s');
    $total_venta = 0;
    $usuario_id = $_SESSION['id'];
    $ticket_data = "";
    
    foreach ($_SESSION['carrito'] as $id => $cant) {
        $p = $conexion->query("SELECT * FROM productos WHERE id='$id'")->fetch_assoc();
        $total_venta += ($p['precio'] * $cant);
        $ticket_data .= "<tr><td>" . $cant . "x " . $p['nombre'] . "</td><td>$" . ($p['precio'] * $cant) . "</td></tr>";
    }
    
    $conexion->query("INSERT INTO ventas (fecha, total, metodo_pago, usuario_id) VALUES ('$fecha', '$total_venta', '$metodo_pago', '$usuario_id')");
    $id_venta = $conexion->insert_id;

    foreach ($_SESSION['carrito'] as $id => $cant) {
        $p = $conexion->query("SELECT * FROM productos WHERE id='$id'")->fetch_assoc();
        $subtotal = $p['precio'] * $cant;
        $conexion->query("INSERT INTO detalle_ventas (venta_id, producto_id, cantidad, subtotal) VALUES ('$id_venta', '$id', '$cant', '$subtotal')");
        $conexion->query("UPDATE productos SET stock = stock - $cant WHERE id='$id'");
    }
    
    unset($_SESSION['carrito']);
    $mensaje = "¡Pago exitoso con $metodo_pago! Total: $" . $total_venta;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papeleria - Catálogo</title>
    <link rel="stylesheet" href="estilos.css">
    <script>
        function imprimirTicket() {
            var contenido = document.getElementById("ticket").innerHTML;
            var ventana = window.open('', '', 'height=600,width=400');
            ventana.document.write('<html><head><title>Ticket de Compra</title>');
            ventana.document.write('<style>body { font-family: monospace; text-align: center; } table { width: 100%; text-align: left; margin-top: 10px; } td { font-size: 14px; }</style>');
            ventana.document.write('</head><body>' + contenido + '</body></html>');
            ventana.document.close();
            ventana.print();
        }
    </script>
</head>
<body>
    <div class="contenedor">
        <div class="header-panel">
            <div class="logo" style="margin:0;"><img src="logo_papeleria.png" alt="Logo" width="80"></div>
            <h1 style="margin:0;">Catálogo Central</h1>
            <a href="cliente.php?cerrar_sesion=1" class="btn-eliminar" style="text-decoration:none;">Cerrar Sesión</a>
        </div>
        
        <?php if(isset($mensaje)) echo "<p style='color:" . (strpos($mensaje, 'exitoso') !== false ? 'green' : 'red') . "; text-align:center; font-weight:bold; font-size:16px;'>$mensaje</p>"; ?>
        
        <?php if(isset($mensaje) && strpos($mensaje, 'exitoso') !== false): ?>
            <div style="text-align:center; margin-bottom:20px;"><button onclick="imprimirTicket()" class="btn-guardar" style="padding:10px 20px;">Imprimir Ticket</button></div>
            <div id="ticket" style="display:none;">
                <h2>PAPELERIA CENTRAL</h2><p>Ticket de Compra</p><hr>
                <p>Fecha: <?php echo date('d/m/Y H:i'); ?></p><p>Cliente: <?php echo $_SESSION['nombre']; ?></p>
                <p>Método de Pago: <?php echo $metodo_pago; ?></p><hr>
                <table><?php echo $ticket_data; ?></table><hr>
                <h3>Total: $<?php echo $total_venta; ?></h3><hr><p>¡Gracias por su compra!</p>
            </div>
        <?php endif; ?>

        <div class="caja-login" style="border-top-color: #8b5cf6;">
            <h2 style="color: #8b5cf6;">Productos Disponibles</h2>
            <div class="catalogo-grid">
                <?php
                $res = $conexion->query("SELECT * FROM productos");
                while($p = $res->fetch_assoc()) {
                    echo "<div class='producto-card'>";
                    echo "<img src='img/" . $p['imagen'] . "' onerror=\"this.src='logo_papeleria.png'\">";
                    echo "<h4>" . $p['nombre'] . "</h4><p>$" . $p['precio'] . "</p>";
                    $color_stock = ($p['stock'] <= 5) ? "#ef4444" : "#8b5cf6";
                    echo "<p style='font-size:14px; color:#4a5568; margin-bottom:10px;'>Stock: <span style='color:" . $color_stock . "; font-weight:bold;'>" . $p['stock'] . "</span></p>";
                    if ($p['stock'] > 0) {
                        echo "<form method='POST' action='cliente.php?agregar=" . $p['id'] . "' style='margin:0;'>";
                        echo "Cant: <input type='number' name='cantidad' value='1' min='1' max='" . $p['stock'] . "' style='width:60px; padding:5px; margin-bottom:5px; text-align:center;'>";
                        echo "<button type='submit' class='btn-lila' style='width:100%;'>Agregar</button></form>";
                    } else { echo "<p style='color:#ef4444; font-weight:bold;'>Agotado</p>"; }
                    echo "</div>";
                }
                ?>
            </div>
        </div>

        <?php if (!empty($_SESSION['carrito'])): ?>
        <div class="caja-login" style="border-top-color: #8b5cf6;">
            <h2 style="color: #8b5cf6;">Tu Carrito de Compras</h2>
            <form method="POST" action="">
                <table>
                    <tr><th>Producto</th><th>Cantidad</th><th>Subtotal</th><th>Acción</th></tr>
                    <?php
                    $total = 0;
                    foreach($_SESSION['carrito'] as $id => $cant) {
                        $p = $conexion->query("SELECT * FROM productos WHERE id='$id'")->fetch_assoc();
                        $sub = $p['precio'] * $cant; $total += $sub;
                        echo "<tr><td>" . $p['nombre'] . "</td>";
                        echo "<td><input type='number' name='cantidades[" . $id . "]' value='" . $cant . "' min='1' max='" . $p['stock'] . "' style='width:70px;'></td>";
                        echo "<td>$" . $sub . "</td><td><a href='cliente.php?eliminar_carrito=" . $id . "' style='color:#ef4444; font-weight:bold;'>Eliminar</a></td></tr>";
                    }
                    ?>
                </table>
                <h3 style="text-align:right;">Total a Pagar: <span style="color:#8b5cf6;">$<?php echo $total; ?></span></h3>
                <div style="display:flex; justify-content:space-between; margin-top:20px;">
                    <button type="submit" name="editar_carrito" class="btn-ventas">Actualizar Carrito</button>
                    <div style="width:40%;">
                        <select name="metodo_pago" required style="margin-bottom:10px;">
                            <option value="Efectivo">Efectivo</option>
                            <option value="Tarjeta">Tarjeta</option>
                            <option value="Transferencia">Transferencia</option>
                        </select>
                        <button type="submit" name="pagar" class="btn-guardar" style="width:100%;">Pagar</button>
                    </div>
                </div>
            </form>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>