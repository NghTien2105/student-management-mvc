<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-1">QUẢN LÝ LỚP HỌC</h4>
            <p class="text-muted mb-0">Danh sách các lớp và ngành đào tạo.</p>
        </div>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">+ Thêm lớp học</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($flash)): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th style="width: 15%">Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Ngành đào tạo</th>
                    <th class="text-center" style="width: 13%">Số sinh viên</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                        <th class="text-center" style="width: 18%">Thao tác</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($classes)): ?>
                    <tr>
                        <td colspan="<?= $_SESSION['user']['role'] === 'admin' ? '5' : '4' ?>" class="text-center text-muted py-4">
                            Chưa có lớp học nào.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($classes as $class): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($class['class_code']) ?></strong></td>
                            <td><?= htmlspecialchars($class['class_name']) ?></td>
                            <td><?= htmlspecialchars($class['major_name']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark"><?= (int) $class['student_count'] ?></span>
                            </td>
                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                                <td class="text-center text-nowrap">
                                    <a href="index.php?action=class-edit&id=<?= rawurlencode($class['class_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                    <form method="POST" action="index.php?action=class-delete&id=<?= rawurlencode($class['class_code']) ?>" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa lớp <?= htmlspecialchars($class['class_code'], ENT_QUOTES, 'UTF-8') ?>?');">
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
