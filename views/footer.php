            </div> <!-- Đóng container-fluid -->
        </div> <!-- Đóng #content -->
    </div> <!-- Đóng .wrapper -->

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script xử lý Sidebar Mobile Toggle -->
    <script>
        // Nếu cần nút Toggle Sidebar cho mobile sau này
        // document.getElementById('sidebarCollapse').addEventListener('click', function() {
        //    document.getElementById('sidebar').classList.toggle('active');
        // });
    </script>
    
    <footer class="mt-5 py-4 text-center text-muted border-top">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> <strong>LMS PRO</strong>. Tất cả quyền được bảo lưu.</p>
            <small>Hệ thống Quản lý Thư viện Thông minh - Thiết kế cho sự tiện dụng</small>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // HIDE LOADER KHI TRANG TẢI XONG
        window.addEventListener('load', function() {
            const loader = document.getElementById('loader-wrapper');
            if (loader) {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 400);
            }
        });

        // SHOW LOADER KHI NHẤN NÚT TÌM KIẾM HOẶC SUBMIT FORM
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                const loader = document.getElementById('loader-wrapper');
                if (loader) {
                    loader.style.display = 'flex';
                    loader.style.opacity = '1';
                }
            });
        });

        <?php if (isset($_SESSION['success'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Thành công!',
                text: '<?= $_SESSION['success'] ?>',
                timer: 2000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Lỗi!',
                text: '<?= $_SESSION['error'] ?>',
                confirmButtonColor: '#001f3f'
            });
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
    });
    </script>
</body>
</html>
