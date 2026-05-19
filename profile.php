<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Profile</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #fff;
    }
    .container {
        margin: 50px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
    }
    h1 {
        text-align: center;
        margin-bottom: 20px;
    }
    .profile-info {
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }
    .profile-info label {
        font-weight: bold;
        flex-basis: 35%;
        margin: 15px;
        text-align: center;
        position: relative;
        left: 20%;
    }
    .profile-info p {
        margin: 15px 0;
        flex-basis: 45%;
    }
    .booking-history {
        margin-top: 30px;
    }
    .booking-history h2 {
        text-align: center;
        margin-bottom: 10px;
    }
    .booking-history table {
        width: 100%;
        border-collapse: collapse;
    }
    .booking-history th,
    .booking-history td {
        padding: 8px;
        border: 1px solid #ddd;
        text-align: center;
    }
    .booking-history th {
        background-color: #f2f2f2;
    }
    button[type="submit"] {
        width: 100%;
        padding: 10px;
        margin-top:5%;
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
    .nobook{
        font-size:25px;
        margin-top:3%;
        margin-left:40%;
    }
</style>
</head>
<body>
<div class="container">
    <h1>WELCOME TO BOOKMYTICKET</h1>
    <div class="profile-info">
        <?php
            session_start();
            if (!isset($_SESSION['uid'])) {
                header("Location: login.html");
                exit();
            }

            $conn = mysqli_connect("localhost", "root", "", "bookmyticket");
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $userid = $_SESSION['uid'];
            
            $userdetails = $conn->query("SELECT * FROM users WHERE id='$userid'");

            // Use while loop to fetch and display user details
            while ($row = $userdetails->fetch_assoc()) {
                $uid=$row['id'];
                echo "<label>BMT ID:</label><p>".$row['id']."</p>";
                echo "<label>First Name:</label><p>".$row['fname']."</p>";
                echo "<label>Last Name:</label><p>".$row['lname']."</p>";
                echo "<label>Username:</label><p>".$row['username']."</p>";
                echo "<label>Email:</label><p>".$row['email']."</p>";
                // echo "<label>Password:</label><p>".$row['pw']."</p>";
            }
        ?>
    </div>
    <div class="booking-history">
        <h2>BOOKING HISTORY</h2>
        <?php
            // Fetch and display booking history
            $bookinghistory = $conn->query("SELECT * FROM tickets WHERE bmtid='$uid'");
            if ($bookinghistory->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>S.NO</th>
                <th>TICKET ID</th>
                <th>NAME</th>
                <th>BMT ID</th>
                <th>NO.OF TICKETS</th>
                <th>SEATS</th>
                <th>TICKET DATE</th>
                <th>AMOUNT</th></tr>";
                $sno = 1;
                while ($booking = $bookinghistory->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>".$sno."</td>";
                    echo "<td>".$booking['ticketid']."</td>";
                    echo "<td>".$booking['name']."</td>";
                    echo "<td>".$booking['bmtid']."</td>";
                    echo "<td>".$booking['notickets']."</td>";
                    echo "<td>".$booking['seats']."</td>";
                    echo "<td>".$booking['ticketdate']."</td>";
                    echo "<td>".$booking['amount']."</td>";
                    echo "</tr>";
                    $sno++;
                }
                echo "</table>";
            } else {
                echo "<div class='nobook'>No booking history found.</div>";
            }
        ?>
    </div>
    <button type='submit' onclick='window.location="home2.html"'>Back</button>
</div>
</body>
</html>
