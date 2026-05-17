<?php
include("connection.php");
$con = connection();
$sql = "SELECT * FROM Personal_Kuellyza";
$query = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="CSS/style.css" rel="stylesheet">
    <title>user_crud_php</title>
</head>
<body>
    <div class="user-form">
    <h1>Crear usuario</h1>
    <form action="insert_user.php" method="POST">
    <!-- <input type="text" name="id" placeholder="ID">  -->
    <input type="text" name="name" placeholder="Nombres">
    <input type="text" name="lastname" placeholder="Apellidos">
    <input type="text" name="username" placeholder="Username">
    <input type="password" name="password" placeholder="Password">
    <input type="email" name="email" placeholder="Email">
    <input type="text" name="direccion" placeholder="Direccion">
    <input type="text" name="telefono" placeholder="Telefono">
    <input type="text" name="fecha_nacimiento" placeholder="Fecha de nacimiento">
    <input type ="text" name="genero" placeholder="Genero">
    <input type="text" name="estado_civil" placeholder="Estado civil">
    <input type="text" name="ocupacion" placeholder="Ocupacion">
    <input type="submit" value="Agregar">
    </form>
    </div>
    <div class="user-table">
    <h2>Usuarios registrados</h2>
    <table>
    <thead>
    <tr>
    <th>ID</th>
    <th>Nombres</th>
    <th>Apellidos</th>
    <th>Username</th>
    <th>Password</th>
    <th>Email</th>
    <th>Direccion</th>
    <th>Telefono</th>
    <th>Fecha de nacimiento</th>
    <th>Genero</th>
    <th>Estado civil</th>
    <th>Ocupacion</th>
    </tr>
    </thead>
    <tbody>
    <?php while ($row = mysqli_fetch_array($query)): ?>
    <tr>
    <th><?= $row['ID'] ?></th>
    <th><?= $row['Name'] ?></th>
    <th><?= $row['Lastname'] ?></th>
    <th><?= $row['User_Name'] ?></th>
    <th><?= $row['Password'] ?></th>
    <th><?= $row['Email'] ?></th>
    <th><?= $row['Direccion'] ?></th>
    <th><?= $row['Telefono'] ?></th>
    <th><?= $row['Fecha_Nacimiento'] ?></th>
    <th><?= $row['Genero'] ?></th>
    <th><?= $row['Estado_Civil'] ?></th>
    <th><?= $row['Ocupacion'] ?></th>
    <th><a href="edit_user.php?id=<?= $row['ID'] ?>" class="user-table--edit">Editar</a></th>
    <th><a href="delete_user.php?id=<?= $row['ID'] ?>" class="user-table--delete" >Eliminar</a></th>
    </tr>
    <?php endwhile; ?>
    </tbody>
    </table>
    </div>
</body>
</html>