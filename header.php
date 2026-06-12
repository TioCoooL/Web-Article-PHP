<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Inovasi HMI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container py-3">
        <div class="row align-items-center">
            <div class="col-md-3">
                <a href="index.php" class="navbar-brand h3"><img src="logo-umc.png" alt="logo-umc" class="img-fluid" style="max-height:100px;"></a>
            </div>
            <div class="col-md-9 text-end">
                <a href="index.php" class="mx-2 text-decoration-none">Home</a>
                <a href="about.php" class="mx-2 text-decoration-none">About Us</a>
                <a href="products.php" class="mx-2 text-decoration-none">Products</a>
                <a href="achievement.php" class="mx-2 text-decoration-none">Achievement</a>

                <?php if(isset($_SESSION['nama'])): ?>
                    <a href="admin_dashboard.php" class="mx-2 text-decoration-none text-warning fw-bold">Admin Panel</a>
                    <a href="logout.php" class="mx-3 btn btn-sm btn-outline-danger">Logout (<?php echo $_SESSION['nama']; ?>)</a>
                <?php else: ?>
                    <a href="login.php" class="mx-3 btn btn-sm btn-primary">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <hr class="m-0">
    <br>