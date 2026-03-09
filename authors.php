<?php include 'config.php'; include 'header.php';

$result = $conn->query("SELECT * FROM authors");
?>

<h3>Authors</h3>
<a href="add_author.php" class="btn btn-success mb-3">+ Add Author</a>

<table class="table table-bordered">
<tr>
<th>Name</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?= $row['author_name'] ?></td>
<td><?= $row['email'] ?></td>
<td>
<a href="edit_author.php?id=<?= $row['author_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_author.php?id=<?= $row['author_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>

</table>

<?php include 'footer.php'; ?>