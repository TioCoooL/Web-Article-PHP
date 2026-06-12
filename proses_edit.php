<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['nama']) || !isset($_POST['table'])) { header("Location: admin_dashboard.php"); exit(); }

$table = $_POST['table'];
$id_col = $_POST['id_col'];
$id_val = mysqli_real_escape_string($conn, $_POST['id_val']);
$query = "";

if ($table == 'usersarticle') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    
    // Mengecek apakah password diganti atau tidak
    if(!empty($_POST['password'])){
        $password = md5($_POST['password']);
        $query = "UPDATE usersarticle SET Name='$name', NIM='$nim', Password='$password' WHERE `$id_col`='$id_val'";
    } else {
        $query = "UPDATE usersarticle SET Name='$name', NIM='$nim' WHERE `$id_col`='$id_val'";
    }

} elseif ($table == 'products') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $short = mysqli_real_escape_string($conn, $_POST['short_description']);
    $long = mysqli_real_escape_string($conn, $_POST['long_description']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $query = "UPDATE products SET name='$name', short_description='$short', long_description='$long', image='$image' WHERE `$id_col`='$id_val'";

} elseif ($table == 'internship') {
    $avatar = mysqli_real_escape_string($conn, $_POST['avatar']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan']);
    $query = "UPDATE internship SET avatar='$avatar', nama='$nama', nim='$nim', jurusan='$jurusan' WHERE `$id_col`='$id_val'";

} elseif ($table == 'testimonials') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $query = "UPDATE testimonials SET name='$name', message='$message' WHERE `$id_col`='$id_val'";
}

if (mysqli_query($conn, $query)) {
    header("Location: admin_dashboard.php?table=$table");
} else {
    echo "Error updating record: " . mysqli_error($conn);
}
mysqli_close($conn);
?>