<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BMT THEATRES</title>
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
<h1 align="center">THEATRE DETAILS</h1>
<button type="submit" name="add" onclick="window.location='theatre.php'">Add Theatres</button><br><br>
<?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $theatresdetails = $conn->query("SELECT * FROM theatres");
    echo "<table border=1>
    <th>S.NO</th>
    <th>NAME</th>
    <th>ADDRESS</th>
    <th>PLACE</th>
    <th>STATE</th>
    <th>PINCODE</th>
    <th>USERNAME</th>
    <th>PASSWORD</th>
    <th>EDIT</th>
    <th>DELETE</th></tr>";
    while($row=$theatresdetails->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['theatreid']."</td>";
        echo "<td>".$row['theatrename']."</td>";
        echo "<td>".$row['address']."</td>";
        echo "<td>".$row['place']."</td>";
        echo "<td>".$row['state']."</td>";
        echo "<td>".$row['pincode']."</td>";
        echo "<td>".$row['username']."</td>";
        echo "<td>".$row['password']."</td>";
        echo "<td><button type='submit' onclick='window.location=\"edittheatre.php\"'>Edit</button></td>";
        echo "<td><form action='deltheatre.php' method='post'><button type='submit' name='delete' value='".$row['theatreid']."'>Delete</button></form></td>";
        echo "</tr>";
    }
    echo "</table>";
    echo"<br><br>";
    echo "<button type='submit' onclick='window.location=\"admin.html\"'>Back</button>";
?>
</body>
</html>
