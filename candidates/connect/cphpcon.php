<?php
    // Connect to MySQL (assuming no password)
    $con = mysqli_connect("localhost", "root", "", "votingsystem");

    // Check connection
    if (!$con) {
        echo"database not connect...!";
    }
?>
