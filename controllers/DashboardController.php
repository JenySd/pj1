<?php
require_once BASE_PATH . '/models/BookModel.php';
require_once BASE_PATH . '/models/LoanModel.php';

class DashboardController {
    private $bookModel;
    private $loanModel;
    private $admin_id;

    public function __construct($db) {
        $this->bookModel = new BookModel($db);
        $this->loanModel = new LoanModel($db);
        $this->admin_id = $_SESSION['admin_id'] ?? null;
    }

    // Hiển thị trang Dashboard với các con số thống kê
    public function index() {
        // 1. Tổng số sách trong kho
        $totalBooks = $this->bookModel->getTotalBooksCount($this->admin_id);
        
        // 2. Tổng tiền cọc đang nắm giữ
        $totalDeposit = $this->loanModel->getTotalDepositHeld($this->admin_id);
        
        // 3. Danh sách nợ sách (phiếu chưa trả)
        $outstandingLoans = $this->loanModel->getOutstandingLoans($this->admin_id);
        
        require_once '../views/dashboard.php';
    }
}
?>
