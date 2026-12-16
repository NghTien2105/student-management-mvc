<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">THÊM NGÀNH ĐÀO TẠO</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=major-create">
                <div class="mb-3">
                    <label for="major_code" class="form-label">Mã ngành</label>
                    <input type="text" id="major_code" name="major_code" class="form-control" maxlength="5" value="<?= htmlspecialchars($form['major_code'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Ví dụ: KTPM" required>
                    <div class="form-text">Tối đa 5 ký tự, dùng chữ in hoa và chữ số.</div>
                </div>
                <div class="mb-3">
                    <label for="major_name" class="form-label">Tên ngành đào tạo</label>
                    <input type="text" id="major_name" name="major_name" class="form-control" maxlength="100" value="<?= htmlspecialchars($form['major_name'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập tên ngành" required>
                </div>
                <button type="submit" class="btn btn-success">Lưu ngành</button>
                <a href="index.php?action=majors" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
