<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chennai</title>
    <style>
        /* Your CSS styles */
        /* CSS styles remain unchanged */
        body{
            margin: 0;
            padding: 0;
            background-color:white;
            font-family: Arial, sans-serif; /* Adding a generic font family */
        }
        .header {
            width: auto;
            padding: 10px;
            text-align: center;
            background: #ffff00;
            color: black;
            font-size: 30px;
            border-radius: 5px;
        }
        .im1 {
            position: relative;
            margin-top: 2%;
            left: 40%;
        }
        .container {
            position: relative;
            margin-top: -19%;
            margin-left: 50px;
            font-weight: bold;
            font-size: 25px;
            
        }
        .date {
            width: 98%;
            background-color: #C0C0C0;
            border-radius: 5px;
            margin-top: 2%;
            padding: 15px;
            display: flex;
            align-items: center;
        }
        .vertical-label {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            white-space: nowrap;
            background-color: grey;
            color: #fff;
            padding: 5px;
            font-weight: normal;
            font-family: 'Courier New', Courier, monospace;
            border-radius: 3px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
            margin-left: -5px;
        }
        button[type="submit"] {
            padding: 6px 16px;
            background-color: black;
            color: #fff;
            border: none;
            margin-left: 10px;
            border-radius: 3px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
        table {
            border-collapse: collapse;
            margin-top: 10px;
            width: 100%;
            height:200px;
            font-family: Inter, sans-serif;
            font-weight:800;
            line-height: 20px;
            letter-spacing: -.08px;
            font-size: 18px;
        }
        table, td {
            border: 1px solid black;
            padding: 10px;
            text-align:center;
        }
        td h3 {
            margin: 0; /* Removing default margin */
        }
        h3{
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            margin-inline-start: -1000px;
        }

        .booking-btn {
            padding: 6px;
            border-radius: 8px;
            border:1px solid black;
            align-items: center;
            width: 15%;
            height:30%;
            font-family: Inter, sans-serif;
            font-size: 14px;
            font-weight: 800;
            line-height: 20px;
            letter-spacing: -.08px;
            justify-content: center;
            color:black; 
        }
        .booking-btn:hover {
            background-color: white; /* Lime Green on hover */
            color: #21c179; /* Light Green on hover */
        }

        
        .sn {
            margin: 0;
        }

        .a1{
            margin-bottom:1%;
            width:100%;   
            
        }
        .tw1{
            width:30%;
            font-weight:800;
        }
        .tw2{
            width:70%;
        }
    </style>
</head>
<body>
    <?php
        $conn = mysqli_connect("localhost", "root", "", "bmt");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
        $movieId="";
        if(isset($_GET['movieid'])) {
            // Retrieve the movie ID from the URL parameter
            $movieId = $_GET['movieid'];}
            $d1 = ""; // Initialize $d1 variable
            if(isset($_GET['date'])) {
                // If 'date' parameter is set, assign its value to $d1
                $d1 = $_GET['date'];
            } 
        // Fetch movies data from the database
        $result = $conn->query("SELECT moviename, duration, languages ,years,city,timg FROM movie WHERE movieid='$movieId'");
        if (!$result) {
            die("Query failed: " . mysqli_error($conn));
        }
        $m1="";
        // Fetch all rows from the result as an associative array
        $moviesData = mysqli_fetch_all($result, MYSQLI_ASSOC);
    ?>
    
        <?php foreach($moviesData as $row): $c=$row['city']; ?>
            <div class="header">
        <h1>MOVIES THEATRES IN <?php echo strtoupper($c); ?> </h1>
        </div>
        <img class="im1" src="trailerimg/<?php echo $row['timg']; ?>" />

            <div class="container">
            <div class="movie">
                
                <h1><?php echo $m1=$row['moviename']; ?></h1>
                <p>Duration: <?php echo $row['duration']; ?> Minutes</p>
                <p>Language: <?php echo $row['languages']; ?></p>
                <p>Year: <?php echo $row['years']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="date">
    <?php
    $currentMonth = date('m');
    $daysInCurrentMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, date('Y'));
    $labelDisplayed = false;

    for ($i = 0; $i < 10; $i++) {
        $date = date('Y-m-d', strtotime("+$i days"));
        $monthLabel = ($i < $daysInCurrentMonth) ? date('M', strtotime("+$i days")) : date('M', strtotime("+$i days", strtotime("first day of next month")));

        // Display the month label only once at the beginning of each month
        if (!$labelDisplayed && $monthLabel === date('M')) {
            echo '<div class="vertical-label">' . $monthLabel . '</div>';
            $labelDisplayed = true; // Set the flag to true once the label is displayed for the current month
        } elseif ($monthLabel !== date('M')) {
            // Reset the flag if the month changes
            $labelDisplayed = false;
        }
    ?>
    <a href="movie.php?movieid=<?php echo $movieId; ?>&date=<?php echo $date; ?>">
        <button class="bd" type="submit"><?php echo date('d', strtotime("+$i days")); echo"<br>";?><?php echo date('D', strtotime("+$i days")); ?></button>
    </a>
    <?php } ?>
