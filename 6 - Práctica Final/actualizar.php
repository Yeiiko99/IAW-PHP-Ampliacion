<?php
// Code by Yeico
require_once 'conexion.php';
$idTarea = $_GET['id'];

$consultaSQL = "UPDATE tareas SET completo_tarea = '1' WHERE id_tarea = '" . $idTarea . "'";
if(mysqli_query($conexionBD, $consultaSQL)){
  print ("Actualizado");
} else {
  print("Fallido");
}

echo "<script>location.href='index.php'</script>";


?>
