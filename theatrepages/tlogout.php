<?php
    session_start();
    unset($_SESSION['tid']);
    header("Location:index.php");
?>