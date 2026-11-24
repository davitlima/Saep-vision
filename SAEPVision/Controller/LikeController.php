<?php

namespace Controller;

use Model\Like;
use Model\Publication;

class LikeController {

    public function __construct(private Like $likeModel, private Publication $publicationModel) {
    
    }

    /**
     * 
     * @param int 
     * @param int 
     * @return array
     */
    public function toggleLike(int $userId, int $publicationId): array {
    
        if (!$this->publicationModel->publicationExists($publicationId)) {
            return ["success" => false, "message" => "Publicação não encontrada."];
        }

        if ($this->likeModel->hasLiked($userId, $publicationId)) {
            $this->likeModel->removeLike($userId, $publicationId);
            $liked = false;
        } else {
            $this->likeModel->addLike($userId, $publicationId);
            $liked = true;
        }

        return [
            "success" => true,
            "liked" => $liked,
            "likes" => $this->likeModel->countByPublication($publicationId)
        ];
    }

    public function countReceived(int $photographerId): int {
    
        return $this->likeModel->countReceived($photographerId);
    }
}
