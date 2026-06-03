<?php

$name = $_POST["name"];
$email = $_POST["email"];
$password = $_POST["password"];

$con=mysqli_connect("localhost","root","","mianwali electric green busses");
if($con){
    echo "CONECTED SUCCESSFULLY";
}else{
    echo "NOT CONECTED SUCCESSFULLY";

}
$sql="INSERT INTO users (name,email,pasword) VALUES ('$name','$email','$password')";
if (mysqli_query($con, $sql)) {
    header("Location: login.html");
    exit();
    echo "Registration successful!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
    mysqli_close($con);

?>