<?php
session_start();
include "koneksi.php";

// Proteksi akses
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}

// Mengecek apakah 3 parameter penting dikirim melalui URL
if (isset($_GET['table']) && isset($_GET['col']) && isset($_GET['id'])) {
    
    // 1. Amankan parameter dari injeksi
    $table = mysqli_real_escape_string($conn, $_GET['table']);
    $column = mysqli_real_escape_string($conn, $_GET['col']);
    $id_to_delete = mysqli_real_escape_string($conn, $_GET['id']);

    // 2. Daftar tabel yang diizinkan untuk dihapus (Keamanan ekstra)
    $allowed_tables = ['usersarticle', 'products', 'internship', 'testimonials'];
    
    if (in_array($table, $allowed_tables)) {
        // 3. Eksekusi query dinamis
        $sql = "DELETE FROM `$table` WHERE `$column` = '$id_to_delete'";

        if (mysqli_query($conn, $sql)) {
            // Kembali ke halaman admin dengan tabel yang sedang aktif
            header("Location: admin_dashboard.php?table=$table"); 
            exit();
        } else {
            echo "Error deleting record: " . mysqli_error($conn);
        }
    } else {
        echo "Aksi tidak diizinkan pada tabel ini.";
    }
} else {
    echo "Parameter tidak lengkap.";
}

mysqli_close($conn);
?>