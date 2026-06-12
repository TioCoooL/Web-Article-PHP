<?php
session_start();

// PROTEKSI: Jika belum login, kembalikan ke halaman login
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit();
}

include "header.php";
include "koneksi.php";

// Menentukan tabel mana yang sedang dipilih (Default: usersarticle)
$allowed_tables = ['usersarticle', 'products', 'internship', 'testimonials'];
$table = isset($_GET['table']) && in_array($_GET['table'], $allowed_tables) ? $_GET['table'] : 'usersarticle';

// Mengambil data dari tabel yang dipilih
$query = "SELECT * FROM `$table`";
$result = mysqli_query($conn, $query);
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><b>Admin Dashboard</b></h2>
        <span class="badge bg-success fs-6">Selamat Datang, <?php echo $_SESSION['nama']; ?></span>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="list-group shadow-sm">
                <div class="list-group-item bg-dark text-white fw-bold">Database Tables</div>
                <a href="?table=usersarticle" class="list-group-item list-group-item-action <?php echo $table == 'usersarticle' ? 'active' : ''; ?>">Admin Users</a>
                <a href="?table=products" class="list-group-item list-group-item-action <?php echo $table == 'products' ? 'active' : ''; ?>">Products</a>
                <a href="?table=internship" class="list-group-item list-group-item-action <?php echo $table == 'internship' ? 'active' : ''; ?>">Internship</a>
                <a href="?table=testimonials" class="list-group-item list-group-item-action <?php echo $table == 'testimonials' ? 'active' : ''; ?>">Testimonials</a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-capitalize">Data: <b><?php echo $table; ?></b></h5>
                    <a href="tambah_data.php?table=<?php echo $table; ?>" class="btn btn-sm btn-primary">+ Add New Data</a>
                </div>
                <div class="card-body overflow-auto">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <?php
                                // Menampilkan Header Kolom secara Otomatis
                                if (mysqli_num_rows($result) > 0) {
                                    $first_row = mysqli_fetch_assoc($result);
                                    foreach ($first_row as $column_name => $value) {
                                        echo "<th>$column_name</th>";
                                    }
                                    echo "<th>Actions</th>";
                                    // Reset pointer result kembali ke awal setelah mengambil header
                                    mysqli_data_seek($result, 0); 
                                } else {
                                    echo "<th>Data Kosong</th>";
                                }
                                ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    // Asumsi kolom pertama selalu ID/Primary Key untuk keperluan Edit/Delete
                                    $first_col_key = array_key_first($row); 
                                    $id_val = $row[$first_col_key]; 

                                    foreach ($row as $col_name => $value) {
                                        // Membatasi teks panjang agar tabel tidak rusak
                                        $display_value = (strlen($value) > 50) ? substr($value, 0, 50) . "..." : $value;
                                        echo "<td>$display_value</td>";
                                    }
                                    
                                    // Tombol Aksi
                                    echo "<td style='white-space: nowrap;'>
                                            <a href='edit_data.php?table=$table&col=$first_col_key&id=$id_val' class='btn btn-sm btn-warning'>Edit</a>
                                            <a href='delete.php?table=$table&col=$first_col_key&id=$id_val' class='btn btn-sm btn-danger' onclick='return confirm(\"Hapus data ini?\")'>Delete</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='100%' class='text-center text-muted py-4'>Tidak ada data di tabel ini.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>