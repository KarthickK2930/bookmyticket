<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }

        table {
            width: 75%; /* Adjust the width as needed */
            margin: 20px auto; /* Center the table horizontally */
            margin-left: 20%; /* Offset the table to the left */
            border-collapse: collapse;
        }



        th, td {
            padding: 8px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .goback-button {
            display: block;
            margin: 20px auto; /* Center the button */
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .goback-button:hover {
            background-color: #0056b3;
        }
        .error-message {
            background-color: #f8d7da; /* Red background color */
            color: #721c24; /* Dark red text color */
            padding: 10px; /* Add padding to the message */
            border: 1px solid #f5c6cb; /* Border around the message */
            border-radius: 4px; /* Rounded corners */
            margin: 10px auto; 
            margin-left:20%;/* Center the message horizontally */
            width: 75%; /* Adjust the width as needed */
            text-align: center; /* Center the text */
        }

    </style>
</head>
<body>
    <?php include('thome.php') ?>
    <h1>View Booking</h1>

    <?php
    // Check if screen and show values are received
    if (isset($_POST['screen']) && isset($_POST['show'])) {
        $screenId = $_POST['screen'];
        $showTime = $_POST['show'];

        $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Fetching showtimeid
        $result1 = $conn->query("SELECT * FROM showtime WHERE screenid='$screenId' AND starttime='$showTime'");
        if ($result1->num_rows > 0) {
            while ($row = $result1->fetch_assoc()) {
                $stid = $row['showtimeid'];
            }

            // Fetching showid
            $result2 = $conn->query("SELECT * FROM tshows WHERE showtimeid='$stid'");
            if ($result2->num_rows > 0) {
                while ($row = $result2->fetch_assoc()) {
                    $showid = $row['showid'];
                }

                // Fetching ticket details
                $t = $conn->query("SELECT * FROM tickets WHERE showid='$showid' AND ticketdate=CURDATE()");
                if ($t->num_rows > 0) {
                    echo "<table>";
                    echo "<tr><th>Ticket ID</th>
                    <th>Name</th>
                    <th>BMT ID</th>
                    <th>No. of Tickets</th>
                    <th>Booking Seats</th></tr>";
                    while ($ticket = $t->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $ticket['ticketid'] . "</td>";
                        echo "<td>" . $ticket['name'] . "</td>";
                        echo "<td>" . $ticket['bmtid'] . "</td>";
                        echo "<td>" . $ticket['notickets'] . "</td>";
                        echo "<td>" . $ticket['seats'] . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<div class='error-message'>No tickets found for the selected show.</div>";
                }
            } else {
                echo "<div class='error-message'>No shows found for the selected showtime.</div>";
            }
        } else {
            echo "<div class='error-message'>No showtime found for the selected time.</div>";
        }
    } else {
        echo "<div class='error-message'>No screen or show selected.</div>";
    }
    ?>

    <button class="goback-button" onclick="history.go(-1)">Go Back</button>
</body>
</html>
