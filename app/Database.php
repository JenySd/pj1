<?php
// Lớp Database: Dùng để quản lý việc kết nối với cơ sở dữ liệu MySQL
class Database {
    // Thông tin cấu hình database (Laragon mặc định dùng root và mật khẩu trống)
    private $host = "localhost";      // Máy chủ database
    private $db_name = "library_db";  // Tên database chúng ta đã tạo
    private $username = "root";       // Tên đăng nhập mặc định
    private $password = "";           // Mật khẩu mặc định (để trống)
    public $conn;                     // Biến lưu giữ kết nối

    // Hàm getConnection: Hàm này dùng để thực hiện việc kết nối
    public function getConnection() {
        $this->conn = null; // Khởi tạo kết nối là rỗng
        
        try {
            // Sử dụng PDO để kết nối (an toàn và hiện đại hơn mysql_connect cũ)
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            
            // Cấu hình để website hiển thị được tiếng Việt có dấu
            $this->conn->exec("set names utf8");
            
            // Cấu hình để nếu có lỗi, PDO sẽ thông báo cho chúng ta biết
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
        } catch(PDOException $exception) {
            // Nếu có lỗi (ví dụ: gõ sai tên database), thông báo sẽ hiện ra đây
            echo "Lỗi kết nối: " . $exception->getMessage();
        }
        
        return $this->conn; // Trả về kết nối để các trang khác sử dụng
    }
}
?>
