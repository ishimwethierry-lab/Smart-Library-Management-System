<?php //include('auth_library.php'); ?>
<?php include('connection.php'); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title   = $_POST['title'];
    $author  = $_POST['author'];
    $category  = $_POST['category'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO Books (title, author, category, quantity)
            VALUES (
            '$title', 
            '$author', 
            '$category', 
            '$quantity'
            )
";
    if ($conn->query($sql)) {
        echo "<script>alert('Book added successfully!'); window.location='view_books.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Books - SLMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h2>Add New Book</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Enter Your Title" required>
    <input type="text" name="author" placeholder="Author" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="number" name="quantity" placeholder="Quantity" required>
    <button type="submit">Save Books</button>
</form>
</body>
</html>
