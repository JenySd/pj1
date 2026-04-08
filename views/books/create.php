<?php require_once BASE_PATH . '/views/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm mt-4">
            <div class="card-header bg-navy text-white text-center py-3">
                <h4 class="mb-0 fw-bold"><i class="fas fa-plus-circle me-2"></i>Thêm Sách Mới</h4>
            </div>
            <div class="card-body p-4">
                <form action="index.php?action=do-add-book" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tên tiêu đề sách:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-heading"></i></span>
                            <input type="text" name="title" class="form-control" placeholder="Nhập tên sách..." required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Giá tiền (VNĐ):</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-tag"></i></span>
                            <input type="number" name="price" class="form-control" placeholder="Giá sách..." required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Tổng số lượng nhập kho:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-layer-group"></i></span>
                            <input type="number" name="total_qty" class="form-control" placeholder="Số lượng..." required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Ảnh bìa sách (Tùy chọn):</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Định dạng: JPG, PNG. Dung lượng tối đa 2MB.</small>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn- navy btn-lg btn-navy shadow-sm">
                            <i class="fas fa-save me-1"></i>Lưu vào hệ thống
                        </button>
                        <a href="index.php?action=books" class="btn btn-outline-secondary">Quay lại danh sách</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/views/footer.php'; ?>
