<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moviecities</title>

    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@700&display=swap">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
            font-family: Arial, sans-serif; 
        }

        header {
            background-color: #444;
            padding: 20px;
            border-radius: 10px;
            width: 97.5%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #fff;
        }

        .site-title {
            font-size: 2.5em;
            font-weight: bold;
            margin: 0;
            letter-spacing: 2px;
            margin-bottom: 15px;
        }

        .icon {
            font-size: 4em;
            margin-bottom: 10px;
            color: #ffcc00;
            transition: color 0.3s, transform 0.3s;
        }

        .icon:hover {
            color: #fff;
            transform: scale(1.1);
        }

        .container {
            margin: 0 auto;
            text-align: center;
            padding: 50px;  
        }

        img {
            width: 100%;
            margin-top: 5px;
            cursor: pointer; 
        }

        .h1 {
            margin-top: 50px;
        }

        .search-container {
            margin-top: 20px;
        }

        input[type="text"] {
            margin-top: 0;
            text-align: center;
            padding: 10px;
            width: 40%;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
        }

        button[type="submit"] {
            padding: 10px 20px;
            background-color: #000000;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button[type="submit"]:hover {
            background-color: #45a049;
        }

        

        .imagess {
            text-align: center;
            margin-top: -40px;    
        }

        table {
            border-collapse: collapse;
            width: 100%;
            height: auto; /* Adjust height */
        }

        td {
            border: 1px solid black;
            border-radius: 10px;
            padding: 10px;
            text-align: center;
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        .im {
            width: 100%;
            height: auto; /* Maintain aspect ratio */
        }
    </style>
</head>
<body>
    <header>
        <i class="fas fa-ticket-alt icon"></i>
        <h1 class="site-title">BookMyTicket</h1>
    </header>

    <div class="container">
        <img src="images/cities.png" alt="Cities">

        <div class="imagess">
            <h1 class="h1">POPULAR CITIES</h1>
            <table>
                <tr>
                <?php
                    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

                    if (!$conn) {
                        die("Connection failed: " . mysqli_connect_error());
                    }

                    $result = $conn->query("SELECT * FROM cities");
                    if (!$result) {
                        die("Query failed: " . mysqli_error($conn));
                    }
                    $citiesData = mysqli_fetch_all($result, MYSQLI_ASSOC);
                    $conn->close();
                ?>

                <?php 
                    $count = 0;
                    foreach ($citiesData as $row):
                        if($count % 4 == 0 && $count != 0){
                            echo "</tr><tr>";
                        }
                ?>
                    <td>
                        <button type="submit" onclick="window.location='cities.php?cityid=<?php echo $row['cityid']; ?>';">
                            <img class="im" src="cities/cimages/<?php echo $row['imagefilename']; ?>" alt="<?php echo $row['cityname']; ?>">
                            <br><?php echo $row['cityname']; ?>
                        </button>
                    </td>
                <?php 
                    $count++;
                    endforeach; 
                ?>
                </tr>
            </table>
            <br><br><br>
            <!-- <img src="images/timg/md.jpeg" alt="Additional Image"> -->
        </div>
    </div>
</body>
</html>
