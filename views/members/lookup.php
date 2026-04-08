<?php include BASE_PATH . '/views/header.php'; ?>

<!-- Phần Tìm kiếm Hero -->
<div class="card border-0 shadow-sm mb-4 bg-primary bg-gradient text-white overflow-hidden">
    <div class="card-body p-5 position-relative">
        <div class="position-relative z-index-2">
            <h2 class="fw-bold mb-3"><i class="fas fa-search me-2"></i>Tra cứu thành viên</h2>
            <p class="opacity-75 mb-4">Nhập mã thành viên để kiểm tra thông tin cọc và lịch sử mượn sách.</p>
            
            <form action="index.php" method="GET" class="row g-2">
                <input type="hidden" name="action" value="lookup">
                <div class="col-md-8">
                    <div class="input-group input-group-lg shadow-sm">
                        <span class="input-group-text bg-white border-0"><i class="fas fa-id-card text-primary"></i></span>
                        <input type="text" name="member_code" class="form-control border-0" 
                               placeholder="Ví dụ: TV001, TV002..." 
                               value="<?= $_GET['member_code'] ?? '' ?>" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-warning btn-lg w-100 fw-bold shadow-sm rounded-3">
                        TÌM KIẾM NGAY
                    </button>
                </div>
            </form>
        </div>
        <!-- Hình nền trang trí mờ -->
        <i class="fas fa-user-circle position-absolute" style="right: -50px; bottom: -50px; font-size: 250px; opacity: 0.1; transform: rotate(-15deg);"></i>
    </div>
</div>

<?php if($member): ?>
    <div class="row g-4">
        <!-- Card Thông tin cá nhân -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0 text-navy">Thông tin thẻ</h5>
                </div>
                <div class="card-body text-center pt-0">
                    <div class="bg-light rounded-circle d-inline-block p-4 mb-3">
                        <i class="fas fa-user-tie fa-4x text-navy"></i>
                    </div>
                    <h4 class="fw-bold text-navy mb-1"><?= $member['name'] ?></h4>
                    <p class="text-muted small mb-3">Mã: <strong><?= $member['member_code'] ?></strong></p>
                    
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3 mb-3">
                        <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Liên hệ</small>
                        <h6 class="mb-0 fw-bold text-primary"><i class="fas fa-phone-alt me-1"></i><?= $member['phone'] ?></h6>
                    </div>
                    
                    <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                        <small class="text-muted d-block text-uppercase fw-bold mb-1" style="font-size: 0.7rem;">Tình trạng nợ sách</small>
                        <h6 class="mb-0 fw-bold text-danger">Đang nợ <?= count(array_filter($loans, function($l) { return $l['status'] == 'borrowing'; })) ?> cuốn</h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bảng lịch sử mượn trả -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-navy">Lịch sử giao dịch</h5>
                    <span class="badge bg-navy-dark px-3 py-2 rounded-pill shadow-sm" style="background: #001f3f;">
                        TỔNG CỌC: <?= number_format(array_sum(array_column($loans, 'deposit_amount'))) ?> VNĐ
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small text-uppercase">
                                <tr>
                                    <th class="ps-4">Tên Sách</th>
                                    <th>Tiền Cọc</th>
                                    <th>Trạng Thái</th>
                                    <th class="text-end pe-4">Tiền phạt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($loans)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted small">Thành viên này chưa mượn cuốn nào.</td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach($loans as $loan): ?>
                                <tr>
                                    <td class="ps-4 fw-bold"><?= $loan['book_title'] ?></td>
                                    <td class="text-primary fw-bold"><?= number_format($loan['deposit_amount']) ?></td>
                                    <td>
                                        <?php if($loan['status'] == 'borrowing'): ?>
                                            <span class="badge bg-warning bg-opacity-25 text-dark rounded-pill px-3">Đang mượn</span>
                                        <?php else: ?>
                                            <span class="badge bg-success bg-opacity-25 text-success rounded-pill px-3">Đã trả</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4 text-danger fw-bold">
                                        <?= $loan['fine_amount'] > 0 ? number_format($loan['fine_amount']) : '-' ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php elseif(isset($_GET['member_code'])): ?>
    <div class="card border-0 shadow-sm py-5 text-center">
        <i class="fas fa-user-times fa-4x text-muted mb-3"></i>
        <h4 class="text-muted">Không tìm thấy thành viên: <strong><?= $_GET['member_code'] ?></strong></h4>
        <p class="text-muted">Vui lòng kiểm tra lại mã thẻ hoặc tạo thẻ mới tại mục Thành viên.</p>
    </div>
<?php endif; ?>

<?php include BASE_PATH . '/views/footer.php'; ?>
