<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">THÊM LỚP HỌC</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if (empty($majors)): ?>
                <div class="alert alert-warning">Chưa có ngành đào tạo. Vui lòng thêm ngành trước khi tạo lớp.</div>
            <?php else: ?>
                <form method="POST" action="index.php?action=class-create">
                    <div class="mb-3">
                        <label for="class_code" class="form-label">Mã lớp</label>
                        <input type="text" id="class_code" name="class_code" class="form-control" maxlength="15" value="<?= htmlspecialchars($form['class_code']) ?>" placeholder="Ví dụ: DA24TTD" required>
                    </div>
                    <div class="mb-3">
                        <label for="class_name" class="form-label">Tên lớp</label>
                        <input type="text" id="class_name" name="class_name" class="form-control" maxlength="100" value="<?= htmlspecialchars($form['class_name']) ?>" placeholder="Nhập tên lớp" required>
                    </div>
                    <div class="mb-3">
                        <label for="major_code" class="form-label">Ngành đào tạo</label>
                        <select id="major_code" name="major_code" class="form-select" required>
                            <option value="">-- Chọn ngành --</option>
                            <?php foreach ($majors as $major): ?>
                                <option value="<?= htmlspecialchars($major['major_code']) ?>" <?= $form['major_code'] === $major['major_code'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($major['major_name']) ?> (<?= htmlspecialchars($major['major_code']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Lưu lớp học</button>
                    <a href="index.php?action=classes" class="btn btn-secondary">Hủy</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
