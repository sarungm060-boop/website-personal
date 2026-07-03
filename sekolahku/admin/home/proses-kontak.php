<?php

include '../../config/koneksi.php';

$id = $_POST['id'];

$nama_sekolah = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
$tagline = mysqli_real_escape_string($conn, $_POST['tagline']);

$alamat_kontak = mysqli_real_escape_string($conn, $_POST['alamat_kontak']);
$alamat_footer = mysqli_real_escape_string($conn, $_POST['alamat_footer']);

$maps = mysqli_real_escape_string($conn, $_POST['maps']);
$maps_embed = mysqli_real_escape_string($conn, $_POST['maps_embed']);

$email = mysqli_real_escape_string($conn, $_POST['email']);
$telepon = mysqli_real_escape_string($conn, $_POST['telepon']);

$facebook = mysqli_real_escape_string($conn, $_POST['facebook']);
$instagram = mysqli_real_escape_string($conn, $_POST['instagram']);
$tiktok = mysqli_real_escape_string($conn, $_POST['tiktok']);
$youtube = mysqli_real_escape_string($conn, $_POST['youtube']);

/* Ambil data lama */
$query = mysqli_query($conn, "
SELECT * FROM kontak
WHERE id='$id'
");

$data = mysqli_fetch_assoc($query);

$logo = $data['logo'];

/* Upload logo baru */
if (!empty($_FILES['logo']['name'])) {

    $logo = time() . "_" . $_FILES['logo']['name'];

    move_uploaded_file(
        $_FILES['logo']['tmp_name'],
        "../../assets/images/" . $logo
    );
}

/* Update database */
$update = mysqli_query($conn, "
UPDATE kontak SET

logo='$logo',
nama_sekolah='$nama_sekolah',
tagline='$tagline',

alamat_kontak='$alamat_kontak',
alamat_footer='$alamat_footer',

maps='$maps',
maps_embed='$maps_embed',

email='$email',
telepon='$telepon',

facebook='$facebook',
instagram='$instagram',
tiktok='$tiktok',
youtube='$youtube'

WHERE id='$id'
");

/* Cek hasil */
if ($update) {

    header("Location: kontak.php?success=1");
    exit;

} else {

    echo "Gagal update data : " . mysqli_error($conn);

}
?>