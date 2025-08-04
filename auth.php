<?php
session_start();

$valid_username = "giri";
$valid_password = "1234";

$username = $_POST['username'];
$password = $_POST['password'];

// Simple check (in real life, use DB + hash)
if ($username === $valid_username && $password === $valid_password) {
    $_SESSION['user'] = $username;
    header("Location: dashboard.php");
} else {
    echo "Invalid credentials. <a href='login.php'>Try again</a>";
}
?>