</div>
    <?php
    $result1 = $conn->query("SELECT movieid,theatreid,moviename from tmovie WHERE moviename='$m1'");
    if (!$result1) {
        die("Query failed: " . mysqli_error($conn));
    }
    while ($row = $result1->fetch_assoc()) {
        $mid = $row['movieid'];
        $tid = $row['theatreid'];
        $m2 = $row['moviename'];

        if ($m1 == $m2) {
            $tres1 = $conn->query("SELECT theatrename,address,place from theatres WHERE theatreid='$tid'");
            if (!$tres1) {
                die("Query failed: " . mysqli_error($conn));
            }
            $tdata = mysqli_fetch_all($tres1, MYSQLI_ASSOC);
            foreach ($tdata as $theatre):
                echo "<table class=a1><tr>"; // Open table row
                ?>
                <td class="tw1">
                    <h3><?php echo $theatre['theatrename']; ?></h3>
                    <h3><?php echo $theatre['address']; ?></h3>
                    <h3><?php echo $theatre['place']; ?></h3>
                </td>
                <td class="tw2"> <!-- Second table data cell -->
                <?php
                $sshow = $conn->query("SELECT * FROM tshows WHERE movieid='$mid' and theatreid='$tid'");
                if (!$sshow) {
                    die("Query failed: " . mysqli_error($conn));
                }
                $count = 0; // Initialize count
                $stid="";
                while ($showtime = mysqli_fetch_array($sshow)) {
                    $stid=$showtime['showtimeid'];
                    $time1 = $conn->query("SELECT * FROM showtime WHERE showtimeid='$stid'");
                    $time2 = mysqli_fetch_array($time1);
                    $sid=$time2['screenid'];
                    $screenname=$conn->query("SELECT * FROM screens WHERE screenid='$sid'");
                    while($sname = $screenname->fetch_assoc()){ $name=$sname['screenname']; }
                    
                    // Output button
                    ?>
                    <button class="booking-btn" onclick="window.location.href='booking.php?show=<?php echo $showtime['showid'];?>&showtime=<?php echo $stid;?>&movie=<?php echo $showtime['movieid'];?>&theatre=<?php echo $showtime['theatreid'];?>&screen=<?php echo $sid;?>&date=<?php echo $d1 != '' ? $d1 : date('Y-m-d'); ?>'">
                        <?php echo date('h:i A', strtotime($time2['starttime']));?>
                        <h4 class="sn"><?php echo $name ?></h4>
                    </button>
                    <?php
                    $count++; // Increment count
                    if ($count % 4 == 0) { // If count reaches 4, close current row and open a new one
                        echo "<br><br>";
                    }
                }
                ?>
                </td>
                <?php
            endforeach;
            echo "</tr></table>"; // Close table row and table
        }
    }
    $conn->close(); 
    ?>
    <img src="images/timg/d.jpeg" alt="Additional Image" width="1465px">
</body>
</html>
