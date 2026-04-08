<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS PRO | Hệ Thống Quản Lý Thư Viện</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Inter & Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Montserrat:wght@800&display=swap" rel="stylesheet">
    <!-- AOS CSS (Animate On Scroll) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --navy-dark: #001f3f;
            --navy-light: #003366;
            --accent: #f1c40f; /* Vàng hổ phách */
            --white: #ffffff;
            --light-gray: #f8f9fa;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--white);
            color: #1a1a1a;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        h1, h2, h3, .navbar-brand {
            font-family: 'Montserrat', sans-serif;
        }

        /* --- Dynamic Navbar --- */
        .navbar {
            transition: all 0.4s ease-in-out;
            padding: 25px 0;
            background: transparent;
        }
        .navbar.scrolled {
            background: var(--navy-dark);
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            color: var(--navy-dark) !important;
            transition: color 0.3s;
        }
        .navbar.scrolled .navbar-brand {
            color: var(--white) !important;
        }
        .nav-link {
            color: var(--navy-dark) !important;
            font-weight: 600;
            margin-left: 30px;
            transition: color 0.3s;
        }
        .navbar.scrolled .nav-link {
            color: rgba(255,255,255,0.8) !important;
        }
        .navbar.scrolled .nav-link:hover {
            color: var(--white) !important;
        }

        /* --- Hero Section (Navy Theme) --- */
        .hero-container {
            min-height: 95vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 160px 20px 100px 20px;
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy-light) 100%);
            color: var(--white);
            text-align: center;
            position: relative;
        }
        .hero-content {
            max-width: 900px;
            z-index: 2;
        }
        .hero-title {
            font-weight: 800;
            font-size: 4.8rem;
            line-height: 1.1;
            margin-bottom: 35px;
            letter-spacing: -2px;
            text-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        .hero-description {
            font-size: 1.4rem;
            opacity: 0.9;
            margin-bottom: 50px;
            font-weight: 300;
            max-width: 750px;
            margin-left: auto;
            margin-right: auto;
        }

        /* --- Buttons --- */
        .btn-premium {
            padding: 18px 50px;
            border-radius: 100px;
            font-weight: 700;
            font-size: 1.1rem;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-lms-primary {
            background-color: var(--accent);
            color: var(--navy-dark);
            box-shadow: 0 10px 30px rgba(241, 196, 15, 0.3);
            border: 2px solid var(--accent);
        }
        .btn-lms-primary:hover {
            background-color: var(--white);
            border-color: var(--white);
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.4);
            color: var(--navy-dark);
        }
        .btn-lms-outline {
            border: 2px solid rgba(255, 255, 255, 0.4);
            color: var(--white);
            margin-left: 20px;
        }
        .btn-lms-outline:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--white);
            transform: translateY(-8px);
            color: var(--white);
        }

        /* --- Features Section --- */
        .feature-card {
            border-radius: 24px;
            background: #fff;
            transition: all 0.4s ease;
            border: 1px solid #f0f0f0;
        }
        .feature-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            border-color: var(--navy-dark);
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            background: rgba(0, 31, 63, 0.05);
            color: var(--navy-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px auto;
            transition: 0.3s;
        }
        .feature-card:hover .icon-circle {
            background: var(--navy-dark);
            color: var(--white);
        }

        /* --- Value Proposition --- */
        .benefit-item {
            background: #fff;
            padding: 35px;
            border-radius: 24px;
            transition: 0.3s;
            border: 1px solid #eee;
        }
        .benefit-item:hover {
            border-color: var(--accent);
        }

        @media (max-width: 992px) {
            .hero-title { font-size: 3rem; }
            .btn-lms-outline { margin-left: 0; margin-top: 15px; display: block; }
            .btn-lms-primary { display: block; }
            .navbar { background: var(--white); padding: 15px 0; border-bottom: 1px solid #eee; }
            .navbar-brand { color: var(--navy-dark) !important; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-book-reader me-2"></i>LMS PRO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="#">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Tính năng</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Giá trị</a></li>
                    <li class="nav-item ms-lg-4">
                        <a href="index.php?action=login" class="btn btn-outline-dark rounded-pill px-4">
                            Đăng nhập
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section (Navy Theme) -->
    <header class="hero-container">
        <div class="container" data-aos="zoom-in" data-aos-duration="1200">
            <div class="hero-content mx-auto">
                <span class="badge rounded-pill bg-white bg-opacity-10 text-white mb-4 px-4 py-2 border border-white border-opacity-25">EDITION 2026 • PREMIER ACCESS</span>
                <h1 class="hero-title">Kiến Tạo Tương Lai <br>Cho Thư Viện Của Bạn</h1>
                <p class="hero-description text-center mx-auto">
                    Giải pháp quản trị chuyên nghiệp, bảo mật tuyệt đối và dễ dàng vận hành. 
                    Tối ưu hóa quy trình mượn trả và kiểm soát tài chính chỉ trong một nền tảng.
                </p>
                <div class="hero-actions">
                    <a href="index.php?action=register" class="btn btn-premium btn-lms-primary">Bắt đầu ngay</a>
                    <a href="index.php?action=login" class="btn btn-premium btn-lms-outline">Khám phá hệ thống</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold fs-1" style="color: var(--navy-dark);">Tính năng nổi bật</h2>
                <div class="mx-auto bg-navy" style="width: 50px; height: 3px; background: var(--navy-dark); border-radius: 10px;"></div>
            </div>
            
            <div class="row g-4 text-center">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 feature-card p-5 border-0">
                        <div class="icon-circle">
                            <i class="fas fa-microchip fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Số hóa kho sách</h4>
                        <p class="text-muted">Quản lý và cập nhật danh mục sách theo thời gian thực một cách chính xác nhất.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 feature-card p-5 border-0">
                        <div class="icon-circle">
                            <i class="fas fa-coins fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Tài chính minh bạch</h4>
                        <p class="text-muted">Hệ thống tự động tính tiền cọc, tiền phạt và hoàn trả nhanh chóng cho thành viên.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card h-100 feature-card p-5 border-0">
                        <div class="icon-circle">
                            <i class="fas fa-user-shield fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Dữ liệu biệt lập</h4>
                        <p class="text-muted">Dữ liệu của bạn là duy nhất và được bảo vệ nghiêm ngặt trong không gian riêng.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section (Centered Text) -->
    <section id="about" class="py-5" style="background-color: var(--light-gray);">
        <div class="container py-5 text-center">
            <div class="max-width: 800px; margin: 0 auto;" data-aos="fade-up">
                <h2 class="fw-bold fs-1 mb-4" style="color: var(--navy-dark);">Tại sao nên sử dụng LMS PRO?</h2>
                <p class="fs-5 text-muted mb-5">Được tin dùng bởi các nhà quản trị thư viện hàng đầu nhờ sự nhất quán và ổn định.</p>
                
                <div class="row g-4 text-start">
                    <div class="col-md-6" data-aos="fade-right">
                        <div class="benefit-item h-100 bg-white">
                            <h5 class="fw-bold"><i class="fas fa-check-circle text-success me-2"></i> Bảo mật hàng đầu</h5>
                            <p class="text-muted mb-0">Hệ thống mã hóa dữ liệu giúp bảo vệ tuyệt đối các giao dịch mượn trả và thông tin thành viên.</p>
                        </div>
                    </div>
                    <div class="col-md-6" data-aos="fade-left">
                        <div class="benefit-item h-100 bg-white">
                            <h5 class="fw-bold"><i class="fas fa-check-circle text-success me-2"></i> Tối ưu trải nghiệm</h5>
                            <p class="text-muted mb-0">Giao diện nhất quán từ hệ thống công cộng đến trang quản trị nội bộ giúp bạn vận hành dễ dàng.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-5 bg-white border-top">
        <div class="container text-center">
            <h4 class="fw-bold mb-4 text-navy" style="color: var(--navy-dark);">LMS PRO</h4>
            <div class="social-links mb-4">
                <a href="#" class="text-navy mx-3 fs-5" style="color: var(--navy-dark);"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-navy mx-3 fs-5" style="color: var(--navy-dark);"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-navy mx-3 fs-5" style="color: var(--navy-dark);"><i class="fab fa-linkedin"></i></a>
            </div>
            <p class="mb-0 text-muted small">&copy; 2026 Library Management System. Crafted for consistency.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 900, once: true });

        window.onscroll = function() {
            var nav = document.getElementById('mainNav');
            if (window.pageYOffset > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        };
    </script>
</body>
</html>
