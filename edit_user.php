edit_user.php
<?php
include("connection.php");
$con = connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = mysqli_real_escape_string($con, $_POST['id'] ?? '');
    $name = mysqli_real_escape_string($con, $_POST['name'] ?? '');
    $lastname = mysqli_real_escape_string($con, $_POST['lastname'] ?? '');
    $username = mysqli_real_escape_string($con, $_POST['username'] ?? '');
    $password = mysqli_real_escape_string($con, $_POST['password'] ?? '');
    $email = mysqli_real_escape_string($con, $_POST['email'] ?? '');
    $direccion = mysqli_real_escape_string($con, $_POST['direccion'] ?? '');
    $telefono = mysqli_real_escape_string($con, $_POST['telefono'] ?? '');
    $fecha_nacimiento = mysqli_real_escape_string($con, $_POST['fecha_nacimiento'] ?? '');
    $genero = mysqli_real_escape_string($con, $_POST['genero'] ?? '');
    $estado_civil = mysqli_real_escape_string($con, $_POST['estado_civil'] ?? '');
    $ocupacion = mysqli_real_escape_string($con, $_POST['ocupacion'] ?? '');

    $sql = "UPDATE Personal_Kuellyza SET Name='$name', Lastname='$lastname', User_Name='$username', Password='$password', Email='$email', Direccion='$direccion', Telefono='$telefono', Fecha_Nacimiento='$fecha_nacimiento', Genero='$genero', Estado_Civil='$estado_civil', Ocupacion='$ocupacion' WHERE ID='$id'";
    $query = mysqli_query($con, $sql);

    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error al actualizar el usuario: " . mysqli_error($con);
    }
    exit;
}

$id = mysqli_real_escape_string($con, $_GET['id'] ?? '');
if (!$id) {
    echo "ID de usuario no proporcionado.";
    exit;
}

$sql = "SELECT * FROM Personal_Kuellyza WHERE ID='$id' LIMIT 1";
$result = mysqli_query($con, $sql);
if (!$result || mysqli_num_rows($result) !== 1) {
    echo "Usuario no encontrado.";
    exit;
}
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="CSS/style.css" rel="stylesheet">
    <title>Editar usuario</title>
</head>
<body>
    <div class="user-form">
        <h1>Editar usuario</h1>
        <form action="edit_user.php" method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($row['ID']) ?>">
            <input type="text" name="name" placeholder="Nombres" value="<?= htmlspecialchars($row['Name']) ?>">
            <input type="text" name="lastname" placeholder="Apellidos" value="<?= htmlspecialchars($row['Lastname']) ?>">
            <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($row['User_Name']) ?>">
            <input type="password" name="password" placeholder="Password" value="<?= htmlspecialchars($row['Password']) ?>">
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($row['Email']) ?>">
            <input type="text" name="direccion" placeholder="Direccion" value="<?= htmlspecialchars($row['Direccion']) ?>">
            <input type="text" name="telefono" placeholder="Telefono" value="<?= htmlspecialchars($row['Telefono']) ?>">
            <input type="text" name="fecha_nacimiento" placeholder="Fecha de nacimiento" value="<?= htmlspecialchars($row['Fecha_Nacimiento']) ?>">
            <input type="text" name="genero" placeholder="Genero" value="<?= htmlspecialchars($row['Genero']) ?>">
            <input type="text" name="estado_civil" placeholder="Estado civil" value="<?= htmlspecialchars($row['Estado_Civil']) ?>">
            <input type="text" name="ocupacion" placeholder="Ocupacion" value="<?= htmlspecialchars($row['Ocupacion']) ?>">
            <input type="submit" value="Guardar cambios">
        </form>
    </div>
</body>
</html>
