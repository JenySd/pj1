<?php include BASE_PATH . '/views/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-navy mb-0"><i class="fas fa-exchange-alt me-2"></i>Quản lý Mượn/Trả Sách</h3>
    <a href="index.php?action=borrow" class="btn btn-primary rounded-pill shadow-sm px-4">
        <i class="fas fa-plus me-2"></i>Tạo Phiếu Mượn Mới
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">Thành viên</th>
                        <th>Sách mượn</th>
                        <th>Ngày mượn</th>
                        <th>Cọc (100%)</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($loans)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted small">Chưa có giao dịch mượn sách nào.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach($loans as $loan): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-navy"><?= $loan['member_name'] ?></div>
                            <div class="small text-muted"><?= isset($loan['member_code']) ? $loan['member_code'] : 'N/A' ?></div>
                        </td>
                        <td class="fw-bold"><?= $loan['book_title'] ?></td>
                        <td class="small"><?= date('d/m/Y H:i', strtotime($loan['loan_date'])) ?></td>
                        <td><span class="text-primary fw-bold"><?= number_format($loan['deposit_amount']) ?></span></td>
                        <td>
                            <?php 
                            // Kiểm tra trạng thái "Đang mượn" (hỗ trợ cả 'borrowed' hoặc 'borrowing')
                            $isBorrowing = ($loan['status'] == 'borrowed' || $loan['status'] == 'borrowing');
                            
                            // So sánh ngày hiện tại với due_date (coi như quá hạn sau 23:59:59 của ngày đó)
                            $today = date('Y-m-d');
                            $isOverdue = ($isBorrowing && $loan['due_date'] < $today);
                            
                            if($isBorrowing): 
                                if($isOverdue): ?>
                                    <span class="badge bg-danger px-3 py-2 rounded-pill shadow-sm">
                                        <i class="fas fa-exclamation-circle me-1"></i> Quá hạn
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow-sm">
                                        <i class="fas fa-clock me-1"></i> Đang mượn
                                    </span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">
                                    <i class="fas fa-check-circle me-1"></i> Đã trả
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <?php if($loan['status'] == 'borrowed'): ?>
                                <button type="button" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm" 
                                        onclick="openReturnModal(<?= $loan['id'] ?>, '<?= addslashes($loan['book_title']) ?>', <?= $loan['deposit_amount'] ?>, <?= $loan['book_id'] ?>)">
                                    <i class="fas fa-undo-alt me-1"></i> Trả sách
                                </button>
                            <?php else: ?>
                                <button class="btn btn-light btn-sm rounded-pill px-3 disabled">Hoàn tất</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TRẢ SÁCH (POPUP) -->
<div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header bg-danger text-white border-0" style="border-radius: 20px 20px 0 0;">
                <h5 class="modal-title fw-bold" id="returnModalLabel"><i class="fas fa-undo me-2"></i>Xử lý Trả Sách</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="index.php?action=do-return" method="POST">
                <div class="modal-body p-4">
                    <!-- Hidden inputs -->
                    <input type="hidden" name="loan_id" id="modal_loan_id">
                    <input type="hidden" name="book_id" id="modal_book_id">
                    
                    <div class="mb-3 bg-light p-3 rounded-3 border-start border-4 border-danger">
                        <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 0.7rem;">Sách đang trả</small>
                        <h5 class="fw-bold text-navy mb-0" id="modal_book_title">Tên sách...</h5>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="small text-muted fw-bold">TIỀN CỌC ĐÃ THU:</label>
                            <div class="h5 fw-bold text-primary" id="modal_deposit_text">0 VNĐ</div>
                            <input type="hidden" id="modal_deposit_val" value="0">
                        </div>
                        <div class="col-6">
                            <label class="small text-muted fw-bold">TIỀN PHẠT (NẾU CÓ):</label>
                            <input type="number" name="fine_amount" id="modal_fine_input" class="form-control fw-bold text-danger border-danger" value="0" min="0">
                        </div>
                    </div>

                    <div class="bg-success bg-opacity-10 p-4 rounded-4 text-center mb-2 animate__animated animate__fadeIn">
                        <p class="mb-1 text-muted fw-bold">SỐ TIỀN HOÀN TRẢ CHO KHÁCH:</p>
                        <h2 class="fw-bold text-success mb-0" id="modal_refund_text">0 VNĐ</h2>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold shadow">
                        XÁC NHẬN TRẢ SÁCH
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/**
 * Mở modal và gán dữ liệu
 */
function openReturnModal(loanId, bookTitle, deposit, bookId) {
    // Gán dữ liệu vào các input/label
    document.getElementById('modal_loan_id').value = loanId;
    document.getElementById('modal_book_id').value = bookId;
    document.getElementById('modal_book_title').innerText = bookTitle;
    document.getElementById('modal_deposit_text').innerText = new Intl.NumberFormat().format(deposit) + ' VNĐ';
    document.getElementById('modal_deposit_val').value = deposit;
    
    // Reset tiền phạt và tính lại refund
    document.getElementById('modal_fine_input').value = 0;
    calculateRefund();

    // Hiện modal
    const myModal = new bootstrap.Modal(document.getElementById('returnModal'));
    myModal.show();
}

/**
 * Tính toán số tiền hoàn trả real-time
 */
function calculateRefund() {
    const deposit = parseFloat(document.getElementById('modal_deposit_val').value) || 0;
    const fine = parseFloat(document.getElementById('modal_fine_input').value) || 0;
    const refund = deposit - fine;
    
    document.getElementById('modal_refund_text').innerText = new Intl.NumberFormat().format(refund) + ' VNĐ';
}

// Lắng nghe sự kiện nhập tiền phạt
document.getElementById('modal_fine_input').addEventListener('input', calculateRefund);
</script>

<?php include BASE_PATH . '/views/footer.php'; ?>
