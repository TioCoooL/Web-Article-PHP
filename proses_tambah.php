<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['nama']) || !isset($_POST['table'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$table = $_POST['table'];
$query = "";

// Mengamankan data berdasarkan tabel yang dipilih
if ($table == 'usersarticle') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $password = md5($_POST['password']); // Enkripsi MD5
    $query = "INSERT INTO usersarticle (Name, NIM, Password) VALUES ('$name', '$nim', '$password')";

} elseif ($table == 'products') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $short = mysqli_real_escape_string($conn, $_POST['short_description']);
    $long = mysqli_real_escape_string($conn, $_POST['long_description']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $query = "INSERT INTO products (name, short_description, long_description, image) VALUES ('$name', '$short', '$long', '$image')";

} elseif ($table == 'internship') {
    $avatar = mysqli_real_escape_string($conn, $_POST['avatar']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $query = "INSERT INTO internship (avatar, nama, nim, jurusan) VALUES ('$avatar', '$nama', '$nim', '$jurusan')";

} elseif ($table == 'testimonials') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $query = "INSERT INTO testimonials (name, message) VALUES ('$name', '$message')";
}

if (mysqli_query($conn, $query)) {
    header("Location: admin_dashboard.php?table=$table");
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);
?>