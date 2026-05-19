<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
//Directorios
	
	//Mostrar directorio actual
	echo getcwd();
	
	//Mostrar el contenido de un directorio
	$rutaActual = scandir(getcwd());
	var_dump($rutaActual);
	
	//Cambiar de directorio
	chdir('../');
	echo getcwd();
	
	
	
	

	
	
?>
</body>
</html>