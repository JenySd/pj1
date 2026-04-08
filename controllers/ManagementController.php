<?php
require_once BASE_PATH . '/models/BookModel.php';
require_once BASE_PATH . '/models/MemberModel.php';
require_once BASE_PATH . '/models/LoanModel.php';

class ManagementController {
    private $bookModel;
    private $memberModel;
    private $loanModel;
    private $admin_id;

    public function __construct($db) {
        $this->bookModel = new BookModel($db);
        $this->memberModel = new MemberModel($db);
        $this->loanModel = new LoanModel($db);
        $this->admin_id = $_SESSION['admin_id'] ?? null;
    }

    // --- QUẢN LÝ SÁCH ---
    public function listBooks() {
        $search = $_GET['search'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if($page < 1) $page = 1;
        
        $limit = 10;
        $offset = ($page - 1) * $limit;
        
        $books = $this->bookModel->searchAndPaginate($this->admin_id, $search, $limit, $offset);
        $total_books = $this->bookModel->countTotal($this->admin_id, $search);
        $total_pages = ceil($total_books / $limit);

        require_once BASE_PATH . '/views/books/index.php';
    }

    public function showAddBook() {
        require_once BASE_PATH . '/views/books/create.php';
    }

    public function addBook() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $image_url = null;

            // 1. Kiểm tra xem người dùng có chọn file không
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                $file_name = $_FILES['image']['name'];
                $file_size = $_FILES['image']['size'];
                $file_tmp  = $_FILES['image']['tmp_name'];
                
                // 2. Lấy đuôi mở rộng file một cách chuẩn xác
                $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                
                // 3. Kiểm tra định dạng và kích thước (ví dụ < 2MB)
                if (in_array($ext, $allowed) && $file_size < 2 * 1024 * 1024) {
                    $new_name = time() . '_' . uniqid() . '.' . $ext;
                    $upload_dir = BASE_PATH . '/public/uploads/books/';
                    
                    // Tạo thư mục nếu chưa tồn tại
                    if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                    
                    $upload_path = $upload_dir . $new_name;
                    
                    if (move_uploaded_file($file_tmp, $upload_path)) {
                        $image_url = $new_name;
                    }
                }
            }

            // 4. Lưu vào Database (image_url có thể là null nếu không upload thành công/không chọn ảnh)
            $this->bookModel->create($this->admin_id, $_POST['title'], $_POST['price'], $_POST['total_qty'], $image_url);
            $_SESSION['success'] = "Đã thêm sách mới vào kho thành công!";
            header("Location: index.php?action=books");
            exit();
        }
    }

    public function deleteBook() {
        $id = $_GET['id'];
        $this->bookModel->delete($id, $this->admin_id);
        $_SESSION['success'] = "Đã xóa đầu sách ra khỏi kho.";
        header("Location: index.php?action=books");
        exit();
    }

    // --- QUẢN LÝ THÀNH VIÊN ---
    public function listMembers() {
        $members = $this->memberModel->getAll($this->admin_id);
        require_once BASE_PATH . '/views/members/index.php';
    }

    public function showAddMember() {
        require_once BASE_PATH . '/views/members/add.php';
    }

    public function addMember() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->memberModel->create($this->admin_id, $_POST['member_code'], $_POST['name'], $_POST['phone']);
            $_SESSION['success'] = "Đã đăng ký thành viên mới thành công!";
            header("Location: index.php?action=members");
            exit();
        }
    }

    // --- TRA CỨU ---
    public function showLookup() {
        $member = null;
        $loans = [];
        
        if(isset($_GET['member_code'])) {
            $member = $this->memberModel->findByCode($_GET['member_code'], $this->admin_id);
            if($member) {
                $loans = $this->loanModel->getLoansByMember($member['id'], $this->admin_id);
            }
        }
        
        require_once BASE_PATH . '/views/members/lookup.php';
    }
}
?>
