<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movies</title>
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
        <h2 align="center"><font color=Maroon>ADD MOVIES</font></h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <label for="moviename">Movie Name:</label>
            <input type="text" id="moviename" name="moviename" required>
            <label for="duration">Duration:</label>
            <input type="text" id="duration" name="duration" required>
            <label for="language">Language:</label>
            <input type="text" id="language" name="language" required>
            <label for="year">Year:</label>
            <input type="text" id="year" name="year" required>
            <label for="city">City:</label>
            <input type="text" id="city" name="city" required>
            <label for="poster">Poster:</label>
            <input type="file" id="poster" name="poster" required><br><br>
            <label for="poster">Trailer:</label>
            <input type="file" id="timg" name="timg" required><br><br>
            <button type="submit" name="submit">Add</button>
        </form>
    </div>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $result = "CREATE TABLE IF NOT EXISTS movie (
        id int(11) NOT NULL AUTO_INCREMENT,
        moviename varchar(255) NOT NULL,
        duration varchar(255) NOT NULL,
        languages varchar(255) NOT NULL,
        years varchar(255) NOT NULL,
        city varchar(255) NOT NULL,
        poster varchar(255) NOT NULL,
        timg varchar(255) NOT NULL,
        PRIMARY KEY (`id`)
    )";
    if (!$conn->query($result)) {
        echo "Error creating table: " . $conn->error;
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

        $result = "INSERT INTO movie (moviename, duration, languages, years, city, poster,timg) VALUES ('$moviename', '$duration', '$language', '$year', '$city', '$poster','$trailer' )";

        if ($conn->query($result) === true) {
            if (move_uploaded_file($_FILES['poster']['tmp_name'], $target1)) {
                if (move_uploaded_file($_FILES['timg']['tmp_name'], $target2)) {
                    echo "<script>alert('Movie added successfully'); window.location='aedmovies.php';</script>";
                } else {
                    echo "<script>alert('Failed to move uploaded trailer file');</script>";
                }
            } else {
                echo "<script>alert('Failed to move uploaded poster file');</script>";
            }
        } else {
            echo "Error: " . $result . "<br>" . $conn->error;
        }
    }

    $conn->close();
    ?>
</body>
</html>
