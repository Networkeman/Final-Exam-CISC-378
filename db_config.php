<?php

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "swiftcare_db";

$conn =
mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("connection failed:" . mysqli_connect_error());
}
?>