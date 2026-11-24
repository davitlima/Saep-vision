<?php
require_once '../vendor/autoload.php';
session_start();

use Controller\LikeController;
use Controller\PublicationController;
use Controller\UserController;
use Model\Like;
use Model\Publication;
use Model\User;

header('Content-Type: application/json; charset=utf-8');

$userController = new UserController(new User());
$publicationController = new PublicationController(new Publication());
$likeController = new LikeController(new Like(), new Publication());

// Apenas fotógrafos possuem perfil
if (!$userController->isPhotographer()) {
    http_response_code(403);
    echo json_encode(["message" => "Apenas fotógrafos possuem perfil."], JSON_UNESCAPED_UNICODE);
    exit();
}

$user = $userController->getUserData($_SESSION['id']);

echo json_encode([
    "name" => $user['name'],
    "photo" => $user['photo'],
    "likes" => $likeController->countReceived($_SESSION['id']),
    "publications" => $publicationController->countByUser($_SESSION['id'])
], JSON_UNESCAPED_UNICODE);
