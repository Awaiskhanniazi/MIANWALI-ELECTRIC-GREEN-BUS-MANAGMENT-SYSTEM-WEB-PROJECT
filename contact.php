<?php
$name=$_POST["name"];
$email=$_POST["email"];
$subject=$_POST["subject"];
$message=$_POST["message"];
$con=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$con){
    die("Connection failed: " . mysqli_connect_error());
}
$sql="INSERT INTO message (name,email,subject,message) VALUES ('$name','$email','$subject','$message')";
if (mysqli_query($con, $sql)) {
    header("Location: contact.html");
    } else {
        echo "Error: " . mysqli_error($con);
    }
    mysqli_close($con);


?>
?>