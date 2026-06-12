<?php
    include "header.php";
    include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HMI Achievement Portfolio</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    font-family: Arial, sans-serif;
    background: #f6f8fa;
}

/* Navbar */
.navbar {
    background: #0d1117;
}
.navbar-brand, .nav-link {
    color: white !important;
}

/* Hero */
.hero {
    background: linear-gradient(to right, #0d1117, #161b22);
    color: white;
    padding: 80px 20px;
    text-align: center;
}
.hero h1 {
    font-size: 3rem;
    font-weight: bold;
}
.hero p {
    font-size: 1.2rem;
    color: #c9d1d9;
}

/* Section Title */
.section-title {
    text-align: center;
    margin-bottom: 40px;
    font-weight: bold;
    color: #0d1117;
}

/* Cards */
.card {
    border: none;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    transition: 0.3s;
}
.card:hover {
    transform: translateY(-5px);
}

/* Achievement */
.achievement-box {
    text-align: center;
    padding: 30px;
    background: white;
    border-radius: 15px;
}

/* Gallery */
.gallery img {
    width: 100%;
    border-radius: 10px;
}

/* Contact */
.contact-section {
    background: white;
    padding: 50px;
    border-radius: 15px;
}

/* Footer GitHub Style */
.footer {
    margin-top: 60px;
    padding: 20px;
    background: #0d1117;
    color: #c9d1d9;
    text-align: center;
    border-top: 1px solid #30363d;
}
.footer a {
    color: #58a6ff;
    text-decoration: none;
    margin: 0 10px;
}
.footer a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<!-- Hero -->
<section class="hero">
<div class="container">
<h1>Human Machine Interaction</h1>
<p>HMI (Human Machine Interaction) adalah bidang yang mempelajari interaksi antara manusia dan mesin, dengan fokus pada desain, evaluasi, dan implementasi sistem yang memudahkan pengguna dalam berinteraksi dengan teknologi.</p>
</div>
</section>

<!-- About -->
<section id="about" class="py-5">
<div class="container">
<h2 class="section-title">About HMI</h2>
<p class="text-center">
HMI (Human Machine Interaction) adalah bidang yang mempelajari interaksi antara manusia dan mesin, dengan fokus pada desain, evaluasi, dan implementasi sistem yang memudahkan pengguna dalam berinteraksi dengan teknologi. HMI mencakup berbagai aspek seperti antarmuka pengguna, pengalaman pengguna, dan ergonomi untuk menciptakan solusi yang efektif dan intuitif.
</p>
</div>
</section>

<!-- Achievements -->
<section id="achievements" class="py-5">
<div class="container">
<h2 class="section-title">Achievements</h2>
<div class="row g-4">
<div class="col-md-4">
<div class="achievement-box">
<h3>25+</h3>
<p>Completed HMI Projects</p>
</div>
</div>
<div class="col-md-4">
<div class="achievement-box">
<h3>5+</h3>
<p>National Awards</p>
</div>
</div>
<div class="col-md-4">
<div class="achievement-box">
<h3>10+</h3>
<p>Industrial Collaborations</p>
</div>
</div>
</div>
</div>
</section>

<!-- Projects -->
<section id="projects" class="py-5 bg-light">
<div class="container">
<h2 class="section-title">Featured Projects</h2>
<div class="row g-4">
<div class="col-md-4">
<div class="card p-3">
<h5>Kacamata translate</h5>
<p>Kacamata yang dapat membantu orang tuli untuk menerjemahkan suara ke bentuk text</p>
</div>
</div>
<div class="col-md-4">
<div class="card p-3">
<h5>Mouse Difabel</h5>
<p>Mouse yang dirancang untuk membantu orang dengan disabilitas.</p>
</div>
</div>
<div class="col-md-4">
<div class="card p-3">
<h5>ROS Raspberry Pi</h5>
<p>robot deteksi objek menggunakan Raspberry Pi dan ROS.</p>
</div>
</div>
</div>
</div>
</section>

<!-- Gallery -->
<section id="gallery" class="py-5">
<div class="container">
<h2 class="section-title">Gallery</h2>
<div class="row g-4 gallery">
<div class="col-md-4"><img src="WhatsApp Image 2026-04-16 at 13.05.22.jpeg" style="height: 60%;"></div>
<div class="col-md-4"><img src="C:\Users\momo\Downloads\programming web\Page2\022a0000-0aff-0242-9702-08daef30ae58_w1200_h630.png" alt="" style="height: 60%;"></div>
<div class="col-md-4"><img src="DSC06508-1024x576.jpg" alt="" style="height: 60%;"></div>
</div>
</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
    include "footer.php";
?>