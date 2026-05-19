<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sin título</title>
</head>

<body>
<?php
// Code by Yeico
$contactoContacto = $_GET["contacto"];
	
	//Creo las variables de conexión a MySQL
	$servidor = "localhost";
	$perfilBD = "root";
	$claveBD = "";
	
	//Establecer la conexión con MySQL
	$conexionBD = mysqli_connect($servidor,$perfilBD,$claveBD) or die("Error de conexión");
	
	//Seleccionamos la Base de Datos
	mysqli_select_db($conexionBD,"agenda");
	
	//creamos la sentencia SQL de inserción
	$consultaSQLInsertar = "INSERT contactos (contacto) VALUES ('$contactoContacto')"; 
	
	//Ejecutar la sentencia SQL
	
	mysqli_query($conexionBD,$consultaSQLInsertar);
	
?>

</body>
</html>