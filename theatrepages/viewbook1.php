<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Booking</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        .container {
            margin: 50px 550px;
            width: 80%;
            max-width: 600px;
            padding: 20px;
            /* margin: 50px auto; */
            /* width: 80%; */
            /* max-width: 600px;
            padding: 20px;
            border-radius: 8px; */
            /* background-color: #fff; */
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
        }

        h2 {
            text-align: center;
            margin-top: 0;
            color: maroon;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 10px;
            background-color: #f9f9f9;
        }

        button {
            padding: 10px 20px;
            margin-top: 50px;
            background-color: #007bff;
            color: #fff;
            border: none;
            width: 100%;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <?php include('thome.php'); ?>
    <div class="container">
        <h1 align=center>VIEW BOOKING</h1>
            <div class="form-group">
                <form action="viewbook2.php" method="post">
                <label for="screen">Select Screen:</label>
                <select name="screen" id="screen" required>
                    <option value="">Select Screen</option>
                    <?php
                    // Fetch screen names from the database
                    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
                    if (!$conn) {
                        die("Connection failed: " . mysqli_connect_error());
                    }
                    $tid = $_SESSION['tid'];
                    $screenQuery = mysqli_query($conn, "SELECT * FROM screens WHERE theatreid='$tid'");
                    while ($row = mysqli_fetch_assoc($screenQuery)) {
                        echo "<option value='" . $row["screenid"] . "'>" . $row["screenname"] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="show">Select Show:</label>
                <select name="show" id="show" required>
                    <option value="">Select Show</option>
                </select>
            </div>

            <button id="viewBookingBtn">View Booking</button>
                </form>
        </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var screenSelect = document.getElementById("screen");
            var showSelect = document.getElementById("show");

            // Define the shows for each screen
            var showsByScreen = {
                <?php
                $tid = $_SESSION['tid'];
                $screenQuery = mysqli_query($conn, "SELECT * FROM screens WHERE theatreid='$tid'");
                while ($row = mysqli_fetch_assoc($screenQuery)) {
                    $screenid = $row['screenid'];
                    $showQuery = mysqli_query($conn, "SELECT * FROM showtime WHERE screenid='$screenid'");
                    echo "'$screenid': [";
                    while ($show = mysqli_fetch_assoc($showQuery)) {
                        echo "'{$show['starttime']}',";
                    }
                    echo "],";
                }
                ?>
            };

            screenSelect.addEventListener("change", function() {
                var selectedScreen = screenSelect.value;
                showSelect.innerHTML = "<option value=''>Select Show</option>";
                if (selectedScreen in showsByScreen) {
                    showsByScreen[selectedScreen].forEach(function(show) {
                        var option = document.createElement("option");
                        option.textContent = show;
                        showSelect.appendChild(option);
                    });
                }
            });
        });
    </script>
</body>
</html>
