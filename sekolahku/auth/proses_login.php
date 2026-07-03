<?php
session_start();
include '../config/koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM admin WHERE username='$username'"
);

$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_nama'] = $user['nama_lengkap'];

    header("Location: ../admin/dashboard.php");
    exit;

} else {

    echo "Username atau Password salah!";

}
?>