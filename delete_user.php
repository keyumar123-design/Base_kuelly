delete_user.php
<?php
include("connection.php");
$con = connection();
$id=$_GET["id"];
$sql="DELETE FROM Personal_Kuellyza WHERE ID='$id'";
$query = mysqli_query($con, $sql);
if($query){
Header("Location: index.php");
}else{
}
?>
