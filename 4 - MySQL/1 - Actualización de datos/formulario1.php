<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Actualización de valores</title>
</head>

<body>
<form id="formularioContactos" name="formularioContactos" method="get" action="actualizar.php">
  <p>
    <label for="contacto">Perfil:</label>
    <input type="text" name="contacto" id="contacto">
  </p>
  
  <?php
// Code by Yeico
//Creo las variables de conexión a MySQL
	$servidorBD = "localhost";
	$perfilBD = "root";
	$claveBD = "";
	
	//Establecer la conexión con MySQL
	$conexionBD = mysqli_connect($servidorBD,$perfilBD,$claveBD) or die("Error de conexión");
	
	//Seleccionamos la Base de Datos
	mysqli_select_db($conexionBD,"agenda");
	
	//creamos la sentencia SQL de consulta
	 $consultaListado = "SELECT contacto FROM contactos";
	
	//Ejecutar la sentencia SQL
	$tareasBD=mysqli_query($conexionBD,$consultaListado);
	
	echo "<label for='seleccionar'>Elige un contacto:</label>";
	echo "<select name='seleccionar' id='seleccionar'>";
	while($tareaBD=mysqli_fetch_row($tareasBD)){
		
		echo "<option value='$tareaBD[0]'>".$tareaBD[0] ."</option>";
		
	}
	echo "</select>";	
	
?>
  
  
  <p>
    <input name="submit" type="submit" id="submit" value="Completar">
  </p>
</form>
</body>
</html>