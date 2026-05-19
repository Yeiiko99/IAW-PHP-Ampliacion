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
		
		function calcularLetras ( $contacto ){
				return strlen($this->contacto);
		}
		
    }
	
	$perfilYeico = new Perfil();
	
	$perfilYeico->setContacto("Yeico");
	$perfilYeico->setAlias("YeicoDev");
	
	$contactoPerfil = $perfilYeico->getContacto();
	echo $contactoPerfil . " ";
	
	$aliasPerfil = $perfilYeico->getAlias();
	echo $aliasPerfil . "<br/>";

	$letras = $perfilYeico->calcularLetras($contactoPerfil);
	echo $letras;
?>
</body>
</html>