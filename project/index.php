<?php
// Matric Number: A218538 | Name: Gunalan A/L Moorthy

require_once 'core/config.php';
require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';

// Own session cookie for this app only (other apps on the same server use the default name)
session_name('SENTRACAM_A218538');
session_set_cookie_params([
    'path'     => parse_url(BASE_URL, PHP_URL_PATH),
    'httponly' => true,
    'samesite' => 'Lax'
]);
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');

// Never let the browser cache a page, so the Back button cannot show
// an authenticated page again after logout
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

if (isset($_GET['url']))
    $url = explode('/', rtrim($_GET['url'], '/'));
else
    $url = array();

$controllerName = !empty($url[0]) ? strtolower($url[0]) : '';

// Everyone must log in first. Only the login controller is open to guests.
if ($controllerName !== 'logincontroller' && empty($_SESSION['staff'])) {
    header('Location: ' . BASE_URL . 'logincontroller');
    exit;
}

if ($controllerName !== '') {
    if (isset($url[1])) {
        $method = $url[1];
    } else {
        $method = "index";
    }
  $params = array_slice($url, 2);
  $controllerFile = "controllers/$controllerName.php";
}
else {
    require_once 'views/home.php';
    exit;
}

if (preg_match('/^[a-z]+$/', $controllerName) && file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    // Only public methods can be called from the URL
    if (method_exists($controller, $method) && is_callable([$controller, $method])) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Method not found!";
    }
} else {
    http_response_code(404);
    echo "Controller not found!";
}
?>
