<?php require_once '../views/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm mt-4 border-0">
            <div class="card-header bg-navy text-white text-center py-3">
                <h4 class="mb-0 fw-bold"><i class="fas fa-id-card me-2"></i>Đăng ký Thành viên Mới</h4>
            </div>
            <div class="card-body p-4">
                <form action="index.php?action=do-add-member" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">MÃ THẺ THÀNH VIÊN :</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-barcode"></i></span>
                            <input type="text" name="member_code" class="form-control" placeholder="Ví dụ: TV001, MG123..." required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">HỌ VÀ TÊN :</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                            <input type="text" name="name" class="form-control" placeholder="Họ và tên thành viên..." required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-muted">SỐ ĐIỆN THOẠI (Tùy chọn):</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-phone"></i></span>
                            <input type="text" name="phone" class="form-control" placeholder="Nhập số điện thoại...">
                        </div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-navy btn-lg shadow-sm">
                            <i class="fas fa-save me-1"></i>Hoàn tất đăng ký
                        </button>
                        <a href="index.php?action=members" class="btn btn-light border">Quay lại danh sách</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../views/footer.php'; ?>
