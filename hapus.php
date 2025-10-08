<?php
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tabel_lembur WHERE id_lembur='$id'");
header("Location: index.php");
?>
