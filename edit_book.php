<?php
include 'config.php';
include 'header.php';

$id = $_GET['id'];

$book = $conn->query("SELECT * FROM books WHERE book_id=$id")->fetch_assoc();
$authors = $conn->query("SELECT * FROM authors");
$categories = $conn->query("SELECT * FROM categories");

$currentAuthors = [];
$res = $conn->query("SELECT author_id FROM book_author WHERE book_id=$id");
while($row=$res->fetch_assoc()){
    $currentAuthors[] = $row['author_id'];
}

if(isset($_POST['update'])){
    $title = $_POST['title'];
    $year = $_POST['year'];
    $category = $_POST['category'];

    $conn->query("UPDATE books 
                  SET title='$title',
                      publish_year='$year',
                      category_id='$category'
                  WHERE book_id=$id");

    // delete old relations
    $conn->query("DELETE FROM book_author WHERE book_id=$id");

    // insert new relations
    foreach($_POST['authors'] as $author){
        $conn->query("INSERT INTO book_author(book_id,author_id)
                      VALUES('$id','$author')");
    }

    header("Location: books.php");
}
?>

<h3>Edit Book</h3>

<form method="POST">

<input type="text" name="title"
class="form-control mb-2"
value="<?= $book['title'] ?>">

<input type="number" name="year"
class="form-control mb-2"
value="<?= $book['publish_year'] ?>">

<select name="category" class="form-control mb-2">
<?php while($cat=$categories->fetch_assoc()){ ?>
<option value="<?= $cat['category_id'] ?>"
<?= $cat['category_id']==$book['category_id']?'selected':'' ?>>
<?= $cat['category_name'] ?>
</option>
<?php } ?>
</select>

<h5>Select Authors</h5>

<?php while($a=$authors->fetch_assoc()){ ?>
<input type="checkbox" name="authors[]"
value="<?= $a['author_id'] ?>"
<?= in_array($a['author_id'],$currentAuthors)?'checked':'' ?>>
<?= $a['author_name'] ?><br>
<?php } ?>

<br>
<button class="btn btn-primary" name="update">Update</button>
</form>

<?php include 'footer.php'; ?>