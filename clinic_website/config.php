<?php
$host = "localhost";
$user = "root";
$pass = "mysql";
$db   = "db_clinic"; // change to your actual DB name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>