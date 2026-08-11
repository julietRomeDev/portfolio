<?php 
//host local
$hostname = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio_db";

//Mensajes de error
$mensajeError = "Error en la base de datos o de conexión: ";
$conn = new mysqli($hostname, $username, $password, $dbname);

if($conn->connect_error) {
	die("Se ha rechazado la conexion" . $mensajeError . $conn->connect_error);
} 

?>