<?php

include '../config/koneksi.php';

$id = $_POST['id'];

$nama_sekolah = $_POST['nama_sekolah'];
$alamat = $_POST['alamat'];
$telepon = $_POST['telepon'];
$email = $_POST['email'];

$visi = $_POST['visi'];
$misi = $_POST['misi'];

$nama_kepsek = $_POST['nama_kepsek'];
$sambutan = $_POST['sambutan'];

/* ambil data lama */
$query = mysqli_query(
    $conn,
    "SELECT * FROM profil_sekolah WHERE id='$id'"
);

$data = mysqli_fetch_assoc($query);

$foto_kepsek = $data['foto_kepsek'];

/* upload foto baru */
if (
    isset($_FILES['foto_kepsek']) &&
    $_FILES['foto_kepsek']['name'] != ''
) {

    $foto_kepsek =
        time() . '_' . $_FILES['foto_kepsek']['name'];

    move_uploaded_file(
        $_FILES['foto_kepsek']['tmp_name'],
        "../assets/images/" . $foto_kepsek
    );
}

mysqli_query($conn, "
UPDATE profil_sekolah SET

nama_sekolah='$nama_sekolah',
alamat='$alamat',
telepon='$telepon',
email='$email',

visi='$visi',
misi='$misi',

nama_kepsek='$nama_kepsek',
foto_kepsek='$foto_kepsek',
sambutan='$sambutan'

WHERE id='$id'
");

header("Location: profil-sekolah.php");
exit;