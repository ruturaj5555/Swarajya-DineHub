<?php
$host     = "sql306.infinityfree.com";
$username = "if0_41592670";
$password = "stjViNweol";
$database = "if0_41592670_hotel";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>