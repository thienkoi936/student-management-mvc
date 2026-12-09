<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<div class="col-md-9">
    <h4 class="mb-3">THÊM LỚP HỌC MỚI</h4>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=class-create" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Mã lớp <span class="text-danger">*</span></label>
            <input type="text" name="class_code" class="form-control" maxlength="15" required placeholder="VD: DA22TTA">
        </div>
        <div class="mb-3">
            <label class="form-label">Tên lớp <span class="text-danger">*</span></label>
            <input type="text" name="class_name" class="form-control" maxlength="100" required placeholder="VD: Đại học Công nghệ thông tin A 2022">
        </div>
        <div class="mb-3">
            <label class="form-label">Chuyên ngành <span class="text-danger">*</span></label>
            <select name="major_code" class="form-select" required>
                <option value="">-- Chọn chuyên ngành --</option>
                <?php foreach ($majors as $mj): ?>
                    <option value="<?= htmlspecialchars($mj['major_code']) ?>">
                        <?= htmlspecialchars($mj['major_code'] . ' - ' . $mj['major_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-success">Lưu lại</button>
            <a href="index.php?action=classes" class="btn btn-secondary">Quay lại</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>