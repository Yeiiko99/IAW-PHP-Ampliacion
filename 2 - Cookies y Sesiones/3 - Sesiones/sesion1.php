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
	session_id("22");
	echo session_id(); 
	echo "<p> </p>";
	
	//Por defecto PHPSESSID
	echo session_name();
    session_start();
	
	
	
	//Variables de sesión
	$_SESSION['iniciada'] = true;
    $_SESSION['perfil'] = "Yeico";
  
	var_dump($_SESSION);
  
	echo "Perfil: ".$_SESSION['perfil']."<br />";
	// Eliminar las variables de sesión
    unset($_SESSION['perfil']); 

	if( isset($_SESSION['perfil']) == false ){
		echo "Contacto no definido.<br />";
    }
	
   // Destruir la sesión
    session_destroy();

	//La variable no se destruye
	echo   $_SESSION["iniciada"];
	
?>
</body>
</html>