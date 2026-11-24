<?php

namespace Model;

use Model\Connection;

use PDO;
use PDOException;

class User {

    private $db;

    public function __construct() {
    
        $this->db = Connection::getInstance();
    }

    public function getUserByEmail(string $email): array|bool {
    
        try {
            $sql = "SELECT id_usuario AS id, nome AS name, email, senha AS password, imagem_usuario AS photo, tipo AS type
                    FROM tb_usuario WHERE email = :email";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":email", $email, PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            error_log("Erro ao buscar e-mail do usuário: " . $error->getMessage());
            return false;
        }
    }

    public function getUserInfo(int $id): array|bool {
    
        try {
            $sql = "SELECT id_usuario AS id, nome AS name, imagem_usuario AS photo, tipo AS type
                    FROM tb_usuario WHERE id_usuario = :id";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":id", $id, PDO::PARAM_INT);

            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            error_log("Erro ao buscar informações: " . $error->getMessage());
            return false;
        }
    }

    public function getPhotographerByName(string $name): array|bool {
    
        try {
            $sql = "SELECT id_usuario AS id, nome AS name FROM tb_usuario
                    WHERE (nome = :name OR nome_usuario = :username) AND tipo = 'fotografo'";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            $stmt->bindParam(":username", $name, PDO::PARAM_STR);

            $stmt->execute();

            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $error) {
            error_log("Erro ao buscar fotógrafo: " . $error->getMessage());
            return false;
        }
    }

    public function importUser(int $id, string $name, string $username, string $email, string $password, ?string $photo, string $type, string $createdAt, string $updatedAt): bool {
    
        try {
            $sql = "INSERT INTO tb_usuario (id_usuario, nome, nome_usuario, email, senha, imagem_usuario, tipo, created_at, updated_at)
                    VALUES (:id, :name, :username, :email, :password, :photo, :type, :created_at, :updated_at)
                    ON DUPLICATE KEY UPDATE nome = VALUES(nome), nome_usuario = VALUES(nome_usuario),
                    senha = VALUES(senha), imagem_usuario = VALUES(imagem_usuario), tipo = VALUES(tipo)";

            $stmt = $this->db->prepare($sql);

            $stmt->bindParam(":id", $id, PDO::PARAM_INT);
            $stmt->bindParam(":name", $name, PDO::PARAM_STR);
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->bindParam(":email", $email, PDO::PARAM_STR);
            $stmt->bindParam(":password", $password, PDO::PARAM_STR);
            $stmt->bindParam(":photo", $photo, PDO::PARAM_STR);
            $stmt->bindParam(":type", $type, PDO::PARAM_STR);
            $stmt->bindParam(":created_at", $createdAt, PDO::PARAM_STR);
            $stmt->bindParam(":updated_at", $updatedAt, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $error) {
            error_log("Erro ao importar usuário: " . $error->getMessage());
            return false;
        }
    }
}
