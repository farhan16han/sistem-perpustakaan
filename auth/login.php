<?php
session_start();

if (isset($_SESSION['login'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">

    <div class="login-wrapper">
        <div class="login-card">
            <div class="text-center mb-4">
                <div class="login-icon">
                    <i class="bi bi-book-half"></i>
                </div>
                <h3 class="fw-bold mt-3">Perpustakaan Digital</h3>
                <p class="text-muted">Silakan masuk untuk mengelola data perpustakaan</p>
            </div>

            <?php if ($error == 'gagal') : ?>
                <div class="alert alert-danger alert-modern">
                    <i class="bi bi-exclamation-circle"></i>
                    Username atau password salah!
                </div>
            <?php elseif ($error == 'kosong') : ?>
                <div class="alert alert-warning alert-modern">
                    <i class="bi bi-info-circle"></i>
                    Username dan password wajib diisi!
                </div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST" id="loginForm">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group input-modern">
                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group input-modern">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan password">
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 btn-login" id="btnLogin">
                    <span class="btn-text">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk
                    </span>
                    <span class="btn-loading d-none">
                        <span class="spinner-border spinner-border-sm"></span> Memproses...
                    </span>
                </button>
            </form>

            <div class="text-center mt-4">
                <small class="text-muted">
                    Sistem Informasi Perpustakaan Berbasis Web
                </small>
            </div>
        </div>
    </div>

    <script src="../assets/js/app.js"></script>
</body>
</html>