<?php
// Importa os usuários do protótipo (dados/tb_usuario.csv) para o banco de dados.
require_once 'vendor/autoload.php';

use Controller\UserController;
use Model\User;

$userController = new UserController(new User());

$imported = $userController->importUsers(__DIR__ . '/dados/tb_usuario.csv');

echo "$imported usuários importados.";
