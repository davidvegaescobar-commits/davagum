<?php
// conexion.php - Configuración de conexión a la base de datos

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'davagum_db';

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");

function obtenerConexion() {
    global $conexion;
    return $conexion;
}
?>