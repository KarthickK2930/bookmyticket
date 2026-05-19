<?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    if (isset($_POST['screen'])) {
        $showtime = $conn->query("SELECT * FROM showtime WHERE screenid='" . $_POST['screen'] . "'");
        if (mysqli_num_rows($showtime)) {
            echo '<label for="showtime">Select Show Time:</label>';
            echo '<select name="showtime" id="showtime" required>';
            while ($time = mysqli_fetch_array($showtime)) {
                echo "<option value='" . $time['showtimeid'] . "'>" . $time['showname'] . "( " . $time['starttime'] . " )" . "</option>";
            }
            echo '</select>';
        } else {
            echo "<option value=''>No Showtimes available for selected screen</option>";
        }
    }
?>