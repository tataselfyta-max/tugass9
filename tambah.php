<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
    <style>
        body { font-family: Arial; background: #f0f8ff; padding: 20px; }
        h2 { color: #2c3e50; }
        form { background: #fff; padding: 20px; border-radius: 5px; }
        input, select { width: 100%; padding: 10px; margin: 5px 0; }
        input[type=submit] {
            background-color: #3498db; color: white; border: none; cursor: pointer;
        }
    </style>
</head>
<body>
<h2>Tambah Data Peminjaman</h2>
<form method="post">
    <input type="text" name="nama_orang" placeholder="Nama" required>
    <input type="text" name="jenis_kendaraan" placeholder="Jenis Kendaraan" required>
    <input type="text" name="plat_nomer" placeholder="Plat Nomer" required>
    <input type="text" name="no_ktp" placeholder="No KTP" required>
    <input type="date" name="tgl_peminjaman" required>
    <input type="number" name="harga_per_hari" placeholder="Harga per Hari" required>
    <input type="submit" name="submit" value="Simpan">
</form>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama_orang'];
    $jenis = $_POST['jenis_kendaraan'];
    $plat = $_POST['plat_nomer'];
    $ktp = $_POST['no_ktp'];
    $tgl = $_POST['tgl_peminjaman'];
    $harga = $_POST['harga_per_hari'];

    mysqli_query($koneksi, "INSERT INTO peminjaman_kendaraan VALUES(NULL, '$nama', '$jenis', '$plat', '$ktp', '$tgl', '$harga')");
    echo "<script>window.location='index.php';</script>";
}
?>
</body>
</html>