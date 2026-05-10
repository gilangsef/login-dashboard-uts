<?php
session_start();
$user_db = "admin";
$pass_db = "123";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === $user_db && $pass === $pass_db) {
        $_SESSION['is_logged_in'] = true;
        $_SESSION['username'] = $user;
        header("Location: dashboard.php");
    } else {
        header("Location: index.php?error=1");
    }
}