<?php include('thome.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Display</title>
    <style>
        /* CSS styles go here */
        .image-container {
            text-align: center; /* To center the image horizontally */
        }

        /* Optional styles to adjust image size */
        img {
            max-width: 80%; /* Ensures the image doesn't exceed its container's width */
            margin-left:18%;/* Maintains the aspect ratio of the image */
        }
    </style>
</head>
<body>
    <div class="image-container">
        <img src="agshome.jpg" height="650px" >
    </div>
</body>
</html>
