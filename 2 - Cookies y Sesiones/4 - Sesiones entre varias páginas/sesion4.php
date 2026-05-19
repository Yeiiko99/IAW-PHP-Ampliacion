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
	
	// Continuar la sesión
     session_start();  
	 
     if( isset($_SESSION['iniciada']) == true )
    {
        echo "Identificador de la sesión: [".session_id()."]<br/>";
        echo "Nombre de la sesión: [".session_name()."]<p/>";
		
		// Eliminar las variables de sesión
         session_unset();                                        
         
         session_destroy();    
		 
        // Comprobar la variable de sesión 'contacto':
         if( isset($_SESSION['perfil']) ){
            echo "Ahora el contacto es: ".$_SESSION['perfil']."<br />";
		 }
        else
		{
            echo "La variable de sesión 'contacto' no está definida.<br />";
		}
		
        // Comprobar la variable de sesión 'edad':
         if( isset($_SESSION['puntos']) ){
            echo "Ahora la edad es: ".$_SESSION['puntos']."<br />";
		 }
        else
		{
            echo "La variable de sesión 'edad' no está definida.<br />";
		}
      
	  
        echo "<p>SESIÓN FINALIZADA CORRECTAMENTE</p>";
    }
    else
    {
         echo "<p>No se ha definido la sesión</p>";
    }
    echo "<a href='sesion2.php'>Volver a la página principal</a>";
	
?>
</body>
</html>