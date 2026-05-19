<?php
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $tid=$_SESSION['tid'];
    $movieid = $_POST['movie'];
    $screenid = $_POST['screen'];
    $showtimes = $_POST['stime'];
    $startdate = $_POST['startdate'];

    foreach($showtimes as $st){
        $result="INSERT INTO tshows(showtimeid,theatreid,movieid,startdate,status,rstatus) VALUES ('$st','$tid','$movieid','$startdate','1','0')";
    }
    if ($conn->query($result) == true) {
        echo "<script>alert('Added successfully'); window.location='addshow1.php';</script>";
    }    
    else {
        echo "Error: " . $result . "<br>" . $conn->error;
    }
?>