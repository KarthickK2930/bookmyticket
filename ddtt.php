<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "bmt");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize variables
$bmtid = '';
$uname = '';
$email = '';
$mno = '';
$mname = '';
$tname = '';
$sname = '';
$stid = '';
$poster = '';
$seats = '';
$nseats = '';
$amount = '';
$date = '';
$showid = '';
$screenid = '';
$tid = '';
$mid = '';

// Check if session variables are set before accessing them
if (isset($_SESSION['uid'], $_SESSION['uname'], $_SESSION['email'], $_SESSION['mno'], $_SESSION['mname'], $_SESSION['tname'], $_SESSION['screenname'], $_SESSION['stid'], $_SESSION['poster'], $_SESSION['naseats'], $_SESSION['noseats'], $_SESSION['amount'], $_SESSION['date'], $_SESSION['showid'], $_SESSION['screenid'], $_SESSION['theatreid'], $_SESSION['movieid'])) {
    $bmtid = $_SESSION['uid'];
    $uname = $_SESSION['uname'];
    $email = $_SESSION['email'];
    $mno = $_SESSION['mno'];
    $mname = $_SESSION['mname'];
    $tname = $_SESSION['tname'];
    $sname = $_SESSION['screenname'];
    $stid = $_SESSION['stid'];
    $poster = $_SESSION['poster'];
    $seats = $_SESSION['naseats'];
    $nseats = $_SESSION['noseats'];
    $amount = $_SESSION['amount'];
    $date = $_SESSION['date'];
    $showid = $_SESSION['showid'];
    $screenid = $_SESSION['screenid'];
    $tid = $_SESSION['theatreid'];
    $mid = $_SESSION['movieid'];
} else {
    die("Required session variables are missing.");
}

// Insert data into the database
$result = "INSERT INTO tickets (name, bmtid, email, notickets, seats, showid, screenid, theatreid, ticketdate, cdate, amount) 
           VALUES ('$uname', '$bmtid', '$email', '$nseats', '$seats', '$showid', '$screenid', '$tid', '$date', NOW(), '$amount')";

if ($conn->query($result) === TRUE) {
    $ticketid = $conn->insert_id; 
} else {
    die("Error: " . $result . "<br>" . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinema Ticket</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .ticket {
            max-width: 400px;
            margin: 10px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h1 {
            color: #e50914;
            font-size: 28px;
            margin: 0;
            text-transform: uppercase;
        }

        .movie-details, .customer-details {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ccc;
        }

        .movie-details h2, .customer-details h2 {
            color: #e50914;
            font-size: 20px;
            margin-top: 0;
            padding-bottom: 5px;
            border-bottom: 2px solid #e50914;
        }

        .movie-details p, .customer-details p {
            margin: 10px 0;
            color: #555;
        }

        .img-container {
            float: right;
            margin-top: -225px;
            margin-right: 10px;
            width: 150px;
            height: 150px;
            overflow: hidden;
        }

        .img {
            width: 100%;
            height: auto;
        }

        .qr-code {
            text-align: center;
            margin-bottom: 20px;
        }

        .qr-code img {
            width: 80%;
            max-width: 200px;
        }

        .footer {
            text-align: center;
            color: #777;
            font-size: 14px;
        }

        .ticket-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #e50914;
            color: #fff;
            padding: 10px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .ticket-info p {
            margin: 0;
        }

        .ticket-type {
            font-size: 18px;
        }

        .ticket-price {
            font-size: 24px;
        }

        .decoration {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('decoration.png') repeat;
            z-index: -1;
        }

        .print-button {
            background-color: #e50914;
            color: white;
            margin-left: 45%;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .print-button:hover {
            background-color: #000000;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="decoration"></div>
        <div class="header">
            <h1>BookMyTicket</h1>
        </div>
        <div class="movie-details">
            <h2>Movie Details</h2>
            <p>Ticket ID: <?php echo $ticketid; ?></p>
            <p>Movie: <?php echo $mname; ?></p>
            <p>Date: <?php echo date("d F Y", strtotime($date)); ?></p>
            <p>Time: <?php echo date("h:i A", strtotime($stid)); ?></p>
            <p>Theater: <?php echo $tname; ?></p>
            <p>Screen Name: <?php echo $sname; ?></p>
            <p>No.of Tickets: <?php echo $nseats; ?></p>
            <p>Seats: <?php echo $seats; ?></p>
            <div class="img-container">
                <img src="movieimages/<?php echo $poster; ?>" class="img">
            </div>
        </div>
        <div class="customer-details">
            <h2>Customer Details</h2>
            <p>Name: <?php echo $uname; ?></p>
            <p>BMT ID: <?php echo $bmtid; ?></p>
            <p>Email: <?php echo $email; ?></p>
            <p>Mobile No: <?php echo $mno; ?></p>
        </div>
        <div class="qr-code">
            <canvas id="qrCodeCanvas"></canvas>
            <script src="https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js"></script>
            <script>
                function generateQRCode() {
                    var amount = <?php echo $amount; ?>;
                    var qr = new QRious({
                        element: document.getElementById('qrCodeCanvas'),
                        value: upi
                    });
                }
                generateQRCode();
            </script>
        </div>
        <div class="ticket-info">
            <p class="ticket-type">Ticket Type: Premium</p>
            <p class="ticket-price"><?php echo "₹" . $amount; ?></p>
        </div>
        <div class="footer">
            <p>&copy; 2024 BookMyTicket. All rights reserved.</p>
        </div>
    </div>
    <button class="print-button" onclick="printTicket()">Download Ticket</button><br><br>
    <button class="print-button" onclick="window.location='home2.html'">Back To Home</button>
    <script>
        function printTicket() {
            window.print();
        }
    </script>
</body>
</html>