<?php

$servidor = "localhost";
$nombre = "root";
$contraseña = "";
$nombre_datos = "invitaciones_digitales";
$conexion = mysqli_connect ($servidor, $nombre, $contraseña, $nombre_datos);
// Verifico si falló la conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
// Juego de caracteres que va a utilizar la conexion
$conexion->set_charset("utf8");

?>