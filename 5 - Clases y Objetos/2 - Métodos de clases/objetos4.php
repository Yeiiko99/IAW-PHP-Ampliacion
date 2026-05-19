<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title></title>
</head>

<body>
<?php
// Code by Yeico
//Objetos y clases
	
	 class Perfil
    {
        // Propiedades
         private $contacto    = null;
         private $alias = null;
		 
		 // Métodos:
        function getContacto() {
            return $this->contacto;
        }
        function setContacto( $contacto ) {
            $this->contacto = $contacto;
        }
        function getAlias() {
            return $this->alias;
        }
        function setAlias( $alias ) {
            $this->alias = $alias;
        }
		
    }
	
	$perfilYeico = new Perfil();
	
	$perfilYeico->setContacto("Yeico");
	$perfilYeico->setAlias("YeicoDev");
	
	if(class_exists("Perfil")){
		echo "Clase ". get_class($perfilYeico)." definida";
	}
	
	$metodosPerfil  = get_class_methods("Perfil");
	var_dump($metodosPerfil);
	
	$propiedadesPerfil  = get_class_methods("Perfil");
	var_dump($propiedadesPerfil);
?>
</body>
</html>