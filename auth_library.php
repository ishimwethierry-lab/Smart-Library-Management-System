<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'library') {
    header("Location: login.php");
    exit;
}
?>
