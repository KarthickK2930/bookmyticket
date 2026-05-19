<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Theater</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            margin: 10px auto;
            width: 80%;
            max-width: 600px;
            padding: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="password"] {
            width: calc(100% - 12px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="file"] {
            margin-top: 10px;
        }
        button[type="submit"] {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            width: 101%;
            border-radius: 4px;
            cursor: pointer;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 align="center">ADD THEATRES</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
            <label for="theatrename">Theater Name:</label>
            <input type="text" id="theatrename" name="theatrename" required>
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required>
            <label for="place">Place:</label>
            <input type="text" id="place" name="place" required>
            <label for="state">State:</label>
            <input type="text" id="state" name="state" required>
            <label for="pincode">Pincode:</label>
            <input type="text" id="pincode" name="pincode" required>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" name="submit">Add</button>
        </form>
    </div>

    <?php
    $conn = mysqli_connect("localhost", "root", "", "bookmyticket");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $result = "CREATE TABLE IF NOT EXISTS theatres (
        theatreid INT(11)  AUTO_INCREMENT PRIMARY KEY,
        theatrename VARCHAR(100) NOT NULL,
        address VARCHAR(100) NOT NULL,
        place VARCHAR(100) NOT NULL,
        state VARCHAR(100) NOT NULL,
        pincode VARCHAR(100) NOT NULL,
        username VARCHAR(100) NOT NULL,
        password VARCHAR(100) NOT NULL
    )";
    if (!$conn->query($result)) {
        echo "Error creating table: " . $conn->error;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tname = $_POST['theatrename'];
        $address = $_POST['address'];
        $p = $_POST['place'];
        $s = $_POST['state'];
        $pc = $_POST['pincode'];
        $un = $_POST['username'];
        $pw = $_POST['password'];

        $result = "INSERT INTO theatres (theatrename, address, place, state, pincode, username, password) 
                   VALUES ('$tname', '$address', '$p', '$s', '$pc', '$un', '$pw')";

        if ($conn->query($result) == true) {
            echo "<script>alert('Theatre Added successfully'); window.location='aedtheatre.php';</script>";
        } else {
            echo "Error: " . $result . "<br>" . $conn->error;
        }
    }

    $conn->close();
    ?>
</body>
</html>
