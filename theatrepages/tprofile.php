<?php
        include('thome.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Profile</title>
<style>
    body {
        font-family: 'Times New Roman', Times, serif;
        margin: 0;
        padding: 0;
        background-color: #f4f4f4;
    }
    .container {
        max-width: 1180px;
        margin: 0 auto;
        padding: 30px;
        margin-left: 250px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    h1 {
        text-align: center;
        margin-bottom: 20px;
        color: #007bff;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }
    th {
        background-color: #007bff;
        color: #fff;
    }
    .profile-info {
        margin-bottom: 20px;
    }
    .profile-info label {
        font-weight: bold;
        color: #555;
    }
    .profile-info p {
        margin: 5px 0;
        color: #333;
    }
    .s1 {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .s1 th, .s1 td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
    .s1 th {
        background-color: #007bff;
        color: white;
    }
    .plus-icon {
        color: white; /* Change color as needed */
        cursor: pointer;
    }
    .add-screen-button {
        width: 20%; /* Adjust width as needed */
        padding: 10px;
        background-color: black;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-bottom: 10px; /* Adding margin-bottom for spacing */
    }

    .add-screen-button:hover {
        background-color: #ff0000;
    }

    /* Styles for Add Showtime button */
    .add-showtime-button {
        width: 100%; /* Adjust width as needed */
        padding: 10px;
        background-color: black;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin-bottom: 10px; /* Adding margin-bottom for spacing */
    }

    .add-showtime-button:hover {
        background-color: #ff0000;
    }
</style>
</head>
<body>
<div class="container">
    <div class="profile-info">
        <?php
    
        // Redirect if user is not logged in
        // if (!isset($_SESSION['uid'])) {
        //     header("Location: l2.php");
        //     exit();
        // }

        $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $tid = $_SESSION['tid'];
        $tdetails = $conn->query("SELECT * FROM theatres WHERE theatreid='$tid'");

        // Use while loop to fetch and display user details in table format
        echo "<table>";
        while ($row = $tdetails->fetch_assoc()) {
            echo "<tr><th colspan='2'>Theatre Details</th></tr>";
            echo "<tr><td><label>BMT ID:</label></td><td>".$row['theatreid']."</td></tr>";
            echo "<tr><td><label>Theatre Name:</label></td><td>".$row['theatrename']."</td></tr>";
            echo "<tr><td><label>Address:</label></td><td>".$row['address']."</td></tr>";
            echo "<tr><td><label>Place:</label></td><td>".$row['place']."</td></tr>";
            echo "<tr><td><label>State:</label></td><td>".$row['state']."</td></tr>";
            echo "<tr><td><label>Pincode:</label></td><td>".$row['pincode']."</td></tr>";
            // echo "<tr><td>Password:</td><td>".$row['username']."</td></tr>";
            // echo "<tr><td>Password:</td><td>".$row['password']."</td></tr>";
        }
        echo "</table>";
        ?>
    </div>
    <button class="add-screen-button" type="submit" onclick="window.location='addscreen.php'" name="addscreen"><i class="fas fa-plus plus-icon">Add Screen</i></button>
    <div class="screen">
        <table class="s1">
                <tr>
                    <th>Screen Details</th>
                </tr>
                <tr>
                    <th>Serial No</th>
                    <th>Screen Name</th>
                    <th>Seats</th>
                    <th>Charge</th>
                    <th>Show Time</th>
                    <th>Action</th>
                </tr>
                <?php                    
                    $sdetails = $conn->query("SELECT * FROM screens WHERE theatreid='$tid'");
                    $s = 1;
                    while ($row = $sdetails->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . $s . "</td>"; // Concatenate properly here
                        echo "<td>" . $row['screenname'] . "</td>";
                        echo "<td>" . $row['seats'] . "</td>";
                        echo "<td>" . $row['price'] . "</td>";?>
                        <td><?php
                        $st=$conn->query("SELECT * FROM showtime WHERE screenid='".$row['screenid']."'");
                        if(mysqli_num_rows($st)) { 
                            while($stm=mysqli_fetch_array($st)){ 
                                echo date('h:i a',strtotime($stm['starttime']))." ,";}
                            }
                            else{
                                echo "No Show Time Added";
                            }?></td><td><button class='add-showtime-button' type='button' onclick="window.location='addshowtime1.php?screenid=<?php echo $row['screenid']; ?>'"><i class='fas fa-plus plus-icon'></i>Add Showtime</button></td>

                            <?php
                            echo "</tr>";
                        $s++;
                    }                    
                ?>
        </table>
    </div>
</div>
</body>
</html>




