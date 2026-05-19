<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Documento sin título</title>
</head>

<body>
	<?php
// Code by Yeico
//Carga simple de archivos
	var_dump($_FILES);
	
	//Preferencias de php.ini
	$rutaActual = ini_get("upload_tmp_dir");
	echo $rutaActual;
	
	$rutaTemporal = $_FILES['imagen']['tmp_name'];
	move_uploaded_file($rutaTemporal, $_FILES['imagen']['name']);
	
?>
	
</body>
</html>