<?php
require_once ROOT_PATH . 'models/User.php';
require_once ROOT_PATH . 'includes/database.php';

class UserController {
    private $user;
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->user = new User($this->db);
    }

    public function index() {
        // Ensure only admins can access this
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Administrador') {
            header('Location: index.php?controller=Parking&action=index');
            exit();
        }
        $stmt = $this->user->read();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        require ROOT_PATH . 'views/users/index.php';
    }

    public function create() {
        // Ensure only admins can access this
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Administrador') {
            header('Location: index.php?controller=Parking&action=index');
            exit();
        }
        require ROOT_PATH . 'views/users/create.php';
    }

    public function store() {
        // Ensure only admins can access this
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Administrador') {
            header('Location: index.php?controller=Parking&action=index');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->user->username = $_POST['username'] ?? '';
            $this->user->email = $_POST['email'] ?? '';
            $this->user->password = $_POST['password'] ?? '';
            $this->user->role = $_POST['role'] ?? 'user'; // Default role to 'user'

            if ($this->user->create()) {
                $_SESSION['success_message'] = 'Usuario creado exitosamente.';
                header('Location: index.php?controller=User&action=index');
                exit();
            } else {
                $_SESSION['error_message'] = 'Error al crear el usuario.';
                header('Location: index.php?controller=User&action=create');
                exit();
            }
        }
    }

    public function edit() {
        // Ensure only admins can access this
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Administrador') {
            header('Location: index.php?controller=Parking&action=index');
            exit();
        }

        $this->user->username = $_GET['username'] ?? die("ERROR: Missing username.");
        $this->user->readOne(); // Populate user properties

        if (!$this->user->username) {
            die("ERROR: User not found.");
        }
        require ROOT_PATH . 'views/users/edit.php';
    }

    public function update() {
        // Ensure only admins can access this
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Administrador') {
            header('Location: index.php?controller=Parking&action=index');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->user->username = $_POST['username'] ?? '';
            $this->user->username = $_POST['username'] ?? '';
            $this->user->email = $_POST['email'] ?? '';
            $this->user->role = $_POST['role'] ?? 'user';

            // Only update password if provided
            if (!empty($_POST['password'])) {
                $this->user->password = $_POST['password'];
            } else {
                // If password is not provided, ensure it's not updated
                unset($this->user->password);
            }

            if ($this->user->update()) {
                $_SESSION['success_message'] = 'Usuario actualizado exitosamente.';
                header('Location: index.php?controller=User&action=index');
                exit();
            } else {
                $_SESSION['error_message'] = 'Error al actualizar el usuario.';
                header('Location: index.php?controller=User&action=edit&username=' . $this->user->username);
                exit();
            }
        }
    }

    public function delete() {
        // Ensure only admins can access this
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Administrador') {
            header('Location: index.php?controller=Parking&action=index');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->user->username = $_POST['username'] ?? die("ERROR: Missing username.");

            if ($this->user->delete()) {
                $_SESSION['success_message'] = 'Usuario eliminado exitosamente.';
                header('Location: index.php?controller=User&action=index');
                exit();
            } else {
                $_SESSION['error_message'] = 'Error al eliminar el usuario.';
                header('Location: index.php?controller=User&action=index');
                exit();
            }
        }
    }

    public function logout() {
        // Unset all of the session variables.
        $_SESSION = array();

        // If it's desired to kill the session, also delete the session cookie.
        // Note: This will destroy the session, and not just the session data!
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }

        // Finally, destroy the session.
        session_destroy();

        // Redirect to the login page
        header('Location: index.php?controller=Auth&action=login');
        exit();
    }
}
