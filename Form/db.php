<?php
$host = "localhost";
$username = "root"; // Update with your DB username
$password = "";     // Update with your DB password
$dbname = "user_system";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>