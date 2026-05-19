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
    .container{
        display: flex;
    }
    .m1{
        display:flex;
        flex-direction:row;
    }
    .im {
        width:100%;
    }
    table {
        border-collapse: collapse;
    }
    table,td {
        border: 5px solid black;
    }
    td {
        padding: 10px;
        text-align: center;
    }
    button[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    .a{
            margin-left:1%;
            width:20%;
            
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>MOVIES IN CHENNAI</h1>
    </div><br><br>
    NOW SHOWING<br><br>
    <div class="container">
            <?php
            $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            // Fetch cities data from the database
            // $result1 = $conn->query("SELECT cityname FROM cities");
            $result2 = $conn->query("SELECT city,poster,movieurl FROM movie");
            $city1="Chennai";
            // while($row=$result1->fetch_assoc()) {
            //     $city1=$row['cityname'];
            // }
            if (!$result2) {
                die("Query failed: " . mysqli_error($conn));
            }
            // Fetch all rows from the result as an associative array
            $moviesData = mysqli_fetch_all($result2, MYSQLI_ASSOC);
            $conn->close();
            ?>

        <!-- PHP loop to display city buttons with images -->
            
            <?php 
            
            $count = 0;
            foreach ($moviesData as $row):
                if ($city1 == $row['city']) {
                    
            ?>
            
                    <table  class=a>
                        <tr><td>
                        <img class="im" src="/movieimages/<?php echo $row['poster'];?>">
                        <button type="submit" onclick="window.location='/cities/moviehtml/<?php echo $row['movieurl']; ?>';">Book Ticket</button>
                    </td></tr></table>
            <?php 
                    $count++;
                }
            endforeach;
            ?>
    </div>
</body>
</html>
