<?php
$servername = "localhost";   // or your server IP
$username = "root";          // default phpMyAdmin user
$password = "";              // your phpMyAdmin password
$dbname = "instadb";            // database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>