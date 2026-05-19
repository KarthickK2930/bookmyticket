<?php
    include('thome.php');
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
    $showname = $_POST['show'];
    $showtime = $_POST['showtime'];
    $screenid= $_POST['screenid'];
    $result = "INSERT INTO showtime (screenid,showname,starttime) VALUES ('$screenid','$showname', '$showtime')";
    
    if ($conn->query($result) == true) {
           echo "<script>alert('Added successfully'); window.location='tprofile.php';</script>";
    }    
    else {
        echo "Error: " . $result . "<br>" . $conn->error;
    }
    


$conn->close();
?>
