<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <title>Home Page</title>
    <style>
        /* Basic CSS for the navigation bar */
        body {
            font-family: 'Times New Roman', Times, serif; /* Use Roboto font */
            font-weight: bold;
            margin: 0;
            padding: 0;
        }
        .header {
            width:auto;
            padding: 10px 0;
            text-align: center;
            background: blue;
            color: black;
            font-size: 30px;
            border-radius: 1px;
        }
        nav {
            overflow: hidden;
            background-color: #ffff00;
        }
        nav a {
            display: inline-block;
            color: #000000;
            text-align: center;
            padding: 20px 20px;
            text-decoration: none;
            margin-inline-start: 75px;
            margin-right: 85px; /* Add margin between links */
        }
        nav a:hover {
            background-color: #000000;
            color: white;
        }
        .fa-regular.fa-user {
    font-size: 20px; /* Adjust the font size to make the icon smaller */
}


/* Add additional styles as needed */

    </style>
</head>
<body>
    <div class="header">
        <h3>AGS CINEMAS</h3>
    </div>
    
    <nav>
    <button class="active" onclick="window.location='#'">Add Movie</button>
    <button onclick="window.location='moviespage.html'">Add Show Timings</button>
    <button onclick="window.location='/logout.php'">Logout</button>
    <button onclick="window.location='/tprofile.php'">Profile<i class="fas fa-user"></i></button>
</nav>

</body>
</html>
