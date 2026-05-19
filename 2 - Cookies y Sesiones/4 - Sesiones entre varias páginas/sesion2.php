<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
//Sesiones
	
	 // Iniciar la sesión
     session_start();
	 
    // Variables de sesión:
     $_SESSION['iniciada'] = true;
     $_SESSION['perfil'] = "Yeico";
     $_SESSION['puntos'] = 99;
	 
    // Mostrar información de la sesión:
    echo "Identificador de la sesión: [".session_id()."]<br/>";
    echo "Nombre de la sesión: [".session_name()."]<p/>";
	
    // Mostrar valores de las variables de sesión creadas:
    echo "Perfil: ".$_SESSION['perfil']."<br />";
    echo "Puntos: ".$_SESSION['puntos']."<p />";
	
    echo "<a href='sesion3.php'>Comprobar los valores en otra página</a><br/>";
    echo "<a href='sesion4.php'>Finalizar la sesión</a>";  
	
?>
</body>
</html>