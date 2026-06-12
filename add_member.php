<?php include('connection.php'); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname   = $_POST['fullname'];
    $phone  = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO members (full_name, phone, address)
            VALUES (
            '$fullname', 
            '$phone', 
            '$address'
            )
";
    if ($conn->query($sql)) {
        echo "<script>alert('Member added successfully!'); window.location='borrow1_book.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Members - SLMS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<h2>Add New Members</h2>
<form method="POST">
    <input type="text" name="fullname" placeholder="Enter Your full name" required>
    <input type="phone" name="phone" placeholder="phone" required>
    <input type="address" name="address" placeholder="address" required>
    <button type="submit">Save Members</button>
</form>
</body>
</html>