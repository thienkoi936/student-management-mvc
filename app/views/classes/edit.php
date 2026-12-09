<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="col-md-9">
    <h4 class="mb-3">CẬP NHẬT THÔNG TIN LỚP</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=class-edit&id=<?= urlencode($class['class_code']) ?>" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Mã lớp</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($class['class_code']) ?>" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên lớp <span class="text-danger">*</span></label>
            <input type="text" name="class_name" class="form-control" maxlength="100" required 
                   value="<?= htmlspecialchars($class['class_name']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Chuyên ngành <span class="text-danger">*</span></label>
            <select name="major_code" class="form-select" required>
                <?php foreach ($majors as $mj): ?>
                    <option value="<?= htmlspecialchars($mj['major_code']) ?>" 
                        <?= ($mj['major_code'] === $class['major_code']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($mj['major_code'] . ' - ' . $mj['major_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-warning">Cập nhật</button>
            <a href="index.php?action=classes" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>