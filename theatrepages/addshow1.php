<?php include('thome.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Movie Booking</title>
<style>
    body {
        font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 50px 550px;
            width: 80%;
            max-width: 600px;
            padding: 20px;
            border-radius: 8px;
            /* box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); */
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        select {
            width: calc(100% - 12px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }
        input[type="date"] {
            width: calc(96.5% - 12px);
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 10px;
        }
        button[type="submit"] {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            width: 98%;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
</style>
</head>
<body>

<div class="container">
    <h1 align=center>ADD SHOWS</h1>
    <form action="addshow2.php" method="POST">
        <label for="movie">Select Movie:</label>
        <select name="movie" id="movie"required>
            <option value="show">Select Movie</option>
            <?php
            include('thome.php');
            $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $tid = $_SESSION['tid'];
            $movie = $conn->query("SELECT * FROM tmovie WHERE theatreid='$tid'");
            while ($row = $movie->fetch_assoc()) {
                echo "<option value='" . $row["movieid"] . "'>" . $row["moviename"] . "</option>";
            }
            
            ?>
        </select>

        <label for="screen">Select Screen:</label>
        <select name="screen" id="screen" required>
            <option value="screen">Select Screen</option>
            <?php
            include('thome.php');
            $tid = $_SESSION['tid'];
            $screen = $conn->query("SELECT * FROM screens WHERE theatreid='$tid'");            
            while ($row = $screen->fetch_assoc()) {
                echo "<option value='" . $row["screenid"] . "'>" . $row["screenname"] . "</option>";
            }
            ?>
        </select>
        <label class='control-label'>Select Show Times</label>
        <select name='stime[]' class='form-control' id='stime' multiple>
            <option value='0'>Select Show Times</option>
        </select>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script type="text/javascript">
            $('#screen').change(function(){
                screen=$(this).val();
                $.ajax({
                    url: 'getshowtime.php',
                    type: 'POST',
                    data: 'screen='+screen,
                    dataType: 'html'
                })
                .done(function(data){
                    $('#stime').html(data);
                })
                .fail(function(){
                    $('#stime').html('<option><i class="glyphicon glyphicon-info-sign"></i> Something went wrong, Please try again...</option>');
                });
            });
        </script>

        <label for="startdate">Start Date:</label>
        <input type="date" name="startdate" id="startdate" required>

        <button type="submit" class="btn">Add Show</button>
    </form>
</div>

</body>
</html>
