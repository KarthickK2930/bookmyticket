<?php
include('thome.php');
$conn = mysqli_connect("localhost", "root", "", "bookmyticket");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$tid = $_SESSION['tid'];

$result = mysqli_query($conn, "SELECT * FROM tmovie WHERE theatreid='$tid'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Running Movies List</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        /* Basic CSS Styles */
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: #f0f0f0;
            margin-left:260px ;
            padding: 0;
        }

        .movie-list {
            list-style-type: none;
            padding: 0;
        }

        .movie {
            background-color: #fff;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

        .handle {
            margin-right: 10px;
            cursor: move; /* Add cursor style */
        }

        .movie .fa-trash-o {
            background-color: #ff7f7f;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }

        table {
            width: 98%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }    
        .tdc{
            text-align:center;
        }
    </style>
</head>
<body>
    <h1>Running Movies List</h1>
    <table>
        <thead>
            <tr>
                <th>Movie Name</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo '<tr>';
                echo '<td><i class="fas fa-film"></i> ' . $row['moviename'] . '</td>';
                echo '<td class="tdc"><button class="fa fa-trash" onclick="del(' . $row['movieid'] . ')"></button></td>';
                echo '</tr>';
            }
            ?>
        </tbody>
    </table>

    <script>
        function del(m) {
            if (confirm("Are you sure you want to delete this movie?")) {
                window.location = "delmovie.php?mid=" + m;
            }
        }
    </script>
</body>
</html>
