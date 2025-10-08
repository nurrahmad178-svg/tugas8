<?php
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $tgl = $_POST['tanggal'];
    $mulai = $_POST['mulai'];
    $selesai = $_POST['selesai'];
    $ket = $_POST['keterangan'];
    mysqli_query($conn, "INSERT INTO tabel_lembur (nama_karyawan,tanggal_lembur,jam_mulai,jam_selesai,keterangan)
    VALUES('$nama','$tgl','$mulai','$selesai','$ket')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Data</title>
<style>
body { background: #eef1f7; font-family: 'Poppins', sans-serif; }
.container { width: 50%; margin: 50px auto; background: white; padding: 20px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);}
label { font-weight: bold; }
input, textarea { width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 8px; border: 1px solid #ccc; }
button { padding: 10px 15px; border:none; border-radius:8px; cursor:pointer; color:white; }
.btn-primary { background:#007bff; }
.btn-secondary { background:gray; }
</style>
</head>
<body>
<div class="container">
<h2>Tambah Data Lembur</h2>
<form method="post">
    <label>Nama Karyawan</label>
    <input type="text" name="nama" required>
    <label>Tanggal Lembur</label>
    <input type="date" name="tanggal" required>
    <label>Jam Mulai</label>
    <input type="time" name="mulai" required>
    <label>Jam Selesai</label>
    <input type="time" name="selesai" required>
    <label>Keterangan</label>
    <textarea name="keterangan"></textarea>
    <button class="btn-primary" name="simpan">Simpan</button>
    <a href="index.php" class="btn-secondary" style="padding:10px 15px; text-decoration:none; color:white;">Kembali</a>
</form>
</div>
</body>
</html>
