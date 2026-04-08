<?php require_once '../views/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm mt-4 border-0 overflow-hidden">
            <div class="card-header bg-navy text-white text-center py-4">
                <i class="fas fa-check-double fa-3x mb-2 text-warning"></i>
                <h3 class="mb-0 fw-bold">XỬ LÝ TRẢ SÁCH</h3>
            </div>
            
            <div class="card-body p-4">
                <!-- Tóm tắt Thông tin -->
                <div class="bg-light p-3 rounded-4 mb-4 border">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Người mượn:</span>
                        <span class="fw-bold text-navy"><?php echo $loan['member_name']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Cuốn sách:</span>
                        <span class="fw-bold text-navy"><?php echo $loan['book_title']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between pt-2 border-top">
                        <span class="text-muted">TIỀN CỌC ĐANG GIỮ:</span>
                        <span class="fw-bold text-success fs-5"><?php echo number_format($loan['deposit_amount'], 0, ',', '.'); ?> đ</span>
                    </div>
                </div>

                <form action="index.php?action=do-return" method="POST">
                    <input type="hidden" name="loan_id" value="<?php echo $loan['id']; ?>">
                    <input type="hidden" name="book_id" value="<?php echo $loan['book_id']; ?>">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-danger"><i class="fas fa-hand-holding-dollar me-1"></i>PHÍ PHẠT (Nếu có):</label>
                        <div class="input-group input-group-lg shadow-sm">
                            <input type="number" name="fine_amount" class="form-control" value="0" min="0" required>
                            <span class="input-group-text bg-white">VNĐ</span>
                        </div>
                    </div>
                    
                    <!-- Kết quả hoàn trả -->
                    <div class="alert alert-warning border-0 rounded-4 text-center py-3 mb-4 shadow-sm">
                        <p class="mb-0 small text-uppercase">Số tiền hoàn trả dự kiến cho độc giả</p>
                        <h2 id="refund-text" class="fw-bold mb-0">0 VNĐ</h2>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-navy btn-lg shadow-sm">
                            <i class="fas fa-check-circle me-1"></i>Xác nhận hoàn tất trả sách
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const deposit = <?php echo $loan['deposit_amount']; ?>;
    const fineInput = document.querySelector('input[name="fine_amount"]');
    const refundText = document.getElementById('refund-text');

    function calculateRefund() {
        const fine = parseInt(fineInput.value) || 0;
        const refund = Math.max(0, deposit - fine); // Đảm bảo tiền trả lại không âm
        refundText.innerText = refund.toLocaleString('vi-VN') + " VNĐ";
    }

    fineInput.addEventListener('input', calculateRefund);
    calculateRefund(); // Chạy lần đầu
</script>

<?php require_once '../views/footer.php'; ?>
