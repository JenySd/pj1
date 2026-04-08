<?php include BASE_PATH . '/views/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-navy mb-0"><i class="fas fa-book-open me-2"></i>Quản Lý Kho Sách</h3>
    <a href="index.php?action=add-book" class="btn btn-primary rounded-pill shadow-sm px-4">
        <i class="fas fa-plus me-2"></i>Thêm Sách Mới
    </a>
</div>

<!-- THANH TÌM KIẾM -->
<form action="index.php" method="GET" class="mb-4">
    <input type="hidden" name="action" value="books">
    <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white">
        <span class="input-group-text bg-white border-0 ps-4"><i class="fas fa-search text-muted"></i></span>
        <input type="text" name="search" class="form-control border-0 py-3" 
               placeholder="Tìm kiếm theo tên sách..." 
               value="<?= htmlspecialchars($search) ?>">
        <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">Tìm Kiếm</button>
    </div>
</form>

<div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4" style="width: 80px;">Bìa</th>
                        <th>Tên sách</th>
                        <th>Giá tiền (VNĐ)</th>
                        <th>Sẵn có</th>
                        <th>Trạng thái</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($books)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-search fa-3x mb-3 d-block opacity-25"></i>
                                Không tìm thấy đầu sách nào phù hợp.
                            </td>
                        </tr>
                    <?php endif; ?>
                    <?php foreach($books as $book): ?>
                    <tr>
                        <td class="ps-4">
                            <?php if($book['image_url']): ?>
                                <img src="uploads/books/<?= $book['image_url'] ?>" alt="Bìa sách" class="rounded shadow-sm" style="width: 50px; height: 70px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted" style="width: 50px; height: 70px;">
                                    <i class="fas fa-book fa-lg"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold text-navy"><?= $book['title'] ?></td>
                        <td><?= number_format($book['price']) ?></td>
                        <td class="fw-bold fs-5"><?= $book['available_qty'] ?></td>
                        <td>
                            <?php if($book['available_qty'] <= 0): ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">Hết hàng</span>
                            <?php else: ?>
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Còn hàng</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <a href="index.php?action=delete-book&id=<?= $book['id'] ?>" 
                               class="btn btn-outline-danger btn-sm rounded-circle shadow-sm"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa sách này?')"
                               title="Xóa sách">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- PHÂN TRANG (PAGINATION) -->
    <?php if($total_pages > 1): ?>
    <div class="card-footer bg-white border-0 py-4">
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center mb-0">
                <!-- Trang trước -->
                <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-pill px-3 me-2 border-0 bg-light" 
                       href="index.php?action=books&search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </li>

                <!-- Các số trang -->
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                        <a class="page-link rounded-circle mx-1 border-0 <?= ($page == $i) ? 'bg-primary' : 'bg-light' ?>" 
                           href="index.php?action=books&search=<?= urlencode($search) ?>&page=<?= $i ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>

                <!-- Trang sau -->
                <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-pill px-3 ms-2 border-0 bg-light" 
                       href="index.php?action=books&search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>

<?php include BASE_PATH . '/views/footer.php'; ?>
