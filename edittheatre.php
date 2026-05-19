<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Theater</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 10px auto;
            width: 80%;
            max-width: 600px;
            padding: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"] {
            width: calc(100% - 12px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="file"] {
            margin-top: 10px;
        }
        button[type="submit"] {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            width: 101%;
            border-radius: 4px;
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 align="center">UPDATE THEATRES</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <label for="theatrename">Theater Name:</label>
            <input type="text" id="theatrename" name="theatrename" required>
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" >
            <label for="place">Place:</label>
            <input type="text" id="place" name="place" >
            <label for="state">State:</label>
            <input type="text" id="state" name="state" >
            <label for="pincode">Pincode:</label>
            <input type="text" id="pincode" name="pincode" >
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" >
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" >
            <!-- <label for="theatreurl">Theatre Page:</label>
            <input type="file" id="theatreurl" name="theatreurl" ><br><br> -->
            <button type="submit" name="submit">Update</button>
        </form>
    </div>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tname = $_POST['theatrename'];
        $address = $_POST['address'];
        $p = $_POST['place'];
        $s = $_POST['state'];
        $pc = $_POST['pincode'];
        $un = $_POST['username'];
        $pw = $_POST['password'];
        $theatreurl = $_FILES['theatreurl']['name'];
        $target = "theatrepages/" . basename($theatreurl);
    
        if($address!=''){
            $result = "UPDATE theatres SET  address='$address' WHERE theatrename='$tname'";
            if ($conn->query($result) == true) {
                echo"<script>alert('Data updated successfully'); window.location='aedtheatre.php';</script>";
            }
            else{
                echo "Error updating record: " . $conn->error;
            }
        }
        if($p!=''){
            $result = "UPDATE theatres SET   place='$p' WHERE theatrename='$tname'";
            if ($conn->query($result) == true) {
                echo"<script>alert('Data updated successfully'); window.location='aedtheatre.php';</script>";
            }
            else{
                echo "Error updating record: " . $conn->error;
            }
        }
        if($s!=''){
            $result = "UPDATE theatres SET state='$s' WHERE theatrename='$tname'";
            if ($conn->query($result) == true) {
                echo"<script>alert('Data updated successfully'); window.location='aedtheatre.php';</script>";
            }
            else{
                echo "Error updating record: " . $conn->error;
            }
    
        }
        if($pc!=''){
            $result = "UPDATE theatres SET   pincode='$pc' WHERE theatrename='$tname'";
            if ($conn->query($result) == true) {
                echo"<script>alert('Data updated successfully'); window.location='aedtheatre.php';</script>";
            }
            else{
                echo "Error updating record: " . $conn->error;
            }
        }
        if($un!=''){
            $result = "UPDATE theatres SET  username='$un' WHERE theatrename='$tname'";
            if ($conn->query($result) == true) {
                echo"<script>alert('Data updated successfully'); window.location='aedtheatre.php';</script>";
            }
            else{
                echo "Error updating record: " . $conn->error;
            }
        }
        if($pw!=''){
            $result = "UPDATE theatres SET   password='$pw' WHERE theatrename='$tname'";
            if ($conn->query($result) == true) {
                echo"<script>alert('Data updated successfully'); window.location='aedtheatre.php';</script>";
            }
            else{
                echo "Error updating record: " . $conn->error;
            }
        }
        if($theatreurl!=''){
            $result = "UPDATE theatres SET  theatreurl='$theatreurl' WHERE theatrename='$tname'";
            if ($conn->query($result) == true) {
                if (move_uploaded_file($_FILES['theatreurl']['tmp_name'], $target)) {
                    echo"<script>alert('Data updated successfully'); window.location='aedtheatre.php';</script>";
                } else {
                    echo "Error moving uploaded file.";
                }
            } else {
                echo "Error updating record: " . $conn->error;
            }
        }
    }    
        $conn->close();
    
    ?>
    
</body>
</html>
