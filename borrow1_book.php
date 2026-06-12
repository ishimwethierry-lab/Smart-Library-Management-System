<?php
include('connection.php');

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id   = $_POST['member_id'];
    $book_id     = $_POST['book_id'];
    $borrow_date = $_POST['borrow_date'];
    $return_date = $_POST['return_date'];


     if (!$member_id || !$book_id || !$borrow_date || !$return_date) { 

        $msg = "<div class='msg-error'>All fields are required.</div>";

    } else {

        $stmt = mysqli_prepare($conn, "INSERT INTO Borrowings (member_id, book_id, borrow_date, return_date) VALUES (?, ?, ?, ?)");
        
        mysqli_stmt_bind_param($stmt, "iiss", $member_id, $book_id, $borrow_date, $return_date);

        if (mysqli_stmt_execute($stmt)) {
 
            $msg = "<div class='msg-success'>Borrowing recorded successfully.</div>";

        } else {

            $msg = "<div class='msg-error'>Error: " . mysqli_error($conn) . "</div>";

        }

    }

}

$members = mysqli_query($conn, "SELECT member_id, full_name FROM Members ORDER BY full_name");
$books   = mysqli_query($conn, "SELECT book_id, title FROM Books ORDER BY title");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Record Of Borrowings</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <a href="dashboard.php">🏠 Back to Dashboard</a>
    <form action="" method="post">
        <h1>Record Of Borrowings</h1>
    <label for="">Members</label><br>
    <select name="member_id" require>

        <option value="">---- Select a members -----</option>

        <?php while ($m = mysqli_fetch_assoc($members)): ?>

            <option value="<?= $m['member_id'] ?>"><?= htmlspecialchars($m['full_name']) ?></option>

        <?php endwhile; ?>

    </select><br><br>
     <label for="">Books</label><br>
    <select name="book_id" required>

        <option value="">----- Select a book -----</option>

         <?php while ($b = mysqli_fetch_assoc($books)): ?>

            <option value="<?= $b['book_id'] ?>"><?= htmlspecialchars($b['title']) ?></option>

        <?php endwhile; ?>

    </select><br><br>

<label for="">Enter borrow date:</label><br>

    <input type="date" name="borrow_date" required><br><br>

    <label for="">Enter return date:</label><br>

    <input type="date" name="return_date" required><br><br>

     <button type="submit">Save Borrowing Transaction</button>
    <form>
</body>
</html>