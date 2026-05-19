<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Cities</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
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
        input[type="text"],
        input[type="file"] {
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
        <h2 align="center"><font color=Maroon>EDIT CITIES</font></h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <label for="cityname">City Name:</label>
            <input type="text" id="cityname" name="cityname" required>
            <label for="imagename">City Image:</label>
            <input type="file" id="imagefile" name="imagefile"><br><br>
            <button type="submit" name="submit">Update</button>
        </form>
    </div>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $cityname = $_POST['cityname'];
        $image = $_FILES['imagefile']['name'];
        $target2 = "cities/cimages/" . basename($image);

    if($image!=''){
        $result = "UPDATE cities SET imagefilename='$image' WHERE cityname='$cityname'";
        if ($conn->query($result) == true) {
            if (move_uploaded_file($_FILES['imagefile']['tmp_name'], $target2)) {
                echo"<script>alert('City updated successfully'); window.location='aedcity.php';</script>";
            } else {
                echo "Error moving uploaded file.";
            }
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
    $conn->close();
    }
?>

</body>
</html>
