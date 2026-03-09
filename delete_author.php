<?php
include 'config.php';

$id = $_GET['id'];

$conn->query("DELETE FROM authors WHERE author_id=$id");

header("Location: authors.php");
?>