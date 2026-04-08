<?php
class LoanModel {
    private $conn;
    private $table_name = "loans";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy danh sách tất cả các phiếu mượn của Admin hiện tại
    public function getAll($admin_id) {
        $query = "SELECT l.*, m.name as member_name, m.member_code, b.title as book_title 
                  FROM " . $this->table_name . " l
                  JOIN members m ON l.member_id = m.id
                  JOIN books b ON l.book_id = b.id
                  WHERE l.admin_id = :admin_id 
                  ORDER BY l.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin 1 phiếu mượn cụ thể
    public function getById($id, $admin_id) {
        $query = "SELECT l.*, m.name as member_name, m.member_code, b.title as book_title, b.price as book_price
                  FROM " . $this->table_name . " l
                  JOIN members m ON l.member_id = m.id
                  JOIN books b ON l.book_id = b.id
                  WHERE l.id = :id AND l.admin_id = :admin_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // XỬ LÝ MƯỢN SÁCH
    public function borrow($admin_id, $member_id, $book_id, $deposit_amount, $due_date) {
        try {
            $this->conn->beginTransaction(); // Dùng Transaction để đảm bảo an toàn dữ liệu

            // 1. Tạo phiếu mượn
            $query = "INSERT INTO " . $this->table_name . " (admin_id, member_id, book_id, deposit_amount, status, due_date) 
                      VALUES (:admin_id, :member_id, :book_id, :deposit_amount, 'borrowed', :due_date)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":admin_id", $admin_id);
            $stmt->bindParam(":member_id", $member_id);
            $stmt->bindParam(":book_id", $book_id);
            $stmt->bindParam(":deposit_amount", $deposit_amount);
            $stmt->bindParam(":due_date", $due_date);
            $stmt->execute();

            // 2. Trừ 1 sách trong kho
            $query_update = "UPDATE books SET available_qty = available_qty - 1 WHERE id = :book_id AND admin_id = :admin_id";
            $stmt_update = $this->conn->prepare($query_update);
            $stmt_update->bindParam(":book_id", $book_id);
            $stmt_update->bindParam(":admin_id", $admin_id);
            $stmt_update->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // XỬ LÝ TRẢ SÁCH
    public function returnBook($loan_id, $admin_id, $fine_amount, $book_id) {
        try {
            $this->conn->beginTransaction();

            // 1. Cập nhật phiếu mượn thành 'returned' và lưu tiền phạt
            $query = "UPDATE " . $this->table_name . " 
                      SET status = 'returned', fine_amount = :fine_amount, return_date = CURRENT_TIMESTAMP 
                      WHERE id = :id AND admin_id = :admin_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":fine_amount", $fine_amount);
            $stmt->bindParam(":id", $loan_id);
            $stmt->bindParam(":admin_id", $admin_id);
            $stmt->execute();

            // 2. Cộng lại 1 sách vào kho
            $query_update = "UPDATE books SET available_qty = available_qty + 1 WHERE id = :book_id AND admin_id = :admin_id";
            $stmt_update = $this->conn->prepare($query_update);
            $stmt_update->bindParam(":book_id", $book_id);
            $stmt_update->bindParam(":admin_id", $admin_id);
            $stmt_update->execute();

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // Lấy danh sách các sách mà một thành viên đang mượn (đã có từ trước - giữ lại)
    public function getLoansByMember($member_id, $admin_id) {
        $query = "SELECT l.*, b.title as book_title, b.price as book_price 
                  FROM " . $this->table_name . " l
                  JOIN books b ON l.book_id = b.id
                  WHERE l.member_id = :member_id AND l.admin_id = :admin_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":member_id", $member_id);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // [MỚI] Thống kê tổng tiền cọc hiện đang nắm giữ (của các phiếu chưa trả)
    public function getTotalDepositHeld($admin_id) {
        $query = "SELECT SUM(deposit_amount) as total FROM " . $this->table_name . " 
                  WHERE admin_id = :admin_id AND status = 'borrowed'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    // [MỚI] Lấy danh sách các lượt mượn chưa trả (Nợ sách)
    public function getOutstandingLoans($admin_id) {
        $query = "SELECT l.*, m.name as member_name, m.member_code, b.title as book_title 
                  FROM " . $this->table_name . " l
                  JOIN members m ON l.member_id = m.id
                  JOIN books b ON l.book_id = b.id
                  WHERE l.admin_id = :admin_id AND l.status = 'borrowed'
                  ORDER BY l.due_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Đếm số sách một thành viên đang mượn (chưa trả)
    public function countActiveLoans($member_id, $admin_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE member_id = :member_id AND admin_id = :admin_id AND status = 'borrowed'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":member_id", $member_id);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'] ?? 0;
    }

    // Kiểm tra xem thành viên có cuốn sách nào quá hạn chưa trả không
    public function hasOverdueBooks($member_id, $admin_id) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " 
                  WHERE member_id = :member_id AND admin_id = :admin_id 
                  AND status = 'borrowed' AND due_date < CURRENT_TIMESTAMP";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":member_id", $member_id);
        $stmt->bindParam(":admin_id", $admin_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return ($row['total'] > 0);
    }
}
?>
