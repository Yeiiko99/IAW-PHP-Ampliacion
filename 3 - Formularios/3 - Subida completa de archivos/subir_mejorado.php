<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Subir archivo</title>
</head>

<body>
	<?php
// Code by Yeico
//Crear la carpeta uploads en el servidor
     
	//Restricciones
    $rutaActualSubida = "subidas/";
	$pesoMaximo = "81920";
	$extensionSubidaesValidas = array("jpg", "png", "webp");
	
	if(isset($_POST["submit"]) && isset($_FILES['imagen'])){
    	$fallosSubida = 0;
    	$archivoOriginal = $_FILES['imagen']['name'];
    	$pesoArchivo = $_FILES['imagen']['size'];
    	$rutaTemporal = $_FILES['imagen']['tmp_name'];
    	$tipoSubida = $_FILES['imagen']['type'];
    	$infoSubida = pathinfo($archivoOriginal);
		var_dump($infoSubida);
    	$extensionSubida = $infoSubida['extension'];
		
    	// Comprobamos la extensión del archivo
    	if(!in_array($extensionSubida, $extensionSubidaesValidas)){
        	echo "La extensión del archivo no es válida";
			$fallosSubida = 1;
    	}
    	// Comprobamos el tamaño del archivo
    	if($pesoArchivo > $pesoMaximo){
        	echo "La imagen debe de tener un tamaño inferior a 80 kb";
			$fallosSubida = 1;
    	}
    
    	// Movemos el archivo si no hay errores
    	if($fallosSubida == 0){
        	$rutaDestino = $rutaActualSubida.$archivoOriginal;
        	move_uploaded_file($rutaTemporal, $rutaDestino);
        	echo("El archivo se ha subido correctamente");
    }
}
     

	
?>
	
</body>
</html>