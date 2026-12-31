<?php

session_start();

require_once "../app/controllers/BarangControllers.php";
require_once "../app/controllers/LoginControllers.php";


$siswaController = new BarangControllers();
$loginController = new LoginControllers();

$action = $_GET['action'] ?? 'index';

if (in_array($action, ['login', 'login_process'], true)) {
    if ($action === 'login') {
        $loginController->show();
    } else {
        $loginController->login();
    }
    exit;
}

if ($action === 'logout') {
    $loginController->logout();
    exit;
}

if (empty($_SESSION['user'])) {
    header('Location: index.php?action=login');
    exit;
}


switch ($action) {
    // Siswa
    case 'index':
        $siswaController->index();
        break;
    case 'create':
        $siswaController->create();
        break;
    case 'store':
        $siswaController->store();
        break;
    case 'edit':
        $id = $_GET['id'];
        $siswaController->edit($id);
        break;
    case 'update':
        $siswaController->update($_GET['id']);
        break;
    case 'delete':
        $id = $_GET['id'];
        $siswaController->delete($id);
        break;

    default:
        echo "Halaman tidak ditemukan";
        break;
}