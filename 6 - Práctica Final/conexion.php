<?php
// Code by Yeico
//Creo las variables de conexión a MySQL
	$servidor = "localhost";
	$perfilBD = "root";
	$claveBD = "";
	$baseDatos = "tareas";
	
	//Establecer la conexión con MySQL
	$conexionBD = mysqli_connect($servidor,$perfilBD,$claveBD) or die("Error de conexión");
	
	//Seleccionamos la Base de Datos
	mysqli_select_db($conexionBD,$baseDatos);

?>
