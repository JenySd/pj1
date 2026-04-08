<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Admin - Thư viện</title>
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
        .register-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            transition: transform 0.3s;
        }
        .register-card:hover {
            transform: translateY(-5px);
        }
        .form-control {
            border-radius: 50px;
            padding: 12px 20px;
            border: 1px solid #eee;
            background-color: #f8f9fa;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(46, 204, 113, 0.1);
            border-color: #2ecc71;
        }
        .btn-register {
            border-radius: 50px;
            padding: 12px;
            background-color: #2ecc71;
            border: none;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: white;
            transition: all 0.3s;
        }
        .btn-register:hover {
            background-color: #27ae60;
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
            color: white;
        }
        .input-group-text {
            background: transparent;
            border: none;
            color: #2ecc71;
        }
    </style>
</head>
<body>
    <div class="register-card shadow-lg">
        <div class="text-center mb-4">
            <div class="d-inline-block bg-light rounded-circle p-3 mb-2">
                <i class="fas fa-user-plus fa-3x text-success"></i>
            </div>
            <h2 class="fw-bold" style="color: #2c3e50;">Đăng ký Admin</h2>
            <p class="text-muted small">Tạo tài khoản để quản lý thư viện của bạn</p>
        </div>

        <form action="index.php?action=do-register" method="POST">
            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-university"></i></span>
                    <input type="text" name="library_name" class="form-control" placeholder="Tên thư viện của bạn" required>
                </div>
            </div>
            <div class="mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Tên đăng nhập" required>
                </div>
            </div>
            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-key"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Mật khẩu" required>
                </div>
            </div>
            <button type="submit" class="btn btn-register w-100 shadow-sm mb-3">
                Đăng ký tài khoản
            </button>
        </form>

        <div class="text-center">
            <a href="index.php?action=login" class="text-decoration-none small" style="color: #001f3f;">Đã có tài khoản? Đăng nhập</a>
            <hr>
            <a href="index.php?action=landing" class="text-muted small"><i class="fas fa-arrow-left me-1"></i>Về trang chủ</a>
        </div>
    </div>
</body>
</html>
