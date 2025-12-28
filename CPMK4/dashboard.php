<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:login.php?pesan=belum_login");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --sidebar-width: 250px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fc;
            overflow-x: hidden;
        }

        #wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            min-height: 100vh;
            color: white;
            position: fixed;
            transition: all 0.3s;
            z-index: 1000;
        }

        .sidebar-brand {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .nav-item .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 1rem 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }

        .nav-item .nav-link:hover, .nav-item .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left: 4px solid white;
        }

        .nav-item .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        #content-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            display: flex;
            flex-direction: column;
        }

        .topbar {
            height: 70px;
            background-color: white;
            box-shadow: 0 .15rem 1.75rem 0 rgba(58,59,69,.15);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            justify-content: flex-end;
        }

        .main-content {
            padding: 2rem;
        }

        .status-card {
            background: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58,59,69,.05);
            overflow: hidden;
            position: relative;
        }

        .status-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 6px;
            background: var(--success-color);
        }

        .status-indicator-pulse {
            width: 12px;
            height: 12px;
            background-color: var(--success-color);
            border-radius: 50%;
            position: relative;
            display: inline-block;
        }

        .status-indicator-pulse::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            border: 2px solid var(--success-color);
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(3); opacity: 0; }
        }

        .btn-action {
            font-size: 0.85rem;
            padding: 0.5rem 1.2rem;
            border-radius: 30px;
        }

        @media (max-width: 768px) {
            .sidebar { margin-left: -250px; }
            #content-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div id="wrapper">
        
        <ul class="navbar-nav sidebar accordion">
            <a class="sidebar-brand text-decoration-none text-white" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="bi bi-grid-fill"></i>
                </div>
                <div class="sidebar-brand-text mx-3">AdminPanel</div>
            </a>

            <li class="nav-item mt-3">
                <a class="nav-link active" href="#">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-people"></i>
                    <span>Manajemen User</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="bi bi-gear"></i>
                    <span>Pengaturan</span>
                </a>
            </li>
            
            <div class="mt-auto mb-4 px-3">
                <a href="logout.php" class="btn btn-outline-light w-100 btn-sm">
                    <i class="bi bi-box-arrow-left me-2"></i>Logout
                </a>
            </div>
        </ul>

        <div id="content-wrapper">
            <nav class="topbar">
                <div class="d-flex align-items-center">
                    <div class="me-3 text-end d-none d-sm-block">
                        <span class="small text-gray-600 d-block">Halo, Admin</span>
                        <span class="fw-bold text-dark"><?php echo ucfirst($_SESSION['username']); ?></span>
                    </div>
                    <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['username']; ?>&background=4e73df&color=fff" width="40" height="40">
                </div>
            </nav>

            <div class="main-content">
                
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800 fw-bold">Dashboard Overview</h1>
                    <a href="#" class="btn btn-sm btn-primary shadow-sm rounded-pill px-3">
                        <i class="bi bi-download me-1"></i> Generate Report
                    </a>
                </div>

                <div class="row">
                    <div class="col-xl-12 col-md-12 mb-4">
                        <div class="status-card p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="status-indicator-pulse me-3"></div>
                                        <span class="text-uppercase text-success fw-bold small ls-1">System Health: Good</span>
                                    </div>
                                    <h3 class="fw-bold text-dark mb-2">Operasional Sistem Stabil</h3>
                                    <p class="text-muted mb-4">
                                        Koneksi basis data terhubung aman. Tidak ditemukan anomali atau aktivitas mencurigakan dalam 24 jam terakhir. Sistem siap digunakan.
                                    </p>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-primary btn-action">
                                            <i class="bi bi-activity me-2"></i>Cek Detail
                                        </button>
                                        <button class="btn btn-outline-secondary btn-action">
                                            Dismiss
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center d-none d-md-block">
                                    <i class="bi bi-shield-check text-gray-300" style="font-size: 6rem; color: #e3e6f0;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 py-2" style="border-left: 4px solid #4e73df !important;">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">Server Uptime</div>
                                        <div class="h5 mb-0 fw-bold text-gray-800">99.9%</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-hdd-stack fs-2 text-gray-300" style="color: #dddfeb;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 py-2" style="border-left: 4px solid #1cc88a !important;">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs fw-bold text-success text-uppercase mb-1">Database Latency</div>
                                        <div class="h5 mb-0 fw-bold text-gray-800">24ms</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-lightning-charge fs-2 text-gray-300" style="color: #dddfeb;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 py-2" style="border-left: 4px solid #36b9cc !important;">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs fw-bold text-info text-uppercase mb-1">Active Sessions</div>
                                        <div class="h5 mb-0 fw-bold text-gray-800">1</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-person-workspace fs-2 text-gray-300" style="color: #dddfeb;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>