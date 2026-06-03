<?php 
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
$id = $_GET['id'];

$sql = "UPDATE drivers
SET status = IF(status = 'on duty', 'off duty', 'on duty')
WHERE driver_id  = $id";

if(mysqli_query($conn, $sql)){
    header("Location: driver.php");
    exit();
} else {
    echo "Error deleting record";
 }
?>