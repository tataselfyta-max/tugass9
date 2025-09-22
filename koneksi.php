<?php
$host = "localhost";
$user = "xirpl3-29";
$pass = "0082506339";
$db = "db_xirpl3-29_1";

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>


