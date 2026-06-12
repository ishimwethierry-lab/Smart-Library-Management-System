<?php //include('auth_library.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <title>LIBRARY Dashboard - SLMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h2>Welcome To LIBRARY, <?php //echo $_SESSION['user']['name']; ?> 👋</h2>

<nav>
    <a href="../SMART LIBRARY MANAGEMENT SYSTEM/view_books.php">📘 Manage Books</a> |
    <a href="../SMART LIBRARY MANAGEMENT SYSTEM/borrow1_book.php">📘 Manage Borrowing Book</a> |
    <a href="../SMART LIBRARY MANAGEMENT SYSTEM/add_member.php">📘 Manage Members</a> |
    <a href="../SMART LIBRARY MANAGEMENT SYSTEM/borrowing_report.php">📘 Manage Borrowing Report</a> |
    <a href="../SMART LIBRARY MANAGEMENT SYSTEM/search_book.php">Search Book</a> |
    <a href="logout.php">🚪 Logout</a>
</nav>
<hr>
</body>
</html>
