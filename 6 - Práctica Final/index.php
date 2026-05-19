<!doctype html>
<html>
<head>
	<meta charset="utf-8">
    <link rel="stylesheet" href="http://fonts.googleapis.com/css?family=Roboto:300,300italic,700,700italic">
    <link rel="stylesheet" href="http://cdn.rawgit.com/necolas/normalize.css/master/normalize.css">
    <link rel="stylesheet" href="http://cdn.rawgit.com/milligram/milligram/master/dist/milligram.min.css">
    <link rel="stylesheet" href="tareas.css" />
    <title>Panel de tareas de Yeico</title>
  </head>
  <body>
    <div id="contenedor">
      <h1>Nueva tarea</h1>
      <form action="insertar_tarea.php" method="post">
          <label for="categoria">Categoría</label>
          <select name="categoria" id="categoria">
              <option value="0">Casa</option>
              <option value="1">Clase</option>
              <option value="2">Extra</option>
          </select>
		  
          <label for="texto">Tarea</label>
          <textarea name="texto" id="texto"></textarea>
		  
          <label for="fecha">Fecha</label>
          <input type="date" id="fecha" name="fecha" />
		  
          <label for="completo">Tarea completada</label>
          <input type="checkbox" id="completo" name="completo" value="1" />
		  <br/>
		  
          <button type="submit">Guardar tarea</button>
      </form>
      <?php
// Code by Yeico
require_once "conexion.php";
	  
      $consultaSQL = "SELECT * FROM tareas";
      $resultadoBD = mysqli_query($conexionBD, $consultaSQL) or die(mysqli_error($conexionBD));
	  
      print("<h2>Tareas pendientes</h2>");

      //Tareas pendientes
      while($tarea = mysqli_fetch_array($resultadoBD)){
        if($tarea['completo_tarea'] == 0){
            if($tarea['categoria_tarea'] == 0){
              $tipoTarea = "Casa";
            } elseif ($tarea['categoria_tarea'] == 1) {
              $tipoTarea = "Clase";
            } else {
              $tipoTarea = "Extra";
            }
			
            echo "<div class='tarea'>";
            echo "<a href='actualizar.php?id=" . $tarea['id_tarea'] . "'><button class='botonCompletar'>Completar</button></a><strong>";
            echo  $tipoTarea . "</strong><p>" . $tarea['texto_tarea'] . "</p>Fecha de la tarea: " . $tarea['fecha_tarea'];
            echo "</div>";
          }
      }
      //Tareas terminadas
      print("<h2>Tareas terminadas</h2>");
      $resultadoBD = mysqli_query($conexionBD, $consultaSQL) or die(mysqli_error($conexionBD));
      while($tarea = mysqli_fetch_array($resultadoBD)){
        if($tarea['completo_tarea'] != 0){
            if($tarea['categoria_tarea'] == 0){
              $tipoTarea = "Casa";
            } elseif ($tarea['categoria_tarea'] == 1) {
              $tipoTarea = "Clase";
            } else {
              $tipoTarea = "Extra";
            }
            echo "<div class='tarea'>";
            echo "<a href='borrar.php?id=" . $tarea['id_tarea'] . "'><button class='botonEliminar'>Eliminar</button></a><strong>";
            echo  $tipoTarea . "</strong><p>" . $tarea['texto_tarea'] . "</p>Fecha de la tarea: " . $tarea['fecha_tarea'];
            echo "</div>";
          }
      }
     ?>
    </div>
  </body>
</html>
