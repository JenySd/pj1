<?php
require_once BASE_PATH . '/models/LoanModel.php';
require_once BASE_PATH . '/models/BookModel.php';
require_once BASE_PATH . '/models/MemberModel.php';

class LoanController {
    private $loanModel;
    private $bookModel;
    private $memberModel;
    private $admin_id;

    public function __construct($db) {
        $this->loanModel = new LoanModel($db);
        $this->bookModel = new BookModel($db);
        $this->memberModel = new MemberModel($db);
        $this->admin_id = $_SESSION['admin_id'] ?? null;
    }

    // Hiển thị danh sách các lượt mượn sách
    public function listLoans() {
        $loans = $this->loanModel->getAll($this->admin_id);
        require_once '../views/loans/index.php';
    }

    // Hiển thị form mượn sách
    public function showBorrow() {
        $books = $this->bookModel->getAll($this->admin_id);
        $members = $this->memberModel->getAll($this->admin_id);
        require_once '../views/loans/borrow.php';
    }

    // Xử lý khi nhấn nút "Mượn sách"
    public function processBorrow() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $member_id = $_POST['member_id'];
            $book_id = $_POST['book_id'];
            
            // Tự động tính hạn trả là 14 ngày kể từ ngày mượn
            $due_date = !empty($_POST['due_date']) ? $_POST['due_date'] : date('Y-m-d', strtotime('+14 days'));
            
            // 1. KIỂM TRA GIỚI HẠN MƯỢN (Tối đa 5 cuốn)
            $activeLoans = $this->loanModel->countActiveLoans($member_id, $this->admin_id);
            if ($activeLoans >= 5) {
                $_SESSION['error'] = "Thành viên này đã mượn tối đa 5 cuốn sách. Vui lòng trả bớt để mượn tiếp!";
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }

            // 2. KIỂM TRA SÁCH QUÁ HẠN
            if ($this->loanModel->hasOverdueBooks($member_id, $this->admin_id)) {
                $_SESSION['error'] = "Thành viên này đang có sách quá hạn chưa trả. Không thể mượn thêm!";
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }

            // 3. XỬ LÝ MƯỢN SÁCH
            $book = $this->bookModel->getById($book_id, $this->admin_id);
            if($book && $book['available_qty'] > 0) {
                $deposit = $book['price']; // Tự động thu 100% giá sách
                $this->loanModel->borrow($this->admin_id, $member_id, $book_id, $deposit, $due_date);
                $_SESSION['success'] = "Đã tạo phiếu mượn sách thành công!";
                header("Location: index.php?action=loans");
                exit();
            } else {
                $_SESSION['error'] = "Sách này hiện đã hết trong kho!";
                header("Location: " . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
    }

    // Hiển thị form trả sách (để nhập tiền phạt)
    public function showReturn() {
        $loan_id = $_GET['id'];
        $loan = $this->loanModel->getById($loan_id, $this->admin_id);
        require_once '../views/loans/return.php';
    }

    // Xử lý khi nhấn nút "Xác nhận trả sách"
    public function processReturn() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $loan_id = $_POST['loan_id'];
            $fine_amount = $_POST['fine_amount'] ?? 0;
            $book_id = $_POST['book_id'];
            
            $this->loanModel->returnBook($loan_id, $this->admin_id, $fine_amount, $book_id);
            $_SESSION['success'] = "Đã xác nhận trả sách và cập nhật kho thành công!";
            header("Location: index.php?action=loans");
            exit();
        }
    }
}
?>
