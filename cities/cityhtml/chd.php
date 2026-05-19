<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chandigarh</title>
    <style>
        .body{
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
        }
        .header {
        width:auto;
        padding: 10px;
        text-align: center;
        background: #ffff00;
        color: black;
        font-size: 30px;
        border-radius: 5px;
        }
    .container{
        display: flex;
    }
    .movies1{
        margin-right: -55px;
    }
    .movies2{
        margin-right: 40px;
    }
    /* .movies3{
        margin-right: auto;
    } */
    table {
        border-collapse: collapse;
        width: 20%;
        height: 400px;
    }
    table,td {
        border: 5px solid black;
    }
    td {
        padding: 10px;
        text-align: center;
    }
    button[type="submit"] {
            width: 100%;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>MOVIES IN CHANDIGARH</h1>
        <!-- <p>Best Movie Ticket Booking Website</p> -->
      </div><br><br>
      NOW SHOWING<br><br>
      <div class="container">
        <div class="movies1">
            <table>
                <tr>
                    <td><img src="/images/movimg/Fighter.png">
                    <button type="submit" name="book1">Book Ticket</button></td>
                </tr>
            </table>
        </div>
        <div class="movies2">
            <table>
                <tr>
                    <td><img src="/images/movimg/Crakk.png"><br>
                    <button type="submit" name="book2">Book Ticket</button></td>
                </tr>
            </table>
        </div>
        <!-- <div class="movies3">
            <table>
                <tr>
                    <td><img src="/images/movimg/VadakkupattiRamasamy.png"><br>
                    <button type="submit" name="book3">Book Ticket</button></td>
                </tr>
            </table>
        </div>    -->
            
      </div>
      
      <!-- <div class="show">
      </div> -->
</body>
