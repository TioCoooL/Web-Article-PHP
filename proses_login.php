<?php
session_start();
include "koneksi.php";

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$password = $_POST['password'];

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

    header("Location: index.php");
    exit();

}else{

    header("Location: login.php?error=1");
    exit();

}
?>