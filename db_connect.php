<?php
// db_connect.php
// Opens a MySQLi connection used by join.php and members.php

$host = "localhost";
$user = "root";      // change to your MySQL username
$pass = "";           // change to your MySQL password
$dbname = "drilla_kenya";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}