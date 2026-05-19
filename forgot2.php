<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            padding: 20px;
            border-radius: 5px;
        }
        .container h2 {
            margin-top: -50%;
        }
        .inputgroup {
            margin-bottom: 20px;
        }
        .inputgroup input[type="text"] {
            width: calc(100% - 100px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .inputgroup button {
            margin-top:5%;
            margin-left:15%;
            width: 100px;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #007bff;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }
        .inputgroup button:hover {
            background-color: #000000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>OTP VERIFICATION</h2>
        <form action="forgot2.php" method="post">
            <div class="inputgroup">
                <input type="text" id="otp" name="otp" placeholder="Enter OTP">
                <button type="submit">Next</button><br><br>
            </div>
        </form>
    </div>
</body>
</html>

<?php
$conn = mysqli_connect("localhost", "root", "", "bookmyticket");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp1 = $_POST['otp'];
    $res=$conn->query("SELECT code FROM admin");
    while($row=$res->fetch_assoc()){
        $otp2=$row['code'];
        if($otp1==$otp2){
            echo "<script>alert('Code Is Correct'); window.location='forgot3.php';</script>";
        }
        else{
            echo "<script>alert('Code Is InCorrect'); window.location='forgot2.php';</script>";
        }
    }
}
?>
