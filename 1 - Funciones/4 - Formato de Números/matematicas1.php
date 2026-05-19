<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
$cantidadItems = 18;
	$mediaProyecto = 8.75;

	//Funciones Matemáticas 

	if(is_int($cantidadItems)){
			echo "La cantidad es un entero";
	}
	echo "<p> </p>";
	
	
	if(is_int($mediaProyecto)){
			echo "La media es un entero";
	}
	elseif(is_float($mediaProyecto)){
			echo "La media es un decimal";
	}
	echo "<p> </p>";
	
	//Por defecto notación inglesa
	echo number_format("2456789")."<br/>";
	
	//Dos decimales
	echo number_format("2456789",2)."<br/>";
	
	//Definir la , para decimales y el . para los millares
	echo number_format("2456789",2,",",".");
	
	
?>
</body>
</html>