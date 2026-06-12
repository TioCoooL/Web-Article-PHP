<?php
session_start();
include "koneksi.php";

$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$nim = mysqli_real_escape_string($conn, $_POST['nim']);
$password = md5($_POST['password']);

$query = mysqli_query(
    $conn,
    "SELECT * FROM usersarticle
     WHERE Name='$nama'
     AND NIM='$nim'
     AND Password='$password'"
);

if(mysqli_num_rows($query) > 0){

    $_SESSION['nama'] = $nama;
    $_SESSION['nim'] = $nim;

    header("Location: admin_dashboard.php");
    exit();

}else{

    header("Location: login.php?error=1");
    exit();

}
?>