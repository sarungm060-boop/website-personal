<?php

include '../../config/koneksi.php';

$judul = $_POST['judul'];
$tagline = $_POST['tagline'];
$badge = $_POST['badge'];

$query = mysqli_query($conn, "SELECT * FROM hero WHERE id=1");
$data = mysqli_fetch_assoc($query);

$foto1 = $data['foto1'];
$foto2 = $data['foto2'];
$foto3 = $data['foto3'];
$foto4 = $data['foto4'];

$uploadDir = "../../assets/images/";

/* FOTO 1 */
if (isset($_FILES['foto1']) && $_FILES['foto1']['error'] == 0) {

    $foto1 = time() . '_' . basename($_FILES['foto1']['name']);

    move_uploaded_file(
        $_FILES['foto1']['tmp_name'],
        $uploadDir . $foto1
    );
}

/* FOTO 2 */
if (isset($_FILES['foto2']) && $_FILES['foto2']['error'] == 0) {

    $foto2 = time() . '_' . basename($_FILES['foto2']['name']);

    move_uploaded_file(
        $_FILES['foto2']['tmp_name'],
        $uploadDir . $foto2
    );
}

/* FOTO 3 */
if (isset($_FILES['foto3']) && $_FILES['foto3']['error'] == 0) {

    $foto3 = time() . '_' . basename($_FILES['foto3']['name']);

    move_uploaded_file(
        $_FILES['foto3']['tmp_name'],
        $uploadDir . $foto3
    );
}

/* FOTO 4 */
if (isset($_FILES['foto4']) && $_FILES['foto4']['error'] == 0) {

    $foto4 = time() . '_' . basename($_FILES['foto4']['name']);

    move_uploaded_file(
        $_FILES['foto4']['tmp_name'],
        $uploadDir . $foto4
    );
}

mysqli_query($conn, "
UPDATE hero SET
badge='$badge',
judul='$judul',
tagline='$tagline',
foto1='$foto1',
foto2='$foto2',
foto3='$foto3',
foto4='$foto4'
WHERE id=1
");

header("Location: hero.php");
exit;