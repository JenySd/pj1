<?php
/**
 * FILE: public/index.php
 * Đóng vai trò là Router chính (Bộ điều hướng) cho toàn bộ ứng dụng.
 */

// 1. Khởi động Session để quản lý trạng thái đăng nhập
session_start();

// 2. Nhúng file cấu hình gốc để lấy hằng số BASE_PATH
require_once '../config.php';

// 3. Nhúng các file xử lý bằng đường dẫn tuyệt đối BASE_PATH
require_once BASE_PATH . '/app/Database.php';
require_once BASE_PATH . '/controllers/AuthController.php';
require_once BASE_PATH . '/controllers/ManagementController.php';
require_once BASE_PATH . '/controllers/LoanController.php';
require_once BASE_PATH . '/controllers/DashboardController.php';

// 4. Khởi tạo kết nối CSDL dùng chung cho toàn dự án
$database = new Database();
$db = $database->getConnection();

// 5. Xác định hành động (Action) từ URL. Mặc định là 'landing'
$action = isset($_GET['action']) ? $_GET['action'] : 'landing';

// 6. PHÂN QUYỀN TRUY CẬP (MIDDLEWARE LOGIC)
$public_pages = ['landing', 'login', 'do-login', 'register', 'do-register'];

if (!in_array($action, $public_pages) && !isset($_SESSION['admin_id'])) {
    header("Location: index.php?action=login");
    exit();
}

if (in_array($action, ['login', 'register']) && isset($_SESSION['admin_id'])) {
    header("Location: index.php?action=dashboard");
    exit();
}

// 7. ĐIỀU HƯỚNG THEO ACTION (ROUTING)
switch ($action) {
    
    // --- NHÓM XÁC THỰC (AUTH) ---
    case 'landing':
    case 'login':
    case 'do-login':
    case 'register':
    case 'do-register':
    case 'logout':
        $auth = new AuthController($db);
        if ($action == 'landing') $auth->showLanding();
        if ($action == 'login')   $auth->showLogin();
        if ($action == 'do-login') $auth->login();
        if ($action == 'register') $auth->showRegister();
        if ($action == 'do-register') $auth->register();
        if ($action == 'logout')   $auth->logout();
        break;

    // --- NHÓM TỔNG QUAN (DASHBOARD) ---
    case 'dashboard':
        $dashboard = new DashboardController($db);
        $dashboard->index();
        break;

    // --- NHÓM QUẢN LÝ (MANAGEMENT) ---
    case 'books':
    case 'add-book':
    case 'do-add-book':
    case 'delete-book':
    case 'members':
    case 'add-member':
    case 'do-add-member':
    case 'lookup':
        $mgmt = new ManagementController($db);
        if ($action == 'books')     $mgmt->listBooks();
        if ($action == 'add-book')  $mgmt->showAddBook();
        if ($action == 'do-add-book') $mgmt->addBook();
        if ($action == 'delete-book') $mgmt->deleteBook();
        if ($action == 'members')    $mgmt->listMembers();
        if ($action == 'add-member') $mgmt->showAddMember();
        if ($action == 'do-add-member') $mgmt->addMember();
        if ($action == 'lookup')     $mgmt->showLookup();
        break;

    // --- NHÓM NGHIỆP VỤ (TRANSACTIONS) ---
    case 'loans':
    case 'borrow':
    case 'do-borrow':
    case 'return':
    case 'do-return':
        $loan = new LoanController($db);
        if ($action == 'loans')     $loan->listLoans();
        if ($action == 'borrow')    $loan->showBorrow();
        if ($action == 'do-borrow') $loan->processBorrow();
        if ($action == 'return')    $loan->showReturn();
        if ($action == 'do-return') $loan->processReturn();
        break;

    default:
        $auth = new AuthController($db);
        $auth->showLanding();
        break;
}
?>
