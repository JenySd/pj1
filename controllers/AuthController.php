<?php
require_once BASE_PATH . '/models/AdminModel.php';

class AuthController {
    private $adminModel;

    public function __construct($db) {
        // Khởi tạo model khi controller được tạo ra
        $this->adminModel = new AdminModel($db);
    }

    // Hàm Hiển thị trang Landing (Trang chủ đầu tiên)
    public function showLanding() {
        require_once BASE_PATH . '/views/home.php';
    }

    // Hàm Hiển thị trang Đăng ký
    public function showRegister() {
        require_once BASE_PATH . '/views/auth/register.php';
    }

    // Hàm Hiển thị trang Đăng nhập
    public function showLogin() {
        require_once BASE_PATH . '/views/auth/login.php';
    }

    // Hàm Xử lý Đăng ký (khi người dùng nhấn nút Đăng ký)
    public function register() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $library_name = $_POST['library_name'];

            if($this->adminModel->register($username, $password, $library_name)) {
                $_SESSION['success'] = "Đăng ký tài khoản thành công! Bây giờ bạn có thể đăng nhập.";
                header("Location: index.php?action=login");
                exit();
            } else {
                $_SESSION['error'] = "Lỗi: Tên đăng nhập đã tồn tại hoặc dữ liệu không hợp lệ!";
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
    }

    // Hàm Xử lý Đăng nhập (khi người dùng nhấn nút Đăng nhập)
    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $admin = $this->adminModel->findByUsername($username);

            // Kiểm tra xem có admin nào với tên đăng nhập đó không
            if($admin && password_verify($password, $admin['password'])) {
                // Đăng nhập thành công! Lưu thông tin vào Session
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['library_name'] = $admin['library_name'];
                $_SESSION['success'] = "Chào mừng trở lại! Bạn đã đăng nhập thành công.";
                
                header("Location: index.php?action=dashboard");
                exit();
            } else {
                $_SESSION['error'] = "Sai tên đăng nhập hoặc mật khẩu. Vui lòng thử lại!";
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
    }

    // Hàm Đăng xuất
    public function logout() {
        session_destroy(); 
        session_start();
        $_SESSION['success'] = "Bạn đã đăng xuất thành công. Hẹn gặp lại!";
        header("Location: index.php?action=landing");
        exit();
    }
}
?>
