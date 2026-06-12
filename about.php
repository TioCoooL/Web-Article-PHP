<?php
    include "header.php";
    include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center mb-4"><b>ABOUT US</b></h1>
    </div>

<div class="container text-center my-5">
    <h2 class="mb-4">OWNER</h2>
    <img src="Romy.jpg" width="150" class="mb-4 rounded">
    <p class="mx-auto text-justify" style="max-width: 800px;">
        <b>Romy Budhi Widodo</b> adalah seorang akademisi dan peneliti di bidang teknik komputer/rekayasa perangkat lunak, 
        khususnya pada Human Machine Interaction, Embedded System, dan komputasi berbasis kecerdasan buatan (artificial intelligence) 
        yang aktif dalam publikasi ilmiah dan pengabdian kepada masyarakat.
        <br><br>
        Pendidikan S1 dari Akademi Teknik Industri Yogyakarta, S2 di bidang sistem informasi, dan S3 di bidang ilmu komputer. 
        Saat ini aktif sebagai dosen dan peneliti di Universitas Ma Chung.
    </p>
</div>

<div class="container text-center my-5">
    <h2 class="mb-5">INTERNSHIP</h2>
    <div class="row g-4">
        <?php
            // Fetch data from the internship table
            $sql = "SELECT avatar, nama, nim, jurusan FROM internship";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                // Loop through the database results
                while($row = mysqli_fetch_assoc($result)) {
                    
                    // If the avatar field is empty, use a default placeholder image
                    $avatar = !empty($row['avatar']) ? $row['avatar'] : 'https://cdn-icons-png.flaticon.com/512/149/149071.png';
                    
                    ?>
                    <div class="col-md-6">
                        <img src="<?php echo $avatar; ?>" class="rounded-circle shadow-sm" style="width: 130px; height: 130px; object-fit: cover;" alt="Avatar">
                        <h5 class="mt-3"><?php echo $row['nama']; ?></h5>
                        <p class="text-muted">(<?php echo $row['nim']; ?>)<br><?php echo $row['jurusan']; ?></p>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="col-12"><p class="text-muted">No internship data found.</p></div>';
            }
        ?>
    </div>
</div>

<?php
    include "footer.php";
?>

</body>
</html>
