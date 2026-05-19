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
	
	//Abrimos para lectura_escritura
	$archivoLectura = fopen("notas.txt", "r+");
	if( $archivoLectura == false ) {
      echo "Error al abrir el archivo";
    }
    else
    {
			//Lectura con fread
         $descripcionTareaLeido = fread($archivoLectura, filesize("notas.txt"));  
		 echo "<p>El contenido es: <br/> ".$descripcionTareaLeido."</p>";
        
    }
	
	echo "<p> </p>";
	
	//Abrimos en modo w un archivo que no existe y se crea
	$archivoNuevo = fopen("borrador.txt", "w");
	
	//Abrimos en modo w un archivo que existe y se sobreescribe
	$archivoReinicio = fopen("salida.txt", "w");
	
	//Lectura con file_get_contents
	$descripcionTareaCompleto = file_get_contents("notas.txt");
    echo "<p>Todo el archivo: <br/> ".$descripcionTareaCompleto."</p>";
	
	echo "<p> </p>";
	
	//Lectura con file
	$lineasArchivo = file("notas.txt");
    var_dump($lineasArchivo);
	
	//Lectura con fgets
	rewind($archivoLectura);
	while( feof($archivoLectura) == false )
     {
       echo fgets($archivoLectura). "<br />";
     }

?>
</body>
</html>