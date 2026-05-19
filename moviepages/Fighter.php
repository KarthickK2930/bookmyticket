<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chennai</title>
    <style>
        /* Your CSS styles */
        .body{
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
        }
        .header {
            width:auto;
            padding: 10px;
            text-align: center;
            background: #ffff00;
            color: black;
            font-size: 30px;
            border-radius: 5px;
        }
        .im1{
            position: relative;
            margin-top:3%;
            left:42%;
        }
        .container{
            position: relative;
            margin-top:-270px;
            margin-left:50px;
            font-weight:bold;
            font-size:25px;
        }
        .date{
            width:98%;
            background-color:#D3D3D3;
            border-radius:5px;
            padding:1%;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MOVIES THEATRES IN MUMBAI</h1>
    </div>
    <img class="im1" src="/trailerimg/fightertrailer">
    <?php
        $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Fetch movies data from the database
        $result = $conn->query("SELECT moviename, duration, languages ,years FROM movie WHERE moviename='Fighter'");
        if (!$result) {
            die("Query failed: " . mysqli_error($conn));
        }
        // Fetch all rows from the result as an associative array
        $moviesData = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $conn->close();
    ?>
    <div class="container">
        <?php foreach($moviesData as $row): ?>
            <div class="movie">
                <h1><?php echo $row['moviename']; ?></h1>
                <p>Duration: <?php echo $row['duration']; ?></p>
                <p>Language: <?php echo $row['languages']; ?></p>
                <p>Year: <?php echo $row['years']; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    <div class="date">
            <h1>DATE</h1>
    </div>
</body>
</html>
