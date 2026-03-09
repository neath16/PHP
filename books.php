<?php include 'config.php'; include 'header.php';

$search = $_GET['search'] ?? '';

$sql = "SELECT b.book_id, b.title, b.publish_year,
        c.category_name,
        GROUP_CONCAT(a.author_name SEPARATOR ', ') AS authors
        FROM books b
        LEFT JOIN categories c ON b.category_id = c.category_id
        LEFT JOIN book_author ba ON b.book_id = ba.book_id
        LEFT JOIN authors a ON ba.author_id = a.author_id
        WHERE b.title LIKE '%$search%'
           OR a.author_name LIKE '%$search%'
        GROUP BY b.book_id";

$result = $conn->query($sql);
?>

<h3>Books</h3>

<form method="GET" class="d-flex mb-3">
<input type="text" name="search" class="form-control me-2"
placeholder="Search by title or author" value="<?= $search ?>">
<button class="btn btn-primary">Search</button>
</form>

<a href="add_book.php" class="btn btn-success mb-3">+ Add Book</a>

<table class="table table-bordered">
<tr>
<th>Title</th>
<th>Year</th>
<th>Category</th>
<th>Authors</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()){ ?>
<tr>
<td><?= $row['title'] ?></td>
<td><?= $row['publish_year'] ?></td>
<td><?= $row['category_name'] ?></td>
<td><?= $row['authors'] ?></td>
<td>
<a href="edit_book.php?id=<?= $row['book_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_book.php?id=<?= $row['book_id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>

</table>

<?php include 'footer.php'; ?>