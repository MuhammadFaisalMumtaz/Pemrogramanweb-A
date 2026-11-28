<?php
class EmployeeController extends Controller {
    private $employeeModel;

    public function __construct() {
        $this->employeeModel = $this->model('Employee');
    }

    // Memuat model secara manual
    public function model($model) {
        require_once '../app/models/' . $model . '.php';
        return new $model();
    }

    public function index() {
        $data['employees'] = $this->employeeModel->all();
        $this->view('employee/index', $data);
    }

    public function create() {
        $this->view('employee/create');
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nip = trim($_POST['nip']);
            $name = trim($_POST['name']);
            $department = trim($_POST['department']);
            $position = trim($_POST['position']);
            $salary = trim($_POST['salary']);

            // Validasi sesuai ketentuan soal
            if (empty($nip) || empty($name) || empty($department) || empty($position) || $salary === '' || !is_numeric($salary) || $salary < 0) {
                $error = "Validasi gagal! Semua field wajib diisi dan Salary harus berupa bilangan bulat >= 0.";
                $this->view('employee/create', ['error' => $error, 'old' => $_POST]);
                return;
            }

            $data = [
                'nip' => $nip,
                'name' => $name,
                'department' => $department,
                'position' => $position,
                'salary' => $salary
            ];

            if ($this->employeeModel->create($data)) {
                header('Location: /Pemrograman Web/2441072_Muhammad_Faisal_Mumtaz_Remedial/public/employees');
                exit;
            } else {
                $error = "Gagal menyimpan data (kemungkinan NIP sudah terdaftar).";
                $this->view('employee/create', ['error' => $error, 'old' => $_POST]);
            }
        }
    }

    public function edit() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if (!$id) {
            header('Location: /Pemrograman Web/2441072_Muhammad_Faisal_Mumtaz_Remedial/public/employees');
            exit;
        }

        $employee = $this->employeeModel->find($id);
        if (!$employee) {
            header('Location: /Pemrograman Web/2441072_Muhammad_Faisal_Mumtaz_Remedial/public/employees');
            exit;
        }

        $this->view('employee/edit', ['employee' => $employee]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $nip = trim($_POST['nip']);
            $name = trim($_POST['name']);
            $department = trim($_POST['department']);
            $position = trim($_POST['position']);
            $salary = trim($_POST['salary']);

            // Validasi
            if (empty($nip) || empty($name) || empty($department) || empty($position) || $salary === '' || !is_numeric($salary) || $salary < 0) {
                $error = "Validasi gagal! Semua field wajib diisi dan Salary harus berupa bilangan bulat >= 0.";
                $_POST['id'] = $id;
                $this->view('employee/edit', ['error' => $error, 'employee' => $_POST]);
                return;
            }

            $data = [
                'nip' => $nip,
                'name' => $name,
                'department' => $department,
                'position' => $position,
                'salary' => $salary
            ];

            if ($this->employeeModel->update($id, $data)) {
                header('Location: /Pemrograman Web/2441072_Muhammad_Faisal_Mumtaz_Remedial/public/employees');
                exit;
            } else {
                $error = "Gagal memperbarui data.";
                $_POST['id'] = $id;
                $this->view('employee/edit', ['error' => $error, 'employee' => $_POST]);
            }
        }
    }

    public function destroy() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $this->employeeModel->delete($id);
            header('Location: /Pemrograman Web/2441072_Muhammad_Faisal_Mumtaz_Remedial/public/employees');
            exit;
        }
    }
}