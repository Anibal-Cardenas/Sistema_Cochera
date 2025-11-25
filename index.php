<?php
session_start();
require_once 'includes/init.php';

// Lista blanca de controladores permitidos (solo sistema de parking)
$allowedControllers = ['Parking', 'Auth', 'User'];

// Define el controlador y la acción por defecto
$controller = isset($_GET['controller']) ? ucfirst($_GET['controller']) : 'Parking';

// Validar que el controlador esté en la lista blanca
if (!in_array($controller, $allowedControllers)) {
    // Redirigir a parking si intentan acceder a controladores antiguos
    header('Location: index.php?controller=Parking&action=index');
    exit();
}

$controllerName = $controller . 'Controller';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Allow access to AuthController for login/logout even if not logged in
if ($controllerName !== 'AuthController' && !isset($_SESSION['user_id'])) {
    header('Location: views/auth/login.php');
    exit();
}

$controllerFile = 'controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;

    if (class_exists($controllerName)) {
        $controller = new $controllerName();

        // Verifica si el método (acción) existe en el controlador
        if (method_exists($controller, $action)) {
            // Llama a la acción. Si se necesita un ID, se pasa como argumento.
            // Esto es más explícito y seguro que usar call_user_func_array con un array filtrado.
            if ($id !== null) {
                $controller->$action($id);
            } else {
                $controller->$action();
            }
        } else {
            die("La acción '$action' no existe en el controlador '$controllerName'.");
        }
    } else {
        die("La clase del controlador '$controllerName' no fue encontrada en el archivo '$controllerFile'.");
    }
} else {
    // Si el controlador no existe, muestra parking por defecto.
    require_once 'controllers/ParkingController.php';
    $parking = new ParkingController();
    $parking->index();
}