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
            margin-top: 150px;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            background-image: url("images/adlogbg.jpg");
            opacity: 0.9;
            background-position: center;
            background-size: cover;
        }

        .container {
            margin-block-end: 200px;
            margin-left: 700px;
            width: 300px;
            border-radius: 5px;
        }

        .loginform {
            max-width: 300px;
            margin: 0 auto;
        }

        .loginform h2 {
            text-align: center;
            padding-right: 200px;
            margin-bottom: 20px;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }

        

        .logo-container h1 {
            font-size: 2rem;
            color: #333;
            margin: 10px 0 0;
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
            width: 108%;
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

        .container a {
            font-size: 20px;
            text-decoration-line: underline;
        }
    </style>
</head>
<body>
    <?php
    session_start();
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    // Check if the form has been submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Check if username and password are set and not empty
        if (isset($_POST['username']) && isset($_POST['password']) && !empty($_POST['username']) && !empty($_POST['password'])) {
            $un = $_POST['username'];
            $pw = $_POST['password'];
            $uname = "";
            $password = "";
            $result1 = $conn->query("SELECT * FROM admin WHERE adminname='$un'");
            $adminid = "";
            while ($row = $result1->fetch_assoc()) {
                $adminid = $row['id'];
                $uname = $row['adminname'];
                $password = $row['adminpw'];
            }
            $_SESSION['adminid'] = $adminid;
            if (($un == $uname) && ($pw == $password)) {
                // Redirect to admin page if login is successful
                header("Location: admin.html");
                exit; // Exit to prevent further execution
            } else {
                echo "<script>alert('Invalid Username Or Password'); window.location='adlogin.php';</script>";
            }
        } else {
            echo "<script>alert('Please enter both username and password'); window.location='adlogin.php';</script>";
        }
    }

    $conn->close();
    ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div class="container">
        <div class="logo-container">
            <h1>BookMyTicket</h1>
        </div>
            <form class="loginform">
                <h2>ADMIN PORTAL</h2>
                <div class="input">
                    <label for="username">Admin Username</label>
                    <input type="text" id="username" name="username" autocomplete="off" required>
                </div>
                <div class="input">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" autocomplete="off" required>
                </div>
                <button type="submit">Login</button>
                <h4 align="center"><a href="forgot1.php">Forgot Password ?</a></h4>
            </form>
        </div>
    </form>
</body>
</html>
