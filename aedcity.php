<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>City AED</title>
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
    <h1 align="center">CITY DETAILS</h1>
    <button type="submit" name="add" onclick="window.location='c2.php'">Add Cities</button><br><br>
    <?php
        $conn = mysqli_connect("localhost","root","","bookmyticket");

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $citydetails = $conn->query("SELECT * FROM cities");

        if ($citydetails->num_rows > 0) {
            echo "<table border='1'>
                <tr>
                    <th>S.NO</th>
                    <th>NAME</th>
                    <th>IMAGE</th>
                    <th>EDIT</th>
                    <th>DELETE</th>
                </tr>";
            while($row = $citydetails->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".$row['cityid']."</td>";
                echo "<td>".$row['cityname']."</td>";
                echo "<td><img src='cities/cimages/" . $row['imagefilename'] . "' width='100' height='100'></td>";
                echo "<td><button type='submit' onclick='window.location=\"editcity.php\"'>Edit</button></td>";
                echo "<td><form action='delcity.php' method='post' onsubmit='return confirm(\"Are you sure you want to delete this city?\")'>
                        <button type='submit' name='delete' value='".$row['cityid']."'>Delete</button>
                      </form></td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No city details found.";
        }

        echo "<br><br>";
        echo "<button type='submit' onclick='window.location=\"admin.html\"'>Back</button>";
    ?>
</body>
</html>
