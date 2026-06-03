<?php
session_start();
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$result1 = mysqli_query($conn, "SELECT COUNT(*) AS total_buses FROM buses");
$row1 = mysqli_fetch_assoc($result1);
$total_buses = $row1['total_buses'];


$result2 = mysqli_query($conn, "SELECT COUNT(*) AS total_drivers FROM drivers");
$row2 = mysqli_fetch_assoc($result2);
$total_drivers = $row2['total_drivers'];


$result3 = mysqli_query($conn, "SELECT COUNT(*) AS total_routes FROM routes");
$row3 = mysqli_fetch_assoc($result3);
$total_routes = $row3['total_routes'];


$result4 = mysqli_query($conn, "SELECT COUNT(*) AS total_bookings FROM bookings");
$row4 = mysqli_fetch_assoc($result4);
$total_bookings = $row4['total_bookings'];


$result5= mysqli_query($conn, "SELECT bus_number FROM buses Where status='in maintenance' Limit 5");

$result6= mysqli_query($conn, "SELECT  name FROM drivers Where status='on duty' Limit 5");

$result7= mysqli_query($conn, "SELECT  	passenger_name ,booking_date FROM bookings ORDER BY booking_date DESC LIMIT 5;");

$result8= mysqli_query($conn, "SELECT route_name, distance_km, stops FROM routes limit 3");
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
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="main1">
        <div class="sidebar">
            <img src="img/dashboard png.png" alt="">
            <h4>Mianwali Electric</h4>
            <h6>Green Bus System</h6>
            <div class="navlink" id="active">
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
            <div class="navlink"  >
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
                <div class="cards" id="bus">
                    <div class="p2">
                        <i class="fa-solid fa-bus-simple"></i>
                    </div>
                    <div class="p1">
                        <h6>Total buses</h6>
                        <h4><?php echo $total_buses; ?></h4>
                        <h6>Active in System</h6>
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
                        <i class="fa-solid fa-route"></i>
                    </div>
                    <div class="p1">
                        <h6>Total Routes</h6>
                        <h4><?php echo $total_routes; ?></h4>
                        <h6>Active Routes</h6>
                    </div>
                    
                </div>
                <div class="cards" id="booking">
                    <div class="p2">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <div class="p1">
                        <h6>Total Bookings</h6>
                        <h4><?php echo $total_bookings; ?></h4>
                        <h6>In System</h6>
                    </div>
                   
                </div>
            </div>
            <div class="content3">
                <div class="parts">
                    <div class="p1">
                        <div class="p11">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <h4>Buses in Maintenance</h4>

                        </div>
                        <div class="p12">
                            <a href="bus.php">View all</a>

                        </div>
                    </div>
                    <ul>
                       <?php
                       while($bus=mysqli_fetch_assoc($result5)){
                        echo "<li class='book'>" .$bus['bus_number'] .
                        "<span class='status' >Maintenance</span>".
                        "</li>";
                       }
                       ?>
                    </ul>
                </div>
                <div class="parts">
                    <div class="p1">
                        <div class="p11">
                            <i class="fa-solid fa-user"></i>
                            <h4>Drivers on Duty</h4>
                        </div>
                        <div class="p12">
                            <a href="driver.php">View all</a>
                        </div>
                        
                        
                    </div>
                    <ul>
                       <?php
                       while($driver=mysqli_fetch_assoc($result6)){
                        echo "<li class='book'>" .$driver['name'] .
                        "<span class='status' >On Duty</span>"
                        ."</li>";
                       }
                       ?>

                    </ul>

                </div>
                <div id="part3" class="parts">
                    <div class="p1">
                        <div class="p11">
                            <i class="fa-solid fa-calendar-check"></i>
                        <h4>Recent Bookings</h4>
                        </div>
                        <div class="p12">
                            <a href="">View all</a>
                        </div>
                        
                        
                    </div>
                    <ul>
                       <?php
                       while($booking=mysqli_fetch_assoc($result7)){
                        echo "<li class='book'>".
                        "<div class='bookdiv'>"
                         .$booking['passenger_name'].
                        "</div>".
                        "<div class='bookdiv' id='time'>"
                         .$booking['booking_date'].
                         "</div>"
                         ."</li>";
                         
                       }
                       ?>

                    </ul>

                </div>

            </div>
            <div class="content4">
                <div class="part1">
                    <div class="p1">
                        <div class="p11">
                        <i class="fa-solid fa-route"></i>
                        <h4>Routes Overview</h4>
                        </div>
                        <div class="p12">
                        <a href="routes.php">View all</a>
                        </div> 
                    </div>
                   
                    <table>
                   <tr>
                     <th>Route Name</th>
                     <th>Distance (km)</th>
                     <th>Stops</th>
                    </tr>
                    <?php
                      while($row = mysqli_fetch_assoc($result8)){
                        echo "<tr>";
                        echo "<td>".$row['route_name']."</td>";
                        echo "<td>".$row['distance_km']."</td>";
                        echo "<td>".$row['stops']."</td>";
                        echo "</tr>";
                        }  
                    ?>
                     </table>
                </div>
                <div class="part2">
                    <div class="p1">
                        <div class="p11">
                        <i  class="fa-solid fa-location-dot"></i>
                        <h4>Terminal Location</h4>
                        </div>
                        <div class="p12">
                        <a href="https://www.google.com/maps/place/Mianwali+Bus+Service,+Mianwali+Public+Transport/@32.5797735,71.5471035,19.52z/data=!4m6!3m5!1s0x3927190005ea9f5b:0xc9b0d5965fe0c7e0!8m2!3d32.5798094!4d71.5475124!16s%2Fg%2F11n4w3785d!5m1!1e1?entry=ttu&g_ep=EgoyMDI2MDQyOC4wIKXMDSoASAFQAw%3D%3D" target="_blank">View in Map</a>
                        </div> 
                    </div>
                    <img src="img/mapdashboard.png" alt="map">

                </div>
               
                
            </div>
            
            
            

        </div>

    </div>
    <script src="dashboard.js"></script>
    <script src="logout.js"></script>
</body>
</html>