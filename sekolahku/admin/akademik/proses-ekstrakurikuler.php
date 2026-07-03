<?php


include '../../config/koneksi.php';



$id = $_POST['id'];




function uploadFoto($nama, $lama)
{


    if (isset($_FILES[$nama]) && $_FILES[$nama]['name'] != "") {


        $file = time() . '_' . $_FILES[$nama]['name'];


        move_uploaded_file(

            $_FILES[$nama]['tmp_name'],

            "../../assets/images/" . $file

        );


        return $file;


    }


    return $lama;


}







for ($i = 1; $i <= 4; $i++) {


    ${"foto_ekskul" . $i}

        =

        uploadFoto(

            "foto_ekskul" . $i,

            $_POST["lama_foto" . $i] ?? ''

        );



}




for ($i = 1; $i <= 4; $i++) {


    ${"galeri" . $i}

        =

        uploadFoto(

            "galeri" . $i,

            $_POST["lama_galeri" . $i] ?? ''

        );


}






mysqli_query(
    $conn,


    "

UPDATE ekstrakurikuler SET


nama_sekolah='$_POST[nama_sekolah]',


deskripsi='$_POST[deskripsi]',


jumlah_peserta='$_POST[jumlah_peserta]',

jumlah_prestasi='$_POST[jumlah_prestasi]',

jumlah_ekskul='$_POST[jumlah_ekskul]',

jumlah_pembina='$_POST[jumlah_pembina]',



judul_ekskul1='$_POST[judul_ekskul1]',

deskripsi_ekskul1='$_POST[deskripsi_ekskul1]',

foto_ekskul1='$foto_ekskul1',



judul_ekskul2='$_POST[judul_ekskul2]',

deskripsi_ekskul2='$_POST[deskripsi_ekskul2]',

foto_ekskul2='$foto_ekskul2',



judul_ekskul3='$_POST[judul_ekskul3]',

deskripsi_ekskul3='$_POST[deskripsi_ekskul3]',

foto_ekskul3='$foto_ekskul3',



judul_ekskul4='$_POST[judul_ekskul4]',

deskripsi_ekskul4='$_POST[deskripsi_ekskul4]',

foto_ekskul4='$foto_ekskul4',



jadwal='$_POST[jadwal]',



galeri1='$galeri1',

galeri2='$galeri2',

galeri3='$galeri3',

galeri4='$galeri4',



prestasi='$_POST[prestasi]'



WHERE id='$id'


"

);




header("Location: ekstrakurikuler.php?success=1");


exit;


?>