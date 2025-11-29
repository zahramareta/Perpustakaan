<?php
// register.php (bisa juga diterapkan ke login.php)
require_once __DIR__ . '/init.php';
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Daftar Akun - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #F8F1DE;
            font-family: "Outfit", sans-serif;
        }

        .auth-container {
            min-height: 100vh;
        }

        .auth-box {
            max-width: 400px;
            width: 100%;
            background: #C5A485;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 30px;
            transition: transform 0.3s;
        }

        .auth-box:hover {
            transform: translateY(-5px);
        }
        
        .auth-box h2 {
            color: #A8BCA3;
        }

        .form-control:focus {
            border-color: #A8BCA3;
            box-shadow: 0 0 0 0.2rem rgba(37, 117, 252, 0.25);
        }

        .input-group-text {
            background-color: #A8BCA3;
            color: white;
            border: none;
        }

        .btn-primary {
            background-color: #A8BCA3;
            border: none;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #A8BCA3;
        }

        .title-white {
            color: white !important;
        }

        .right-panel {
            background: url('https://asset.kompas.com/crops/igaQ1HjZ_rcJNITmsu7G2vxnB7E=/429x39:5529x3439/1200x800/data/photo/2021/05/10/609931bb5334c.jpg') center/cover no-repeat;
            position: relative;
        }

        .right-panel::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        .right-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            padding: 20px;
        }

        strong {
            font-size: 50px;
        }

        .right-content p {
            font-size: 25px;
            opacity: 0.9;
        }

        @media (max-width: 992px) {
            .right-panel {
                min-height: 45vh;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid auth-container d-flex">
        <div class="row flex-grow-1">

            <!-- LEFT FORM -->
            <div class="col-lg-6 d-flex justify-content-center align-items-center">
                <div class="auth-box">

                    <h2 class="fw-bold mb-4 text-center title-white">
                        <i class="bi bi-person-plus-fill"></i> Registration
                    </h2>

                    <?php if (isset($_GET['error']) && $_GET['error'] == 'userexists'): ?>
                        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> Username sudah digunakan.</div>
                    <?php elseif (isset($_GET['error']) && $_GET['error'] == 'empty'): ?>
                        <div class="alert alert-warning"><i class="bi bi-exclamation-circle-fill"></i> Semua field harus diisi.</div>
                    <?php endif; ?>

                    <form action="/actions/register_action.php" method="POST">
                        <div class="mb-3 input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>

                        <div class="mb-3 input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" name="full_name" class="form-control" placeholder="Nama Lengkap" required>
                        </div>

                        <div class="mb-3 input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <button class="btn btn-primary w-100 py-2 mt-2" type="submit">Daftar</button>
                    </form>

                    <p class="mt-3 text-center text-white">
                        Sudah punya akun? <a href="/login.php">Login</a>
                    </p>

                </div>
            </div>

            <!-- RIGHT PANEL -->
            <div class="col-lg-6 right-panel d-flex justify-content-center align-items-center">
                <div class="right-content">
                    <strong>BacaYuk.id</strong>
                    <p>Jelajahi buku favoritmu kapan pun, dimana pun.</p>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>