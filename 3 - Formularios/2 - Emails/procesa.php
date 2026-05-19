<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
$to = "yeico@example.com";

$subject = "aviso de prueba";

$message ="Hola confirma haciendo click en el siguiente…...";

$from = "yeico@dominio.test";

$headers = "From: $from";

mail($to,$subject,$message,$headers);

echo "Mensaje preparado para enviar.";
	
	

	
	
?>
</body>
</html>