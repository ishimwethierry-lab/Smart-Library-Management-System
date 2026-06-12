<?php
include 'connection.php';

$sql = "SELECT br.borrow_id, m.full_name, bk.title, br.borrow_date, br.return_date
        FROM  Borrowings br
        INNER JOIN members m ON br.member_id = m.member_id
        INNER JOIN Books bk ON br.book_id = bk.book_id
        ORDER BY br.borrow_id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Borrowing Report</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <a href="dashboard.php">🏠 Back to Dashboard</a>
  <h2>Borrowing History Report</h2>
<table>
  <tr>
    <th>Borrow ID</th>
    <th>Member Name</th>
    <th>Book Title</th>
    <th>Borrow Date</th>
    <th>Return Date</th>
  </tr>
<?php while ($r = mysqli_fetch_assoc($result)): ?>
  <tr>
    <td><?= $r['borrow_id'] ?></td>
    <td><?= htmlspecialchars($r['full_name']) ?></td>
    <td><?= htmlspecialchars($r['title']) ?></td>
    <td><?= $r['borrow_date'] ?></td>
    <td><?= $r['return_date'] ?></td>
  </tr>
<?php endwhile; ?>
</table>

</body>
</html>