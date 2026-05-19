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
	
	class PerfilBasico
	{
		// Declaración de una propiedad
		public $contacto = 'Yeico';

		// Declaración de un método
		public function mostrarContacto() {
			echo $this->contacto;
		}
	}
	
	$perfilDemo = new PerfilBasico();

	//Mostrar una propiedad del objeto
	echo $perfilDemo->contacto;
	
	//Llamar a la función del objeto
	$perfilDemo->mostrarContacto();
	
	

?>
</body>
</html>