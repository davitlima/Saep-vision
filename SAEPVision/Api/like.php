<?php
require_once '../vendor/autoload.php';
session_start();

use Controller\LikeController;
use Controller\UserController;
use Model\Like;
use Model\Publication;
use Model\User;

header('Content-Type: application/json; charset=utf-8');

$userController = new UserController(new User());
$likeController = new LikeController(new Like(), new Publication());

if (!$userController->isLoggedIn()) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Faça login para curtir."], JSON_UNESCAPED_UNICODE);
    exit();
}

$publicationId = (int) ($_POST['id'] ?? 0);
$result = $likeController->toggleLike($_SESSION['id'], $publicationId);

if (!$result['success']) {
    http_response_code(404);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
