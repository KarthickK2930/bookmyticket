<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send OTP</title>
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
        .input {
            margin-bottom: 20px;
        }
        .input input[type="text"] {
            width: calc(100% - 10px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .input button {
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
        .input button:hover {
            background-color: #000000;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>OTP VERIFICATION</h2>
        <form action="forgot1.php" method="post">
            <div class="input">
                <input type="text" id="mobileno" name="mobileno" placeholder="Enter Mobile Number" required><br><br>
                <button type="submit">Send OTP</button><br><br>
            </div>
        </form>
    </div>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $mno = $_POST['mobileno'];

        $result1 = $conn->query("SELECT mobileno FROM admin WHERE mobileno='$mno'");
        if ($result1->num_rows > 0) {
            $code = otpcode();
            $result =$conn->query("UPDATE admin SET code='$code' WHERE mobileno='$mno'");
            echo "<script>alert('Your OTP Is: $code'); window.location='forgot2.php';</script>";
        } else {
            echo "<script>alert('Enter Valid Phone Number'); window.location='forgot1.php';</script>";
        }
    }
    function otpcode() {
        return rand(1000,9999);
    }
    ?>
</body>
</html>
