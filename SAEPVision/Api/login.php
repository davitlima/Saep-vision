<?php
require_once '../vendor/autoload.php';
session_start();

use Controller\UserController;
use Model\User;

header('Content-Type: application/json; charset=utf-8');

$userController = new UserController(new User());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($userController->login($email, $password)) {
        session_regenerate_id(true);
        echo json_encode(["user" => $userController->getUserData($_SESSION['id'])], JSON_UNESCAPED_UNICODE);
        exit();
    }
}

http_response_code(401);
echo json_encode(["message" => "Usuário não encontrado ou senha incorreta"], JSON_UNESCAPED_UNICODE);
