<?php
echo "hola";
session_start();
require("./conexion.php");
$nombre = $_POST ['nombre'];
$apellido = $_POST ['apellido'];
$telefono = $_POST ['telefono'];
$correo = $_POST ['correo'];
$contraseña = $_POST ['contraseña'];

// // Inserto esos datos en la tabla
$sql = "INSERT INTO usuarios (nombre, apellido, correo, contraseña, telefono)
         VALUES ('$nombre', '$apellido', '$correo', '$contraseña', '$telefono')";

 if ($conexion->query($sql) === TRUE) {
        header("Location:./Opciones.html"); 
} else {
        header("Location:./Proyecto.html"); 
echo $conexion->connect_error;
}

// Cerrar conexión
$conexion->close();

?>