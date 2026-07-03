<?php


include '../../config/koneksi.php';



$id = $_POST['id'];


$nama_sekolah = mysqli_real_escape_string(
    $conn,
    $_POST['nama_sekolah']
);


$tahun_berdiri = mysqli_real_escape_string(
    $conn,
    $_POST['tahun_berdiri']
);



$sejarah = mysqli_real_escape_string(
    $conn,
    $_POST['sejarah']
);




$query = mysqli_query(
    $conn,

    "
UPDATE sejarah SET

nama_sekolah='$nama_sekolah',

tahun_berdiri='$tahun_berdiri',

sejarah='$sejarah'


WHERE id='$id'

"

);




if ($query) {


    header("Location: sejarah.php?success=1");

    exit;


} else {


    echo "Gagal update : " . mysqli_error($conn);


}
