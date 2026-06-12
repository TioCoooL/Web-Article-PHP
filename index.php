<?php
    include "header.php";
    include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </head>
    <body>
        <!-- Hero -->
        <section>
            <div class="container text-center">
                <div class="row">
                    <h1><b>HUMAN-</b></h1>
                    <h1><b>MACHINE</b></h1>
                    <h2>INTERACTION.</h2>
                    <br>
                    <p class="lead text-muted">Menjembatani Manusia dan Teknologi : <br> Galeri Inovasi HMI Universitas Ma Chung</p>
                </div>
                
                <div class="justify-content-center">
                    <a href="about.php" class="btn bg-info btn-lg">Read More</a>
                </div>
                <br><br>
            </div>
        </section>
        
        <section class="py-4">
            <div class="text-center border container shadow">
                <br>
                <h3><b>SOME PRODUCTS <br> WE MADE</b></h3>
                <br><br>
                <div class="row g-4 justify-content-center">
                    <div class="card style:400px col-md-3 container rounded p-1">
                        <img src="produk1.jpg" alt="mobil" class="img-fluid card-img-top">
                        <div class="card-body">
                            <h5><b>Produk 1</b></h5>
                            <p>loren aosjdao jaosijdao asdjasoidj asdjasdj asdjasdjas iajdaisodja</p>
                        </div>
                    </div>
                    <div class="card style:400px col-md-3 container rounded p-1">
                        <img src="produk1.jpg" alt="mobil" class="img-fluid card-img-top">
                        <div class="card-body">
                            <h5><b>Produk 1</b></h5>
                            <p>loren aosjdao jaosijdao asdjasoidj asdjasdj asdjasdjas iajdaisodja</p>
                        </div>
                    </div>
                    <div class="card style:400px col-md-3 container rounded p-1">
                        <img src="produk1.jpg" alt="mobil" class="img-fluid card-img-top">
                        <div class="card-body">
                            <h5><b>Produk 1</b></h5>
                            <p>loren aosjdao jaosijdao asdjasoidj asdjasdj asdjasdjas iajdaisodja</p>
                        </div>
                    </div>
                </div>
                <br>
                <div class="justify-content-center">
                    <a href="products.php" class="btn bg-info btn-lg">And Many More!</a>
                </div>
                <br>
            </div>
        </section>

        <section class="py-5 bg-white text-center">
            <div class="container border rounded p-5 shadow-sm">
                <h2 class="p-1"><b>Testimonials</b></h2> 
                
                <div id="testimoni" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php
                        $conn = mysqli_connect("localhost", "root", "", "codelab");

                        if (!$conn) {
                            die("Connection failed: " . mysqli_connect_error());
                        }

                        $sql = "SELECT * FROM testimonials";
                        $result = mysqli_query($conn, $sql);

                        $index = 0;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $active = ($index === 0) ? "active" : "";
                            echo '
                            <div class="carousel-item ' . $active . '">
                                <div class="row justify-content-center">
                                    <h3 class="h5">' . $row['name'] . '</h3>
                                    <p class="text-muted fst-italic">"' . $row['message'] . '"</p>
                                </div>
                            </div>';
                            $index++;
                        }

                        mysqli_close($conn);
                        ?>

                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#testimoni" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon bg-dark rounded-circle"></span>
                    </button>

                    <button class="carousel-control-next" type="button" data-bs-target="#testimoni" data-bs-slide="next">
                        <span class="carousel-control-next-icon bg-dark rounded-circle"></span>
                    </button>
                </div>
            </div>
        </section>
        
        
    </body>
</html>
<?php 
include "footer.php"; 
?>