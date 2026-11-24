<?php
require_once '../vendor/autoload.php';
session_start();

use Controller\UserController;
use Model\User;

header('Content-Type: application/json; charset=utf-8');

$userController = new UserController(new User());
$userController->logout();

echo json_encode(["success" => true]);
