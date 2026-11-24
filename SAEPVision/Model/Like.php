<?php

namespace Model;

use Model\Connection;

use PDO;
use PDOException;

class Like {

    private $db;

    public function __construct() {
    
        $this->db = Connection::getInstance();
    }

    public function hasLiked(int $userId, int $publicationId): bool {
    
        try {
            $sql = "SELECT 1 FROM tb_curtida WHERE id_usuario = :id_user AND id_publicacao = :id_publication";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id_user", $userId, PDO::PARAM_INT);
            $stmt->bindValue(":id_publication", $publicationId, PDO::PARAM_INT);

            $stmt->execute();

            return (bool) $stmt->fetchColumn();
        } catch (PDOException $error) {
            error_log("Erro ao verificar curtida: " . $error->getMessage());
            return false;
        }
    }

    public function addLike(int $userId, int $publicationId): bool {
    
        try {
            $sql = "INSERT INTO tb_curtida (id_usuario, id_publicacao) VALUES (:id_user, :id_publication)";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id_user", $userId, PDO::PARAM_INT);
            $stmt->bindValue(":id_publication", $publicationId, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $error) {
            error_log("Erro ao curtir: " . $error->getMessage());
            return false;
        }
    }

    public function removeLike(int $userId, int $publicationId): bool {
    
        try {
            $sql = "DELETE FROM tb_curtida WHERE id_usuario = :id_user AND id_publicacao = :id_publication";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id_user", $userId, PDO::PARAM_INT);
            $stmt->bindValue(":id_publication", $publicationId, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $error) {
            error_log("Erro ao descurtir: " . $error->getMessage());
            return false;
        }
    }

    public function countByPublication(int $publicationId): int {
    
        try {
            $sql = "SELECT COUNT(*) FROM tb_curtida WHERE id_publicacao = :id_publication";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id_publication", $publicationId, PDO::PARAM_INT);

            $stmt->execute();

            return (int) $stmt->fetchColumn();
        } catch (PDOException $error) {
            error_log("Erro ao contar curtidas: " . $error->getMessage());
            return 0;
        }
    }

    public function countReceived(int $photographerId): int {
    
        try {
            $sql = "SELECT COUNT(*) FROM tb_curtida c
                    INNER JOIN tb_publicacao p ON p.id_publicacao = c.id_publicacao
                    WHERE p.id_usuario = :id_user";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id_user", $photographerId, PDO::PARAM_INT);

            $stmt->execute();

            return (int) $stmt->fetchColumn();
        } catch (PDOException $error) {
            error_log("Erro ao contar curtidas recebidas: " . $error->getMessage());
            return 0;
        }
    }
}
