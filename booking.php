<?php
session_start();
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$result1 = mysqli_query($conn, "SELECT COUNT(*) AS total_bookings FROM bookings");
$row1 = mysqli_fetch_assoc($result1);
$total_bookings = $row1['total_bookings'];


$result2 = mysqli_query($conn, "SELECT COUNT(*) AS total_drivers FROM drivers");
$row2 = mysqli_fetch_assoc($result2);
$total_drivers = $row2['total_drivers'];


$result3 = mysqli_query($conn, "SELECT COUNT(*) AS today_bookings FROM bookings where DATE(booking_date) = CURDATE();");
$row3 = mysqli_fetch_assoc($result3);
$today_bookings = $row3['today_bookings'];


$result4 = mysqli_query($conn, "SELECT COUNT(*) AS total_bookings FROM bookings where MONTH(booking_date) = MONTH(CURDATE()) AND YEAR(booking_date) = YEAR(CURDATE())");
$row4 = mysqli_fetch_assoc($result4);
$total_month_b = $row4['total_bookings'];

$result5 = mysqli_query($conn, "SELECT * FROM bookings ORDER BY booking_id DESC");

$routessql=mysqli_query($conn,"SELECT * FROM routes");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $passenger_name=$_POST["passenger_name"];
    $route=$_POST["route"];
    $insert_sql="INSERT INTO bookings(passenger_name,route)
    VALUES ('$passenger_name','$route')";
    if (mysqli_query($conn, $insert_sql)) {
    header("Location: booking.php");
    exit();
    } else {
    header("Location: booking.php");
    }
}

mysqli_close($conn);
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
    <link rel="stylesheet" href="booking.css">
</head>
<body>
    <div class="main1">
        <div class="sidebar">
            <img src="img/dashboard png.png" alt="">
            <h4>Mianwali Electric</h4>
            <h6>Green Bus System</h6>
            <div class="navlink"  >
                <i class="fa-solid fa-tv"></i><a href="dashboard.php">Dashboard</a>
            </div>
            <div class="navlink">
                <i class="fa-solid fa-location-dot"></i> <a href="routes.php">Bus Routes</a>
            </div>
            <div class="navlink">
                <i class="fa-solid fa-bus-simple"></i> <a href="bus.php">Busses</a>
            </div>
            <div class="navlink">
                <i class="fa-solid fa-user"></i>  <a  href="driver.php">Drivers</a>
            </div>
            <div class="navlink"  id="active">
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
                   <div class="p1">
                    <div class="p11">
                    <i class="fa-solid fa-calendar-check"></i>
                   </div>
                   <div class="p12">
                        <h4>Bookings</h4>
                        <h6>Manage all the passenger booking</h6>
                    </div>

                   </div>
                   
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
                <div class="cards" id="bus">
                    <div class="p2">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="p1">
                        <h6>Total Bookings</h6>
                        <h4><?php echo $total_bookings; ?></h4>
                        <h6>in System</h6>
                    </div>
                </div>
                <div class="cards" id="driver">
                    <div class="p2">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <div class="p1">
                        <h6>Total Drivers</h6>
                        <h4><?php echo $total_drivers; ?></h4>
                        <h6>Registered in System</h6>
                    </div>
                    
                </div>
                <div class="cards" id="routes">
                    <div class="p2">
                        <i class="fa-solid fa-calendar-day"></i>
                    </div>
                    <div class="p1">
                        <h6>Today's Bookings </h6>
                        <h4><?php echo $today_bookings; ?></h4>
                        <h6><?php date_default_timezone_set("Asia/Karachi");
                        echo date("d-m-Y"); ?></h6>
                    </div>
                    
                </div>
                <div class="cards" id="booking">
                    <div class="p2">
                        <i class="fa-regular fa-calendar-days"></i>
                    </div>
                    <div class="p1">
                        <h6>Total bookings</h6>
                        <h4><?php echo $total_month_b; ?></h4>
                        <h6> In <?php date_default_timezone_set("Asia/Karachi");
                         echo date("F"); ?></h6>
                    </div>
                   
                </div>
            </div>
            <div class="content3">
                <div class="part1">
                    <div class="p11">
                        <i class="fa-solid fa-calendar-check"></i>
                        <h5>All Bookings</h5>
                    </div>
                    <div class="p12">
                        <button id="newbooking"><i class="fa-solid fa-plus"></i> New Booking</button>
                    </div>
                </div>
                <div class="add_booking_box" id="new_booking_box">
                    <form action="booking.php" method="post">
                        <input type="text" name="passenger_name" placeholder="Passenger Name" required>
                        <select name="route" >
                            <?php
                            while($routesoption =mysqli_fetch_assoc($routessql)){?>
                            <option value="<?php echo $routesoption['route_name'];?>">
                            <?php echo $routesoption['route_name'];?>
                            </option>
                            <?php } ?>
                        </select>
                        <button><i class="fa-solid fa-plus"></i> Add Booking</button>
                    </form>
                </div>
                <table>
                   <tr>
                     <th>Booking id</th>
                     <th>Passenger Name</th>
                     <th>Route</th>
                     <th>Time</th>
                     <th>Action</th>
                    </tr>
                    <?php
                      while($row= mysqli_fetch_assoc($result5)){
                        echo "<tr>";
                        echo "<td>".$row['booking_id']."</td>";
                        echo "<td>".$row['passenger_name']."</td>";
                        echo "<td>".$row['route']."</td>";
                        echo "<td>".$row['booking_date']."</td>";
                        echo "<td>
                        <button id='delete' onclick='deletebooking(".$row['booking_id'].")'>
                        <i class='fa-solid fa-trash-can'></i> Delete
                        </button>
                        </td>";
                        }  
                    ?>
                </table>
            </div>

        </div>

    </div>
    <script src="booking.js"></script>
    <script src="logout.js"></script>
</body>
</html>