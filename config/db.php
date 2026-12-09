<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "product_management";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
