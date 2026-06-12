<?php //include('auth_library.php'); ?>
<?php include('connection.php'); ?>

<?php
$book_id = $_GET['book_id'];
$result = $conn->query("SELECT * FROM Books WHERE book_id=$book_id");
$book = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title   = $_POST['title'];
    $author  = $_POST['author'];
    $category  = $_POST['category'];
    $quantity = $_POST['quantity'];


    $sql = "UPDATE Books SET
            title='$title', author='$author', category='$category', quantity='$quantity'
            WHERE book_id=$book_id";

    if ($conn->query($sql)) {
        echo "<script>alert('Book updated successfully!'); window.location='view_books.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book - SLMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h2>Edit Book</h2>
<form method="POST">
     <input type="text" name="title" value="<?php echo $book['title']; ?>" required>
    <input type="text" name="author" value="<?php echo $book['author']; ?>" required>
    <input type="text" name="category" value="<?php echo $book['category']; ?>" required>
    <input type="number" name="quantity" value="<?php echo $book['quantity']; ?>" required>
    <button type="submit">Update</button>
</form>
</body>
</html>
