<?php

namespace Model;

use Model\Connection;

use PDO;
use PDOException;

class Publication {

    private $db;

    public function __construct() {
    
        $this->db = Connection::getInstance();
    }

    public function listPublications(?int $photographerId, int $loggedUserId): array|bool {
    
        try {
            $sql = "SELECT p.id_publicacao AS id, p.titulo_imagem AS title, p.local_foto AS place,
                           p.url_fotografia AS photo, u.id_usuario AS author_id, u.nome AS author,
                           (SELECT COUNT(*) FROM tb_curtida c WHERE c.id_publicacao = p.id_publicacao) AS likes,
                           (SELECT COUNT(*) FROM tb_curtida c WHERE c.id_publicacao = p.id_publicacao
                            AND c.id_usuario = :logged_user) AS liked
                    FROM tb_publicacao p
                    INNER JOIN tb_usuario u ON u.id_usuario = p.id_usuario ";

            if ($photographerId) {
                $sql .= "WHERE p.id_usuario = :photographer ";
            }

            $sql .= "ORDER BY p.id_publicacao DESC";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":logged_user", $loggedUserId, PDO::PARAM_INT);
            if ($photographerId) {
                $stmt->bindValue(":photographer", $photographerId, PDO::PARAM_INT);
            }

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            error_log("Erro ao listar publicações: " . $error->getMessage());
            return false;
        }
    }

    public function createPublication(string $title, string $place, string $photo, int $userId): bool {
    
        try {
            $sql = "INSERT INTO tb_publicacao (titulo_imagem, local_foto, url_fotografia, id_usuario)
                    VALUES (:title, :place, :photo, :id_user)";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":title", $title, PDO::PARAM_STR);
            $stmt->bindParam(":place", $place, PDO::PARAM_STR);
            $stmt->bindParam(":photo", $photo, PDO::PARAM_STR);
            $stmt->bindValue(":id_user", $userId, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $error) {
            error_log("Erro ao criar publicação: " . $error->getMessage());
            return false;
        }
    }

    public function publicationExists(int $id): bool {
    
        try {
            $sql = "SELECT 1 FROM tb_publicacao WHERE id_publicacao = :id";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return (bool) $stmt->fetchColumn();
        } catch (PDOException $error) {
            error_log("Erro ao verificar publicação: " . $error->getMessage());
            return false;
        }
    }

    public function countByUser(int $userId): int {
    
        try {
            $sql = "SELECT COUNT(*) FROM tb_publicacao WHERE id_usuario = :id_user";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id_user", $userId, PDO::PARAM_INT);

            $stmt->execute();

            return (int) $stmt->fetchColumn();
        } catch (PDOException $error) {
            error_log("Erro ao contar publicações: " . $error->getMessage());
            return 0;
        }
    }

    public function deletePublication(int $id, int $userId): bool {
    
        try {
           
            $sql = "DELETE FROM tb_publicacao WHERE id_publicacao = :id AND id_usuario = :id_user";

            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":id", $id, PDO::PARAM_INT);
            $stmt->bindValue(":id_user", $userId, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (PDOException $error) {
            error_log("Erro ao excluir publicação: " . $error->getMessage());
            return false;
        }
    }
}
