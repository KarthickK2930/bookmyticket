<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Side Navigation Bar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .sidenav {
            height: 100%;
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #ffff00;
            padding-top: 20px;
            overflow-y: auto;
            color: #000000;
        }

        .sidenav h3 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 30px;
        }

        .sidenav a {
            display: block;
            padding: 25px 50px;
            text-decoration: none;
            color: #000000;
            transition: background-color 0.3s;
        }

        .sidenav a i {
            margin-right: 10px;
        }

        .sidenav a:hover {
            background-color: #555;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
        }
    </style>
</head>
<body>
    <?php 
        session_start();
        // Redirect if user is not logged in
        // if (!isset($_SESSION['uid'])) {
        //     header("Location: l2.php");
        //     exit();
        // }

        $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $tid = $_SESSION['tid'];
        $tdetails = $conn->query("SELECT * FROM theatres WHERE theatreid='$tid'");
        $tdata = mysqli_fetch_all($tdetails, MYSQLI_ASSOC);
    ?>
<div class="sidenav">
        <?php 
            foreach($tdata as $row): ?>
            <h3><?php echo $row['theatrename']?></h3>
            <?php endforeach;?>
            <a href="home.php"><i class="fas fa-home"></i>Home</a>
            <a href="addmovie.php"><i class="fas fa-film"></i>Add Movie</a>
            <a href="viewmovie.php"><i class="fas fa-eye"></i>View Movie</a>
            <a href="addshow1.php"><i class="fas fa-plus"></i>Add Show</a>
            <!-- <a href="todayshow.php"><i class="fas fa-calendar-day"></i>Today Shows</a> -->
            <a href="viewbook1.php"><i class="fas fa-book"></i>Today Booking</a>
            <a href="viewshow.php"><i class="fas fa-search"></i>View Show</a>
            <a href="tprofile.php"><i class="fas fa-building"></i>Theatre Details</a>
            <a href="tlogout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>
</body>
</html>
