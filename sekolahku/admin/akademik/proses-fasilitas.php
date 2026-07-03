<?php


include '../../config/koneksi.php';



$id = $_POST['id'];



function uploadFoto($nama, $lama)
{


    if ($_FILES[$nama]['name']) {


        $file = time() . '_' . $_FILES[$nama]['name'];


        move_uploaded_file(

            $_FILES[$nama]['tmp_name'],

            "../../assets/images/" . $file

        );


        return $file;


    }


    return $lama;


}






$foto_fasilitas1 = uploadFoto(
    'foto_fasilitas1',
    $_POST['foto_lama1'] ?? ''
);



$foto_fasilitas2 = uploadFoto(
    'foto_fasilitas2',
    $_POST['foto_lama2'] ?? ''
);



for ($i = 1; $i <= 4; $i++) {


    ${"galeri" . $i} = uploadFoto(

        "galeri" . $i,

        $_POST["galeri_lama" . $i] ?? ''

    );


}







mysqli_query(
    $conn,


    "

UPDATE fasilitas SET


nama_sekolah='$_POST[nama_sekolah]',


deskripsi='$_POST[deskripsi]',


ruang_kelas='$_POST[ruang_kelas]',

perpustakaan='$_POST[perpustakaan]',

lab='$_POST[lab]',

lapangan='$_POST[lapangan]',



judul_fasilitas1='$_POST[judul_fasilitas1]',

deskripsi_fasilitas1='$_POST[deskripsi_fasilitas1]',

foto_fasilitas1='$foto_fasilitas1',




judul_fasilitas2='$_POST[judul_fasilitas2]',

deskripsi_fasilitas2='$_POST[deskripsi_fasilitas2]',

foto_fasilitas2='$foto_fasilitas2',



galeri1='$galeri1',

galeri2='$galeri2',

galeri3='$galeri3',

galeri4='$galeri4',



lingkungan1='$_POST[lingkungan1]',

lingkungan2='$_POST[lingkungan2]',

lingkungan3='$_POST[lingkungan3]',

lingkungan4='$_POST[lingkungan4]'



WHERE id='$id'


"

);




header("Location:fasilitas.php?success=1");

exit;


?>