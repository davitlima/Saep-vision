<?php

namespace Controller;

use Model\User;

class UserController
{
    public function __construct(private User $userModel)
    {
    }

    /**
     * 
     * @param string 
     * @return bool
     */
    public function validateEmail(string $email): bool
    {
        return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    /**
     * 
     * @param string 
     * @return bool
     */
    public function validatePhotographerName(string $name): bool
    {
        return (bool) preg_match('/^[\p{L}\p{N}_ .-]{1,100}$/u', $name);
    }

    /**
     * 
     * @param string 
     * @param string 
     * @return bool
     */
    public function login(string $email, string $password): bool
    {
        if (!$this->validateEmail($email) or $password === '') {
            return false;
        }

        $user = $this->userModel->getUserByEmail($email);

        if (!$user or !password_verify($password, $user['password'])) {
            return false;
        }

        $_SESSION['id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['type'] = $user['type'];

        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['id']);
    }

    public function isPhotographer(): bool
    {
        return $this->isLoggedIn() and $_SESSION['type'] === 'fotografo';
    }

    /**
     * 
     * @param int 
     * @return array|bool
     */
    public function getUserData(int $id): array|bool
    {
        $user = $this->userModel->getUserInfo($id);

        if (!$user) {
            return false;
        }

        $user['photo'] = 'storage/uploads/usuarios/' . $user['photo'];

        return $user;
    }

    /**
     * 
     * @param string 
     * @return array
     */
    public function searchPhotographer(string $name): array
    {
        if (!$this->validatePhotographerName($name)) {
            return ["photographer" => null, "message" => "Formato inválido (exemplo: fotografo1)"];
        }

        $photographer = $this->userModel->getPhotographerByName($name);

        if (!$photographer) {
            return ["photographer" => null, "message" => "Fotógrafo não encontrado"];
        }

        return ["photographer" => $photographer, "message" => null];
    }

    /**

     * @param string 
     * @return int
     */
    public function importUsers(string $csvPath): int
    {
        if (!is_file($csvPath)) {
            return 0;
        }

        $file = fopen($csvPath, 'r');
        $header = fgetcsv($file);
        $imported = 0;

        while (($row = fgetcsv($file)) !== false) {
            if (count($row) !== count($header)) {
                continue;
            }

            $user = array_combine($header, $row);
            $type = $user['tipo'] === 'fotografo' ? 'fotografo' : 'usuario';

            if ($this->userModel->importUser(
                (int) $user['id_usuario'],
                $user['nome'],
                $user['nome_usuario'],
                $user['email'],
                password_hash($user['senha'], PASSWORD_DEFAULT),
                $user['imagem_usuario'],
                $type,
                $user['created_at'],
                $user['updated_at']
            )) {
                $imported++;
            }
        }

        fclose($file);

        return $imported;
    }
}
