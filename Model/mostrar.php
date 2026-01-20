<?php
include("../Config/conexion.php");

$sql = "SELECT count num_veh(id_vehiculos) nombre_propietario FROM propietarios ";

$fila = mysqli_query($conexion,$sql);

while($filaselec = mysqli_fetch_array($fila)){
    
    ?>
         
    <td><?php echo$filaselec ['nombre_propietario']; ?></td>
    <td><?php echo$filaselec ['num_veh']; ?></td>
    
        
   <?php
       


    
}

?>