<?php
// login.php
require_once __DIR__ . '/init.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = $_POST['username'] ?? '';
  $password = $_POST['password'] ?? '';

  $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
  $stmt->execute([$username]);
  $user = $stmt->fetch();

  // NOTE: gunakan password_verify jika password di-hash
  if ($user && $password === $user['password']) {
    unset($user['password']);
    $_SESSION['user'] = $user;
    header('Location: /index.php');
    exit;
  }

  $error = 'Username / password salah.';
}
?>

<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <title>Login - Perpustakaan</title>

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
      color: #ffffffff;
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

    .btn-tambah-buku {
      background-color: #A8BCA3 !important;
      border-color: #A8BCA3 !important;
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

    .right-content p {
      font-size: 25px;
      opacity: 0.9;
    } 

    strong {
      font-size: 50px;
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

          <h2 class="fw-bold mb-4 text-center"><i class="bi bi-box-arrow-in-right"></i> Login</h2>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> <?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3 input-group">
              <span class="input-group-text"><i class="bi bi-person"></i></span>
              <input type="text" name="username" class="form-control" placeholder="Username" required>
            </div>

            <div class="mb-3 input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>

            <button class="btn btn-primary w-100 py-2 mt-2" type="submit">Login</button>
          </form>

          <p class="mt-3 text-center text-white">
            Belum punya akun? <a href="/register.php">Daftar</a>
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