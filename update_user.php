update_user.php
<?php 
    include("connection.php");
    $con=stream_context_get_options();
    $id=$_GET['id'];
    $sql="SELECT * FROM Personal_Kuellyza WHERE ID='$id'";
    $query=mysqli_query($con, $sql);
    $row=mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/style.css" rel="stylesheet">
    <title><update_user class="php"></update_user></title>

    </head>
    <body>
    <div class="user-form">
    <form action="edit_user.php" method="POST">
    <input type="hidden" name="id" value="<?= $row['id']?>">
    <input type="text" name="name" placeholder="Nombre" value="<?= $row['name']?>">
    <input type="text" name="lastname" placeholder="Apellidos" value="<?= $row['lastname']?>">
    <input type="text" name="username" placeholder="Username" value="<?= $row['username']?>">
    <input type="text" name="password" placeholder="Password" value="<?= $row['password']?>">
    <input type="text" name="email" placeholder="Email" value="<?= $row['email']?>">
    <input type="text" name="direccion" placeholder="Direccion" value="<?= $row['direccion']?>">
    <input type="text" name="telefono" placeholder="Telefono" value="<?= $row['telefono']?>">
    <input type="text" name="fecha_nacimiento" placeholder="Fecha de nacimiento" value="<?= $row['fecha_nacimiento']?>">
    <input type="text" name="genero" placeholder="Genero" value="<?= $row['genero']?>">
    <input type="text" name="estado_civil" placeholder="Estado civil" value="<?= $row['estado_civil']?>">
    <input type="text" name="ocupacion" placeholder="Ocupacion" value="<?= $row['ocupacion']?>">
    <input type="submit" value="Actualizar">
    </form>
    </div>
    </body>
</html>