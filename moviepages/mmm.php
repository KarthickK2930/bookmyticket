<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chennai</title>
    <style>
        /* Global styles */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header styles */
        .header {
            background-color: #ffff00;
            padding: 20px 0;
            text-align: center;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 36px;
            color: #333;
        }

        /* Movie container styles */
        .movie-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .movie {
            background-color: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 5px;
            flex-basis: calc(50% - 20px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .movie h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .movie p {
            margin-bottom: 5px;
        }

        /* Showtimes container styles */
        .showtimes-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .showtimes-container h2 {
            font-size: 24px;
            margin-bottom: 20px;
        }
        .showtimes-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .showtimes-table th, .showtimes-table td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        .showtimes-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        /* Button styles */
        .btn {
            padding: 8px 16px;
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>MOVIES THEATRES IN CHENNAI</h1>
        </div>
        <div class="movie-container">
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
            foreach ($moviesData as $row) :
            ?>
                <div class="movie">
                    <h2><?php echo $row['moviename']; ?></h2>
                    <p>Duration: <?php echo $row['duration']; ?></p>
                    <p>Language: <?php echo $row['languages']; ?></p>
                    <p>Year: <?php echo $row['years']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="showtimes-container">
            <h2>Available Shows</h2>
            <table class="showtimes-table">
                <thead>
                    <tr>
                        <th>Theatre</th>
                        <th>Show Timings</th>
                    </tr>
                </thead>
                <tbody>
                <?php
// Fetching available shows
$s = mysqli_query($conn, "SELECT DISTINCT theatreid from tshows where movieid='1'");
if (!$s) {
    die("Query failed: " . mysqli_error($conn));
}

// Fetch and store all showtimes for each theater in an array
$showtimes = array();
while ($shw = mysqli_fetch_array($s)) {
    $theatre_id = $shw['theatreid'];
    $showtimes[$theatre_id] = array();

    // Query to fetch showtimes for this theater
    $tr = mysqli_query($conn, "SELECT * FROM tshows WHERE movieid='1' and theatreid='$theatre_id'");
    if (!$tr) {
        die("Query failed: " . mysqli_error($conn));
    }

    // Fetch and store showtimes for this theater
    while ($shh = mysqli_fetch_array($tr)) {
        $showtime_id = $shh['showtimeid'];

        // Query to fetch showtime details
        $ttm = mysqli_query($conn, "SELECT * FROM showtime WHERE showtimeid='$showtime_id'");
        if (!$ttm) {
            die("Query failed: " . mysqli_error($conn));
        }
        $ttme = mysqli_fetch_array($ttm);

        // Store showtime details in the showtimes array
        $showtimes[$theatre_id][] = array(
            'showid' => $shh['showid'],
            'starttime' => date('h:i A', strtotime($ttme['starttime']))
        );
    }
}
?>

<!-- Display theater showtimes -->
<?php foreach ($showtimes as $theatre_id => $theatre_showtimes) : ?>
    <tr>
        <td><?php echo $theatre_id; ?></td>
        <td>
            <?php foreach ($theatre_showtimes as $showtime) : ?>
                <a href="booking.php?show=<?php echo $showtime['showid']; ?>&theatre=<?php echo $theatre_id; ?>" class="btn"><?php echo $showtime['starttime']; ?></a>
            <?php endforeach; ?>
        </td>
    </tr>
<?php endforeach; ?>

                </tbody>
            </table>
        </div>
        <?php
        $conn->close();
        ?>
    </div>
</body>
</html>
