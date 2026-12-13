<?php

class Controller {

    protected function model($model) {
        require_once "models/$model.php";
        return new $model();
    }

    protected function view($view, $data = []) {
        extract($data);
        require "views/$view.php";
    }

    // True when the logged-in staff is an Admin
    protected function isAdmin() {
        return ($_SESSION['staff']['role'] ?? '') === 'Admin';
    }

    // Stop here unless the logged-in staff is an Admin (checked on the server, not just by hiding buttons)
    protected function requireAdmin($action) {
        if (!$this->isAdmin()) {
            $this->denied("You do not have permission to $action. Only Admin can do this.");
        }
    }

    // Show the "Access denied" page and stop
    protected function denied($message) {
        http_response_code(403);
        $this->view("denied", ["message" => $message]);
        exit;
    }
}

?>
