<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['id']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.html");
    exit();
}

$tipo = isset($_GET["tipo"]) ? $_GET["tipo"] : "productos";
$vista = isset($_GET["vista"]) ? $_GET["vista"] : "dia";

$etiquetas = []; $valores = [];

if ($tipo == "productos") {
    $sql = "SELECT nombre, stock FROM productos";
    $resultado = mysqli_query($conexion, $sql);
    while($fila = mysqli_fetch_assoc($resultado)) { $etiquetas[] = $fila['nombre']; $valores[] = $fila['stock']; }
    $titulo = "Existencia de Productos"; $label = "Stock"; $color = "rgba(37, 99, 235, 0.6)"; $tipo_grafica = "bar";
} else {
    if ($vista == "dia") {
        $sql = "SELECT DATE(fecha) as etiqueta, SUM(total) as total FROM ventas GROUP BY DATE(fecha) ORDER BY DATE(fecha) ASC"; $titulo = "Ventas por Día";
    } elseif ($vista == "mes") {
        $sql = "SELECT DATE_FORMAT(fecha, '%Y-%m') as etiqueta, SUM(total) as total FROM ventas GROUP BY DATE_FORMAT(fecha, '%Y-%m') ORDER BY etiqueta ASC"; $titulo = "Ventas por Mes";
    } else {
        $sql = "SELECT YEAR(fecha) as etiqueta, SUM(total) as total FROM ventas GROUP BY YEAR(fecha) ORDER BY etiqueta ASC"; $titulo = "Ventas por Año";
    }
    $resultado = mysqli_query($conexion, $sql);
    while($fila = mysqli_fetch_assoc($resultado)) { $etiquetas[] = $fila['etiqueta']; $valores[] = $fila['total']; }
    $label = "Ingresos ($)"; $color = "rgba(139, 92, 246, 0.6)"; $tipo_grafica = "line";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Gráficas</title><link rel="stylesheet" href="estilos.css"><script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="contenedor">
        <div class="caja-login" style="border-top-color: <?php echo $tipo == 'productos' ? '#2563eb' : '#8b5cf6'; ?>;">
            <h1 style="color: <?php echo $tipo == 'productos' ? '#2563eb' : '#8b5cf6'; ?>;"><?php echo $titulo; ?></h1>
            
            <?php if ($tipo == 'ventas'): ?>
            <div style="text-align: center; margin-bottom: 20px;">
                <a href="graficas.php?tipo=ventas&vista=dia" class="btn-<?php echo $vista == 'dia' ? 'lila' : 'ventas'; ?>" style="padding: 8px 15px; text-decoration: none; border-radius: 5px; margin: 0 5px;">Por Día</a>
                <a href="graficas.php?tipo=ventas&vista=mes" class="btn-<?php echo $vista == 'mes' ? 'lila' : 'ventas'; ?>" style="padding: 8px 15px; text-decoration: none; border-radius: 5px; margin: 0 5px;">Por Mes</a>
                <a href="graficas.php?tipo=ventas&vista=anio" class="btn-<?php echo $vista == 'anio' ? 'lila' : 'ventas'; ?>" style="padding: 8px 15px; text-decoration: none; border-radius: 5px; margin: 0 5px;">Por Año</a>
            </div>
            <?php endif; ?>

            <div style="position: relative; height: 400px; width: 100%;"><canvas id="grafica"></canvas></div>
            <a href="admin.php" class="btn-lila" style="display:block; text-align:center; text-decoration:none; margin-top:20px; padding:10px;">Regresar al Panel</a>
        </div>
    </div>
    <script>
        new Chart(document.getElementById('grafica'), {
            type: '<?php echo $tipo_grafica; ?>',
            data: { labels: <?php echo json_encode($etiquetas); ?>, datasets: [{ label: '<?php echo $label; ?>', data: <?php echo json_encode($valores); ?>, backgroundColor: '<?php echo $color; ?>', borderColor: '<?php echo $tipo == "productos" ? "rgba(37, 99, 235, 1)" : "rgba(139, 92, 246, 1)"; ?>', borderWidth: 2, tension: 0.3, fill: <?php echo $tipo == "productos" ? "false" : "true"; ?> }] },
            options: { maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
        });
    </script>
</body>
</html>