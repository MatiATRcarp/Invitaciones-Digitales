<?php
session_start();
require("./conexion.php");

$nombre = $_POST['nombre'];
$fecha = $_POST['fecha'];
$lugar = $_POST['lugar'];
$cuenta = $_POST['cuenta'];
$cancion = $_POST['cancion'];
$dress = $_POST['dress'];
$sugerencia = $_POST['sugerencia'];
$restriccion = $_POST['restriccion'];
$guardar = $_POST['guardar'];
$confirmacion = $_POST['confirmacion'];
$agenda = $_POST['agenda'];

// Insertar datos
$sql = "INSERT INTO casamiento (novios, fecha, lugar, cuenta, cancion, dress, sugerencia, restriccion, guardar, confirmacion, agenda)
        VALUES ('$novios', '$fecha', '$lugar', '$cuenta', '$cancion', '$dress', '$sugerencia', '$restriccion', '$guardar', '$confirmacion', '$agenda')";

if ($conexion->query($sql) === TRUE) {
    header("Location:./Finalazacion.html");
    exit();
} else {
    echo "Error al guardar los datos: " . $conexion->error;
}

$conexion->close();
?>