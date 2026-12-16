<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';

class MajorModel {
    public $major_code;
    public $major_name;
    private $db;

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    // Lấy danh sách ngành đào tạo (được dùng trong biểu mẫu quản lý lớp).
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy danh sách ngành kèm số lượng lớp.
    public function allWithCounts() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT m.major_code, m.major_name,
                       COUNT(c.class_code) AS class_count
                FROM majors m
                LEFT JOIN classes c ON c.major_code = m.major_code
                GROUP BY m.major_code, m.major_name
                ORDER BY m.major_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Tìm ngành theo mã ngành (được dùng trong chức năng quản lý lớp).
    public function findById($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :code LIMIT 1");
        $stmt->execute([':code' => $major_code]);
        return $stmt->fetch();
    }

    // Thêm ngành đào tạo.
    public function create($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO majors (major_code, major_name)
             VALUES (:code, :name)"
        );
        return $stmt->execute([
            ':code' => $major_code,
            ':name' => $major_name
        ]);
    }

    // Cập nhật tên ngành đào tạo.
    public function update($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare(
            "UPDATE majors SET major_name = :name WHERE major_code = :code"
        );
        return $stmt->execute([
            ':name' => $major_name,
            ':code' => $major_code
        ]);
    }

    // Đếm số lớp đang thuộc ngành.
    public function countClasses($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE major_code = :code");
        $stmt->execute([':code' => $major_code]);
        return (int) $stmt->fetchColumn();
    }

    // Xóa ngành đào tạo. Controller kiểm tra ràng buộc lớp trước khi gọi hàm này.
    public function delete($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :code");
        return $stmt->execute([':code' => $major_code]);
    }
}
