<?php
include("conexion.php");
$Id = $_POST['id'];

$sql = "DELETE FROM propietarios where id =?";

$fila = mysqli_query($conexion,$sql);

while($filaselec = mysqli_fetch_array($fila)){
    
    ?>
         
    <td><?php echo$filaselec ['nombre_propietario']; ?></td>
    <td><?php echo$filaselec ['num_veh']; ?></td>
    
        
   <?php
       


    
}

?>
?>