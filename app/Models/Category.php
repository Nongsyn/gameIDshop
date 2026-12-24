<?php

require_once __DIR__ . '/../Core/Model.php';

class Category extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
    }

    public function create(string $name): void
    {
        $statement = $this->db->prepare('INSERT INTO categories (name) VALUES (:name)');
        $statement->execute(['name' => $name]);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM categories WHERE id = :id');
        $statement->execute(['id' => $id]);
    }
}
