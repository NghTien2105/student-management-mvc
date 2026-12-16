<?php
// app/models/ClassModel.php
require_once __DIR__ . '/../../config/DataBase.php';

class ClassModel {
    public $class_code;
    public $class_name;
    public $major_code;
    private $db;

    public function __construct(DataBase $db) {
        $this->db = $db;
    }

    // Lấy danh sách lớp kèm tên ngành (dùng cho danh sách sinh viên và bộ lọc).
    public function all() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.*, m.major_name
                FROM classes c
                JOIN majors m ON c.major_code = m.major_code
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Lấy danh sách lớp kèm số lượng sinh viên (dùng cho trang quản lý lớp).
    public function allWithCounts() {
        $pdo = $this->db->getConnection();
        $sql = "SELECT c.class_code, c.class_name, c.major_code, m.major_name,
                       COUNT(s.student_id) AS student_count
                FROM classes c
                INNER JOIN majors m ON c.major_code = m.major_code
                LEFT JOIN students s ON s.class_code = c.class_code
                GROUP BY c.class_code, c.class_name, c.major_code, m.major_name
                ORDER BY c.class_code ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM classes WHERE class_code = :code LIMIT 1");
        $stmt->bindValue(':code', $class_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO classes (class_code, class_name, major_code)
                               VALUES (:code, :name, :major)");
        return $stmt->execute([
            ':code' => $class_code,
            ':name' => $class_name,
            ':major' => $major_code
        ]);
    }

    public function update($class_code, $class_name, $major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE classes
                               SET class_name = :name, major_code = :major
                               WHERE class_code = :code");
        return $stmt->execute([
            ':name' => $class_name,
            ':major' => $major_code,
            ':code' => $class_code
        ]);
    }

    public function countStudents($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM students WHERE class_code = :code");
        $stmt->execute([':code' => $class_code]);
        return (int) $stmt->fetchColumn();
    }

    public function delete($class_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM classes WHERE class_code = :code");
        return $stmt->execute([':code' => $class_code]);
    }
}
