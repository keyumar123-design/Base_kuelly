insert_user.php
<?php

use Dom\mysqli;

include("connection.php");
$con = connection();
$id = null;
$name = $_POST['name'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$genero = $_POST['genero'];
$estado_civil = $_POST['estado_civil'];
$ocupacion = $_POST['ocupacion'];
$sql = "INSERT INTO Personal_Kuellyza VALUES('$id','$name','$lastname','$username','$password','$email','$direccion','$telefono','$fecha_nacimiento','$genero','$estado_civil','$ocupacion')";
$query = mysqli_query($con, $sql);
if($query){
    Header("Location:index.php");
    echo "Usuario agregado exitosamente";
    }else{
    }
    

?>










