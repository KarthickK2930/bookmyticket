<?php
$conn = mysqli_connect("localhost", "root", "", "bookmyticket");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['delete'])) {
    $id = $_POST['delete'];
    $del = "DELETE FROM movie WHERE movieid='$id'";
    if($conn->query($del) === TRUE) {
        $resetid= "ALTER TABLE movie AUTO_INCREMENT = 1";
        if($conn->query($resetid) === TRUE) {
            echo "<script>alert('Movie deleted successfully'); window.location='aedmovies.php';</script>";
        } else {
            echo "<script>alert('Error resetting auto-increment ID: " . $conn->error . "'); window.location='aedmovies.php';</script>";
        }
    } 
    else {
        echo "<script>alert('Error deleting record: " . $conn->error . "'); window.location='aedmovies.php';</script>";
    }
} 
else {
    echo "<script>alert('Invalid request'); window.location='aedmovies.php';</script>";
}

$conn->close();
?>
