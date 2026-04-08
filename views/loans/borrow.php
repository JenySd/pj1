<?php require_once '../views/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm mt-4 border-0 overflow-hidden">
            <div class="card-header bg-navy text-white text-center py-4">
                <i class="fas fa-book-reader fa-3x mb-2"></i>
                <h3 class="mb-0 fw-bold text-uppercase">Tạo Phiếu Mượn Sách</h3>
            </div>
            <div class="card-body p-4">
                <form action="index.php?action=do-borrow" method="POST">
                    <!-- Chọn Thành viên -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small"><i class="fas fa-user-circle me-1"></i>CHỌN THÀNH VIÊN :</label>
                        <select name="member_id" class="form-select form-select-lg shadow-sm" required>
                            <option value="">-- Click để chọn thành viên --</option>
                            <?php foreach($members as $member): ?>
                                <option value="<?php echo $member['id']; ?>"><?php echo $member['name']; ?> (Mã: <?php echo $member['member_code']; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Chọn Sách -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small"><i class="fas fa-book me-1"></i>CHỌN ĐẦU SÁCH :</label>
                        <select name="book_id" class="form-select form-select-lg shadow-sm" required>
                            <option value="">-- Click để tìm sách --</option>
                            <?php foreach($books as $book): ?>
                                <option value="<?php echo $book['id']; ?>" <?php echo ($book['available_qty'] <= 0) ? 'disabled' : ''; ?>>
                                    <?php echo $book['title']; ?> (Giá: <?php echo number_format($book['price'], 0, ',', '.'); ?>đ - Hiện còn: <?php echo $book['available_qty']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Hạn Trả (Mới) -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small"><i class="fas fa-calendar-alt me-1"></i>NGÀY HẸN TRẢ :</label>
                        <input type="date" name="due_date" class="form-control form-control-lg shadow-sm" 
                               value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" required>
                        <div class="form-text small">Mặc định là 14 ngày kể từ hôm nay.</div>
                    </div>
                    
                    <!-- Alert Thông báo -->
                    <div class="alert alert-info border-0 shadow-sm rounded-4 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <strong>Lưu ý:</strong> Hệ thống sẽ tự động giữ lại 100% giá sách làm tiền cọc cho đến khi người đọc trả sách.
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-navy btn-lg shadow-sm">
                            <i class="fas fa-check-circle me-1"></i>Xác nhận cho mượn
                        </button>
                        <a href="index.php?action=loans" class="btn btn-light border">Hủy thao tác</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../views/footer.php'; ?>
