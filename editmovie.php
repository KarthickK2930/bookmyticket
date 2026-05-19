<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Movies</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 30px auto;
            width: 80%;
            max-width: 600px;
            padding: 20px;
        }
        label {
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
        <h2 align="center"><font color=Maroon>EDIT MOVIES</font></h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <label for="moviename">Movie Name:</label>
            <input type="text" id="moviename" name="moviename" required>
            <label for="duration">Duration:</label>
            <input type="text" id="duration" name="duration">
            <label for="language">Language:</label>
            <input type="text" id="language" name="language">
            <label for="year">Year:</label>
            <input type="text" id="year" name="year">
            <label for="city">City:</label>
            <input type="text" id="city" name="city">
            <label for="poster">Poster:</label>
            <input type="file" id="poster" name="poster"><br><br>
            <label for="poster">Trailer:</label>
            <input type="file" id="timg" name="timg" required><br><br>
            <button type="submit" name="submit">Update</button>
        </form>
        
    </div>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $moviename = $_POST['moviename'];
    $duration = $_POST['duration'];
    $language = $_POST['language'];
    $year = $_POST['year'];
    $city = $_POST['city'];
    $poster = $_FILES['poster']['name'];
    $trailer = $_FILES['timg']['name'];
    $target1 = "movieimages/" . basename($poster);
    $target2 = "trailerimg/" . basename($trailer);
    if($duration!=''){
        $result = "UPDATE movie SET  duration='$duration' WHERE moviename='$moviename'";
        if ($conn->query($result) == true) {
            echo"<script>alert('Data updated successfully'); window.location='aedmovies.php';</script>";
        }
        else{
            echo "Error updating record: " . $conn->error;
        }
    }
    if($language!=''){
        $result = "UPDATE movie SET   languages='$language' WHERE moviename='$moviename'";
        if ($conn->query($result) == true) {
            echo"<script>alert('Data updated successfully'); window.location='aedmovies.php';</script>";
        }
        else{
            echo "Error updating record: " . $conn->error;
        }
    }
    if($year!=''){
        $result = "UPDATE movie SET years='$year' WHERE moviename='$moviename'";
        if ($conn->query($result) == true) {
            echo"<script>alert('Data updated successfully'); window.location='aedmovies.php';</script>";
        }
        else{
            echo "Error updating record: " . $conn->error;
        }

    }
    if($city!=''){
        $result = "UPDATE movie SET   city='$city' WHERE moviename='$moviename'";
        if ($conn->query($result) == true) {
            echo"<script>alert('Data updated successfully'); window.location='aedmovies.php';</script>";
        }
        else{
            echo "Error updating record: " . $conn->error;
        }
    }
    if($poster!=''){
        $result = "UPDATE movie SET  poster='$poster' WHERE moviename='$moviename'";
        if ($conn->query($result) == true) {
            if (move_uploaded_file($_FILES['poster']['tmp_name'], $target1)) {
                echo"<script>alert('Data updated successfully'); window.location='aedmovies.php';</script>";
            } else {
                echo "Error moving uploaded file.";
            }
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
    if($trailer!=''){
        $result = "UPDATE movie SET  timg='$trailer' WHERE moviename='$moviename'";
        if ($conn->query($result) == true) {
            if (move_uploaded_file($_FILES['timg']['tmp_name'], $target2)) {
                echo"<script>alert('Data updated successfully'); window.location='aedmovies.php';</script>";
            } else {
                echo "Error moving uploaded file.";
            }
        } else {
            echo "Error updating record: " . $conn->error;
        }
    }
    // $result = "UPDATE movie SET  duration='$duration', languages='$language', years='$year', city='$city', poster='$poster' WHERE moviename='$moviename'";
    
    


    }

    $conn->close();
    ?>
</body>
</html>
