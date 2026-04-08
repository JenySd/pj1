<?php
// Tự động chuyển hướng từ thư mục gốc vào thư mục public
// Điều này giúp người dùng khi click vào thư mục dự án trên Laragon sẽ thấy ngay giao diện
header("Location: public/index.php");
exit();
?>
