<?php
session_start();

include "config.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // buat ulang session baru
        session_regenerate_id(true);

        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // kalau mau pakai cookie
        setcookie("username", $user['username'], time() + 3600, "/");
        setcookie("role", $user['role'], time() + 3600, "/");

        header("Location: index.php");
        exit;
    } else {
        echo "Username atau password salah!";
    }
}
