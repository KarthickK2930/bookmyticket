<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Movies AED</title>
<style>
  table {
    width: 100%;
    border-collapse: collapse;
  }
  th, td {
    padding: 8px;
    text-align: center;
    border-bottom: 1px solid #ddd;
  }
  th {
    background-color: #f2f2f2;
  }
  tr:hover {
    background-color: #f5f5f5;
  }
   button[type="submit"] {
    width: 100%;
    padding: 10px;
    background-color: #000000;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  button[type="submit"]:hover {
    background-color: #007bff;
  }
</style>
</head>
<body>
<h1 align="center">MOVIE DETAILS</h1>
<button type="submit" onclick="window.location='addmovie.php'">Add Movies</button><br><br>
<?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $moviedetails = $conn->query("SELECT * FROM movie");
    echo "<table border='1'>
    <tr>
    <th>S.NO</th>
    <th>NAME</th>
    <th>DURATION</th>
    <th>LANGUAGE</th>
    <th>YEAR</th>
    <th>CITY</th>
    <th>POSTER</th>
    <th>TRAILER</th>
    <th>EDIT</th>
    <th>DELETE</th>
    </tr>";
    while($row=$moviedetails->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['movieid']."</td>";
        echo "<td>".$row['moviename']."</td>";
        echo "<td>".$row['duration']."</td>";
        echo "<td>".$row['languages']."</td>";
        echo "<td>".$row['years']."</td>";
        echo "<td>".$row['city']."</td>";
        echo "<td><img src='movieimages/" . $row['poster'] . "' width='100' height='150'></td>";
        echo "<td><img src='trailerimg/" . $row['timg'] . "' width='150' height='150'></td>";
        echo "<td><button type='submit' onclick='window.location=\"editmovie.php\"'>Edit</button></td>";
        echo "<td><form action='delmovie.php' method='post'><button type='submit' name='delete' value='".$row['movieid']."'>Delete</button></form></td>";
        echo "</tr>";
    }
    echo "</table>";
    echo"<br><br>";
    echo "<button type='submit' onclick='window.location=\"admin.html\"'>Back</button>";
?>
</body>
</html>
