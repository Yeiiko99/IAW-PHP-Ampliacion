<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
//MySQL
	
	$servidor = 'localhost:3306';
    $perfilBD = 'root';
    $claveBD = '';
    $conexionBD = mysqli_connect($servidor, $perfilBD, $claveBD);
	
	
    if(!$conexionBD ){
         echo 'Conexión fallida<br>';
     }
	else{
		
		//Crear BD
		//Crear también desde phpmyadmin
		$consultaSQL = "CREATE DATABASE IF NOT EXISTS agenda";
		if (mysqli_query($conexionBD, $consultaSQL)) {
            echo "Base de datos agenda creada correctamente";
		} else {
            echo "Error: " . mysqli_error($conexionBD);
		}
		
		//Seleccionar base de datos agenda
		mysqli_select_db($conexionBD,"agenda");
		
		//Crear tabla
		$consultaSQLTabla = "CREATE TABLE contactos(contacto VARCHAR(20))";  
         
         if(mysqli_query($conexionBD, $consultaSQLTabla)){  
         echo "Tabla creada correctamente";  
         } else {  
            echo "La tabla no se ha creado correctamente";  
         }  
	}
	

?>
</body>
</html>