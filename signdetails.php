<html>
    <body bgcolor="#66ffff">
        <?php
            $conn = mysqli_connect("localhost","root","","bookmyticket");
            $conn->query("use bookmyticket");
            $signdetails=$conn->query("SELECT * FROM users");
            echo"<table border=3>
            <th>FIRSTNAME</th>
            <th>LASTNAME</th>
            <th>USERNAME</th>
            <th>EMAIL</th>
            <th>PASSWORD</th></tr>";
            while($row=$signdetails->fetch_assoc())
            {
                echo"<tr>";
                echo"<td>".$row['fname']."</td>";
                echo"<td>".$row['lname']."</td>";
                echo"<td>".$row['username']."</td>";
                echo"<td>".$row['email']."</td>";
                echo"<td>".$row['pw']."</td>";
                echo"</tr>";
            }
            echo"</table>";
        ?>
    </body>
</html>
