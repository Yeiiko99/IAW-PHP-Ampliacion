<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
//Cookies
	
	//Crear una cookie que no expira
	setcookie("sesionDemo", 1 ); 
	
	//Crear una cookie que caduca a los 2 minutos
	setcookie("cookieYeico", 2, time() + (60*2) ); 
	
	//COMPROBAR que la Cookie se ha creado en Firefox en Preferencias-Privacidad y Seguridad-Cookies-Ver
	//PONER UN TIEMPO DE 10 SEGUNDOS Y COMPROBAR QUE SE BORRA
	// IMPORTANTE 
	
	var_dump($_COOKIE);
	
	setcookie("tema","oscuro");
	
	 if( isset( $_COOKIE['tema']) && $_COOKIE['tema'] == "oscuro" )
    {
        echo "<p>La cookie sesionDemo ha sido creada. Tema oscuro activado</p>";
		echo "El valor de la Cookie 'tema' es ".$_COOKIE['tema'];
    }
	
	//Ver diferencia unset y setcookie -1, con los var_dump
	unset($_COOKIE['sesionDemo']);
	//setcookie("sesionDemo", "", time() - 1 );
	var_dump($_COOKIE);
	
	
	
?>
</body>
</html>