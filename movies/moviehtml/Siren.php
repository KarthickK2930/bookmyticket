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
            background-color:white;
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
            margin-top:2%;
            left:42%;
        }
        .container{
            position: relative;
            margin-top:-21%;
            margin-left:50px;
            font-weight:bold;
            font-size:25px;
        }
        .date{
            width:98%;
            background-color:#C0C0C0;
            border-radius:5px;
            margin-top:2%;
            padding:15px;
            display: flex; /* Use flexbox for layout */
            align-items: center; /* Center items vertically */
        }
        .vertical-label {
            writing-mode: vertical-rl; /* Sets vertical writing mode */
            text-orientation: mixed; /* Ensures text orientation is upright */
            white-space: nowrap; /* Prevents text from wrapping */
            background-color: grey; /* Light grey background */
            color: #fff; /* Dark grey text color */
            padding: 5px; /* Add padding for better readability */
            font-weight: normal; /* Make the text bold */
            font-family: 'Courier New', Courier, monospace;
            border-radius: 3px; /* Add slight border radius for a softer appearance */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5); /* Add a subtle shadow for depth */
            margin-left: -5px; /* Adjust position slightly */
        }
        button[type="submit"] {
            padding: 6px 16px;
            background-color: black;
            color: #fff;
            border: none;
            margin-left: 10px; /* Adjusted margin */
            border-radius: 3px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MOVIES THEATRES IN CHENNAI</h1>
    </div>
    <img class="im1" src="/trailerimg/sirentrailer">
    <?php
        $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Fetch movies data from the database
        $result = $conn->query("SELECT moviename, duration, languages ,years FROM movie WHERE moviename='Siren'");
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
        <div class="vertical-label">MAR</div>
        <button type="submit">Fri<br>8</button>
        <button type="submit">Sat<br>9</button>
        <button type="submit">Sun<br>10</button>
    </div>
</body>
</html>
