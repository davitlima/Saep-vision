<?php
require_once '../vendor/autoload.php';
session_start();

use Controller\PublicationController;
use Model\Publication;

header('Content-Type: application/json; charset=utf-8');

$publicationController = new PublicationController(new Publication());

$photographerId = isset($_GET['photographer']) ? (int) $_GET['photographer'] : null;
$loggedUserId = $_SESSION['id'] ?? 0;

echo json_encode(
    ["publications" => $publicationController->listPublications($photographerId, $loggedUserId)],
    JSON_UNESCAPED_UNICODE
);
