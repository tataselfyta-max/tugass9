<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM peminjaman_kendaraan WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Data</title>
    <style>
        body { font-family: Arial; background: #fefbd8; padding: 20px; }
        h2 { color: #e67e22; }
        form { background: #fff; padding: 20px; border-radius: 5px; }
        input { width: 100%; padding: 10px; margin: 5px 0; }
        input[type=submit] {
            background-color: #e67e22; color: white; border: none; cursor: pointer;
        }
    </style>
</head>
<body>
<h2>Edit Data</h2>
<form method="post">
    <input type="text" name="nama_orang" value="<?php echo $d['nama_orang']; ?>" required>
    <input type="text" name="jenis_kendaraan" value="<?php echo $d['jenis_kendaraan']; ?>" required>
    <input type="text" name="plat_nomer" value="<?php echo $d['plat_nomer']; ?>" required>
    <input type="text" name="no_ktp" value="<?php echo $d['no_ktp']; ?>" required>
    <input type="date" name="tgl_peminjaman" value="<?php echo $d['tgl_peminjaman']; ?>" required>
    <input type="number" name="harga_per_hari" value="<?php echo $d['harga_per_hari']; ?>" required>
    <input type="submit" name="submit" value="Update">
</form>

<?php
if (isset($_POST['submit'])) {
    $nama = $_POST['nama_orang'];
    $jenis = $_POST['jenis_kendaraan'];
    $plat = $_POST['plat_nomer'];
    $ktp = $_POST['no_ktp'];
    $tgl = $_POST['tgl_peminjaman'];
    $harga = $_POST['harga_per_hari'];
     mysqli_query($koneksi, "UPDATE peminjaman_kendaraan SET
        nama_orang='$nama',
        jenis_kendaraan='$jenis',
        plat_nomer='$plat',
        no_ktp='$ktp',
        tgl_peminjaman='$tgl',
        harga_per_hari='$harga'
        WHERE id='$id'
    ");
    echo "<script>window.location='index.php';</script>";
}
?>
</body>
</html>