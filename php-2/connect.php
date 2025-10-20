<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "login";

$conn = new mysqli($host, $user, $password, $db);

if ($conn->connect_error) {
    die("Failed to connect to DB: " . $conn->connect_error);
}
?>
