<?php 
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
$bus_id = $_GET['id'];

$sql = "DELETE FROM buses WHERE bus_id=$bus_id";

if(mysqli_query($conn, $sql)){
    header("Location: bus.php");
    exit();
} else {
    echo "Error deleting record";
 }
?>

