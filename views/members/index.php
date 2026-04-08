<?php require_once '../views/header.php'; ?>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h4 class="card-title mb-0 fw-bold text-navy">
            <i class="fas fa-users me-2 text-primary"></i>Danh sách thành viên đăng ký
        </h4>
        <a href="index.php?action=add-member" class="btn btn-navy shadow-sm">
            <i class="fas fa-user-plus me-1"></i>Đăng ký Thành viên
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Thứ tự</th>
                        <th>Mã thẻ</th>
                        <th>Họ và Tên</th>
                        <th>Số điện thoại</th>
                        <th class="text-center">Tình trạng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($members as $index => $member): ?>
                    <tr>
                        <td class="ps-4 text-muted"><?php echo $index + 1; ?></td>
                        <td><span class="badge bg-light text-navy fw-bold border p-2"><?php echo $member['member_code']; ?></span></td>
                        <td class="fw-bold text-dark"><?php echo $member['name']; ?></td>
                        <td><i class="fas fa-phone-alt me-2 text-muted small"></i><?php echo $member['phone']; ?></td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-success px-3">Đang hoạt động</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($members)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Hệ thống chưa có thành viên nào.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../views/footer.php'; ?>
