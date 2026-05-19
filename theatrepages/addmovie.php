<?php include('thome.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movies</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 10px 550px;
            width: 80%;
            max-width: 600px;
            padding: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="date"], select {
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
    <h1 align="center"><font color=black>ADD MOVIES</font></h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="movie">Select Movie:</label>
        <select name="moviename" id="movie" required>
            <option value="">Select Movie</option>
            <?php
            $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }
            $city = $conn->query("SELECT * FROM theatres WHERE theatreid='$tid'");
            while ($row = $city->fetch_assoc()) {
                $cityname = $row['place'];
            }
            $movieQuery = $conn->query("SELECT * FROM movie WHERE city='$cityname'");
            if ($movieQuery->num_rows > 0) {
                while ($row = $movieQuery->fetch_assoc()) {
                    echo "<option value='" . $row["moviename"] . "'>" . $row["moviename"] . "</option>";
                }
            } else {
                echo "<option value='' disabled>No movies available</option>";
            }
            ?>
        </select>
        <label for="date">Release Date:</label>
        <input type="date" id="date" name="date" required>
        <button type="submit">Add Movie</button>
    </form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    $tid = $_SESSION['tid'];
    $moviename = $_POST['moviename'];
    $date = $_POST['date'];
    $movieQuery = $conn->query("SELECT * FROM movie WHERE moviename='$moviename'");
    if ($movieQuery->num_rows > 0) {
        while ($row = $movieQuery->fetch_assoc()) {
            $mid = $row['movieid'];
        }
        $result = "INSERT INTO tmovie (movieid, theatreid, moviename, releasedate) VALUES ('$mid', '$tid', '$moviename', '$date')";
        
        if ($conn->query($result) === TRUE) {
            echo "<script>alert('Movie Added successfully'); window.location='addmovie.php';</script>";
        } else {
            echo "Error: " . $result . "<br>" . $conn->error;
        }
    } else {
        echo "<script>alert('Selected movie not found. Please try again.');</script>";
    }

    $conn->close();
}
?>
</body>
</html>
