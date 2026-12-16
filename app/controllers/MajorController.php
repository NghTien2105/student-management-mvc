<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';

class MajorController {
    private $majorModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit();
        }

        $db = new DataBase();
        $this->majorModel = new MajorModel($db);
    }

    private function requireAdmin() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            http_response_code(403);
            die('<h3 style="text-align:center;color:red;margin-top:40px;">Bạn không có quyền thực hiện chức năng này!</h3>');
        }
    }

    private function utf8Length($value) {
        $length = preg_match_all('/./us', $value, $matches);
        return $length === false ? strlen($value) : $length;
    }

    private function setFlash($type, $message) {
        $_SESSION['major_flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    // Hiển thị danh sách ngành đào tạo.
    public function index() {
        $majors = $this->majorModel->allWithCounts();
        $flash = isset($_SESSION['major_flash']) ? $_SESSION['major_flash'] : null;
        unset($_SESSION['major_flash']);
        require __DIR__ . '/../views/majors/index.php';
    }

    // Thêm ngành đào tạo.
    public function create() {
        $this->requireAdmin();
        $error = '';
        $form = [
            'major_code' => '',
            'major_name' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form['major_code'] = strtoupper(trim(isset($_POST['major_code']) ? $_POST['major_code'] : ''));
            $form['major_name'] = trim(isset($_POST['major_name']) ? $_POST['major_name'] : '');

            if ($form['major_code'] === '' || strlen($form['major_code']) > 5) {
                $error = 'Mã ngành không được để trống và tối đa 5 ký tự.';
            } elseif (!preg_match('/^[A-Z0-9_-]+$/', $form['major_code'])) {
                $error = 'Mã ngành chỉ được chứa chữ in hoa, chữ số, dấu gạch ngang hoặc gạch dưới.';
            } elseif ($form['major_name'] === '' || $this->utf8Length($form['major_name']) > 100) {
                $error = 'Tên ngành không được để trống và tối đa 100 ký tự.';
            } elseif ($this->majorModel->findById($form['major_code'])) {
                $error = 'Mã ngành này đã tồn tại.';
            } else {
                try {
                    if ($this->majorModel->create($form['major_code'], $form['major_name'])) {
                        $this->setFlash('success', 'Thêm ngành đào tạo thành công.');
                        header('Location: index.php?action=majors');
                        exit();
                    }
                    $error = 'Không thể thêm ngành đào tạo. Vui lòng thử lại.';
                } catch (PDOException $e) {
                    $error = 'Không thể thêm ngành đào tạo. Hãy kiểm tra lại dữ liệu.';
                }
            }
        }

        require __DIR__ . '/../views/majors/create.php';
    }

    // Cập nhật thông tin ngành đào tạo. Mã ngành được giữ cố định vì có khóa ngoại.
    public function edit($major_code) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($major_code);

        if (!$major) {
            $this->setFlash('danger', 'Không tìm thấy ngành đào tạo cần sửa.');
            header('Location: index.php?action=majors');
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major['major_name'] = trim(isset($_POST['major_name']) ? $_POST['major_name'] : '');

            if ($major['major_name'] === '' || $this->utf8Length($major['major_name']) > 100) {
                $error = 'Tên ngành không được để trống và tối đa 100 ký tự.';
            } else {
                try {
                    if ($this->majorModel->update($major_code, $major['major_name'])) {
                        $this->setFlash('success', 'Cập nhật ngành đào tạo thành công.');
                        header('Location: index.php?action=majors');
                        exit();
                    }
                    $error = 'Không có thay đổi hoặc cập nhật không thành công.';
                } catch (PDOException $e) {
                    $error = 'Không thể cập nhật ngành đào tạo. Vui lòng kiểm tra lại dữ liệu.';
                }
            }
        }

        require __DIR__ . '/../views/majors/edit.php';
    }

    // Xóa ngành đào tạo. Không xóa nếu ngành vẫn còn lớp để tránh xóa dây chuyền dữ liệu.
    public function delete($major_code) {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=majors');
            exit();
        }

        if (!$this->majorModel->findById($major_code)) {
            $this->setFlash('danger', 'Không tìm thấy ngành đào tạo cần xóa.');
        } elseif ($this->majorModel->countClasses($major_code) > 0) {
            $this->setFlash('warning', 'Không thể xóa ngành này vì vẫn còn lớp học thuộc ngành.');
        } else {
            try {
                $this->majorModel->delete($major_code);
                $this->setFlash('success', 'Xóa ngành đào tạo thành công.');
            } catch (PDOException $e) {
                $this->setFlash('danger', 'Không thể xóa ngành đào tạo. Vui lòng kiểm tra dữ liệu liên quan.');
            }
        }

        header('Location: index.php?action=majors');
        exit();
    }
}
