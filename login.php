<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Website</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background: #f5f5f5;
        }

        .login-card{
            width: 450px;
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container vh-100 d-flex justify-content-center align-items-center">

    <div class="card login-card shadow p-4">

        <div class="text-center mb-4">
            <h2>LOGIN</h2>
            <p class="text-muted">Silakan masuk ke website</p>
        </div>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-danger">
                Nama, NIM, atau Password salah!
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Masukkan Nama"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">NIM</label>
                <input
                    type="text"
                    name="nim"
                    class="form-control"
                    placeholder="Masukkan NIM"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan Password"
                    required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>