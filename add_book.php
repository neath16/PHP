<?php include 'config.php'; include 'header.php';

$authors = $conn->query("SELECT * FROM authors");
$categories = $conn->query("SELECT * FROM categories");

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $year = $_POST['year'];
    $category = $_POST['category'];

    $conn->query("INSERT INTO books(title,publish_year,category_id)
                  VALUES('$title','$year','$category')");

    $book_id = $conn->insert_id;

    foreach($_POST['authors'] as $author){
        $conn->query("INSERT INTO book_author(book_id,author_id)
                      VALUES('$book_id','$author')");
    }

    header("Location: books.php");
}
?>

<h3>Add Book</h3>

<form method="POST">
<input type="text" name="title" class="form-control mb-2" placeholder="Title">
<input type="number" name="year" class="form-control mb-2" placeholder="Year">

<select name="category" class="form-control mb-2">
<?php while($cat=$categories->fetch_assoc()){ ?>
<option value="<?= $cat['category_id'] ?>">
<?= $cat['category_name'] ?>
</option>
<?php } ?>
</select>

<h5>Select Authors</h5>
<?php while($a=$authors->fetch_assoc()){ ?>
<input type="checkbox" name="authors[]" value="<?= $a['author_id'] ?>">
<?= $a['author_name'] ?><br>
<?php } ?>

<br>
<button class="btn btn-primary" name="submit">Save</button>
</form>

<?php include 'footer.php'; ?>