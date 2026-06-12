<?php
include('connection.php');
?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $role  = $_POST['role'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password, role)
            VALUES ('$name', '$email', '$password', '$role')";

    if ($conn->query($sql)) {
        echo "<script>alert('Account created successfully!'); window.location='login.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SMART LIBRARY MANAGEMENT SYSTEM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<form method="POST">
    <h2>SMART LIBRARY MANAGEMENT SYSTEM</h2>
    <input type="text" name="name" placeholder="Full name" required>
    <input type="email" name="email" placeholder="Email address" required>
    <input type="password" name="password" placeholder="Create password" required>

    <select name="role" required>
        <option value="">Select role</option>
        <option value="admin">Library</option>
        <!-- <option value="teacher">Teacher</option> -->
        <option value="student">Student</option>
    </select>

    <button type="submit">Register</button>
    <p>Already have an account? <a href="login.php">Login</a></p>
</form>
</body>
</html>
