<?php

require_once __DIR__ . "/../model/UserModel.php";

class LoginControllers
{
    private $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function show()
    {
        $error = $_SESSION['login_error'] ?? '';
        unset($_SESSION['login_error']);

        require __DIR__ . "/../views/login.php";
    }

    public function login()
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $user = $this->model->findByUsername($username);

        if (!$user || !hash_equals($user['password'], $password)) {
            $_SESSION['login_error'] = 'Nama pengguna atau kata sandi salah.';
            header('Location: index.php?action=login');
            exit;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'username' => $user['user'],
            'nama' => $user['user'],
        ];

        header('Location: index.php');
        exit;
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?action=login');
        exit;
    }
}