<?php

include '../../config/koneksi.php';


$id = $_POST['id'];


$nama_sekolah = mysqli_real_escape_string(
    $conn,
    $_POST['nama_sekolah']
);


$npsn = mysqli_real_escape_string(
    $conn,
    $_POST['npsn']
);


$nama_kepsek = mysqli_real_escape_string(
    $conn,
    $_POST['nama_kepsek']
);


$telepon = mysqli_real_escape_string(
    $conn,
    $_POST['telepon']
);


$email = mysqli_real_escape_string(
    $conn,
    $_POST['email']
);


$website = mysqli_real_escape_string(
    $conn,
    $_POST['website']
);


$alamat = mysqli_real_escape_string(
    $conn,
    $_POST['alamat']
);


$maps = mysqli_real_escape_string(
    $conn,
    $_POST['maps']
);


$status_sekolah = mysqli_real_escape_string(
    $conn,
    $_POST['status_sekolah']
);


$akreditasi = mysqli_real_escape_string(
    $conn,
    $_POST['akreditasi']
);


$tahun_berdiri = mysqli_real_escape_string(
    $conn,
    $_POST['tahun_berdiri']
);



$query = mysqli_query($conn, "

UPDATE identitas_sekolah SET

nama_sekolah='$nama_sekolah',

npsn='$npsn',

nama_kepsek='$nama_kepsek',

telepon='$telepon',

email='$email',

website='$website',

alamat='$alamat',

maps='$maps',

status_sekolah='$status_sekolah',

akreditasi='$akreditasi',

tahun_berdiri='$tahun_berdiri'


WHERE id='$id'

");



if ($query) {


    header(
        "Location: identitas.php?success=1"
    );

    exit;



} else {


    echo "Gagal menyimpan data : "

        . mysqli_error($conn);



}

?>