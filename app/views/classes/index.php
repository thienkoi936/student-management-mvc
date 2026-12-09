<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>DANH SÁCH LỚP HỌC</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp mới</a>
        <?php endif; ?>
    </div>

    <!-- Form tìm kiếm -->
    <form method="GET" action="index.php" class="row g-2 mb-3">
        <input type="hidden" name="action" value="classes">
        <div class="col-md-6">
            <input type="text" name="keyword" class="form-control" 
                   placeholder="Nhập mã lớp hoặc tên lớp để tìm..." 
                   value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <?php if (!empty($_GET['keyword'])): ?>
                <a href="index.php?action=classes" class="btn btn-secondary">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Chuyên ngành</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Không tìm thấy lớp học nào.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $cl): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($cl['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($cl['class_name']) ?></td>
                            <td><span class="badge bg-info text-dark"><?= htmlspecialchars($cl['major_name']) ?></span></td>
                            <td class="text-center">
                                <a href="index.php?action=students&class_code=<?= urlencode($cl['class_code']) ?>" class="btn btn-info btn-sm">Xem SV</a>
                                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                    <a href="index.php?action=class-edit&id=<?= urlencode($cl['class_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <a href="index.php?action=class-delete&id=<?= urlencode($cl['class_code']) ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Xóa lớp sẽ xóa toàn bộ sinh viên thuộc lớp này. Bạn có chắc muốn xóa?')">Xóa</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>