<?php
require_once '../vendor/autoload.php';
session_start();

use Controller\PublicationController;
use Controller\UserController;
use Model\Publication;
use Model\User;

header('Content-Type: application/json; charset=utf-8');

$userController = new UserController(new User());
$publicationController = new PublicationController(new Publication());

// Publicações são criadas exclusivamente por fotógrafos
if (!$userController->isPhotographer()) {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Apenas fotógrafos podem publicar."], JSON_UNESCAPED_UNICODE);
    exit();
}

$result = $publicationController->createPublication(
    $_POST['title'] ?? '',
    $_POST['place'] ?? '',
    $_FILES['photo'] ?? null,
    $_SESSION['id']
);

if (!$result['success']) {
    http_response_code(422);
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
