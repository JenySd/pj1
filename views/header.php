<?php
// Bắt đầu session nếu chưa có
if(session_status() == PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Lý Thư Viện</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --navy-dark: #001f3f;
            --navy-light: #003366;
            --sidebar-width: 260px;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f9;
            overflow-x: hidden;
        }
        
        /* Sidebar Styles */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, var(--navy-dark) 0%, var(--navy-light) 100%);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            background: rgba(0,0,0,0.1);
            text-align: center;
        }
        #sidebar ul.components {
            padding: 20px 0;
        }
        #sidebar ul li {
            padding: 10px 20px;
            font-size: 1.1em;
            display: block;
            transition: 0.3s;
        }
        #sidebar ul li a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        #sidebar ul li:hover {
            background: rgba(255,255,255,0.1);
        }
        #sidebar ul li:hover a {
            color: white;
        }
        #sidebar ul li.active {
            background: #f1c40f;
            color: var(--navy-dark);
        }
        #sidebar ul li.active a {
            color: var(--navy-dark);
            font-weight: bold;
        }
        #sidebar ul li i {
            margin-right: 15px;
            width: 20px;
            text-align: center;
        }
        
        /* Main Content Styles */
        #content {
            width: calc(100% - var(--sidebar-width));
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
            margin-left: var(--sidebar-width);
        }
        
        .top-navbar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        @media (max-width: 768px) {
            #sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            #content { width: 100%; margin-left: 0; }
            #sidebar.active { margin-left: 0; }
        }

        /* LOADING SPINNER */
        #loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: opacity 0.4s ease;
        }
        .spinner-custom {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #001f3f;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- LOADER OVERLAY -->
    <div id="loader-wrapper">
        <div class="spinner-custom mb-3"></div>
        <div class="fw-bold text-navy small text-uppercase" style="letter-spacing: 1px;">Đang xử lý...</div>
    </div>

    <div class="wrapper d-flex">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h4 class="fw-bold mb-0 text-warning"><i class="fas fa-book-reader me-2"></i>LMS PRO</h4>
            </div>

            <ul class="list-unstyled components">
                <?php $current_action = $_GET['action'] ?? 'dashboard'; ?>
                <li class="<?= $current_action == 'landing' ? 'active' : '' ?>">
                    <a href="index.php?action=landing"><i class="fas fa-home"></i> Về trang chủ</a>
                </li>
                <hr class="mx-3 opacity-25">
                <li class="<?= $current_action == 'dashboard' ? 'active' : '' ?>">
                    <a href="index.php?action=dashboard"><i class="fas fa-tachometer-alt"></i> Tổng quan</a>
                </li>
                <li class="<?= $current_action == 'books' ? 'active' : '' ?>">
                    <a href="index.php?action=books"><i class="fas fa-book"></i> Kho sách</a>
                </li>
                <li class="<?= $current_action == 'members' ? 'active' : '' ?>">
                    <a href="index.php?action=members"><i class="fas fa-users"></i> Thành viên</a>
                </li>
                <li class="<?= $current_action == 'loans' ? 'active' : '' ?>">
                    <a href="index.php?action=loans"><i class="fas fa-exchange-alt"></i> Mượn/Trả sách</a>
                </li>
                <li class="<?= $current_action == 'lookup' ? 'active' : '' ?>">
                    <a href="index.php?action=lookup"><i class="fas fa-search"></i> Tra cứu nhanh</a>
                </li>
            </ul>
            
            <div class="px-3 mt-5">
                <a href="index.php?action=logout" class="btn btn-outline-light w-100 btn-sm">
                    <i class="fas fa-sign-out-alt me-2"></i>Đăng xuất
                </a>
            </div>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <div class="top-navbar">
                <h5 class="mb-0 fw-bold text-navy">
                    <i class="fas fa-university me-2"></i><?= $_SESSION['library_name'] ?? 'Thư Viện' ?>
                </h5>
                <div class="user-info d-flex align-items-center">
                    <span class="me-3 small text-muted">Xin chào, <strong>Admin</strong></span>
                    <div class="bg-navy-dark text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; background: #001f3f;">
                        <i class="fas fa-user-tie"></i>
                    </div>
                </div>
            </div>
            
            <div class="container-fluid">
