<?php
$conn = mysqli_connect("localhost", "root", "", "onex_travel");

if (!$conn) {
    die("Database connection failed");
}

session_start();
?>