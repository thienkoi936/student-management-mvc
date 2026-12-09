<?php
// app/controllers/ClassController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/ClassModel.php';

class ClassController {
    private $db;
    private $classModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->classModel = new ClassModel($this->db);
    }

    // Hiển thị danh sách + Tìm kiếm lớp
    public function index() {
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';$classes = $this->classModel->all($keyword);
        require_once __DIR__ . '/../views/classes/index.php';
    }

    // Thêm lớp mới (chỉ admin)
    public function create() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_code = trim($_POST['class_code']);
            $class_name = trim($_POST['class_name']);
            $major_code = trim($_POST['major_code']);

            if ($this->classModel->findById($class_code)) {$error = "Mã lớp này đã tồn tại!";
            } else {
                if ($this->classModel->create($class_code, $class_name,$major_code)) {
                    header("Location: index.php?action=classes");
                    exit();
                } else {
                    $error = "Thêm mới lớp thất bại!";
                }
            }
        }
        $majors  =$this->classModel->getAllMajors();
        $classes =$this->classModel->all();
        require_once __DIR__ . '/../views/classes/create.php';
    }

    // Sửa thông tin lớp (chỉ admin)
    public function edit($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $class = $this->classModel->findById($id);
        if (!$class) {
            header("Location: index.php?action=classes");
            exit();
        }
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $class_name = trim($_POST['class_name']);
            $major_code = trim($_POST['major_code']);

            if ($this->classModel->update($id, $class_name,$major_code)) {
                header("Location: index.php?action=classes");
                exit();
            } else {
                $error = "Cập nhật lớp thất bại!";
            }
        }
        $majors  =$this->classModel->getAllMajors();
        $classes =$this->classModel->all();
        require_once __DIR__ . '/../views/classes/edit.php';
    }

    // Xóa lớp (chỉ admin)
    public function delete($id) {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $this->classModel->delete($id);
        header("Location: index.php?action=classes");
        exit();
    }
}