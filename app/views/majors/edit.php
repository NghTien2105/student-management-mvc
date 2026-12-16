<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">CẬP NHẬT NGÀNH ĐÀO TẠO</h4>
        </div>
        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=major-edit&amp;id=<?= rawurlencode($major['major_code']) ?>">
                <div class="mb-3">
                    <label class="form-label">Mã ngành</label>
                    <input type="text" class="form-control" value="<?= htmlspecialchars($major['major_code'], ENT_QUOTES, 'UTF-8') ?>" disabled>
                    <div class="form-text">Mã ngành được giữ cố định vì đang liên kết với lớp học.</div>
                </div>
                <div class="mb-3">
                    <label for="major_name" class="form-label">Tên ngành đào tạo</label>
                    <input type="text" id="major_name" name="major_name" class="form-control" maxlength="100" value="<?= htmlspecialchars($major['major_name'], ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật</button>
                <a href="index.php?action=majors" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
