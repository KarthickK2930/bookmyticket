<?php include('thome.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movies</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            /* background-color: #f0f0f0; */
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 10px auto;
            width: 80%;
            max-width: 600px;
            /* background-color: #fff; */
            padding: 20px;
            /* border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"] {
            width: calc(100% - 12px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button[type="submit"] {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            width: 101%;
            /* margin-left: 40%; */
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
        <h2 align="center"><font color=Maroon>ADD SCREENS</font></h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <label for="screenname">Screen Name:</label>
            <input type="text" id="screenname" name="screenname" required>
            <label for="seats">Seats:</label>
            <input type="text" id="seats" name="seats" required>
            <label for="charge">Price:</label>
            <input type="text" id="charge" name="price" required>
            <button type="submit" name="as">Add</button>
        </form>
        
    </div>

<?php
    
        
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tid = $_SESSION['tid'];
        $screenname = $_POST['screenname'];
        $seats = $_POST['seats'];
        $price = $_POST['price'];
        
        $result = "INSERT INTO screens (theatreid,screenname,seats,price) VALUES ('$tid','$screenname', '$seats', '$price')";
        
        if ($conn->query($result) == true) {
               echo "<script>alert('Added successfully'); window.location='tprofile.php';</script>";
        }    
        else {
            echo "Error: " . $result . "<br>" . $conn->error;
        }
    }

    $conn->close();
?>
</body>
</html>
