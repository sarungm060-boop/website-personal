<?php

include '../../config/koneksi.php';

$id = $_POST['id'];
$jumlah_siswa = $_POST['jumlah_siswa'];
$jumlah_guru = $_POST['jumlah_guru'];
$program_unggulan = $_POST['program_unggulan'];
$akreditasi = $_POST['akreditasi'];

mysqli_query($conn, "
UPDATE stats SET
jumlah_siswa='$jumlah_siswa',
jumlah_guru='$jumlah_guru',
program_unggulan='$program_unggulan',
akreditasi='$akreditasi'
WHERE id='$id'
");

header("Location: stats.php");
exit;