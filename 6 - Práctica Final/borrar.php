<?php
// Code by Yeico
require_once 'conexion.php';

//Obtenerle con GET o REQUEST
$idTarea = $_GET['id'];


$consultaSQL = "DELETE FROM tareas WHERE id_tarea = '" . $idTarea . "'";
if(mysqli_query($conexionBD, $consultaSQL)){
  print ("Borrado");
} else {
  print("Fallido");
}

echo "<script>location.href='index.php'</script>";


?>
