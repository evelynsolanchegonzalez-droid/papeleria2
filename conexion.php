<?php
$conexion = new mysqli("localhost", "root", "", "papeleria_central");
if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}
?>