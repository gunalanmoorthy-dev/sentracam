<?php

class LoginController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
    }

    // Show the login form
    public function index() {
        if (!empty($_SESSION['staff'])) {
            header('Location: ' . BASE_URL);
            exit;
        }

        $error = $_SESSION['login_error'] ?? null;
        unset($_SESSION['login_error']);

        $this->view("login", [
            "error"    => $error,
            "username" => $_SESSION['login_username'] ?? ''
        ]);
        unset($_SESSION['login_username']);
    }

    // Check the CAPTCHA, then the username and MD5 password
    public function authenticate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'logincontroller');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $_SESSION['login_username'] = $username;

        if (!$this->verifyCaptcha($_POST['cf-turnstile-response'] ?? '')) {
            $this->fail('CAPTCHA verification failed. Please complete the CAPTCHA and try again.');
        }

        if ($username === '' || $password === '') {
            $this->fail('Please enter your username and password.');
        }

        $staff = $this->model->readByLogin($username);

        if (!$staff || empty($staff['fld_staff_password'])
            || !hash_equals($staff['fld_staff_password'], md5($password))) {
            $this->fail('Incorrect username or password.');
        }

        // Login OK: new session id, then remember who is logged in
        session_regenerate_id(true);
        unset($_SESSION['login_username']);
        $_SESSION['staff'] = [
            'num'   => $staff['fld_staff_num'],
            'name'  => $staff['fld_staff_name'],
            'email' => $staff['fld_staff_email'],
            'role'  => $staff['fld_staff_role']
        ];

        header('Location: ' . BASE_URL);
        exit;
    }

    // End the session and go back to the login page
    public function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();

        header('Location: ' . BASE_URL . 'logincontroller');
        exit;
    }

    private function fail($message) {
        $_SESSION['login_error'] = $message;
        header('Location: ' . BASE_URL . 'logincontroller');
        exit;
    }

    // Ask Cloudflare whether the Turnstile token from the form is valid
    private function verifyCaptcha($token) {
        if ($token === '') {
            return false;
        }

        $curl = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'secret'   => TURNSTILE_SECRET_KEY,
                'response' => $token,
                'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15
        ]);
        $response = curl_exec($curl);

        $result = is_string($response) ? json_decode($response, true) : null;
        return !empty($result['success']);
    }
}

?>
