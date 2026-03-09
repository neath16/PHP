<?php
include 'config.php';
include 'header.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM authors WHERE author_id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    $conn->query("UPDATE authors 
                  SET author_name='$name', email='$email'
                  WHERE author_id=$id");

    header("Location: authors.php");
}
?>

<h3>Edit Author</h3>

<form method="POST">
    <input type="text" name="name"
           class="form-control mb-2"
           value="<?= $row['author_name'] ?>">

    <input type="email" name="email"
           class="form-control mb-2"
           value="<?= $row['email'] ?>">

    <button class="btn btn-primary" name="update">Update</button>
</form>

<?php include 'footer.php'; ?>