<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "loveria";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed");
}
