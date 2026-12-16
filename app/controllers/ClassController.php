<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';
require_once __DIR__ . '/../models/MajorModel.php';

class ClassController {
    private $classModel;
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
        $this->classModel = new ClassModel($db);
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
        $_SESSION['class_flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    public function index() {
        $classes = $this->classModel->allWithCounts();
        $flash = isset($_SESSION['class_flash']) ? $_SESSION['class_flash'] : null;
        unset($_SESSION['class_flash']);
        require __DIR__ . '/../views/classes/index.php';
    }

    public function create() {
        $this->requireAdmin();
        $error = '';
        $majors = $this->majorModel->all();
        $form = [
            'class_code' => '',
            'class_name' => '',
            'major_code' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form['class_code'] = strtoupper(trim(isset($_POST['class_code']) ? $_POST['class_code'] : ''));
            $form['class_name'] = trim(isset($_POST['class_name']) ? $_POST['class_name'] : '');
            $form['major_code'] = trim(isset($_POST['major_code']) ? $_POST['major_code'] : '');

            if ($form['class_code'] === '' || strlen($form['class_code']) > 15) {
                $error = 'Mã lớp không được để trống và tối đa 15 ký tự.';
            } elseif (!preg_match('/^[A-Z0-9_-]+$/', $form['class_code'])) {
                $error = 'Mã lớp chỉ được chứa chữ in hoa, chữ số, dấu gạch ngang hoặc gạch dưới.';
            } elseif ($form['class_name'] === '' || $this->utf8Length($form['class_name']) > 100) {
                $error = 'Tên lớp không được để trống và tối đa 100 ký tự.';
            } elseif (!$this->majorModel->findById($form['major_code'])) {
                $error = 'Vui lòng chọn ngành đào tạo hợp lệ.';
            } elseif ($this->classModel->findById($form['class_code'])) {
                $error = 'Mã lớp này đã tồn tại.';
            } else {
                try {
                    if ($this->classModel->create($form['class_code'], $form['class_name'], $form['major_code'])) {
                        $this->setFlash('success', 'Thêm lớp học thành công.');
                        header('Location: index.php?action=classes');
                        exit();
                    }
                    $error = 'Không thể thêm lớp học. Vui lòng thử lại.';
                } catch (PDOException $e) {
                    $error = 'Không thể thêm lớp học. Hãy kiểm tra mã lớp và ngành đào tạo.';
                }
            }
        }

        require __DIR__ . '/../views/classes/create.php';
    }

    public function edit($class_code) {
        $this->requireAdmin();
        $class = $this->classModel->findById($class_code);
        if (!$class) {
            $this->setFlash('danger', 'Không tìm thấy lớp học cần sửa.');
            header('Location: index.php?action=classes');
            exit();
        }

        $error = '';
        $majors = $this->majorModel->all();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class['class_name'] = trim(isset($_POST['class_name']) ? $_POST['class_name'] : '');
            $class['major_code'] = trim(isset($_POST['major_code']) ? $_POST['major_code'] : '');

            if ($class['class_name'] === '' || $this->utf8Length($class['class_name']) > 100) {
                $error = 'Tên lớp không được để trống và tối đa 100 ký tự.';
            } elseif (!$this->majorModel->findById($class['major_code'])) {
                $error = 'Vui lòng chọn ngành đào tạo hợp lệ.';
            } else {
                try {
                    if ($this->classModel->update($class_code, $class['class_name'], $class['major_code'])) {
                        $this->setFlash('success', 'Cập nhật lớp học thành công.');
                        header('Location: index.php?action=classes');
                        exit();
                    }
                    $error = 'Không có thay đổi hoặc cập nhật không thành công.';
                } catch (PDOException $e) {
                    $error = 'Không thể cập nhật lớp học. Vui lòng kiểm tra lại dữ liệu.';
                }
            }
        }

        require __DIR__ . '/../views/classes/edit.php';
    }

    public function delete($class_code) {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=classes');
            exit();
        }

        if (!$this->classModel->findById($class_code)) {
            $this->setFlash('danger', 'Không tìm thấy lớp học cần xóa.');
        } elseif ($this->classModel->countStudents($class_code) > 0) {
            $this->setFlash('warning', 'Không thể xóa lớp này vì vẫn còn sinh viên. Hãy chuyển sinh viên sang lớp khác trước.');
        } else {
            try {
                $this->classModel->delete($class_code);
                $this->setFlash('success', 'Xóa lớp học thành công.');
            } catch (PDOException $e) {
                $this->setFlash('danger', 'Không thể xóa lớp học. Vui lòng kiểm tra dữ liệu liên quan.');
            }
        }

        header('Location: index.php?action=classes');
        exit();
    }
}
