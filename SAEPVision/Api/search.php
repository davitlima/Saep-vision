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

$result = $userController->searchPhotographer(trim($_GET['name'] ?? ''));

if ($result['photographer'] === null) {
    http_response_code(404);
    echo json_encode(["message" => $result['message']], JSON_UNESCAPED_UNICODE);
    exit();
}

$photographer = $result['photographer'];
$loggedUserId = $_SESSION['id'] ?? 0;

echo json_encode([
    "photographer" => $photographer,
    "publications" => $publicationController->listPublications((int) $photographer['id'], $loggedUserId)
], JSON_UNESCAPED_UNICODE);
