<?php
$server = "localhost";
$username = "root";
$dbPassword = "12345";
$dbname = "blogpostdb";

$conn = new mysqli($server, $username, $dbPassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>