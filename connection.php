<?php
// connection.php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "register_loginmax";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Jangan tampilkan credential di produksi — ini untuk debugging lokal
    die("Connection failed: " . mysqli_connect_error());
}
?>
