<?php
    include "header.php";
    include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Detail Produk</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>
    <body>
        <div class="container py-5">
            <a href="products.php" class="btn btn-outline-secondary">&larr; Kembali ke Katalog</a>
        </div>

        <?php
            // Inisialisasi variabel bawaan jika ID tidak ditemukan
            $name = "Produk Tidak Ditemukan";
            $short_description = "";
            $long_description = "Detail produk yang Anda cari tidak tersedia atau telah dihapus.";
            $image = "produk1.jpg"; 

            // Cek parameter ID di URL seperti pada task_07_profile.php
            if (isset($_GET['id'])) {
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "codelab";

                $conn = mysqli_connect($servername, $username, $password, $dbname);

                if (!$conn) {
                    die("Connection failed: " . mysqli_connect_error());
                }

                // Amankan parameter input ID
                $id = mysqli_real_escape_string($conn, $_GET['id']); 
                
                // Mengambil kolom long_description dari database
                $sql = "SELECT name, short_description, long_description, image FROM products WHERE id = '$id'";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                    $name = $row['name'];
                    $short_description = $row['short_description'];
                    $long_description = $row['long_description'];
                    $image = !empty($row['image']) ? $row['image'] : 'produk1.jpg';
                }
                mysqli_close($conn);
            }
        ?>

        <div class="container py-3">
            <div class="row align-items-center g-5">
                <div class="col-md-6 text-center">
                    <img src="<?php echo $image; ?>" alt="<?php echo $name; ?>" class="img-fluid rounded shadow-sm" style="max-height: 450px; width: 100%; object-fit: contain;">
                </div>
                <div class="col-md-6">
                    <h1 class="display-5 fw-bold"><?php echo $name; ?></h1>
                    <p class="text-secondary"><i><?php echo $short_description; ?></i></p>
                    <hr class="my-4">
                    <h2 class="h4 text-dark"><b>Deskripsi Lengkap</b></h2>
                    <p class="lead text-muted" style="text-align: justify; line-height: 1.8; font-size: 16px;">
                        <?php echo nl2br($long_description); ?>
                    </p>
                </div>
            </div>
        </div>
        <br><br><br>
    </body>
</html>
<?php
    include "footer.php";
?>