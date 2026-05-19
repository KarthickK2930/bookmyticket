<?php
$conn = mysqli_connect("localhost", "root", "", "bookmyticket");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['delete'])) {
    $id = $_POST['delete'];
    $del = "DELETE FROM cities WHERE cityid='$id'"; // Corrected column name to 'cityid'
    if($conn->query($del) === TRUE) {
        $resetid= "ALTER TABLE cities AUTO_INCREMENT = 1";
        if($conn->query($resetid) === TRUE) {
            echo "<script>alert('City deleted successfully'); window.location='aedcity.php';</script>";
        } else {
            echo "<script>alert('Error resetting auto-increment ID: " . $conn->error . "'); window.location='aedcity.php';</script>";
        }
    } 
    else {
        echo "<script>alert('Error deleting record: " . $conn->error . "'); window.location='aedcity.php';</script>";
    }
} 
else {
    echo "<script>alert('Invalid request'); window.location='aedcity.php';</script>";
}

$conn->close();
?>
