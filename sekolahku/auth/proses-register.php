<?php


include '../config/koneksi.php';



$nama = mysqli_real_escape_string(
    $conn,
    $_POST['nama_lengkap']
);



$username = mysqli_real_escape_string(
    $conn,
    $_POST['username']
);



$password = password_hash(
    $_POST['password'],
    PASSWORD_DEFAULT
);




// cek username

$cek = mysqli_query(
    $conn,

    "SELECT * FROM admin 
WHERE username='$username'"
);



if (mysqli_num_rows($cek) > 0) {


    echo "

<script>

alert('Username sudah digunakan');

location='register.php';

</script>

";


    exit;


}




mysqli_query(

    $conn,

    "

INSERT INTO admin

(
username,
password,
nama_lengkap

)

VALUES

(

'$username',
'$password',
'$nama'

)

"

);




echo "

<script>

alert('Registrasi berhasil');

location='login.php';

</script>

";


?>