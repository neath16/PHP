<?php include 'config.php'; include 'header.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $conn->query("INSERT INTO authors(author_name,email)
                  VALUES('$name','$email')");
    header("Location: authors.php");
}
?>

<h3>Add Author</h3>
<form method="POST">
<input type="text" name="name" class="form-control mb-2" placeholder="Author Name">
<input type="email" name="email" class="form-control mb-2" placeholder="Email">
<button class="btn btn-primary" name="submit">Save</button>
</form>

<?php include 'footer.php'; ?>