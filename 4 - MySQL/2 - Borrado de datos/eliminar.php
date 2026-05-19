<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Comprobar</title>
</head>

<body>
<?php
// Code by Yeico
$contactoEncontrado = FALSE;
	
	//capturo el valor del campo de formulario
	$contactoContacto = $_GET["contacto"];
	
	//Creo las variables de conexión a MySQL
	$servidorBD = "localhost";
	$perfilBD = "root";
	$claveBD = "";
	
	//Establecer la conexión con MySQL
	$conexionBD = mysqli_connect($servidorBD,$perfilBD,$claveBD) or die("Error de conexión");
	
	//Seleccionamos la Base de Datos
	mysqli_select_db($conexionBD,"agenda");
	
	//creamos la sentencia SQL de consulta
	 $consultaListado = "SELECT contacto FROM contactos";
	
	//Ejecutar la sentencia SQL
	$tareasBD=mysqli_query($conexionBD,$consultaListado);
	
	while($tareaBD=mysqli_fetch_row($tareasBD)){
		echo "Perfil: ".$tareaBD[0];
		echo "<p> </p>";
		if($tareaBD[0] == $contactoContacto){
			$contactoEncontrado = TRUE;
		}
	}
	if($contactoEncontrado){
			$consultaSQL = "DELETE FROM contactos WHERE contacto = '$contactoContacto'";
			mysqli_query($conexionBD, $consultaSQL);
			echo $contactoContacto . " ha sido borrado de la base de datos";
	}
	else{
			echo $contactoContacto . " no se encuentra en la base de datos";
	}
	
?>

</body>
</html>