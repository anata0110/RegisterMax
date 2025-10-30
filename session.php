<?php
// session.php
session_start();

// jika belum di-set atau false -> redirect ke login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>
