<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Comprobar</title>
</head>

<body>
<?php
// Code by Yeico
//capturo el valor del campo de formulario
	$contactoContacto = $_GET["contacto"];
	
	//capturo el valor del desplegable
	$contactoAnterior = $_GET["seleccionar"];
	
	//Creo las variables de conexión a MySQL
	$servidorBD = "localhost";
	$perfilBD = "root";
	$claveBD = "";
	
	//Establecer la conexión con MySQL
	$conexionBD = mysqli_connect($servidorBD,$perfilBD,$claveBD) or die("Error de conexión");
	
	//Seleccionamos la Base de Datos
	mysqli_select_db($conexionBD,"agenda");
	
	//creamos la sentencia SQL de consulta
	 $consultaSQL = "UPDATE contactos SET contacto = '$contactoContacto' WHERE contacto = '$contactoAnterior'";
	
	//Ejecutar la sentencia SQL
	mysqli_query($conexionBD,$consultaSQL);
	
?>

</body>
</html>