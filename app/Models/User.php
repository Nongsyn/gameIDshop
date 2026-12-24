<?php

require_once __DIR__ . '/../Core/Model.php';

class User extends Model
{
    public function findByUsername(string $username): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, username, password_hash, role FROM users WHERE username = :username'
        );
        $statement->execute(['username' => $username]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function findProfileById(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, username, role, created_at FROM users WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function create(string $username, string $password): int
    {
        $statement = $this->db->prepare(
            'INSERT INTO users (username, password_hash) VALUES (:username, :password_hash)'
        );
        $statement->execute([
            'username' => $username,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT id, username, role, created_at FROM users ORDER BY created_at DESC'
        )->fetchAll();
    }
}
