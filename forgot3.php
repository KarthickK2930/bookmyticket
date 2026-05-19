<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-weight: bold;
            font-size: 100%;
            background-color: #f2f2f2;
            margin-top: 200px; /* Adjusted margin-top */
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url("/images/adlogbg.jpg");
            background-size: 1360px 550px;
            background-attachment: fixed;
            background-position:center;
        }
        
        .container {
            width: 300px;
            margin-top:15%%;
            margin-left:55%;
            border-radius: 5px;   
        }

        .input {
            margin-bottom: 15px;
        }

        .input label {
            display: block;
            margin-bottom: 5px;
        }

        .input input {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button[type="submit"] {
            width: 100%; /* Adjusted width */
            padding: 10px;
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

        .container a{
            font-size: 20px;
            text-decoration-line: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <form class="pwform" action="forgot3.php" method="post">
            <div class="input">
                <label for="username">Admin Username</label>
                <input type="text" id="username" name="username" autocomplete="off" required> 
            </div>
            <div class="input">
                <label for="newpw">Create New Password</label>
                <input type="password" id="newpw" name="newpw" autocomplete="off" required> 
            </div>
            <div class="input">
                <label for="conpw">Confirm Password</label> 
                <input type="password" id="conpw" name="conpw" autocomplete="off" required> 
            </div>
            <button type="submit">Change Password</button>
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
        $adminname=$_POST['username'];
        $newpw = $_POST['newpw'];
        $conpw = $_POST['conpw'];
        
        if($newpw == $conpw) { // Check if passwords match
            if($conn->query("UPDATE admin SET adminpw='$newpw' WHERE adminname='$adminname'") == true) {
                echo "<script>alert('Password updated successfully.'); window.location='adlogin.html';</script>";
            } else {
                echo "<script>alert('Error updating password: " . $conn->error . "');</script>";
            }
        } 
        else {
            echo "<script>alert('Password Not Match');</script>";  
        }
    }
?>
