<?php
session_start();

$host = "localhost";
$user = "xiirpl3-29";
$pass = "0072707062";
$db   = "db_xiirpl3-29_2";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
