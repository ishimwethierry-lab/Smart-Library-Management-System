<?php include('connection.php'); session_start(); ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: dashboard.php");
            exit;
        }
         else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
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
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <input type="email" name="email" placeholder="Email address" required>
    <input type="password" name="password" placeholder="Enter password" required>
    <button type="submit">Login</button>
    <p>Don’t have an account? <a href="register.php">Register</a></p>
</form>
</body>
</html>
