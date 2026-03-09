<?php include 'config.php'; include 'header.php';

$books = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$authors = $conn->query("SELECT COUNT(*) as total FROM authors")->fetch_assoc()['total'];
?>

<div class="row">
<div class="col-md-6">
<div class="card shadow p-4 text-center">
<h4>Total Books</h4>
<h2><?= $books ?></h2>
</div>
</div>

<div class="col-md-6">
<div class="card shadow p-4 text-center">
<h4>Total Authors</h4>
<h2><?= $authors ?></h2>
</div>
</div>
</div>

<?php include 'footer.php'; ?>