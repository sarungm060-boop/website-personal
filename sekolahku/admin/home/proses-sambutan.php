<?php
include '../../config/koneksi.php';

$id = $_POST['id'];
$nama_kepsek = mysqli_real_escape_string($conn, $_POST['nama_kepsek']);
$sambutan = mysqli_real_escape_string($conn, $_POST['sambutan']);

/* Ambil data lama */
$q = mysqli_query($conn, "SELECT * FROM profil_sekolah WHERE id='$id'");
$data = mysqli_fetch_assoc($q);

$foto_kepsek = $data['foto_kepsek'];

/* Upload foto baru */
if (!empty($_FILES['foto_kepsek']['name'])) {

    $namaFile = time() . "_" . $_FILES['foto_kepsek']['name'];

    move_uploaded_file(
        $_FILES['foto_kepsek']['tmp_name'],
        "../../assets/images/" . $namaFile
    );

    $foto_kepsek = $namaFile;
}

/* Update database */
$update = mysqli_query($conn, "
UPDATE sambutan SET
nama_kepsek = '$nama_kepsek',
sambutan = '$sambutan',
foto_kepsek = '$foto_kepsek'
WHERE id = '$id'
");

/* Cek berhasil atau tidak */
if ($update) {

    header("Location: sambutan.php?success=1");
    exit;

} else {

    echo "Query gagal : " . mysqli_error($conn);

}