<?php
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM tabel_lembur WHERE id_lembur='$id'");
$data = mysqli_fetch_assoc($q);
if (isset($_POST['update'])) {
    $nama=$_POST['nama'];
    $tgl=$_POST['tanggal'];
    $mulai=$_POST['mulai'];
    $selesai=$_POST['selesai'];
    $ket=$_POST['keterangan'];
    mysqli_query($conn,"UPDATE tabel_lembur SET nama_karyawan='$nama',tanggal_lembur='$tgl',jam_mulai='$mulai',jam_selesai='$selesai',keterangan='$ket' WHERE id_lembur='$id'");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Data</title>
<style>
body { background:#eef1f7; font-family:'Poppins',sans-serif;}
.container { width:50%; margin:50px auto; background:white; padding:20px; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.1);}
label { font-weight:bold; }
input, textarea { width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #ccc; }
button { padding:10px 15px; border:none; border-radius:8px; cursor:pointer; color:white;}
.btn-primary { background:#007bff; }
.btn-secondary { background:gray; }
</style>
</head>
<body>
<div class="container">
<h2>Edit Data Lembur</h2>
<form method="post">
    <label>Nama Karyawan</label>
    <input type="text" name="nama" value="<?= $data['nama_karyawan']; ?>" required>
    <label>Tanggal Lembur</label>
    <input type="date" name="tanggal" value="<?= $data['tanggal_lembur']; ?>" required>
    <label>Jam Mulai</label>
    <input type="time" name="mulai" value="<?= $data['jam_mulai']; ?>" required>
    <label>Jam Selesai</label>
    <input type="time" name="selesai" value="<?= $data['jam_selesai']; ?>" required>
    <label>Keterangan</label>
    <textarea name="keterangan"><?= $data['keterangan']; ?></textarea>
    <button class="btn-primary" name="update">Update</button>
    <a href="index.php" class="btn-secondary" style="padding:10px 15px; text-decoration:none; color:white;">Kembali</a>
</form>
</div>
</body>
</html>
