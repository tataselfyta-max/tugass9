<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman Kendaraan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            padding: 20px;
        }
        h2 {
            color: #2c3e50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        table, th, td {
            border: 1px solid #bdc3c7;
        }
        th {
            background-color: #2980b9;
            color: white;
        }
        td {
            padding: 8px;
            text-align: center;
        }
        a.button {
            background-color: #27ae60;
            color: white;
            padding: 8px 12px;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
            display: inline-block;
        }
B        .edit-btn {
     background-color: #f39c12;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
        .hapus-btn {
            background-color: #c0392b;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2>Data Peminjaman Kendaraan</h2>
<a href="tambah.php" class="button">+ Tambah Data</a>
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jenis Kendaraan</th>
        <th>Plat Nomer</th>
        <th>No KTP</th>
        <th>Tanggal</th>
        <th>Harga/Hari</th>
        <th>Aksi</th>
    </tr>
    <?php
    $no = 1;
    $data = mysqli_query($koneksi, "SELECT * FROM peminjaman_kendaraan");
    while($d = mysqli_fetch_array($data)) {
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['nama_orang']; ?></td>
        <td><?php echo $d['jenis_kendaraan']; ?></td>
        <td><?php echo $d['plat_nomer']; ?></td>
        <td><?php echo $d['no_ktp']; ?></td>
        <td><?php echo $d['tgl_peminjaman']; ?></td>
        <td><?php echo number_format($d['harga_per_hari']); ?></td>
 B       <td>
            <a href="ubah.php?id=<?php echo $d['id']; ?>" class="edit-btn">Edit</a>
            <a href="hapus.php?id=<?php echo $d['id']; ?>" class="hapus-btn" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
