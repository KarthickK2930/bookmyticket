<?php
    session_start();

    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    extract($_GET);
    $result="DELETE FROM tshows  WHERE showid='$id'";

    if($conn->query($result) === TRUE) {
        $resetid= "ALTER TABLE tshows AUTO_INCREMENT = 1";
        if($conn->query($resetid) === TRUE) {
            echo "<script>alert('Show Stopped successfully'); window.location='viewshow.php';</script>";
        } else {
            echo "<script>alert('Error resetting auto-increment ID: " . $conn->error . "'); window.location='viewshow.php';</script>";
        }
    } 
    else {
        echo "<script>alert('Error deleting record: " . $conn->error . "'); window.location='viewshow.php';</script>";
    }
?>