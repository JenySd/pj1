<?php include BASE_PATH . '/views/header.php'; ?>

<div class="row g-4 mb-4">
    <!-- Thẻ Thông tin 1: Số lượng sách -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #2ecc71 !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">TỔNG SỐ SÁCH TRONG KHO</p>
                        <h2 class="fw-bold mb-0 text-success"><?= number_format($totalBooks) ?></h2>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 text-success">
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="index.php?action=books" class="small text-decoration-none text-success">Xem chi tiết <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Thẻ Thông tin 2: Tiền cọc đang giữ -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #3498db !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">TIỀN CỌC ĐANG GIỮ</p>
                        <h2 class="fw-bold mb-0 text-primary"><?= number_format($totalDeposit) ?> VNĐ</h2>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 text-primary">
                        <i class="fas fa-hand-holding-usd fa-2x"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="index.php?action=loans" class="small text-decoration-none text-primary">Xem lịch sử <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Thẻ Thông tin 3: Số người nợ sách -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-left: 5px solid #e74c3c !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted small fw-bold mb-1">SỐ NGƯỜI ĐANG NỢ SÁCH</p>
                        <h2 class="fw-bold mb-0 text-danger"><?= count($outstandingLoans) ?></h2>
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 text-danger">
                        <i class="fas fa-user-clock fa-2x"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="small text-danger fw-bold"><i class="fas fa-exclamation-circle me-1"></i>Cần xử lý ngay</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng danh sách nợ sách -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 border-0">
        <h5 class="fw-bold mb-0 text-navy"><i class="fas fa-list-ul me-2 text-danger"></i>Danh sách thành viên nợ sách</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Thành viên</th>
                        <th>Sách mượn</th>
                        <th>Tiền cọc</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($outstandingLoans)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Không có ai nợ sách hiện tại.</td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach($outstandingLoans as $loan): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold"><?= $loan['member_name'] ?></div>
                            <div class="small text-muted"><?= $loan['member_code'] ?></div>
                        </td>
                        <td><?= $loan['book_title'] ?></td>
                        <td class="fw-bold text-primary"><?= number_format($loan['deposit_amount']) ?> VNĐ</td>
                        <td>
                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Đang mượn</span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="index.php?action=return&id=<?= $loan['id'] ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                <i class="fas fa-undo me-1"></i> Trả sách
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/views/footer.php'; ?>
