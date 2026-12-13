<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // RBAC: only Admin can open or change the Staffs page
        $this->requireAdmin('access the Staffs page');
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->view("staffs", [
            "staffs" => $records,
            "flash" => $flash
        ]);
    }

    public function save() {
        $data = $_POST;

        if (!in_array($data['staff_role'] ?? '', ['Admin', 'Normal Staff'], true)
            || strlen($data['staff_password'] ?? '') < 6) {
            $this->flash('Staff not created. A role and a password of at least 6 characters are required.', 'danger');
            $this->index();
            return;
        }

        $this->model->create($data);
        $this->flash('Staff created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;

        $password = $data['staff_password'] ?? '';
        if (!in_array($data['staff_role'] ?? '', ['Admin', 'Normal Staff'], true)
            || ($password !== '' && strlen($password) < 6)) {
            $this->flash('Staff not updated. Choose a role, and a new password must be at least 6 characters.', 'danger');
            $this->index();
            return;
        }

        $this->model->update($data);

        // Keep the sidebar correct if Admin edited their own account
        if (($data['original_staff_num'] ?? '') === $_SESSION['staff']['num']) {
            $_SESSION['staff']['num']   = $data['staff_num'];
            $_SESSION['staff']['name']  = $data['staff_name'];
            $_SESSION['staff']['email'] = $data['staff_email'];
            $_SESSION['staff']['role']  = $data['staff_role'];
        }

        $this->flash('Staff updated successfully.', 'success');
        if (!$this->isAdmin()) {
            header('Location: ' . BASE_URL);
            exit;
        }
        $this->index();
    }

    public function delete($id) {
        $astaff = $this->model->readById($id);
        if (!$astaff) {
            exit;
        }

        if ($id === $_SESSION['staff']['num']) {
            $this->flash('You cannot delete your own account while logged in.', 'danger');
            $this->index();
            return;
        }

        $this->model->delete($id);
        $this->flash('Staff deleted successfully.', 'danger');

        $this->index();
    }
}

?>
