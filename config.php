<?php
$host = "localhost";
$user = "root";
$pass = ""; // or your XAMPP MySQL password, if set
$db   = "webviviet"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
