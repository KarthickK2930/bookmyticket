<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Cities</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 50px auto;
            width: 80%;
            max-width: 600px;
            padding: 20px;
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
        <h2 align="center"><font color=Maroon>ADD CITIES</font></h2>
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" enctype="multipart/form-data">
            <label for="cityname">City Name:</label>
            <input type="text" id="cityname" name="cityname" required>
            <label for="imagefile">City Image:</label>
            <input type="file" id="imagefile" name="imagefile" required ><br><br>
            <button type="submit" name="submit">Add City</button>
        </form>
    </div>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $result = "CREATE TABLE IF NOT EXISTS cities (
            id int(11) NOT NULL AUTO_INCREMENT,
            cityname varchar(255) NOT NULL,
            imagefilename varchar(255) NOT NULL,
            PRIMARY KEY (id)
        )";
        if (!$conn->query($result)) {
            echo "Error creating table: " . $conn->error;
        }

        $cityname = $_POST['cityname'];
        $image = $_FILES['imagefile']['name'];
        $target1 = "cities/cimages/" . basename($image);
        $cname="";
        $res = $conn->query("SELECT cityname FROM Cities WHERE cityname='$cityname'");
        while($row=$res->fetch_assoc()) {
            $cname=$row['cityname'];
            if($cityname==$cname) {
                $res=false;
                break;
            }
        }
        if($res) {
            $result = "INSERT INTO cities (cityname, imagefilename) VALUES ('$cityname', '$image')";
            if ($conn->query($result) == true) {
                if (move_uploaded_file($_FILES['imagefile']['tmp_name'], $target1)) {
                    echo "<script>alert('City Added successfully'); window.location='aedcity.php';</script>";
                } else {
                    echo "Failed to move uploaded file.";
                }
            } else {
                echo "Error: " . $result . "<br>" . $conn->error;
            }
        } else {
            echo "<script>alert('City already exists'); window.location='c1.html';</script>";
        }
        $conn->close();
    }
    ?>
</body>
</html>
