<?php
session_start();
$email=$_POST["email"];
$password=$_POST["password"];
$con=mysqli_connect("localhost","root","","mianwali electric green busses");
if($con){
    echo "CONECTED SUCCESSFULLY";
}else{
    echo "NOT CONECTED SUCCESSFULLY";

}
$sql="SELECT * FROM users WHERE email='$email' AND pasword='$password'";
$result=mysqli_query($con,$sql);

if(mysqli_num_rows($result) != 0){
    $row = mysqli_fetch_assoc($result);
    $_SESSION["username"]= $row["name"];
    $_SESSION["email"]= $row["email"];
    header("Location: dashboard.php");
    exit();

}else{
    header("Location: login.html?error=1");
    exit();
}
mysqli_close($con);

?>