-- 1. Tạo Database mới nếu chưa có
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- 2. Bảng admins: Lưu thông tin tài khoản người quản lý thư viện
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE, -- Tên đăng nhập (không được trùng)
    password VARCHAR(255) NOT NULL,      -- Mật khẩu (sẽ được mã hóa)
    library_name VARCHAR(100)            -- Tên của thư viện
);

-- 3. Bảng books: Lưu thông tin các đầu sách
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,                        -- Sách này thuộc quyền quản lý của admin nào
    title VARCHAR(255) NOT NULL,         -- Tên sách
    price DECIMAL(10, 2),                -- Giá tiền
    total_qty INT DEFAULT 0,             -- Tổng số lượng sách nhập về
    available_qty INT DEFAULT 0,         -- Số lượng sách hiện còn trong kho (chưa cho mượn)
    FOREIGN KEY (admin_id) REFERENCES admins(id)
);

-- 4. Bảng members: Lưu thông tin thành viên (người đọc)
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,                        -- Thành viên này đăng ký ở thư viện nào
    member_code VARCHAR(20) NOT NULL UNIQUE, -- Mã số thẻ thành viên
    name VARCHAR(100) NOT NULL,          -- Họ tên
    phone VARCHAR(15),                   -- Số điện thoại
    FOREIGN KEY (admin_id) REFERENCES admins(id)
);

-- 5. Bảng loans: Lưu thông tin các lượt mượn trả sách
CREATE TABLE loans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT,                        -- Giao dịch này do admin nào thực hiện
    member_id INT,                       -- Ai mượn?
    book_id INT,                         -- Mượn cuốn sách nào?
    deposit_amount DECIMAL(10, 2),       -- Số tiền đặt cọc
    fine_amount DECIMAL(10, 2) DEFAULT 0, -- Tiền phạt (nếu trả muộn hoặc làm hỏng)
    status ENUM('borrowed', 'returned') DEFAULT 'borrowed', -- Trạng thái: Đang mượn hoặc Đã trả
    loan_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,         -- Ngày mượn (tự động lấy ngày hiện tại)
    due_date DATE,                                         -- Ngày phải trả
    return_date TIMESTAMP NULL,                            -- Ngày trả thực tế
    FOREIGN KEY (admin_id) REFERENCES admins(id),
    FOREIGN KEY (member_id) REFERENCES members(id),
    FOREIGN KEY (book_id) REFERENCES books(id)
);

-- Bổ sung cột ảnh bìa sách
ALTER TABLE books ADD COLUMN image_url VARCHAR(255) DEFAULT NULL;
