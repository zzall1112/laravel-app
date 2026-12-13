<?php
session_start();

require_once 'config/database.php';
require_once 'app/controllers/SiswaController.php';
require_once 'app/controllers/LoginController.php';

$database = new Database();
$db = $database->getConnection();

$controller = new SiswaController($db);
$login = new LoginController($db);

$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if (!isset($_SESSION['login']) && !in_array($action, ['login', 'ceklogin', 'register', 'storeRegister'])) {
    header("Location: index.php?action=login");
    exit;
}

switch($action) {
    case 'login':
        $login->login();
        break;
    case 'ceklogin':
        $login->cekLogin();
        break;
    case 'register':
        $login->register();
        break;
    case 'storeRegister':
        $login->storeRegister();
        break;
    case 'users':
        $login->indexUser();
        break;
    case 'editUser':
        $login->editUser($_GET['id']);
        break;
    case 'updateUser':
        $login->updateUser($_GET['id']);
        break;
    case 'deleteUser':
        $login->deleteUser($_GET['id']);
        break;
    case 'logout':
        $login->logout();
        break;
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'store':
        $controller->store();
        break;
    case 'edit':
        $controller->edit($_GET['id']);
        break;
    case 'update':
        $controller->update($_GET['id']);
        break;
    case 'delete':
        $controller->destroy($_GET['id']);
        break;
    default:
        $controller->index();
        break;
}
?>