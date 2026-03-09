<?php
$conn = new mysqli("localhost", "root", "1234neath2005", "library_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>