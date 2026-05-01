<?php
session_start();

$conn = new mysqli("localhost", "root", "hogwarts77@", "qr_attendance");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>