<?php include('thome.php') ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Shows</title>
    <style>
        /* Table Styles */

        body{
            margin: 0;
            padding: 0;
            background-color:#f3f4f6;
        }
        h2{
            margin:50px auto;
        }
        .table {
            width: 90%;
            margin-left:135px;
            margin-bottom: 1rem;
            background-color: #f3f4f6;
            border-radius: 0.25rem;
            border-collapse: collapse;
        }

        .table th, .table td {
            padding: 0.75rem;
            vertical-align: top;
            text-align:center;
            border-top: 1px solid #dee2e6;
        }

        .table thead th {
            
            border-bottom: 2px solid #dee2e6;
            background-color: #343a40;
            color: #ffffff;
        }

        /* Alternate row color */
        .table tbody tr:nth-child(even) {
            background-color: #e2e6ea;
        }

        /* Buttons */
        .btn {
            padding: 0.375rem 0.75rem;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-danger {
            color: #fff;
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-success {
            color: #fff;
            background-color: #ff0000;
            
        }

        .btn-success:hover {
            background-color: #000000;

        }

        .btn-warning {
            color: #212529;
            background-color: #ffc107;
            
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }
        .h{
            margin-left:50%;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2 class="h">AVAILABLE SHOWS</h2>
                <?php
                // Your PHP code here
                $theatreId = $_SESSION['tid'];

                // Fetching showtime IDs
                $showtimeQuery = "SELECT showtimeid FROM showtime WHERE screenid IN (SELECT screenid FROM screens WHERE theatreid='$theatreId')";
                $showtimeResult = mysqli_query($conn, $showtimeQuery);

                // Fetching shows based on showtime IDs
                $showQuery = "SELECT * FROM tshows WHERE showtimeid IN (SELECT showtimeid FROM ($showtimeQuery) AS subquery) AND status='1'";
                $showResult = mysqli_query($conn, $showQuery);


                if (mysqli_num_rows($showResult)) {
                ?>
                    <div class="table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th class="c1">Sl.no</th>
                                    <th class="c2">Screen</th>
                                    <th class="c3">Show Time</th>
                                    <th class="c4">Movie</th>
                                    <th class="c5">Options</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sl = 1;
                                while ($shows = mysqli_fetch_array($showResult)) {
                                    // Fetching showtime details
                                    $showtimeId = $shows['showtimeid'];
                                    $showtimeQuery = "SELECT * FROM showtime WHERE showtimeid='$showtimeId'";
                                    $showtimeResult = mysqli_query($conn, $showtimeQuery);
                                    $showTime = mysqli_fetch_array($showtimeResult);
    
                                    // Fetching screen details
                                    $screenId = $showTime['screenid'];
                                    $screenQuery = "SELECT * FROM screens WHERE screenid='$screenId'";
                                    $screenResult = mysqli_query($conn, $screenQuery);
                                    $screen = mysqli_fetch_array($screenResult);
    
                                    // Fetching movie details
                                    $movieId = $shows['movieid'];
                                    $movieQuery = "SELECT * FROM movie WHERE movieid='$movieId'";
                                    $movieResult = mysqli_query($conn, $movieQuery);
                                    $movie = mysqli_fetch_array($movieResult);
                                ?>
                                    <tr>
                                        <td><?php echo $sl; ?></td>
                                        <td><?php echo $screen['screenname']; ?></td>
                                        <td><?php echo date('h:i A', strtotime($showTime['starttime'])) . " ( " . $showTime['showname'] . " Show )"; ?></td>
                                        <td><?php echo $movie['moviename']; ?></td>
                                        <td>
                                            <a href="stopshow.php?id=<?php echo $shows['showid']; ?>" class="btn btn-warning">Stop Show</a>
                                        </td>
                                    </tr>
                                <?php
                                    $sl++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                <?php
                } else {
                ?>
                    <h3>No Shows Added</h3>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>
