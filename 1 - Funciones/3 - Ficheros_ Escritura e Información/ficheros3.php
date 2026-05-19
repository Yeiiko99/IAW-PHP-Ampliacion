<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
//Ficheros
	
	//Abrimos para lectura_escritura y situamos el puntero al final del archivo
	$archivoLectura = fopen("registro.txt", "a+");
	
	//Escritura con fwrite
	 fwrite($archivoLectura, "Nueva línea añadida por Yeico");
	 
	 //Forzar a escribir los datos pendientes
	 fflush($archivoLectura);
	 
	 //Tamaño del archivo en bytes
	  echo filesize("registro.txt");
	  echo "<br>";
	 
	 //Información del archivo
	 $datosArchivo = stat("registro.txt");
	 var_dump($datosArchivo);
	

	
	
?>
</body>
</html>