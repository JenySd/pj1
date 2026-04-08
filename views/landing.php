<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Lý Thư Viện Thông Minh</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }
        .hero-section {
            background: linear-gradient(rgba(0, 31, 63, 0.8), rgba(0, 31, 63, 0.8)), url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .hero-content h1 {
            font-size: 4rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }
        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 40px;
            opacity: 0.9;
        }
        .btn-hero {
            padding: 15px 40px;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 50px;
            transition: all 0.3s;
            text-transform: uppercase;
        }
        .btn-join {
            background-color: #2ecc71;
            color: white;
            border: none;
            margin-right: 15px;
        }
        .btn-join:hover {
            background-color: #27ae60;
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(46, 204, 113, 0.3);
            color: white;
        }
        .btn-login-hero {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }
        .btn-login-hero:hover {
            background-color: white;
            color: #001f3f;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container hero-content">
            <div class="mb-4">
                <i class="fas fa-book-open fa-5x text-warning animate__animated animate__zoomIn"></i>
            </div>
            <h1 class="display-3">Hệ thống quản lý thư viện thông minh</h1>
            <p>Giải pháp quản trị kho sách và độc giả hiện đại, hiệu quả và dễ sử dụng nhất hiện nay.</p>
            <div class="d-flex justify-content-center">
                <a href="index.php?action=register" class="btn btn-hero btn-join shadow">
                    <i class="fas fa-user-plus me-2"></i>Tham gia ngay
                </a>
                <a href="index.php?action=login" class="btn btn-hero btn-login-hero shadow">
                    <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
