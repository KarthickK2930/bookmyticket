<?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $id = $_POST['delete'];
    $del = "DELETE FROM theatres WHERE theatreid='$id'";
    if($conn->query($del) === TRUE) {
        $resetid= "ALTER TABLE theatres AUTO_INCREMENT = 1";
        if($conn->query($resetid) === TRUE) {
            echo "<script>alert('Movie deleted successfully'); window.location='aedtheatre.php';</script>";
        } else {
            echo "<script>alert('Error resetting auto-increment ID: " . $conn->error . "'); window.location='aedtheatre.php';</script>";
        }
    } 
    else {
        echo "<script>alert('Error deleting record: " . $conn->error . "'); window.location='aedtheatre.php';</script>";
    }
$conn->close();
?>
