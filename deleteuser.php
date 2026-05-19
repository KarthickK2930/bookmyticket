<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Users</title>
<style>
  
</style>
</head>
<body>
    <?php
        $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
        $userid=$_POST['delete'];
        $del=$conn->query("DELETE FROM users WHERE id='$userid'");
        if($del == true) {
            echo "<script>alert('User deleted successfully'); window.location='viewusersdetails.php';</script>";
        } 
        else {
            echo "<script>alert('Error deleting record: " . $conn->error . "'); window.location='viewusersdetails.php';</script>";
    
        }
    ?>
</body>
</html>
