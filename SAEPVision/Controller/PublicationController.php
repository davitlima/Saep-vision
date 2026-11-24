<?php

namespace Controller;

use Model\Publication;

use finfo;

class PublicationController {

    public function __construct(private Publication $publicationModel) {
    
    }

    /**
     * 
     * @param string 
     * @param string 
     * @return string|null
     */
    public function validateData(string $title, string $place): string|null {
    
        if (trim($title) === '') {
            return "O título da imagem é obrigatório.";
        }

        if (trim($place) === '') {
            return "O local onde a foto foi tirada é obrigatório.";
        }

        if (mb_strlen($title) > 120 or mb_strlen($place) > 120) {
            return "Título e local devem ter no máximo 120 caracteres.";
        }

        return null;
    }

    public function savePhoto(array $photo): string|bool {
    
        if ($photo['error'] !== UPLOAD_ERR_OK)
            return false;

        if ($photo['size'] > 5 * 1024 * 1024)
            return false;

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($photo['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

        if (!\array_key_exists($mime, $allowed))
            return false;

        if (!getimagesize($photo['tmp_name']))
            return false;

        $ext = $allowed[$mime];
        $filename = uniqid('photo_', true) . '.' . $ext;

        $uploadDir = __DIR__ . '/../storage/uploads/fotografias/';

        if (!is_dir($uploadDir))
            mkdir($uploadDir, 0755, true);

        if (!move_uploaded_file($photo['tmp_name'], $uploadDir . $filename))
            return false;

        return $filename;
    }

    /**
     * 
     * @param string 
     * @param string 
     * @param array|null 
     * @param int 
     * @return array
     */
    public function createPublication(string $title, string $place, ?array $photo, int $userId): array
    {
        $message = $this->validateData($title, $place);
        if ($message !== null) {
            return ["success" => false, "message" => $message];
        }

        if (!$photo or $photo['error'] === UPLOAD_ERR_NO_FILE) {
            return ["success" => false, "message" => "Selecione uma imagem."];
        }

        $filename = $this->savePhoto($photo);
        if ($filename === false) {
            return ["success" => false, "message" => "Imagem inválida (use JPG, PNG ou WEBP de até 5 MB)."];
        }

        if (!$this->publicationModel->createPublication(trim($title), trim($place), $filename, $userId)) {
            return ["success" => false, "message" => "Erro ao salvar a publicação."];
        }

        return ["success" => true, "message" => "Fotografia publicada com sucesso!"];
    }

    /**
     * 
     * @param int|null 
     * @param int
     * @return array
     */
    public function listPublications(?int $photographerId, int $loggedUserId): array
    {
        $publications = $this->publicationModel->listPublications($photographerId, $loggedUserId);

        if (!$publications) {
            return [];
        }

        foreach ($publications as &$publication) {
            $publication['photo'] = 'storage/uploads/fotografias/' . $publication['photo'];
            $publication['likes'] = (int) $publication['likes'];
            $publication['liked'] = (bool) $publication['liked'];
        }

        return $publications;
    }

    public function countByUser(int $userId): int {
    
        return $this->publicationModel->countByUser($userId);
    }

    public function deletePublication(int $id, int $userId): bool {
    
        return $this->publicationModel->deletePublication($id, $userId);
    }
}
