<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "bookmyticket");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$mid=$_GET['mid'];
$result="DELETE FROM tmovie WHERE movieid='$mid'";
if($conn->query($result)==true)
{
    echo "<script>alert('Movie deleted successfully'); window.location='viewmovie.php';</script>";
}
?>