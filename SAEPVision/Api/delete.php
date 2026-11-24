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

if (!$userController->isPhotographer()) {
    http_response_code(403);
    echo json_encode(["success" => false, "message" => "Apenas fotógrafos podem excluir."], JSON_UNESCAPED_UNICODE);
    exit();
}

$deleted = $publicationController->deletePublication((int) ($_POST['id'] ?? 0), $_SESSION['id']);

if (!$deleted) {
    http_response_code(404);
}

echo json_encode([
    "success" => $deleted,
    "message" => $deleted ? "Publicação excluída." : "Publicação não encontrada."
], JSON_UNESCAPED_UNICODE);
