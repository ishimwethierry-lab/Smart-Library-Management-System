<?php
include 'connection.php';

$keyword = trim($_GET['keyword'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search Books</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <h2>Search Books by Title</h2>
  <a href="dashboard.php">🏠 Back to Dashboard</a>
<form method="get">
    <label>Enter title keyword</label>
    <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="e.g. Clean">
    <button type="submit">Search</button>
</form>
<?php if ($keyword !== ''):
    $stmt = mysqli_prepare($conn, "SELECT * FROM Books WHERE title LIKE ?");
    $like = "%$keyword%";
    mysqli_stmt_bind_param($stmt, "s", $like);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
?>
<table>
  <tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>Quantity</th>
  </tr>

<?php if (mysqli_num_rows($res) === 0): ?>

  <tr><td colspan="5">No books found.</td></tr>

<?php else: while ($row = mysqli_fetch_assoc($res)): ?>

  <tr>
    <td><?= $row['book_id'] ?></td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td><?= htmlspecialchars($row['author']) ?></td>
    <td><?= htmlspecialchars($row['category']) ?></td>
    <td><?= $row['quantity'] ?></td>
  </tr>
<?php endwhile; endif; ?>
</table>
<?php endif; ?>


</body>
</html>