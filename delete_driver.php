<?php 
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
$id = $_GET['id'];

$sql = "DELETE FROM drivers WHERE driver_id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: driver.php");
    exit();
} else {
    echo "Error deleting record";
 }
?>