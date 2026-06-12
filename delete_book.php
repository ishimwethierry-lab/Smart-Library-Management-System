<?php
 include('connection.php');
 
if (isset($_GET['delete'])) {
    $book_id = $_GET['delete'];
    $conn->query("DELETE FROM Books WHERE book_id=$book_id");
    header("Location: view_books.php");
    exit;
}
?>