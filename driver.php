<?php
session_start();
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
$bussql=mysqli_query($conn,"SELECT * FROM buses");
if ($_SERVER["REQUEST_METHOD"] == "POST"){
$name=$_POST["name"];
$cnic=$_POST["cnic"];
$phone=$_POST["phone"];
$license=$_POST["license_no"];
$asign_bus=$_POST["assigned_bus"];
$status=$_POST["status"];
$adddriver_sql="INSERT INTO 
drivers(name,cnic,phone,license_no,assigned_bus,status) 
VALUES ('$name','$cnic','$phone','$license','$asign_bus','$status')
";
if (mysqli_query($conn, $adddriver_sql)) {
    header("Location: driver.php");
    exit();
    } else {
    header("Location: driver.php");
    }
    
}
$alldrivers_sql=mysqli_query($conn,"SELECT * FROM drivers");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" type="image/png" href="img/logo.png">
    <link rel="stylesheet" href="driver.css">
</head>
<body>
    <div class="main1">
         <div class="sidebar">
            <img src="img/dashboard png.png" alt="">
            <h4>Mianwali Electric</h4>
            <h6>Green Bus System</h6>
            <div class="navlink">
                <i class="fa-solid fa-tv"></i><a href="dashboard.php">Dashboard</a>
            </div>
            <div class="navlink">
                <i class="fa-solid fa-location-dot"></i> <a href="routes.php">Bus Routes</a>
            </div>
            <div class="navlink">
                <i class="fa-solid fa-bus-simple"></i> <a href="bus.php">Busses</a>
            </div>
            <div class="navlink"  id="active">
                <i class="fa-solid fa-user"></i>  <a  href="driver.php">Drivers</a>
            </div>
            <div class="navlink">
                <i class="fa-solid fa-calendar-check"></i><a href="booking.php">Bookings</a>
            </div>
            <div id="logout" class="navlink">
                <i class="fa-solid fa-power-off"></i> <a  href="#" onclick="confirmLogout()">logout</a>
            </div>
        </div>
        <div class="content">
            <div class="content1">
                <div class="part1">
                   <h5>Welcome back, Admin </h5>
                   <h4>Mianwali Electric Green Bus System</h4>
                </div>
                <div class="part2">
                   <img src="img/user.png" alt="" id="profilebtn">
                   <div class="profile" id="profilecont"> 
                   <img src="img/user.png" alt="porfile" >
                   <h4><?php echo $_SESSION["username"] ?></h4>
                   <p><?php echo $_SESSION["email"] ?></p>
                   <button onclick="confirmLogout()"><i class="fa-solid fa-power-off"></i> Logout</button>
                   </div>
                </div>
            </div>

            <div class="content2">
                <h2>Driver Dashboard</h2>
                <button id="addbutton"><i class="fa-solid fa-plus"></i> Add Driver</button>
            </div>
           <div id="addcontentbox" class="content3">
                <form action="driver.php" method="post">
                <input type="text" name="name" placeholder="Name" required>
                <input type="number" name="cnic" placeholder="Cnic" required>
                <input type="number" name="phone" placeholder="Phone" required>
                <input type="text" name="license_no" placeholder="license_no" required>
                <select name="assigned_bus" >
                    <?php 
                    while($allbuses=mysqli_fetch_assoc($bussql)){
                    ?>
                    <option value="<?php echo $allbuses['bus_id'];?>">
                        <?php echo $allbuses['bus_number'];?>
                    </option>
                    <?php } ?>

                </select>
                <select name="status" >
                    <option value="on duty">ON DUTY</option>
                    <option value="off duty">OF DUTY</option>
                </select>
                <button class="btn">ADD Driver</button>
                <?php 
                ?>
                </form>
            </div>
            <div class="content4">
                <table>
                   <tr>
                     <th>Driver Name</th>
                     <th>CNIC</th>
                     <th>Phone</th>
                     <th>License No</th>
                     <th>Assigned Bus</th>
                     <th>Status</th>
                     <th>Action</th>
                    </tr>
                    <?php
                      while($row= mysqli_fetch_assoc($alldrivers_sql)){
                        echo "<tr>";
                        echo "<td>".$row['name']."</td>";
                        echo "<td>".$row['cnic']."</td>";
                        echo "<td>".$row['phone']."</td>";
                        echo "<td>".$row['license_no']."</td>";
                        echo "<td>".$row['assigned_bus']."</td>";
                        echo "<td>".$row['status']."</td>";
                        echo "<td>
                        <button id='delete' onclick='deletedriver(".$row['driver_id'].")'>
                        <i class='fa-solid fa-trash-can'></i> Delete
                        </button>
                        <button id='edit' onclick='changestatus(".$row['driver_id'].")'>
                        <i class='fa-solid fa-code-compare'></i>Change Status
                        </button>
                        </td>";
                        }  
                    ?>
                </table>
            </div>
            

        </div>

    </div>
    <script src="dashboard.js"></script>
    <script src="driver.js"></script>
    <script src="logout.js"></script>
</body>
</html>