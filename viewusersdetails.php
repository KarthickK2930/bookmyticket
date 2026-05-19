<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>USERS DETAILS</title>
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
    <h1 align="center">USERS DETAILS</h1>
<?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $userdetails = $conn->query("SELECT * FROM users");
    echo "<table border=1>
    <th>S.NO</th>
    <th>FIRST NAME</th>
    <th>LAST NAME</th>
    <th>USERNAME</th>
    <th>EMAIL</th>
    <th>PASSWROD</th>
    <th>DELETE</th></tr>";
    while($row=$userdetails->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['fname']."</td>";
        echo "<td>".$row['lname']."</td>";
        echo "<td>".$row['username']."</td>";
        echo "<td>".$row['email']."</td>";
        echo "<td>".$row['pw']."</td>";
        echo "<td><form action='deleteuser.php' method='post'><button type='submit' name='delete' value='".$row['id']."'>Delete</button></form></td>";
        echo "</tr>";
    }
    echo "</table>";
    echo"<br><br>";
    echo "<button type='submit' onclick='window.location=\"admin.html\"'>Back</button>";
?>
</body>
</html>
