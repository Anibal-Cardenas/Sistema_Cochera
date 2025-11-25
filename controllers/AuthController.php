<?php
require_once dirname(__DIR__) . '/includes/init.php';
require_once ROOT_PATH . 'includes/config.php';
require_once ROOT_PATH . 'models/User.php';

$action = $_GET['action'] ?? $_POST['action'] ?? 'login';

$controller = new AuthController();

switch ($action) {
    case 'login':
        $controller->login();
        break;
    case 'logout':
        $controller->logout();
        break;
    default:
        header('Location: views/auth/login.php');
        exit();
}

class AuthController {
    private $db;
    private $user;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->user = new User($this->db);
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            $user = $this->user->findByUsername($username);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id']; // Using user's actual ID
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                header('Location: ../index.php?controller=Parking&action=index');
                exit();
            } else {
                $_SESSION['error_message'] = 'Usuario o contraseña incorrectos.';
                header('Location: ../views/auth/login.php');
                exit();
            }
        } else {
            header('Location: ../views/auth/login.php');
            exit();
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ../views/auth/login.php');
        exit();
    }
}
