<?php

include '../../config/koneksi.php';

$id = $_POST['id'];

$nama_sekolah = mysqli_real_escape_string(
    $conn,
    $_POST['nama_sekolah']
);

$tagline = mysqli_real_escape_string(
    $conn,
    $_POST['tagline']
);

$visi = mysqli_real_escape_string(
    $conn,
    $_POST['visi']
);

$misi = mysqli_real_escape_string(
    $conn,
    $_POST['misi']
);

$update = mysqli_query($conn, "
UPDATE visi SET
nama_sekolah = '$nama_sekolah',
tagline = '$tagline',
visi = '$visi',
misi = '$misi'
WHERE id = '$id'
");

if ($update) {

    header("Location: visi.php?success=1");
    exit;

} else {

    echo "Gagal menyimpan data : " . mysqli_error($conn);

}
?>