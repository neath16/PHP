<?php
include 'config.php';

$id = $_GET['id'];

$conn->query("DELETE FROM books WHERE book_id=$id");

header("Location: books.php");
?>