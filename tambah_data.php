<?php
session_start();
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}
include "header.php";

$table = isset($_GET['table']) ? $_GET['table'] : '';
$allowed_tables = ['usersarticle', 'products', 'internship', 'testimonials'];

if (!in_array($table, $allowed_tables)) {
    echo "<div class='container py-5'><h3>Tabel tidak ditemukan.</h3></div>";
    include "footer.php";
    exit();
}
?>

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0 text-capitalize">Tambah Data: <?php echo $table; ?></h5>
        </div>
        <div class="card-body">
            <form action="proses_tambah.php" method="POST">
                <input type="hidden" name="table" value="<?php echo $table; ?>">

                <?php if ($table == 'usersarticle'): ?>
                    <div class="mb-3">
                        <label>Nama Admin</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" name="nim" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                <?php elseif ($table == 'products'): ?>
                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi Pendek</label>
                        <input type="text" name="short_description" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi Panjang</label>
                        <textarea name="long_description" class="form-control" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Link Gambar / Nama File Gambar</label>
                        <input type="text" name="image" class="form-control" value="produk1.jpg">
                    </div>

                <?php elseif ($table == 'internship'): ?>
                    <div class="mb-3">
                        <label>Link Foto (Avatar)</label>
                        <input type="text" name="avatar" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" name="nim" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" required>
                    </div>

                <?php elseif ($table == 'testimonials'): ?>
                    <div class="mb-3">
                        <label>Nama Pembuat Ulasan</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Pesan / Ulasan</label>
                        <textarea name="message" class="form-control" rows="3" required></textarea>
                    </div>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="admin_dashboard.php?table=<?php echo $table; ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>