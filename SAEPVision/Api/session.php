<?php
require_once '../vendor/autoload.php';
session_start();

use Controller\UserController;
use Model\User;

header('Content-Type: application/json; charset=utf-8');

$userController = new UserController(new User());

$user = null;

if ($userController->isLoggedIn()) {
    $user = $userController->getUserData($_SESSION['id']);
}

echo json_encode(["user" => $user ?: null], JSON_UNESCAPED_UNICODE);
