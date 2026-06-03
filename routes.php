<?php
session_start();
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
if ($_SERVER["REQUEST_METHOD"] == "POST"){
$action=$_POST["action"];
if($action == "add"){
$routename=$_POST["route_name"];
$startpoint=$_POST["start_point"];
$endpoint=$_POST["end_point"];
$distance=$_POST["distance"];
$stops=$_POST["stops"];
$sql="INSERT INTO routes (route_name,start_point,end_point,distance_km,stops) 
VALUES ('$routename','$startpoint','$endpoint','$distance','$stops')";
    if (mysqli_query($conn, $sql)) {
    header("Location: routes.php");
    exit();
    
    } else {
    header("Location: routes.php");
    }
    
}
if($action == "edit"){
$idedit=$_POST["idedit"];
$routename1=$_POST["route_name1"];
$startpoint1=$_POST["start_point1"];
$endpoint1=$_POST["end_point1"];
$distance1=$_POST["distance1"];
$stops1=$_POST["stops1"];
$editsql="UPDATE routes SET 
    route_name='$routename1',
    start_point='$startpoint1',
    end_point='$endpoint1',
    distance_km='$distance1',
    stops='$stops1'
    WHERE route_id =$idedit";

    if (mysqli_query($conn, $editsql)) {
    header("Location: routes.php");
    exit();
    
    } else {
    header("Location: routes.php");
    }
}
}



$result1=mysqli_query($conn,"SELECT * FROM routes");
 

$editid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result2=mysqli_query($conn,"SELECT * FROM routes where route_id= $editid ");
$editroute=mysqli_fetch_assoc($result2);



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
    <link rel="stylesheet" href="routes.css">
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
            <div class="navlink" id="active">
                <i class="fa-solid fa-location-dot"></i> <a href="routes.php">Bus Routes</a>
            </div>
            <div class="navlink">
                <i class="fa-solid fa-bus-simple"></i> <a href="bus.php">Busses</a>
            </div>
            <div class="navlink">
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
                <h2>Bus Routes Dashboard</h2>
                <button id="addbutton"><i class="fa-solid fa-plus"></i> Add Routes</button>
            </div>
            <div id="addcontentbox" class="content3">
                <form action="routes.php" method="post">
                <input type="hidden" name="action" value="add">
                <input type="text" name="route_name" placeholder="Route Name" required>
                <input type="text" name="start_point" placeholder="Start Point" required>
                <input type="text" name="end_point" placeholder="End Point" required>
                <input type="number" name="distance" placeholder="Distance (KM)" required>
                <input type="number" name="stops" placeholder="Total Stops" required>
                <button class="btn">ADD ROUTE</button>
                <?php 
                ?>
                </form>
            </div>
            <div id="editcontentbox" class="content31">
                <button class="hidebtn" onclick="hidecontent()" >Hide</button>
                <form action="routes.php" method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="idedit" value="<?php echo $editroute['route_id'];?>" >
                <input type="text" name="route_name1" placeholder="Route Name" value="<?php echo $editroute['route_name']; ?>" required>
                <input type="text" name="start_point1" placeholder="Start Point" value="<?php echo $editroute['start_point']; ?>" required>
                <input type="text" name="end_point1" placeholder="End Point" value="<?php echo $editroute['end_point']; ?>" required>
                <input type="number" name="distance1" placeholder="Distance (KM)" value="<?php echo $editroute['distance_km']; ?>" required>
                <input type="number" name="stops1" placeholder="Total Stops" value="<?php echo $editroute['stops']; ?>" required>
                <button class="btn">Edit ROUTE</button>
                <?php 
                ?>
                </form>
            </div>
            <div class="content4">
                <?php
                    while($route=mysqli_fetch_assoc($result1)){
                ?>
                <div class="routecard">
                    <img src="img/route cover.png" alt="">
                    <div class="heading">
                        <i class="fa-solid fa-route"></i>
                        <h2><?php echo $route['route_name'] ?></h2>
                    </div>
                    <hr id="one">
                    <div class="detail">
                        <h6>Distance: </h6>
                        <h6 class="answer" ><?php echo $route['distance_km'];?> Km</h6>
                    </div>
                    <div class="detail">
                        <h6>Stops: </h6>
                        <h6 class="answer"><?php echo $route['stops']; ?></h6>
                    </div>
                    
                    <div class="detail">
                        <h6>Start Point: </h6>
                        <h6 class="answer"><?php echo $route['start_point']; ?></h6>
                    </div>
                    <div class="detail">
                        <h6>End Point: </h6>
                        <h6 class="answer"><?php echo $route['end_point']; ?></h6>

                    </div>
                    
                    <hr id="three">
                    <button id="delete" onclick="deleteroute(<?php echo $route['route_id']; ?>)">
                        <i class="fa-solid fa-trash-can"></i> Delete
                    </button>
                    <button id="edit" onclick="editRoute(<?php echo $route['route_id']; ?>)">
                        <i class="fa-solid fa-pen"></i> Edit
                    </button>
                </div>
                <?php } ?>
               
            </div>

        </div>

    </div>
    <script src="dashboard.js"></script>
    <script src="routes.js"></script>
    <script src="logout.js"></script>
</body>
</html>