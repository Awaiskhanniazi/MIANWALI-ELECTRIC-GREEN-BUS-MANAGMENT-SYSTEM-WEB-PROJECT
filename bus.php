<?php
session_start();
$conn=mysqli_connect("localhost","root","","mianwali electric green busses");
if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}

$routessql=mysqli_query($conn,"SELECT * FROM routes");
$routessql2=mysqli_query($conn,"SELECT * FROM routes");

if ($_SERVER["REQUEST_METHOD"] == "POST"){
$action=$_POST["action"];
if($action == "add"){
$busnumber=$_POST["bus_number"];
$buscapacity=$_POST["capacity"];
$busrouteid=$_POST["route_id"];
$sql="INSERT INTO buses (bus_number,capacity,route_id ,status) 
VALUES ('$busnumber','$buscapacity','$busrouteid','functioning')";
    if (mysqli_query($conn, $sql)) {
    header("Location: bus.php");
    exit();
    } else {
    header("Location: bus.php");
    }
    
}
if($action == "edit"){
$busnumber1=$_POST["bus_number1"];
$buscapacity1=$_POST["capacity1"];
$busrouteid1=$_POST["route_id1"];
$status1=$_POST["status1"];
$bus_id1=$_POST["bus_id1"];
$editbussql="UPDATE buses SET 
    bus_number='$busnumber1',
    capacity='$buscapacity1',
    status='$status1',
    route_id='$busrouteid1'
    WHERE bus_id ='$bus_id1'";

    if (mysqli_query($conn,$editbussql)) {
    header("Location: bus.php");
    exit();
    
    } else {
    header("Location: bus.php");
    }
}

}
$editbusid = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$resulteditbus=mysqli_query($conn,"SELECT * FROM buses where bus_id= $editbusid ");
$editbus=mysqli_fetch_assoc($resulteditbus);

$sql1 = mysqli_query($conn, "
    SELECT buses.*, routes.route_name 
    FROM buses 
    JOIN routes ON buses.route_id = routes.route_id
");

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
    <link rel="stylesheet" href="bus.css">
</head>
<body>
    <div class="main1">
        <div class="sidebar">
            <img src="img/dashboard png.png" alt="">
            <h4>Mianwali Electric</h4>
            <h6>Green Bus System</h6>
            <div class="navlink" >
                <i class="fa-solid fa-tv"></i><a href="dashboard.php">Dashboard</a>
            </div>
            <div class="navlink">
                <i class="fa-solid fa-location-dot"></i> <a href="routes.php">Bus Routes</a>
            </div>
            <div class="navlink" id="active">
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
                <h2>Bus Dashboard</h2>
                <button id="addbutton"><i class="fa-solid fa-plus"></i> Add Bus</button>
            </div>
            <div id="addcontentbox" class="content3">
                <form action="bus.php" method="post">
                <input type="hidden" name="action" value="add">
                <input type="text" name="bus_number" placeholder="Bus Number" required>
                <input type="number" name="capacity" placeholder="Capacity" required>
                <select name="route_id" >
                    <?php
                    while($routesoption =mysqli_fetch_assoc($routessql)){?>
                    <option value="<?php echo $routesoption['route_id'];?>">
                        <?php echo $routesoption['route_name'];?>
                    </option>
                    <?php } ?>
                </select>
                <button class="btn">ADD BUS</button>
                
                </form>
            </div>
            <div id="editcontentbox" class="content31">
                <button class="hidebtn" onclick="hidecontent()" >Hide</button>
                <form action="bus.php" method="post">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="bus_id1" value="<?php echo $editbus['bus_id'];?>" >
                <input type="text" name="bus_number1" placeholder="Bus Number" value="<?php echo $editbus['bus_number'];?>" required>
                <input type="number" name="capacity1" placeholder="Capacity" value="<?php echo $editbus['capacity'];?>" required>
                <select name="route_id1">
                <?php
                while($routesoption2 = mysqli_fetch_assoc($routessql2)){
                $selected = ($routesoption2['route_id'] == $editbus['route_id']) ? "selected" : "";
                ?>
                <option value="<?php echo $routesoption2['route_id']; ?>" <?php echo $selected; ?>>
                  <?php echo $routesoption2['route_name']; ?>
                </option>
                <?php } ?>
                </select>
                <select name="status1">
                <option value="functioning" <?php if($editbus['status'] == "functioning") echo "selected"; ?>>
                Functioning
                </option>
                <option value="in maintenance" <?php if($editbus['status'] == "in maintenance") echo "selected"; ?>>
                Maintenance
                </option>
                </select>
                <button class="btn">Edit BUS</button>
                </form>
            </div>
            <div class="content4">
                <?php 
                while($allbuses=mysqli_fetch_assoc($sql1)){
                ?>
                <div class="buscard">
                    <div class="buscardp1">
                        <img src="img/bus card.PNG" alt="">
                        <h2><?php echo $allbuses['bus_number'];?></h2>
                    </div>
                    <hr>
                    <h4>Capacity: <?php echo $allbuses['capacity'];?></h4>
                    <h4>Status: <?php echo $allbuses['status'];?></h4>
                    <h4>Route: <?php echo $allbuses['route_name'];?></h4>
                    <button id="edit" onclick="editbus(<?php echo $allbuses['bus_id']; ?>)">
                        <i class="fa-solid fa-pen"></i> Edit
                    </button>
                    <button id="delete" onclick="deletebus(<?php echo $allbuses['bus_id']; ?>)">
                        <i class="fa-solid fa-trash-can"></i> Delete
                    </button>
                </div>
                <?php } ?>
            </div>
            
            

        </div>

    </div>
    <script src="dashboard.js"></script>
    <script src="bus.js"></script>
    <script src="logout.js"></script>
</body>
</html>