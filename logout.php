<?php
session_start();
session_unset();   // hapus semua variabel session
session_destroy(); // hancurkan session

// hapus cookie juga kalau dipakai
if (isset($_COOKIE['username'])) {
    setcookie("username", "", time() - 3600, "/");
}
if (isset($_COOKIE['role'])) {
    setcookie("role", "", time() - 3600, "/");
}

header("Location: login.php");
exit;
