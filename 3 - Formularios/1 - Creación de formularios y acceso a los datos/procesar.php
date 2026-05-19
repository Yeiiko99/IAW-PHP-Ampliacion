<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
if(isset($_POST['perfil'])) {
		if(!empty($_POST['perfil'])){
			$perfilBD = $_POST['perfil'];
			echo "Perfil recibido: " . $perfilBD;
			echo "<p> </p>";
		}
    }
	 if(isset($_POST['clave']) && !empty($_POST['clave'])) {
		$claveBD = $_POST['clave'];
		echo "Clave del perfil: " . $claveBD;
		echo "<p> </p>";
    }
		
     

	
?>
</body>
</html>