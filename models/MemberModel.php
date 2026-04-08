<?php
class MemberModel {
    private $conn;
    private $table_name = "members";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy danh sách thành viên của ADMIN này
    public function getAll($admin_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE admin_id = :admin_id ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Thêm thành viên mới (Đăng ký thẻ)
    public function create($admin_id, $member_code, $name, $phone) {
        $query = "INSERT INTO " . $this->table_name . " (admin_id, member_code, name, phone) 
                  VALUES (:admin_id, :member_code, :name, :phone)";
        
        $stmt = $this->conn->prepare($query);

        $member_code = htmlspecialchars(strip_tags($member_code));
        $name = htmlspecialchars(strip_tags($name));
        $phone = htmlspecialchars(strip_tags($phone));

        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->bindParam(":member_code", $member_code);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":phone", $phone);

        if($stmt->execute()) return true;
        return false;
    }

    // Tìm thành viên theo mã thẻ (để tra cứu)
    public function findByCode($member_code, $admin_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE member_code = :member_code AND admin_id = :admin_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":member_code", $member_code);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
