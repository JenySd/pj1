<?php
class BookModel {
    private $conn;
    private $table_name = "books";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy danh sách tất cả sách của ADMIN hiện tại
    public function getAll($admin_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE admin_id = :admin_id ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin 1 cuốn sách cụ thể
    public function getById($id, $admin_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id AND admin_id = :admin_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm sách mới
    public function create($admin_id, $title, $price, $total_qty, $image_url = null) {
        $query = "INSERT INTO " . $this->table_name . " (admin_id, title, price, total_qty, available_qty, image_url) 
                  VALUES (:admin_id, :title, :price, :total_qty, :available_qty, :image_url)";
        
        $stmt = $this->conn->prepare($query);

        $title = htmlspecialchars(strip_tags($title));
        
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":total_qty", $total_qty);
        $stmt->bindParam(":available_qty", $total_qty); // Khi mới thêm, số lượng sẵn có bằng tổng số lượng
        $stmt->bindParam(":image_url", $image_url);

        if($stmt->execute()) return true;
        return false;
    }

    // Cập nhật thông tin sách
    public function update($id, $admin_id, $title, $price, $total_qty, $available_qty, $image_url = null) {
        $query = "UPDATE " . $this->table_name . " 
                  SET title = :title, price = :price, total_qty = :total_qty, available_qty = :available_qty, image_url = :image_url 
                  WHERE id = :id AND admin_id = :admin_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":price", $price);
        $stmt->bindParam(":total_qty", $total_qty);
        $stmt->bindParam(":available_qty", $available_qty);
        $stmt->bindParam(":image_url", $image_url);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":admin_id", $admin_id);

        if($stmt->execute()) return true;
        return false;
    }

    // Xóa sách
    public function delete($id, $admin_id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id AND admin_id = :admin_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":admin_id", $admin_id);
        if($stmt->execute()) return true;
        return false;
    }

    // --- PHÂN TRANG & TÌM KIẾM ---

    // Lấy danh sách sách có phân trang và tìm kiếm theo tên
    public function searchAndPaginate($admin_id, $search = '', $limit = 10, $offset = 0) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE admin_id = :admin_id AND title LIKE :search 
                  ORDER BY id DESC LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $search_term = "%$search%";
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->bindParam(":search", $search_term);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm tổng số sách để tính số trang
    public function countTotal($admin_id, $search = '') {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE admin_id = :admin_id AND title LIKE :search";
        
        $stmt = $this->conn->prepare($query);
        $search_term = "%$search%";
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->bindParam(":search", $search_term);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    // Thống kê tổng số lượng sách nhập về của Admin
    public function getTotalBooksCount($admin_id) {
        $query = "SELECT SUM(total_qty) as total FROM " . $this->table_name . " WHERE admin_id = :admin_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }
}
?>
