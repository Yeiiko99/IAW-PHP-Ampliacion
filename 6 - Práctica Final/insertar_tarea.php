<?php
// Code by Yeico
require_once 'conexion.php';


$tipoTarea = $_POST['categoria'];
$descripcionTarea = $_POST['texto'];
$fechaTarea = $_POST['fecha'];

//Transformar el formato Año/Mes/Día
$fechaTarea = date("Y/m/d", strtotime($fechaTarea));

if (isset($_POST['completo'])){
		$tareaTerminada = $_POST['completo'];
}
else{
	$tareaTerminada = 0;
}

$consultaSQL = "INSERT INTO tareas (categoria_tarea, texto_tarea, fecha_tarea, completo_tarea) VALUES ('$tipoTarea','$descripcionTarea','$fechaTarea','$tareaTerminada') ";


if(mysqli_query($conexionBD, $consultaSQL)){
  echo ("Almacenado");
} else {
  echo("Fallido");
}

echo "<script>location.href='index.php'</script>";
 ?>
