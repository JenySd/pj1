<?php
class AdminModel {
    private $conn;
    private $table_name = "admins";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Hàm Đăng ký: Lưu admin mới vào cơ sở dữ liệu
    public function register($username, $password, $library_name) {
        // Câu lệnh SQL để thêm dữ liệu
        $query = "INSERT INTO " . $this->table_name . " (username, password, library_name) VALUES (:username, :password, :library_name)";
        
        $stmt = $this->conn->prepare($query);

        // Làm sạch dữ liệu để tránh lỗi bảo mật
        $username = htmlspecialchars(strip_tags($username));
        $library_name = htmlspecialchars(strip_tags($library_name));
        
        // Mã hóa mật khẩu trước khi lưu (rất quan trọng để bảo mật)
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        // Gán các giá trị vào câu lệnh SQL
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":library_name", $library_name);

        // Thực thi câu lệnh
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Hàm Tìm Admin theo tên đăng nhập: Phục vụ cho chức năng Đăng nhập
    public function findByUsername($username) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        // Trả về dữ liệu nếu tìm thấy, ngược lại trả về null
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
