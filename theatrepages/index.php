<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            font-family:'Times New Roman', Times, serif;
            font-weight: bold;
            font-size: 100%;
            background-color: #f2f2f2;
            margin-top: 150px;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            background-image: url("tlogin.jpg");
            
            opacity: 0.9;
            background-position: center;
            background-size: 1350px 750px;
        }
        
        .container {
            margin-block-end: 200px;
            margin-left: 50px;
            width: 300px;
            border-radius: 5px;   
        }
        .loginform {
            max-width: 300px;
            margin: 0 auto ;
            
        }

        /* .loginform h2 {
            text-align: center;
            padding-right: 200px;
            margin-bottom: 20px;
        } */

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
        .container a{
            font-size: 20px;
            text-decoration-line: underline;
        }
    </style>
</head>
<body>
    <?php
        session_start(); 

        // Establish database connection
        $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

        // Check connection
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // Retrieve username and password from POST data
        if(isset($_POST['username']) && isset($_POST['password'])) {
            $un = $_POST['username'];
            $pw = $_POST['password'];

            // Query the database for the provided username
            $result = $conn->query("SELECT theatreid, username, password FROM theatres WHERE username='$un'");

            // Check if username exists and password matches
            if($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $id = $row['theatreid'];
                $uname = $row['username'];
                $password = $row['password'];
                
                if($un == $uname && $pw == $password) {
                    $_SESSION['tid'] = $id;
                    echo "<script>alert('Login successfully'); window.location='thome.php';</script>";
                } else {
                    echo "<script>alert('Invalid Username Or Password'); window.location='index.php';</script>";
                }
            } else {
                echo "<script>alert('Invalid Username Or Password'); window.location='index.php';</script>";
            }
        }

        // Close database connection
        $conn->close();
    ?>
    <div class="container">
        <form class="loginform" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <h2>THEATRE ASSISTANT</h2>
            <div class="input">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" autocomplete="off" required>
            </div>
            <div class="input">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" autocomplete="off" required>
            </div>
            <button type="submit">Login</button>
            <!-- <h4 align="center"><a href="for1.php">Forgot Password ?</a></h4> -->
        </form>
    </div>
</body>
</html>
