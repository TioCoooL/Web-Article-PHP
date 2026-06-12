<?php
session_start();
if (!isset($_SESSION['nama'])) { header("Location: login.php"); exit(); }
include "header.php";
include "koneksi.php";

$table = $_GET['table'];
$col = $_GET['col']; // Nama kolom ID
$id = $_GET['id'];   // Nilai ID

// Mengambil data lama dari database
$query = "SELECT * FROM `$table` WHERE `$col` = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if(!$data){
    echo "<div class='container py-5'>Data tidak ditemukan.</div>"; include "footer.php"; exit();
}
?>

<div class="container py-5">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-warning">
            <h5 class="mb-0 text-capitalize">Edit Data: <?php echo $table; ?></h5>
        </div>
        <div class="card-body">
            <form action="proses_edit.php" method="POST">
                <input type="hidden" name="table" value="<?php echo $table; ?>">
                <input type="hidden" name="id_col" value="<?php echo $col; ?>">
                <input type="hidden" name="id_val" value="<?php echo $id; ?>">

                <?php if ($table == 'usersarticle'): ?>
                    <div class="mb-3">
                        <label>Nama Admin</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $data['Name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?php echo $data['NIM']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Password Baru (Kosongkan jika tidak ingin mengubah password)</label>
                        <input type="password" name="password" class="form-control">
                    </div>

                <?php elseif ($table == 'products'): ?>
                    <div class="mb-3">
                        <label>Nama Produk</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $data['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi Pendek</label>
                        <input type="text" name="short_description" class="form-control" value="<?php echo $data['short_description']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Deskripsi Panjang</label>
                        <textarea name="long_description" class="form-control" rows="4" required><?php echo $data['long_description']; ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="text" name="image" class="form-control" value="<?php echo $data['image']; ?>">
                    </div>

                <?php elseif ($table == 'internship'): ?>
                    <div class="mb-3">
                        <label>Link Avatar</label>
                        <input type="text" name="avatar" class="form-control" value="<?php echo $data['avatar']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="<?php echo $data['nama']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" name="nim" class="form-control" value="<?php echo $data['nim']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Jurusan</label>
                        <input type="text" name="jurusan" class="form-control" value="<?php echo $data['jurusan']; ?>" required>
                    </div>

                <?php elseif ($table == 'testimonials'): ?>
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $data['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Pesan</label>
                        <textarea name="message" class="form-control" rows="3" required><?php echo $data['message']; ?></textarea>
                    </div>
                <?php endif; ?>

                <div class="mt-4">
                    <a href="admin_dashboard.php?table=<?php echo $table; ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>