<?php
include "config.php";
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
$result = mysqli_query($conn, "SELECT * FROM tabel_lembur");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Lembur</title>
<style>
body {
    background: #f4f6fa;
    font-family: 'Poppins', sans-serif;
}
.container {
    width: 90%;
    margin: 40px auto;
    background: #fff;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #333;
}
a.btn {
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 6px;
    color: white;
}
.btn-success { background: #28a745; }
.btn-danger { background: #dc3545; }
.btn-warning { background: #ffc107; color: black; }
.btn-primary { background: #007bff; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
table th, table td {
    border: 1px solid #ccc;
    padding: 10px;
    text-align: center;
}
table th {
    background: #5563DE;
    color: white;
}
</style>
</head>
<body>
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h2>📋 Data Lembur</h2>
        <div>
            <a href="tambah.php" class="btn btn-success">+ Tambah</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Tanggal</th>
            <th>Mulai</th>
            <th>Selesai</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
        <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['nama_karyawan']; ?></td>
            <td><?= $row['tanggal_lembur']; ?></td>
            <td><?= $row['jam_mulai']; ?></td>
            <td><?= $row['jam_selesai']; ?></td>
            <td><?= $row['keterangan']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id_lembur']; ?>" class="btn btn-warning">Edit</a>
                <a href="hapus.php?id=<?= $row['id_lembur']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
