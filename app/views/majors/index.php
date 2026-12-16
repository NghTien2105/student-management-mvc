<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-1">QUẢN LÝ NGÀNH ĐÀO TẠO</h4>
            <p class="text-muted mb-0">Danh sách các ngành đào tạo trong hệ thống.</p>
        </div>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success">+ Thêm ngành đào tạo</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th style="width: 18%">Mã ngành</th>
                    <th>Tên ngành đào tạo</th>
                    <th class="text-center" style="width: 15%">Số lớp</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <th class="text-center" style="width: 20%">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($majors)): ?>
                    <tr>
                        <td colspan="<?= $_SESSION['user']['role'] === 'admin' ? '4' : '3' ?>" class="text-center text-muted py-4">
                            Chưa có ngành đào tạo nào.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($majors as $major): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($major['major_code'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                            <td><?= htmlspecialchars($major['major_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="text-center"><span class="badge bg-info text-dark"><?= (int) $major['class_count'] ?></span></td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center text-nowrap">
                                    <a href="index.php?action=major-edit&amp;id=<?= rawurlencode($major['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <form method="POST" action="index.php?action=major-delete&amp;id=<?= rawurlencode($major['major_code']) ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa ngành <?= htmlspecialchars($major['major_code'], ENT_QUOTES, 'UTF-8') ?>?');">
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <a href="index.php?action=students" class="btn btn-secondary">Quay lại danh sách sinh viên</a>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
