<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Area</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff;
            overflow-x: hidden;
        }
        .login-container {
            min-height: 100vh;
        }
        .login-sidebar {
            background: url('https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?q=80&w=2564&auto=format&fit=crop') no-repeat center center;
            background-size: cover;
            position: relative;
            min-height: 100vh;
        }
        .login-sidebar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(78, 115, 223, 0.9), rgba(54, 185, 204, 0.9));
        }
        .sidebar-content {
            position: relative;
            z-index: 2;
            color: white;
            padding: 4rem;
        }
        .login-form-section {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4rem;
            background-color: #fff;
        }
        .login-form-box {
            width: 100%;
            max-width: 450px;
        }
        .form-title {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        .form-subtitle {
            color: var(--secondary-color);
            margin-bottom: 2rem;
        }
        .input-group-text {
            background-color: #f8f9fc;
            border-color: #eaecf4;
            color: #b7b9cc;
        }
        .form-control {
            height: 50px;
            background-color: #f8f9fc;
            border-color: #eaecf4;
            font-size: 0.95rem;
            padding-left: 15px;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: var(--primary-color);
            background-color: #fff;
        }
        .btn-login {
            height: 50px;
            background-color: var(--primary-color);
            border: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.2);
            transition: all 0.3s;
        }
        .btn-login:hover {
            background-color: #375ad3;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(78, 115, 223, 0.3);
        }
        .copyright-text {
            color: var(--secondary-color);
            font-size: 0.85rem;
            margin-top: 3rem;
        }
        @media (max-width: 991.98px) {
            .login-sidebar {
                min-height: 300px;
                padding: 2rem;
            }
            .sidebar-content {
                padding: 1rem;
                text-align: center;
            }
            .login-form-section {
                padding: 3rem 2rem;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row g-0 login-container">
            
            <div class="col-lg-6 d-none d-lg-block login-sidebar">
                <div class="sidebar-content h-100 d-flex flex-column justify-content-center">
                    <h1 class="display-4 fw-bold mb-3">Sistem Informasi</h1>
                    <p class="lead mb-0">Kelola data dan aktivitas Anda dengan aman dan efisien dalam satu platform terintegrasi.</p>
                </div>
            </div>

            <div class="col-lg-6 login-form-section">
                <div class="login-form-box">
                    <div class="mb-4">
                        <h2 class="form-title h1">Selamat Datang Kembali!</h2>
                        <p class="form-subtitle">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
                    </div>

                    <?php 
                    if(isset($_GET['pesan'])){
                        if($_GET['pesan'] == "gagal"){
                            echo "<div class='alert alert-danger d-flex align-items-center mb-4' role='alert'><i class='bi bi-exclamation-triangle-fill me-2'></i>Login gagal! Username atau password salah.</div>";
                        } else if($_GET['pesan'] == "logout"){
                            echo "<div class='alert alert-success d-flex align-items-center mb-4' role='alert'><i class='bi bi-check-circle-fill me-2'></i>Anda telah berhasil logout.</div>";
                        } else if($_GET['pesan'] == "belum_login"){
                            echo "<div class='alert alert-warning d-flex align-items-center mb-4' role='alert'><i class='bi bi-lock-fill me-2'></i>Silakan login untuk mengakses halaman admin.</div>";
                        }
                    }
                    ?>

                    <form method="post" action="cek_login.php">
                        <div class="mb-4">
                            <label class="form-label fw-medium small text-uppercase text-secondary">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan username Anda" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <div class="d-flex justify-content-between">
                                <label class="form-label fw-medium small text-uppercase text-secondary">Password</label>
                                <a href="#" class="text-decoration-none small fw-medium text-primary">Lupa Password?</a>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password Anda" required>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-login btn-lg rounded-pill">
                                MASUK SEKARANG <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>

                    <div class="text-center copyright-text">
                        © 2025 Raditya Kama. All rights reserved.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>