<?php //include('auth_library.php'); ?>
<?php include('connection.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Books - SLMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h2>Books Management</h2>
<a href="add_book.php">➕ Add New Book</a> |
<a href="dashboard.php">🏠 Back to Dashboard</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Quantity</th>
        <th>Actions</th>
    </tr>

<?php
$result = $conn->query("SELECT * FROM Books ORDER BY book_id DESC");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['book_id']}</td>
                <td>{$row['title']}</td>
                <td>{$row['author']}</td>
                <td>{$row['category']}</td>
                <td>{$row['quantity']}</td>
                <td>
                    <a href='edit_book.php?book_id={$row['book_id']}'>Edit</a> |
                    <a href='view_books.php?delete={$row['book_id']}' onclick=\"return confirm('Delete this book?');\">Delete</a>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='7'>No books found</td></tr>";
}
include('delete_book.php');
?>
</table>
</body>
</html>
