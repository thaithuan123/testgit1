<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "testdb";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("DB connection failed");
}

echo "DB connected";
