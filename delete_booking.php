<?php 
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
$id = $_GET['id'];

$sql = "DELETE FROM bookings WHERE booking_id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: booking.php");
    exit();
} else {
    echo "Error deleting record";
 }
?>