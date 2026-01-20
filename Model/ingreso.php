<?php
include("../Config/conexion.php");

$Nombre = $_POST['nombre_propietario'];
$Telefono = $_POST['telefono'];
$Placa = $_POST['placa'];
$Marca = $_POST['marca'];

$sql= "INSERT INTO propietarios (nombre_propietario , telefono) values ('$Nombre','$Telefono') ";
$sql= "INSERT INTO vehiculos (placa , marca) values ('$Placa','$Marca') ";

if(mysqli_query($conexion,$sql)){
    echo "ok";
}


?>