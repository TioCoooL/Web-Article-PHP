<?php
    include "header.php";
    include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>KATALOG PRODUK</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>
    <body>        
        <div class="container py-5">
            <h1 class="text-center">PRODUK KATALOG</h1>
            <br>
            <p class="text-center">Eksplorasi berbagai hasil karya, penelitian, dan produk kreatif karya Mahasiswa serta Dosen.</p>
        </div>
        
        <div class="container border py-5">
            <div class="row g-4">
                <?php
                    $servername = "localhost";
                    $username = "root";
                    $password = "";
                    $dbname = "codelab";

                    $conn = mysqli_connect($servername, $username, $password, $dbname);

                    if (!$conn) {
                        die("Connection failed: " . mysqli_connect_error());
                    }

                    $sql = "SELECT id, name, short_description, image FROM products";
                    $result = mysqli_query($conn, $sql);

                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <div class="col-md-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <img src="<?php echo !empty($row['image']) ? $row['image'] : 'produk1.jpg'; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>" style="object-fit: cover; height: 250px;">
                                    <div class="card-body d-flex flex-column">
                                        <h3 class="card-title h5"><b><?php echo $row['name']; ?></b></h3>
                                        <p class="card-text text-muted flex-grow-1">
                                            <?php echo $row['short_description']; ?>
                                        </p>
                                        <a href="products_details.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100 mt-2">CEK DETAILS</a>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                    } else {
                        echo '<div class="col-12 text-center"><p class="text-muted">Belum ada produk yang tersedia.</p></div>';
                    }
                    mysqli_close($conn);
                ?>
            </div>
        </div>
    </body>
</html>
<?php
    include "footer.php";
?>