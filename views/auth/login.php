<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin - Thư viện</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #001f3f 0%, #003366 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            transition: transform 0.3s;
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .form-control {
            border-radius: 50px;
            padding: 12px 20px;
            border: 1px solid #eee;
            background-color: #f8f9fa;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 31, 63, 0.1);
            border-color: #001f3f;
        }
        .btn-login {
            border-radius: 50px;
            padding: 12px;
            background-color: #001f3f;
            border: none;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background-color: #003366;
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(0, 31, 63, 0.3);
        }
        .input-group-text {
            background: transparent;
            border: none;
            color: #001f3f;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="d-inline-block bg-light rounded-circle p-3 mb-2">
                <i class="fas fa-lock fa-3x text-navy" style="color: #001f3f;"></i>
            </div>
            <h2 class="fw-bold" style="color: #001f3f;">Đăng nhập</h2>
            <p class="text-muted small">Chào mừng trở lại, Admin!</p>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success border-0 rounded-pill text-center py-2 small mb-3">
                Đăng ký thành công! Đăng nhập ngay.
            </div>
        <?php endif; ?>

        <form action="index.php?action=do-login" method="POST">
            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user-shield"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" required>
                </div>
            </div>
            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                </div>
            </div>
            <button type="submit" class="btn btn-login btn-primary w-100 text-white mb-3 shadow-sm">
                Xác nhận Đăng nhập
            </button>
        </form>

        <div class="text-center">
            <a href="index.php?action=register" class="text-decoration-none small" style="color: #2ecc71;">Chưa có tài khoản? Đăng ký</a>
            <hr>
            <a href="index.php?action=landing" class="text-muted small"><i class="fas fa-arrow-left me-1"></i>Về trang chủ</a>
        </div>
    </div>
</body>
</html>
